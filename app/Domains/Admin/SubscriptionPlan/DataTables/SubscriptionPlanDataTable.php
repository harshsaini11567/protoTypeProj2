<?php

namespace App\Domains\Admin\SubscriptionPlan\DataTables;

use App\Domains\Core\SubscriptionPlan\Models\SubscriptionPlan;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class SubscriptionPlanDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('created_at', function($record) {
                return $record->created_at->translatedFormat(config('constant.date_format.date_time'));
            })
            ->editColumn('name', function($record){
                return $record->name ? ucwords($record->name) : '-';
            })
            ->editColumn('price', function($record){
                return $record->price ? formatPrice($record->price, $record->currency) : '-';
            })
            ->addColumn('action', function ($record) {
                $actionHtml = '<div class="action-col">';
                // View button for all users who have permission

                if ($record) {
                    if (Gate::check('subscription_plan_show')) {
                        $actionHtml .= view('Components::action-button', [
                            'route' => route('subscription-plans.show', $record->id),
                            'class' => 'btnViewSubscriptionPlan',
                            'btnType' => 'view',
                        ])->render();
                    }

                    if (Gate::check('subscription_plan_edit')) {
                        $actionHtml .= view('Components::action-button', [
                            'route' => route('subscription-plans.edit', $record->id),
                            'class' => '',
                            'btnType' => 'edit',
                        ])->render();
                    }

                    // if (Gate::check('subscription_plan_delete')) {
                    //     $actionHtml .= view('Components::action-button', [
                    //         'route' => route('subscription-plans.destroy', $record->id),
                    //         'class' => 'deleteRecordBtn',
                    //         'btnType' => 'delete',
                    //     ])->render();
                    // }
                }
                $actionHtml .= '</div>';
                return $actionHtml;
            })
            ->setRowId('id')
            ->filterColumn('created_at', function ($query, $keyword) {
                $searchDateFormat = config('constant.search_date_format.date_time');
                $query->whereRaw("DATE_FORMAT(created_at,'$searchDateFormat') like ?", ["%$keyword%"]); //date_format when searching using date
            })
            ->rawColumns(['action', 'subscription_plan_status']);
    }

    public function query(SubscriptionPlan $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        $orderByColumn = 2;   
        return $this->builder()
            ->setTableId('subscription-plans-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy($orderByColumn,'desc') 
            ->selectStyleSingle()
            ->lengthMenu([ 
                    [10, 25, 50, 100, /*-1*/],
                    [10, 25, 50, 100, /*'All'*/]
                ])
            ->parameters([
                // 'pageLength' => $pagination['pageLength'],
                'responsive' => true, // keep responsive enabled
                'pagingType' => 'simple_numbers',
                'language' => [
                    "sZeroRecords" => trans('cruds.datatable.data_not_found'),
                    "sProcessing" => trans('cruds.datatable.processing'),
                    "sLengthMenu" => trans('cruds.datatable.show') . " _MENU_ " . trans('cruds.datatable.entries'),
                    "sInfo" =>  config('app.locale') == 'en' ?
                        trans('cruds.datatable.showing') . " _START_ " . trans('cruds.datatable.to') . " _END_ " . trans('cruds.datatable.of') . " _TOTAL_ " . trans('cruds.datatable.records') :
                        trans('cruds.datatable.showing') . "_TOTAL_" . trans('cruds.datatable.to') . trans('cruds.datatable.of') . "_START_-_END_" . trans('cruds.datatable.records'),
                    "sInfoEmpty" => trans('cruds.datatable.showing') . " 0 " . trans('cruds.datatable.to') . " 0 " . trans('cruds.datatable.of') . " 0 " . trans('cruds.datatable.records'),
                    "search" => trans('cruds.datatable.search'),
                    "sEmptyTable" => trans('cruds.datatable.data_not_found'),
                    "paginate" => [
                        "first" => trans('cruds.datatable.first'),
                        "last" => trans('cruds.datatable.last'),
                        "next" =>  trans('cruds.datatable.next'),
                        "previous" =>  trans('cruds.datatable.previous'),
                    ],
                    "autoFill" => [
                        "cancel" => trans('global.cancel'),
                    ],

                ],
                'drawCallback' => 'function(settings) {
                    var api = this.api();
                    var data = api.rows({ page: "current" }).data();
 
                    var hasData = data.length > 0;
                    var columnCount = $("#subscription-plans-table").find("th").length;
                    // Store state globally
                    $("#subscription-plans-table").data("has_data", hasData);
                    $("#subscription-plans-table").attr("data-has_data", hasData);
 
                    // If there are no records, disable Responsive child rows
                    if (!hasData) {
                       setTimeout(function(){
                                $("#subscription-plans-table").find("th, td").css("display", "table-cell");
                                $("#subscription-plans-table").find(".dt-empty").attr("colspan", columnCount);
                            }, 500);
                    }
 
                    $(window).on("resize", function () {
                        var hasData = $("#subscription-plans-table").data("has_data");
 
                        if (!hasData) {
                            // Ensure all columns remain visible on resize if no data
                           setTimeout(function(){
                                $("#subscription-plans-table").find("th, td").css("display", "table-cell");
                                $("#subscription-plans-table").find(".dt-empty").attr("colspan", columnCount);
                            }, 500);
                        }
                    });
 
                    var rows = data.length;
                    var pageLength = api.page.len();
                    var recordsTotal = api.page.info().recordsTotal;
                    if (recordsTotal > pageLength) {
                        $(this).closest(".dt-container").find(".dt-paging.paging_simple_numbers").show();
                    } else {
                        $(this).closest(".dt-container").find(".dt-paging.paging_simple_numbers").hide();
                    }
                }'
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')->title(trans('global.sno'))->orderable(false)->searchable(false)->width(30)->addClass('dt-sno'),
            Column::make('name')->title(trans('cruds.subscription_plan.fields.name')),
            Column::make('price')->title(trans('cruds.subscription_plan.fields.price')),
            Column::make('created_at')->title(trans('cruds.subscription_plan.fields.created_at')),
            Column::computed('action')->orderable(false)->title(trans('global.action'))
                ->exportable(false)
                ->printable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'SubscriptionPlans' . date('YmdHis');
    }
}
