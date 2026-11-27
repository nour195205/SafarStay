<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = ['ar', 'en'];
        $locale = session('locale');

        if (!$locale && $request->user()?->preferred_locale) {
            $locale = $request->user()->preferred_locale;
        }

        if (!in_array($locale, $supported, true)) {
            $locale = config('app.locale', 'ar');
        }

        App::setLocale($locale);
        session(['locale' => $locale]);

        return $next($request);
    }
}
