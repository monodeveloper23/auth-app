<?php

use App\Http\Middleware\RedirectIfLoggedIn;
use App\Http\Middleware\RequireLogin;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // names for middleware used in routes file.
        $middleware->alias([
            'guest.only' => RedirectIfLoggedIn::class,
            'login.required' => RequireLogin::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
