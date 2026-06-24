<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;

$app = Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__."/../routes/web.php",
        api: __DIR__."/../routes/api.php",
        commands: __DIR__."/../routes/console.php",
        channels: __DIR__."/../routes/channels.php",
        health: "/up",
    )
    ->withMiddleware(function (Middleware $middleware): void {
        $middleware->web(prepend: [
            \App\Http\Middleware\ResolveStation::class,
        ]);

        $middleware->alias([
            "dj" => \App\Http\Middleware\DjMiddleware::class,
        ]);

        $middleware->redirectGuestsTo(fn () => route("studio.login"));
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        //
    })->create();

$app->register(\App\Modules\Radio\Providers\RadioServiceProvider::class);

return $app;
