<?php

namespace App\Providers;

use Carbon\CarbonImmutable;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Date;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        Date::use(CarbonImmutable::class);

        foreach (['job-applications', 'contact-messages'] as $limiter) {
            RateLimiter::for($limiter, fn (Request $request) => Limit::perMinute(5)
                ->by((string) $request->ip())
                ->response(fn () => back()->withErrors(['throttle' => __('http.too_many_requests')])));
        }
    }
}
