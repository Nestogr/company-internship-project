<?php

namespace App\Http\Middleware;

use Illuminate\Http\Request;
use Inertia\Inertia;
use Inertia\Middleware;

class HandleInertiaRequests extends Middleware
{
    protected $rootView = 'app';

    /** @return array<string, mixed> */
    public function share(Request $request): array
    {
        return [
            ...parent::share($request),
            'name' => config('app.name'),
            'serviceLinks' => Inertia::once(fn () => collect(config()->array('catalog.services'))
                ->map(fn (array $service): array => [
                    'slug' => $service['slug'],
                    'name' => $service['name'],
                ])),
        ];
    }
}
