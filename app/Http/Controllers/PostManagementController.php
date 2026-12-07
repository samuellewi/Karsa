<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Throwable;
use App\Services\SupabaseStorageService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PostManagementController extends Controller
{
    // Display the edit form for an authorized post
    public function edit(
        Post $post,
        SupabaseStorageService $storage
    ) {
        $post->load('forum');

        Gate::authorize('update', $post);

        $post->load(['tags', 'images']);

        $signedUrls = [];

        if (
            $post->forum_id === null ||
            $post->forum?->visibility === 'public'
        ) {
            $signedUrls = $storage->createSignedUrls(
                $post->images->pluck('image_path')->all(),
                $post->forum_id === null ? 3600 : 300
            );
        }

        foreach ($post->images as $image) {
            $image->setAttribute(
                'display_url',
                $signedUrls[$image->image_path]
                    ?? route('post-images.show', $image->id)
            );
        }

        return view('page.edit-post', compact('post'));
    }

    // Update an authorized post
    public function update(Request $request, Post $post)
    {
        $post->load('forum');

        Gate::authorize('update', $post);

        // Normalize tags before validation
        if (is_array($request->input('tags'))) {
            $request->merge([
                'tags' => array_map(function ($tag) {
                    return is_string($tag)
                        ? mb_strtolower(trim(ltrim(trim($tag), '#')))
                        : $tag;
                }, $request->input('tags')),
            ]);
        }

        // Validate editable fields
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:question,discussion,sharing,collaboration',
            'content' => 'nullable|string|max:10000',

            'tags' => 'nullable|array|max:7',
            'tags.*' => 'required|string|max:50|distinct',

            // Published images cannot be modified
            'images' => 'missing',
            'removed_images' => 'missing',
        ]);

        try {

            $changed = DB::transaction(function () use ($post, $validated) {

                // Retrieve and lock the current post
                $currentPost = Post::query()
                    ->lockForUpdate()
                    ->findOrFail($post->id);

                // Prepare editable fields
                $currentPost->fill([
                    'title' => $validated['title'],
                    'category' => $validated['category'],
                    'content' => $validated['content'] ?? '',
                ]);

                $contentChanged = $currentPost->isDirty();

                // Compare existing and submitted tags
                $oldTags = $currentPost->tags()
                    ->pluck('tags.name')
                    ->all();

                $newTags = $validated['tags'] ?? [];

                sort($oldTags);
                sort($newTags);

                $tagsChanged = $oldTags !== $newTags;

                // Skip updates when nothing has changed
                if (!$contentChanged && !$tagsChanged) {
                    return false;
                }

                // Update post fields
                if ($contentChanged) {
                    $currentPost->save();
                }

                // Synchronize tags
                if ($tagsChanged) {

                    $tagIds = [];

                    foreach ($newTags as $tagName) {
                        $tag = Tag::firstOrCreate([
                            'name' => $tagName,
                        ]);

                        $tagIds[] = $tag->id;
                    }

                    $currentPost->tags()->sync($tagIds);

                    // Update timestamp for tag-only changes
                    if (!$contentChanged) {
                        $currentPost->touch();
                    }
                }

                return true;
            });

        } catch (Throwable $exception) {

            Log::error('Post update failed.', [
                'post_id' => $post->id,
                'exception_type' => get_class($exception),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'publish' => 'Failed to update post. Please try again.',
                ]);
        }

        return redirect()
            ->route('post.show', $post)
            ->with(
                'success',
                $changed
                    ? 'Post updated successfully!'
                    : 'No changes were made.'
            );
    }

    // Delete an authorized post
    public function destroy(Post $post)
    {
        $post->load('forum');

        Gate::authorize('delete', $post);

        $forumId = $post->forum_id;

        DB::transaction(function () use ($post) {
            $post->delete();
        });

        if ($forumId !== null) {
            return redirect()
                ->route('forum.show', [
                    'forum' => $forumId,
                    'tab' => 'posts',
                ])
                ->with('success', 'Post deleted successfully!');
        }

        return redirect()
            ->route('home')
            ->with('success', 'Post deleted successfully!');
    }
}