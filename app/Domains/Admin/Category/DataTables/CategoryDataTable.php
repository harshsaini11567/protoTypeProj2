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
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query->with('parent')))
            ->addIndexColumn()

            // =========================
            // CATEGORY NAME (INDENTED)
            // =========================
            ->editColumn('name', function ($row) {

                if ($row->parent_id) {
                    return '↳ ' . ucwords($row->name);
                }

                return '<strong>' . ucwords($row->name) . '</strong>';
            })

            // =========================
            // PARENT CATEGORY
            // =========================
            ->editColumn('parent', function ($row) {
                return $row->parent ? ucwords($row->parent->name) : '-';
            })

            // =========================
            // TYPE (CATEGORY / SUBCATEGORY)
            // =========================
            ->editColumn('type', function ($row) {
                return $row->parent_id
                    ? '<span class="badge bg-info">Sub Category</span>'
                    : '<span class="badge bg-success">Category</span>';
            })

            // =========================
            // CREATED AT
            // =========================
            ->editColumn('created_at', function ($row) {
                return $row->created_at?->format('d-m-Y H:i') ?? '-';
            })

            // =========================
            // ACTION BUTTONS
            // =========================
            ->addColumn('action', function ($row) {

                $buttons = '<div class="action-col">';

                if (Gate::check('category_show')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('categories.show', $row->uuid),
                        'class' => 'btnViewCategory',
                        'btnType' => 'view',
                    ])->render();
                }

                if (Gate::check('category_edit')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('categories.edit', $row->uuid),
                        'class' => 'btnEditCategory',
                        'btnType' => 'edit',
                    ])->render();
                }

                if (Gate::check('category_delete')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('categories.destroy', $row->uuid),
                        'class' => 'deleteCategoryBtn',
                        'btnType' => 'delete',
                    ])->render();
                }

                $buttons .= '</div>';

                return $buttons;
            })

            ->rawColumns(['name', 'type', 'action']);
    }

    // =========================
    // QUERY (PARENT → CHILD ORDER)
    // =========================
    public function query(Category $model): QueryBuilder
    {
        return $model->newQuery()
            ->with('parent')
            ->orderByRaw('
                COALESCE(parent_id, id) ASC,
                parent_id IS NOT NULL ASC,
                name ASC
            ');
    }

    // =========================
    // HTML CONFIG
    // =========================
    public function html(): HtmlBuilder
    {
        $pagination = PaginationSettings('category_pagination');

        return $this->builder()
            ->setTableId('categories-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->lengthMenu($pagination['lengthMenu'])
            ->parameters([
                'pageLength' => $pagination['pageLength'],
                'responsive' => true,
                'pagingType' => 'simple_numbers',

                'language' => [
                    'emptyTable' => 'No categories found'
                ],
            ]);
    }

    // =========================
    // COLUMNS
    // =========================
    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title('S.No')
                ->orderable(false)
                ->searchable(false),

            Column::make('name')->title('Category Name'),

            Column::make('parent')->title('Parent Category'),

            Column::make('type')->title('Type'),

            Column::make('created_at')->title('Created At'),

            Column::computed('action')
                ->title('Action')
                ->orderable(false)
                ->searchable(false)
                ->exportable(false)
                ->printable(false)
                ->width(150)
                ->addClass('text-center'),
        ];
    }

    // =========================
    // FILE NAME EXPORT
    // =========================
    protected function filename(): string
    {
        return 'Categories_' . date('YmdHis');
    }
}