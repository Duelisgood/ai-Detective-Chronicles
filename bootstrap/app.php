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
        
        // --- BAGIAN PENTING: Matikan CSRF untuk route game ---
        $middleware->validateCsrfTokens(except: [
            'api/*', // Semua URL yang diawali 'api/' bebas dari cek token
        ]);
        
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();