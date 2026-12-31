<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContentImageTest extends TestCase
{
    public function test_every_content_entry_has_its_images(): void
    {
        $images = [
            ...array_map(fn (array $member): string => "team/{$member['slug']}", config()->array('site.team')),
            ...array_map(fn (array $product): string => "products/{$product['key']}", config()->array('site.products')),
        ];

        foreach (config()->array('portfolio.projects') as $project) {
            foreach (['cover', 'tablet', 'desktop', 'mobile'] as $variant) {
                $images[] = "projects/{$project['slug']}/{$variant}";
            }
        }

        foreach ($images as $image) {
            $this->assertFileExists(public_path("images/{$image}.svg"));
        }
    }
}
