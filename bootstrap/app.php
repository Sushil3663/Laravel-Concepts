<?php

use App\Http\Middleware\Check;
use App\Http\Middleware\CountryType;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__ . '/../routes/web.php',
        api: __DIR__ . '/../routes/api.php',
        commands: __DIR__ . '/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // $middleware->append(Check::class);
        // $middleware->append(CountryType::class);
        // $middleware->appendToGroup('web', [CountryType::class, Check::class]);
        //
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();