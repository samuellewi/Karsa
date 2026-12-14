<?php

namespace Tests\Unit;

use App\Support\MarkdownRenderer;
use PHPUnit\Framework\TestCase;

class MarkdownRendererTest extends TestCase
{
    public function test_empty_content_returns_empty_string(): void
    {
        foreach ([null, '', '   '] as $content) {
            $this->assertSame(
                '',
                MarkdownRenderer::render($content)
            );
        }
    }

    public function test_basic_markdown_formatting_is_rendered(): void
    {
        $html = MarkdownRenderer::render(
            '**Bold** *Italic* ~~Deleted~~'
        );

        $this->assertStringContainsString(
            '<strong>Bold</strong>',
            $html
        );

        $this->assertStringContainsString(
            '<em>Italic</em>',
            $html
        );

        $this->assertStringContainsString(
            '<del>Deleted</del>',
            $html
        );
    }

    public function test_code_block_preserves_language(): void
    {
        $html = MarkdownRenderer::render(
            "```php\n echo 'Hello';\n```"
        );

        $this->assertStringContainsString(
            '<pre><code class="language-php">',
            $html
        );

        $this->assertStringContainsString(
            "echo 'Hello';",
            html_entity_decode($html)
        );
    }

    public function test_raw_script_is_escaped(): void
    {
        $html = MarkdownRenderer::render(
            '<script>alert(1)</script>'
        );

        $this->assertStringNotContainsString(
            '<script>',
            $html
        );

        $this->assertStringContainsString(
            '&lt;script&gt;',
            $html
        );
    }

    public function test_raw_html_image_is_escaped(): void
    {
        $html = MarkdownRenderer::render(
            '<img src="invalid" onerror="alert(1)">'
        );

        $this->assertStringNotContainsString(
            '<img',
            $html
        );
    }

    public function test_unsafe_javascript_link_is_blocked(): void
    {
        $html = MarkdownRenderer::render(
            '[Click me](javascript:alert(1))'
        );

        $this->assertStringNotContainsString(
            'href="javascript:',
            $html
        );
    }

    public function test_safe_https_link_is_allowed(): void
    {
        $html = MarkdownRenderer::render(
            '[Laravel](https://laravel.com)'
        );

        $this->assertStringContainsString(
            'href="https://laravel.com"',
            $html
        );
    }

    public function test_external_markdown_image_is_blocked(): void
    {
        $html = MarkdownRenderer::render(
            '![Image](https://example.com/image.png)'
        );

        $this->assertStringNotContainsString(
            '<img',
            $html
        );

        $this->assertStringContainsString(
            '[Use the image attachment feature instead]',
            $html
        );
    }

    public function test_code_block_does_not_execute_html(): void
    {
        $html = MarkdownRenderer::render(
            "```html\n<script>alert(1)</script>\n```"
        );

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