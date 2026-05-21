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
    use HasFactory, Notifiable, SoftDeletes, HasApiTokens;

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

}
