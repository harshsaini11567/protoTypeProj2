<?php

namespace App\Domains\Admin\Category\DataTables;

use App\Domains\Core\Event\Models\Event;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;

class EventDataTable extends DataTable
{
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->addColumn('host', fn($record) => $record->createdBy?->name ?? '-')
            ->addColumn('category', fn($record) => $record->category?->name ?? '-')
            ->addColumn('city', fn($record) => $record->eventLocation?->name ?? '-')
            ->editColumn('description', fn($record) => $record->description ? strip_tags($record->description) : '-')
            ->editColumn('event_date_time', fn($record) => $record->event_date_time ? $record->event_date_time->format(config('constant.frontend_date_format.date_time')) : '-')
            ->editColumn('event_end_date_time', fn($record) => $record->event_end_date_time ? $record->event_end_date_time->format(config('constant.frontend_date_format.date_time')) : '-')
            ->editColumn('status', function ($record) {

                $status = strtolower($record->status);
                $isUpcoming = $record->event_date_time > now();

                if ($status === 'pending' && $isUpcoming) {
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
                    return '<span class="badge bg-success">Approved</span>';
                }

                if ($status === 'reject') {
                    return '<span class="badge bg-danger">Rejected</span>';
                }
                // Pending but not upcoming (Active or Past)
                if ($status === 'pending' && !$isUpcoming) {
                    return '
                        <span class="badge bg-secondary"
                            data-bs-toggle="tooltip"
                            data-bs-placement="top"
                            title="Approval is not possible because event type is active or past">
                            Action Expired
                        </span>
                    ';
                }

                return '-';
            })
            ->addColumn('event_type', function ($record) {

                if ($record->event_date_time > now()) {
                    return '<span class="badge bg-warning">Upcoming</span>';
                }

                if ($record->event_date_time <= now() && $record->event_end_date_time >= now()) {
                    return '<span class="badge bg-success">Active</span>';
                }

                if ($record->event_end_date_time < now()) {
                    return '<span class="badge bg-primary">Past</span>';
                }

                return '-';
            })

            ->editColumn('created_at', function ($record) {
                return $record->created_at
                    ? $record->created_at->format(config('constant.frontend_date_format.date_time'))
                    : '-';
            })
            ->addColumn('action', function ($record) {
                $buttons = '<div class="action-col">';

                if (Gate::check('event_show')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('events.show', $record->uuid),
                        'btnType' => 'view',
                        'class' => 'btnViewEvent',
                    ])->render();
                }

                $isUpcoming = $record->event_date_time > now();
                if (Gate::check('event_delete') && $isUpcoming) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('events.destroy', $record->uuid),
                        'class' => 'deleteEventBtn',
                        'btnType' => 'delete',
                    ])->render();
                }

                if (Gate::check('event_member_access')) {
                    if ($record->total_members_count > 0) {
                        $buttons .= view('Components::action-button', [
                            'route' => route('event-members.index', ['event' => $record->name, 'event_id' => $record->id]),
                            'btnType' => 'view_members',
                            'class' => '',
                            'title' => $record->total_members_count . ' ' . Str::plural('Member', $record->total_members_count),
                        ])->render();
                    }
                }

                $buttons .= '</div>';
                return $buttons;
            })
            ->filter(function ($query) {

                $search = request()->input('search.value');

                if (!$search) {
                    return;
                }

                $search = trim(strtolower($search));
                $now = now();

                $query->where(function ($q) use ($search, $now) {

                    $q->orWhere('events.name', 'like', "%{$search}%");
                    $q->orWhere('categories.name', 'like', "%{$search}%");
                    $q->orWhere('hosts.name', 'like', "%{$search}%");
                    $q->orWhere('event_locations.name', 'like', "%{$search}%");
                    $q->orWhereRaw("DATE_FORMAT(events.event_date_time, '%d %b %Y %h:%i %p') LIKE ?", ["%{$search}%"]);
                    $q->orWhereRaw("DATE_FORMAT(events.event_end_date_time, '%d %b %Y %h:%i %p') LIKE ?", ["%{$search}%"]);
                    $q->orWhereRaw("DATE_FORMAT(events.created_at, '%d %b %Y %h:%i %p') LIKE ?", ["%{$search}%"]);

                    // STATUS
                    if (str_contains('approved', $search)) {
                        $q->orWhere('events.status', 'approved');
                    }
                    if (str_contains('reject', $search)) {
                        $q->orWhereIn('events.status', ['reject', 'rejected']);
                    }
                    if (str_contains('pending', $search)) {
                        $q->orWhere(function ($sub) use ($now) {
                            $sub->where('events.status', 'pending')
                                ->where('events.event_date_time', '>', $now);
                        });
                    }
                    if (
                        str_contains('action expired', $search) ||
                        str_contains('expired', $search)
                    ) {
                        $q->orWhere(function ($sub) use ($now) {
                            $sub->where('events.status', 'pending')
                                ->where('events.event_date_time', '<=', $now);
                        });
                    }

                    // EVENT TYPE
                    if (str_contains('upcoming', $search)) {
                        $q->orWhere('events.event_date_time', '>', $now);
                    }

                    if (str_contains('active', $search)) {
                        $q->orWhere(function ($sub) use ($now) {
                            $sub->where('events.event_date_time', '<=', $now)
                                ->where('events.event_end_date_time', '>=', $now);
                        });
                    }

                    if (str_contains('past', $search)) {
                        $q->orWhere('events.event_end_date_time', '<', $now);
                    }
                });
            })
            ->orderColumn('category', function ($query, $order) {
                $query->orderBy('categories.name', $order);
            })
            ->orderColumn('host', function ($query, $order) {
                $query->orderBy('hosts.name', $order);
            })
            ->orderColumn('city', function ($query, $order) {
                $query->orderBy('event_locations.name', $order);
            })
            ->orderColumn('event_date_time', function ($query, $order) {
                $query->orderBy('events.event_date_time', $order);
            })
            ->orderColumn('event_end_date_time', function ($query, $order) {
                $query->orderBy('events.event_end_date_time', $order);
            })
            ->orderColumn('created_at', function ($query, $order) {
                $query->orderBy('events.created_at', $order);
            })

            ->orderColumn('event_type', function ($query, $order) {

                $now = now()->format('Y-m-d H:i:s');

                $query->orderByRaw("
                    CASE
                        WHEN events.event_date_time > '{$now}' THEN 1      -- Upcoming
                        WHEN events.event_date_time <= '{$now}'
                            AND events.event_end_date_time >= '{$now}' THEN 2  -- Active
                        WHEN events.event_end_date_time < '{$now}' THEN 3  -- Past
                        ELSE 4
                    END {$order}
                ");
            })


            ->rawColumns(['action', 'status', 'event_type']);
    }

    public function query(Event $model): QueryBuilder
    {
        $query = $model->newQuery()
            ->select('events.*', 'events.name as event_name', 'categories.name as category_name', 'hosts.name as host_name')
            ->leftJoin('categories', 'events.category_id', '=', 'categories.id')
            ->leftJoin('users as hosts', 'events.created_by', '=', 'hosts.id')
            ->leftjoin('event_locations', 'events.location', '=', 'event_locations.id')
            ->with(['category', 'createdBy']);

        $status = request()->get('status');

        // ACTIVE EVENTS
        if ($status === 'active_events') {
            $query->where('events.event_date_time', '<=', now())
                ->where('events.event_end_date_time', '>=', now());
        }
        return $query;
    }

    // public function html(): HtmlBuilder
    // {
    //     return $this->builder()
    //         ->setTableId('events-table')
    //         ->columns($this->getColumns())
    //         ->minifiedAjax()
    //         ->orderBy(8, 'desc');
    // }

    public function html(): HtmlBuilder
    {
        $pagination = PaginationSettings('events-table');

        return $this->builder()
            ->setTableId('events-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(8) // created_at index
            ->selectStyleSingle()
            ->lengthMenu($pagination['lengthMenu'])
            ->parameters([
                'pageLength' => $pagination['pageLength'],
                'responsive' => true,
                'pagingType' => 'simple_numbers',
                'language' => ['emptyTable' => 'No records available'],
            ]);
    }

    public function getColumns(): array
    {

        return [
            Column::make('DT_RowIndex')->title("S.No")->orderable(false)->searchable(false),
            Column::make('event_name')->title(__('cruds.event.fields.name'))->searchable(true)->orderable(true),
            Column::make('category')->title(__('cruds.event.fields.category'))->searchable(true)->orderable(true),
            Column::make('host')->title(__('cruds.event.fields.host'))->searchable(true)->orderable(true),
            Column::make('city')->title(__('cruds.event.fields.city_location'))->searchable(true)->orderable(true),
            Column::make('event_date_time')->title(__('cruds.event.fields.event_date_time'))->searchable(true)->orderable(true),
            Column::make('event_end_date_time')->title(__('cruds.event.fields.event_end_date_time'))->searchable(true)->orderable(true),
            Column::make('status')->title('Status')->searchable(true)->orderable(true),
            Column::computed('event_type')->title(__('cruds.event.fields.event_type'))->searchable(true)->orderable(true),
            Column::make('created_at')->title(__('cruds.event.fields.created_at'))->searchable(true)->orderable(true),
            Column::computed('action')->title('Actions')->orderable(false)->searchable(false)->width(150),
        ];
    }

    protected function filename(): string
    {
        return 'events_' . date('YmdHis');
    }
}
