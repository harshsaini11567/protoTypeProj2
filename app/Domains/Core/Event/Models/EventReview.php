<?php

namespace App\Domains\Core\Event\Models;

use App\Domains\Core\Upload\Models\Uploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domains\Core\User\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class EventReview extends Model
{
    use SoftDeletes;

    public $table = "event_reviews";

    protected $fillable = [
        'uuid',
        'review',
        'event_id',
        'member_id',
        'status'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function(EventReview $model) {
            $model->uuid = Str::uuid();
        });

        static::deleting(function ($model) {
            // Correctly delete uploads attached to this review
            $model->uploads()->get()->each->delete();
        });
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }

    public function member()
    {
        return $this->belongsTo(User::class, 'member_id', 'id');
    }

    public function uploads()
    {
        return $this->morphMany(Uploads::class, 'uploadsable');
    }

    public function attachments()
    {
        return $this->uploads()->where('type', 'attachment');
    }

    public function getEventReviewAttachmentUrlsAttribute()
    {
        $eventAttachments = [];
        if ($this->attachments()->count() > 0) {
            foreach($this->attachments()->get() as $eventAttachment){
                $eventAttachments[] = $eventAttachment->file_url;
            }
            return $eventAttachments;
        }
        return "";
    }

    // Scopes
    public function scopeOfEvent(Builder $query, $eventId)
    {
        return $query->where('event_id', $eventId);
    }

    public function scopeOfMember(Builder $query, $memberId)
    {
        return $query->where('member_id', $memberId);
    }
}
