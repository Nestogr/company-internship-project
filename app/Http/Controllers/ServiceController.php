<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Inertia\Response;

class ServiceController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Services/Index', [
            'services' => config('catalog.services'),
        ]);
    }

    public function show(string $slug): Response
    {
        return Inertia::render('Services/Show', [
            'service' => collect(config()->array('catalog.services'))->firstWhere('slug', $slug) ?? abort(404),
        ]);
    }
}
