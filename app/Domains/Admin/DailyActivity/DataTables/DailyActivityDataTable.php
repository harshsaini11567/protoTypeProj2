<?php

namespace App\Domains\Admin\DailyActivity\DataTables;

use App\Domains\Core\DailyActivity\Models\DailyActivity;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class DailyActivityDataTable extends DataTable
{
    public int $customPageLength = 10;

    /**
     * Build the DataTable.
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('project', function ($record) {
                if ($record->project) {
                    if (strtolower($record->project->name) === 'other') {
                        return 'Other ( ' . e($record->other_description) . ' )';
                    }
                return e($record->project->title);
                }
                return e($record->other_description) ?? '—';
            })

            ->editColumn('report_date', function ($record) {
                return $record->report_date
                    ? $record->report_date->format(config('constant.date_format.date', 'd-M-Y'))
                    : '—';
            })

            ->editColumn('total_hours', function ($record) {
                $hours   = (int) $record->total_hours;
                $minutes = round(($record->total_hours - $hours) * 60);
                return sprintf('%02d:%02d', $hours, $minutes);
            })

            ->editColumn('created_at', function ($record) {
                return $record->created_at
                    ? $record->created_at->format(config('constant.date_format.date_time', 'd-M-Y h:i A'))
                    : '—';
            })

            ->addColumn('action', function ($record) {
                $buttons = '<div class="action-col">';

                if (Gate::check('daily_activity_show')) {
                    $buttons .= view('Components::action-button', [
                        'route'   => route('daily_activity.show', $record->uuid),
                        'class'   => 'btnViewActivity',
                        'btnType' => 'view',
                    ])->render();
                }

                // if (Gate::check('daily_activity_edit')) {
                //     $buttons .= view('Components::action-button', [
                //         'route'   => route('daily_activity.edit', $record->uuid),
                //         'class'   => 'btnEditActivity',
                //         'btnType' => 'edit',
                //     ])->render();
                // }

                // if (Gate::check('daily_activity_delete')) {
                //     $buttons .= view('Components::action-button', [
                //         'route'   => route('daily_activity.destroy', $record->uuid),
                //         'class'   => 'deleteActivityBtn',
                //         'btnType' => 'delete',
                //     ])->render();
                // }

                $buttons .= '</div>';
                return $buttons;
            })

            ->setRowId('id')

            ->filterColumn('project', function ($query, $keyword) {
                $query->whereHas('project', function ($q) use ($keyword) {
                   $q->where('title', 'like', "%$keyword%");
                })->orWhere('other_description', 'like', "%$keyword%");
            })

            ->filterColumn('report_date', function ($query, $keyword) {
                $query->whereRaw("DATE_FORMAT(daily_activities.report_date, '%d-%b-%Y') LIKE ?", ["%$keyword%"]);
            })

            ->filterColumn('created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time', '%d-%b-%Y %h:%i %p');
                $query->whereRaw("DATE_FORMAT(daily_activities.created_at, '$searchDateFormat') LIKE ?", ["%$keyword%"]);
            })

            ->rawColumns(['action']);
    }

    /**
     * Get query source of dataTable.
     */
    public function query(DailyActivity $model): QueryBuilder
    {
        return $model->with('project', 'user')->newQuery();
    }

    /**
     * Optional HTML builder.
     */
    public function html(): HtmlBuilder
    {
        $orderByColumn = 4; // sort by created_at by default
        $pagination    = PaginationSettings('daily_activity_pagination');

        return $this->builder()
            ->setTableId('daily-activity-table')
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
                    var columnCount = $("#daily-activity-table").find("th").length;

                    $("#daily-activity-table").data("has_data", hasData);
                    $("#daily-activity-table").attr("data-has_data", hasData);

                    if (!hasData) {
                        setTimeout(function(){
                            $("#daily-activity-table").find("th, td").css("display", "table-cell");
                            $("#daily-activity-table").find(".dt-empty").attr("colspan", columnCount);
                        }, 500);
                    }

                    $(window).on("resize", function () {
                        var hasData = $("#daily-activity-table").data("has_data");
                        if (!hasData) {
                            setTimeout(function(){
                                $("#daily-activity-table").find("th, td").css("display", "table-cell");
                                $("#daily-activity-table").find(".dt-empty").attr("colspan", columnCount);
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
     * Matches exactly: # | Project | Report Date | Work Hours | Created at | Action
     */
    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title('#')
                ->orderable(false)
                ->searchable(false)
                ->addClass('dt-sno'),

            Column::make('project')
                ->title('Project')
                ->name('project.title'),  // used for searching

            Column::make('report_date')
                ->title('Report Date'),

            Column::make('total_hours')
                ->title('Work Hours'),

            Column::make('created_at')
                ->title('Created at')
                ->addClass('dt-created_at'),

            Column::computed('action')
                ->orderable(false)
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    /**
     * Export filename.
     */
    protected function filename(): string
    {
        return 'daily_activities_' . date('YmdHis');
    }
}