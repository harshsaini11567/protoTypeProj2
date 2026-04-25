<?php

namespace App\Domains\Core\SubscriptionPlan\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class SubscriptionPlan extends Model
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use SoftDeletes;

    protected $table = 'subscription_plans';

    // Laravel will automatically handle timestamps if true (default is true)
    public $timestamps = true;

    // Tell Eloquent to treat these columns as Carbon instances
    protected $dates = [
        'created_at',
        'updated_at',
        'deleted_at',
    ];

    // Fillable columns - match your DB columns exactly
    protected $fillable = [
        'name',
        'price',
        'currency',
        'features',
        'ios_product_id',
        'event_per_month',
        'plan_type',
        'stripe_product_id',
        'stripe_price_id',
    ];

    protected $casts = [
        'features' => 'array', // auto-casts JSON to array
        'price' => 'decimal:2',
    ];

}
