<?php

namespace App\Domains\Admin\Subscription\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class NewSubscriptionNotificationMail extends Mailable
{
    use Queueable, SerializesModels;

    public $superadminName;
    public $user;
    public $plan;
    public $startDate;
    public $endDate;
    public $price;

    /**
     * Create a new message instance.
     */
    public function __construct($superadminName, $user, $plan, $startDate, $endDate, $price)
    {
        $this->superadminName = $superadminName;
        $this->user = $user;
        $this->plan = $plan;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->price = $price;
    }

    public function build()
    {
        return $this->subject(trans('emails.subscription_activation_mail_super_admin.subject'))
                    ->view('Layouts::emails.subscription.new_subscription_notification');
    }
}
