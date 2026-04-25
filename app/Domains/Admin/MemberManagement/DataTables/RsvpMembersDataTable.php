<?php

namespace App\Domains\Admin\MemberManagement\DataTables;

use App\Domains\Core\User\Models\User;
use Illuminate\Database\Eloquent\Builder as QueryBuilder;
use Yajra\DataTables\EloquentDataTable;
use Yajra\DataTables\Html\Builder as HtmlBuilder;
use Yajra\DataTables\Html\Column;
use Yajra\DataTables\Services\DataTable;

class RsvpMembersDataTable extends DataTable
{
    /**
     * Build DataTable
     */
    public function dataTable(QueryBuilder $query): EloquentDataTable
    {
        return (new EloquentDataTable($query))
            ->addIndexColumn()
            ->editColumn('name', fn ($user) => ucwords($user->name))
            ->addColumn('accepted_rsvp_count', fn ($user) => $user->accepted_rsvp_count)
            ->addColumn('rejected_rsvp_count', fn ($user) => $user->rejected_rsvp_count)
            
            //  Total RSVPs (accepted + rejected)
            ->addColumn('total_rsvp_count', function ($user) {
                return ($user->accepted_rsvp_count ?? 0) + ($user->rejected_rsvp_count ?? 0);
            })

            // ->addColumn('profile_image', function ($user) {
            //     return $user->featuredProfileImage
            //         ? '<img src="' . $user->featuredProfileImage->file_url . '" class="host-profile-img" />'
            //         : 'N/A';
            // })
            // ->rawColumns(['profile_image'])
            
            ;
    }


    /**
     * Query for RSVP members with counts
     */
    public function query(User $model): QueryBuilder
    {
        return $model->newQueryWithoutScopes()
            ->select('users.*')

            //  Only members
            ->whereHas('roles', function ($q) {
                $q->where('id', config('constant.roles.member'));
            })

            //  Must have at least one RSVP (accepted or denied) for upcoming events
            ->whereHas('eventMemberships', function ($q) {
                $q->whereIn('status', ['accepted', 'denied'])
                  ->whereHas('event', function ($eventQ) {
                      $eventQ->where('event_date_time', '>=', now());
                  });
            })

            //  Accepted RSVP count per member
            ->withCount([
                'eventMemberships as accepted_rsvp_count' => function ($q) {
                    $q->where('status', 'accepted')
                      ->whereHas('event', fn ($e) =>
                          $e->where('event_date_time', '>=', now())
                      );
                }
            ])

            //  Rejected RSVP count per member
            ->withCount([
                'eventMemberships as rejected_rsvp_count' => function ($q) {
                    $q->where('status', 'denied')
                      ->whereHas('event', fn ($e) =>
                          $e->where('event_date_time', '>=', now())
                      );
                }
            ])

            //  Load profile image
            ->with('featuredProfileImage');
    }

    /**
     * HTML Builder
     */
    public function html(): HtmlBuilder
    {
        return $this->builder()
            ->setTableId('rsvp-members-table')
            ->columns($this->getColumns())
            ->minifiedAjax()
            ->orderBy(1)
            ->responsive(true)
            ->pagingType('simple_numbers')
            ->language([
                'emptyTable' => 'No RSVP members found'
            ]);
    }

    /**
     * DataTable Columns
     */
 protected function getColumns(): array
    {
        return [
            Column::make('DT_RowIndex')
                ->title('#')
                ->orderable(false)
                ->searchable(false),

            Column::make('name')->title(trans('cruds.member_management.fields.name')),

            Column::make('email')->title(trans('cruds.member_management.fields.email')),

            Column::make('accepted_rsvp_count')
                ->title(trans('cruds.member_management.fields.accepted_rsvps'))
                ->searchable(false),

            Column::make('rejected_rsvp_count')
                ->title(trans('cruds.member_management.fields.rejected_rsvps'))
                ->searchable(false),

            Column::computed('total_rsvp_count')
                ->title(trans('cruds.member_management.fields.total_rsvps'))
                ->searchable(false)
                ->orderable(false),

            // Column::computed('profile_image')
            //     ->title(trans('cruds.member_management.fields.profile_image'))
            //     ->orderable(false)
            //     ->searchable(false),
        ];
    }


    /**
     * Export filename
     */
    protected function filename(): string
    {
        return 'RsvpMembers_' . date('YmdHis');
    }
}
