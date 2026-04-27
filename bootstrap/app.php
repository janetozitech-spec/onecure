<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Foundation\Configuration\Exceptions;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'permission' => \App\Http\Middleware\AdminPermissionMiddleware::class,
            'admin' => \App\Http\Middleware\RedirectIfNotAdmin::class,
            'admin.guest' => \App\Http\Middleware\RedirectIfAdmin::class,    
            'regStatus' => \App\Http\Middleware\AllowRegistration::class,
            'checkStatus' => \App\Http\Middleware\CheckStatus::class,
            'checkStatusApi' => \App\Http\Middleware\CheckStatusApi::class,
            'demo' => \App\Http\Middleware\Demo::class,
        ]);
       
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
