<?php

namespace App\Modules\Radio\Providers;

use Illuminate\Support\ServiceProvider;

class RadioServiceProvider extends ServiceProvider
{
    public function boot(): void
    {
        $this->loadRoutesFrom(__DIR__.'/../routes/web.php');
        $this->loadRoutesFrom(__DIR__.'/../routes/api.php');
        $this->loadViewsFrom(__DIR__.'/../resources/views', 'radio');
        $this->loadMigrationsFrom(__DIR__.'/../database/migrations');
        $this->mergeConfigFrom(__DIR__.'/../config/radio.php', 'radio');
    }

    public function register(): void
    {
        //
    }
}
