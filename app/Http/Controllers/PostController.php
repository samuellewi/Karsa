<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\Tag;
use App\Services\SupabaseStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Throwable;

class PostController extends Controller
{
    public function create()
    {
        return view('page.create-post');
    }

    public function store(
        Request $request,
        SupabaseStorageService $storage
    ) {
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

        // Validate post data
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|in:question,discussion,sharing,collaboration',
            'content' => 'nullable|string|max:10000',

            'tags' => 'nullable|array|max:7',
            'tags.*' => 'required|string|max:50|distinct',

            'images' => 'nullable|array|max:5',
            'images.*' => 'required|file|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'images.array' => 'Invalid image upload.',
            'images.max' => 'You can upload a maximum of 5 images.',
            'images.*.required' => 'Please select a valid image.',
            'images.*.file' => 'The uploaded file is invalid.',
            'images.*.image' => 'The uploaded file must be an image.',
            'images.*.mimes' => 'Only JPG, JPEG, PNG, and WebP images are allowed.',
            'images.*.max' => 'Each image must not exceed 2 MB.',
            'images.*.uploaded' => 'The image could not be uploaded. Please check its size.',
        ]);

        // Track image paths for storage cleanup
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

            // Save post, tags, and image paths
            $databaseStarted = true;

            DB::transaction(function () use ($validated, $imagePaths) {

                $now = now();

                // Create post
                $post = Post::create([
                    'user_id' => Auth::id(),
                    'forum_id' => null,
                    'title' => $validated['title'],
                    'category' => $validated['category'],
                    'content' => $validated['content'] ?? '',
                ]);

                // Prepare tags
                $tagNames = $validated['tags'] ?? [];

                if (!empty($tagNames)) {

                    // Prepare bulk tag insertion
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

                    // Insert new tags and ignore existing tags
                    Tag::insertOrIgnore($tagRows);

                    // Retrieve all required tag IDs
                    $tagIds = Tag::whereIn('name', $tagNames)
                        ->pluck('id')
                        ->all();

                    // Ensure all tags are available
                    if (count($tagIds) !== count($tagNames)) {
                        throw new \RuntimeException(
                            'Unable to resolve all post tags.'
                        );
                    }

                    // Attach tags to the new post
                    $post->tags()->attach($tagIds);
                }

                // Prepare bulk image insertion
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

                    // Insert all image paths in one query
                    DB::table('post_images')->insert($imageRows);
                }
            });

        } catch (Throwable $exception) {

            // Log post creation failure without exposing credentials
            Log::error('Post creation failed.', [
                'user_id' => Auth::id(),
                'exception_type' => get_class($exception),
            ]);

            // Clean up images when post creation fails
            if (!empty($attemptedPaths)) {

                try {

                    $cleanupPaths = $attemptedPaths;

                    // Protect images referenced by committed posts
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

                    $storage->deleteImages($cleanupPaths);

                } catch (Throwable $cleanupException) {

                    Log::error('Post image cleanup failed.', [
                        'user_id' => Auth::id(),
                        'image_paths' => $attemptedPaths,
                        'exception_type' => get_class($cleanupException),
                    ]);
                }
            }

            // Return to form with an error message
            return back()
                ->withInput()
                ->withErrors([
                    'publish' => 'Failed to publish post. Please try again.',
                ]);
        }

        // Redirect to home page
        return redirect()
            ->route('home')
            ->with('success', 'Post published successfully!');
    }
}