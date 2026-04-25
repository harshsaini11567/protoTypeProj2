<?php

namespace App\Domains\Admin\Category\DataTables;

use App\Domains\Core\Category\Models\Category;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class CategoryDataTable extends DataTable
{
    public $customPageLength = 10;

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query->with(['creator', 'updater', 'deleter'])))
            ->addIndexColumn()
            ->editColumn('created_at', function ($record) {
                return $record->created_at?->translatedFormat(config('constant.date_format.date_time')) ?? '-';
            })
            ->editColumn('name', function ($record) {
                return $record->name ? ucwords($record->name) : '-';
            })
            ->editColumn('created_by', function ($record) {
                return $record->creator ? ucwords($record->creator->name) : '-';
            })
            ->editColumn('updated_by', function ($record) {
                return $record->updater ? ucwords($record->updater->name) : '-';
            })
            ->editColumn('deleted_by', function ($record) {
                return $record->deleter ? ucwords($record->deleter->name) : '-';
            })
            ->addColumn('action', function ($record) {
                $buttons = '<div class="action-col">';

                if (Gate::check('category_show')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('categories.show', $record->uuid),
                        'class' => 'btnViewCategory',
                        'btnType' => 'view',
                    ])->render();
                }

                if (Gate::check('category_edit')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('categories.edit', $record->uuid),
                        'class' => 'btnEditCategory',
                        'btnType' => 'edit',
                    ])->render();
                }

                if (Gate::check('category_delete')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('categories.destroy', $record->uuid),
                        'class' => 'deleteCategoryBtn',
                        'btnType' => 'delete',
                    ])->render();
                }
                $buttons .= '</div>';
                return $buttons;
            })
            ->setRowId('id')
            ->rawColumns(['action']);
    }

    public function query(Category $model): QueryBuilder
    {
        return $model->newQuery();
    }

    public function html(): HtmlBuilder
    {
        $pagination = PaginationSettings('category_pagination');

        return $this->builder()
            ->setTableId('categories-table')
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
                    var columnCount = $("#categories-table").find("th").length;
                    $("#categories-table").data("has_data", hasData);
                    if (!hasData) {
                        setTimeout(function(){
                            $("#categories-table").find("th, td").css("display", "table-cell");
                            $("#categories-table").find(".dt-empty").attr("colspan", columnCount);
                        }, 500);
                    }
                    $(window).on("resize", function () {
                        if (!$("#categories-table").data("has_data")) {
                            setTimeout(function(){
                                $("#categories-table").find("th, td").css("display", "table-cell");
                                $("#categories-table").find(".dt-empty").attr("colspan", columnCount);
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
            Column::make('name')->title(trans('cruds.category.fields.name')),
            // Column::make('created_by')->title(trans('cruds.category.fields.created_by')),
            // Column::make('updated_by')->title(trans('cruds.category.fields.updated_by')),
            // Column::make('deleted_by')->title(trans('cruds.category.fields.deleted_by')),
            Column::make('created_at')->title(trans('cruds.category.fields.created_at')),
            Column::computed('action')->orderable(false)->exportable(false)->printable(false)->width(200)->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'Categories_' . date('YmdHis');
    }
}
