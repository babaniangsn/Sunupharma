
<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->alias([
            'verified.code' => \App\Http\Middleware\EnsureEmailCodeIsVerified::class,
            'tenant' => \App\Http\Middleware\EnsurePharmacyTenant::class,
            'super_admin' => \App\Http\Middleware\EnsureSuperAdmin::class,
            'subscription.feature' => \App\Http\Middleware\EnsureSubscriptionFeature::class,
            'responsable' => \App\Http\Middleware\EnsureResponsable::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })
    ->create();