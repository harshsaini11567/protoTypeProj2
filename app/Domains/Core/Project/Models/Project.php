<?php

namespace App\Domains\Core\Project\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Project extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'uuid',
        'title',
        'client_id',
        'type',
        'pre_sales_person_id',
        'post_sales_person_id',
        'duration_value',
        'duration_type',
        'award_date',
        'estimated_delivery_date',
        'tech_stack',
        'description',
    ];

    protected $casts = [
        'tech_stack' => 'array',
        'award_date' => 'date',
        'estimated_delivery_date' => 'date',
    ];

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($model) {
            $model->uuid = Str::uuid();
        });
    }

    public function preSalesPerson()
    {
        return $this->belongsTo(\App\Domains\Core\User\Models\User::class, 'pre_sales_person_id');
    }

    public function postSalesPerson()
    {
        return $this->belongsTo(\App\Domains\Core\User\Models\User::class, 'post_sales_person_id');
    }
}