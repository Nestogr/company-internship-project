<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;

class HomeController extends Controller
{
    public function __invoke(): Response
    {
        $services = collect(config()->array('catalog.services'));

        return Inertia::render('Home', [
            'services' => $services
                ->sortBy(fn (array $service): int|string|false => array_search($service['slug'], config()->array('site.home_service_order'), true))
                ->map(fn (array $service): array => Arr::only($service, ['slug', 'name', 'highlights']))
                ->values(),
            'projects' => $this->withServiceDetails(config()->array('portfolio.projects'))
                ->where('featured', true)
                ->map(fn (array $project): array => Arr::except($project, ['story']))
                ->values(),
            'products' => config('site.products'),
        ]);
    }
}
