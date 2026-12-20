<?php

namespace App\Http\Middleware\Api;

use Closure;
use Illuminate\Http\Request;

/** The React frontend sends its language in X-Locale (or ?locale=): en or zh, like the session locale on the Blade site. */
class ApiLocale
{
    public function handle(Request $request, Closure $next)
    {
        $locale = $request->header('X-Locale', $request->query('locale'));
        if (in_array($locale, ['en', 'zh'], true)) {
            app()->setLocale($locale);
        }

        return $next($request);
    }
}
