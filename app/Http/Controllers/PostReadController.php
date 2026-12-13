<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\SupabaseStorageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class PostReadController extends Controller
{
    public function index(Request $request, SupabaseStorageService $storage)
    {
        $userId = Auth::id();
        $requestedCategory = $request->query('category');
        $category = in_array($requestedCategory, Post::CATEGORIES, true) ? $requestedCategory : null;
        $sort = $request->query('sort') === 'oldest' ? 'oldest' : 'latest';
        $direction = $sort === 'oldest' ? 'asc' : 'desc';
        $feedParameters = array_filter([
            'category' => $category,
            'sort' => $sort === 'oldest' ? $sort : null,
        ]);

        // Retrieve general posts only
        $query = Post::query()
            ->whereNull('forum_id')
            ->with([
                'user:id,name,major,avatar',
                'tags',
                'images',
            ])
            ->withCount('comments')
            ->withSum('votes as vote_score', 'vote');

        if ($category !== null) {
            $query->where('category', $category);
        }

        // Retrieve interaction status for authenticated users
        if ($userId !== null) {
            $query->withSum([
                'votes as user_vote' => function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                },
            ], 'vote');
            $query->withExists([
                'bookmarks as is_bookmarked' => function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                },
            ]);
        }

        // Sort posts and apply pagination
        $posts = $query
            ->orderBy('created_at', $direction)
            ->orderBy('id', $direction)
            ->paginate(10)
            ->appends($feedParameters);

        // Collect image paths from the current page
        $imagePaths = $posts->getCollection()
            ->flatMap(function ($post) {
                return $post->images->pluck('image_path');
            })
            ->unique()
            ->values()
            ->all();

        // Generate signed URLs in a single batch
        $signedUrls = $storage->createSignedUrls($imagePaths);

        // Assign temporary signed URLs to each post image
        foreach ($posts as $post) {

            foreach ($post->images as $image) {

                $image->setAttribute(
                    'signed_url',
                    $signedUrls[$image->image_path] ?? null
                );
            }
        }

        return view('page.home', compact('posts', 'category', 'sort', 'feedParameters'));
    }

    // Display a single post
    public function show(Post $post, SupabaseStorageService $storage)
    {
        $userId = Auth::id();

        // Load forum information before authorization
        $post->load('forum');

        // Protect private forum posts
        Gate::authorize('view', $post);

        // Retrieve post relationships
        $post->load([
            'user:id,name,major,avatar',
            'tags',
            'images',
        ]);

        $post->loadCount('comments');
        $post->loadSum('votes as vote_score', 'vote');

        if ($userId !== null) {
            $post->loadSum([
                'votes as user_vote' => function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                },
            ], 'vote');
        }

        // Retrieve bookmark status
        $post->setAttribute(
            'is_bookmarked',
            $userId !== null && $post->bookmarks()
                ->where('user_id', $userId)
                ->exists()
        );

        // Generate signed URLs for global and public forum posts
        if (
            $post->forum_id === null ||
            $post->forum?->visibility === 'public'
        ) {
            $imagePaths = $post->images
                ->pluck('image_path')
                ->unique()
                ->values()
                ->all();

            $expiresIn = $post->forum_id === null ? 3600 : 300;

            $signedUrls = $storage->createSignedUrls(
                $imagePaths,
                $expiresIn
            );

            foreach ($post->images as $image) {
                $image->setAttribute(
                    'signed_url',
                    $signedUrls[$image->image_path] ?? null
                );
            }
        }

        // Retrieve paginated root comments with nested replies
        $comments = $post->paginatedComments()
            ->withQueryString();

        // Determine comment moderation permission once
        $canModerateComments = false;

        if ($userId !== null && $post->forum !== null) {
            $canModerateComments =
                $post->forum->user_id == $userId ||
                $post->forum->memberships()
                    ->where('user_id', $userId)
                    ->where('role', 'moderator')
                    ->exists();
        }

        return view('page.post-detail', compact(
            'post',
            'comments',
            'canModerateComments'
        ));
    }
}
