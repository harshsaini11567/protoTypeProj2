<?php

namespace App\Domains\Admin\Subscription\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SubscriptionSuccessfulMail extends Mailable
{
    use Queueable, SerializesModels;

    public $user;
    public $plan;
    public $startDate;
    public $endDate;
    public $price;

    public function __construct($user, $plan, $startDate, $endDate, $price)
    {
        $this->user = $user;
        $this->plan = $plan;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->price = $price;
    }

    public function build()
    {
        return $this->subject('Your Subscription Has Been Activated')
                    ->view('Layouts::emails.subscription.subscription_success');
    }
}
