<?php

namespace App\Domains\Core\Category\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use App\Domains\Core\User\Models\User;
use Illuminate\Support\Str;

class EventOffer extends Model
{
    use SoftDeletes;

    public $table = 'event_offers';

    protected $fillable = [
        'uuid',
        'category_id',
        'name',
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    protected static function boot()
    {
        parent::boot();
        static::creating(function(EventOffer $model) {
            $model->uuid = Str::uuid();
            $model->created_by = auth('web')->user()->id;
            $model->updated_by = auth('web')->user()->id;
        });

        static::deleting(function(EventOffer $model) {
            $model->deleted_by = auth('web')->user()->id;
            $model->save();
        });

        static::updating(function(EventOffer $model) {
            $model->updated_by = auth('web')->user()->id;
        });
    }

    public function eventCategory()
    {
        return $this->belongsTo(Category::class, 'category_id');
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
