<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {

        // Register custom middleware alias
        $middleware->alias([
            'admin' => \App\Http\Middleware\AdminMiddleware::class,
        ]);

        // Exclude Stripe webhook from CSRF protection
        // Stripe sends raw POST with its own signature verification
        $middleware->validateCsrfTokens(except: [
            'webhook/stripe',
        ]);

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
