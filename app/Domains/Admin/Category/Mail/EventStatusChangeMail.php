<?php

namespace App\Domains\Admin\Category\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Illuminate\Contracts\Queue\ShouldQueue;

class EventStatusChangeMail extends Mailable implements ShouldQueue
{
    use Queueable, SerializesModels;

    public $name, $event, $eventChangeStatus;

    /**
     * Create a new message instance.
     */
    public function __construct($name, $event, $eventChangeStatus)
    {
        $this->name = $name;
        $this->event = $event;
        $this->eventChangeStatus = $eventChangeStatus;
    }

    public function build()
    {
        $suject = trans('emails.event_status_change_by_admin.subject_'.$this->eventChangeStatus);
        return $this->subject($suject)->view('Category::event.emails.event_status_change_mail');
    }
}
