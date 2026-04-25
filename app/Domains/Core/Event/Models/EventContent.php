<?php

namespace App\Domains\Core\Event\Models;

use App\Domains\Core\Upload\Models\Uploads;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domains\Core\User\Models\User;
use Illuminate\Support\Str;

class EventContent extends Model
{
    use SoftDeletes;

    public $table = "event_contents";

    protected $fillable = [
        'uuid',
        'event_id',
        'title',
        'description',
        'status',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function(EventContent $model) {
            $model->uuid = Str::uuid();
        });

        //  static::deleting(function ($model) {
        //     // Delete uploads attached to this content
        //     $model->uploads()->each->delete();
        // });

        // static::deleting(function ($model) {
        //     // Correctly delete uploads attached to this content
        //     $model->uploads()->get()->each->delete();
        // });

        static::deleting(function ($model) {
            $model->uploads->each->delete();
        });
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id', 'id');
    }

    public function uploads()
    {
        return $this->morphMany(Uploads::class, 'uploadsable');
    }

    public function attachments()
    {
        return $this->uploads()->where('type', 'attachment');
    }

    public function getEventAttachmentUrlsAttribute()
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

    public function likes(){
        return $this->hasMany(EventContentLike::class, 'event_content_id', 'id');
    }

    public function getLikeCountAttribute()
    {
        return $this->likes()->count();
    }
}
