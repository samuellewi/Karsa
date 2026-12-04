<?php

namespace App\Http\Controllers;

use App\Models\Forum;
use App\Models\Post;
use App\Models\Tag;
use App\Services\SupabaseStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class ForumPostController extends Controller
{
    // Check forum membership
    private function canCreatePost(Forum $forum, int $userId): bool
    {
        return $forum->user_id == $userId ||
            $forum->memberships()
                ->where('user_id', $userId)
                ->exists();
    }

    // Display create forum post form
    public function create(Request $request, Forum $forum)
    {
        abort_unless(
            $this->canCreatePost($forum, $request->user()->id),
            403
        );

        return view('page.create-forum-post', compact('forum'));
    }

    // Store forum post
    public function store(
        Request $request,
        Forum $forum,
        SupabaseStorageService $storage
    ) {
        $userId = $request->user()->id;

        // Check membership permission
        abort_unless(
            $this->canCreatePost($forum, $userId),
            403
        );

        // Temporarily prevent private post publication
        // until global feed and image access are secured
        if ($forum->visibility === 'private') {
            return back()
                ->withInput()
                ->withErrors([
                    'publish' => 'Private community posting is not available yet.',
                ]);
        }

        // Normalize tags
        if (is_array($request->input('tags'))) {
            $request->merge([
                'tags' => array_map(function ($tag) {
                    return is_string($tag)
                        ? mb_strtolower(trim(ltrim(trim($tag), '#')))
                        : $tag;
                }, $request->input('tags')),
            ]);
        }

        // Validate post data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:question,discussion,sharing,collaboration',
            'content' => 'required|string|max:10000',

            'tags' => 'nullable|array|max:7',
            'tags.*' => 'required|string|max:50|distinct',

            'images' => 'nullable|array|max:5',
            'images.*' => 'required|file|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePaths = [];
        $attemptedPaths = [];
        $databaseStarted = false;

        try {
            // Upload images to Supabase Storage
            foreach ($validated['images'] ?? [] as $image) {
                $path = $storage->generateImagePath($image);

                $attemptedPaths[] = $path;

                $storage->uploadImage($image, $path);

                $imagePaths[] = $path;
            }

            $databaseStarted = true;

            DB::transaction(function () use (
                $forum,
                $userId,
                $validated,
                $imagePaths
            ) {
                // Lock forum and recheck permissions
                $lockedForum = Forum::query()
                    ->lockForUpdate()
                    ->findOrFail($forum->id);

                if (
                    !$this->canCreatePost($lockedForum, $userId) ||
                    $lockedForum->visibility !== 'public'
                ) {
                    throw new \RuntimeException(
                        'Forum posting permission has changed.'
                    );
                }

                $now = now();

                // Create forum post
                $post = Post::create([
                    'user_id' => $userId,
                    'forum_id' => $lockedForum->id,
                    'title' => $validated['title'],
                    'category' => $validated['category'],
                    'content' => $validated['content'],
                ]);

                // Save tags
                $tagNames = $validated['tags'] ?? [];

                if (!empty($tagNames)) {
                    $tagRows = array_map(
                        function ($tagName) use ($now) {
                            return [
                                'name' => $tagName,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                        },
                        $tagNames
                    );

                    Tag::insertOrIgnore($tagRows);

                    $tagIds = Tag::whereIn('name', $tagNames)
                        ->pluck('id')
                        ->all();

                    if (count($tagIds) !== count($tagNames)) {
                        throw new \RuntimeException(
                            'Unable to resolve all post tags.'
                        );
                    }

                    $post->tags()->attach($tagIds);
                }

                // Save image paths
                if (!empty($imagePaths)) {
                    $imageRows = array_map(
                        function ($path) use ($post, $now) {
                            return [
                                'post_id' => $post->id,
                                'image_path' => $path,
                                'created_at' => $now,
                                'updated_at' => $now,
                            ];
                        },
                        $imagePaths
                    );

                    DB::table('post_images')->insert($imageRows);
                }
            });

        } catch (Throwable $exception) {
            Log::error('Forum post creation failed.', [
                'user_id' => $userId,
                'forum_id' => $forum->id,
                'exception_type' => get_class($exception),
            ]);

            // Clean up uploaded images if publishing fails
            if (!empty($attemptedPaths)) {
                try {
                    $cleanupPaths = $attemptedPaths;

                    if ($databaseStarted) {
                        $referencedPaths = DB::table('post_images')
                            ->whereIn('image_path', $attemptedPaths)
                            ->pluck('image_path')
                            ->all();

                        $cleanupPaths = array_values(
                            array_diff(
                                $attemptedPaths,
                                $referencedPaths
                            )
                        );
                    }

                    if (!empty($cleanupPaths)) {
                        $storage->deleteImages($cleanupPaths);
                    }

                } catch (Throwable $cleanupException) {
                    Log::error('Forum post image cleanup failed.', [
                        'user_id' => $userId,
                        'forum_id' => $forum->id,
                        'image_paths' => $attemptedPaths,
                        'exception_type' => get_class($cleanupException),
                    ]);
                }
            }

            return back()
                ->withInput()
                ->withErrors([
                    'publish' => 'Failed to publish post. Please try again.',
                ]);
        }

        // Redirect back to community
        return redirect()
            ->route('forum.show', [
                'forum' => $forum,
                'tab' => 'posts',
            ])
            ->with('success', 'Post published successfully!');
    }
}
