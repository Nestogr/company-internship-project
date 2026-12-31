<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Address;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;

class JobApplicationReceived extends Mailable
{
    /** @param  array<string, mixed>  $application */
    public function __construct(public readonly array $application)
    {
        $this->locale(config()->string('site.mail_locale'));
    }

    public function envelope(): Envelope
    {
        return new Envelope(
            replyTo: [new Address($this->application['email'], $this->application['name'])],
            subject: __('mail.application.subject', ['name' => $this->application['name']]),
        );
    }

    public function content(): Content
    {
        return new Content(view: 'mail.job-application');
    }

    /** @return array<int, Attachment> */
    public function attachments(): array
    {
        $file = $this->application['attachment'] ?? null;

        if ($file === null) {
            return [];
        }

        return [Attachment::fromUploadedFile($file)];
    }
}
