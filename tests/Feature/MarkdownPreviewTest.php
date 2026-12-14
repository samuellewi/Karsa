<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Support\MarkdownRenderer;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class MarkdownPreviewTest extends TestCase
{
    use DatabaseTransactions;

    public function test_authenticated_user_can_preview_markdown(): void
    {
        $user = User::factory()->create();

        $content = '**Hello Karsa**';

        $this->actingAs($user)
            ->postJson(route('markdown.preview'), [
                'content' => $content,
            ])
            ->assertOk()
            ->assertJson([
                'html' => MarkdownRenderer::render($content),
            ]);
    }

    public function test_guest_cannot_preview_markdown(): void
    {
        $this->postJson(route('markdown.preview'), [
            'content' => '**Hello**',
        ])->assertUnauthorized();
    }

    public function test_empty_content_can_be_previewed(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('markdown.preview'), [
                'content' => '',
            ])
            ->assertOk()
            ->assertJson([
                'html' => '',
            ]);
    }

    public function test_preview_rejects_content_over_limit(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('markdown.preview'), [
                'content' => str_repeat('A', 10001),
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('content');
    }

    public function test_preview_rejects_invalid_content_type(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->postJson(route('markdown.preview'), [
                'content' => ['Invalid content'],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('content');
    }

    public function test_preview_does_not_create_post_or_send_external_request(): void
    {
        $user = User::factory()->create();

        Http::fake();

        $before = Post::count();

        $this->actingAs($user)
            ->postJson(route('markdown.preview'), [
                'content' => '**Preview only**',
            ])
            ->assertOk();

        $this->assertSame(
            $before,
            Post::count()
        );

        Http::assertNothingSent();
    }

    public function test_preview_escapes_raw_script(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)
            ->postJson(route('markdown.preview'), [
                'content' => '<script>alert(1)</script>',
            ])
            ->assertOk();

        $html = $response->json('html');

        $this->assertStringNotContainsString(
            '<script>',
            $html
        );

        $this->assertStringContainsString(
            '&lt;script&gt;',
            $html
        );
    }
}