<?php

namespace App\Http\Controllers;

use Illuminate\Support\Arr;
use Inertia\Inertia;
use Inertia\Response;

class ProjectController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Projects/Index', [
            'projects' => $this->withServiceDetails(config()->array('portfolio.projects'))
                ->map(fn (array $project): array => Arr::except($project, ['story'])),
            'services' => collect(config()->array('catalog.services'))
                ->map(fn (array $service): array => Arr::only($service, ['slug', 'name'])),
        ]);
    }

    public function show(string $slug): Response
    {
        return Inertia::render('Projects/Show', [
            'project' => $this->withServiceDetails(config()->array('portfolio.projects'))->firstWhere('slug', $slug) ?? abort(404),
        ]);
    }
}
