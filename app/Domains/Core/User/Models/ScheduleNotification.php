<?php

namespace App\Domains\Core\User\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Domains\Core\User\Models\User;
use Illuminate\Support\Str;

class ScheduleNotification extends Model
{
    use HasFactory;

    protected $fillable = [
        'uuid',
        'user_id',
        'title',
        'message',
        'type',
        'url',
        'all_data',
        'schedule_at',
        'status',
        'send_mail',
    ];

    protected $casts = [
        'all_data' => 'array', 
        'target_members' => 'array',
        'schedule_at' => 'datetime',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            if (empty($model->uuid)) {
                $model->uuid = (string) Str::uuid();
            }
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
