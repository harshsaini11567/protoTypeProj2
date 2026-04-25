<?php

namespace App\Domains\Api\HostManagement\Controllers;

use App\Http\Controllers\APIController;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\User\Models\HostMembers;
use Illuminate\Support\Facades\DB;
use App\Domains\Core\Event\Models\EventMember;
use App\Domains\Core\Event\Models\Event;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class HostAddMemberController extends APIController
{
    // public function addedMembersList(Request $request)
    // {
    //     try {
    //         $authUser = $request->user();

    //         if (!$authUser->is_host) {
    //             return $this->apiError(
    //                 trans('messages.only_host_access'),
    //                 'only_host_access',
    //                 [],
    //                 403
    //             );
    //         }

    //         $activePlan = $authUser->active_plan;
    //         if (empty($activePlan)) {
    //             return $this->apiError(trans('api.no_active_subscription'), 'no_active_subscription', [], 400);
    //         }

    //         if (!$authUser->has_premium_plan) {
    //             return $this->apiError(trans('api.not_has_premium_plan'), 'not_has_premium_plan', [], 400);
    //         }

    //         $status = $request->query('status', 'all');
    //         $hiddenIds = $authUser->hiddenUserIds();

    //         $addedMembersQuery = HostMembers::with([
    //             'member' => fn($q) =>
    //             $q->select('id', 'uuid', 'name', 'member_tag')
    //                 ->with('profileImage')
    //         ])
    //             ->where('host_id', $authUser->id)
    //             ->whereHas(
    //                 'member',
    //                 fn($q) =>
    //                 $q->whereNotIn('id', $hiddenIds)
    //                     ->where('approval_status', 1)
    //                     ->where('status', 'active')
    //                     ->where('is_paused', 0)
    //             );

    //         // Stats
    //         $all = (clone $addedMembersQuery)->count();
    //         $favoriteCount = (clone $addedMembersQuery)->where('is_favorite', 1)->count();
    //         $newCount = (clone $addedMembersQuery)->whereHas(
    //             'member',
    //             fn($q) =>
    //             $q->where('member_tag', 'new')->whereNotIn('id', $hiddenIds)
    //         )->count();
    //         $frequentCount = (clone $addedMembersQuery)->whereHas(
    //             'member',
    //             fn($q) =>
    //             $q->where('member_tag', 'frequent')->whereNotIn('id', $hiddenIds)
    //         )->count();
    //         $vipCount = (clone $addedMembersQuery)->whereHas(
    //             'member',
    //             fn($q) =>
    //             $q->where('member_tag', 'vip')->whereNotIn('id', $hiddenIds)
    //         )->count();

    //         if ($status !== 'all') {
    //             $addedMembersQuery->where(function ($query) use ($status, $hiddenIds) {
    //                 if ($status === 'favorite') {
    //                     $query->where('is_favorite', 1);
    //                 } else {
    //                     $query->whereHas('member', function ($q) use ($status, $hiddenIds) {
    //                         $q->where('member_tag', $status)
    //                             ->whereNotIn('id', $hiddenIds);
    //                     });
    //                 }
    //             });
    //         }

    //         $addedMembers = $addedMembersQuery->get()->map(function ($hostMember) {
    //             $member = $hostMember->member;
    //             return [
    //                 'id' => $member?->id,
    //                 'uuid' => $member?->uuid,
    //                 'name' => $member?->name,
    //                 // 'profile_image' => $member?->profile_image_url ?? asset('default/no-image.jpg'),
    //                 'profile_image' => $member->featuredProfileImage?->file_url ?? null ,
    //                 'member_tag' => $member?->member_tag ?? 'frequent',
    //                 'is_favorite' => $hostMember->is_favorite,
    //             ];
    //         })
    //             ->filter(fn($member) => !empty($member['id']))

    //             //  APPLY FINAL CORRECT ORDER
    //             ->sortBy(function ($member) {
    //                 return [
    //                     $member['is_favorite'] ? 1 : 0,               // 1) Favorite
    //                     $member['member_tag'] === 'vip' ? 1 : 0,      // 2) VIP
    //                     $member['member_tag'] === 'frequent' ? 1 : 0, // 3) Frequent
    //                     $member['member_tag'] === 'new' ? 1 : 0,      // 4) New
    //                 ];
    //             })
    //             ->reverse()
    //             ->values();

    //         return $this->apiSuccess([
    //             'all' => $all,
    //             'favorite' => $favoriteCount,
    //             'new' => $newCount,
    //             'frequent' => $frequentCount,
    //             'vip' => $vipCount,
    //             'members' => $addedMembers,
    //         ]);
    //     } catch (\Throwable $th) {
    //         return $this->apiError(trans('messages.error_message'));
    //     }
    // }

    public function addedMembersList(Request $request)
    {
        try {
            $authUser = $request->user();

            $eventId = $request->query('event_id', null);


            if (!$authUser->is_host) {
                return $this->apiError(
                    trans('messages.only_host_access'),
                    'only_host_access',
                    [],
                    403
                );
            }

            $activePlan = $authUser->active_plan;
            if (empty($activePlan)) {
                return $this->apiError(trans('api.no_active_subscription'), 'no_active_subscription', [], 400);
            }

            if (!$authUser->has_premium_plan) {
                return $this->apiError(trans('api.not_has_premium_plan'), 'not_has_premium_plan', [], 400);
            }

            $status = $request->query('status', 'all');
            $hiddenIds = $authUser->hiddenUserIds();

            $invitedMemberIds = [];

            //  Exclude already invited members
            if (!empty($eventId)) {
                $event = Event::where('uuid', $eventId)->first();

                if ($event) {
                    $invitedMemberIds = $event->invitedMembers()
                        ->pluck('member_id')
                        ->toArray();
                }
            }


            $addedMembersQuery = HostMembers::with([
                'member' => fn($q) =>
                $q->select('id', 'uuid', 'name', 'member_tag')
                    ->with('profileImage')
            ])
                ->where('host_id', $authUser->id)
                // ->whereHas(
                //     'member',
                //     fn($q) =>
                //     $q->whereNotIn('id', $hiddenIds)
                //         ->where('approval_status', 1)
                //         ->where('status', 'active')
                //         ->where('is_paused', 0)
                // );
                ->whereHas(
                    'member',
                    function ($q) use ($hiddenIds, $invitedMemberIds) {
                        $q->whereNotIn('id', $hiddenIds)
                        ->where('approval_status', 1)
                        ->where('status', 'active')
                        ->where('is_paused', 0);

                        if (!empty($invitedMemberIds)) {
                            $q->whereNotIn('id', $invitedMemberIds);
                        }
                    }
                );



            // Stats
            $all = (clone $addedMembersQuery)->count();
            $favoriteCount = (clone $addedMembersQuery)->where('is_favorite', 1)->count();
            $newCount = (clone $addedMembersQuery)->whereHas(
                'member',
                fn($q) =>
                $q->where('member_tag', 'new')->whereNotIn('id', $hiddenIds)
            )->count();
            $frequentCount = (clone $addedMembersQuery)->whereHas(
                'member',
                fn($q) =>
                $q->where('member_tag', 'frequent')->whereNotIn('id', $hiddenIds)
            )->count();
            $vipCount = (clone $addedMembersQuery)->whereHas(
                'member',
                fn($q) =>
                $q->where('member_tag', 'vip')->whereNotIn('id', $hiddenIds)
            )->count();

            if ($status !== 'all') {
                $addedMembersQuery->where(function ($query) use ($status, $hiddenIds) {
                    if ($status === 'favorite') {
                        $query->where('is_favorite', 1);
                    } else {
                        $query->whereHas('member', function ($q) use ($status, $hiddenIds) {
                            $q->where('member_tag', $status)
                                ->whereNotIn('id', $hiddenIds);
                        });
                    }
                });
            }

            $addedMembers = $addedMembersQuery->get()->map(function ($hostMember) {
                $member = $hostMember->member;
                return [
                    'id' => $member?->id,
                    'uuid' => $member?->uuid,
                    'name' => $member?->name,
                    // 'profile_image' => $member?->profile_image_url ?? asset('default/no-image.jpg'),
                    'profile_image' => $member->featuredProfileImage?->file_url ?? null ,
                    'member_tag' => $member?->member_tag ?? 'frequent',
                    'is_favorite' => $hostMember->is_favorite,
                ];
            })
                ->filter(fn($member) => !empty($member['id']))

                //  APPLY FINAL CORRECT ORDER
                ->sortBy(function ($member) {
                    return [
                        $member['is_favorite'] ? 1 : 0,               // 1) Favorite
                        $member['member_tag'] === 'vip' ? 1 : 0,      // 2) VIP
                        $member['member_tag'] === 'frequent' ? 1 : 0, // 3) Frequent
                        $member['member_tag'] === 'new' ? 1 : 0,      // 4) New
                    ];
                })
                ->reverse()
                ->values();

            return $this->apiSuccess([
                'all' => $all,
                'favorite' => $favoriteCount,
                'new' => $newCount,
                'frequent' => $frequentCount,
                'vip' => $vipCount,
                'members' => $addedMembers,
            ]);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function searchMembersByNameEmail(Request $request)
    {
        $keyword = $request->query('keyword', null);
        $action = $request->query('action', 'add_members');

        try {
            $authUser = auth('api')->user();

            $hiddenIds = $authUser->hiddenUserIds();

            if (empty($authUser->active_plan)) {
                return $this->apiError(trans('api.no_active_subscription'), 'no_active_subscription', [], 400);
            }

            if ($authUser->has_basic_plan) {
                return $this->apiError(trans('api.event_member_limit'), 'event_member_limit', [], 400);
            }

            // All member ids that host already added (used for include/exclude)
            $hostMemberIds = HostMembers::where('host_id', $authUser->id)
                ->pluck('member_id')
                ->toArray();

            // Favorite member ids (for marking & ordering)
            $favoriteIds = HostMembers::where('host_id', $authUser->id)
                ->where('is_favorite', 1)
                ->pluck('member_id')
                ->toArray();

            // Base query for members
            $membersQuery = User::select('users.id', 'users.uuid', 'users.name', 'users.email', 'users.member_tag')
                ->whereHas('roles', function ($roleQuery) {
                    $roleQuery->where('id', config('constant.roles.member'));
                })
                ->whereNotIn('users.id', $hiddenIds)
                ->where('users.is_paused', 0)
                ->where('users.status', 'active')
                ->where('users.approval_status', 1);

            // Behavior switch:
            // - add_members: exclude already added host members
            // - search_members: show only added host members
            if ($action === 'search_members') {
                // If there are no host members, return empty quickly
                if (empty($hostMemberIds)) {
                    return $this->apiSuccess(['members' => []]);
                }
                $membersQuery->whereIn('users.id', $hostMemberIds);
            } else {
                // default 'add_members' case: exclude already added
                if (!empty($hostMemberIds)) {
                    $membersQuery->whereNotIn('users.id', $hostMemberIds);
                }
            }

            // Keyword filter if provided (applies to both actions)
            if (!empty($keyword)) {
                $membersQuery->where(function ($q) use ($keyword) {
                    $q->where('name', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
                // When keyword is provided we keep natural DB order (or you can add additional ordering)
            } else {
                // No keyword: apply default ordering priority:
                // 1) favorite (host favorites)
                // 2) vip
                // 3) frequent
                // 4) new
                $idList = !empty($favoriteIds) ? implode(',', $favoriteIds) : '0';

                // Use CASE ordering. (Safe because $idList is numeric IDs; if any non-numeric possible, sanitize.)
                $membersQuery->orderByRaw("
                CASE
                    WHEN users.id IN ({$idList}) THEN 1
                    WHEN users.member_tag = 'vip' THEN 2
                    WHEN users.member_tag = 'frequent' THEN 3
                    WHEN users.member_tag = 'new' THEN 4
                    ELSE 5
                END ASC
            ");
            }

            // Optionally add more ordering inside each bucket (e.g. by name)
            $membersQuery->orderBy('users.name', 'asc');

            $members = $membersQuery->get();

            // Format final result and mark favorites
            $members = $members->map(function ($member) use ($favoriteIds) {
                return [
                    'id' => $member->id,
                    'uuid' => $member->uuid,
                    'name' => $member->name,
                    'email' => $member->email,
                    'profile_image' => $member->profile_image_url,
                    'member_tag' => $member->member_tag,
                    'is_favorite' => in_array($member->id, $favoriteIds) ? 1 : 0,
                ];
            });

            return $this->apiSuccess(['members' => $members]);
        } catch (\Throwable $th) {
            // For debugging in dev you may want to log $th->getMessage()
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function memberProfile(Request $request, $uuid)
    {
        DB::beginTransaction();

        try {
            $authUser = $request->user();

            $roleId = $authUser->roles()->first()?->id;
            if ($roleId !== config('constant.roles.host')) {
                return $this->apiError(trans('messages.only_host_access'), 'only_host_access', [], 403);
            }

            $member = User::select('id', 'uuid', 'name', 'email', 'member_tag', 'created_at', 'about_description','instagram_handle',
        'tiktok' )
                ->whereHas('roles', fn($q) => $q->where('id', config('constant.roles.member')))
                ->where([['is_paused', 0], ['status', 'active'], ['approval_status', 1], ['uuid', $uuid]])
                ->first();

            if (!$member) {
                return $this->apiError(trans('messages.user_not_found'), 'user_not_found', [], 404);
            }

            $isFavorite = HostMembers::where('host_id', $authUser->id)
                ->where('member_id', $member->id)
                ->where('is_favorite', 1)
                ->exists() ? 1 : 0;

            $data = [
                'member' => [
                    'id' => $member->id,
                    'uuid' => $member->uuid,
                    'name' => $member->name,
                    // 'profile_image' => $member->profile_image_url ?? asset('default/no-image.jpg'),
                    'profile_image' => $member->featuredProfileImage?->file_url ?? null,
                    'joined_date' => $member->created_at->format('d M Y'),
                    'member_tag' => $member->member_tag ?? 'Frequent Member',
                    'is_favorite' => $isFavorite,
                    'about_description' => $member->about_description ?? '',
                    'instagram_handle' => $member->instagram_handle ?? null,
                    'tiktok' => $member->tiktok ?? null,
                ],
                'stats' => [
                    'invites_sent' => $member->invitesSentBy($authUser->id),
                    'invites_accepted' => $member->invites_accepted_count,
                    'invites_declined' => $member->invites_declined_count,
                    'events_attended' => $member->events_attended_count,
                    'events_missed' => $member->events_missed_count,
                ],
                'attended_events' => [
                    'count' => $member->attended_events_count,
                    'list' => $member->getAllAttendedEvents(5),
                ],
            ];

            DB::commit();

            return $this->apiSuccess($data);
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function addMembers(Request $request)
    {

        $authUser = $request->user();

        if (!$authUser->is_host) {
            return $this->apiError(
                trans('messages.only_host_access'),
                'only_host_access',
                [],
                403
            );
        }

        $activePlan = $authUser->active_plan;
        if (empty($activePlan)) {
            return $this->apiError(trans('api.no_active_subscription'), 'no_active_subscription', [], 400);
        }
        if (!$authUser->has_premium_plan) {
            return $this->apiError(trans('api.not_has_premium_plan'), 'not_has_premium_plan', [], 400);
        }

        DB::beginTransaction();
        try {
            $authUser = $request->user();

            if (!$authUser->is_host) {
                return $this->apiError(trans('messages.only_host_access'), 'only_host_access', [], 403);
            }

            $validator = Validator::make($request->all(), [
                'member_ids' => 'required|array|min:1',
                'member_ids.*' => 'exists:users,id',
            ]);

            if ($validator->fails()) {
                return $this->apiError($validator->errors()->first(), 'validation_error', $validator->errors(), 422);
            }

            $addedMembers = [];

            foreach ($request->member_ids as $memberId) {
                $member = User::where('id', $memberId)
                    ->whereHas('roles', fn($q) => $q->where('id', config('constant.roles.member')))
                    ->first();

                if (!$member) continue;

                $hostMember = HostMembers::updateOrCreate(
                    [
                        'host_id' => $authUser->id,
                        'member_id' => $member->id,
                    ],
                    [
                        'is_favorite' => 0,
                    ]
                );

                $addedMembers[] = [
                    'member_id' => $member->id,
                    'name' => $member->name,
                    'is_favorite' => $hostMember->is_favorite,
                ];
            }

            DB::commit();

            if (empty($addedMembers)) {
                return $this->apiError(trans('api.no_valid_members_found'), 'no_valid_members_found', [], 400);
            }

            return $this->apiSuccess([], trans('api.members_added_successfully'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function removeMember(Request $request)
    {

        $authUser = $request->user();
        if (!$authUser->is_host) {
            return $this->apiError(trans('messages.only_host_access'), 'only_host_access', [], 403);
        }
        $activePlan = $authUser->active_plan;
        if (empty($activePlan)) {
            return $this->apiError(trans('api.no_active_subscription'), 'no_active_subscription', [], 400);
        }
        if (!$authUser->has_premium_plan) {
            return $this->apiError(trans('api.not_has_premium_plan'), 'not_has_premium_plan', [], 400);
        }


        DB::beginTransaction();
        try {

            $validator = Validator::make($request->all(), [
                'member_id' => 'required|exists:users,uuid',
            ]);

            if ($validator->fails()) {
                return $this->apiError($validator->errors()->first(), 'validation_error', $validator->errors(), 422);
            }

            $member = User::select('id')->where('uuid', $request->member_id)->first();

            if (!$member) {
                return $this->apiError(trans('messages.user_not_found'), 'user_not_found', [], 404);
            }

            $hostMember = HostMembers::where('host_id', $authUser->id)
                ->where('member_id', $member->id)
                ->first();

            if (!$hostMember) {
                return $this->apiError(trans('api.member_not_linked_with_host'), 'member_not_linked_with_host', [], 404);
            }

            $hostMember->delete();

            DB::commit();

            return $this->apiSuccess([], trans('api.member_removed_successfully'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function toggleFavoriteMember(Request $request)
    {
        $authUser = $request->user();
        if (!$authUser->is_host) {
            return $this->apiError(trans('messages.only_host_access'), 'only_host_access', [], 403);
        }
        $activePlan = $authUser->active_plan;
        if (empty($activePlan)) {
            return $this->apiError(trans('api.no_active_subscription'), 'no_active_subscription', [], 400);
        }
        if (!$authUser->has_premium_plan) {
            return $this->apiError(trans('api.not_has_premium_plan'), 'not_has_premium_plan', [], 400);
        }

        DB::beginTransaction();
        try {

            $validator = Validator::make($request->all(), [
                'member_id' => 'required|exists:users,uuid',
            ]);

            if ($validator->fails()) {
                return $this->apiError($validator->errors()->first(), 'validation_error', $validator->errors(), 422);
            }

            $member = User::select('id')->where('uuid', $request->member_id)->first();

            if (!$member) {
                return $this->apiError(trans('messages.user_not_found'), 'user_not_found', [], 404);
            }

            //  Check if host-member relation exists
            $hostMember = HostMembers::where('host_id', $authUser->id)
                ->where('member_id', $member->id)
                ->first();

            if (!$hostMember) {
                return $this->apiError(trans('api.member_not_linked_with_host'), 'member_not_linked_with_host', [], 404);
            }

            //  Toggle favorite status (0 → 1 or 1 → 0)
            $hostMember->is_favorite = !$hostMember->is_favorite;
            $hostMember->save();

            DB::commit();

            return $this->apiSuccess([], trans('api.member_favorite_status_updated'));
        } catch (\Throwable $th) {
            DB::rollBack();
            return $this->apiError(trans('messages.error_message'));
        }
    }

    public function allAttendedEvents(Request $request)
    {
        $authUser = $request->user();

        if (!$authUser->is_host) {
            return $this->apiError(trans('messages.only_host_access'), 'only_host_access', [], 403);
        }

        try {
            // Validate UUID
            $validator = Validator::make($request->all(), [
                'member_id' => 'required|exists:users,uuid',
            ]);

            if ($validator->fails()) {
                return $this->apiError($validator->errors()->first(), 'validation_error', $validator->errors(), 422);
            }

            // Fetch member by UUID
            $member = User::where('uuid', $request->member_id)
                ->whereHas('roles', fn($q) => $q->where('id', config('constant.roles.member')))
                ->first();

            if (!$member) {
                return $this->apiError(trans('messages.user_not_found'), 'user_not_found', [], 404);
            }

            // Fetch paginated attended events (10 per page)
            $events = $member->getAllAttendedEvents(paginate: true);

            return $this->apiSuccess($events);
        } catch (\Throwable $th) {
            return $this->apiError(trans('messages.error_message'));
        }
    }
}
