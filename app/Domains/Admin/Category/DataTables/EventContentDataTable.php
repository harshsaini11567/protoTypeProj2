<?php

namespace App\Domains\Admin\Category\DataTables;

use App\Domains\Core\Event\Models\EventContent;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;

class EventContentDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('event_name', fn($record) => $record->event?->name ?? '-')
            ->addColumn('host', fn($record) => $record->event?->createdBy?->name ?? '-')
            ->editColumn('title', fn($record) => $record->title ? ucwords($record->title) : '-')
            // ->editColumn('description', fn($record) => $record->description ? ucfirst(strip_tags($record->description)) : '-')  
            ->editColumn('description', function ($record) {
                if (!$record->description) return '-';

                $words = preg_split('/\s+/u', $record->description, -1, PREG_SPLIT_NO_EMPTY);
                $wordCount = count($words);
                $shortDescription = implode(' ', array_slice($words, 0, 5)); // first 5 words

                if ($wordCount > 5) {
                    return '<div style="max-width:250px; white-space:normal; word-break:break-word; vertical-align:top;">
                                <div class="remark-short" style="display:block;">' . e($shortDescription) . '...</div>
                                <div class="remark-full" style="display:none;">' . e($record->description) . '</div>
                                <a href="javascript:void(0);" class="toggle-remark">Show more</a>
                            </div>';
                } else {
                    return '<div style="max-width:250px; white-space:normal; word-break:break-word; vertical-align:top;">' . e($record->description) . '</div>';
                }

                // $desc = ucfirst(strip_tags($record->description));
                // return '<div style="max-width: 250px; white-space: normal; word-wrap: break-word;">' . e($desc) . '</div>';
            })

            ->editColumn('status', function ($record) {
                $status = strtolower($record->status);

                if ($status === 'pending') {
                    return '
                        <div class="d-flex gap-1">
                            <button type="button" class="btn btn-sm btn-success member_approval_status user_approval_status"
                                data-status="1"
                                data-member_id="' . $record->uuid . '"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                data-bs-title="Approve">
                                <i class="ri-check-line"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-danger member_approval_status user_approval_status"
                                data-status="2"
                                data-member_id="' . $record->uuid . '"
                                data-bs-toggle="tooltip"
                                data-bs-placement="top"
                                data-bs-title="Reject">
                                <i class="ri-close-line"></i>
                            </button>
                        </div>';
                }

                if ($status === 'approved') {
                    return '<div><span class="badge bg-success">Approved</span></div>';
                }

                if ($status === 'reject') {
                    return '<div><span class="badge bg-danger">Rejected</span></div>';
                }

                return '<div><span class="badge bg-secondary">' . ucfirst($record->status) . '</span></div>';
            })

            ->editColumn('created_at', fn($record) =>
                $record->created_at?->translatedFormat(config('constant.date_format.date_time')) ?? '-'
            )

            ->addColumn('action', function ($record) {
                $buttons = '<div class="action-col">';
                if (Gate::check('event_content_show')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('event-contents.show', $record->uuid),
                        'btnType' => 'view',
                        'class' => 'btnViewEventContent',
                    ])->render();
                }

                if (Gate::check('event_content_delete')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('event-contents.destroy', $record->uuid),
                        'btnType' => 'delete',
                        'class' => 'deleteEventContentBtn',
                    ])->render();
                }

                $buttons .= '</div>';
                return $buttons;
            })
            ->filterColumn('event_name', function ($query, $keyword) {
                $query->whereHas('event', function ($q) use ($keyword) {
                    $q->where('name', 'LIKE', "%{$keyword}%");
                });
            })
            ->filterColumn('host', function ($query, $keyword) {
                $query->whereHas('event.createdBy', function ($q) use ($keyword) {
                    $q->where('name', 'LIKE', "%{$keyword}%");
                });
            })

            ->orderColumn('event_name', function ($query, $order) {
                $query->join('events', 'event_contents.event_id', '=', 'events.id')
                    ->orderBy('events.name', $order)
                    ->select('event_contents.*');
            })
            ->orderColumn('host', function ($query, $order) {
                $query->join('events as e2', 'event_contents.event_id', '=', 'e2.id')
                    ->join('users as u2', 'e2.created_by', '=', 'u2.id')
                    ->orderBy('u2.name', $order)
                    ->select('event_contents.*');
            })
            ->rawColumns(['action', 'status','description'])
            ->setRowId('id');
    }

    public function query(EventContent $model): QueryBuilder
    {
        return $model->newQuery()->with(['event', 'event.createdBy']);
    }

    public function html(): HtmlBuilder
    {
        $pagination = PaginationSettings('category_pagination');

        return $this->builder()
            ->setTableId('event_content-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(6, 'desc')
            ->selectStyleSingle()
            ->lengthMenu($pagination['lengthMenu'])
            ->parameters([
                'pageLength' => $pagination['pageLength'],
                'responsive' => true,
                'language' => ['emptyTable' => trans('cruds.datatable.data_not_found')],
            ]);
    }

    public function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')->title(trans('global.sno'))->orderable(false)->searchable(false),
            Column::make('event_name')->title(trans('cruds.event_content.fields.event_name')),
            Column::make('host')->title(trans('cruds.event_content.fields.host')),
            Column::make('title')->title(trans('cruds.event_content.fields.title')),
            Column::make('description')->title(trans('cruds.event_content.fields.description')),
            Column::make('status')->title(trans('cruds.event_content.fields.status')),
            Column::make('created_at')->title(trans('cruds.event_content.fields.created_at')),
            Column::computed('action')
                ->title(trans('global.action'))
                ->orderable(false)
                ->exportable(false)
                ->printable(false)
                ->width(150)
                ->addClass('text-center'),
        ];
    }

    protected function filename(): string
    {
        return 'event_contents_' . date('YmdHis');
    }
}
