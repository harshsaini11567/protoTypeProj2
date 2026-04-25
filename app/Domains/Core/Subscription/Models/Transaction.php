<?php

namespace App\Domains\Core\Subscription\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Core\User\Models\User;
use App\Domains\Core\Subscription\Models\UserSubscription;
use App\Domains\Core\Subscription\Models\PaymentMethod;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'plan_id',
        'payment_method_id',
        'subscription_id',
        'amount',
        'currency',
        'payment_status',
        'payment_method',
        'payment_data',
        'user_data',
        'plan_data',
        'payment_id',
        'registration_id',
    ];

    protected $casts = [
        'payment_data' => 'array',
        'user_data'    => 'array',
        'plan_data'    => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subscription()
    {
        return $this->belongsTo(UserSubscription::class, 'subscription_id');
    }
    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class, 'payment_method_id');
    }

}
