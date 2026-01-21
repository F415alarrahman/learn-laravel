<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        api: __DIR__ . '/../routes/api.php',
        // web: __DIR__ . '/../routes/web.php', // boleh dihapus kalau ga butuh web sama sekali
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'api.security'   => \App\Http\Middleware\ApiSecurity::class,
            'auth.userid'    => \App\Http\Middleware\UserIdAuth::class,

            // ini boleh hapus kalau udah nggak dipakai
            'auth.apitoken'  => \App\Http\Middleware\ApiTokenAuth::class,
        ]);
    })

    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
