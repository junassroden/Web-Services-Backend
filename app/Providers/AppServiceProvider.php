<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        $tooMany = fn (string $message) => fn (Request $request, array $headers) => response()->json(
            ['message' => $message],
            429,
            $headers,
        );

        // Contact form: 5 per minute and 20 per day, per IP address.
        RateLimiter::for('inquiries', fn (Request $request) => [
            Limit::perMinute(5)->by('inq-min:'.$request->ip())
                ->response($tooMany('Too many messages. Please wait a minute and try again.')),
            Limit::perDay(20)->by('inq-day:'.$request->ip())
                ->response($tooMany('Too many messages today. Please message me on Messenger instead.')),
        ]);

        // Admin login: 5 attempts per minute per IP + email.
        RateLimiter::for('admin-login', fn (Request $request) => Limit::perMinute(5)
            ->by('login:'.$request->ip().'|'.strtolower((string) $request->input('email')))
            ->response($tooMany('Too many login attempts. Please wait a minute.')));
    }
}
