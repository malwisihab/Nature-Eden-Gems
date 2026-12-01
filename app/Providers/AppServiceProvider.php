<?php

namespace App\Providers;

use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\URL;


class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        if (request()->header('x-forwarded-proto') === 'https') {
            URL::forceScheme('https');
        }

        Paginator::useTailwind();

        RateLimiter::for('auth', function (Request $request) {
            $email = strtolower((string) $request->input('email', ''));
            return Limit::perMinute(6)->by($email . '|' . $request->ip())
                ->response(function () {
                    return back()->withErrors([
                        'email' => 'Terlalu banyak percobaan. Silakan tunggu 1 menit sebelum mencoba lagi.',
                    ]);
                });
        });

        RateLimiter::for('bidding', function (Request $request) {
            $key = $request->user()?->id ?: $request->ip();
            return Limit::perMinute(25)->by((string) $key)
                ->response(function () {
                    return back()->with('error', 'Terlalu banyak permintaan penawaran dalam waktu singkat. Mohon tunggu sebentar.');
                });
        });

        RateLimiter::for('newsletter', function (Request $request) {
            return Limit::perMinute(5)->by((string) $request->ip())
                ->response(function () {
                    return back()->with('error', 'Terlalu banyak percobaan berlangganan. Silakan coba lagi nanti.');
                });
        });
    }
}
