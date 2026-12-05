<?php

namespace Tests\Feature;

use App\Models\Forum;
use App\Models\ForumMember;
use App\Models\Post;
use App\Models\PostImage;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PostImageSecurityTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        // Use simulated storage credentials
        config([
            'services.supabase.url' => 'https://storage.example.test',
            'services.supabase.secret_key' => 'fake-testing-key',
            'services.supabase.bucket' => 'post-images-testing',
        ]);
    }

    // Create a forum for testing
    private function createForum(
        User $owner,
        string $visibility = 'private'
    ): Forum {
        $forum = Forum::create([
            'user_id' => $owner->id,
            'name' => 'Image Security Testing Forum',
            'description' => 'Forum for image security testing.',
            'category' => 'technology',
            'icon' => 'code',
            'visibility' => $visibility,
        ]);

        $this->addMember($forum, $owner, 'owner');

        return $forum;
    }

    // Add a forum member
    private function addMember(
        Forum $forum,
        User $user,
        string $role = 'member'
    ): ForumMember {
        return ForumMember::create([
            'forum_id' => $forum->id,
            'user_id' => $user->id,
            'role' => $role,
        ]);
    }

    // Create a post with an image
    private function createImage(
        User $author,
        ?Forum $forum = null,
        string $path = 'posts/12345678-1234-4234-8234-123456789abc.jpg'
    ): PostImage {
        $post = Post::create([
            'user_id' => $author->id,
            'forum_id' => $forum?->id,
            'title' => 'Image Security Testing Post',
            'category' => 'discussion',
            'content' => 'Post for image access testing.',
        ]);

        return $post->images()->create([
            'image_path' => $path,
        ]);
    }

    // Simulate a successful storage response
    private function fakeImageResponse(): void
    {
        Http::fake([
            'https://storage.example.test/storage/v1/object/authenticated/post-images-testing/*'
                => Http::response('fake-image-content', 200, [
                    'Content-Type' => 'image/jpeg',
                ]),
        ]);
    }

    public function test_guest_can_view_general_post_image(): void
    {
        $this->fakeImageResponse();

        $author = User::factory()->create();

        $image = $this->createImage($author);

        $this->get(route('post-images.show', $image))
            ->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertSee('fake-image-content');

        Http::assertSentCount(1);
    }

    public function test_guest_can_view_public_forum_image(): void
    {
        $this->fakeImageResponse();

        $owner = User::factory()->create();

        $forum = $this->createForum($owner, 'public');

        $image = $this->createImage($owner, $forum);

        $this->get(route('post-images.show', $image))
            ->assertOk();

        Http::assertSentCount(1);
    }

    public function test_owner_can_view_private_forum_image(): void
    {
        $this->fakeImageResponse();

        $owner = User::factory()->create();

        $forum = $this->createForum($owner);

        $image = $this->createImage($owner, $forum);

        $this->actingAs($owner)
            ->get(route('post-images.show', $image))
            ->assertOk();

        Http::assertSentCount(1);
    }

    public function test_moderator_can_view_private_forum_image(): void
    {
        $this->fakeImageResponse();

        $owner = User::factory()->create();

        $moderator = User::factory()->create();

        $forum = $this->createForum($owner);

        $this->addMember($forum, $moderator, 'moderator');

        $image = $this->createImage($owner, $forum);

        $this->actingAs($moderator)
            ->get(route('post-images.show', $image))
            ->assertOk();

        Http::assertSentCount(1);
    }

    public function test_member_can_view_private_forum_image(): void
    {
        $this->fakeImageResponse();

        $owner = User::factory()->create();

        $member = User::factory()->create();

        $forum = $this->createForum($owner);

        $this->addMember($forum, $member);

        $image = $this->createImage($owner, $forum);

        $this->actingAs($member)
            ->get(route('post-images.show', $image))
            ->assertOk();

        Http::assertSentCount(1);
    }

    public function test_non_member_cannot_view_private_forum_image(): void
    {
        $this->fakeImageResponse();

        $owner = User::factory()->create();

        $outsider = User::factory()->create();

        $forum = $this->createForum($owner);

        $image = $this->createImage($owner, $forum);

        $this->actingAs($outsider)
            ->get(route('post-images.show', $image))
            ->assertForbidden();

        Http::assertNothingSent();
    }

    public function test_guest_cannot_view_private_forum_image(): void
    {
        $this->fakeImageResponse();

        $owner = User::factory()->create();

        $forum = $this->createForum($owner);

        $image = $this->createImage($owner, $forum);

        $this->get(route('post-images.show', $image))
            ->assertForbidden();

        Http::assertNothingSent();
    }

    public function test_removed_member_loses_access_to_private_image(): void
    {
        $this->fakeImageResponse();

        $owner = User::factory()->create();

        $member = User::factory()->create();

        $forum = $this->createForum($owner);

        $membership = $this->addMember($forum, $member);

        $image = $this->createImage($owner, $forum);

        // Member initially has access
        $this->actingAs($member)
            ->get(route('post-images.show', $image))
            ->assertOk();

        Http::assertSentCount(1);

        // Remove membership
        $membership->delete();

        // Access must be revoked
        $this->get(route('post-images.show', $image))
            ->assertForbidden();

        // No additional storage request
        Http::assertSentCount(1);
    }

    public function test_invalid_image_path_is_rejected(): void
    {
        $this->fakeImageResponse();

        $author = User::factory()->create();

        $image = $this->createImage(
            $author,
            null,
            'private/unauthorized-file.jpg'
        );

        $this->get(route('post-images.show', $image))
            ->assertNotFound();

        Http::assertNothingSent();
    }

    public function test_unsupported_content_type_is_rejected(): void
    {
        Http::fake([
            'https://storage.example.test/*'
                => Http::response('<html>Invalid image</html>', 200, [
                    'Content-Type' => 'text/html',
                ]),
        ]);

        $author = User::factory()->create();

        $image = $this->createImage($author);

        $this->get(route('post-images.show', $image))
            ->assertStatus(415);

        Http::assertSentCount(1);
    }

    public function test_private_image_has_secure_response_headers(): void
    {
        $this->fakeImageResponse();

        $owner = User::factory()->create();

        $forum = $this->createForum($owner);

        $image = $this->createImage($owner, $forum);

        $response = $this->actingAs($owner)
            ->get(route('post-images.show', $image));

        $response->assertOk()
            ->assertHeader('Content-Type', 'image/jpeg')
            ->assertHeader('Content-Disposition', 'inline')
            ->assertHeader('X-Content-Type-Options', 'nosniff');

        $cacheControl = $response->headers->get('Cache-Control');

        $this->assertStringContainsString('private', $cacheControl);

        $this->assertStringContainsString('no-store', $cacheControl);
    }

    public function test_nonexistent_image_returns_not_found(): void
    {
        $this->fakeImageResponse();

        $this->get(route('post-images.show', 999999999))
            ->assertNotFound();

        Http::assertNothingSent();
    }

    public function test_public_image_proxy_access_is_revoked_after_forum_becomes_private(): void
    {
        $this->fakeImageResponse();

        $owner = User::factory()->create();

        $forum = $this->createForum($owner, 'public');

        $image = $this->createImage($owner, $forum);

        // Guest can access the image while the forum is public
        $this->get(route('post-images.show', $image))
            ->assertOk();

        Http::assertSentCount(1);

        // Change forum visibility
        $forum->update([
            'visibility' => 'private',
        ]);

        // Guest must lose access through the image proxy
        $this->get(route('post-images.show', $image))
            ->assertForbidden();

        Http::assertSentCount(1);
    }
}