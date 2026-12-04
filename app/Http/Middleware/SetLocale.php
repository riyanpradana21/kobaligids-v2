<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Session;
use Symfony\Component\HttpFoundation\Response;

class SetLocale
{
    public const SUPPORTED = ['en', 'nl', 'id', 'fr'];

    public function handle(Request $request, Closure $next): Response
    {
        $queryLocale = $request->query('lang');
        $segmentLocale = $request->segment(1);

        if ($queryLocale && in_array($queryLocale, self::SUPPORTED)) {
            App::setLocale($queryLocale);
            Session::put('locale', $queryLocale);
        } elseif (in_array($segmentLocale, self::SUPPORTED)) {
            App::setLocale($segmentLocale);
            Session::put('locale', $segmentLocale);
        } elseif (Session::has('locale') && in_array(Session::get('locale'), self::SUPPORTED)) {
            App::setLocale(Session::get('locale'));
        } else {
            App::setLocale(config('app.locale', 'en'));
        }

        return $next($request);
    }
}
