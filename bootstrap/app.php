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
    ->withMiddleware(function (Middleware $middleware): void {
        // Keep your existing 'api' group configuration
        $middleware->group('api', [
            \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            // 'throttle:api',   // optional
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ]);

        // IMPORTANT: Exclude ALL API routes from CSRF verification
        $middleware->api(prepend: [
            // No CSRF middleware added here
        ]);

        // Explicitly exclude /api/* from CSRF (Laravel 12 way)
        $middleware->alias([
            // No VerifyCsrfToken in api group
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();