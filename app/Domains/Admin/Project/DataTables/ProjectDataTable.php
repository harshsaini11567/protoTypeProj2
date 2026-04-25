<?php

namespace App\Domains\Admin\Project\DataTables;

use App\Domains\Core\Project\Models\Project;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class ProjectDataTable extends DataTable
{
    public int $customPageLength = 10;

    /**
     * Build DataTable
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('name', function ($record) {
                return e($record->name);
            })

            ->editColumn('description', function ($record) {
                return $record->description ? e($record->description) : '—';
            })

            ->editColumn('status', function ($record) {
                return ucfirst($record->status); // Active / Inactive
            })

            ->editColumn('created_at', function ($record) {
                return $record->created_at
                    ? $record->created_at->format('d-M-Y h:i A')
                    : '—';
            })

            ->addColumn('action', function ($record) {
                $buttons = '<div class="action-col">';

                $buttons .= view('Components::action-button', [
                    'route'   => route('project.show', $record->uuid),
                    'class'   => 'btnViewProject',
                    'btnType' => 'view',
                ])->render();

                $buttons .= view('Components::action-button', [
                    'route'   => route('project.edit', $record->uuid),
                    'class'   => 'btnEditProject',
                    'btnType' => 'edit',
                ])->render();

                $buttons .= view('Components::action-button', [
                    'route'   => route('project.destroy', $record->uuid),
                    'class'   => 'deleteProjectBtn',
                    'btnType' => 'delete',
                ])->render();

                $buttons .= '</div>';

                return $buttons;
            })

            ->setRowId('id')

            //  Search support
            ->filterColumn('name', function ($query, $keyword) {
                $query->where('name', 'like', "%$keyword%");
            })

            ->filterColumn('description', function ($query, $keyword) {
                $query->where('description', 'like', "%$keyword%");
            })

            ->filterColumn('status', function ($query, $keyword) {
                $query->where('status', 'like', "%$keyword%");
            })

            ->filterColumn('created_at', function ($query, $keyword) {
                $query->whereRaw("DATE_FORMAT(created_at, '%d-%b-%Y %h:%i %p') LIKE ?", ["%$keyword%"]);
            })

            ->rawColumns(['action']);
    }

    /**
     * Query source
     */
    public function query(Project $model): QueryBuilder
    {
        return $model->newQuery();
    }

    /**
     * HTML Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('project-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(4) // created_at
            ->parameters([
                'pageLength' => $this->customPageLength,
                'responsive' => true,
                'pagingType' => 'simple_numbers',
                'language'   => [
                    'emptyTable' => 'No projects available',
                ],
            ]);
    }

    /**
     * Columns
     */
    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title('#')
                ->orderable(false)
                ->searchable(false),

            Column::make('name')->title('Project Name'),

            Column::make('description')->title('Description'),

            Column::make('status')->title('Status'),

            Column::make('created_at')->title('Created At'),

            Column::computed('action')
                ->title('Action')
                ->orderable(false)
                ->searchable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }

    /**
     * Export filename
     */
    protected function filename(): string
    {
        return 'projects_' . date('YmdHis');
    }
}