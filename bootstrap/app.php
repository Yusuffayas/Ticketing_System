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
        // Register custom middleware aliases
        $middleware->alias([
            'permission'    => \App\Modules\Auth\Middleware\EnsurePermission::class,
            'role.level'    => \App\Modules\Auth\Middleware\EnsureRoleLevel::class,
            'module.access' => \App\Modules\Auth\Middleware\EnsureModuleAccess::class,
        ]);

        // Redirect unauthenticated users to login
        $middleware->redirectGuestsTo('/login');
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
