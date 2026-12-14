<?php

namespace App\Support;

use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\Extension\CommonMark\Node\Inline\Image;
use League\CommonMark\MarkdownConverter;
use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;

class MarkdownRenderer
{
    private static ?MarkdownConverter $converter = null;

    public static function render(?string $content): string
    {
        if (blank($content)) {
            return '';
        }

        if (self::$converter === null) {
            $environment = new Environment([
                'html_input' => 'escape',
                'allow_unsafe_links' => false,
                'max_nesting_level' => 20,
                'max_delimiters_per_line' => 500,

                'renderer' => [
                    'soft_break' => "<br>\n",
                ],
            ]);

            $environment->addExtension(
                new CommonMarkCoreExtension()
            );

            $environment->addExtension(
                new GithubFlavoredMarkdownExtension()
            );

            $environment->addRenderer(
                Image::class,
                new class implements NodeRendererInterface {
                    public function render(
                        Node $node,
                        ChildNodeRendererInterface $childRenderer
                    ): string {
                        return '[Use the image attachment feature instead]';
                    }
                },
                100
            );

            self::$converter = new MarkdownConverter(
                $environment
            );
        }

        return self::$converter
            ->convert($content)
            ->getContent();
    }
}