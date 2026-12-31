<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class ContactMessageReceived extends Mailable
{
    /** @param  array<string, mixed>  $contact */
    public function __construct(public readonly array $contact) {}

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->contact['email'], $this->contact['name'])],
            subject: 'Nuevo mensaje de '.$this->contact['name'],
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.contact-message');
    }
}
