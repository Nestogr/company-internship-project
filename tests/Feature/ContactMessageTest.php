<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    public function test_a_message_is_emailed_to_the_contact_address(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [
            'name' => 'Lorem Ipsum',
            'email' => 'lorem@example.com',
            'message' => 'Dolor sit amet',
            'privacy_consent' => true,
        ])->assertSessionHasNoErrors();

        Mail::assertSent(
            ContactMessageReceived::class,
            fn (ContactMessageReceived $mail): bool => $mail->hasTo(config('site.contact_email'))
                && $mail->hasReplyTo('lorem@example.com'),
        );
    }

    public function test_an_incomplete_message_is_rejected(): void
    {
        Mail::fake();

        $this->post(route('contact.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'message', 'privacy_consent']);

        Mail::assertNothingSent();
    }
}
