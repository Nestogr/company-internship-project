<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Inertia\Testing\AssertableInertia as Assert;
use Tests\TestCase;

class LocaleTest extends TestCase
{
    public function test_the_site_is_in_spanish_by_default(): void
    {
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page->where('locale', 'es'));
    }

    public function test_the_visitor_can_change_the_language(): void
    {
        $this->from(route('about'))
            ->get(route('locale.update', 'en'))
            ->assertRedirect(route('about'));

        $this->get(route('about'))->assertInertia(fn (Assert $page) => $page->where('locale', 'en'));
    }

    public function test_an_unknown_language_is_not_found(): void
    {
        $this->get('/locale/fr')->assertNotFound();
    }

    public function test_the_throttle_message_is_in_the_chosen_language(): void
    {
        Mail::fake();
        $this->get(route('locale.update', 'en'));

        foreach (range(1, 6) as $attempt) {
            // Each request starts in the default language, as it does outside tests.
            app()->setLocale('es');
            $response = $this->post(route('contact.store'), [], ['X-Inertia' => 'true']);
        }

        $response->assertSessionHasErrors(['throttle' => trans('http.too_many_requests', locale: 'en')]);
    }

    public function test_emails_stay_in_spanish_when_the_visitor_browses_in_english(): void
    {
        app()->setLocale('en');

        $mail = new ContactMessageReceived(['name' => 'Ada', 'email' => 'ada@example.com', 'message' => 'Lorem']);

        $mail->assertHasSubject('Nuevo mensaje de Ada');
        $mail->assertSeeInHtml('Nombre:');
    }

    public function test_every_language_has_the_same_keys(): void
    {
        $this->assertSame(array_keys($this->translations('es')), array_keys($this->translations('en')));
    }

    public function test_every_key_used_in_the_code_is_translated(): void
    {
        $files = [
            ...File::allFiles(resource_path()),
            ...File::allFiles(app_path()),
            ...File::allFiles(config_path()),
            ...File::allFiles(base_path('routes')),
        ];
        $prefixes = 'about|application|careers|carousel|catalog|contact|footer|form|grants|highlights|home|mail|nav|projects|services|vacancies';

        $translations = $this->translations('es');

        foreach ($files as $file) {
            preg_match_all("/'((?:{$prefixes})\\.[\\w.-]+)'/", $file->getContents(), $matches);

            foreach ($matches[1] as $key) {
                // Route, view and config names look like keys too.
                if (! Route::has($key) && ! View::exists($key) && ! config()->has($key)) {
                    $this->assertArrayHasKey($key, $translations, $file->getRelativePathname());
                }
            }
        }
    }

    /** @return array<string, string> */
    private function translations(string $locale): array
    {
        return File::json(lang_path("{$locale}.json"), JSON_THROW_ON_ERROR);
    }
}
