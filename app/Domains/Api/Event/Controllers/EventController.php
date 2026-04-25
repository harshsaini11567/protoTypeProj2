<?php

namespace App\Domains\Api\Event\Controllers;

use App\Domains\Api\Event\Requests\EventReview\StoreRequest as EventReviewStoreRequest;
use App\Http\Controllers\APIController;
use App\Domains\Api\Event\Requests\StoreRequest;
use App\Domains\Api\Event\Requests\UpdateRequest;
use App\Domains\Core\Category\Models\Category;
use App\Domains\Core\Category\Models\EventLocation;
use App\Domains\Core\Event\Models\Event;
use App\Domains\Core\Event\Models\EventMember;
use App\Domains\Core\Event\Models\EventReview;
use App\Domains\Core\Event\Services\EventService;
use App\Domains\Core\User\Models\HostMembers;
use App\Domains\Core\User\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Carbon\Carbon;  

class EventController extends APIController
{
    protected $eventService;

    public function __construct(EventService $eventService)
    {
        $this->eventService = $eventService;
    }

    public function eventsList(Request $request)
    {
        try {
            $authUser = $request->user();
            $events   = $this->eventService->getEventsList($request);

            /*
            |------------------------------------------------------------
            | BASE QUERY
            |------------------------------------------------------------
            */
            $baseQuery = Event::query()
                ->whereHas('createdBy', function ($q) use ($authUser) {
                    $q->where(function ($sub) use ($authUser) {
                        $sub->where('id', $authUser->id)
                            ->where('approval_status', 1);
                    })
                    ->orWhere(function ($sub) {
                        $sub->where('is_paused', 0)
                            ->where('status', 'active')
                            ->where('approval_status', 1);
                    });
                });

            if ($authUser->is_host) {
                $baseQuery->where('created_by', $authUser->id);
            }

            if ($authUser->is_member) {
                $baseQuery->where('status', 'approved');
            }

            /*
            |------------------------------------------------------------
            | UPCOMING (accepted + future)
            |------------------------------------------------------------
            */
            $upcomingCount = (clone $baseQuery)
                ->where('event_date_time', '>', now())
                ->when($authUser->is_member, function ($q) use ($authUser) {
                    $q->whereHas('invitedMembers', fn ($m) =>
                        $m->where('member_id', $authUser->id)
                        ->where('status', 'accepted')
                    );
                })
                ->count();

            /*
            |------------------------------------------------------------
            | ACTIVE (accepted + ongoing)
            |------------------------------------------------------------
            */
            $activeEventCount = (clone $baseQuery)
                ->where('event_date_time', '<=', now())
                ->where('event_end_date_time', '>=', now())
                ->when($authUser->is_member, function ($q) use ($authUser) {
                    $q->whereHas('invitedMembers', fn ($m) =>
                        $m->where('member_id', $authUser->id)
                        ->where('status', 'accepted')
                    );
                })
                ->count();

            /*
            |------------------------------------------------------------
            | PAST (accepted + ended)  FIXED
            |------------------------------------------------------------
            */
            // $pastCount = (clone $baseQuery)
            //     ->where('event_end_date_time', '<', now())
            //     ->when($authUser->is_member, function ($q) use ($authUser) {
            //         $q->whereHas('invitedMembers', fn ($m) =>
            //             $m->where('member_id', $authUser->id)
            //             ->where('status', 'accepted')
            //         );
            //     })
            //     ->count();

            // PAST (member accepted + ended)
            $pastCount = (clone $baseQuery)
                ->where('event_end_date_time', '<', now())
                ->when($authUser->is_member, function ($q) use ($authUser) {
                    $q->whereHas('invitedMembers', fn($m) =>
                        $m->where('member_id', $authUser->id)
                        ->where('status', 'accepted') // event_members status
                    );
                })
                ->count();

            /*
            |------------------------------------------------------------
            | REQUESTED (self + pending)
            |------------------------------------------------------------
            */
            $requestedCount = $authUser->is_member
                ? (clone $baseQuery)
                    ->where('event_date_time', '>', now())
                    ->whereHas('invitedMembers', fn ($m) =>
                        $m->where('member_id', $authUser->id)
                        ->where('invited_by', $authUser->id)
                        ->where('status', 'pending')
                    )
                    ->count()
                : 0;

            /*
            |------------------------------------------------------------
            | INVITED (host invited + pending)
            |------------------------------------------------------------
            */
            $invitedCount = $authUser->is_member
                ? (clone $baseQuery)
                    // ->where('event_date_time', '>', now())
                    // ->where('event_end_date_time', '>=', now()) 
                    ->whereHas('invitedMembers', fn ($m) =>
                        $m->where('member_id', $authUser->id)
                        ->where('invited_by', '!=', $authUser->id)
                        ->where('status', 'pending')
                    )
                    ->count()
                : 0;

            /*
            |------------------------------------------------------------
            | TOTAL (no double count)
            |------------------------------------------------------------
            */
            $totalCount = $upcomingCount
                        + $activeEventCount
                        + $pastCount
                        + $requestedCount
                        + $invitedCount;

            return $this->apiSuccess([
                'all_event_count'       => $totalCount,
                'upcoming_event_count'  => $upcomingCount,
                'active_event_count'    => $activeEventCount,
                'past_event_count'      => $pastCount,
                'requested_event_count' => $requestedCount,
                'invited_event_count'   => $invitedCount,
                'events'                => $events,
            ]);

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }




    public function getEventCategories()
    {
        try {
            $eventCateories = Category::select('uuid', 'name')->get()
                ->map(function ($category) {
                    return [
                        'id' => $category->uuid,
                        'name' => $category->name,
                    ];
                });

            return $this->apiSuccess([
                'categories' => $eventCateories
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function getEventRulesAndOffers($category_id)
    {
        try {
            $eventCateory = Category::where('uuid', $category_id)->first();

            $eventOffers = $eventCateory->eventOffers()->select('uuid', 'name')->get()
                ->map(function ($offer) {
                    return [
                        'id' => $offer->uuid,
                        'name' => $offer->name,
                    ];
                });

            $eventRules = $eventCateory->eventRules()->select('uuid', 'name')->get()
                ->map(function ($rule) {
                    return [
                        'id' => $rule->uuid,
                        'name' => $rule->name,
                    ];
                });

            return $this->apiSuccess([
                'rules' => $eventRules,
                'offers' => $eventOffers
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function getMembers(Request $request)
    {
        $keyword    = $request->query('keyword', null);
        $locationId = $request->query('event_location_id', null);
        $eventId    = $request->query('event_id', null);
        $memberTag  = $request->query('member_tag', null);

        try {
            $authUser = auth('api')->user();

            // Subscription check
            if (empty($authUser->active_plan)) {
                return $this->apiError(
                    trans('api.no_active_subscription'),
                    'no_active_subscription',
                    [],
                    400
                );
            }

            // Basic plan restriction
            if ($authUser->has_basic_plan) {
                return $this->apiError(
                    trans('api.event_member_limit'),
                    'event_member_limit',
                    [],
                    400
                );
            }

            // Blocked users
            $hiddenIds = $authUser->hiddenUserIds();

            // Base query
            $membersQuery = User::select('id', 'uuid', 'name', 'email', 'member_tag')
                ->whereHas('roles', fn ($q) =>
                    $q->where('id', config('constant.roles.member'))
                )
                ->where('is_paused', 0)
                ->where('status', 'active')
                ->where('approval_status', 1)
                ->whereNotIn('id', $hiddenIds)
                ->with([
                    'hostedBy' => fn ($q) => $q->where('host_id', $authUser->id),
                    'featuredProfileImage'
                ])
                ->orderBy('name', 'asc');

            // 🔍 Keyword filter
            if (!empty($keyword)) {
                $membersQuery->where(function ($query) use ($keyword) {
                    $query->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            }

            // Location filter
            if (!empty($locationId)) {
                $membersQuery->where('event_location_id', $locationId);
            }

            //  Member tag / Favorite filter
            if (!empty($memberTag)) {

                //  Favorite members (host specific)
                if ($memberTag === 'favorite') {
                    $membersQuery->whereHas('hostedBy', function ($q) use ($authUser) {
                        $q->where('host_id', $authUser->id)
                        ->where('is_favorite', 1);
                    });
                }
                //  Normal member tags (new, vip, frequent)
                elseif (in_array($memberTag, array_keys(config('constant.member_tags')))) {
                    $membersQuery->where('member_tag', $memberTag);
                }
            }

            //  Exclude already invited members
            if (!empty($eventId)) {
                $event = Event::where('uuid', $eventId)->first();

                if ($event) {
                    $invitedMemberIds = $event->invitedMembers()
                        ->pluck('member_id')
                        ->toArray();

                    if (!empty($invitedMemberIds)) {
                        $membersQuery->whereNotIn('id', $invitedMemberIds);
                    }
                }
            }

            //  Simple Pagination
            $members = $membersQuery
                ->simplePaginate(config('constant.api_paginations.get_members'))
                ->through(function ($member) {
                    return [
                        'id'            => $member->uuid,
                        'name'          => $member->name,
                        'profile_image' => $member->featuredProfileImage?->file_url ?? null,
                        'member_tag'    => $member->member_tag,
                        'is_favorite'   => $member->hostedBy?->is_favorite ?? 0,
                    ];
                });

            return $this->apiSuccess($members);

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }



    public function getMembersForBasicHost(Request $request, $eventId)
    {
        $keyword = $request->query('keyword', null);
        $perPage = $request->query('per_page', 10);

        try {
            $authUser = auth('api')->user();

            if (empty($authUser->active_plan)) {
                return $this->apiError(trans('api.no_active_subscription'), 'no_active_subscription', [], 400);
            }

            if ($authUser->has_premium_plan) {
                return $this->apiError(trans('messages.unautherized_role'), 'unautherized_role', [], 403);
            }

            // Blocked users
            $hiddenIds = $authUser->hiddenUserIds();

            $event = Event::select('location')->where('uuid', $eventId)->first();

            if (!$event) {
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            
            $membersQuery = User::select('id', 'uuid', 'name', 'email', 'member_tag')
                ->whereHas('roles', fn ($q) => $q->where('id', config('constant.roles.member')))
                ->where('is_paused', 0)
                ->where('status', 'active')
                ->where('approval_status', 1)
                ->where('event_location_id', $event->location)
                ->whereNotIn('id', $hiddenIds)
                ->with([
                    'hostedBy' => fn ($q) => $q->where('host_id', $authUser->id)
                ])
                ->orderBy('name', 'asc');

            //  Optional search
            if (!empty($keyword)) {
                $membersQuery->where(function ($query) use ($keyword) {
                    $query->where('name', 'like', "%$keyword%")
                        ->orWhere('email', 'like', "%$keyword%");
                });
            }

            //  Event slot logic
            // if (!empty($eventId)) {
            //     $event = Event::where('uuid', $eventId)->first();

            //     if ($event && $event->member_limit) {
            //         $invitedIds = $event->invitedMembers()->pluck('member_id')->toArray();

            //         if (!empty($invitedIds)) {
            //             $membersQuery->whereNotIn('id', $invitedIds);
            //         }

            //         $remainingSlots = max(
            //             $event->member_limit - count($invitedIds),
            //             0
            //         );

            //         if ($remainingSlots === 0) {
            //             return $this->apiSuccess([
            //                 'members' => [],
            //                 'pagination' => null
            //             ]);
            //         }

            //         $membersQuery->limit($remainingSlots);
            //     }
            // }

            //  SIMPLE PAGINATION
            $members = $membersQuery
                ->simplePaginate($perPage)
                ->through(function ($member) {
                    return [
                        'id'            => $member->uuid,
                        'name'          => $member->name,
                        'profile_image' => $member->featuredProfileImage?->file_url ?? null,
                        'member_tag'    => $member->member_tag,
                        'is_favorite'   => $member->hostedBy?->is_favorite ?? 0,
                    ];
                });

            return $this->apiSuccess([
                'members' => $members->items(),
                'pagination' => [
                    'current_page' => $members->currentPage(),
                    'per_page'     => $members->perPage(),
                    'has_more'     => $members->hasMorePages(),
                    'next_page'    => $members->nextPageUrl(),
                    'prev_page'    => $members->previousPageUrl(),
                ]
            ]);

        } catch (\Throwable $th) {
            logger($th);
            return $this->apiError(trans('messages.error_message'));
        }
    }



    public function createEvent(StoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $authUser = auth('api')->user();

            $activePlan = $authUser->active_plan;
            if (empty($activePlan)) {
                return $this->apiError(trans('api.no_active_subscription'), 'no_active_subscription', [], 400);
            }

            $eventLimit = $activePlan->event_per_month;
            $eventCount = $authUser->events()->whereBetween('created_at', [now()->startOfMonth(), now()->endOfMonth()])->count();

            if ($authUser->has_basic_plan && $eventLimit <= $eventCount) {
                return $this->apiError(trans('api.event_create_limit'), 'event_create_limit', [], 400);
            }
            $event = $this->eventService->createUpdateEvent($request);

            DB::commit();
            return $this->apiSuccess(['event_id' => $event->uuid, 'is_event_completed' => false], trans('api.event_created_under_review'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function inviteMembers(Request $request)
    {
        // dd("here");
        // $request->validate([
        //     'event_id' => ['required', 'exists:events,uuid,deleted_at,NULL'],
        //     'member_ids' => ['required', 'array'],
        //     'member_ids.*' => ['required', 'exists:users,uuid,deleted_at,NULL'],
        // ]);
        $authUser = auth('api')->user();

        $request->validate([
            'event_id' => ['required', 'exists:events,uuid,deleted_at,NULL'],
            'member_ids' => [ $authUser->has_basic_plan ? 'nullable' : 'required','array'],
            'member_ids.*' => ['exists:users,uuid,deleted_at,NULL'],
        ]);

        DB::beginTransaction();
        try {
            $authUser = auth('api')->user();

            if (empty($authUser->active_plan)) {
                return $this->apiError(trans('api.no_active_subscription'), 'no_active_subscription', [], 400);
            }

            // if ($authUser->has_basic_plan) {
            //     return $this->apiError(trans('api.event_member_limit'), 'event_member_limit', [], 400);
            // }

            //  Get hidden users (blocked both sides)
            $hiddenIds = $authUser->hiddenUserIds();

            $event = Event::where('uuid', $request->event_id)->first();

            // $invitationCounts = $event->total_members_count + count(array_unique(array_filter($request->member_ids)));

            // if ($event->member_limit < $invitationCounts) {
            //     return $this->apiError(trans('api.event_member_limit_reached'), 'event_member_limit_reached', [
            //         'already_invited' => $event->total_members_count,
            //         'max_limit' => $event->member_limit,
            //     ]);
            // }

            // $members = User::whereIn('uuid', $request->member_ids)->get();
            
            //  GET MEMBERS BASED ON PLAN
            if ($authUser->has_basic_plan) {

                // BASIC HOST → invite all members (NO LIMIT CHECK)
                $members = User::whereHas('roles', function ($q) {
                        $q->where('id', config('constant.roles.member'));
                    })
                    ->where('id', '!=', $authUser->id)
                    ->where('event_location_id', $event->location) 
                    ->whereNotIn('id', $hiddenIds)
                    ->get();

            } else {

                // PREMIUM HOST → selected members
                $members = User::whereIn('uuid', $request->member_ids)
                    ->whereNotIn('id', $hiddenIds)
                    ->get();

                // MEMBER LIMIT CHECK (ONLY FOR PREMIUM)
                // $invitationCounts = $event->total_members_count + $members->count();

                // if ($event->member_limit < $invitationCounts) {
                //     return $this->apiError(
                //         trans('api.event_member_limit_reached'),
                //         'event_member_limit_reached',
                //         [
                //             'already_invited' => $event->total_members_count,
                //             'max_limit'       => $event->member_limit,
                //         ]
                //     );
                // }
            }

            $conflictMembers = [];

            foreach ($members as $member) {

                //  Blocked check — cannot invite hidden users
                // if (in_array($member->id, $hiddenIds)) {
                //     continue;
                // }

                // Skip if already invited
                $exists = EventMember::where('event_id', $event->id)
                    ->where('member_id', $member->id)
                    ->exists();

                if ($exists) {
                    continue;
                }

                // $minTimeGap = (int) getSetting('member_event_attend_gap');
                // $eventTime = Carbon::parse($event->event_date_time);

                // $conflictExists = EventMember::with(['event'])->where('member_id',  $member->id)
                //     ->whereIn('event_members.status', ['accepted'])
                //     ->where('event_id', '!=', $event->id)
                //     ->whereHas('event', function ($query) use ($eventTime,$minTimeGap) {
                //         $query->whereBetween('event_date_time', [$eventTime->copy()->subMinutes($minTimeGap), $eventTime->copy()->addMinutes($minTimeGap)])
                //         ->whereNull('events.deleted_at');
                //     })
                //     ->exists();

                // if ($conflictExists) {
                //     $conflictMembers[] = [
                //         'uuid' => $member->uuid,
                //         'name' => $member->name,
                //         'reason' => trans('api.event_time_conflict_other', ['time_gap' => $minTimeGap])
                //     ];
                //     continue;
                // }

                $eventMember = EventMember::create([
                    'uuid'        => Str::uuid(),
                    'event_id'    => $event->id,
                    'member_id'   => $member->id,
                    'invited_by'  => $authUser->id,
                ]);

                $receiverId = $authUser->is_host
                    ? $member->id      // host → notify member
                    : $authUser->id;   // member → notify host (or self based on logic)


                sendUserNotification(
                     $receiverId,
                    'event_member_invite_title',
                    'event_member_invite_body',
                    'member_event_invite',
                    null,
                    false,
                    [
                        'sender_id' => $authUser->id, //  ALWAYS REQUIRED
                        'user' => $authUser->name,
                        'event' => $event->name,
                        'event_member_id' => $eventMember->uuid,
                    ]
                );
            }

            $data = [
                'event_id' => $event->uuid,

                // time conflict users
                'has_conflict_member' => !empty($conflictMembers) && count($conflictMembers) > 0 ? true : false,
                'conflict_members' => $conflictMembers
            ];

            DB::commit();
            return $this->apiSuccess($data, trans('api.member_invited'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }


    public function inviteMembersResend(Request $request, $eventMemberUuid)
    {
        DB::beginTransaction();

        try {
            $authUser = $request->user();

            if (empty($authUser->active_plan)) {
                return $this->apiError(trans('api.no_active_subscription'), 'no_active_subscription', [], 400);
            }

            if ($authUser->has_basic_plan) {
                return $this->apiError(trans('api.event_member_limit'), 'event_member_limit', [], 400);
            }

            //  Get hidden users (blocked both sides)
            $hiddenIds = $authUser->hiddenUserIds();

            $existingInvite = EventMember::with(['event:id,uuid,name,member_limit,event_date_time', 'member:id,name'])
                ->where('uuid', $eventMemberUuid)
                ->where('invited_by', $authUser->id)
                ->first();

            if (!$existingInvite) {
                return $this->apiError(trans('api.member_not_linked_with_host'), 'member_not_linked_with_host', [], 404);
            }

            //  Blocked check — cannot resend to hidden users
            if (in_array($existingInvite->member_id, $hiddenIds)) {
                return $this->apiError(trans('api.member_blocked'), 'member_blocked', [], 400);
            }

            if ($existingInvite->status !== 'denied') {
                return $this->apiError(trans('api.only_denied_can_resend'), 'only_denied_can_resend', [], 400);
            }

            $event = $existingInvite->event;
            $member = $existingInvite->member;

            // Check Conflict between Events
            $minTimeGap = (int) getSetting('member_event_attend_gap');
            $eventTime = Carbon::parse($event->event_date_time);
            $conflictExists = EventMember::with(['event'])->where('member_id',  $existingInvite->member_id)
                ->whereIn('event_members.status', ['accepted'])
                ->where('event_id', '!=', $event->id)
                ->whereHas('event', function ($query) use ($eventTime,$minTimeGap) {
                    $query->whereBetween('event_date_time', [$eventTime->copy()->subMinutes($minTimeGap), $eventTime->copy()->addMinutes($minTimeGap)])
                    ->whereNull('events.deleted_at');
                })
                ->exists();

            if ($conflictExists) {
                return $this->apiError(trans('api.event_time_conflict_other', ['time_gap' => $minTimeGap]), 'event_time_conflict');
            }            

            $invitationCounts = $event->total_members_count + 1;

            // if ($event->member_limit < $invitationCounts) {
            if ($event->isEventFull()) {
                return $this->apiError(trans('api.event_member_limit_reached'), 'event_member_limit_reached', [
                    'already_invited' => $event->total_members_count,
                    'max_limit' => $event->member_limit,
                ]);
            }

            // Remove denied record
            $existingInvite->delete();

            $newInvite = EventMember::create([
                'uuid'       => Str::uuid(),
                'event_id'   => $event->id,
                'member_id'  => $member->id,
                'invited_by' => $authUser->id,
                'status'     => 'pending',
            ]);

            sendUserNotification(
                $member->id,
                'event_member_invite_title',
                'event_member_invite_body',
                'member_event_invite',
                null,
                false,
                [
                    'sender_id' => $authUser->id,
                    'user' => $authUser->name,
                    'event' => $event->name,
                    'event_member_id' => $newInvite->uuid,
                ]
            );

            DB::commit();

            return $this->apiSuccess(
                ['event_id' => $event->uuid, 'event_member_id' => $newInvite->uuid],
                trans('api.member_invited')
            );
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }



    public function getLocationSuggestions(Request $request)
    {
        try {
            $locations = EventLocation::orderBy('name', 'asc')->get()->map(function ($eventLocation) {
                return [
                    'id' => $eventLocation->id,
                    'name' => $eventLocation->name,
                ];
            });
            return $this->apiSuccess([
                'locations' => $locations
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function eventDetails(Request $request, $id)
    {
        $eventType = $request->query('event_type', 'past'); // past, upcoming, all
        try {
            $authUser = request()->user();

            $event = Event::with(['category:id,name', 'eventRules:id,name', 'eventOffers:id,name', 'createdBy'])
                ->whereUuid($id);

            if ($authUser->is_host) {
                $event = $event->whereCreatedBy($authUser->id);
            } else {
                // Check host account is paused
                $event = $event->whereHas('createdBy', function ($q) {
                    $q->where('is_paused', 0);
                });
            }
            $event = $event->select('id', 'uuid', 'name', 'category_id', 'event_date_time','event_end_date_time', 'location', 'description', 'created_by', 'member_limit','status')
                ->first();

            if (!$event) {
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            $eventDetails = $this->eventService->eventDetails($event, $eventType);

            return $this->apiSuccess([
                'event_details' => $eventDetails
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function editEvent($id)
    {
        try {
            $authUser = auth('api')->user();
            if (!$authUser->is_host) {
                return $this->apiError(trans('messages.only_host_access'), 'only_host_access', [], 403);
            }

            $userId = $authUser->id;

            $event = Event::with(['category:id,uuid', 'eventRules:id,uuid', 'eventOffers:id,uuid'])
                ->whereUuid($id)->whereCreatedBy($userId)
                ->select('id', 'uuid', 'name', 'category_id', 'event_date_time', 'location', 'description', 'generate_qr', 'member_limit')
                ->first();

            if (!$event) {
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            if ($event->event_date_time < now()) {
                return $this->apiError(trans('api.event_has_passed'), 'event_has_passed');
            }

            $eventDetails = [
                'id'                => $event->uuid,
                'name'              => $event->name,
                'event_date_time'   => $event->event_date_time->translatedFormat(config('constant.date_format.date_time')),
                'member_limit'      => $event->member_limit,
                'category'          => $event->category->uuid ?? null,
                'event_location'    => $event->location,
                'cover_image'       => $event->cover_image_url,
                'description'       => $event->description,
                'generate_qr'       => $event->generate_qr,
                'event_rules'       => $event->eventRules->map(function ($rule) {
                    return $rule->uuid;
                }),
                'event_offers'      => $event->eventOffers->map(function ($offer) {
                    return $offer->uuid;
                })
            ];

            return $this->apiSuccess([
                'event_details' => $eventDetails
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function updateEvent(UpdateRequest $request, $id)
    {
        DB::beginTransaction();
        try {
            $authUser = auth('api')->user();
            if (!$authUser->is_host) {
                return $this->apiError(trans('messages.only_host_access'), 'only_host_access', [], 403);
            }

            $event = Event::whereUuid($id)->whereCreatedBy($request->user()->id)->first();
            if (!$event) {
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            if ($event->event_date_time < now()) {
                return $this->apiError(trans('api.event_has_passed'), 'event_has_passed');
            }

            $this->eventService->createUpdateEvent($request, $event);

            DB::commit();
            return $this->apiSuccess(['event_id' => $event->uuid], trans('api.event_updated'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    // OLD GIT CODE
    // public function getInvitedMembers($id)
    // {
    //     try {
    //         $authUser = auth('api')->user();
    //         if (!$authUser->is_host) {
    //             return $this->apiError(trans('messages.only_host_access'), 'only_host_access', [], 403);
    //         }

    //         $status = request()->query('status', null);
    //         $memberTag = request()->query('member_tag', null);

    //         $userId = $authUser->id;

    //         // Get event
    //         $event = Event::with(['invitedMembers:id,uuid,status,member_id,invited_by'])
    //             ->whereUuid($id)
    //             ->whereCreatedBy($userId)
    //             ->select('id', 'uuid', 'event_date_time')
    //             ->first();

    //         if (!$event) {
    //             return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
    //         }

    //         // 🚫 Hidden users (blocked both sides)
    //         $hiddenIds = $authUser->hiddenUserIds();

    //         // Base query for invited members
    //         $eventInvitedMembers = $event->invitedMembers()
    //             ->whereNotIn('member_id', $hiddenIds)   // 🚫 REMOVE BLOCKED USERS
    //             ->with(['member:id,uuid,name,member_tag']);

    //         // Filter by status
    //         if (!empty($status) && in_array($status, array_keys(config('constant.event_member_status')))) {
    //             $eventInvitedMembers = $eventInvitedMembers->where('status', $status);
    //         }

    //         // Filter by member_tag
    //         if (!empty($memberTag) && in_array($memberTag, array_keys(config('constant.member_tags')))) {
    //             $eventInvitedMembers = $eventInvitedMembers->whereHas('member', function ($query) use ($memberTag) {
    //                 $query->where('member_tag', $memberTag);
    //             });
    //         }

    //         // Map data
    //         $eventInvitedMembers = $eventInvitedMembers->get()->map(function ($eventMember) use ($authUser) {

    //             $isFav = HostMembers::where('host_id', $authUser->id)
    //                 ->where('member_id', $eventMember->member->id ?? null)
    //                 ->where('is_favorite', 1)
    //                 ->exists();

    //             return [
    //                 'id' => $eventMember->uuid,
    //                 'status' => $eventMember->status,
    //                 'name' => $eventMember->member?->name,
    //                 'profile_image' => $eventMember->member?->profile_image_url,
    //                 'member_tag' => $eventMember->member?->member_tag,
    //                 'need_approval' => $eventMember->status === 'pending' && $eventMember->invited_by != $authUser->id,
    //                 'is_favorite' => $isFav ? 1 : 0,
    //             ];
    //         })
    //             ->sortByDesc('is_favorite')
    //             ->values();

    //         $keyword = request()->query('keyword');

    //         if (!empty($keyword)) {
    //             $eventInvitedMembers = $eventInvitedMembers->filter(function ($member) use ($keyword) {
    //                 return stripos($member['name'], $keyword) !== false; // case-insensitive search
    //             })->values();
    //         }

    //         // Pagination
    //         $perPage = config('constant.api_paginations.invited_members', 10);
    //         $page = request()->query('page', 1);
    //         $paginated = $eventInvitedMembers->slice(($page - 1) * $perPage, $perPage)->values();
    //         $total = $eventInvitedMembers->count();
    //         $lastPage = ceil($total / $perPage);

    //         // Counts excluding blocked users
    //         $counts = EventMember::where('event_id', $event->id)
    //             ->whereNotIn('member_id', $hiddenIds)   //  Remove blocked
    //             ->selectRaw("
    //             COUNT(*) as total,
    //             COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending,
    //             COUNT(CASE WHEN status = 'accepted' THEN 1 END) as accepted,
    //             COUNT(CASE WHEN status = 'denied' THEN 1 END) as denied
    //         ")
    //             ->first();

    //         return $this->apiSuccess([
    //             'all_member_count'      => (int) $counts->total,
    //             'pending_member_count'  => (int) $counts->pending,
    //             'accepted_member_count' => (int) $counts->accepted,
    //             'denied_member_count'   => (int) $counts->denied,
    //             'invited_members' => [
    //                 'current_page' => (int) $page,
    //                 'per_page' => (int) $perPage,
    //                 'last_page' => (int) $lastPage,
    //                 'data' => $paginated,
    //             ],
    //         ]);
    //     } catch (\Throwable $th) {
    //         return $this->apiError(trans('messages.error_message'));
    //     }
    // }


    public function getInvitedMembers($id)
    {
        try {
            $authUser = auth('api')->user();
            if (!$authUser->is_host) {
                return $this->apiError(trans('messages.only_host_access'), 'only_host_access', [], 403);
            }

            $status = request()->query('status', null);
            $memberTag = request()->query('member_tag', null);
            $keyword = request()->query('keyword', null);
            $page = (int) request()->query('page', 1);
            $perPage = config('constant.api_paginations.invited_members', 10);

            // Get event
            $event = Event::with(['invitedMembers:id,uuid,status,member_id,invited_by'])
                ->whereUuid($id)
                ->whereCreatedBy($authUser->id)
                ->select('id', 'uuid', 'event_date_time', 'member_limit')
                ->first();

            if (!$event) {
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            // Hidden users
            $hiddenIds = $authUser->hiddenUserIds();

            // Base query for invited members
            $query = $event->invitedMembers()
                ->with(['member:id,uuid,name,member_tag,is_paused'])
                ->whereNull('event_members.deleted_at')
                ->where('event_members.status', '!=', 'inactive')
                ->whereNotIn('event_members.member_id', $hiddenIds)
                ->whereHas('member', function ($q) {
                    $q->where('is_paused', 0); // Only active users
                });

            // Filter by status
            if (!empty($status) && in_array($status, array_keys(config('constant.event_member_status')))) {
                $query->where('event_members.status', $status);
            }

            // Filter by member_tag
            if (!empty($memberTag) && in_array($memberTag, array_keys(config('constant.member_tags')))) {
                $query->whereHas('member', function ($q) use ($memberTag) {
                    $q->where('member_tag', $memberTag)
                      ->where('is_paused', 0); // ensure only active users
                });
            }

            // Get data
            $members = $query->get()->map(function ($eventMember) use ($authUser) {
                $isFav = HostMembers::where('host_id', $authUser->id)
                    ->where('member_id', $eventMember->member->id ?? null)
                    ->where('is_favorite', 1)
                    ->exists();

                return [
                    'id' => $eventMember->uuid,
                    'member_id' => $eventMember->member?->uuid,
                    'status' => $eventMember->status,
                    'name' => $eventMember->member?->name,
                    // 'profile_image' => $eventMember->member?->profile_image_url,
                    'profile_image' => $eventMember->member?->featuredProfileImage?->file_url,
                    'member_tag' => $eventMember->member?->member_tag,
                    'need_approval' => $eventMember->status === 'pending' && $eventMember->invited_by != $authUser->id,
                    'is_favorite' => $isFav ? 1 : 0,
                ];
            })->sortByDesc('is_favorite')->values();

            // Keyword filter
            if (!empty($keyword)) {
                $members = $members->filter(fn($m) => stripos($m['name'], $keyword) !== false)->values();
            }

            // Pagination
            $total = $members->count();
            $lastPage = ceil($total / $perPage);
            $paginated = $members->slice(($page - 1) * $perPage, $perPage)->values();

            // Counts
            $counts = EventMember::where('event_id', $event->id)
                ->whereNull('deleted_at')
                ->where('status', '!=', 'inactive')
                ->whereNotIn('member_id', $hiddenIds)
                ->whereHas('member', fn($q) => $q->where('is_paused', 0))
                ->selectRaw("
                    COUNT(*) as total,
                    COUNT(CASE WHEN status = 'pending' THEN 1 END) as pending,
                    COUNT(CASE WHEN status = 'accepted' THEN 1 END) as accepted,
                    COUNT(CASE WHEN status = 'denied' THEN 1 END) as denied
                ")
                ->first();

            return $this->apiSuccess([
                'all_member_count'      => (int) $counts->total,
                'pending_member_count'  => (int) $counts->pending,
                'accepted_member_count' => (int) $counts->accepted,
                'denied_member_count'   => (int) $counts->denied,
                'is_event_full' => $event->isEventFull(),
                'invited_members' => [
                    'current_page' => $page,
                    'per_page' => $perPage,
                    'last_page' => $lastPage,
                    'data' => $paginated,
                ],
            ]);

        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }


    // public function getInvitedMembers($id)
    // {
    //     try {
    //         $authUser = auth('api')->user();
    //         if (!$authUser->is_host) {
    //             return $this->apiError(trans('messages.only_host_access'), 'only_host_access', [], 403);
    //         }

    //         $status = request()->query('status', null);
    //         $memberTag = request()->query('member_tag', null);

    //         $userId = $authUser->id;

    //         // Get event
    //         $event = Event::with(['invitedMembers:id,uuid,status,member_id,invited_by'])
    //             ->whereUuid($id)
    //             ->whereCreatedBy($userId)
    //             ->select('id', 'uuid', 'event_date_time')
    //             ->first();

    //         if (!$event) {
    //             return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
    //         }

    //         // 🚫 Hidden users (blocked both sides)
    //         $hiddenIds = $authUser->hiddenUserIds();

    //         // Base query for invited members
    //         $eventInvitedMembers = $event->invitedMembers()
    //             // ->whereNotIn('member_id', $hiddenIds)   // 🚫 REMOVE BLOCKED USERS
    //             // ->with(['member:id,uuid,name,member_tag']);
    //             ->with(['member:id,uuid,name,member_tag,status'])
    //             ->join('users', 'users.id', '=', 'event_members.member_id')
    //             ->where('event_members.event_id', $event->id)
    //             ->whereNull('event_members.deleted_at')
    //             ->where('event_members.status', '!=', 'inactive')
    //             ->whereNotIn('event_members.member_id', $hiddenIds)
    //             ->select('event_members.*');

    //             // dd($eventInvitedMembers);

    //         // Filter by status
    //         if (!empty($status) && in_array($status, array_keys(config('constant.event_member_status')))) {
    //             $eventInvitedMembers = $eventInvitedMembers->where('event_members.status', $status);
    //         }


    //         // Filter by member_tag
    //         if (!empty($memberTag) && in_array($memberTag, array_keys(config('constant.member_tags')))) {
    //             $eventInvitedMembers = $eventInvitedMembers->whereHas('member', function ($query) use ($memberTag) {
    //                 $query->where('member_tag', $memberTag);
    //             });
    //         }

    //         // Map data
    //         $eventInvitedMembers = $eventInvitedMembers->get()->map(function ($eventMember) use ($authUser) {

    //             $isFav = HostMembers::where('host_id', $authUser->id)
    //                 ->where('member_id', $eventMember->member->id ?? null)
    //                 ->where('is_favorite', 1)
    //                 ->exists();

    //             return [
    //                 'id' => $eventMember->uuid,
    //                 'status' => $eventMember->status,
    //                 'name' => $eventMember->member?->name,
    //                 'profile_image' => $eventMember->member?->profile_image_url,
    //                 'member_tag' => $eventMember->member?->member_tag,
    //                 'need_approval' => $eventMember->status === 'pending' && $eventMember->invited_by != $authUser->id,
    //                 'is_favorite' => $isFav ? 1 : 0,
    //             ];
    //         })
    //             ->sortByDesc('is_favorite')
    //             ->values();

    //         $keyword = request()->query('keyword');

    //         if (!empty($keyword)) {
    //             $eventInvitedMembers = $eventInvitedMembers->filter(function ($member) use ($keyword) {
    //                 return stripos($member['name'], $keyword) !== false; // case-insensitive search
    //             })->values();
    //         }

    //         // Pagination
    //         $perPage = config('constant.api_paginations.invited_members', 10);
    //         $page = request()->query('page', 1);
    //         $paginated = $eventInvitedMembers->slice(($page - 1) * $perPage, $perPage)->values();
    //         $total = $eventInvitedMembers->count();
    //         $lastPage = ceil($total / $perPage);

    //         $counts = EventMember::where('event_members.event_id', $event->id)
    //         ->join('users', 'users.id', '=', 'event_members.member_id')
            
    //         ->whereNull('event_members.deleted_at')
    //         ->where('event_members.status', '!=', 'inactive')
    //         ->whereNotIn('event_members.member_id', $hiddenIds)
    //         ->selectRaw("
    //             COUNT(*) as total,
    //             COUNT(CASE WHEN event_members.status = 'pending' THEN 1 END) as pending,
    //             COUNT(CASE WHEN event_members.status = 'accepted' THEN 1 END) as accepted,
    //             COUNT(CASE WHEN event_members.status = 'denied' THEN 1 END) as denied
    //         ")
    //         ->first();


    //         return $this->apiSuccess([
    //             'all_member_count'      => (int) $counts->total,
    //             'pending_member_count'  => (int) $counts->pending,
    //             'accepted_member_count' => (int) $counts->accepted,
    //             'denied_member_count'   => (int) $counts->denied,
    //             'invited_members' => [
    //                 'current_page' => (int) $page,
    //                 'per_page' => (int) $perPage,
    //                 'last_page' => (int) $lastPage,
    //                 'data' => $paginated,
    //             ],
    //         ]);
    //     } catch (\Throwable $th) {
    //         return $this->apiError(trans('messages.error_message'));
    //     }
    // }

    public function getAcceptMemberDetails(Request $request, $id)
    {
        try {

            $authUser = $request->user();

            $eventMember = EventMember::with(['member:id,uuid,name,email,member_tag,instagram_handle,tiktok', 'event:id,uuid,name,event_date_time,created_by,generate_qr'])
                ->whereUuid($id)->whereStatus('accepted')
                ->select('id', 'uuid', 'member_id', 'event_id', 'status', 'qr_id')
                ->first();

            if (!$eventMember) {
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            $isFavorite = HostMembers::where('host_id', $authUser->id)
                ->where('member_id', $eventMember->member_id)
                ->where('is_favorite', 1)
                ->exists() ? 1 : 0;



            $data = [
                'id' => $eventMember->uuid,
                'name' => $eventMember->member?->name,
                'profile_image' => $eventMember->member?->profile_image_url,
                'member_tag' => $eventMember->member?->member_tag,
                'event_name' => $eventMember->event?->name,
                'event_date_time' => $eventMember->event?->event_date_time->translatedFormat(config('constant.date_format.date_time')),
                'is_favorite' => $isFavorite,
                'instagram_handle' => $eventMember->member?->instagram_handle ?? null,
                'tiktok' => $eventMember->member?->tiktok ?? null,

            ];

            if ($eventMember->event?->generate_qr) {
                $data['qr_code'] = $eventMember->qr_id;
                $data['qr_image'] = $eventMember->qr_image_url;
            } else {
                $data['qr_code'] = null;
                $data['qr_image'] = null;
            }

            return $this->apiSuccess($data);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function updateEventMemberStatus(Request $request, $id)
    {
        $authUser = $request->user();

        $request->validate([
            'status' => ['required', 'in:accepted,denied']
        ]);

        DB::beginTransaction();
        try {
            $eventMember = EventMember::withTrashed()->with(['event'])->whereUuid($id)->first();

            if (!$eventMember) {
                return $this->apiError(trans('api.event_member_not_found'), 'event_member_not_found', [], 404);
            }

            if ($eventMember->status != 'pending') {
                return $this->apiError(trans('api.event_member_not_pending'), 'event_member_not_pending');
            }

            if ($eventMember->invited_by == auth('api')->user()->id) {
                return $this->apiError(trans('api.event_status_not_permission'), 'event_status_not_permission');
            }

            if (!$eventMember->event) {
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            if ($eventMember->event->event_date_time < now()) {
                // return $this->apiError(trans('api.event_has_passed'), 'event_has_passed');
                return $this->apiError(trans('api.event_has_passed_accept_decline'), 'event_has_passed_accept_decline');
            }

            $updateEventData = [
                'status' => $request->status
            ];

            if ($request->status == 'accepted') {

                // LIMIT CHECK
                if ($eventMember->event->isEventFull()) {
                    return $this->apiError(
                        trans('api.event_is_full'),
                        'event_is_full'
                    );
                }


                $minTimeGap = (int) getSetting('member_event_attend_gap');
                $eventTime = Carbon::parse($eventMember->event->event_date_time);

                $conflictExists = EventMember::with(['event'])->where('member_id',  $eventMember->member_id)
                    ->whereIn('event_members.status', ['accepted'])
                    ->where('event_id', '!=', $eventMember->event->id)
                    ->whereHas('event', function ($query) use ($eventTime,$minTimeGap) {
                        $query->whereBetween('event_date_time', [$eventTime->copy()->subMinutes($minTimeGap), $eventTime->copy()->addMinutes($minTimeGap)])
                        ->whereNull('events.deleted_at');
                    })
                    ->exists();

                if ($conflictExists) {
                    if($authUser->is_host){
                        $errorMessage = trans('api.event_time_conflict_other', ['time_gap' => $minTimeGap]);
                    } else {
                        $errorMessage = trans('api.event_time_conflict_self', ['time_gap' => $minTimeGap]);
                    }
                    return $this->apiError($errorMessage, 'event_time_conflict');
                }

                $updateEventData['qr_id'] = $request->qr_id;

                // Save QR image
                if ($request->hasFile('qr_image')) {
                    $uploadId = null;
                    $actionType = 'save';
                    uploadImage($eventMember, $request->qr_image, 'event-members/qr-images', "qr_image", 'image', $actionType, $uploadId);
                }

                 
                if ($authUser->is_host) {
                    // HOST approved member request → notify member
                    sendUserNotification(
                        $eventMember->member_id,
                        'event_join_request_accepted_title',
                        'event_join_request_accepted_body',
                        'event_join_request_accepted',
                        null,
                        false,
                        ['sender_id' => $authUser->id, 'event' => $eventMember->event->name ?? 'Event']
                    );
                } 
                elseif ($authUser->is_member) {
                    // MEMBER accepted invite → notify host
                    sendUserNotification(
                        $eventMember->invited_by,
                        'event_invite_request_accepted_title',
                        'event_invite_request_accepted_body',
                        'event_invite_request_accepted',
                        null,
                        false,
                        ['sender_id' => $authUser->id, 'user' => $authUser->name, 'event' => $eventMember->event->name ?? 'Event']
                    );
                }
            }

            if ($request->status == 'denied') {
                // HOST denied member request → notify member
                if ($authUser->is_host) {
                    sendUserNotification(
                        $eventMember->member_id,
                        'event_join_request_denied_title',
                        'event_join_request_denied_body',
                        'event_join_request_denied',
                        null,
                        false,
                        ['sender_id' => $authUser->id, 'event' => $eventMember->event->name ?? 'Event']
                    );
                } 
                elseif ($authUser->is_member) {
                    // MEMBER denied invite → notify host & include name
                    sendUserNotification(
                        $eventMember->invited_by,
                        'event_invite_request_denied_title',
                        'event_invite_request_denied_body',
                        'event_invite_request_denied',
                        null,
                        false,
                        ['sender_id' => $authUser->id, 'user' => $authUser->name, 'event' => $eventMember->event->name ?? 'Event']
                    );
                }
            }

            $eventMember->update($updateEventData);

            DB::commit();
            if($request->status == 'accepted'){
                return $this->apiSuccess([], trans('api.accepted_event'));
            }else {
                return $this->apiSuccess([], trans('api.rejected_event'));
            }
            // return $this->apiSuccess([], trans('api.event_member_status_updated'));
        } catch (\Throwable $th) {
            DB::rollBack();
            // dd($th);
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function memberCancelEventRequest(Request $request)
    {
        $request->validate([
            'event_id' => ['required', 'exists:events,uuid']
        ]);

        DB::beginTransaction();
        try {
            $authUser = auth('api')->user();
            if (!$authUser->is_member) {
                return $this->apiError(trans('messages.only_member_access'), 'only_member_access', [], 403);
            }

            $eventId = $request->event_id;
            $authUser = $request->user();

            $event = Event::whereUuid($eventId)->first();
            if (!$event) {
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            if ($event->event_date_time < now()) {
                return $this->apiError(trans('api.event_has_passed'), 'event_has_passed');
            }

            $eventMember = $event->invitedMembers()->where('member_id', $authUser->id)->first();
            if (!$eventMember) {
                return $this->apiError(trans('api.event_member_not_found'), 'event_member_not_found', [], 404);
            }

            if ($eventMember->status != 'pending') {
                return $this->apiError(trans('api.event_member_not_pending'), 'event_member_not_pending');
            }

            if ($eventMember->invited_by != auth('api')->user()->id) {
                return $this->apiError(trans('api.event_status_not_permission'), 'event_status_not_permission');
            }

            $eventMember->delete();

            DB::commit();
            return $this->apiSuccess([], trans('api.event_invite_request_canceled'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function eventReviewStore(EventReviewStoreRequest $request)
    {
        DB::beginTransaction();
        try {
            $authUser = auth('api')->user();
            if (!$authUser->is_member) {
                return $this->apiError(trans('messages.only_member_access'), 'only_member_access', [], 403);
            }

            $event = Event::where('uuid', $request->event_id)->first();

            if (!$event) {
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            if ($event->event_date_time > now()) {
                return $this->apiError(trans('api.event_has_not_completed'), 'event_has_not_completed');
            }

            $reviewExists = EventReview::ofEvent($event->id)->ofMember(auth('api')->id())->exists();
            if ($reviewExists) {
                return $this->apiError(trans('api.review_already_exist'), 'review_already_exist');
            }

            $inputs = $request->only(['review']);

            $inputs['event_id'] = $event->id;
            $inputs['member_id'] = auth('api')->id();
            $eventContent = EventReview::create($inputs);

            if ($request->has('files')) {
                foreach ($request->file('files') as $file) {
                    uploadImage($eventContent, $file, 'event/reviews', "attachment");
                }
            }

            DB::commit();
            return $this->apiSuccess([], trans('api.event_review_submitted'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function eventReviews($id)
    {
        try {
            $event = Event::whereUuid($id)->select('id')->first();
            if (!$event) {
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            $eventReviews = $this->eventService->getEventReviews($event->id, true);

            return $this->apiSuccess([
                'event_reviews' => $eventReviews,
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function sendEventInviteRequest($id)
    {
        DB::beginTransaction();

        try {
            $authUser = auth('api')->user();

            if (!$authUser->is_member) {
                return $this->apiError(trans('messages.only_member_access'), 'only_member_access', [], 403);
            }

            $event = Event::with(['invitedMembers'])->where('uuid', $id)->first();

            if (!$event) {
                return $this->apiError(trans('api.event_not_found'), 'event_not_found', [], 404);
            }

            if ($event->event_date_time < now()) {
                return $this->apiError(trans('api.event_has_passed'), 'event_has_passed');
            }

            if ($event->member_limit <= $event->total_members_count) {
                return $this->apiError(trans('api.event_member_limit_reached'), 'event_member_limit_reached');
            }

            $eventMemberExist = EventMember::whereMemberId($authUser->id)->whereEventId($event->id)->exists();
            if ($eventMemberExist) {
                return $this->apiError(trans('api.event_member_exists'), 'event_member_exists');
            }

            $minTimeGap = (int) getSetting('member_event_attend_gap');
            $eventTime = Carbon::parse($event->event_date_time);
            $conflictExists = EventMember::where('member_id', $authUser->id)
                ->whereNull('event_members.deleted_at')
                ->whereIn('event_members.status', ['accepted'])
                ->where('event_id', '!=', $event->id)
                ->whereHas('event', function ($query) use ($eventTime, $minTimeGap) {
                    $query->whereBetween('event_date_time', [
                        $eventTime->copy()->subMinutes($minTimeGap),
                        $eventTime->copy()->addMinutes($minTimeGap),
                    ])
                    ->whereNull('events.deleted_at');
                })
                ->exists();
                
            if ($conflictExists) {
                return $this->apiError(trans('api.event_time_conflict_self', ['time_gap' => $minTimeGap]), 'event_time_conflict');
            }

            //  Create the event member and store it
            $eventMember = EventMember::create([
                'event_id' => $event->id,
                'member_id' => $authUser->id,
                'invited_by' => $authUser->id,
            ]);

            //  Send notification to the event creator
            if ($event->created_by && $event->created_by !== $authUser->id) {
                sendUserNotification(
                    $event->created_by,
                    'event_join_request_title',
                    'event_join_request_body',
                    'event_invite_request',
                    null,
                    false,
                    [
                        'sender_id' => $authUser->id,
                        'user' => $authUser->name,
                        'event' => $event->name,
                        'event_member_id' => $eventMember->uuid ?? $eventMember->id,
                    ]
                );
            }

            DB::commit();
            return $this->apiSuccess([], trans('api.event_invite_request_submitted'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function exploreSectionEvents(Request $request)
    {
        try {
            $events = $this->eventService->getEventsList($request, 'explore');
            return $this->apiSuccess([
                'events' => $events
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    // public function activenEvents(Request $request)
    // {
    //     try {
    //         $events = $this->eventService->getEventsList($request, 'active_events');
    //         return $this->apiSuccess([
    //             'events' => $events
    //         ]);
    //     } catch (\Throwable $th) {
    //         return $this->apiError(trans('messages.error_message'));
    //     }
    // }

    public function exploreSectionEventContents(Request $request)
    {
        try {
            $eventContents = $this->eventService->getEventContents(null, true, 'explore');

            return $this->apiSuccess([
                'event_contents' => $eventContents
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }
}
