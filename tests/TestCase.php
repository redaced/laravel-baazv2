<?php

namespace redaced\LaravelBaazV2\Tests;

use Orchestra\Testbench\TestCase as Orchestra;
use redaced\LaravelBaazV2\BaazV2ServiceProvider;

abstract class TestCase extends Orchestra
{
    /**
     * Get package providers.
     *
     * @param  \Illuminate\Foundation\Application  $app
     * @return array<int, class-string>
     */
    protected function getPackageProviders($app): array
    {
        return [
            BaazV2ServiceProvider::class,
        ];
    }

    /**
     * Define environment setup.
     *
     * @param  \Illuminate\Foundation\Application  $app
     * @return void
     */
    protected function defineEnvironment($app): void
    {
        // Setup default database to use sqlite :memory:
        $app['config']->set('database.default', 'testing');
        $app['config']->set('database.connections.testing', [
            'driver'   => 'sqlite',
            'database' => ':memory:',
            'prefix'   => '',
        ]);

        // Set BaazV2 config
        $app['config']->set('baazv2.api_key', 'test-api-key');
        $app['config']->set('baazv2.base_url', 'https://apistg.baaz.mn');
        $app['config']->set('baazv2.debug', true);
    }
} 