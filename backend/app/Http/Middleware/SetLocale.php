<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * API language: the signed-in user's setting, else the Accept-Language header, else Bangla.
 */
class SetLocale
{
    public function handle(Request $request, Closure $next): Response
    {
        $supported = config('caregiver.locales');
        $locale = $request->user('sanctum')?->locale
            ?? $request->getPreferredLanguage($supported)
            ?? $supported[0];

        app()->setLocale(in_array($locale, $supported, true) ? $locale : $supported[0]);

        return $next($request);
    }
}
