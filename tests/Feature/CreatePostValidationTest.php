<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class CreatePostValidationTest extends TestCase
{
    use DatabaseTransactions;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();

        Http::preventStrayRequests();
        Http::fake();

        $this->user = User::factory()->create();
    }

    private function validPayload(array $overrides = []): array
    {
        return array_replace([
            'title' => 'Backend Validation Test',
            'category' => 'discussion',
            'content' => 'This is a valid test post content.',
        ], $overrides);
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

    private function assertInvalidPost(
        array $overrides,
        string $errorField
    ): void {
        $before = $this->databaseCounts();

        $response = $this
            ->actingAs($this->user)
            ->from(route('post.create'))
            ->post(
                route('post.store'),
                $this->validPayload($overrides)
            );

        $response->assertRedirect(route('post.create'));
        $response->assertSessionHasErrors($errorField);

        $this->assertSame(
            $before,
            $this->databaseCounts()
        );

        Http::assertNothingSent();
    }

    // ==========================================
    // TITLE VALIDATION
    // ==========================================

    public function test_title_is_required(): void
    {
        $this->assertInvalidPost([
            'title' => '',
        ], 'title');
    }

    public function test_title_cannot_exceed_255_characters(): void
    {
        $this->assertInvalidPost([
            'title' => str_repeat('A', 256),
        ], 'title');
    }

    // ==========================================
    // CATEGORY VALIDATION
    // ==========================================

    public function test_category_is_required(): void
    {
        $this->assertInvalidPost([
            'category' => '',
        ], 'category');
    }

    public function test_category_must_be_valid(): void
    {
        $this->assertInvalidPost([
            'category' => 'invalid-category',
        ], 'category');
    }

    // ==========================================
    // CONTENT VALIDATION
    // ==========================================

    public function test_content_can_be_empty(): void
    {
        $this->actingAs($this->user)
            ->post(
                route('post.store'),
                $this->validPayload([
                    'content' => '',
                ])
            )
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('posts', [
            'user_id' => $this->user->id,
            'forum_id' => null,
            'title' => 'Backend Validation Test',
            'content' => '',
        ]);

        Http::assertNothingSent();
    }

    public function test_content_can_be_omitted(): void
    {
        $data = $this->validPayload();

        unset($data['content']);

        $this->actingAs($this->user)
            ->post(route('post.store'), $data)
            ->assertRedirect(route('home'))
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('posts', [
            'user_id' => $this->user->id,
            'forum_id' => null,
            'title' => 'Backend Validation Test',
            'content' => '',
        ]);

        Http::assertNothingSent();
    }

    public function test_content_must_be_a_string_when_provided(): void
    {
        $this->assertInvalidPost([
            'content' => ['Invalid content'],
        ], 'content');
    }

    public function test_content_cannot_exceed_10000_characters(): void
    {
        $this->assertInvalidPost([
            'content' => str_repeat('A', 10001),
        ], 'content');
    }

    // ==========================================
    // TAG VALIDATION
    // ==========================================

    public function test_post_cannot_have_more_than_seven_tags(): void
    {
        $this->assertInvalidPost([
            'tags' => [
                'tag1',
                'tag2',
                'tag3',
                'tag4',
                'tag5',
                'tag6',
                'tag7',
                'tag8',
            ],
        ], 'tags');
    }

    public function test_tag_cannot_exceed_50_characters(): void
    {
        $this->assertInvalidPost([
            'tags' => [
                str_repeat('A', 51),
            ],
        ], 'tags.0');
    }

    public function test_duplicate_tags_are_rejected(): void
    {
        $this->assertInvalidPost([
            'tags' => [
                'Laravel',
                '#laravel',
            ],
        ], 'tags.0');
    }

    // ==========================================
    // IMAGE VALIDATION
    // ==========================================

    public function test_post_cannot_have_more_than_five_images(): void
    {
        $images = [];

        for ($i = 1; $i <= 6; $i++) {
            $images[] = UploadedFile::fake()
                ->image("image{$i}.png", 100, 100);
        }

        $this->assertInvalidPost([
            'images' => $images,
        ], 'images');
    }

    public function test_image_cannot_exceed_two_megabytes(): void
    {
        $this->assertInvalidPost([
            'images' => [
                UploadedFile::fake()
                    ->image('large-image.png')
                    ->size(2049),
            ],
        ], 'images.0');
    }

    public function test_unsupported_image_format_is_rejected(): void
    {
        $this->assertInvalidPost([
            'images' => [
                UploadedFile::fake()
                    ->image('unsupported.gif', 100, 100),
            ],
        ], 'images.0');
    }

    public function test_fake_image_extension_is_rejected(): void
    {
    $temporaryPath = tempnam(
        sys_get_temp_dir(),
        'karsa_fake_'
    );

    try {
        file_put_contents(
            $temporaryPath,
            'This is a text file, not a real image.'
        );

        $file = new UploadedFile(
            $temporaryPath,
            'fake-image.png',
            'image/png',
            UPLOAD_ERR_OK,
            true
        );

        $this->assertSame(
            'text/plain',
            $file->getMimeType()
        );

        $this->assertInvalidPost([
            'images' => [$file],
        ], 'images.0');

    } finally {
        if (is_file($temporaryPath)) {
            unlink($temporaryPath);
        }
    }
    }

    // ==========================================
    // AUTHENTICATION VALIDATION
    // ==========================================

    public function test_guest_cannot_create_post(): void
    {
        $before = $this->databaseCounts();

        $response = $this->post(
            route('post.store'),
            $this->validPayload()
        );

        $response->assertRedirect(route('login'));

        $this->assertSame(
            $before,
            $this->databaseCounts()
        );

        Http::assertNothingSent();
    }
}
