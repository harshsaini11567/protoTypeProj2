<?php

namespace App\Domains\Admin\MemberManagement\DataTables;

use App\Domains\Core\User\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class MemberManagementDataTable extends DataTable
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
                                class="switch-control member_management_status_cb"
                                ' . $checked . '
                                data-member_management_id="' . $record->uuid . '" />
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
                                class="btn btn-sm btn-success member_approval_status user_approval_status"
                                data-status="1"
                                data-member_id="' . $record->uuid . '"
                                data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' . (trans('global.approve')) . '">
                            <i class="ri-check-line"></i>
                        </button>
                        <button type="button"
                                class="btn btn-sm btn-danger member_approval_status user_approval_status"
                                data-status="2"
                                data-member_id="' . $record->uuid . '"
                                data-bs-toggle="tooltip" data-bs-placement="top" data-bs-title="' . (trans('global.reject')) . '">
                            <i class="ri-close-line"></i>
                        </button>
                    </div>';
                }

                return $buttonsHtml . '<div>' . $statusText . '</div>';
            })


            ->addColumn('action', function ($record) {
                $buttons = '<div class="action-col">';

                if ($record->approval_status == 1) {
                    if (Gate::check('member_management_change_password')) {
                        $buttons .= view('Components::action-button', [
                            'route' => route('member-management.change-password', $record->uuid),
                            'class' => 'btnChangePassword',
                            'btnType' => 'change_password',
                        ])->render();
                    }

                    if (Gate::check('member_management_edit')) {
                        $buttons .= view('Components::action-button', [
                            'route' => route('member-management.edit', $record->uuid),
                            'class' => 'btnEditMemberUser',
                            'btnType' => 'edit',
                        ])->render();
                    }

                    if (Gate::check('member_management_delete')) {
                        $buttons .= view('Components::action-button', [
                            'route' => route('member-management.destroy', $record->uuid),
                            'class' => 'deleteMemberUserBtn',
                            'btnType' => 'delete',
                        ])->render();
                    }
                    // if ($record->member_tag !== 'vip' && Gate::check('member_management_edit')) {
                    //     $buttons .= '
                    //         <button type="button" 
                    //             class="btn btn-sm btn-warning addAsVipBtn" 
                    //             data-uuid="' . $record->uuid . '" 
                    //             data-bs-toggle="tooltip" 
                    //             data-bs-placement="top" 
                    //             title="Add as VIP">
                    //             <i class="ri-star-line"></i>
                    //         </button>
                    //     ';
                    // }

                    if (Gate::check('member_management_edit')) {
                        $vipClass = $record->member_tag !== 'vip' ? 'btn-warning' : 'btn-secondary';
                        $vipIcon  = $record->member_tag !== 'vip' ? 'ri-star-line' : 'ri-star-fill';
                        $vipTitle = $record->member_tag !== 'vip' ? trans('messages.add_vip_title') : trans('messages.remove_vip_title');

                        $buttons .= '
                            <button type="button" 
                                class="btn btn-sm ' . $vipClass . ' vipToggleBtn" 
                                data-uuid="' . $record->uuid . '" 
                                data-vip="' . $record->member_tag . '" 
                                data-bs-toggle="tooltip" 
                                data-bs-placement="top" 
                                title="' . $vipTitle . '">
                                <i class="' . $vipIcon . '"></i>
                            </button>
                        ';
                    }
                }

                if (Gate::check('member_management_show')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('member-management.show', $record->uuid),
                        'class' => 'btnViewMemberUser',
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

    public function query(User $model): QueryBuilder
    {
        return $model->newQueryWithoutScopes() //  disables all global scopes
            ->whereHas('roles', function ($q) {
                $q->where('id', config('constant.roles.member'));
            });
    }

    public function html(): HtmlBuilder
    {
        $pagination = PaginationSettings('member_management_pagination');

        return $this->builder()
            ->setTableId('member-user-table')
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
                ->title(trans('cruds.member_management.fields.name')),

            Column::make('contact_number')
                ->title(trans('cruds.member_management.fields.contact_number')),

            Column::make('email')
                ->title(trans('cruds.member_management.fields.email')),

            Column::make('status')
                ->title(trans('cruds.member_management.fields.status')),

            Column::make('created_at')
                ->title(trans('cruds.member_management.fields.created_at'))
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
        return 'member_users_' . date('YmdHis');
    }
}
