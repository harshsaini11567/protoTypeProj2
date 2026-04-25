<?php

// namespace App\Domains\Admin\SubscriptionPlan\Mail;
namespace App\Domains\Admin\Subscription\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionExpiredRenewMail extends Mailable
{
    use Queueable, SerializesModels;
    public $user;
    public $language;
    
    public function __construct($user)
    {
        $this->user = $user;
        $this->language = $user->language ?? 'en';
    }

    public function build()
    {
        return $this->subject("Action needed: Update your payment to keep your subscription active")
                    ->view('Layouts::emails.subscription.subscription_expired_renew');
    }
}
