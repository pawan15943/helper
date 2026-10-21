<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/** ?lang=hi renders Hindi meta tags for crawlers / shared links. The browser still remembers the choice itself. */
class SetLanguage
{
    public function handle(Request $request, Closure $next)
    {
        app()->setLocale($request->query('lang') === 'hi' ? 'hi' : 'en');
        return $next($request);
    }
}
