<?php

namespace App\Domains\Admin\VenueType\DataTables;

use App\Domains\Core\VenueType\Models\VenueType;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class VenueTypeDataTable extends DataTable
{
    public $customPageLength = 10;

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query->select('venue_types.*')))
            ->addIndexColumn()
            ->editColumn('created_at', function ($record) {
                return $record->created_at?->translatedFormat(config('constant.date_format.date_time')) ?? '-';
            })
            ->editColumn('name', function ($record) {
                return $record->name ? ucwords($record->name) : '-';
            })
            
            ->addColumn('action', function ($record) {
                $buttons = '<div class="action-col">';

                if (Gate::check('venue_type_show')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('venue-types.show', $record->uuid),
                        'class' => 'btnViewVenueType',
                        'btnType' => 'view',
                    ])->render();
                }

                if (Gate::check('venue_type_edit')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('venue-types.edit', $record->uuid),
                        'class' => 'btnEditVenueType',
                        'btnType' => 'edit',
                    ])->render();
                }

                if (Gate::check('venue_type_delete')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('venue-types.destroy', $record->uuid),
                        'class' => 'deleteVenueTypeBtn',
                        'btnType' => 'delete',
                    ])->render();
                }
                $buttons .= '</div>';
                return $buttons;
            })
            ->setRowId('id')
            ->rawColumns(['action']);
    }

    public function query(VenueType $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        $pagination = PaginationSettings('VenueType_pagination');

        return $this->builder()
            ->setTableId('venueTypes-table')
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
                    var columnCount = $("#venueTypes-table").find("th").length;
                    $("#venueTypes-table").data("has_data", hasData);
                    if (!hasData) {
                        setTimeout(function(){
                            $("#venueTypes-table").find("th, td").css("display", "table-cell");
                            $("#venueTypes-table").find(".dt-empty").attr("colspan", columnCount);
                        }, 500);
                    }
                    $(window).on("resize", function () {
                        if (!$("#venueTypes-table").data("has_data")) {
                            setTimeout(function(){
                                $("#venueTypes-table").find("th, td").css("display", "table-cell");
                                $("#venueTypes-table").find(".dt-empty").attr("colspan", columnCount);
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
            Column::make('name')->title(trans('cruds.venue_type.fields.name')),
            Column::make('created_at')->title(trans('cruds.venue_type.fields.created_at')),
            Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(200)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'VenueTypes_' . date('YmdHis');
    }
}
