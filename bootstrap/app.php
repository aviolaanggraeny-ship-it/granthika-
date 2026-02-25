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
        // Tambahkan ini untuk mengatur redirect saat BELUM login
        $middleware->redirectGuestsTo(fn () => 
            request()->is('admin', 'admin/*') ? route('admin.login') : 
            (request()->is('petugas', 'petugas/*') ? route('petugas.login') : route('login'))
        );
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();