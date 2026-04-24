<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Http\Request;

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
        // MEMBATASI REGISTRASI: Maksimal 3 akun per IP dalam 1 jam
        RateLimiter::for('registrasi', function (Request $request) {
            return Limit::perHour(3, $request->ip())->response(function (Request $request, array $headers) {
                return response()->view('errors.429', [
                    'message' => 'Waduh! Kamu terlalu banyak mendaftar. Sistem mendeteksi aktivitas mencurigakan. Coba lagi dalam 1 jam.'
                ], 429);
            });
        });
    }
}