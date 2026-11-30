<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Set the application locale from the localized route.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $defaultLocale = config('locales.default', 'en');

        $supportedLocales = array_keys(
            config('locales.supported', [])
        );

        /*
        |--------------------------------------------------------------------------
        | Determine Locale
        |--------------------------------------------------------------------------
        |
        | Localized routes will contain a {locale} parameter:
        |
        | /es/
        | /fr/
        | /de/blog
        | /ar/faq
        |
        | English routes do not contain a locale parameter, so English remains
        | the default language.
        |
        */

        $locale = $request->route('locale') ?: $defaultLocale;

        /*
        |--------------------------------------------------------------------------
        | Validate Locale
        |--------------------------------------------------------------------------
        */

        if (! in_array($locale, $supportedLocales, true)) {
            abort(404);
        }

        /*
        |--------------------------------------------------------------------------
        | Set Laravel Locale
        |--------------------------------------------------------------------------
        */

        app()->setLocale($locale);

        return $next($request);
    }
}