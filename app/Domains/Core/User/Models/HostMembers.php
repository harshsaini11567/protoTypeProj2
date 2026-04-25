<?php

namespace App\Domains\Core\User\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class HostMembers extends Model
{
    use HasFactory;

    protected $table = 'host_members';

    protected $fillable = [
        'host_id',
        'member_id',
        'is_favorite',
    ];

    // Optional relationships
    public function host()
    {
        return $this->belongsTo(User::class, 'host_id');
    }

    public function member()
    {
        return $this->belongsTo(User::class, 'member_id');
    }
}
