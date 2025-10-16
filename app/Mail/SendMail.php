<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;

class SendMail extends Mailable
{
    use Queueable, SerializesModels;
    public $title;
    public $html;

    public function __construct($title, $html)
    {
        $this->title = $title;
        $this->html = $html;
    }
    public function envelope()
    {
        return new Envelope(
            subject: $this->title,
        );
    }

    public function content()
    {
        return new Content(
            view: 'mails.sendmail',
            with: [
                'html' => $this->html,
            ]
        );
    }

    public function attachments()
    {
        return [];
    }
}
