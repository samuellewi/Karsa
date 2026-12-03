<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PostImageCleanupGuardTest extends TestCase
{
    private const STORAGE_URL =
        'https://fvdqkhhrimequphlplcu.supabase.co';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.supabase.url' => self::STORAGE_URL,
            'services.supabase.secret_key' => 'testing-only-key',
            'services.supabase.bucket' => 'post-images-testing',
        ]);

        Http::preventStrayRequests();

        Http::fake([
            self::STORAGE_URL .
                '/storage/v1/object/list/post-images-testing'
                => Http::response([], 200),
        ]);
    }

    private function assertCleanupBlocked(
        bool $deleteMode = false
    ): void {
        $arguments = $deleteMode
            ? ['--delete' => true]
            : [];

        $this->artisan(
            'posts:cleanup-images',
            $arguments
        )
            ->expectsOutput(
                'Recovery blocked: unsafe or unavailable environment.'
            )
            ->expectsOutput(
                'No Storage operations were performed.'
            )
            ->assertExitCode(1);

        Http::assertNothingSent();
    }

    // Test 1: Allow correct testing configuration
    public function test_correct_testing_configuration_is_allowed(): void
    {
        $this->artisan('posts:cleanup-images')
            ->expectsOutput(
                'Environment safety check passed.'
            )
            ->assertExitCode(0);

        Http::assertSentCount(1);
    }

    // Test 2: Block shared Storage bucket in testing
    public function test_shared_bucket_is_blocked_in_testing(): void
    {
        config([
            'services.supabase.bucket' => 'post-images',
        ]);

        $this->assertCleanupBlocked();
    }

    // Test 3: Block incorrect database name
    public function test_incorrect_database_name_is_blocked(): void
    {
        config([
            'database.connections.pgsql.database' => 'postgres',
        ]);

        $this->assertCleanupBlocked();
    }

    // Test 4: Block incorrect database host
    public function test_incorrect_database_host_is_blocked(): void
    {
        config([
            'database.connections.pgsql.host' =>
                'unsafe-database.example',
        ]);

        $this->assertCleanupBlocked();
    }

    // Test 5: Block incorrect database port
    public function test_incorrect_database_port_is_blocked(): void
    {
        config([
            'database.connections.pgsql.port' => '6543',
        ]);

        $this->assertCleanupBlocked();
    }

    // Test 6: Block incorrect database driver
    public function test_incorrect_database_driver_is_blocked(): void
    {
        config([
            'database.connections.pgsql.driver' => 'mysql',
        ]);

        $this->assertCleanupBlocked();
    }

    // Test 7: Block incorrect Supabase project URL
    public function test_incorrect_storage_url_is_blocked(): void
    {
        config([
            'services.supabase.url' =>
                'https://unsafe-project.example',
        ]);

        $this->assertCleanupBlocked();
    }

    // Test 8: Block missing Storage credentials
    public function test_missing_storage_credentials_are_blocked(): void
    {
        config([
            'services.supabase.secret_key' => '',
        ]);

        $this->assertCleanupBlocked();
    }

    // Test 9: Block database URL override
    public function test_database_url_override_is_blocked(): void
    {
        config([
            'database.connections.pgsql.url' =>
                'pgsql://localhost/unsafe_database',
        ]);

        $this->assertCleanupBlocked();
    }

    // Test 10: Block unsupported environment
    public function test_unsupported_environment_is_blocked(): void
    {
        $originalEnvironment = $this->app->environment();

        $this->app->instance('env', 'staging');

        try {
            $this->assertCleanupBlocked();
        } finally {
            $this->app->instance(
                'env',
                $originalEnvironment
            );
        }
    }

    // Test 11: Block unsafe configuration in delete mode
    public function test_unsafe_delete_mode_is_blocked(): void
    {
        config([
            'services.supabase.bucket' => 'post-images',
        ]);

        $this->assertCleanupBlocked(true);
    }
}
