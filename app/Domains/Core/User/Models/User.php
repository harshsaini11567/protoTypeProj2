<?php

namespace App\Domains\Core\User\Models;

use App\Domains\Api\Auth\Emails\SendResetPasswordOtpMail;
use App\Domains\Core\Event\Models\Event;
use App\Domains\Core\Category\Models\EventLocation;
use App\Domains\Core\Event\Models\EventMember;
use App\Domains\Core\Role\Models\Role;
use App\Domains\Core\Subscription\Models\UserSubscription;
use App\Domains\Core\Upload\Models\Uploads;
use App\Domains\Core\VenueType\Models\VenueType;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Laravel\Sanctum\HasApiTokens;

use App\Scopes\ActiveUserScope;
use App\Domains\Core\Event\Services\EventService;


class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable, SoftDeletes, HasApiTokens;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'uuid',
        'name',
        'company_name',
        'email',
        'password',
        'contact_number',
        'instagram_handle',
        'tiktok',
        'venue_name',
        'venue_type',
        'venue_description',
        'status',
        'member_tag',
        'about_description',
        'is_first_login',
        'approval_status',
        'fcm_token',
        'stripe_user_id',
        'is_paused',
        'device_token',
        'event_location_id',
    ];


    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function (User $model) {
            $model->uuid = Str::uuid();
        });
    }


    protected static function booted()
    {
        parent::booted();

        static::addGlobalScope(new ActiveUserScope);
    }



    public function sendPasswordResetOtpNotification($user, $token, $subject, $expiretime)
    {
        Mail::to($user->email)->send(new SendResetPasswordOtpMail($user, $token, $subject, $expiretime));
    }

    public function roles()
    {
        return $this->belongsToMany(Role::class);
    }

    public function hasRole($roleId)
    {
        return $this->roles()->where('id', $roleId)->exists();
    }

    public function getIsSuperAdminAttribute()
    {
        return $this->roles()->where('id', config('constant.roles.super_admin'))->exists();
    }

    public function getIsAdminAttribute()
    {
        return $this->roles()->where('id', config('constant.roles.super_admin'))->exists();
    }

    public function getIsHostAttribute()
    {
        return $this->roles()->where('id', config('constant.roles.host'))->exists();
    }

    public function getIsMemberAttribute()
    {
        return $this->roles()->where('id', config('constant.roles.member'))->exists();
    }

    public function uploads()
    {
        return $this->morphMany(Uploads::class, 'uploadsable');
    }

    public function profileImage()
    {
        return $this->morphOne(Uploads::class, 'uploadsable')->where('type', 'user_profile');
    }

    public function getProfileImageUrlAttribute()
    {
        if ($this->profileImage) {
            return $this->profileImage->file_url;
        }
        return "";
    }

    public function profileImages()
    {
        return $this->morphMany(Uploads::class, 'uploadsable')
            ->where('type', 'user_profile');
    }

    public function featuredProfileImage()
    {
        return $this->morphOne(Uploads::class, 'uploadsable')
            ->where('type', 'user_profile')
            ->where('is_featured', 1);
    }


    public function venueType()
    {
        return $this->belongsTo(VenueType::class, 'venue_type', 'id');
    }

    public function subscriptions()
    {
        return $this->hasMany(UserSubscription::class, 'user_id', 'id');
    }

    public function activeSubscription()
    {
        return $this->subscriptions()
            // ->where('status', 'active')
            ->whereIn('status', ['active', 'active_cancelled', 'in_grace'])
            ->where('end_date', '>', now())
            ->latest()->first();
    }

    // public function activeSubscription()
    // {
    //     return $this->hasOne(UserSubscription::class, 'user_id')
    //         ->whereIn('status', ['active', 'active_cancelled', 'in_grace'])
    //         ->where('end_date', '>', now())
    //         ->whereHas('plan', function($query) {
    //             $query->where('plan_slug', config('constant.plan_name.premium'));
    //         })
    //         ->latestOfMany();
    // }

    public function getHasActiveSubscriptionAttribute(): bool
    {
        return $this->activeSubscription() ? true : false;
    }

    public function getActivePlanAttribute()
    {
        $subscription = $this->activeSubscription();

        if (!$subscription || empty($subscription->plan_details)) {
            return null;
        }

        return is_array($subscription->plan_details) ? (object) $subscription->plan_details : $subscription->plan_details;
    }


    public function getHasBasicPlanAttribute(): bool
    {
        return $this->has_active_subscription && $this->active_plan?->plan_type === 'basic';
    }

    public function getHasPremiumPlanAttribute(): bool
    {
        return $this->has_active_subscription && $this->active_plan?->plan_type === 'premium';
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'created_by', 'id');
    }

    public function eventMemberships()
    {
        return $this->hasMany(EventMember::class, 'member_id', 'id');
    }

    // Total invitations received from any host
    public function getInvitesCountAttribute()
    {
        return $this->eventMemberships()->count();
    }

    // Invitations sent by a specific host
    public function invitesSentBy($hostId)
    {
        return $this->eventMemberships()->where('invited_by', $hostId)->count();
    }

    // Accepted invitations
    public function getInvitesAcceptedCountAttribute()
    {
        return $this->eventMemberships()->where('status', 'accepted')->count();
    }

    // Declined invitations
    public function getInvitesDeclinedCountAttribute()
    {
        return $this->eventMemberships()->where('status', 'declined')->count();
    }

    // Attended events (accepted + attended)
    public function getEventsAttendedCountAttribute()
    {
        return $this->eventMemberships()
            ->where('status', 'accepted')
            ->where('is_event_attended', 1)
            ->count();
    }

    // Missed events (past events not attended)
    public function getEventsMissedCountAttribute()
    {
        return $this->eventMemberships()
            ->whereHas('event', function ($q) {
                $q->where('event_date_time', '<', now());
            })
            ->whereIn('status', ['pending', 'accepted'])
            ->count();
    }

    // Attended event count (past + attended)
    public function getAttendedEventsCountAttribute()
    {
        /* return $this->eventMemberships()
            ->where('is_event_attended', 1)
            ->whereHas('event', function ($q) {
                $q->where('event_date_time', '<', now());
            })
            ->count(); */

        $query = Event::select('id', 'uuid', 'name', 'event_date_time', 'location', 'category_id')
            ->whereHas('invitedMembers', function ($q) {
                $q->where('member_id', $this->id)
                    ->whereIn('status', ['accepted', 'attended']);
            })
            ->withCount([
                'invitedMembers as accepted_count' => fn($q) => $q->where('status', 'accepted'),
                'invitedMembers as pending_count' => fn($q) => $q->where('status', 'pending'),
            ])
            ->with('category:id,name')
            ->orderBy('event_date_time', 'desc');

        return $query->count();
    }

  
    public function getAllAttendedEvents($limit = null, $paginate = false)
    {
        $query = Event::select('id', 'uuid', 'name', 'event_date_time', 'location', 'category_id','member_limit')
            ->whereHas('invitedMembers', function ($q) {
                $q->where('member_id', $this->id)
                    ->whereIn('status', ['accepted', 'attended']);
            })
            ->with([
                'invitedMembers' => fn($q) => $q->where('member_id', $this->id),
            ])
            ->withCount([
                'invitedMembers as accepted_count' => fn($q) => $q->where('status', 'accepted'),
                'invitedMembers as pending_count' => fn($q) => $q->where('status', 'pending'),
            ])
            ->with('category:id,name')
            ->orderBy('event_date_time', 'desc');


        /**
         * --------------------------------------------------------------
         * PAGINATED VERSION
         * --------------------------------------------------------------
         */
        if ($paginate) {
            return $query->paginate(10)->through(function ($event) {

                $authUser = request()->user();

                $eventMember = $event->invitedMembers->first();
                $memberStatus = $eventMember?->status;
                $invitedBy = $eventMember?->invited_by;

                // Default
                // $statusLabel = $event->event_date_time >= now() ? 'Soon' : 'Past';


                // Default
                // $statusLabel = 'Soon';

                // // PAST
                // if ($event->event_end_date_time < now()) {
                //     $statusLabel = 'Past';
                // }
                // // ACTIVE
                // elseif ($event->event_date_time <= now() && $event->event_end_date_time >= now() ) {
                //     $statusLabel = 'Active';
                // }


                if ($authUser->is_member && $eventMember) {

                    if (in_array($memberStatus, ['pending', 'accepted'])) {

                        // Requested by this user
                        if ($invitedBy == $authUser->id) {
                            $statusLabel = 'Requested';

                            // Invited by someone else
                        } else {
                            $statusLabel = 'Invited';
                        }
                    }
                }

                return [
                    'id' => $event->id,
                    'uuid' => $event->uuid,
                    'name' => $event->name,
                    'event_date_time' => $event->event_date_time,
                    'location' => $event->eventLocation?->name,
                    'category' => optional($event->category)->name,
                    'accepted_count' => $event->accepted_count,
                    'pending_count' => $event->pending_count,
                    'cover_image' => $event->cover_image_url,
                    'soon_or_pass_or_requested_or_invited_or_active' =>  $this->getEventStatusLabel($event, $authUser, $eventMember),
                    'is_event_full' => $event->isEventFull(),
                ];
            });
        }


        /**
         * --------------------------------------------------------------
         * LIMIT VERSION (NO PAGINATION)
         * --------------------------------------------------------------
         */
        if ($limit) {
            $query->take($limit);
        }

        return $query->get()->map(function ($event) {

            $authUser = request()->user();

            $eventMember = $event->invitedMembers->first();
            $memberStatus = $eventMember?->status;
            $invitedBy = $eventMember?->invited_by;

            // Default
            // $statusLabel = $event->event_date_time >= now() ? 'Soon' : 'Past';


            // $statusLabel = 'Soon';

            // // PAST
            // if ($event->event_end_date_time < now()) {
            //     $statusLabel = 'Past';
            // }
            // // ACTIVE
            // elseif ($event->event_date_time <= now() && $event->event_end_date_time >= now() ) {
            //     $statusLabel = 'Active';
            // }
            // $statusLabel = $this->eventService->getEventStatusLabel($event, $authUser, $eventMember);


            // if ($authUser->is_member && $eventMember) {

            //     if (in_array($memberStatus, ['pending', 'accepted'])) {

            //         // Requested by this user
            //         if ($invitedBy == $authUser->id) {
            //             $statusLabel = 'Requested';

            //             // Invited by someone else
            //         } else {
            //             $statusLabel = 'Invited';
            //         }
            //     }
            // }

            return [
                'id' => $event->id,
                'uuid' => $event->uuid,
                'name' => $event->name,
                'event_date_time' => $event->event_date_time,
                'location' => $event->eventLocation?->name,
                'category' => optional($event->category)->name,
                'accepted_count' => $event->accepted_count,
                'pending_count' => $event->pending_count,
                'cover_image' => $event->cover_image_url,
                'soon_or_pass_or_requested_or_invited_or_active' =>  $this->getEventStatusLabel($event, $authUser, $eventMember),
                'is_event_full' => $event->isEventFull(),
            ];
        });
    }

    public function getMemberEvents($paginate = true, $limit = null)
    {
        $authUser = request()->user();

        $query = Event::select('id', 'uuid', 'name', 'event_date_time', 'location', 'category_id')
            ->whereHas('invitedMembers', function ($q) use ($authUser) {
                $q->where('member_id', $authUser->id)
                    ->whereIn('status', ['accepted', 'attended', 'pending']); // include pending for requested logic
            })
            ->withCount([
                'invitedMembers as accepted_count' => fn($q) => $q->where('status', 'accepted'),
                'invitedMembers as pending_count' => fn($q) => $q->where('status', 'pending'),
            ])
            ->with('category:id,name')
            ->orderBy('event_date_time', 'desc');

        $processEvent = function ($event) use ($authUser) {
            $eventMember = $event->invitedMembers()
                ->where('member_id', $authUser->id)
                ->first();

            // Default status
            // $statusLabel = $event->event_date_time >= now() ? 'Soon' : 'Past';


            // Default
            // $statusLabel = 'Soon';

            // // PAST
            // if ($event->event_end_date_time < now()) {
            //     $statusLabel = 'Past';
            // }
            // // ACTIVE
            // elseif (
            //     $event->event_date_time <= now() &&
            //     $event->event_end_date_time >= now()
            // ) {
            //     $statusLabel = 'Active';
            // }

            // $statusLabel = $this->eventService->getEventStatusLabel($event, $authUser, $eventMember);


            // Override for members if requested or invited
            if ($authUser->is_member && $eventMember) {
                if (in_array($eventMember->status, ['pending', 'accepted'])) {
                    $statusLabel = $eventMember->invited_by === $authUser->id ? 'Requested' : 'Invited';
                }
            }

            return [
                'id' => $event->id,
                'uuid' => $event->uuid,
                'name' => $event->name,
                'event_date_time' => $event->event_date_time->translatedFormat(config('constant.date_format.date_time')),
                'location' => $event->eventLocation?->name,
                'category' => optional($event->category)->name,
                'accepted_count' => $event->accepted_count,
                'pending_count' => $event->pending_count,
                'cover_image' => $event->cover_image_url,
                'soon_or_pass_or_requested_or_invited_or_active' => $this->getEventStatusLabel($event, $authUser, $eventMember),
            ];
        };

        if ($paginate) {
            return $query->simplePaginate($limit ?? 10)->through($processEvent);
        }

        if ($limit) {
            $query->take($limit);
        }

        return $query->get()->map($processEvent);
    }

    public function hostMembers()
    {
        // All members added by this host
        return $this->hasMany(HostMembers::class, 'host_id');
    }

    public function hostedBy()
    {
        // The host this member belongs to (if any)
        return $this->hasOne(HostMembers::class, 'member_id');
    }

    public function favoriteMembers()
    {
        return $this->hasMany(HostMembers::class, 'host_id')
            ->where('is_favorite', 1)
            ->with('member');
    }

    public function eventLocation()
    {
        return $this->belongsTo(EventLocation::class, 'event_location_id', 'id');
    }

    // public function activeSubscription()
    // {
    //     return $this->hasOne(UserSubscription::class, 'user_id')
    //         ->whereIn('status', ['active', 'active_cancelled', 'in_grace'])
    //         ->where('end_date', '>', now())
    //         ->whereHas('plan', function($query) {
    //             $query->where('plan_slug', config('constant.plan_name.premium'));
    //         })
    //         ->latestOfMany();
    // }

}
