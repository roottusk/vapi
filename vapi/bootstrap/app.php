<?php

use App\Http\Middleware\Lab\AuthKeyHeaderAuth;
use App\Http\Middleware\Lab\BasicHeaderAuth;
use App\Http\Middleware\Lab\OpaqueTokenAuth;
use App\Http\Middleware\Lab\SessionUserAuth;
use App\Http\Middleware\Lab\StaticApiKeyAuth;
use App\Http\Middleware\Lab\WeakJwtAuth;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        then: function () {
            Illuminate\Support\Facades\Route::prefix('vapi')
                ->middleware('api')
                ->group(base_path('routes/api.php'));
        },
    )
    ->withMiddleware(function (Middleware $middleware) {
        $middleware->alias([
            'lab.basic' => BasicHeaderAuth::class,
            'lab.token' => OpaqueTokenAuth::class,
            'lab.apikey' => StaticApiKeyAuth::class,
            'lab.session' => SessionUserAuth::class,
            'lab.authkey' => AuthKeyHeaderAuth::class,
            'lab.jwt' => WeakJwtAuth::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();
