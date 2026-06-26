<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Config;

class AppServiceProvider extends ServiceProvider
{

    public function register(): void
    {
        //
    }

    public function boot(): void
{
    // Percayai semua proxy (termasuk Cloudflare)
    request()->setTrustedProxies(
        ['*'], 
        \Illuminate\Http\Request::HEADER_X_FORWARDED_FOR | 
        \Illuminate\Http\Request::HEADER_X_FORWARDED_HOST | 
        \Illuminate\Http\Request::HEADER_X_FORWARDED_PORT | 
        \Illuminate\Http\Request::HEADER_X_FORWARDED_PROTO
    );

    // Paksa HTTPS jika request asli berasal dari HTTPS (X-Forwarded-Proto)
    if (request()->header('X-Forwarded-Proto') === 'https') {
        \Illuminate\Support\Facades\URL::forceScheme('https');
    }

    // Tetap setel app.url dinamis
    $url = request()->getSchemeAndHttpHost();
    Config::set('app.url', $url);
    Config::set('session.secure', request()->secure());
}
}