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

    // ✅ Registro de middlewares personalizados
    ->withMiddleware(function (Middleware $middleware): void {
        // Alias para middleware de roles, usable como 'rol:1' o 'rol:1,2'
        $middleware->alias([
            'rol' => \App\Http\Middleware\RolMiddleware::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions): void {
        // Aquí puedes registrar controladores de excepciones si los necesitas
    })

    ->create();
