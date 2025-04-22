<?php

namespace redaced\LaravelBaazV2;

use Illuminate\Support\ServiceProvider;
use redaced\LaravelBaazV2\BaazV2Client;

class BaazV2ServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     */
    public function register(): void
    {
        $this->mergeConfigFrom(
            __DIR__.'/../config/baazv2.php', 'baazv2'
        );

        $this->app->singleton('baazv2', function ($app) {
            $config = $app->make('config');
            return new BaazV2Client(
                $config->get('baazv2.api_key'),
                $config->get('baazv2.base_url')
            );
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            // Laravel 11 uses a different approach to get config path
            if (method_exists($this->app, 'configPath')) {
                $configPath = $this->app->configPath('baazv2.php');
            } else {
                $configPath = config_path('baazv2.php');
            }

            $this->publishes([
                __DIR__.'/../config/baazv2.php' => $configPath,
            ], 'config');
        }
    }
} 