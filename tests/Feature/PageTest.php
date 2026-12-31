<?php

namespace Tests\Feature;

use Inertia\Testing\AssertableInertia as Assert;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class PageTest extends TestCase
{
    #[DataProvider('pages')]
    public function test_page_is_displayed(string $url, string $component): void
    {
        $this->get($url)
            ->assertOk()
            ->assertInertia(fn (Assert $page) => $page->component($component));
    }

    /** @return array<string, array{string, string}> */
    public static function pages(): array
    {
        return [
            'home' => ['/', 'Home'],
            'about' => ['/about', 'About'],
            'careers' => ['/careers', 'Careers'],
            'services' => ['/services', 'Services/Index'],
            'projects' => ['/projects', 'Projects/Index'],
            'grants' => ['/grants', 'Grants'],
            'contact' => ['/contact', 'Contact'],
            'project contact' => ['/contact/project', 'Contact'],
        ];
    }

    public function test_home_lists_the_services_in_its_own_order(): void
    {
        $this->get(route('home'))->assertInertia(fn (Assert $page) => $page
            ->has('services', 6)
            ->where('services.0.slug', 'social-media')
            ->where('services.5.slug', 'audiovisual-production'));
    }

    public function test_every_service_has_a_page(): void
    {
        $slugs = array_column(config()->array('catalog.services'), 'slug');

        $this->assertCount(6, $slugs);

        foreach ($slugs as $slug) {
            $this->get(route('services.show', $slug))
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page
                    ->component('Services/Show')
                    ->where('service.slug', $slug));
        }
    }

    public function test_every_project_has_a_page_with_its_services(): void
    {
        foreach (config()->array('portfolio.projects') as $project) {
            $this->get(route('projects.show', $project['slug']))
                ->assertOk()
                ->assertInertia(fn (Assert $page) => $page
                    ->component('Projects/Show')
                    ->where('project.slug', $project['slug'])
                    ->has('project.services', count($project['services'])));
        }
    }

    public function test_unknown_service_is_not_found(): void
    {
        $this->get(route('services.show', 'unknown'))->assertNotFound();
    }

    public function test_unknown_project_is_not_found(): void
    {
        $this->get(route('projects.show', 'unknown'))->assertNotFound();
    }
}
