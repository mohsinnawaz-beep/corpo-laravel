<?php

namespace Modules\Corporate\Emails;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ContactUsMailable extends Mailable
{
    use Queueable, SerializesModels;

    protected $informationItems;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($informationItems) {
        $this->informationItems = $informationItems;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build() {
        $this->to(config('textbehind.client_email'))
            ->subject('TextBehind® // Corporate Contact Us');
        $informationItems = $this->informationItems;
        return $this->view('corporate::emails.contact-us.contact-us-email', compact('informationItems'));
    }
}
