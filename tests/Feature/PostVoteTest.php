<?php

namespace Tests\Feature;

use App\Models\Forum;
use App\Models\ForumMember;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class PostVoteTest extends TestCase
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
            'title' => 'Voting Test Post',
            'category' => 'discussion',
            'content' => 'Post content for voting tests.',
        ]);
    }

    private function createForum(
        User $owner,
        string $visibility = 'private'
    ): Forum {
        $forum = Forum::create([
            'user_id' => $owner->id,
            'name' => 'Voting Test Forum',
            'description' => 'Forum for voting tests.',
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

    private function vote(
        User $user,
        Post $post,
        int $value,
        int $expectedScore
    ): void {
        $this->actingAs($user)
            ->postJson(route('post.vote', $post), [
                'vote' => $value,
            ])
            ->assertOk()
            ->assertJson([
                'post_id' => $post->id,
                'user_vote' => $value,
                'vote_score' => $expectedScore,
            ]);

        if ($value === 0) {
            $this->assertDatabaseMissing('post_votes', [
                'post_id' => $post->id,
                'user_id' => $user->id,
            ]);
        } else {
            $this->assertDatabaseHas('post_votes', [
                'post_id' => $post->id,
                'user_id' => $user->id,
                'vote' => $value,
            ]);
        }
    }

    // Voting functionality

    public function test_user_can_upvote(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->vote($user, $post, 1, 1);
    }

    public function test_user_can_downvote(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->vote($user, $post, -1, -1);
    }

    public function test_user_can_remove_upvote(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->vote($user, $post, 1, 1);
        $this->vote($user, $post, 0, 0);
    }

    public function test_user_can_remove_downvote(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->vote($user, $post, -1, -1);
        $this->vote($user, $post, 0, 0);
    }

    public function test_user_can_switch_upvote_to_downvote(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->vote($user, $post, 1, 1);
        $this->vote($user, $post, -1, -1);

        $this->assertSame(1, $post->votes()->count());
    }

    public function test_user_can_switch_downvote_to_upvote(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->vote($user, $post, -1, -1);
        $this->vote($user, $post, 1, 1);

        $this->assertSame(1, $post->votes()->count());
    }

    public function test_repeated_requests_do_not_create_duplicates(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->vote($user, $post, 1, 1);
        $this->vote($user, $post, 1, 1);
        $this->vote($user, $post, 1, 1);

        $this->assertSame(1, $post->votes()->count());
    }

    public function test_score_aggregates_multiple_users(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();
        $third = User::factory()->create();

        $post = $this->createPost($first);

        $this->vote($first, $post, 1, 1);
        $this->vote($second, $post, 1, 2);
        $this->vote($third, $post, -1, 1);

        $this->assertSame(3, $post->votes()->count());
    }

    // Authorization and validation

    public function test_guest_cannot_vote(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->postJson(route('post.vote', $post), [
            'vote' => 1,
        ])->assertUnauthorized();

        $this->assertSame(0, $post->votes()->count());
    }

    public function test_invalid_vote_values_are_rejected(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        foreach ([2, -2, 100, 0.5, 'invalid', []] as $value) {
            $this->actingAs($user)
                ->postJson(route('post.vote', $post), [
                    'vote' => $value,
                ])
                ->assertUnprocessable()
                ->assertJsonValidationErrors('vote');
        }

        $this->assertSame(0, $post->votes()->count());
    }

    public function test_missing_vote_value_is_rejected(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->actingAs($user)
            ->postJson(route('post.vote', $post), [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('vote');

        $this->assertSame(0, $post->votes()->count());
    }

    public function test_private_forum_member_can_vote(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();

        $forum = $this->createForum($owner);
        $this->addMember($forum, $member);

        $post = $this->createPost($owner, $forum);

        $this->vote($member, $post, 1, 1);
    }

    public function test_private_forum_non_member_cannot_vote(): void
    {
        $owner = User::factory()->create();
        $outsider = User::factory()->create();

        $forum = $this->createForum($owner);
        $post = $this->createPost($owner, $forum);

        $this->actingAs($outsider)
            ->postJson(route('post.vote', $post), [
                'vote' => 1,
            ])
            ->assertForbidden();

        $this->assertSame(0, $post->votes()->count());
    }

    public function test_removed_private_member_cannot_vote(): void
    {
        $owner = User::factory()->create();
        $member = User::factory()->create();

        $forum = $this->createForum($owner);
        $membership = $this->addMember($forum, $member);

        $post = $this->createPost($owner, $forum);

        $this->vote($member, $post, 1, 1);

        $membership->delete();

        $this->actingAs($member)
            ->postJson(route('post.vote', $post), [
                'vote' => -1,
            ])
            ->assertForbidden();

        $this->assertDatabaseHas('post_votes', [
            'post_id' => $post->id,
            'user_id' => $member->id,
            'vote' => 1,
        ]);
    }

    public function test_public_forum_non_member_can_vote(): void
    {
        $owner = User::factory()->create();
        $outsider = User::factory()->create();

        $forum = $this->createForum($owner, 'public');
        $post = $this->createPost($owner, $forum);

        $this->vote($outsider, $post, 1, 1);
    }

    // Data integrity

    public function test_voting_does_not_modify_post_timestamp(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $timestamp = now()->subHour()->startOfSecond();

        $post->forceFill([
            'created_at' => $timestamp,
            'updated_at' => $timestamp,
        ])->save();

        $originalTimestamp = $post->fresh()->updated_at;

        $this->vote($user, $post, 1, 1);
        $this->vote($user, $post, -1, -1);
        $this->vote($user, $post, 0, 0);

        $this->assertTrue(
            $post->fresh()->updated_at->equalTo(
                $originalTimestamp
            )
        );
    }

    public function test_removing_vote_does_not_affect_other_users(): void
    {
        $first = User::factory()->create();
        $second = User::factory()->create();

        $post = $this->createPost($first);

        $this->vote($first, $post, 1, 1);
        $this->vote($second, $post, 1, 2);
        $this->vote($first, $post, 0, 1);

        $this->assertDatabaseHas('post_votes', [
            'post_id' => $post->id,
            'user_id' => $second->id,
            'vote' => 1,
        ]);

        $this->assertSame(1, $post->votes()->count());
    }

    // Voting state integration

    public function test_current_user_vote_is_loaded_in_home(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->vote($user, $post, 1, 1);

        $this->get(route('home'))
            ->assertOk()
            ->assertViewHas('posts', function ($posts) use ($post) {
                $item = $posts->getCollection()->firstWhere(
                    'id',
                    $post->id
                );

                return $item !== null
                    && (int) $item->user_vote === 1
                    && (int) $item->vote_score === 1;
            });
    }

    public function test_current_user_vote_is_loaded_in_forum(): void
    {
        $user = User::factory()->create();

        $forum = $this->createForum($user);
        $post = $this->createPost($user, $forum);

        $this->vote($user, $post, -1, -1);

        $this->get(route('forum.show', [
            'forum' => $forum,
            'tab' => 'posts',
        ]))
            ->assertOk()
            ->assertViewHas('posts', function ($posts) use ($post) {
                $item = $posts->getCollection()->firstWhere(
                    'id',
                    $post->id
                );

                return $item !== null
                    && (int) $item->user_vote === -1
                    && (int) $item->vote_score === -1;
            });
    }

    public function test_current_user_vote_is_loaded_in_post_detail(): void
    {
        $user = User::factory()->create();
        $post = $this->createPost($user);

        $this->vote($user, $post, 1, 1);

        $this->get(route('post.show', $post))
            ->assertOk()
            ->assertViewHas('post', function ($item) use ($post) {
                return $item->id === $post->id
                    && (int) $item->user_vote === 1
                    && (int) $item->vote_score === 1;
            });
    }
}