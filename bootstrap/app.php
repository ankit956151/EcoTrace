<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'role' => \App\Http\Middleware\EnsureRole::class,
            'no.cache' => \App\Http\Middleware\DisableBrowserCache::class,
            'auth.api_token' => \App\Http\Middleware\AuthenticateApiToken::class,
            'api.role' => \App\Http\Middleware\EnsureApiRole::class,
            'api.csrf' => \App\Http\Middleware\RequireCsrfForSessionAuth::class,
        ]);

        $middleware->append(\App\Http\Middleware\SecurityHeaders::class);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        // Every /api/* response must be JSON, including auth, validation,
        // throttling and model-not-found failures.
        $exceptions->shouldRenderJsonWhen(function (Request $request) {
            return $request->is('api/*') || $request->expectsJson();
        });
    })->create();
