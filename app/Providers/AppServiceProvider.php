<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Str;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        if (
            $this->app->environment('production')
            || isset($_ENV['VERCEL'])
            || isset($_SERVER['VERCEL'])
            || request()->header('x-forwarded-proto') === 'https'
        ) {
            URL::forceScheme('https');
        }

        RateLimiter::for('login', function (Request $request): Limit {
            $identifier = Str::transliterate(Str::lower((string) $request->input('identifier', $request->input('email', ''))));

            return Limit::perMinute(10)->by($identifier.'|'.$request->ip());
        });
    }
}
