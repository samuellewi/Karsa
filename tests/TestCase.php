<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Support\Facades\Http;
use RuntimeException;

abstract class TestCase extends BaseTestCase
{
    public function createApplication()
    {
        $app = parent::createApplication();

        // Protect the shared database from automated testing
        $connection = $app['config']->get('database.default');

        $databaseConfig = $app['config']->get(
            'database.connections.' . $connection,
            []
        );

        if (
            !$app->environment('testing') ||
            $connection !== 'pgsql' ||
            ($databaseConfig['driver'] ?? null) !== 'pgsql' ||
            ($databaseConfig['host'] ?? null) !== '127.0.0.1' ||
            (string) ($databaseConfig['port'] ?? '') !== '5432' ||
            ($databaseConfig['database'] ?? null) !== 'karsa_testing' ||
            !empty($databaseConfig['url'])
        ) {
            throw new RuntimeException(
                'Unsafe testing environment. Tests must use the local karsa_testing database.'
            );
        }

        // Prevent accidental requests to external HTTP services
        Http::preventStrayRequests();

        return $app;
    }
}
