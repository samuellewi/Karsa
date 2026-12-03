<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;
use Tests\TestCase;

class CreatePostFailureHandlingTest extends TestCase
{
    use DatabaseTransactions;

    private User $user;

    private const STORAGE_URL = 'https://karsa-testing.example';

    private const OBJECT_URL =
        self::STORAGE_URL
        . '/storage/v1/object/post-images-testing';

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'services.supabase.url' => self::STORAGE_URL,
            'services.supabase.secret_key' => 'testing-only-key',
            'services.supabase.bucket' => 'post-images-testing',
        ]);

        Http::preventStrayRequests();

        $this->user = User::factory()->create();
    }

    private function databaseCounts(): array
    {
        return [
            'posts' => Post::count(),
            'tags' => DB::table('tags')->count(),
            'post_tag' => DB::table('post_tag')->count(),
            'post_images' => DB::table('post_images')->count(),
        ];
    }

    private function submitFailedPost(
        int $imageCount = 1,
        array $overrides = []
    ): void {
        $before = $this->databaseCounts();

        $images = [];

        for ($i = 1; $i <= $imageCount; $i++) {
            $images[] = UploadedFile::fake()
                ->image("failure-image{$i}.png", 100, 100);
        }

        $payload = array_replace([
            'title' => 'Failure Test - ' . Str::uuid(),
            'category' => 'discussion',
            'content' => 'Failure handling test content.',
            'tags' => ['failure-test', 'laravel'],
            'images' => $images,
        ], $overrides);

        $response = $this
            ->actingAs($this->user)
            ->from(route('post.create'))
            ->post(route('post.store'), $payload);

        $response->assertRedirect(route('post.create'));

        $response->assertSessionHasErrors([
            'publish' => 'Failed to publish post. Please try again.',
        ]);

        $response->assertSessionMissing('success');

        $this->assertSame(
            $before,
            $this->databaseCounts()
        );
    }

    private function uploadedPaths(): array
    {
        return Http::recorded(
            fn (Request $request) =>
                $request->method() === 'POST'
                && str_starts_with(
                    $request->url(),
                    self::OBJECT_URL . '/posts/'
                )
        )->map(function ($record) {
            return Str::after(
                $record[0]->url(),
                self::OBJECT_URL . '/'
            );
        })->all();
    }

    private function assertCleanupRequested(array $paths): void
    {
        Http::assertSent(function (Request $request) use ($paths) {
            if (
                $request->method() !== 'DELETE'
                || $request->url() !== self::OBJECT_URL
            ) {
                return false;
            }

            $actual = $request->data()['prefixes'] ?? [];

            sort($actual);
            sort($paths);

            return $actual === $paths;
        });
    }

    // ==========================================
    // FIRST IMAGE UPLOAD FAILURE
    // ==========================================

    public function test_first_image_upload_failure_is_handled(): void
    {
        Http::fake([
            self::OBJECT_URL . '/posts/*' =>
                Http::response(['message' => 'Upload failed'], 500),

            self::OBJECT_URL =>
                Http::response([], 200),
        ]);

        $this->submitFailedPost(3);

        $paths = $this->uploadedPaths();

        $this->assertCount(1, $paths);

        $this->assertCleanupRequested($paths);

        Http::assertSentCount(2);
    }

    // ==========================================
    // PARTIAL IMAGE UPLOAD FAILURE
    // ==========================================

    public function test_partial_image_upload_failure_is_handled(): void
    {
        Http::fake([
            self::OBJECT_URL . '/posts/*' =>
                Http::sequence()
                    ->push(['message' => 'Uploaded'], 200)
                    ->push(['message' => 'Upload failed'], 500),

            self::OBJECT_URL =>
                Http::response([], 200),
        ]);

        $this->submitFailedPost(3);

        $paths = $this->uploadedPaths();

        $this->assertCount(2, $paths);

        $this->assertCleanupRequested($paths);

        Http::assertSentCount(3);
    }

    // ==========================================
    // DATABASE TRANSACTION FAILURE
    // ==========================================

    public function test_database_transaction_failure_is_handled(): void
    {
        Http::fake([
            self::OBJECT_URL . '/posts/*' =>
                Http::response(['message' => 'Uploaded'], 200),

            self::OBJECT_URL =>
                Http::response([], 200),
        ]);

        DB::connection()->beforeExecuting(
            function ($query) {
                if (
                    str_contains(
                        strtolower($query),
                        'insert into "post_images"'
                    )
                ) {
                    throw new RuntimeException(
                        'Simulated database transaction failure.'
                    );
                }
            }
        );

        $this->submitFailedPost(2);

        $paths = $this->uploadedPaths();

        $this->assertCount(2, $paths);

        $this->assertCleanupRequested($paths);

        Http::assertSentCount(3);
    }

    // ==========================================
    // IMMEDIATE IMAGE CLEANUP
    // ==========================================

    public function test_immediate_cleanup_targets_all_attempted_images(): void
    {
        Http::fake([
            self::OBJECT_URL . '/posts/*' =>
                Http::sequence()
                    ->push(['message' => 'Uploaded'], 200)
                    ->push(['message' => 'Uploaded'], 200)
                    ->push(['message' => 'Upload failed'], 500),

            self::OBJECT_URL =>
                Http::response([], 200),
        ]);

        $this->submitFailedPost(5);

        $paths = $this->uploadedPaths();

        $this->assertCount(3, $paths);
        $this->assertCount(3, array_unique($paths));

        $this->assertCleanupRequested($paths);

        Http::assertSentCount(4);
    }

    // ==========================================
    // STORAGE CLEANUP FAILURE
    // ==========================================

    public function test_storage_cleanup_failure_is_handled(): void
    {
        Http::fake([
            self::OBJECT_URL . '/posts/*' =>
                Http::sequence()
                    ->push(['message' => 'Uploaded'], 200)
                    ->push(['message' => 'Upload failed'], 500),

            self::OBJECT_URL =>
                Http::response(['message' => 'Cleanup failed'], 500),
        ]);

        $this->submitFailedPost(3);

        $paths = $this->uploadedPaths();

        $this->assertCount(2, $paths);

        $this->assertCleanupRequested($paths);

        Http::assertSentCount(3);
    }

    // ==========================================
    // PRESERVE REFERENCED IMAGES
    // ==========================================

    public function test_referenced_images_are_preserved_during_cleanup(): void
    {
        $existingPost = Post::create([
            'user_id' => $this->user->id,
            'forum_id' => null,
            'title' => 'Existing Post - ' . Str::uuid(),
            'category' => 'discussion',
            'content' => 'Existing valid post.',
        ]);

        $existingPath = 'posts/' . Str::uuid() . '.png';

        DB::table('post_images')->insert([
            'post_id' => $existingPost->id,
            'image_path' => $existingPath,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        Http::fake([
            self::OBJECT_URL . '/posts/*' =>
                Http::sequence()
                    ->push(['message' => 'Uploaded'], 200)
                    ->push(['message' => 'Upload failed'], 500),

            self::OBJECT_URL =>
                Http::response([], 200),
        ]);

        $this->submitFailedPost(3);

        $paths = $this->uploadedPaths();

        $this->assertCount(2, $paths);

        $this->assertCleanupRequested($paths);

        Http::assertNotSent(
            function (Request $request) use ($existingPath) {
                return $request->method() === 'DELETE'
                    && in_array(
                        $existingPath,
                        $request->data()['prefixes'] ?? [],
                        true
                    );
            }
        );

        $this->assertDatabaseHas('post_images', [
            'post_id' => $existingPost->id,
            'image_path' => $existingPath,
        ]);
    }
}
