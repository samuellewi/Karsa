<?php

namespace Tests\Feature;

use App\Models\Forum;
use App\Models\ForumMember;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PostDetailSecurityTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    // Create a forum for testing
    private function createForum(
        User $owner,
        string $visibility = 'public'
    ): Forum {
        $forum = Forum::create([
            'user_id' => $owner->id,
            'name' => 'Security Testing Forum',
            'description' => 'Forum for security testing.',
            'category' => 'technology',
            'icon' => 'code',
            'visibility' => $visibility,
        ]);

        $this->addMember($forum, $owner, 'owner');

        return $forum;
    }

    // Add a user to the forum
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

    // Create a general or community post
    private function createPost(
        User $author,
        ?Forum $forum = null
    ): Post {
        return Post::create([
            'user_id' => $author->id,
            'forum_id' => $forum?->id,
            'title' => 'Security Testing Post',
            'category' => 'discussion',
            'content' => 'This is a security testing post.',
        ]);
    }

    public function test_guest_can_view_general_post(): void
    {
        $author = User::factory()->create();

        $post = $this->createPost($author);

        $this->get(route('post.show', $post))
            ->assertOk()
            ->assertViewIs('page.post-detail')
            ->assertSee($post->title)
            ->assertSee($post->content);
    }

    public function test_guest_can_view_public_forum_post(): void
    {
        $owner = User::factory()->create();

        $forum = $this->createForum($owner);

        $post = $this->createPost($owner, $forum);

        $this->get(route('post.show', $post))
            ->assertOk()
            ->assertViewIs('page.post-detail')
            ->assertSee($post->title)
            ->assertSee($forum->name);
    }

    public function test_non_member_can_view_public_forum_post(): void
    {
        $owner = User::factory()->create();

        $outsider = User::factory()->create();

        $forum = $this->createForum($owner);

        $post = $this->createPost($owner, $forum);

        $this->actingAs($outsider)
            ->get(route('post.show', $post))
            ->assertOk()
            ->assertSee($post->title);
    }

    public function test_owner_can_view_private_forum_post(): void
    {
        $owner = User::factory()->create();

        $forum = $this->createForum($owner, 'private');

        $post = $this->createPost($owner, $forum);

        $this->actingAs($owner)
            ->get(route('post.show', $post))
            ->assertOk()
            ->assertSee($post->title);
    }

    public function test_moderator_can_view_private_forum_post(): void
    {
        $owner = User::factory()->create();

        $moderator = User::factory()->create();

        $forum = $this->createForum($owner, 'private');

        $this->addMember($forum, $moderator, 'moderator');

        $post = $this->createPost($owner, $forum);

        $this->actingAs($moderator)
            ->get(route('post.show', $post))
            ->assertOk()
            ->assertSee($post->title);
    }

    public function test_member_can_view_private_forum_post(): void
    {
        $owner = User::factory()->create();

        $member = User::factory()->create();

        $forum = $this->createForum($owner, 'private');

        $this->addMember($forum, $member);

        $post = $this->createPost($owner, $forum);

        $this->actingAs($member)
            ->get(route('post.show', $post))
            ->assertOk()
            ->assertSee($post->title);
    }

    public function test_guest_cannot_view_private_forum_post(): void
    {
        $owner = User::factory()->create();

        $forum = $this->createForum($owner, 'private');

        $post = $this->createPost($owner, $forum);

        $this->get(route('post.show', $post))
            ->assertForbidden()
            ->assertDontSee($post->title);
    }

    public function test_non_member_cannot_view_private_forum_post(): void
    {
        $owner = User::factory()->create();

        $outsider = User::factory()->create();

        $forum = $this->createForum($owner, 'private');

        $post = $this->createPost($owner, $forum);

        $this->actingAs($outsider)
            ->get(route('post.show', $post))
            ->assertForbidden()
            ->assertDontSee($post->title);
    }

    public function test_removed_member_loses_access_to_private_post(): void
    {
        $owner = User::factory()->create();

        $member = User::factory()->create();

        $forum = $this->createForum($owner, 'private');

        $membership = $this->addMember($forum, $member);

        $post = $this->createPost($owner, $forum);

        // Member initially has access
        $this->actingAs($member)
            ->get(route('post.show', $post))
            ->assertOk();

        // Remove forum membership
        $membership->delete();

        // Member should no longer have access
        $this->get(route('post.show', $post))
            ->assertForbidden()
            ->assertDontSee($post->title);
    }

    public function test_nonexistent_post_returns_not_found(): void
    {
        $this->get(route('post.show', 999999999))
            ->assertNotFound();
    }

    public function test_private_post_does_not_appear_in_home_feed(): void
    {
        $owner = User::factory()->create();

        $forum = $this->createForum($owner, 'private');

        $post = $this->createPost($owner, $forum);

        $post->update([
            'title' => 'Confidential Community Post',
        ]);

        // Even the owner should not see community posts
        // in the general Home Feed
        $this->actingAs($owner)
            ->get(route('home'))
            ->assertOk()
            ->assertDontSee($post->title)
            ->assertViewHas('posts', function ($posts) use ($post) {
                return !$posts->contains('id', $post->id);
            });
    }

    public function test_private_post_uses_protected_image_route(): void
    {
        Http::fake();

        $owner = User::factory()->create();

        $forum = $this->createForum($owner, 'private');

        $post = $this->createPost($owner, $forum);

        $image = $post->images()->create([
            'image_path' => 'posts/12345678-1234-4234-8234-123456789abc.jpg',
        ]);

        $this->actingAs($owner)
            ->get(route('post.show', $post))
            ->assertOk()
            ->assertSee(route('post-images.show', $image->id));

        // Private images must not request public signed URLs
        Http::assertNothingSent();
    }
}