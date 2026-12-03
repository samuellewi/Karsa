<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\Client\Request;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use Tests\TestCase;

class CreatePostFunctionalTest extends TestCase
{
    use DatabaseTransactions;

    private User $user;

    private const STORAGE_URL = 'https://karsa-testing.example';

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
            self::STORAGE_URL . '/storage/v1/object/post-images-testing/posts/*'
                => Http::response(['message' => 'Upload successful'], 200),
        ]);

        $this->user = User::factory()->create();
    }

    private function validPayload(array $overrides = []): array
    {
        return array_replace([
            'title' => 'Functional Test - ' . Str::uuid(),
            'category' => 'discussion',
            'content' => 'This is a valid functional test post.',
        ], $overrides);
    }

    private function submitPost(array $overrides = []): Post
    {
        $payload = $this->validPayload($overrides);

        $response = $this
            ->actingAs($this->user)
            ->from(route('post.create'))
            ->post(route('post.store'), $payload);

        $response->assertSessionHasNoErrors();
        $response->assertRedirect(route('home'));

        $this->assertDatabaseHas('posts', [
            'title' => $payload['title'],
            'category' => $payload['category'],
            'content' => $payload['content'],
            'user_id' => $this->user->id,
            'forum_id' => null,
        ]);

        return Post::where('title', $payload['title'])
            ->sole();
    }

    private function assertImageUploads(
        Post $post,
        int $expectedCount
    ): void {
        $images = DB::table('post_images')
            ->where('post_id', $post->id)
            ->get();

        $this->assertCount($expectedCount, $images);

        $this->assertCount(
            $expectedCount,
            $images->pluck('image_path')->unique()
        );

        Http::assertSentCount($expectedCount);

        foreach ($images as $image) {
            $this->assertMatchesRegularExpression(
                '/^posts\/[0-9a-f-]{36}\.(jpg|png|webp)$/i',
                $image->image_path
            );

            Http::assertSent(function (Request $request) use ($image) {
                return $request->method() === 'POST'
                    && $request->url() === self::STORAGE_URL
                        . '/storage/v1/object/post-images-testing/'
                        . $image->image_path
                    && $request->hasHeader(
                        'apikey',
                        'testing-only-key'
                    )
                    && $request->hasHeader(
                        'x-upsert',
                        'false'
                    );
            });
        }
    }

    // ==========================================
    // BASIC POST CREATION
    // ==========================================

    public function test_post_can_be_created_without_images_and_tags(): void
    {
        $post = $this->submitPost();

        $this->assertSame(0, $post->tags()->count());
        $this->assertSame(0, $post->images()->count());

        Http::assertNothingSent();
    }

    // ==========================================
    // TAG FUNCTIONALITY
    // ==========================================

    public function test_post_can_be_created_with_tags_only(): void
    {
        $post = $this->submitPost([
            'tags' => [
                'Laravel',
                '#PHP',
                '  Web Development  ',
            ],
        ]);

        $this->assertSame(3, $post->tags()->count());

        $this->assertEqualsCanonicalizing(
            ['laravel', 'php', 'web development'],
            $post->tags()->pluck('tags.name')->all()
        );

        $this->assertSame(0, $post->images()->count());

        Http::assertNothingSent();
    }

    public function test_existing_tags_are_reused(): void
    {
        $tagName = 'existing-' . Str::lower(Str::random(10));

        $existingTag = Tag::create([
            'name' => $tagName,
        ]);

        $post = $this->submitPost([
            'tags' => [
                '#' . Str::upper($tagName),
            ],
        ]);

        $this->assertSame(1, $post->tags()->count());

        $this->assertSame(
            $existingTag->id,
            $post->tags()->first()->id
        );

        $this->assertSame(
            1,
            Tag::where('name', $tagName)->count()
        );

        $this->assertDatabaseHas('post_tag', [
            'post_id' => $post->id,
            'tag_id' => $existingTag->id,
        ]);

        Http::assertNothingSent();
    }

    // ==========================================
    // IMAGE FUNCTIONALITY
    // ==========================================

    public function test_post_can_be_created_with_one_image(): void
    {
        $post = $this->submitPost([
            'images' => [
                UploadedFile::fake()
                    ->image('test-image.png', 100, 100),
            ],
        ]);

        $this->assertImageUploads($post, 1);

        $this->assertSame(0, $post->tags()->count());
    }

    public function test_post_can_be_created_with_five_images_and_seven_tags(): void
    {
        $images = [];

        for ($i = 1; $i <= 5; $i++) {
            $images[] = UploadedFile::fake()
                ->image("image{$i}.png", 100, 100);
        }

        $tags = [
            'laravel',
            'php',
            'postgresql',
            'supabase',
            'tailwind',
            'github',
            'web-development',
        ];

        $post = $this->submitPost([
            'category' => 'collaboration',
            'images' => $images,
            'tags' => $tags,
        ]);

        $this->assertImageUploads($post, 5);

        $this->assertSame(7, $post->tags()->count());

        $this->assertEqualsCanonicalizing(
            $tags,
            $post->tags()->pluck('tags.name')->all()
        );

        $this->assertSame(
            7,
            DB::table('post_tag')
                ->where('post_id', $post->id)
                ->count()
        );
    }

    // ==========================================
    // POST OWNERSHIP
    // ==========================================

    public function test_post_belongs_to_authenticated_user(): void
    {
        $anotherUser = User::factory()->create();

        $post = $this->submitPost([
            'user_id' => $anotherUser->id,
        ]);

        $this->assertSame(
            $this->user->id,
            $post->user_id
        );

        $this->assertNotSame(
            $anotherUser->id,
            $post->user_id
        );

        $this->assertSame(
            $this->user->id,
            $post->user->id
        );

        Http::assertNothingSent();
    }

    // ==========================================
    // REDIRECT AND SUCCESS MESSAGE
    // ==========================================

    public function test_successful_post_redirects_home_with_flash_message(): void
    {
        $payload = $this->validPayload();

        $response = $this
            ->actingAs($this->user)
            ->post(route('post.store'), $payload);

        $response->assertSessionHasNoErrors();

        $response->assertRedirect(route('home'));

        $response->assertSessionHas(
            'success',
            'Post published successfully!'
        );

        $this->assertDatabaseHas('posts', [
            'title' => $payload['title'],
            'user_id' => $this->user->id,
        ]);

        Http::assertNothingSent();
    }
}
