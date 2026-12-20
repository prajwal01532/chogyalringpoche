<?php

namespace App\Support;

/**
 * Links that leave the server (emails, payment return pages, push notifications) must open the React
 * frontend when it is in use (config app.frontend_url, env FRONTEND_URL), and the Blade site otherwise.
 */
class Frontend
{
    public static function enabled(): bool
    {
        return (bool) config('app.frontend_url');
    }

    /** Frontend address of a path such as "/my-courses", or null when there is no React frontend. */
    public static function url(string $path = '/'): ?string
    {
        $base = config('app.frontend_url');

        return $base ? $base.'/'.ltrim($path, '/') : null;
    }

    /** $path on the frontend when it is in use, otherwise $fallback (usually a route() URL). */
    public static function or(string $path, string $fallback): string
    {
        return self::url($path) ?? $fallback;
    }
}
