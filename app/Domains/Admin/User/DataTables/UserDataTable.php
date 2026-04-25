<?php

namespace App\Domains\Admin\User\DataTables;

use App\Domains\Core\User\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable; // ✅ CORRECT for v13 — same as v9/v10/v11/v12

class UserDataTable extends DataTable
{
    public int $customPageLength = 10;

    /**
     * Build the DataTable.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query->select('users.*')->with('roles')))
            ->addIndexColumn()

            ->editColumn('created_at', function ($record) {
                return $record->created_at->format(config('constant.date_format.date_time'));
            })

            ->editColumn('name', function ($record) {
                return $record->name ? ucwords($record->name) : '';
            })

            ->editColumn('roles.name', function ($record) {
                $role = $record->roles ? $record->roles()->first() : null;
                return $role ? $role->name : '';
            })

            ->editColumn('status', function ($record) {
                $checkedStatus = ($record->status === 'active') ? 'checked' : '';
                return '
                    <div class="checkbox switch">
                        <label>
                            <input
                                type="checkbox"
                                class="switch-control user_status_cb"
                                ' . $checkedStatus . '
                                data-user_id="' . $record->uuid . '"
                            />
                            <span
                                class="switch-label"
                                data-active="' . trans('global.active') . '"
                                data-inactive="' . trans('global.inactive') . '"
                            ></span>
                        </label>
                    </div>';
            })

            ->addColumn('action', function ($record) {
                $buttons = '<div class="action-col">';

                if (Gate::check('user_change_password')) {
                    $buttons .= view('Components::action-button', [
                        'route'   => route('users.change-password', $record->uuid),
                        'class'   => 'btnChangePassword',
                        'btnType' => 'change_password',
                    ])->render();
                }

                if (Gate::check('user_show')) {
                    $buttons .= view('Components::action-button', [
                        'route'   => route('users.show', $record->uuid),
                        'class'   => 'btnViewUser',
                        'btnType' => 'view',
                    ])->render();
                }

                if (Gate::check('user_edit')) {
                    $buttons .= view('Components::action-button', [
                        'route'   => route('users.edit', $record->uuid),
                        'class'   => 'btnEditUser',
                        'btnType' => 'edit',
                    ])->render();
                }

                if (Gate::check('user_delete')) {
                    $buttons .= view('Components::action-button', [
                        'route'   => route('users.destroy', $record->uuid),
                        'class'   => 'deleteUserBtn',
                        'btnType' => 'delete',
                    ])->render();
                }

                $buttons .= '</div>';
                return $buttons;
            })

            ->setRowId('id')

            ->filterColumn('created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(users.created_at, '$searchDateFormat') LIKE ?", ["%$keyword%"]);
            })

            ->filterColumn('status', function ($query, $keyword) {
                $lower = strtolower($keyword);
                $statusSearch = null;
                if (Str::contains('active', $lower)) {
                    $statusSearch = 'active';
                } elseif (Str::contains('inactive', $lower)) {
                    $statusSearch = 'inactive';
                }
                $query->where('status', $statusSearch);
            })

            ->rawColumns(['action', 'status']);
    }

    /**
     * Get query source of dataTable.
     */
    public function query(User $model): QueryBuilder
    {
        return $model->whereHas('roles', function ($q) {
            $q->whereNotIn('id', [
                config('constant.roles.super_admin'),
                config('constant.roles.host'),
                config('constant.roles.member'),
            ]);
        })->newQuery();
    }

    /**
     * Optional HTML builder.
     */
    public function html(): HtmlBuilder
    {
        $orderByColumn = 7;
        $pagination    = PaginationSettings('user_pagination');

        return $this->builder()
            ->setTableId('user-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy($orderByColumn)
            ->selectStyleSingle()
            ->lengthMenu($pagination['lengthMenu'])
            ->parameters([
                'pageLength' => $pagination['pageLength'],
                'responsive' => true,
                'pagingType' => 'simple_numbers',
                'language'   => [
                    'emptyTable' => 'No records available',
                ],
                'drawCallback' => 'function(settings) {
                    var api = this.api();
                    var data = api.rows({ page: "current" }).data();
                    var hasData = data.length > 0;
                    var columnCount = $("#user-table").find("th").length;

                    $("#user-table").data("has_data", hasData);
                    $("#user-table").attr("data-has_data", hasData);

                    if (!hasData) {
                        setTimeout(function(){
                            $("#user-table").find("th, td").css("display", "table-cell");
                            $("#user-table").find(".dt-empty").attr("colspan", columnCount);
                        }, 500);
                    }

                    $(window).on("resize", function () {
                        var hasData = $("#user-table").data("has_data");
                        if (!hasData) {
                            setTimeout(function(){
                                $("#user-table").find("th, td").css("display", "table-cell");
                                $("#user-table").find(".dt-empty").attr("colspan", columnCount);
                            }, 500);
                        }
                    });

                    var pageLength = api.page.len();
                    var recordsTotal = api.page.info().recordsTotal;

                    if (recordsTotal > pageLength) {
                        $(this).closest(".dt-container").find(".dt-paging.paging_simple_numbers").show();
                    } else {
                        $(this).closest(".dt-container").find(".dt-paging.paging_simple_numbers").hide();
                    }
                }',
            ]);
    }

    /**
     * Get columns definition.
     */
    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title(trans('global.sno'))
                ->orderable(false)
                ->searchable(false)
                ->addClass('dt-sno'),

            Column::make('name')
                ->title(trans('cruds.user.fields.name')),

            Column::make('roles.name')
                ->title(trans('cruds.user.fields.role')),

            Column::make('contact_number')
                ->title(trans('cruds.user.fields.contact_number')),

            Column::make('email')
                ->title(trans('cruds.user.fields.email')),

            Column::make('status')
                ->title(trans('cruds.user.fields.status')),

            Column::make('created_at')
                ->title(trans('cruds.user.fields.created_at'))
                ->addClass('dt-created_at'),

            Column::computed('action')
                ->orderable(false)
                ->exportable(false)
                ->printable(false)
                ->width(300)
                ->addClass('text-center'),
        ];
    }

    /**
     * Export filename.
     */
    protected function filename(): string
    {
        return 'users_' . date('YmdHis');
    }
}