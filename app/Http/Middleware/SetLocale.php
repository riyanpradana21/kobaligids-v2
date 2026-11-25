<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    /**
     * Supported locales
     */
    public const SUPPORTED = ['en', 'id', 'nl', 'fr'];

    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);

        if (in_array($locale, self::SUPPORTED)) {
            App::setLocale($locale);
            Session::put('locale', $locale);
        } elseif (Session::has('locale') && in_array(Session::get('locale'), self::SUPPORTED)) {
            App::setLocale(Session::get('locale'));
        } else {
            App::setLocale(config('app.locale', 'en'));
        }

        return $next($request);
    }
}
