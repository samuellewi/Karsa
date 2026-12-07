<?php

namespace Tests\Feature;

use App\Models\Forum;
use App\Models\ForumMember;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class ForumPostPublicationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function createForum(User $owner): Forum
    {
        $forum = Forum::create([
            'user_id' => $owner->id,
            'name' => 'Private Publication Testing',
            'description' => 'Forum for publication testing.',
            'category' => 'technology',
            'icon' => 'code',
            'visibility' => 'private',
        ]);

        ForumMember::create([
            'forum_id' => $forum->id,
            'user_id' => $owner->id,
            'role' => 'owner',
        ]);

        return $forum;
    }

    private function postData(): array
    {
        return [
            'title' => 'Private Forum Test Post',
            'category' => 'discussion',
            'content' => 'This post belongs to a private forum.',
        ];
    }

    public function test_owner_can_publish_private_forum_post(): void
    {
        $owner = User::factory()->create();

        $forum = $this->createForum($owner);

        $this->actingAs($owner)
            ->post(
                route('forum.posts.store', $forum),
                $this->postData()
            )
            ->assertRedirect(route('forum.show', [
                'forum' => $forum,
                'tab' => 'posts',
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'forum_id' => $forum->id,
            'user_id' => $owner->id,
            'title' => 'Private Forum Test Post',
        ]);
    }

    public function test_member_can_publish_private_forum_post(): void
    {
        $owner = User::factory()->create();

        $member = User::factory()->create();

        $forum = $this->createForum($owner);

        ForumMember::create([
            'forum_id' => $forum->id,
            'user_id' => $member->id,
            'role' => 'member',
        ]);

        $this->actingAs($member)
            ->post(
                route('forum.posts.store', $forum),
                $this->postData()
            )
            ->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'forum_id' => $forum->id,
            'user_id' => $member->id,
            'title' => 'Private Forum Test Post',
        ]);
    }

    public function test_owner_can_publish_private_forum_post_without_content(): void
    {
        $owner = User::factory()->create();
        $forum = $this->createForum($owner);

        $this->actingAs($owner)
            ->post(route('forum.posts.store', $forum), [
                'title' => 'Title Only Private Forum Post',
                'category' => 'discussion',
            ])
            ->assertRedirect(route('forum.show', [
                'forum' => $forum,
                'tab' => 'posts',
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'forum_id' => $forum->id,
            'user_id' => $owner->id,
            'title' => 'Title Only Private Forum Post',
            'content' => '',
        ]);
    }

    public function test_owner_can_publish_public_forum_post_with_empty_content(): void
    {
        $owner = User::factory()->create();
        $forum = $this->createForum($owner);

        $forum->update([
            'visibility' => 'public',
        ]);

        $this->actingAs($owner)
            ->post(route('forum.posts.store', $forum), [
                'title' => 'Title Only Public Forum Post',
                'category' => 'question',
                'content' => '',
            ])
            ->assertRedirect(route('forum.show', [
                'forum' => $forum,
                'tab' => 'posts',
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'forum_id' => $forum->id,
            'user_id' => $owner->id,
            'title' => 'Title Only Public Forum Post',
            'content' => '',
        ]);
    }

    public function test_non_member_cannot_publish_private_forum_post(): void
    {
        $owner = User::factory()->create();

        $outsider = User::factory()->create();

        $forum = $this->createForum($owner);

        Http::fake();

        $this->actingAs($outsider)
            ->post(
                route('forum.posts.store', $forum),
                $this->postData()
            )
            ->assertForbidden();

        $this->assertDatabaseMissing('posts', [
            'forum_id' => $forum->id,
            'user_id' => $outsider->id,
        ]);

        Http::assertNothingSent();
    }

    public function test_guest_cannot_publish_private_forum_post(): void
    {
        $owner = User::factory()->create();

        $forum = $this->createForum($owner);

        $this->post(
            route('forum.posts.store', $forum),
            $this->postData()
        )->assertRedirect(route('login'));

        $this->assertDatabaseMissing('posts', [
            'forum_id' => $forum->id,
        ]);
    }

    public function test_removed_member_cannot_publish_private_forum_post(): void
    {
        $owner = User::factory()->create();

        $member = User::factory()->create();

        $forum = $this->createForum($owner);

        $membership = ForumMember::create([
            'forum_id' => $forum->id,
            'user_id' => $member->id,
            'role' => 'member',
        ]);

        $membership->delete();

        $this->actingAs($member)
            ->post(
                route('forum.posts.store', $forum),
                $this->postData()
            )
            ->assertForbidden();

        $this->assertDatabaseMissing('posts', [
            'forum_id' => $forum->id,
            'user_id' => $member->id,
        ]);
    }
}