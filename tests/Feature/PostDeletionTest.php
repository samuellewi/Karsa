<?php

namespace Tests\Feature;

use App\Models\Forum;
use App\Models\ForumMember;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PostDeletionTest extends TestCase
{
    use DatabaseTransactions;

    // Create a forum for testing
    private function createForum(
        User $owner,
        string $visibility = 'public'
    ): Forum {
        $forum = Forum::create([
            'user_id' => $owner->id,
            'name' => 'Post Deletion Testing',
            'description' => 'Forum for deletion testing.',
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

    // Create a post for testing
    private function createPost(
        User $author,
        ?Forum $forum = null
    ): Post {
        return Post::create([
            'user_id' => $author->id,
            'forum_id' => $forum?->id,
            'title' => 'Post Deletion Test',
            'category' => 'discussion',
            'content' => 'This post is created for deletion testing.',
        ]);
    }

    public function test_author_can_delete_own_general_post(): void
    {
        $author = User::factory()->create();

        $post = $this->createPost($author);

        $this->actingAs($author)
            ->delete(route('post.destroy', $post))
            ->assertRedirect(route('home'))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_author_can_delete_own_private_forum_post(): void
    {
        $owner = User::factory()->create();

        $author = User::factory()->create();

        $forum = $this->createForum($owner, 'private');

        $this->addMember($forum, $author);

        $post = $this->createPost($author, $forum);

        $this->actingAs($author)
            ->delete(route('post.destroy', $post))
            ->assertRedirect(route('forum.show', [
                'forum' => $forum,
                'tab' => 'posts',
            ]))
            ->assertSessionHas('success');

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_user_cannot_delete_another_users_general_post(): void
    {
        $author = User::factory()->create();

        $otherUser = User::factory()->create();

        $post = $this->createPost($author);

        $this->actingAs($otherUser)
            ->delete(route('post.destroy', $post))
            ->assertForbidden();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_forum_owner_can_delete_member_post(): void
    {
        $owner = User::factory()->create();

        $member = User::factory()->create();

        $forum = $this->createForum($owner);

        $this->addMember($forum, $member);

        $post = $this->createPost($member, $forum);

        $this->actingAs($owner)
            ->delete(route('post.destroy', $post))
            ->assertRedirect(route('forum.show', [
                'forum' => $forum,
                'tab' => 'posts',
            ]));

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_forum_moderator_can_delete_member_post(): void
    {
        $owner = User::factory()->create();

        $moderator = User::factory()->create();

        $member = User::factory()->create();

        $forum = $this->createForum($owner, 'private');

        $this->addMember($forum, $moderator, 'moderator');

        $this->addMember($forum, $member);

        $post = $this->createPost($member, $forum);

        $this->actingAs($moderator)
            ->delete(route('post.destroy', $post))
            ->assertRedirect(route('forum.show', [
                'forum' => $forum,
                'tab' => 'posts',
            ]));

        $this->assertDatabaseMissing('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_regular_member_cannot_delete_another_members_post(): void
    {
        $owner = User::factory()->create();

        $member = User::factory()->create();

        $forum = $this->createForum($owner);

        $this->addMember($forum, $member);

        $post = $this->createPost($owner, $forum);

        $this->actingAs($member)
            ->delete(route('post.destroy', $post))
            ->assertForbidden();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_guest_cannot_delete_post(): void
    {
        $author = User::factory()->create();

        $post = $this->createPost($author);

        $this->delete(route('post.destroy', $post))
            ->assertRedirect(route('login'));

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_removed_member_cannot_delete_own_private_post(): void
    {
        $owner = User::factory()->create();

        $author = User::factory()->create();

        $forum = $this->createForum($owner, 'private');

        $membership = $this->addMember($forum, $author);

        $post = $this->createPost($author, $forum);

        $membership->delete();

        $this->actingAs($author)
            ->delete(route('post.destroy', $post))
            ->assertForbidden();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
        ]);
    }
}