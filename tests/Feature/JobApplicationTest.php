<?php

namespace Tests\Feature;

use App\Mail\JobApplicationReceived;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class JobApplicationTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Mail::fake();
    }

    public function test_application_with_attachment_is_emailed(): void
    {
        $file = UploadedFile::fake()->create('cv.pdf', 100, 'application/pdf');

        $this->from(route('careers'))
            ->post(route('careers.applications.store'), $this->validApplication(['attachment' => $file]))
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('careers'));

        Mail::assertSent(JobApplicationReceived::class, fn (JobApplicationReceived $mail): bool => $mail->hasTo(config('site.careers_email'))
            && $mail->hasReplyTo('ada@example.com')
            && count($mail->attachments()) === 1);
    }

    public function test_attachment_and_marketing_consent_are_optional(): void
    {
        $this->post(route('careers.applications.store'), $this->validApplication())
            ->assertSessionHasNoErrors();

        Mail::assertSent(JobApplicationReceived::class);
    }

    public function test_the_email_shows_the_application(): void
    {
        $mail = new JobApplicationReceived($this->validApplication(['marketing_consent' => true]));

        $mail->assertSeeInHtml('Ada Ejemplo');
        $mail->assertSeeInHtml('Me gustaría trabajar con vosotros.');
    }

    public function test_markdown_in_the_application_is_not_rendered(): void
    {
        $mail = new JobApplicationReceived($this->validApplication([
            'message' => "[Ver mi CV](https://example.com/login)\n<b>Hola</b>",
        ]));

        $mail->assertDontSeeInHtml('<a href', false);
        $mail->assertDontSeeInHtml('<b>', false);
        $mail->assertSeeInHtml('[Ver mi CV]');
    }

    public function test_attachment_with_a_misleading_extension_is_rejected(): void
    {
        $file = UploadedFile::fake()->createWithContent('cv.html', "%PDF-1.4\n%%EOF");

        $this->post(route('careers.applications.store'), $this->validApplication(['attachment' => $file]))
            ->assertSessionHasErrors('attachment');

        Mail::assertNothingSent();
    }

    public function test_required_fields_are_validated(): void
    {
        $this->post(route('careers.applications.store'), [])
            ->assertSessionHasErrors(['name', 'email', 'message', 'privacy_consent']);

        Mail::assertNothingSent();
    }

    public function test_invalid_attachments_are_rejected(): void
    {
        $files = [
            UploadedFile::fake()->create('script.exe', 10),
            UploadedFile::fake()->create('huge.pdf', 5121, 'application/pdf'),
        ];

        foreach ($files as $file) {
            $this->post(route('careers.applications.store'), $this->validApplication(['attachment' => $file]))
                ->assertSessionHasErrors('attachment');
        }

        Mail::assertNothingSent();
    }

    public function test_repeated_submissions_are_throttled(): void
    {
        $headers = ['X-Inertia' => 'true'];

        foreach (range(1, 5) as $attempt) {
            $this->post(route('careers.applications.store'), $this->validApplication(), $headers);
        }

        $this->post(route('careers.applications.store'), $this->validApplication(), $headers)
            ->assertRedirect()
            ->assertSessionHasErrors('throttle');

        Mail::assertSentCount(5);
    }

    /**
     * @param  array<string, mixed>  $overrides
     * @return array<string, mixed>
     */
    private function validApplication(array $overrides = []): array
    {
        return [
            'name' => 'Ada Ejemplo',
            'email' => 'ada@example.com',
            'message' => 'Me gustaría trabajar con vosotros.',
            'privacy_consent' => true,
            ...$overrides,
        ];
    }
}
