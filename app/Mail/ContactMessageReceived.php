<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessageReceived extends Mailable
{
    /** @param  array<string, mixed>  $contact */
    public function __construct(public readonly array $contact)
    {
        $this->locale(config()->string('site.mail_locale'));
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->contact['email'], $this->contact['name'])],
            subject: __('mail.contact.subject', ['name' => $this->contact['name']]),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.contact-message');
    }
}
