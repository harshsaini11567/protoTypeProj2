<?php

namespace App\Domains\Core\Event\Models;

use App\Domains\Core\Category\Models\Category;
use App\Domains\Core\Category\Models\EventLocation;
use App\Domains\Core\Category\Models\EventOffer;
use App\Domains\Core\Category\Models\EventRule;
use App\Domains\Core\Upload\Models\Uploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domains\Core\User\Models\User;
use Illuminate\Support\Str;

class Event extends Model
{
    use SoftDeletes;

    public $table = "events";

    protected $attributes = [
        'status' => 'pending',
    ];


    protected $fillable = [
        'uuid',
        'name',
        'event_date_time',
        'event_end_date_time',
        'member_limit',
        'category_id',
        'description',
        'location',
        'generate_qr',
        'status',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'event_date_time' => 'datetime',
            'event_end_date_time' => 'datetime',
        ];
    }

    protected static function boot()
    {
        parent::boot();
        static::creating(function (Event $model) {
            $model->uuid = Str::uuid();
            $model->created_by = auth('api')->user()->id;
        });

        // static::deleting(function ($model) {
        //     // Detach rules/offers
        //     $model->eventRules()->detach();
        //     $model->eventOffers()->detach();

        //     // Delete child models
        //     $model->eventContents()->each->delete();
        //     $model->eventReviews()->each->delete();
        //     $model->invitedMembers()->delete();

        //     // Delete uploads (cover image + others)
        //     $model->uploads()->each->delete();
        // });

        static::deleting(function ($model) {
            // Detach rules/offers
            $model->eventRules()->detach();
            $model->eventOffers()->detach();

            // Delete child models
            $model->eventContents()->get()->each->delete();
            $model->eventReviews()->get()->each->delete();
            $model->invitedMembers()->delete();

            // Delete uploads (cover image + others)
            $model->uploads()->get()->each->delete();
        });
        
    }

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id');
    }

    public function eventLocation()
    {
        return $this->belongsTo(EventLocation::class, 'location', 'id');
    }

    public function eventRules()
    {
        return $this->belongsToMany(EventRule::class, 'rule_event', 'event_id', 'event_rule_id');
    }

    public function eventOffers()
    {
        return $this->belongsToMany(EventOffer::class, 'offer_event', 'event_id', 'event_offer_id');
    }

    public function createdBy()
    {
        return $this->belongsTo(User::class, 'created_by', 'id');
    }

    public function uploads()
    {
        return $this->morphMany(Uploads::class, 'uploadsable');
    }

    public function coverImage()
    {
        return $this->morphOne(Uploads::class, 'uploadsable')->where('type', 'event_cover_image');
    }

    public function getCoverImageUrlAttribute()
    {
        if ($this->coverImage) {
            return $this->coverImage->file_url;
        }
        return "";
    }

    public function eventContents()
    {
        return $this->hasMany(EventContent::class, 'event_id', 'id');
    }

    public function eventReviews()
    {
        return $this->hasMany(EventReview::class, 'event_id', 'id');
    }

    public function invitedMembers()
    {
        return $this->hasMany(EventMember::class, 'event_id', 'id');
    }

    // public function getTotalMembersCountAttribute()
    // {
    //     return $this->invitedMembers()->count();
    // }

    // public function getPendingMembersCountAttribute()
    // {
    //     return $this->invitedMembers()->where('status', 'pending')->count();
    // }

    // public function getApprovedMembersCountAttribute()
    // {
    //     return $this->invitedMembers()->where('status', 'accepted')->count();
    // }

    // public function getDeniedMembersCountAttribute()
    // {
    //     return $this->invitedMembers()->where('status', 'denied')->count();
    // }

    public function getPendingMembersCountAttribute()
    {
        return $this->invitedMembers()
            ->where('status', 'pending')
            ->whereHas('member', function ($q) {
                $q->where('is_paused', 0)
                    ->where('status', 'active');
            })
            ->count();
    }

    public function getApprovedMembersCountAttribute()
    {
        return $this->invitedMembers()
            ->where('status', 'accepted')
            ->whereHas('member', function ($q) {
                $q->where('is_paused', 0)
                    ->where('status', 'active');
            })
            ->count();
    }

    public function getDeniedMembersCountAttribute()
    {
        return $this->invitedMembers()
            ->where('status', 'denied')
            ->whereHas('member', function ($q) {
                $q->where('is_paused', 0)
                    ->where('status', 'active');
            })
            ->count();
    }

    public function getTotalMembersCountAttribute()
    {
        return $this->invitedMembers()
            ->whereHas('member', function ($q) {
                $q->where('is_paused', 0)
                    ->where('status', 'active');
            })
            ->count();
    }

    public function isEventFull(): bool
    {
        if (empty($this->member_limit)) {
            return false;
        }

        $acceptedCount = $this->invitedMembers()
            ->where('status', 'accepted')
            ->whereHas('member', function ($q) {
                $q->where('is_paused', 0)
                    ->where('status', 'active');
            })
            ->count();

        return $acceptedCount >= $this->member_limit;
    }
}
