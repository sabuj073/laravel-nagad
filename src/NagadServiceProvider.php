<?php

namespace Sabuj073\Nagad;

use Illuminate\Support\ServiceProvider;

class NagadServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__ . '/../config/nagad.php', 'nagad');

        $this->app->singleton(NagadGateway::class, function ($app) {
            return new NagadGateway(config('nagad'));
        });
    }

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->publishes([
                __DIR__ . '/../config/nagad.php' => config_path('nagad.php'),
            ], 'nagad-config');
        }
    }
}
