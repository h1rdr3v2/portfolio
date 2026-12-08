<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

/** Tells the site's owner that a visitor left their details; replying goes straight to the visitor. */
class LeadReceived extends Mailable
{
    public function __construct(
        public string $name,
        public string $email,
        public string $page,
    ) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            subject: 'New lead: '.$this->name,
            replyTo: [new Address($this->email, $this->name)],
        );
    }

    public function content(): Content
    {
        return new Content(
            markdown: 'mail.lead-received',
            with: [
                'pageUrl' => url($this->page),
                'receivedAt' => now(),
            ],
        );
    }
}
