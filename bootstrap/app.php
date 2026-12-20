<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // The local https gateway for phones (scripts/https-dev-proxy.mjs) runs on this same machine:
        // trust its X-Forwarded-* headers so links are https. Requests from anywhere else are unaffected.
        $middleware->trustProxies(at: ['127.0.0.1', '::1']);

        // Set by JavaScript (the browser's time zone), so it is not encrypted
        $middleware->encryptCookies(except: [\App\Support\BrowserTimezone::COOKIE]);

        // React frontend API (routes/api.php, /api/v1): language header + website-user tokens
        $middleware->api(prepend: [\App\Http\Middleware\Api\ApiLocale::class]);
        $middleware->alias([
            "student.api" => \App\Http\Middleware\Api\StudentFromToken::class,
            "student.api.optional" => \App\Http\Middleware\Api\StudentFromToken::class.":optional",
        ]);

        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);

        // The only signed-in area outside the admin panel is "My courses" for buyers.
        $middleware->redirectGuestsTo(fn () => route('student.sign-in'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            // The API, the chat box and chat notifications (they talk JSON: errors must come back as JSON, not redirects)
            fn (Request $request) => $request->is('api/*') || $request->is('my-courses/chat', 'my-courses/chat/*', 'push/*', 'admin/chat-alerts'),
        );
    })->create();
