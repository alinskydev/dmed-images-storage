<?php

namespace App\Middleware;

use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LocaleMiddleware
{
    public function handle(Request $request, \Closure $next): Response
    {
        $locale = $request->getPreferredLanguage(config('app.locales'));
        app()->setLocale($locale);

        return $next($request);
    }
}
