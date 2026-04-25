<?php

namespace App\Domains\Core\Event\Services;

use App\Domains\Core\Category\Models\Category;
use App\Domains\Core\Category\Models\EventOffer;
use App\Domains\Core\Category\Models\EventRule;
use App\Domains\Core\Event\Models\Event;
use App\Domains\Core\Event\Models\EventContent;
use App\Domains\Core\Event\Models\EventReview;
use App\Traits\HasEventStatus;

class EventService
{
    use HasEventStatus;

    public function createUpdateEvent($request, $event = null)
    {
        $inputs = $request->only(['name', 'event_date_time', 'event_end_date_time', 'member_limit', 'category_id', 'location', 'event_rules', 'event_offers', 'description', 'generate_qr', 'cover_image']);
        if ($request->has('category_id') && !empty($request->category_id)) {
            $category = Category::where('uuid', $inputs['category_id'])->first();
            $inputs['category_id'] = $category->id;
        }
        if (!$event) {
            $inputs['status'] = 'pending';
            $event = Event::create($inputs);
        } else {
            $event->update($inputs);
        }

        // Handle cover image upload
        if ($request->hasFile('cover_image')) {
            $uploadId = null;
            $actionType = 'save';
            if ($coverImageRecord = $event->coverImage) {
                $uploadId = $coverImageRecord->id;
                $actionType = 'update';
            }
            uploadImage($event, $request->cover_image, 'event/cover-images', "event_cover_image", 'image', $actionType, $uploadId);
        }

        // Event Rule
        if ($request->has('event_rules') && !empty($request->event_rules)) {
            $eventRuleIds = EventRule::whereIn('uuid', $request->event_rules)->pluck('id')->toArray();
            $event->eventRules()->sync($eventRuleIds);
        }

        // Event Offer
        if ($request->has('event_offers') && !empty($request->event_offers)) {
            $eventOfferIds = EventOffer::whereIn('uuid', $request->event_offers)->pluck('id')->toArray();
            $event->eventOffers()->sync($eventOfferIds);
        }

        return $event;
    }

    public function createUpdateEventContent($request, $eventId = '', $eventContent = null)
    {
        $inputs = $request->only(['title', 'description']);
        if (!$eventContent) {
            $inputs['event_id'] = $eventId;
            $eventContent = EventContent::create($inputs);
        } else {
            $eventContent->update($inputs);
        }

        if ($request->has('files')) {
            foreach ($request->file('files') as $file) {
                uploadImage($eventContent, $file, 'event/contents', "attachment");
            }
        }

        if (isset($request->attachment_ids) && !empty($request->attachment_ids)) {
            foreach ($request->attachment_ids as $attachmentId) {
                deleteFile($attachmentId);
            }
        }

        return $eventContent;
    }

    // Get Event Content
    public function getEventContents($eventId = null, $isPaginated = false, $section = 'all', $limit = null)
    {
        $eventContents = EventContent::with(['event:id,uuid,name,event_date_time'])
            ->select('id', 'uuid', 'title', 'description', 'event_id', 'created_at')
            ->where('status', 'approved')
            ->whereHas('event.createdBy', function ($q) {
                $authId = auth('api')->id();
                $q->where(function ($sub) use ($authId) {
                    $sub->where('id', $authId)           // own events
                        ->where('approval_status', 1);  // approval mandatory
                })->orWhere(function ($sub) {
                    $sub->where('status', 'active')      // other hosts
                        ->where('is_paused', 0)
                        ->where('approval_status', 1);
                });
            })
            ->orderBy('created_at', 'desc');
        if (!empty($eventId)) {
            $eventContents = $eventContents->where('event_id', $eventId);
        } else {
            $keyword = request()->query('keyword', null);

            if ($section != 'explore') {
                $eventContents = $eventContents->whereHas('event', function ($q) {
                    $q->where('created_by', auth('api')->id());
                });
            }

            if (!empty($keyword)) {
                $eventContents = $eventContents->where(function ($query) use ($keyword) {
                    $query->where('title',  'like', '%' . $keyword . '%')->orWhere('description', 'like', '%' . $keyword . '%');
                });
            }
        }

        if ($isPaginated) {
            $eventContents = $eventContents->simplePaginate(config('constant.api_paginations.event_contents'))->through(function ($content) {
                $data = [
                    'id' => $content->uuid,
                    'title' => $content->title,
                    'description' => $content->description,
                    'like_count' => $content->like_count ?? 0,
                    'attachments' => $content->event_attachment_urls,
                    // 'event_date_time' => $content->created_at->translatedFormat(config('constant.date_format.date_time')),
                    'event_date_time' => $content->event?->event_date_time->translatedFormat(config('constant.date_format.date_time')),
                    'description' => $content->description,
                    'event_id' => $content->event?->uuid ?? '',
                    'event_name' => $content->event?->name ?? '',
                ];
                if (auth('api')->user()->is_member) {
                    $data['is_liked'] = $content->likes()->where('member_id', auth('api')->id())->exists();
                }
                return $data;
            });
        } else {
            // $eventContents = $eventContents->limit(4)->get()
            if ($limit) {
                $eventContents = $eventContents->limit($limit);
            } else {
                $eventContents = $eventContents->limit(4); // default
            }

            $eventContents = $eventContents->get()
                ->map(function ($content) {
                    $data = [
                        'id' => $content->uuid,
                        'title' => $content->title,
                        'like_count' => $content->like_count ?? 0,
                        'attachments' => $content->event_attachment_urls,
                        'event_date_time' => $content->created_at->translatedFormat(config('constant.date_format.date_time')),
                        'description' => $content->description,
                        'event_name' => $content->event?->name ?? ''
                    ];
                    if (auth('api')->user()->is_member) {
                        $data['is_liked'] = $content->likes()->where('member_id', auth('api')->id())->exists();
                    }
                    return $data;
                });
        }

        return $eventContents;
    }

    // public function getEventsList($request, $section = 'all')
    // {
    //     $status = $request->query('status', $section == 'explore' ? 'upcoming' : null);
    //     $keyword = $request->query('keyword', null);
    //     $categories = $request->query('category', null);
    //     $location = $request->query('location', null);


    //     $authUser = $request->user();
    //     $baseQuery = Event::with(['category:id,uuid,name', 'createdBy', 'invitedMembers']);

    //     // dd($section);

    //     // if ($section === 'active_events') {
    //     //         $baseQuery
    //     //       ->where('event_date_time', '<=', now())
    //     //     ->where('event_end_date_time', '>=', now());

    //     // }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | EXPLORE SECTION — SHOW ONLY UPCOMING EVENTS EXCLUDING INVITED/REQUESTED
    //     |--------------------------------------------------------------------------
    //     */
    //     if ($section === 'explore') {

    //         // Only upcoming events
    //         $baseQuery->where('event_date_time', '>=', now());

    //         // EXCLUDE events where user is invited OR has requested
    //         $baseQuery->whereDoesntHave('invitedMembers', function ($q) use ($authUser) {
    //             $q->where('member_id', $authUser->id)
    //                 ->whereIn('status', ['pending', 'accepted'])
    //                 ->orWhere('invited_by', $authUser->id);
    //         });
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | HOST FILTER — Host sees ONLY own events
    //     |--------------------------------------------------------------------------
    //     */
    //     if ($authUser->is_host) {
    //         $baseQuery->where('created_by', $authUser->id);
    //     }
        
    //     // When member, show only approved events
    //     if ($authUser->is_member) {
    //         $baseQuery->where('status', 'approved');
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | VIP MEMBER — Only see premium host events
    //     |--------------------------------------------------------------------------
    //     */
    //     // if ($authUser->is_member && $authUser->member_tag === 'vip' && $section !== 'explore') {
    //     //     $baseQuery->whereHas('createdBy.subscriptions.plan', function ($query) {
    //     //         $query->where('subscription_plans.plan_type', 'premium')
    //     //             ->where('user_subscriptions.status', 'active')
    //     //             ->where('user_subscriptions.end_date', '>=', now());
    //     //     });
    //     // }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | MEMBER — Show only invited/requested events (NOT for Explore)
    //     |--------------------------------------------------------------------------
    //     */
    //     if ($authUser->is_member && $section !== 'explore') {
    //         $baseQuery->whereHas('invitedMembers', function ($q) use ($authUser) {
    //             $q->where(function ($sub) use ($authUser) {
    //                 $sub->where('member_id', $authUser->id)
    //                     ->orWhere('invited_by', $authUser->id);
    //             })->where('status', '!=', 'denied');
    //         });
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | STATUS FILTERS — (Upcoming, Past, Requested)
    //     |--------------------------------------------------------------------------
    //     */
    //     if (!empty($status) && $section !== 'explore') {
    //         if ($status === 'upcoming') {
    //             // $baseQuery->where('event_date_time', '>=', now())
    //             // ->whereHas('invitedMembers', function ($q) use ($authUser) {
    //             //        $q->where('invited_by', $authUser->id)
    //             //     ->where('member_id', '!=', $authUser->id); // exclude self-invite
    //             // });
    //             $baseQuery->where('event_date_time', '>=', now());
    //             if ($authUser->is_host) {
    //                 $baseQuery->where('created_by', $authUser->id);
              
    //                 // $baseQuery->whereHas('invitedMembers', function ($q) use ($authUser) {
    //                 //     $q->where('invited_by', $authUser->id)
    //                 //         ->where('member_id', '!=', $authUser->id); // exclude self-invite
    //                 // });
    //             } elseif ($authUser->is_member) {

    //                 $baseQuery->whereHas('invitedMembers', function ($q) use ($authUser) {
    //                     $q
    //                         // ->where('invited_by', '!=', $authUser->id)
    //                         // ->where('member_id', '=', $authUser->id)
    //                         ->where('status',  'accepted'); // exclude self-invite
    //                 });
    //             }
    //         } elseif ($status === 'past') {
    //             $baseQuery->where('event_end_date_time', '<', now());

    //             if($authUser->is_member){
    //                     // filter via event_members
    //                     $baseQuery->whereHas('invitedMembers', function ($q) use ($authUser) {
    //                         $q->where('member_id', $authUser->id)
    //                         ->where('status', 'accepted');
    //                     });
    //             }
                        
                
    //         }
    //         elseif ($status === 'active') {
                
    //             // ACTIVE time window
    //             $baseQuery->where('event_date_time', '<=', now())
    //             ->where('event_end_date_time', '>=', now());
                
    //             if ($authUser->is_member) {
    //                     // dd('active_events');
    //                     //  EXCLUDE ALL invited / requested events
    //                     $baseQuery->wherehas('invitedMembers', function ($q) use ($authUser) {
    //                         $q->where('member_id', $authUser->id)
    //                         ->whereIn('status', ['accepted']);
    //                         // ->where('status', '!=', 'pending')
    //                         ;
    //                     });
    //                 }

    //                 if ($authUser->is_host) {
    //                     $baseQuery->where('created_by', $authUser->id);
    //                 }
    //         }

    //          elseif ($status === 'invited' && $authUser->is_member) {
    //             $baseQuery
    //                 // ->where('event_date_time', '>=', now()) // prevent past events
    //                 ->whereHas('invitedMembers', function ($q) use ($authUser) {
    //                     $q->where('member_id', $authUser->id)
    //                         ->where('invited_by','!=', $authUser->id)
    //                         ->whereIn('status', ['pending']);
    //                 });
    //         }


    //         // elseif ($status === 'active_events') {

    //         //     $baseQuery->where('event_date_time', '<=', now())
    //         //             ->where('event_end_date_time', '>=', now());

    //         //     // MEMBER → EXCLUDE self-requested events
    //         //     if ($authUser->is_member) {
    //         //         $baseQuery->whereDoesntHave('invitedMembers', function ($q) use ($authUser) {
    //         //             $q->where('member_id', $authUser->id)
    //         //             ->where('invited_by', $authUser->id)
    //         //             ->whereIn('status', ['pending', 'accepted']);
    //         //         });
    //         //     }
    //         // }
    //         // elseif ($status === 'requested' && $authUser->is_member) {
    //         //     $baseQuery->whereHas('invitedMembers', function ($q) use ($authUser) {
    //         //         $q->where('member_id', $authUser->id)
    //         //             ->where('invited_by', $authUser->id)
    //         //             ->whereIn('status', ['pending', 'accepted']);
    //         //     });
    //         // }
    //         elseif ($status === 'requested' && $authUser->is_member) {
    //             $baseQuery
    //                 ->where('event_date_time', '>=', now()) // prevent past events
    //                 ->whereHas('invitedMembers', function ($q) use ($authUser) {
    //                     $q->where('member_id', $authUser->id)
    //                         ->where('invited_by', $authUser->id)
    //                         ->whereIn('status', ['pending']);
    //                 });
    //         }
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | KEYWORD, CATEGORY & LOCATION FILTERS
    //     |--------------------------------------------------------------------------
    //     */
    //     if (!empty($keyword)) {
    //         $baseQuery->where(function ($query) use ($keyword) {
    //             $query->where('name', 'like', "%{$keyword}%")
    //                 ->orWhere('description', 'like', "%{$keyword}%");
    //         });
    //     }

    //     if (!empty($categories)) {
    //         $categoryIds = explode(',', $categories);
    //         $baseQuery->whereHas('category', function ($query) use ($categoryIds) {
    //             $query->whereIn('uuid', $categoryIds);
    //         });
    //     }

    //     if (!empty($location)) {
    //         $baseQuery->where('location', $location);
    //     }

    //     /*
    //     |--------------------------------------------------------------------------
    //     | EXCLUDE PAUSED HOST EVENTS
    //     |--------------------------------------------------------------------------
    //     */
    //     // $baseQuery->whereHas('createdBy', function ($q) {
    //     //     $q->where('is_paused', 0)
    //     //     ->where('approval_status', 1)
    //     //     ->where('status', 'active');
    //     // });
    //     $baseQuery->whereHas('createdBy', function ($q) use ($authUser) {
    //         $q->where(function ($sub) use ($authUser) {
    //             // YOUR OWN EVENTS → only approval_status is required
    //             $sub->where('id', $authUser->id)->where('approval_status', 1);
    //         })
    //             ->orWhere(function ($sub) {
    //                 // OTHER HOSTS' EVENTS → must be fully active
    //                 $sub->where('is_paused', 0)
    //                     ->where('status', 'active')
    //                     ->where('approval_status', 1);
    //             });
    //     });

    //     /*
    //     |--------------------------------------------------------------------------
    //     | PAGINATION + FORMATTING
    //     |--------------------------------------------------------------------------
    //     */
    //     $events = $baseQuery->orderBy('event_date_time', 'desc')
    //         ->select('id as db_id','id', 'uuid', 'name','status', 'event_date_time','event_end_date_time', 'member_limit', 'category_id', 'location', 'created_by')
    //         ->distinct()
    //         ->simplePaginate(config('constant.api_paginations.events'))
    //         // ->through(function ($event) use ($section, $authUser) {

    //         //     // $statusLabel = $event->event_date_time >= now() ? 'Soon' : 'Past';

    //         //     // Default label
    //         //     $statusLabel = 'Soon';

    //         //     // ACTIVE EVENT
    //         //     if ($event->event_date_time <= now() && $event->event_end_date_time >= now()
    //         //     ) {
    //         //         $statusLabel = 'Active';
    //         //     }
    //         //     // PAST EVENT
    //         //     elseif ($event->event_end_date_time < now()) {
    //         //         $statusLabel = 'Past';
    //         //     }


    //         //     if ($authUser->is_member) {
    //         //         $eventMember = $event->invitedMembers->firstWhere('member_id', $authUser->id);

    //         //         // if ($eventMember && $event->event_date_time >= now()) {
    //         //         //     $statusLabel = in_array($eventMember->status, ['pending', 'accepted'])
    //         //         //         ? ($eventMember->invited_by === $authUser->id ? 'Requested' : 'Invited')
    //         //         //         : 'Soon';
    //         //         // }
    //         //         if ($eventMember && in_array($eventMember->status, ['pending', 'accepted'])) {
    //         //             $statusLabel = $eventMember->invited_by === $authUser->id
    //         //                 ? 'Requested'
    //         //                 : 'Invited';
    //         //         }

    //         //     }

    //         ->through(function ($event) use ($authUser, $section) {

    //             $eventMember = $authUser->is_member
    //                 ? $event->invitedMembers->firstWhere('member_id', $authUser->id)
    //                 : null;

    //             // $statusLabel = $this->getEventStatusLabel($event, $authUser, $eventMember);


    //             $eventData = [
    //                 'id' => $event->uuid,
    //                 'db_id' => $event->db_id,
    //                 'category' => $event->category?->name,
    //                 'name' => $event->name,
    //                 'event_date_time' => $event->event_date_time->translatedFormat(config('constant.date_format.date_time')),
    //                 'event_end_date_time' => $event->event_end_date_time?->translatedFormat(
    //                     config('constant.date_format.date_time')
    //                 ) ?? '',
    //                 'member_limit' => $event->member_limit,
    //                 'event_location' => $event->eventLocation?->name,
    //                 'approved_member_count' => $event->approved_members_count,
    //                 'pending_member_count' => $event->pending_members_count,
    //                 'soon_or_pass_or_requested_or_invited_or_active' => $this->getEventStatusLabel($event, $authUser, $eventMember),
    //                 'cover_image' => $event->cover_image_url,
    //                 'status' => $event->status,
    //                 'is_event_full' => $event->isEventFull(),
    //             ];

    //             // if ($section === 'explore') {
    //             //     // $eventData['is_event_full'] = $event->member_limit <= $event->total_members_count;
    //             //     $eventData['is_event_full'] = $event->isEventFull();
    //             // }

    //             return $eventData;
    //         });

    //     return $events;
    // }


    public function getEventsList($request, $section = 'all', ?int $limit = null)
    {
        $status = $request->query('status', $section == 'explore' ? 'upcoming' : null);
        $keyword = $request->query('keyword', null);
        $categories = $request->query('category', null);
        $location = $request->query('location', null);


        $authUser = $request->user();
        $baseQuery = Event::with(['category:id,uuid,name', 'createdBy', 'invitedMembers']);


        /*
        |--------------------------------------------------------------------------
        | EXPLORE SECTION — SHOW ONLY UPCOMING EVENTS EXCLUDING INVITED/REQUESTED
        |--------------------------------------------------------------------------
        */
        if ($section === 'explore') {

            // Only upcoming events
            $baseQuery->where('event_date_time', '>=', now());

            // EXCLUDE events where user is invited OR has requested
            $baseQuery->whereDoesntHave('invitedMembers', function ($q) use ($authUser) {
                $q->where('member_id', $authUser->id)
                    ->whereIn('status', ['pending', 'accepted'])
                    ->orWhere('invited_by', $authUser->id);
            });
        }

        /*
        |--------------------------------------------------------------------------
        | HOST FILTER — Host sees ONLY own events
        |--------------------------------------------------------------------------
        */
        if ($authUser->is_host) {
            $baseQuery->where('created_by', $authUser->id);
        }
        
        // When member, show only approved events
        if ($authUser->is_member) {
            $baseQuery->where('status', 'approved');
        }

        /*
        |--------------------------------------------------------------------------
        | VIP MEMBER — Only see premium host events
        |--------------------------------------------------------------------------
        */
        // if ($authUser->is_member && $authUser->member_tag === 'vip' && $section !== 'explore') {
        //     $baseQuery->whereHas('createdBy.subscriptions.plan', function ($query) {
        //         $query->where('subscription_plans.plan_type', 'premium')
        //             ->where('user_subscriptions.status', 'active')
        //             ->where('user_subscriptions.end_date', '>=', now());
        //     });
        // }

        /*
        |--------------------------------------------------------------------------
        | MEMBER — Show only invited/requested events (NOT for Explore)
        |--------------------------------------------------------------------------
        */
        if ($authUser->is_member && $section !== 'explore') {
            $baseQuery->whereHas('invitedMembers', function ($q) use ($authUser) {
                $q->where(function ($sub) use ($authUser) {
                    $sub->where('member_id', $authUser->id)
                        ->orWhere('invited_by', $authUser->id);
                })->where('status', '!=', 'denied');
            });
        }

        /*
        |--------------------------------------------------------------------------
        | STATUS FILTERS — (Upcoming, Past, Requested)
        |--------------------------------------------------------------------------
        */
        if (!empty($status) && $section !== 'explore') {
            if ($status === 'upcoming') {
                // $baseQuery->where('event_date_time', '>=', now())
                // ->whereHas('invitedMembers', function ($q) use ($authUser) {
                //        $q->where('invited_by', $authUser->id)
                //     ->where('member_id', '!=', $authUser->id); // exclude self-invite
                // });
                $baseQuery->where('event_date_time', '>=', now());
                if ($authUser->is_host) {
                    $baseQuery->where('created_by', $authUser->id);
              
                    // $baseQuery->whereHas('invitedMembers', function ($q) use ($authUser) {
                    //     $q->where('invited_by', $authUser->id)
                    //         ->where('member_id', '!=', $authUser->id); // exclude self-invite
                    // });
                } elseif ($authUser->is_member) {

                    $baseQuery->whereHas('invitedMembers', function ($q) use ($authUser) {
                        $q
                            // ->where('invited_by', '!=', $authUser->id)
                            // ->where('member_id', '=', $authUser->id)
                            ->where('status',  'accepted'); // exclude self-invite
                    });
                }
            } elseif ($status === 'past') {
                $baseQuery->where('event_end_date_time', '<', now());

                if($authUser->is_member){
                        // filter via event_members
                        $baseQuery->whereHas('invitedMembers', function ($q) use ($authUser) {
                            $q->where('member_id', $authUser->id)
                            ->where('status', 'accepted');
                        });
                }
                        
                
            }
            elseif ($status === 'active') {
                
                // ACTIVE time window
                $baseQuery->where('event_date_time', '<=', now())
                ->where('event_end_date_time', '>=', now());
                
                if ($authUser->is_member) {
                        // dd('active_events');
                        //  EXCLUDE ALL invited / requested events
                        $baseQuery->wherehas('invitedMembers', function ($q) use ($authUser) {
                            $q->where('member_id', $authUser->id)
                            ->whereIn('status', ['accepted']);
                            // ->where('status', '!=', 'pending')
                            ;
                        });
                    }

                    if ($authUser->is_host) {
                        $baseQuery->where('created_by', $authUser->id);
                    }
            }

             elseif ($status === 'invited' && $authUser->is_member) {
                $baseQuery
                    // ->where('event_date_time', '>=', now()) // prevent past events
                    ->whereHas('invitedMembers', function ($q) use ($authUser) {
                        $q->where('member_id', $authUser->id)
                            ->where('invited_by','!=', $authUser->id)
                            ->whereIn('status', ['pending']);
                    });
            }


            // elseif ($status === 'active_events') {

            //     $baseQuery->where('event_date_time', '<=', now())
            //             ->where('event_end_date_time', '>=', now());

            //     // MEMBER → EXCLUDE self-requested events
            //     if ($authUser->is_member) {
            //         $baseQuery->whereDoesntHave('invitedMembers', function ($q) use ($authUser) {
            //             $q->where('member_id', $authUser->id)
            //             ->where('invited_by', $authUser->id)
            //             ->whereIn('status', ['pending', 'accepted']);
            //         });
            //     }
            // }
            // elseif ($status === 'requested' && $authUser->is_member) {
            //     $baseQuery->whereHas('invitedMembers', function ($q) use ($authUser) {
            //         $q->where('member_id', $authUser->id)
            //             ->where('invited_by', $authUser->id)
            //             ->whereIn('status', ['pending', 'accepted']);
            //     });
            // }
            elseif ($status === 'requested' && $authUser->is_member) {
                $baseQuery
                    ->where('event_date_time', '>=', now()) // prevent past events
                    ->whereHas('invitedMembers', function ($q) use ($authUser) {
                        $q->where('member_id', $authUser->id)
                            ->where('invited_by', $authUser->id)
                            ->whereIn('status', ['pending']);
                    });
            }
        }

        /*
        |--------------------------------------------------------------------------
        | KEYWORD, CATEGORY & LOCATION FILTERS
        |--------------------------------------------------------------------------
        */
        if (!empty($keyword)) {
            $baseQuery->where(function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhere('description', 'like', "%{$keyword}%");
            });
        }

        if (!empty($categories)) {
            $categoryIds = explode(',', $categories);
            $baseQuery->whereHas('category', function ($query) use ($categoryIds) {
                $query->whereIn('uuid', $categoryIds);
            });
        }

        if (!empty($location)) {
            $baseQuery->where('location', $location);
        }

        /*
        |--------------------------------------------------------------------------
        | EXCLUDE PAUSED HOST EVENTS
        |--------------------------------------------------------------------------
        */
        // $baseQuery->whereHas('createdBy', function ($q) {
        //     $q->where('is_paused', 0)
        //     ->where('approval_status', 1)
        //     ->where('status', 'active');
        // });
        $baseQuery->whereHas('createdBy', function ($q) use ($authUser) {
            $q->where(function ($sub) use ($authUser) {
                // YOUR OWN EVENTS → only approval_status is required
                $sub->where('id', $authUser->id)->where('approval_status', 1);
            })
                ->orWhere(function ($sub) {
                    // OTHER HOSTS' EVENTS → must be fully active
                    $sub->where('is_paused', 0)
                        ->where('status', 'active')
                        ->where('approval_status', 1);
                });
        });

        /*
        |--------------------------------------------------------------------------
        | PAGINATION + FORMATTING
        |--------------------------------------------------------------------------
        */
        // $events = $baseQuery->orderBy('event_date_time', 'desc')
        //     ->select('id as db_id','id', 'uuid', 'name','status', 'event_date_time','event_end_date_time', 'member_limit', 'category_id', 'location', 'created_by')
        //     ->distinct()
        //     ->simplePaginate(config('constant.api_paginations.events'))
        //     ->through(function ($event) use ($authUser, $section) {

        //         $eventMember = $authUser->is_member
        //             ? $event->invitedMembers->firstWhere('member_id', $authUser->id)
        //             : null;

        //         // $statusLabel = $this->getEventStatusLabel($event, $authUser, $eventMember);


        //         $eventData = [
        //             'id' => $event->uuid,
        //             'db_id' => $event->db_id,
        //             'category' => $event->category?->name,
        //             'name' => $event->name,
        //             'event_date_time' => $event->event_date_time->translatedFormat(config('constant.date_format.date_time')),
        //             'event_end_date_time' => $event->event_end_date_time?->translatedFormat(
        //                 config('constant.date_format.date_time')
        //             ) ?? '',
        //             'member_limit' => $event->member_limit,
        //             'event_location' => $event->eventLocation?->name,
        //             'approved_member_count' => $event->approved_members_count,
        //             'pending_member_count' => $event->pending_members_count,
        //             'soon_or_pass_or_requested_or_invited_or_active' => $this->getEventStatusLabel($event, $authUser, $eventMember),
        //             'cover_image' => $event->cover_image_url,
        //             'status' => $event->status,
        //             'is_event_full' => $event->isEventFull(),
        //         ];


        //         return $eventData;
        //     });

        // return $events;

        $baseQuery = $baseQuery
            ->orderBy('event_date_time', 'desc')
            ->select(
                'id as db_id',
                'id',
                'uuid',
                'name',
                'status',
                'event_date_time',
                'event_end_date_time',
                'member_limit',
                'category_id',
                'location',
                'created_by'
            )
            ->distinct();

        /*
        |--------------------------------------------------------------------------
        | PAGINATION vs LIMIT (DASHBOARD SAFE)
        |--------------------------------------------------------------------------
        */
        if ($limit !== null) {
            // 🔹 NO pagination (Dashboard / Explore)
            $events = $baseQuery->limit($limit)->get();
        } else {
            // 🔹 EXISTING API behavior (unchanged)
            $events = $baseQuery->simplePaginate(
                config('constant.api_paginations.events')
            );
        }

        /*
        |--------------------------------------------------------------------------
        | TRANSFORM (Collection vs Paginator SAFE)
        |--------------------------------------------------------------------------
        */
        $transform = function ($event) use ($authUser, $section) {

            $eventMember = $authUser->is_member
                ? $event->invitedMembers->firstWhere('member_id', $authUser->id)
                : null;

            return [
                'id' => $event->uuid,
                'db_id' => $event->db_id,
                'category' => $event->category?->name,
                'name' => $event->name,
                'event_date_time' => $event->event_date_time->translatedFormat(
                    config('constant.date_format.date_time')
                ),
                'event_end_date_time' => $event->event_end_date_time?->translatedFormat(
                    config('constant.date_format.date_time')
                ) ?? '',
                'member_limit' => $event->member_limit,
                'event_location' => $event->eventLocation?->name,
                'approved_member_count' => $event->approved_members_count,
                'pending_member_count' => $event->pending_members_count,
                'soon_or_pass_or_requested_or_invited_or_active' =>
                    $this->getEventStatusLabel($event, $authUser, $eventMember),
                'cover_image' => $event->cover_image_url,
                'status' => $event->status,
                'is_event_full' => $event->isEventFull(),
            ];
        };

        if ($events instanceof \Illuminate\Pagination\AbstractPaginator) {
            $events = $events->through($transform);
        } else {
            $events = $events->map($transform);
        }

        return $events;


    }

    public function eventDetails($event, $eventType)
    {
        $authUser = auth('api')->user();

        // Fetch member invitation if the user is a member
        $eventMember = $authUser->is_member
            ? $event->invitedMembers()->where('member_id', $authUser->id)->first()
            : null;

        // Basic event details
        $eventDetails = [
            'id' => $event->uuid,
            'event_member_uuid' => $eventMember ? $eventMember->uuid : null,
            'cover_image' => $event->cover_image_url,
            'category' => $event->category?->name,
            'name' => $event->name,
            'event_date_time' => $event->event_date_time->translatedFormat(config('constant.date_format.date_time')),
            'event_end_date_time' => $event->event_end_date_time?->translatedFormat(
                config('constant.date_format.date_time')
            ) ?? '',
            'event_location' => $event->eventLocation?->name,
            'description' => $event->description,
            'soon_or_pass_or_requested_or_invited_or_active' => $this->getEventStatusLabel($event, $authUser, $eventMember),
            'event_rules' => $event->eventRules->pluck('name'),
            'event_offers' => $event->eventOffers->pluck('name'),
            'event_status' => $event->status,
            'is_event_full' => $event->isEventFull(),
        ];

        // Performance metrics
        $eventDetails['performance_metrics'] = [
            'total_invitations' => $event->total_members_count,
            'rsvp' => $event->approved_members_count + $event->denied_members_count,
            'denied' => $event->denied_members_count,
        ];

        if ($eventType === 'upcoming') {
            $eventDetails['performance_metrics']['pending_approval'] = $event->pending_members_count;
        } else {
            $eventDetails['performance_metrics']['attended'] = $event->approved_members_count;
            $eventDetails['event_reviews'] = $this->getEventReviews($event->id, false);
        }

        $eventDetails['event_contents'] = $this->getEventContents($event->id, false);

        // Member-specific details
        if ($authUser->is_member) {
            $eventDetails['host'] = [
                'name' => optional($event->createdBy)->name,
                'profile_image' => optional($event->createdBy)->profile_image_url,
            ];

            if ($eventMember) {
                $isSelfRequest = $eventMember->invited_by == $authUser->id;
                $status = $eventMember->status;

                $eventDetails['member_uuid'] = $eventMember->uuid ?? null;
                $eventDetails['is_review'] = $event->event_end_date_time->isPast();

                $eventDetails['is_event_attended'] = $eventMember->is_event_attended == 1 ? true : false;

                $eventDetails['response_flag'] = in_array($status, ['accepted', 'denied']);

                switch ($status) {
                    case 'pending':
                        $eventDetails['pending_request'] = true;
                        $eventDetails['request_type'] = $isSelfRequest ? 'cancel' : 'approval';
                        break;

                    case 'accepted':
                        $eventDetails['accepted_request'] = true;
                        break;

                    case 'denied':
                        $eventDetails['denied_request'] = true;
                        break;
                }
            } else {
                // $eventDetails['is_requested'] = false;
                $eventDetails['is_event_attended'] = false;
                $eventDetails['is_requested'] =  $event->member_limit <= $event->total_members_count;
            }

            // $eventDetails['is_event_full'] = $event->member_limit <= $event->total_members_count;
            $eventDetails['is_event_full'] = $event->isEventFull();
        }



        return $eventDetails;
    }

    public function getEventReviews($eventId, $isPaginated = false)
    {
        $authUserId = auth('api')->id(); // get current host id

        $eventReviewsQuery = EventReview::with([
            'event:id,uuid,name,event_date_time',
            'member:id,uuid,name,member_tag'
        ])
            ->whereEventId($eventId)
            ->where('status', 'approved')
            ->select('id', 'uuid', 'review', 'event_id', 'member_id', 'created_at');

        if ($isPaginated) {
            $eventReviews = $eventReviewsQuery->simplePaginate(config('constant.api_paginations.event_reviews'))
                ->through(function ($review) use ($authUserId) {
                    return [
                        'id' => $review->uuid,
                        'review' => $review->review,
                        'attachments' => $review->event_review_attachment_urls,
                        'review_at' => $review->created_at->translatedFormat(config('constant.date_format.date_time')),

                        'event_id' => $review->event?->uuid ?? '',
                        'event_name' => $review->event?->name ?? '',

                        'member' => [
                            'name' => $review->member?->name,
                            'profile_image' => $review->member?->profile_image_url,
                            'tag' => $review->member?->member_tag,
                            'is_favorite' => $review->member?->hostedBy?->where('host_id', $authUserId)->first()?->is_favorite ?? 0
                        ]
                    ];
                });
        } else {
            $eventReviews = $eventReviewsQuery->limit(4)->get()
                ->map(function ($review) use ($authUserId) {
                    return [
                        'id' => $review->uuid,
                        'review' => $review->review,
                        'attachments' => $review->event_review_attachment_urls,
                        'review_at' => $review->created_at->translatedFormat(config('constant.date_format.date_time')),

                        'event_name' => $review->event?->name ?? '',

                        'member' => [
                            'name' => $review->member?->name,
                            'profile_image' => $review->member?->profile_image_url,
                            'tag' => $review->member?->member_tag,
                            'is_favorite' => $review->member?->hostedBy?->where('host_id', $authUserId)->first()?->is_favorite ?? 0
                        ]
                    ];
                });
        }

        return $eventReviews;
    }

}
