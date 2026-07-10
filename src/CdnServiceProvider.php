<?php

namespace FaisalKc\LaravelCdn;

use FaisalKc\LaravelCdn\Console\TestConnectionCommand;
use Illuminate\Support\ServiceProvider;

class CdnServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/cdn.php', 'cdn');

        $this->app->singleton(Cdn::class, fn () => new Cdn());
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__.'/../config/cdn.php' => config_path('cdn.php'),
            ], 'cdn-config');

            $this->commands([
                TestConnectionCommand::class,
            ]);
        }
    }
}
