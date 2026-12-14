<?php

namespace Tests\Feature;

use App\Models\Comment;
use App\Models\Forum;
use App\Models\ForumMember;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class CommentTest extends TestCase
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
            'title' => 'Comment Testing Post',
            'category' => 'discussion',
            'content' => 'Post for comment testing.',
        ]);
    }

    private function createForum(
        User $owner,
        string $visibility = 'private'
    ): Forum {
        $forum = Forum::create([
            'user_id' => $owner->id,
            'name' => 'Comment Testing Forum',
            'description' => 'Forum for comment testing.',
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

    private function createComment(
        Post $post,
        User $user,
        ?Comment $parent = null,
        string $content = 'Test comment'
    ): Comment {
        return $post->comments()->create([
            'user_id' => $user->id,
            'parent_id' => $parent?->id,
            'content' => $content,
        ]);
    }

    // Comment creation

    public function test_user_can_create_comment(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->actingAs($user)
            ->postJson(route('comments.store', $post), [
                'content' => 'Hello Karsa!',
            ])
            ->assertCreated()
            ->assertJsonPath('comments_count', 1)
            ->assertJsonPath(
                'comment.content',
                'Hello Karsa!'
            );

        $this->assertDatabaseHas('comments', [
            'post_id' => $post->id,
            'user_id' => $user->id,
            'content' => 'Hello Karsa!',
            'parent_id' => null,
        ]);
    }

    public function test_guest_cannot_create_comment(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->postJson(route('comments.store', $post), [
            'content' => 'Guest comment',
        ])->assertUnauthorized();

        $this->assertSame(0, $post->comments()->count());
    }

    public function test_empty_comment_is_rejected(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        foreach (['', '   ', null] as $content) {
            $this->actingAs($user)
                ->postJson(route('comments.store', $post), [
                    'content' => $content,
                ])
                ->assertUnprocessable()
                ->assertJsonValidationErrors('content');
        }
    }

    public function test_comment_over_limit_is_rejected(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->actingAs($user)
            ->postJson(route('comments.store', $post), [
                'content' => str_repeat('A', 2001),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('content');
    }

    public function test_invalid_content_type_is_rejected(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->actingAs($user)
            ->postJson(route('comments.store', $post), [
                'content' => ['invalid'],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('content');
    }

    // Replies

    public function test_user_can_reply_to_comment(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);
        $root = $this->createComment($post, $user);

        $this->actingAs($user)
            ->postJson(route('comments.store', $post), [
                'content' => 'First reply',
                'parent_id' => $root->id,
            ])
            ->assertCreated()
            ->assertJsonPath('comments_count', 2)
            ->assertJsonPath('comment.parent_id', $root->id);
    }

    public function test_user_can_create_nested_reply(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $root = $this->createComment($post, $user);
        $reply = $this->createComment($post, $user, $root);

        $this->actingAs($user)
            ->postJson(route('comments.store', $post), [
                'content' => 'Nested reply',
                'parent_id' => $reply->id,
            ])
            ->assertCreated()
            ->assertJsonPath('comments_count', 3)
            ->assertJsonPath('comment.parent_id', $reply->id);
    }

    public function test_level_two_reply_remains_at_same_depth(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $root = $this->createComment($post, $user);
        $reply = $this->createComment($post, $user, $root);
        $nested = $this->createComment($post, $user, $reply);

        $this->actingAs($user)
            ->postJson(route('comments.store', $post), [
                'content' => 'Continuous reply',
                'parent_id' => $nested->id,
            ])
            ->assertCreated()
            ->assertJsonPath('comments_count', 4)
            ->assertJsonPath('comment.parent_id', $reply->id);
    }

    public function test_cross_post_reply_is_rejected(): void
    {
        $user = User::factory()->create();

        $firstPost = $this->createPost($user);
        $secondPost = $this->createPost($user);

        $parent = $this->createComment($firstPost, $user);

        $this->actingAs($user)
            ->postJson(route('comments.store', $secondPost), [
                'content' => 'Invalid reply',
                'parent_id' => $parent->id,
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('parent_id');

        $this->assertSame(
            0,
            $secondPost->comments()->count()
        );
    }

    // Editing

    public function test_author_can_edit_comment(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);
        $comment = $this->createComment($post, $user);

        $comment->forceFill([
            'created_at' => now()->subHour(),
            'updated_at' => now()->subHour(),
        ])->save();

        $this->actingAs($user)
            ->putJson(route('comments.update', $comment), [
                'content' => 'Updated comment',
            ])
            ->assertOk()
            ->assertJsonPath('is_edited', true)
            ->assertJsonPath(
                'comment.content',
                'Updated comment'
            );
    }

    public function test_other_user_cannot_edit_comment(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();

        $post = $this->createPost($author);
        $comment = $this->createComment($post, $author);

        $this->actingAs($other)
            ->putJson(route('comments.update', $comment), [
                'content' => 'Unauthorized edit',
            ])
            ->assertForbidden();

        $this->assertSame(
            'Test comment',
            $comment->fresh()->content
        );
    }

    // Deletion

    public function test_author_can_delete_comment(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);
        $comment = $this->createComment($post, $user);

        $this->actingAs($user)
            ->deleteJson(route('comments.destroy', $comment))
            ->assertOk()
            ->assertJsonPath('comments_count', 0);

        $this->assertDatabaseMissing('comments', [
            'id' => $comment->id,
        ]);
    }

    public function test_other_user_cannot_delete_comment(): void
    {
        $author = User::factory()->create();
        $other = User::factory()->create();

        $post = $this->createPost($author);
        $comment = $this->createComment($post, $author);

        $this->actingAs($other)
            ->deleteJson(route('comments.destroy', $comment))
            ->assertForbidden();

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
        ]);
    }

    public function test_deleting_parent_removes_descendants(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $root = $this->createComment($post, $user);
        $reply = $this->createComment($post, $user, $root);
        $nested = $this->createComment($post, $user, $reply);

        $this->actingAs($user)
            ->deleteJson(route('comments.destroy', $root))
            ->assertOk()
            ->assertJsonPath('comments_count', 0);

        foreach ([$root, $reply, $nested] as $comment) {
            $this->assertDatabaseMissing('comments', [
                'id' => $comment->id,
            ]);
        }
    }

    public function test_deleting_nested_reply_preserves_siblings(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $root = $this->createComment($post, $user);
        $reply = $this->createComment($post, $user, $root);

        $first = $this->createComment($post, $user, $reply);
        $second = $this->createComment($post, $user, $reply);

        $this->actingAs($user)
            ->deleteJson(route('comments.destroy', $first))
            ->assertOk()
            ->assertJsonPath('comments_count', 3);

        $this->assertDatabaseHas('comments', [
            'id' => $second->id,
        ]);
    }

    // Forum authorization

    public function test_private_forum_member_can_comment(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();

        $forum = $this->createForum($owner);
        $this->addMember($forum, $member);

        $post = $this->createPost($owner, $forum);

        $this->actingAs($member)
            ->postJson(route('comments.store', $post), [
                'content' => 'Private forum comment',
            ])
            ->assertCreated();
    }

    public function test_private_forum_outsider_cannot_access_comments(): void
    {
        $owner = User::factory()->create();
        $outsider = User::factory()->create();

        $forum = $this->createForum($owner);
        $post = $this->createPost($owner, $forum);

        $this->actingAs($outsider)
            ->getJson(route('comments.index', $post))
            ->assertForbidden();

        $this->postJson(route('comments.store', $post), [
            'content' => 'Unauthorized comment',
        ])->assertForbidden();
    }

    public function test_removed_member_cannot_manage_comment(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();

        $forum = $this->createForum($owner);
        $membership = $this->addMember($forum, $member);

        $post = $this->createPost($owner, $forum);
        $comment = $this->createComment($post, $member);

        $membership->delete();

        $this->actingAs($member)
            ->putJson(route('comments.update', $comment), [
                'content' => 'Unauthorized update',
            ])
            ->assertForbidden();

        $this->deleteJson(
            route('comments.destroy', $comment)
        )->assertForbidden();
    }

    public function test_forum_moderator_can_delete_comment(): void
    {
        $owner = User::factory()->create();
        $moderator = User::factory()->create();

        $forum = $this->createForum($owner);
        $this->addMember($forum, $moderator, 'moderator');

        $post = $this->createPost($owner, $forum);
        $comment = $this->createComment($post, $owner);

        $this->actingAs($moderator)
            ->deleteJson(route('comments.destroy', $comment))
            ->assertOk();

        $this->assertDatabaseMissing('comments', [
            'id' => $comment->id,
        ]);
    }

    public function test_guest_can_read_public_comments(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->createComment($post, $user);

        $this->getJson(route('comments.index', $post))
            ->assertOk()
            ->assertJsonPath('comments_count', 1);
    }

    // Pagination

    public function test_root_comments_are_paginated(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        for ($i = 0; $i < 11; $i++) {
            $this->createComment($post, $user);
        }

        $response = $this->getJson(
            route('comments.index', $post)
        )
            ->assertOk()
            ->assertJsonPath('comments_count', 11)
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        $this->assertSame(
            10,
            substr_count(
                $response->json('html'),
                'data-comment-item'
            )
        );
    }

    public function test_invalid_page_returns_last_valid_page(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->createComment($post, $user);

        $this->getJson(route('comments.index', [
            'post' => $post,
            'comments_page' => 99,
        ]))
            ->assertOk()
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);
    }

    // Markdown and data integrity

    public function test_comment_supports_markdown(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $response = $this->actingAs($user)
            ->postJson(route('comments.store', $post), [
                'content' => '**Hello Karsa**',
            ])
            ->assertCreated();

        $this->assertStringContainsString(
            '<strong>Hello Karsa</strong>',
            $response->json('html')
        );
    }

    public function test_comment_escapes_raw_script(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $response = $this->actingAs($user)
            ->postJson(route('comments.store', $post), [
                'content' => '<script>alert(1)</script>',
            ])
            ->assertCreated();

        $this->assertStringNotContainsString(
            '<script>',
            $response->json('html')
        );

        $this->assertStringContainsString(
            '&lt;script&gt;',
            $response->json('html')
        );
    }

    public function test_comments_do_not_modify_post_timestamp(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $post->forceFill([
            'created_at' => now()->subHour(),
            'updated_at' => now()->subHour(),
        ])->save();

        $original = $post->fresh()->updated_at;

        $response = $this->actingAs($user)
            ->postJson(route('comments.store', $post), [
                'content' => 'Testing timestamp',
            ])->assertCreated();

        $comment = Comment::findOrFail(
            $response->json('comment.id')
        );

        $this->putJson(route('comments.update', $comment), [
            'content' => 'Updated timestamp test',
        ])->assertOk();

        $this->deleteJson(
            route('comments.destroy', $comment)
        )->assertOk();

        $this->assertTrue(
            $post->fresh()->updated_at->equalTo($original)
        );
    }
}