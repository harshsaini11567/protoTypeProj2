<?php

namespace App\Domains\Core\Subscription\Models;

use Illuminate\Database\Eloquent\Model;
use App\Domains\Core\User\Models\User;

class PaymentMethod extends Model
{
   protected $fillable = [
        'user_id', 'type', 'stripe_payment_method_id', 'card_brand', 'card_last4',
        'expiry_month', 'expiry_year', 'is_default',
    ];

    protected $casts = [
        'is_default' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
