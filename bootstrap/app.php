<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
// TAMBAHKAN USE STATEMENT INI
use Illuminate\Http\Request;
use App\Http\Middleware\RoleMiddleware;
use Illuminate\Support\Facades\Route;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        
        // Daftarkan alias 'role'
        $middleware->alias([
            'role' => RoleMiddleware::class,
        ]);
        
        // === TAMBAHKAN LOGIKA BARU INI ===
        // Ini adalah pengganti file RedirectIfAuthenticated.php
        $middleware->redirectGuestsTo(fn () => route('login'));
        $middleware->redirectUsersTo(function (Request $request) {
            if ($request->user()->role === 'ADMIN') {
                return route('admin.dashboard');
            }
            return route('warga.dashboard');
        });

    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();