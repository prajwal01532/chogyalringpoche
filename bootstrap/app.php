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
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);

        // The only signed-in area outside the admin panel is "My courses" for buyers.
        $middleware->redirectGuestsTo(fn () => route('student.sign-in'));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            // The API, and the dashboard chat box (it talks JSON: errors must come back as JSON, not redirects)
            fn (Request $request) => $request->is('api/*') || $request->is('my-courses/chat', 'my-courses/chat/*'),
        );
    })->create();
