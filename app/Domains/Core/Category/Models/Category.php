<?php

namespace App\Domains\Core\Category\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;
use App\Domains\Core\User\Models\User;

class Category extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'name',
        'parent_id',   //  added for subcategory support
        'created_by',
        'updated_by',
        'deleted_by',
    ];

    // =========================
    // AUTO UUID GENERATION
    // =========================
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->uuid = (string) Str::uuid();
        });
    }

    // =========================
    // RELATION: PARENT CATEGORY
    // =========================
    public function parent()
    {
        return $this->belongsTo(Category::class, 'parent_id');
    }

    // =========================
    // RELATION: CHILD CATEGORIES
    // =========================
    public function children()
    {
        return $this->hasMany(Category::class, 'parent_id');
    }

    // =========================
    // EVENTS RELATION
    // =========================
    public function events()
    {
        return $this->hasMany(\App\Domains\Core\Event\Models\Event::class, 'category_id');
    }

    public function eventOffers()
    {
        return $this->hasMany(\App\Domains\Core\Event\Models\EventOffer::class, 'category_id');
    }

    public function eventRules()
    {
        return $this->hasMany(\App\Domains\Core\Event\Models\EventRule::class, 'category_id');
    }

    // =========================
    // USER RELATIONS
    // =========================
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