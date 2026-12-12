<?php

/*
 * PLIK: bootstrap/app.php
 *
 * ZAWIERA:
 *   - Rejestracja aliasu middleware 'role' (role => RoleMiddleware)
 *   - Wskazanie pliku z trasami (routes/web.php)
 *
 * GDZIE SZUKAĆ RESZTY (połączone pliki):
 *   - Co robi 'role': app/Http/Middleware/RoleMiddleware.php
 *   - Gdzie jest używane: routes/web.php (Route::middleware([... 'role:admin']))
 */

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'role' => \App\Http\Middleware\RoleMiddleware::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*') || $request->expectsJson(),
        );
    })->create();
