<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class CleanupOrphanedPostImagesTest extends TestCase
{
    use DatabaseTransactions;

    private const STORAGE_URL = 'https://fvdqkhhrimequphlplcu.supabase.co';

    protected function setUp(): void
    {
        parent::setUp();

        // Use dummy Storage configuration
        config([
            'services.supabase.url' => self::STORAGE_URL,
            'services.supabase.secret_key' => 'testing-only-key',
            'services.supabase.bucket' => 'post-images-testing',
        ]);

        Http::preventStrayRequests();
    }

    // Generate simulated Storage object
    private function imageObject(int $ageHours): array
    {
        return [
            'id' => (string) Str::uuid(),
            'name' => Str::uuid() . '.jpg',
            'created_at' => now()
                ->subHours($ageHours)
                ->toIso8601String(),
        ];
    }

    // Create a database reference for an image
    private function referenceImage(array $image): void
    {
        $user = User::factory()->create();

        $post = Post::create([
            'user_id' => $user->id,
            'forum_id' => null,
            'title' => 'Recovery Test Post',
            'category' => 'sharing',
            'content' => 'Automated recovery testing.',
        ]);

        DB::table('post_images')->insert([
            'post_id' => $post->id,
            'image_path' => 'posts/' . $image['name'],
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    // Simulate Storage API responses
    private function fakeStorage(array $images): void
    {
        Http::fake([
            self::STORAGE_URL .
                '/storage/v1/object/list/post-images-testing'
                => Http::response($images, 200),

            self::STORAGE_URL .
                '/storage/v1/object/post-images-testing'
                => Http::response([], 200),
        ]);
    }

    // Ensure no deletion request was sent
    private function assertNoDeletion(): void
    {
        Http::assertNotSent(
            fn (Request $request) =>
                $request->method() === 'DELETE'
        );
    }

    // Test 1: Protect valid images
    public function test_valid_images_are_protected(): void
    {
        $image = $this->imageObject(48);

        $this->referenceImage($image);
        $this->fakeStorage([$image]);

        $this->artisan('posts:cleanup-images', [
            '--delete' => true,
        ])->assertExitCode(0);

        $this->assertNoDeletion();
    }

    // Test 2: Protect recent orphaned images
    public function test_recent_orphans_are_protected(): void
    {
        $image = $this->imageObject(1);

        $this->fakeStorage([$image]);

        $this->artisan('posts:cleanup-images', [
            '--delete' => true,
        ])->assertExitCode(0);

        $this->assertNoDeletion();
    }

    // Test 3: Detect eligible orphaned images
    public function test_old_orphans_are_detected(): void
    {
        $image = $this->imageObject(48);

        $this->fakeStorage([$image]);

        $this->artisan('posts:cleanup-images')
            ->expectsOutput('Eligible orphaned images:')
            ->expectsOutput(' - posts/' . $image['name'])
            ->assertExitCode(0);

        $this->assertNoDeletion();
    }

    // Test 4: Dry run must never delete images
    public function test_dry_run_does_not_delete_images(): void
    {
        $image = $this->imageObject(48);

        $this->fakeStorage([$image]);

        $this->artisan('posts:cleanup-images')
            ->expectsOutput(
                'Dry run completed. No images were deleted.'
            )
            ->assertExitCode(0);

        $this->assertNoDeletion();
    }

    // Test 5: Delete only eligible orphaned images
    public function test_delete_mode_removes_only_eligible_orphans(): void
    {
        $validImage = $this->imageObject(48);
        $recentOrphan = $this->imageObject(1);
        $oldOrphan = $this->imageObject(48);

        $this->referenceImage($validImage);

        $this->fakeStorage([
            $validImage,
            $recentOrphan,
            $oldOrphan,
        ]);

        $this->artisan('posts:cleanup-images', [
            '--delete' => true,
        ])->assertExitCode(0);

        Http::assertSent(
            fn (Request $request) =>
                $request->method() === 'DELETE' &&
                $request['prefixes'] === [
                    'posts/' . $oldOrphan['name'],
                ]
        );

        Http::assertSentCount(2);
    }

    // Test 6: Stop when Storage listing fails
    public function test_storage_failure_stops_cleanup(): void
    {
        Http::fake([
            self::STORAGE_URL .
                '/storage/v1/object/list/post-images-testing'
                => Http::response([], 500),
        ]);

        $this->artisan('posts:cleanup-images', [
            '--delete' => true,
        ])->assertExitCode(1);

        $this->assertNoDeletion();
    }

    // Test 7: Report deletion failure
    public function test_deletion_failure_is_reported(): void
    {
        $image = $this->imageObject(48);

        Http::fake([
            self::STORAGE_URL .
                '/storage/v1/object/list/post-images-testing'
                => Http::response([$image], 200),

            self::STORAGE_URL .
                '/storage/v1/object/post-images-testing'
                => Http::response([], 500),
        ]);

        $this->artisan('posts:cleanup-images', [
            '--delete' => true,
        ])
            ->expectsOutput(
                'Recovery stopped because an error occurred.'
            )
            ->assertExitCode(1);

        Http::assertSent(
            fn (Request $request) =>
                $request->method() === 'DELETE'
        );
    }

    // Test 8: Ignore files outside generated image format
    public function test_unmanaged_files_are_ignored(): void
    {
        $image = $this->imageObject(48);

        $image['name'] = 'manual-upload.jpg';

        $this->fakeStorage([$image]);

        $this->artisan('posts:cleanup-images', [
            '--delete' => true,
        ])->assertExitCode(0);

        $this->assertNoDeletion();
    }

    // Test 9: Support Storage pagination
    public function test_storage_pagination_is_supported(): void
    {
        $images = [];

        for ($i = 0; $i < 105; $i++) {
            $images[] = $this->imageObject(48);
        }

        Http::fake([
            self::STORAGE_URL .
                '/storage/v1/object/list/post-images-testing'
                => Http::sequence()
                    ->push(array_slice($images, 0, 100), 200)
                    ->push(array_slice($images, 100), 200),
        ]);

        $storage = app(
            \App\Services\SupabaseStorageService::class
        );

        $result = $storage->listPostImages();

        $this->assertCount(105, $result);

        Http::assertSent(
            fn (Request $request) =>
                $request['offset'] === 0 &&
                $request['limit'] === 100
        );

        Http::assertSent(
            fn (Request $request) =>
                $request['offset'] === 100 &&
                $request['limit'] === 100
        );

        Http::assertSentCount(2);
    }

    // Test 10: Protect images referenced before deletion
    public function test_reference_recheck_protects_images(): void
    {
        $image = $this->imageObject(48);

        $queryCount = 0;

        $connection = DB::connection();

        $connection->beforeExecuting(
            function ($query) use ($image, &$queryCount) {

                if (
                    !str_contains(
                        strtolower($query),
                        'select'
                    ) ||
                    !str_contains($query, 'post_images')
                ) {
                    return;
                }

                $queryCount++;

                if ($queryCount === 2) {
                    $this->referenceImage($image);
                }
            }
        );

        $this->fakeStorage([$image]);

        $this->artisan('posts:cleanup-images', [
            '--delete' => true,
        ])->assertExitCode(0);

        $this->assertGreaterThanOrEqual(2, $queryCount);

        $this->assertDatabaseHas('post_images', [
            'image_path' => 'posts/' . $image['name'],
        ]);

        $this->assertNoDeletion();
    }

    // Test 11: Stop cleanup when database checking fails
    public function test_database_failure_stops_cleanup(): void
    {
        $image = $this->imageObject(48);

        $this->fakeStorage([$image]);

        DB::connection()->beforeExecuting(
            function ($query) {

                if (
                    str_contains(strtolower($query), 'select') &&
                    str_contains($query, 'post_images')
                ) {
                    throw new \RuntimeException(
                        'Simulated database failure.'
                    );
                }
            }
        );

        $this->artisan('posts:cleanup-images', [
            '--delete' => true,
        ])
            ->expectsOutput(
                'Recovery stopped because an error occurred.'
            )
            ->assertExitCode(1);

        $this->assertNoDeletion();
    }

    // Test 12: Verify the exact 24-hour age boundary
    public function test_minimum_age_boundary_is_respected(): void
    {
        $this->freezeTime();

        $eligibleImage = $this->imageObject(24);

        $recentImage = $this->imageObject(24);

        $recentImage['created_at'] = now()
            ->subHours(24)
            ->addSecond()
            ->toIso8601String();

        $this->fakeStorage([
            $eligibleImage,
            $recentImage,
        ]);

        $this->artisan('posts:cleanup-images', [
            '--delete' => true,
        ])->assertExitCode(0);

        Http::assertSent(
            fn (Request $request) =>
                $request->method() === 'DELETE' &&
                $request['prefixes'] === [
                    'posts/' . $eligibleImage['name'],
                ]
        );

        Http::assertSentCount(2);
    }

    // Test 13: Reject invalid Storage responses
    public function test_invalid_storage_response_stops_cleanup(): void
    {
        Http::fake([
            self::STORAGE_URL .
                '/storage/v1/object/list/post-images-testing'
                => Http::response([
                    'unexpected' => 'Invalid response',
                ], 200),
        ]);

        $this->artisan('posts:cleanup-images', [
            '--delete' => true,
        ])
            ->expectsOutput(
                'Recovery stopped because an error occurred.'
            )
            ->assertExitCode(1);

        $this->assertNoDeletion();
    }

}
