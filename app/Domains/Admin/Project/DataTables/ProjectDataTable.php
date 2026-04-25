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

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            // TITLE
            ->editColumn('title', fn($row) => e($row->title))

            // CLIENT
            ->editColumn('client', fn($row) => $row->client ?? '—')

            // TYPE
            ->editColumn('type', function ($row) {
                return match ($row->type) {
                    'web' => '<span class="badge bg-primary">Web App</span>',
                    'mobile' => '<span class="badge bg-info">Mobile App</span>',
                    'both' => '<span class="badge bg-success">Web + Mobile</span>',
                    default => '—',
                };
            })

            // TECH STACK (JSON)
            ->editColumn('tech_stack', function ($row) {
                if (!$row->tech_stack) return '—';

                $data = is_array($row->tech_stack)
                    ? $row->tech_stack
                    : json_decode($row->tech_stack, true);

                return collect($data)->map(function ($tech) {
                    return "<span class='badge bg-secondary me-1'>{$tech}</span>";
                })->implode(' ');
            })

            // USERS
            ->editColumn('pre_sales_person', fn($row) => $row->preSalesPerson->name ?? '—')
            ->editColumn('post_sales_person', fn($row) => $row->postSalesPerson->name ?? '—')

            // DURATION
            ->editColumn('duration', function ($row) {
                return $row->duration_value . ' ' . ucfirst($row->duration_type);
            })

            // DATES
            ->editColumn('award_date', fn($row) => $row->award_date ?? '—')
            ->editColumn('estimated_delivery_date', fn($row) => $row->estimated_delivery_date ?? '—')

            // CREATED AT
            ->editColumn('created_at', fn($row) =>
                $row->created_at?->format('d-m-Y H:i') ?? '—'
            )

            // ACTION (KEEP YOUR EXISTING — NO CHANGE)
            ->addColumn('action', function ($row) {

                $buttons = '<div class="action-col">';

                $buttons .= view('Components::action-button', [
                    'route' => route('project.show', $row->uuid),
                    'class' => 'btnViewProject',
                    'btnType' => 'view',
                ])->render();

                $buttons .= view('Components::action-button', [
                    'route' => route('project.edit', $row->uuid),
                    'class' => 'btnEditProject',
                    'btnType' => 'edit',
                ])->render();

                $buttons .= view('Components::action-button', [
                    'route' => route('project.destroy', $row->uuid),
                    'class' => 'deleteProjectBtn',
                    'btnType' => 'delete',
                ])->render();

                $buttons .= '</div>';

                return $buttons;
            })

            ->rawColumns(['action', 'type', 'tech_stack']);
    }

    public function query(Project $model): QueryBuilder
    {
        return $model->newQuery()
            ->with(['preSalesPerson', 'postSalesPerson']);
    }

    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('project-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->parameters([
                'pageLength' => $this->customPageLength,
                'responsive' => true,
                'pagingType' => 'simple_numbers',
                'language' => [
                    'emptyTable' => 'No projects found',
                ],
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title('#')
                ->orderable(false)
                ->searchable(false),

            Column::make('title')->title('Project Title'),

            Column::make('client')->title('Client'),

            Column::make('type')->title('Type'),

            Column::make('tech_stack')->title('Tech Stack'),

            Column::make('pre_sales_person')->title('Pre Sales'),

            Column::make('post_sales_person')->title('Post Sales'),

            Column::make('duration')->title('Duration'),

            Column::make('award_date')->title('Awarded Date'),

            Column::make('estimated_delivery_date')->title('Estimated Delivery Date'),

            Column::make('created_at')->title('Created At'),

            Column::computed('action')
                ->title('Action')
                ->orderable(false)
                ->searchable(false)
                ->width(120)
                ->addClass('text-center'),
        ];
    }
}