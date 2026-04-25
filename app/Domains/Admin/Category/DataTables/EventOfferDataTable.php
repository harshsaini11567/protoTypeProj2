<?php

namespace App\Domains\Admin\Category\DataTables;

use App\Domains\Core\Category\Models\EventOffer;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class EventOfferDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query->with(['eventCategory'])->select('event_offers.*')))
            ->addIndexColumn()
            ->editColumn('created_at', function ($record) {
                return $record->created_at?->translatedFormat(config('constant.date_format.date_time')) ?? '-';
            })
            ->editColumn('name', function ($record) {
                return $record->name ? ucwords($record->name) : '-';
            })
            ->editColumn('eventCategory.name', function ($record) {
                return $record->eventCategory ? ucwords($record->eventCategory?->name) : '-';
            })
            
            ->addColumn('action', function ($record) {
                $buttons = '<div class="action-col">';

                if (Gate::check('event_offer_show')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('event-offers.show', $record->uuid),
                        'class' => 'btnViewEventOffer',
                        'btnType' => 'view',
                    ])->render();
                }

                if (Gate::check('event_offer_edit')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('event-offers.edit', $record->uuid),
                        'class' => 'btnEditEventOffer',
                        'btnType' => 'edit',
                    ])->render();
                }

                if (Gate::check('event_offer_delete')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('event-offers.destroy', $record->uuid),
                        'class' => 'deleteEventOfferBtn',
                        'btnType' => 'delete',
                    ])->render();
                }
                $buttons .= '</div>';
                return $buttons;
            })
            ->setRowId('id')
            ->rawColumns(['action']);
    }

    public function query(EventOffer $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        $pagination = PaginationSettings('category_pagination');

        return $this->builder()
            ->setTableId('event_offer-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(2, 'desc')
            ->selectStyleSingle()
            ->lengthMenu($pagination['lengthMenu'])
            ->parameters([
                'pageLength' => $pagination['pageLength'],
                'responsive' => true,
                'pagingType' => 'simple_numbers',
                'language' => [
                    'emptyTable' => trans('cruds.datatable.data_not_found'),
                ],
                'drawCallback' => 'function(settings) {
                    var api = this.api();
                    var data = api.rows({ page: "current" }).data();
                    var hasData = data.length > 0;
                    var columnCount = $("#event_offer-table").find("th").length;
                    $("#event_offer-table").data("has_data", hasData);
                    if (!hasData) {
                        setTimeout(function(){
                            $("#event_offer-table").find("th, td").css("display", "table-cell");
                            $("#event_offer-table").find(".dt-empty").attr("colspan", columnCount);
                        }, 500);
                    }
                    $(window).on("resize", function () {
                        if (!$("#event_offer-table").data("has_data")) {
                            setTimeout(function(){
                                $("#event_offer-table").find("th, td").css("display", "table-cell");
                                $("#event_offer-table").find(".dt-empty").attr("colspan", columnCount);
                            }, 500);
                        }
                    });
                }'
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')->title(trans('global.sno'))->orderable(false)->searchable(false),
            Column::make('name')->title(trans('cruds.event_offer.fields.name')),
            Column::make('eventCategory.name')->title(trans('cruds.event_offer.fields.category_id')),
            Column::make('created_at')->title(trans('cruds.event_offer.fields.created_at')),
            Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(200)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'event_offer_' . date('YmdHis');
    }
}
