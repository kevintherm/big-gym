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
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(append: [
            \App\Http\Middleware\SetLocale::class,
        ]);
        
        // Exclude payment webhook from CSRF verification
        $middleware->validateCsrfTokens(except: [
            'webhook/payment',
        ]);
        
        $middleware->alias([
            'role' => \App\Http\Middleware\Role::class,
            'member' => \App\Http\Middleware\Member::class,
            'non-member' => \App\Http\Middleware\NonMember::class
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();
