<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;

class SetLocale
{
    /**
     * Supported locales — add more as you create lang files.
     */
    protected array $supported = [
        'en', 'tr', 'ar', 'de', 'es', 'fr', 'it', 'ja',
        'ko', 'nl', 'pl', 'pt', 'ro', 'ru', 'th', 'vi',
        'id', 'zh-TW', 'zh-CN',
    ];

    public function handle(Request $request, Closure $next): mixed
    {
        $locale = Session::get('locale', config('app.locale', 'en'));

        if (in_array($locale, $this->supported)) {
            App::setLocale($locale);
        }

        return $next($request);
        // App::setLocale(Session::get('locale', 'en'));

        // return $next($request);
    }
}
