<?php

namespace Tests\Feature;

use App\Models\Bookmark;
use App\Models\Forum;
use App\Models\ForumMember;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class BookmarkTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    private function createPost(
        User $author,
        ?Forum $forum = null
    ): Post {
        return Post::create([
            'user_id' => $author->id,
            'forum_id' => $forum?->id,
            'title' => 'Bookmark Testing Post',
            'category' => 'discussion',
            'content' => 'Post for bookmark testing.',
        ]);
    }

    private function createForum(
        User $owner,
        string $visibility = 'private'
    ): Forum {
        $forum = Forum::create([
            'user_id' => $owner->id,
            'name' => 'Bookmark Testing Forum',
            'description' => 'Forum for bookmark testing.',
            'category' => 'technology',
            'icon' => 'code',
            'visibility' => $visibility,
        ]);

        $this->addMember($forum, $owner, 'owner');

        return $forum;
    }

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

    private function createBookmark(
        User $user,
        Post $post
    ): Bookmark {
        return Bookmark::create([
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    }

    // Save and unsave

    public function test_user_can_save_post(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->actingAs($user)
            ->postJson(route('post.bookmark', $post), [
                'saved' => true,
            ])
            ->assertOk()
            ->assertJsonPath('post_id', $post->id)
            ->assertJsonPath('is_bookmarked', true);

        $this->assertDatabaseHas('bookmarks', [
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);
    }

    public function test_user_can_unsave_post(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->createBookmark($user, $post);

        $this->actingAs($user)
            ->postJson(route('post.bookmark', $post), [
                'saved' => false,
            ])
            ->assertOk()
            ->assertJsonPath('is_bookmarked', false);

        $this->assertDatabaseMissing('bookmarks', [
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
        ]);
    }

    public function test_repeated_save_does_not_create_duplicates(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->actingAs($user);

        for ($i = 0; $i < 3; $i++) {
            $this->postJson(route('post.bookmark', $post), [
                'saved' => true,
            ])
                ->assertOk()
                ->assertJsonPath('is_bookmarked', true);
        }

        $this->assertSame(
            1,
            $user->bookmarks()
                ->where('post_id', $post->id)
                ->count()
        );
    }

    public function test_repeated_unsave_is_safe(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->actingAs($user);

        for ($i = 0; $i < 3; $i++) {
            $this->postJson(route('post.bookmark', $post), [
                'saved' => false,
            ])
                ->assertOk()
                ->assertJsonPath('is_bookmarked', false);
        }

        $this->assertSame(0, $user->bookmarks()->count());
    }

    // Authentication and validation

    public function test_guest_cannot_save_post(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->postJson(route('post.bookmark', $post), [
            'saved' => true,
        ])->assertUnauthorized();
    }

    public function test_guest_cannot_access_saved_page(): void
    {
        $this->get(route('saved'))
            ->assertRedirect(route('login'));
    }

    public function test_saved_state_is_required(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->actingAs($user)
            ->postJson(route('post.bookmark', $post), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('saved');
    }

    public function test_invalid_saved_state_is_rejected(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->actingAs($user)
            ->postJson(route('post.bookmark', $post), [
                'saved' => 'invalid',
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('saved');
    }

    public function test_nonexistent_post_returns_not_found(): void
    {
        $user = User::factory()->create();

        $postId = Post::max('id') + 1;

        $this->actingAs($user)
            ->postJson(route('post.bookmark', $postId), [
                'saved' => true,
            ])
            ->assertNotFound();
    }

    // Bookmark ownership

    public function test_users_have_independent_bookmarks(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();

        $post = $this->createPost($first);

        $this->createBookmark($first, $post);

        $this->actingAs($second)
            ->postJson(route('post.bookmark', $post), [
                'saved' => true,
            ])
            ->assertOk();

        $this->assertSame(
            2,
            Bookmark::where('post_id', $post->id)->count()
        );

        $this->postJson(route('post.bookmark', $post), [
            'saved' => false,
        ])->assertOk();

        $this->assertDatabaseHas('bookmarks', [
            'user_id' => $first->id,
            'post_id' => $post->id,
        ]);

        $this->assertDatabaseMissing('bookmarks', [
            'user_id' => $second->id,
            'post_id' => $post->id,
        ]);
    }

    // Forum authorization

    public function test_public_forum_post_can_be_saved_by_outsider(): void
    {
        $owner = User::factory()->create();
        $user = User::factory()->create();

        $forum = $this->createForum($owner, 'public');
        $post = $this->createPost($owner, $forum);

        $this->actingAs($user)
            ->postJson(route('post.bookmark', $post), [
                'saved' => true,
            ])
            ->assertOk()
            ->assertJsonPath('is_bookmarked', true);
    }

    public function test_private_forum_member_can_save_post(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();

        $forum = $this->createForum($owner);

        $this->addMember($forum, $member);

        $post = $this->createPost($owner, $forum);

        $this->actingAs($member)
            ->postJson(route('post.bookmark', $post), [
                'saved' => true,
            ])
            ->assertOk()
            ->assertJsonPath('is_bookmarked', true);
    }

    public function test_private_forum_outsider_cannot_save_post(): void
    {
        $owner = User::factory()->create();
        $outsider = User::factory()->create();

        $forum = $this->createForum($owner);
        $post = $this->createPost($owner, $forum);

        $this->actingAs($outsider)
            ->postJson(route('post.bookmark', $post), [
                'saved' => true,
            ])
            ->assertForbidden();

        $this->assertDatabaseMissing('bookmarks', [
            'user_id' => $outsider->id,
            'post_id' => $post->id,
        ]);
    }

    public function test_removed_member_can_remove_own_bookmark(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();

        $forum = $this->createForum($owner);

        $membership = $this->addMember($forum, $member);

        $post = $this->createPost($owner, $forum);

        $this->createBookmark($member, $post);

        $membership->delete();

        $this->actingAs($member)
            ->postJson(route('post.bookmark', $post), [
                'saved' => false,
            ])
            ->assertOk()
            ->assertJsonPath('is_bookmarked', false);

        $this->assertDatabaseMissing('bookmarks', [
            'user_id' => $member->id,
            'post_id' => $post->id,
        ]);
    }

    // Saved page

    public function test_saved_page_only_displays_own_bookmarks(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();

        $first = $this->createPost($user);
        $second = $this->createPost($other);

        $first->update(['title' => 'My Saved Post']);
        $second->update(['title' => 'Other Saved Post']);

        $this->createBookmark($user, $first);
        $this->createBookmark($other, $second);

        $this->actingAs($user)
            ->get(route('saved'))
            ->assertOk()
            ->assertSee('My Saved Post')
            ->assertDontSee('Other Saved Post')
            ->assertViewHas('posts', function ($posts) {
                return $posts->total() === 1;
            });
    }

    public function test_saved_page_displays_empty_state(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get(route('saved'))
            ->assertOk()
            ->assertSee('No saved posts yet')
            ->assertViewHas('posts', function ($posts) {
                return $posts->total() === 0;
            });
    }

    public function test_saved_page_hides_inaccessible_private_posts(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();

        $forum = $this->createForum($owner);

        $membership = $this->addMember($forum, $member);

        $post = $this->createPost($owner, $forum);

        $this->createBookmark($member, $post);

        $membership->delete();

        $this->actingAs($member)
            ->get(route('saved'))
            ->assertOk()
            ->assertDontSee($post->title)
            ->assertViewHas('posts', function ($posts) {
                return $posts->total() === 0;
            });
    }

    public function test_saved_page_displays_forum_source(): void
    {
        $owner = User::factory()->create();
        $user = User::factory()->create();

        $forum = $this->createForum($owner, 'public');
        $post = $this->createPost($owner, $forum);

        $this->createBookmark($user, $post);

        $this->actingAs($user)
            ->get(route('saved'))
            ->assertOk()
            ->assertSee($forum->name)
            ->assertSee('Public Forum')
            ->assertSee(route('forum.show', $forum));
    }

    public function test_saved_page_marks_posts_as_bookmarked(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->createBookmark($user, $post);

        $this->actingAs($user)
            ->get(route('saved'))
            ->assertOk()
            ->assertSee('data-bookmarked="true"', false)
            ->assertViewHas('posts', function ($posts) {
                return (bool) $posts->first()->is_bookmarked;
            });
    }

    public function test_saved_posts_are_paginated(): void
    {
        $user = User::factory()->create();

        for ($i = 0; $i < 11; $i++) {
            $post = $this->createPost($user);

            $this->createBookmark($user, $post);
        }

        $this->actingAs($user)
            ->get(route('saved'))
            ->assertOk()
            ->assertViewHas('posts', function ($posts) {
                return $posts->total() === 11
                    && $posts->count() === 10
                    && $posts->lastPage() === 2;
            });
    }

    public function test_saved_posts_are_ordered_by_bookmark_time(): void
    {
        $user = User::factory()->create();

        $first = $this->createPost($user);
        $second = $this->createPost($user);

        $this->createBookmark($user, $first)
            ->forceFill([
                'created_at' => now()->subHour(),
            ])->save();

        $this->createBookmark($user, $second);

        $this->actingAs($user)
            ->get(route('saved'))
            ->assertOk()
            ->assertViewHas('posts', function ($posts) use ($second) {
                return $posts->first()->id === $second->id;
            });
    }

    // Data integrity

    public function test_bookmark_does_not_modify_post_timestamp(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $post->forceFill([
            'created_at' => now()->subHour(),
            'updated_at' => now()->subHour(),
        ])->save();

        $original = $post->fresh()->updated_at;

        $this->actingAs($user)
            ->postJson(route('post.bookmark', $post), [
                'saved' => true,
            ])->assertOk();

        $this->postJson(route('post.bookmark', $post), [
            'saved' => false,
        ])->assertOk();

        $this->assertTrue(
            $post->fresh()->updated_at->equalTo($original)
        );
    }

    public function test_deleting_post_removes_bookmarks(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $bookmark = $this->createBookmark($user, $post);

        $post->delete();

        $this->assertDatabaseMissing('bookmarks', [
            'id' => $bookmark->id,
        ]);
    }
}