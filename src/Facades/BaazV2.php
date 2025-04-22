<?php

namespace redaced\LaravelBaazV2\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static array get(string $endpoint, array $params = [])
 * @method static array post(string $endpoint, array $data = [])
 * @method static array delete(string $endpoint, array $data = [])
 *
 * @see \redaced\LaravelBaazV2\BaazV2Client
 */
class BaazV2 extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor(): string
    {
        return 'baazv2';
    }
} 