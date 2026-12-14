<?php

namespace Tests\Feature;

use App\Models\Forum;
use App\Models\ForumMember;
use App\Models\Post;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class PostUpdateTest extends TestCase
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
        $post = Post::create([
            'user_id' => $author->id,
            'forum_id' => $forum?->id,
            'title' => 'Original Title',
            'category' => 'discussion',
            'content' => 'Original post content.',
        ]);

        // Use an older timestamp for edited indicator testing
        $post->forceFill([
            'created_at' => now()->subHour(),
            'updated_at' => now()->subHour(),
        ])->save();

        return $post->refresh();
    }

    private function createForum(
        User $owner,
        string $visibility = 'private'
    ): Forum {
        $forum = Forum::create([
            'user_id' => $owner->id,
            'name' => 'Post Update Testing',
            'description' => 'Forum for update testing.',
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

    private function postData(Post $post): array
    {
        return [
            'title' => $post->title,
            'category' => $post->category,
            'content' => $post->content,
            'tags' => $post->tags()
                ->pluck('tags.name')
                ->all(),
        ];
    }

    public function test_author_can_access_edit_page(): void
    {
        $author = User::factory()->create();
        $post = $this->createPost($author);

        $this->actingAs($author)
            ->get(route('post.edit', $post))
            ->assertOk()
            ->assertViewIs('page.edit-post')
            ->assertSee($post->title)
            ->assertSee($post->content);
    }

    public function test_author_can_update_post_fields(): void
    {
        $author = User::factory()->create();
        $post = $this->createPost($author);

        $this->actingAs($author)
            ->put(route('post.update', $post), [
                'title' => 'Updated Title',
                'category' => 'question',
                'content' => 'Updated post content.',
            ])
            ->assertRedirect(route('post.show', $post))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'user_id' => $author->id,
            'title' => 'Updated Title',
            'category' => 'question',
            'content' => 'Updated post content.',
        ]);

        $this->assertTrue(
            $post->fresh()->updated_at->gt($post->created_at)
        );

        $this->get(route('post.show', $post))
            ->assertOk()
            ->assertSee('(edited');
    }

    public function test_author_can_remove_all_post_content(): void
    {
        $author = User::factory()->create();
        $post = $this->createPost($author);

        $data = $this->postData($post);
        $data['content'] = '';

        $this->actingAs($author)
            ->put(route('post.update', $post), $data)
            ->assertRedirect(route('post.show', $post))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'content' => '',
        ]);

        $this->assertTrue(
            $post->fresh()->updated_at->gt($post->created_at)
        );

        $this->get(route('post.show', $post))
            ->assertOk()
            ->assertSee($post->title)
            ->assertSee('(edited')
            ->assertDontSee('Original post content.')
            ->assertDontSee(
                'id="post-content-' . $post->id . '"',
                false
            );
    }

    public function test_author_can_add_content_to_empty_post(): void
    {
        $author = User::factory()->create();
        $post = $this->createPost($author);

        $post->update([
            'content' => '',
        ]);

        $data = $this->postData($post);
        $data['content'] = 'Newly added post content.';

        $this->actingAs($author)
            ->put(route('post.update', $post), $data)
            ->assertRedirect(route('post.show', $post))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'content' => 'Newly added post content.',
        ]);

        $this->get(route('post.show', $post))
            ->assertOk()
            ->assertSee('Newly added post content.');
    }

    public function test_author_can_update_tags(): void
    {
        $author = User::factory()->create();
        $post = $this->createPost($author);

        $oldTag = Tag::firstOrCreate([
            'name' => 'oldtag',
        ]);

        $post->tags()->attach($oldTag->id);

        $data = $this->postData($post);
        $data['tags'] = ['Laravel', '#PostgreSQL'];

        $this->actingAs($author)
            ->put(route('post.update', $post), $data)
            ->assertRedirect(route('post.show', $post));

        $this->assertEqualsCanonicalizing(
            ['laravel', 'postgresql'],
            $post->tags()->pluck('tags.name')->all()
        );
    }

    public function test_author_can_remove_all_tags(): void
    {
        $author = User::factory()->create();
        $post = $this->createPost($author);

        $tag = Tag::firstOrCreate([
            'name' => 'testing',
        ]);

        $post->tags()->attach($tag->id);

        $data = $this->postData($post);

        unset($data['tags']);

        $this->actingAs($author)
            ->put(route('post.update', $post), $data)
            ->assertRedirect(route('post.show', $post));

        $this->assertSame(0, $post->tags()->count());
    }

    public function test_unchanged_post_keeps_original_timestamp(): void
    {
        $author = User::factory()->create();
        $post = $this->createPost($author);

        $originalTimestamp = $post->updated_at->copy();

        $this->actingAs($author)
            ->put(
                route('post.update', $post),
                $this->postData($post)
            )
            ->assertRedirect(route('post.show', $post))
            ->assertSessionHas(
                'success',
                'No changes were made.'
            );

        $this->assertTrue(
            $post->fresh()->updated_at->equalTo(
                $originalTimestamp
            )
        );

        $this->get(route('post.show', $post))
            ->assertOk()
            ->assertDontSee('(edited');
    }

    public function test_tag_only_update_changes_timestamp(): void
    {
        $author = User::factory()->create();
        $post = $this->createPost($author);

        $originalTimestamp = $post->updated_at->copy();

        $data = $this->postData($post);
        $data['tags'] = ['newtag'];

        $this->actingAs($author)
            ->put(route('post.update', $post), $data)
            ->assertRedirect(route('post.show', $post));

        $this->assertTrue(
            $post->fresh()->updated_at->gt(
                $originalTimestamp
            )
        );
    }

    public function test_published_images_cannot_be_modified(): void
    {
        $author = User::factory()->create();
        $post = $this->createPost($author);

        $image = $post->images()->create([
            'image_path' =>
                'posts/12345678-1234-1234-1234-123456789abc.jpg',
        ]);

        $data = $this->postData($post);

        $data['images'] = [
            UploadedFile::fake()->image('replacement.jpg'),
        ];

        $data['removed_images'] = [$image->id];

        $this->actingAs($author)
            ->from(route('post.edit', $post))
            ->put(route('post.update', $post), $data)
            ->assertRedirect(route('post.edit', $post))
            ->assertSessionHasErrors([
                'images',
                'removed_images',
            ]);

        $this->assertDatabaseHas('post_images', [
            'id' => $image->id,
            'post_id' => $post->id,
            'image_path' => $image->image_path,
        ]);

        $this->assertSame(1, $post->images()->count());

        Http::assertNothingSent();
    }

    public function test_other_user_cannot_edit_post(): void
    {
        $author = User::factory()->create();
        $otherUser = User::factory()->create();

        $post = $this->createPost($author);

        $this->actingAs($otherUser)
            ->get(route('post.edit', $post))
            ->assertForbidden();

        $data = $this->postData($post);
        $data['title'] = 'Unauthorized Update';

        $this->put(route('post.update', $post), $data)
            ->assertForbidden();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Original Title',
        ]);
    }

    public function test_owner_and_moderator_cannot_edit_member_post(): void
    {
        $owner = User::factory()->create();
        $moderator = User::factory()->create();
        $member = User::factory()->create();

        $forum = $this->createForum($owner);

        $this->addMember($forum, $moderator, 'moderator');
        $this->addMember($forum, $member);

        $post = $this->createPost($member, $forum);

        $data = $this->postData($post);
        $data['title'] = 'Unauthorized Edit';

        foreach ([$owner, $moderator] as $user) {
            $this->actingAs($user)
                ->get(route('post.edit', $post))
                ->assertForbidden();

            $this->put(route('post.update', $post), $data)
                ->assertForbidden();
        }

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Original Title',
        ]);
    }

    public function test_removed_member_cannot_edit_private_post(): void
    {
        $owner = User::factory()->create();
        $author = User::factory()->create();

        $forum = $this->createForum($owner);

        $membership = $this->addMember($forum, $author);

        $post = $this->createPost($author, $forum);

        $membership->delete();

        $data = $this->postData($post);
        $data['title'] = 'Unauthorized Edit';

        $this->actingAs($author)
            ->get(route('post.edit', $post))
            ->assertForbidden();

        $this->put(route('post.update', $post), $data)
            ->assertForbidden();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'title' => 'Original Title',
        ]);
    }
}