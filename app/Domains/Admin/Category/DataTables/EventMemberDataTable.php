<?php

namespace App\Domains\Admin\Category\DataTables;

use App\Domains\Core\Event\Models\EventMember;
use Yajra\DataTables\Services\DataTable;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Illuminate\Support\Facades\Gate;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\EloquentDataTable;

class EventMemberDataTable extends DataTable
{
    // public function dataTable(QueryBuilder $query): EloquentDataTable
    // {
    //     return (new EloquentDataTable($query))
    //         ->addIndexColumn()

    //         ->addColumn('member_name', fn($record) => $record->member?->name ?? '-')
    //         ->addColumn('inviter_name', fn($record) => $record->invitedBy?->name ?? '-')
    //         ->addColumn('scanned_by', fn($record) => $record->is_event_attended == 1 ? ($record->event?->createdBy?->name ?? '-') : '-')

    //         ->filterColumn('member_name', function ($query, $keyword) {
    //             $query->whereHas('member', function ($q) use ($keyword) {
    //                 $q->where('name', 'like', "%{$keyword}%");
    //             });
    //         })
    //         ->filterColumn('inviter_name', function ($query, $keyword) {
    //             $query->whereHas('invitedBy', function ($q) use ($keyword) {
    //                 $q->where('name', 'like', "%{$keyword}%");
    //             });
    //         })
    //         ->filterColumn('scanned_by', function ($query, $keyword) {
    //             $query->whereHas('event.createdBy', function ($q) use ($keyword) {
    //                 $q->where('name', 'like', "%{$keyword}%");
    //             });
    //         })
    //         ->editColumn('status', function ($record) {
    //             return match (strtolower($record->status)) {
    //                 'pending' => '<span class="badge bg-warning">Pending</span>',
    //                 'accepted' => '<span class="badge bg-success">Accepted</span>',
    //                 'denied' => '<span class="badge bg-danger">Denied</span>',
    //                 default => '<span class="badge bg-secondary">' . ucfirst($record->status) . '</span>',
    //             };
    //         })
    //         ->editColumn(
    //             'is_event_attended',
    //             fn($record) =>
    //             $record->is_event_attended == 1 ? '<span class="badge bg-success">Checked In</span>'
    //                 : '<span class="badge bg-secondary">Not Checked In</span>'
    //         )
    //         ->editColumn(
    //             'attended_at',
    //             fn($record) =>
    //             $record->attended_at ? $record->attended_at->format(config('constant.frontend_date_format.date_time')) : '-'
    //         )
    //         ->addColumn('action', function ($record) {
    //             $buttons = '<div class="action-col">';

    //             if (Gate::check('event_show')) {
    //                 $buttons .= view('Components::action-button', [
    //                     'route' => route('event-members.show', $record->uuid),
    //                     'btnType' => 'view',
    //                     'class' => 'btnViewEventMember',
    //                 ])->render();
    //             }
    //             if (Gate::check('event_member_delete')) {
    //                 $buttons .= view('Components::action-button', [
    //                     'route' => route('event-members.destroy', $record->uuid),
    //                     'btnType' => 'delete',
    //                     'class' => 'btnDeleteEventMember',
    //                 ])->render();
    //             }

    //             $buttons .= '</div>';

    //             return $buttons;
    //         })

    //         ->rawColumns(['status', 'is_event_attended', 'action']);
    // }

    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()

            ->editColumn('member_name', fn($row) => $row->member_name ?? '-')
            ->editColumn('inviter_name', fn($row) => $row->inviter_name ?? '-')

            ->editColumn('scanned_by', function ($row) {
                return $row->is_event_attended == 1
                    ? ($row->scanned_by ?? '-')
                    : '-';
            })

            ->editColumn('status', function ($row) {
                return match (strtolower($row->status)) {
                    'pending' => '<span class="badge bg-warning">Pending</span>',
                    'accepted' => '<span class="badge bg-success">Accepted</span>',
                    'denied' => '<span class="badge bg-danger">Denied</span>',
                    default => '<span class="badge bg-secondary">' . ucfirst($row->status) . '</span>',
                };
            })

            ->editColumn(
                'is_event_attended',
                fn($row) =>
                $row->is_event_attended == 1
                    ? '<span class="badge bg-success">Checked In</span>'
                    : '<span class="badge bg-secondary">Not Checked In</span>'
            )

            ->editColumn(
                'attended_at',
                fn($row) =>
                $row->attended_at
                    ? $row->attended_at->format(config('constant.frontend_date_format.date_time'))
                    : '-'
            )

            ->addColumn('action', function ($row) {

                $buttons = '<div class="action-col">';

                if (Gate::check('event_show')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('event-members.show', $row->uuid),
                        'btnType' => 'view',
                        'class' => 'btnViewEventMember',
                    ])->render();
                }

                if (Gate::check('event_member_delete')) {
                    $buttons .= view('Components::action-button', [
                        'route' => route('event-members.destroy', $row->uuid),
                        'btnType' => 'delete',
                        'class' => 'btnDeleteEventMember',
                    ])->render();
                }

                $buttons .= '</div>';

                return $buttons;
            })

            ->rawColumns(['status', 'is_event_attended', 'action']);
    }

    // public function query(EventMember $model): QueryBuilder
    // {
    //     $query = $model->newQuery()
    //         ->with(['member', 'invitedBy', 'event.createdBy'])
    //         ->whereHas('member', function ($q) {
    //             $q->where('is_paused', 0)
    //                 ->where('status', 'active')
    //                 ->where('approval_status', 1);
    //         });

    //     if (request()->has('event_id')) {
    //         $query->where('event_id', request()->event_id);
    //     }
    //     return $query;
    // }
    public function query(EventMember $model): QueryBuilder
    {
        $query = $model->newQuery()
            ->leftJoin('users as members', 'members.id', '=', 'event_members.member_id')
            ->leftJoin('users as inviters', 'inviters.id', '=', 'event_members.invited_by')
            ->leftJoin('events', 'events.id', '=', 'event_members.event_id')
            ->leftJoin('users as creators', 'creators.id', '=', 'events.created_by')

            ->select([
                'event_members.*',
                'members.name as member_name',
                'inviters.name as inviter_name',
                'creators.name as scanned_by'
            ])

            ->where('members.is_paused', 0)
            ->where('members.status', 'active')
            ->where('members.approval_status', 1);

        if (request()->has('event_id')) {
            $query->where('event_members.event_id', request()->event_id);
        }

        return $query;
    }

    // public function html(): HtmlBuilder
    // {
    //     return $this->builder()
    //         ->setTableId('event-members-table')
    //         ->columns($this->getColumns())
    //         ->minifiedAjax()
    //         ->orderBy(1, 'asc');
    // }

    public function html(): HtmlBuilder
    {
        $pagination = PaginationSettings('event-members-table');

        return $this->builder()
            ->setTableId('event-members-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1, 'asc') 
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
            Column::make('member_name')
                ->title(__('cruds.event_member.fields.name'))
                ->name('members.name'),
            Column::make('inviter_name')
                ->title(__('cruds.event_member.fields.invited_by'))
                ->name('inviters.name'),
            Column::make('status')->title(__('cruds.event_member.fields.status')),
            Column::make('is_event_attended')->title(__('cruds.event_member.fields.is_event_attended')),
            Column::make('attended_at')->title(__('cruds.event_member.fields.attended_at')),
            Column::make('scanned_by')->title(__('cruds.event_member.fields.scanned_by'))->name('creators.name'),
            Column::computed('action')->title('Actions')->orderable(false)->searchable(false),
        ];
    }


    protected function filename(): string
    {
        return 'event_members_' . date('YmdHis');
    }
}
