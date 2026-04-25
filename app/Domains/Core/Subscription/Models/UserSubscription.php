<?php

namespace App\Domains\Core\Subscription\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\SubscriptionPlan\Models\SubscriptionPlan;
use App\Domains\Core\Subscription\Models\Transaction;

class UserSubscription extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'scheduled_plan',
        'stripe_subscription_id',
        'start_date',
        'end_date',
        'transaction_id',
        'original_transaction_id',
        'plan_details',
        'status',
        'cancel_at',
        'canceled_at',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'cancel_at' => 'datetime',
        'canceled_at' => 'datetime',
        'plan_details' => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function plan()
    {
        return $this->belongsTo(SubscriptionPlan::class);
    }

    // public function subscriptonInvoice()
    // {
    //     return $this->hasMany(SubscriptionInvoice::class, 'subscription_id');
    // }

    public function transactions()
    {
        return $this->hasMany(Transaction::class, 'subscription_id');
    }
}
