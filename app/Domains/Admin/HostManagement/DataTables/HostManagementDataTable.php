<?php

namespace App\Domains\Admin\HostManagement\DataTables;

use App\Domains\Core\User\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class HostManagementDataTable extends DataTable
{
    public $customPageLength = 10;

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable(
            $query->select('users.*')->with('roles')
        ))
            ->addIndexColumn()

            ->editColumn(
                'created_at',
                fn($record) =>
                $record->created_at
                    ? $record->created_at->format(config('constant.date_format.date_time'))
                    : ''
            )

            ->editColumn(
                'name',
                fn($record) =>
                $record->name ? ucwords($record->name) : ''
            )

            ->editColumn('status', function ($record) {
                $checked = $record->status === 'active' ? 'checked' : '';

                if ($record->approval_status == 1) {
                    // Approved → show toggle switch
                    return '
                    <div class="checkbox switch">
                        <label>
                            <input type="checkbox"
                                class="switch-control host_management_status_cb"
                                ' . $checked . '
                                data-host_management_id="' . $record->uuid . '" />
                            <span class="switch-label"
                                data-active="' . trans('global.active') . '"
                                data-inactive="' . trans('global.inactive') . '"></span>
                        </label>
                    </div>';
                }

                // Handle rejected
                $statusText = '';
                if ($record->approval_status == 2) {
                    $statusText = '<span class="badge bg-danger">Rejected</span>';
                } elseif ($record->approval_status == 1) {
                    $statusText = '<span class="badge bg-success">Approved</span>';
                }

                $buttonsHtml = '';
                // Show approve/reject buttons only if pending
                if ($record->approval_status === 0) {
                    $buttonsHtml = '
                    <div class="d-flex gap-1">
                        <button type="button"
                                class="btn btn-sm btn-success host_approval_status user_approval_status"
                                data-status="1"
                                data-host_id="' . $record->uuid . '"
                                data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="'.(trans('global.approve')).'">
                            <i class="ri-check-line"></i>
                        </button>
                        <button type="button"
                                class="btn btn-sm btn-danger host_approval_status user_approval_status"
                                data-status="2"
                                data-host_id="' . $record->uuid . '"
                                data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="'.(trans('global.reject')).'">
                            <i class="ri-close-line"></i>
                        </button>
                    </div>';
                }

                return $buttonsHtml . '<div>' . $statusText . '</div>';
            })


            ->addColumn('action', function ($record) {
                $buttons = '<div class="action-col">';

                if ($record->approval_status == 1) {
                    if (Gate::check('host_management_change_password')) {
                        $buttons .= view('Components::action-button', [
                            'route' => route('host-management.change-password', $record->uuid),
                            'class' => 'btnChangePassword',
                            'btnType' => 'change_password',
                        ])->render();
                    }

                    if (Gate::check('host_management_edit')) {
                        $buttons .= view('Components::action-button', [
                            'route' => route('host-management.edit', $record->uuid),
                            'class' => 'btnEditHostUser',
                            'btnType' => 'edit',
                        ])->render();
                    }

                    if (Gate::check('host_management_delete')) {
                        $buttons .= view('Components::action-button', [
                            'route' => route('host-management.destroy', $record->uuid),
                            'class' => 'deleteHostUserBtn',
                            'btnType' => 'delete',
                        ])->render();
                    }
                }

                if (Gate::check('host_management_show')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('host-management.show', $record->uuid),
                        'class' => 'btnViewHostUser',
                        'btnType' => 'view',
                    ])->render();
                }
                $buttons .= '</div>';
                return $buttons;
            })

            ->setRowId('id')

            ->filterColumn('created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(users.created_at,'$searchDateFormat') like ?", ["%$keyword%"]);
            })
            ->filterColumn('status', function ($query, $keyword) {
                $keyword = strtolower($keyword);

                if (Str::contains($keyword, 'active')) {

                    $query->where('status', 'active');

                    
                } elseif (Str::contains($keyword, 'inactive')) {
                    $query->where('status', 'inactive');
                } elseif (Str::contains($keyword, 'pending')) {
                    $query->where('approval_status', 0);
                } elseif (Str::contains($keyword, 'approved')) {
                    $query->where('approval_status', 1);
                } elseif (Str::contains($keyword, 'rejected') || Str::contains($keyword, 'declined')) {
                    $query->where('approval_status', 2);
                }
            })

            ->filterColumn('approval_status', function ($query, $keyword) {
                $keyword = strtolower($keyword);
                $search = null;
                if (Str::contains($keyword, 'approved')) {
                    $search = 1;
                } elseif (Str::contains($keyword, 'rejected') || Str::contains($keyword, 'declined')) {
                    $search = 2;
                } elseif (Str::contains($keyword, 'pending')) {
                    $search = 0;
                }
                if ($search !== null) {
                    $query->where('approval_status', $search);
                }
            })
            ->rawColumns(['action', 'status']);
    }

    // public function query(User $model): QueryBuilder
    // {
    //     return $model->newQuery()
    //         ->whereHas('roles', function ($q) {
    //             $q->where('id', config('constant.roles.host'));
    //         });
    // }
    public function query(User $model): QueryBuilder
    {
        return $model->newQueryWithoutScopes() //  disables all global scopes
            ->whereHas('roles', function ($q) {
                $q->where('id', config('constant.roles.host'));
            });
    }


    public function html(): HtmlBuilder
    {
        $pagination = PaginationSettings('host_management_pagination');

        return $this->builder()
            ->setTableId('host-user-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(5) // created_at index
            ->selectStyleSingle()
            ->lengthMenu($pagination['lengthMenu'])
            ->parameters([
                'pageLength' => $pagination['pageLength'],
                'responsive' => true,
                'pagingType' => 'simple_numbers',
                'language' => ['emptyTable' => 'No records available'],
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title(trans('global.sno'))
                ->orderable(false)
                ->searchable(false)
                ->addClass('dt-sno'),

            Column::make('name')
                ->title(trans('cruds.host_management.fields.name')),

            Column::make('contact_number')
                ->title(trans('cruds.host_management.fields.contact_number')),

            Column::make('email')
                ->title(trans('cruds.host_management.fields.email')),

            Column::make('status')
                ->title(trans('cruds.host_management.fields.status')),

            Column::make('created_at')
                ->title(trans('cruds.host_management.fields.created_at'))
                ->addClass('dt-created_at'),

            Column::computed('action')
                ->orderable(false)
                ->exportable(false)
                ->printable(false)
                ->width(300)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'host_users_' . date('YmdHis');
    }
}
