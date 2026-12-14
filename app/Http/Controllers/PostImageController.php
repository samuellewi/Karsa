<?php

namespace App\Http\Controllers;

use App\Models\PostImage;
use App\Services\PostImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Client\ConnectionException;

class PostImageController extends Controller
{
    // Display an authorized post image
    public function show(
        Request $request,
        PostImage $image,
        PostImageService $storage
    ) {
        $post = $image->post()
            ->with('forum')
            ->firstOrFail();

        // Check community visibility
        if ($post->forum_id !== null) {

            $forum = $post->forum;

            abort_unless($forum, 404);

            if ($forum->visibility !== 'public') {

                $userId = $request->user()?->id;

                $hasAccess = $userId !== null && (
                    $forum->user_id == $userId ||
                    $forum->memberships()
                        ->where('user_id', $userId)
                        ->exists()
                );

                abort_unless($hasAccess, 403);
            }
        }

        // Only allow generated post image paths
        abort_unless(
            preg_match(
                '/^posts\/[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}\.(jpg|jpeg|png|webp)$/i',
                $image->image_path
            ),
            404
        );

        try {

            $response = $storage->getImage(
                $image->image_path
            );

        } catch (ConnectionException $exception) {

            Log::warning('Post image connection failed.', [
                'image_id' => $image->id,
            ]);

            abort(503, 'Image temporarily unavailable.');
        }

        if (!$response->successful()) {

            Log::warning('Unable to retrieve post image.', [
                'image_id' => $image->id,
                'status' => $response->status(),
            ]);

            abort(
                $response->status() === 404 ? 404 : 502
            );
        }

        // Only serve supported image formats
        $contentType = strtolower(trim(
            explode(';', $response->header('Content-Type') ?? '')[0]
        ));

        abort_unless(
            in_array($contentType, [
                'image/jpeg',
                'image/png',
                'image/webp',
            ], true),
            415
        );

        return response($response->body(), 200, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'inline',
            'Cache-Control' => 'private, no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }
}