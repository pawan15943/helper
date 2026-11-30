<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

/**
 * Hindi when the URL starts with /hi/ (e-Mitra service pages have one URL per language) or has ?lang=hi
 * (Hindi meta tags for crawlers / shared links on the other pages). The browser still remembers the choice itself.
 */
class SetLanguage
{
    public function handle(Request $request, Closure $next)
    {
        $hi = $request->is('hi', 'hi/*') || $request->query('lang') === 'hi';
        app()->setLocale($hi ? 'hi' : 'en');
        return $next($request);
    }
}
