<?php

namespace App\Domains\Core\Event\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domains\Core\User\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Str;

class EventContentLike extends Model
{
    use SoftDeletes;

    public $table = "event_content_likes";

    protected $fillable = [
        'uuid',
        'event_content_id',
        'member_id'
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function(EventContentLike $model) {
            $model->uuid = Str::uuid();
        });
    }

    public function event()
    {
        return $this->belongsTo(EventContent::class, 'event_content_id', 'id');
    }

    public function member()
    {
        return $this->belongsTo(User::class, 'member_id', 'id');
    }

    public function scopeCheckIds(Builder $query, $eventContentId, $memberId)
    {
        return $query->where('event_content_id', $eventContentId)->where('member_id', $memberId);
    }
}
