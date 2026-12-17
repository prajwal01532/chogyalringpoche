<?php

namespace App\Http\Middleware;

use App\Services\SiteSync\SiteSync;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Lets a request into the site-sync API only with the shared SYNC_TOKEN.
 * Without SYNC_TOKEN in .env the API does not exist (404).
 */
class VerifySiteSyncToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = (string) config('services.site_sync.token');

        if ($token === '' || ! array_key_exists((string) $request->route('type'), SiteSync::TYPES)) {
            abort(404);
        }

        if (! hash_equals($token, (string) $request->bearerToken())) {
            return response()->json(['message' => 'Invalid sync token.'], 401);
        }

        return $next($request);
    }
}
