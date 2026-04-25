<?php

namespace App\Domains\Core\Event\Models;

use App\Domains\Core\User\Models\User;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domains\Core\Upload\Models\Uploads;
use Illuminate\Support\Str;

class EventMember extends Model
{
    use SoftDeletes;

    public $table = "event_members";

    protected $fillable = [
        'uuid',
        'event_id',
        'member_id',
        'qr_id',
        'invited_by',
        'status',
        'is_event_attended',
        'attended_at',
        // 'invite_type'
    ];

    protected $casts = [
        'attended_at' => 'datetime',
    ];


    protected static function boot()
    {
        parent::boot();
        static::creating(function (EventMember $model) {
            $model->uuid = Str::uuid();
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

    public function invitedBy()
    {
        return $this->belongsTo(User::class, 'invited_by', 'id');
    }

    public function uploads()
    {
        return $this->morphMany(Uploads::class, 'uploadsable');
    }
    
    public function qrImage()
    {
        return $this->morphOne(Uploads::class, 'uploadsable')->where('type', 'qr_image');
    }

    public function getQrImageUrlAttribute()
    {
        if ($this->qrImage) {
            return $this->qrImage->file_url;
        }
        return "";
    }


}
