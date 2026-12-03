<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use RuntimeException;

class PostImageCleanupGuard
{
    private const PROJECT_REF = 'fvdqkhhrimequphlplcu';

    private const DATABASE_HOST =
        'aws-1-ap-southeast-2.pooler.supabase.com';

    private const STORAGE_URL =
        'https://fvdqkhhrimequphlplcu.supabase.co';

    public function ensureSafeEnvironment(): void
    {
        $environment = app()->environment();

        $connection = config('database.default');

        $database = config(
            'database.connections.pgsql',
            []
        );

        $bucket = config('services.supabase.bucket');

        $storageUrl = rtrim(
            (string) config('services.supabase.url'),
            '/'
        );

        // Validate common database configuration
        if (
            $connection !== 'pgsql' ||
            ($database['driver'] ?? null) !== 'pgsql' ||
            (string) ($database['port'] ?? '') !== '5432' ||
            !empty($database['url']) ||
            !empty($database['read']) ||
            !empty($database['write'])
        ) {
            throw new RuntimeException(
                'Unsafe database configuration.'
            );
        }

        // Validate Storage credentials availability
        if (!filled(config('services.supabase.secret_key'))) {
            throw new RuntimeException(
                'Storage credentials are missing.'
            );
        }

        // Validate testing environment
        if ($environment === 'testing') {

            if (
                ($database['host'] ?? null) !== '127.0.0.1' ||
                ($database['database'] ?? null) !== 'karsa_testing' ||
                $bucket !== 'post-images-testing' ||
                $storageUrl !== self::STORAGE_URL
            ) {
                throw new RuntimeException(
                    'Unsafe testing database and Storage combination.'
                );
            }

        // Validate shared KARSA environment
        } elseif (in_array(
            $environment,
            ['local', 'production'],
            true
        )) {

            if (
                ($database['host'] ?? null) !== self::DATABASE_HOST ||
                ($database['database'] ?? null) !== 'postgres' ||
                ($database['username'] ?? null) !==
                    'postgres.' . self::PROJECT_REF ||
                $bucket !== 'post-images' ||
                $storageUrl !== self::STORAGE_URL
            ) {
                throw new RuntimeException(
                    'Unsafe KARSA database and Storage combination.'
                );
            }

        } else {

            throw new RuntimeException(
                'Unsupported cleanup environment.'
            );
        }

        // Verify the connected database
        $actualDatabase = DB::connection()
            ->selectOne(
                'SELECT current_database() AS database_name'
            )
            ->database_name;

        if ($actualDatabase !== $database['database']) {
            throw new RuntimeException(
                'Connected database does not match configuration.'
            );
        }
    }
}
