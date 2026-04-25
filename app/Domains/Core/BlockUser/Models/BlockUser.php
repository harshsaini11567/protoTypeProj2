<?php

namespace App\Domains\Core\BlockUser\Models;
use App\Domains\Core\User\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\SoftDeletes;

class BlockUser extends Model
{
     use HasFactory;

    protected $table = 'block_users';

    protected $fillable = [
        'user_id',
        'blocked_by',
        // 'status',
        'reason',
        'blocked_at',
        'unblocked_at',
    ];

     protected $casts = [
        'blocked_at' => 'datetime',
        'unblocked_at' => 'datetime',
    ];


    protected static function boot()
    {
        parent::boot();

        static::creating(function (BlockUser $model) {
            $model->uuid = Str::uuid();
        });
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function blockedBy()
    {
        return $this->belongsTo(User::class, 'blocked_by');
    }

    public function blockedUser()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

}
