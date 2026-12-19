<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Symfony\Component\HttpFoundation\Response;

class SetLocaleAndDisplayCurrency
{
    public function handle(Request $request, Closure $next): Response
    {
        $supportedLocales = ['id', 'en'];
        $queryLocale = $request->query('lang');
        if (in_array($queryLocale, $supportedLocales, true)) {
            $request->session()->put('locale', $queryLocale);
        }

        $locale = $request->session()->get('locale', config('app.locale'));
        if (! in_array($locale, $supportedLocales, true)) {
            $locale = config('app.fallback_locale');
        }

        $displayCurrency = $request->session()->get('display_currency', 'IDR');
        if (! in_array($displayCurrency, ['IDR', 'USD'], true)) {
            $displayCurrency = 'IDR';
        }

        App::setLocale($locale);
        $request->session()->put('display_currency', $displayCurrency);

        return $next($request);
    }
}
