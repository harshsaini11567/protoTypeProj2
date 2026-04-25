<?php

// namespace App\Domains\Admin\SubscriptionPlan\Mail;
namespace App\Domains\Admin\Subscription\Mail;


use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionExpiredMail extends Mailable
{
    use Queueable, SerializesModels;
    public $user;
    public $language;
    
    public function __construct($user)
    {
        $this->user = $user;
    }

    public function build()
    {
        return $this->subject("Your subscription has been expired")
                    ->view('Layouts::emails.subscription.subscription_expired');
    }
}
