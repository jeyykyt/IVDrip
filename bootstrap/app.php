<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // This disables CSRF protection for your control routes
        $middleware->validateCsrfTokens(except: [
            'api/esp32/drip-rate',
            'api/esp32/toggle-blockage',
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
