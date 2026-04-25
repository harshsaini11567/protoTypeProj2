<?php

namespace App\Domains\Core\Category\Models;

use App\Domains\Core\Event\Models\Event;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domains\Core\User\Models\User;
use Illuminate\Support\Str;

class EventLocation extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'name',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function (EventLocation $model) {
            $model->uuid = Str::uuid();
        });
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'location', 'id');
    }

    public function eventOffers()
    {
        return $this->hasMany(EventOffer::class, 'category_id');
    }

    public function eventRules()
    {
        return $this->hasMany(EventRule::class, 'category_id');
    }

    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updater()
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    public function deleter()
    {
        return $this->belongsTo(User::class, 'deleted_by');
    }
}
