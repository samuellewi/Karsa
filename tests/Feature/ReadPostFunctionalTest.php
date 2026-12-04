<?php

namespace Tests\Feature;

use App\Models\Forum;
use App\Models\Post;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ReadPostFunctionalTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();

        // Isolate existing local testing posts.
        DB::table('posts')->delete();
    }

    private function createPost(
        User $user,
        array $attributes = []
    ): Post {
        return Post::create(array_merge([
            'user_id' => $user->id,
            'forum_id' => null,
            'title' => 'Test Post',
            'category' => 'discussion',
            'content' => 'This is a test post.',
        ], $attributes));
    }

    public function test_home_feed_is_accessible(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertViewIs('page.home')
            ->assertViewHas('posts');
    }

    public function test_home_feed_only_displays_general_posts(): void
    {
        $user = User::factory()->create();

        $generalPost = $this->createPost($user, [
            'title' => 'General Post Test',
        ]);

        foreach (['public', 'private'] as $visibility) {
            $forum = Forum::create([
                'user_id' => $user->id,
                'name' => ucfirst($visibility) . ' Forum Test',
                'description' => 'Forum testing description.',
                'category' => 'technology',
                'icon' => 'code',
                'visibility' => $visibility,
            ]);

            $this->createPost($user, [
                'forum_id' => $forum->id,
                'title' => ucfirst($visibility) . ' Forum Post Test',
            ]);
        }

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee($generalPost->title)
            ->assertDontSee('Public Forum Post Test')
            ->assertDontSee('Private Forum Post Test')
            ->assertViewHas('posts', function ($posts) use ($generalPost) {
                return $posts->total() === 1
                    && $posts->first()->id === $generalPost->id;
            });
    }

    public function test_posts_are_sorted_from_newest_to_oldest(): void
    {
        $user = User::factory()->create();

        $oldest = $this->createPost($user, [
            'title' => 'Oldest Post Test',
        ]);

        $oldest->forceFill([
            'created_at' => now()->subDays(2),
        ])->save();

        $timestamp = now()->subDay();

        $newer = $this->createPost($user, [
            'title' => 'Newer Post Test',
        ]);

        $newer->forceFill([
            'created_at' => $timestamp,
        ])->save();

        $newest = $this->createPost($user, [
            'title' => 'Newest Post Test',
        ]);

        $newest->forceFill([
            'created_at' => $timestamp,
        ])->save();

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertViewHas('posts', function ($posts) use (
                $oldest,
                $newer,
                $newest
            ) {
                return $posts->pluck('id')->all() === [
                    $newest->id,
                    $newer->id,
                    $oldest->id,
                ];
            });
    }

    public function test_home_feed_paginates_posts(): void
    {
        $user = User::factory()->create();

        for ($i = 1; $i <= 13; $i++) {
            $this->createPost($user, [
                'title' => 'Pagination Test Post ' . $i,
            ]);
        }

        $pageOne = $this->get(route('home'));

        $pageOne->assertOk()
            ->assertViewHas('posts', function ($posts) {
                return $posts->total() === 13
                    && $posts->perPage() === 10
                    && $posts->count() === 10
                    && $posts->currentPage() === 1
                    && $posts->lastPage() === 2;
            });

        $pageTwo = $this->get(route('home', ['page' => 2]));

        $pageTwo->assertOk()
            ->assertViewHas('posts', function ($posts) {
                return $posts->total() === 13
                    && $posts->count() === 3
                    && $posts->currentPage() === 2
                    && !$posts->hasMorePages();
            });

        $pageOneIds = $pageOne->viewData('posts')->pluck('id');
        $pageTwoIds = $pageTwo->viewData('posts')->pluck('id');

        $this->assertTrue(
            $pageOneIds->intersect($pageTwoIds)->isEmpty()
        );

        $this->assertCount(
            13,
            $pageOneIds->merge($pageTwoIds)->unique()
        );
    }

    public function test_empty_state_is_displayed_when_no_posts_exist(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('No posts yet')
            ->assertSee('Be the first to start a discussion')
            ->assertViewHas('posts', function ($posts) {
                return $posts->total() === 0
                    && $posts->isEmpty()
                    && !$posts->hasPages();
            });
    }
}
