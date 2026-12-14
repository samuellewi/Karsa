<?php

namespace App\Http\Controllers;

use App\Services\SupabaseStorageService;
use Illuminate\Http\Request;

class SavedPostController extends Controller
{
    public function index(
        Request $request,
        SupabaseStorageService $storage
    ) {
        $user = $request->user();
        $userId = $user->id;

        // Retrieve saved posts that remain accessible
        $posts = $user->savedPosts()
            ->where(function ($query) use ($userId) {
                $query->whereNull('posts.forum_id')
                    ->orWhereHas('forum', function ($forum) use ($userId) {
                        $forum->where(function ($access) use ($userId) {
                            $access->where('visibility', 'public')
                                ->orWhere('user_id', $userId)
                                ->orWhereHas('memberships', function ($membership) use ($userId) {
                                    $membership->where('user_id', $userId);
                                });
                        });
                    });
            })
            ->with([
                'user:id,name,major,avatar',
                'forum',
                'tags',
                'images',
            ])
            ->withCount('comments')
            ->withSum('votes as vote_score', 'vote')
            ->withSum([
                'votes as user_vote' => function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                },
            ], 'vote')
            ->orderByPivot('created_at', 'desc')
            ->orderByDesc('posts.id')
            ->paginate(10);

        // Separate global and public forum posts
        $globalPosts = $posts->getCollection()
            ->filter(fn ($post) => $post->forum_id === null);

        $publicForumPosts = $posts->getCollection()
            ->filter(fn ($post) =>
                $post->forum_id !== null &&
                $post->forum?->visibility === 'public'
            );

        // Collect image paths
        $globalPaths = $globalPosts
            ->flatMap(fn ($post) =>
                $post->images->pluck('image_path')
            )
            ->unique()
            ->values()
            ->all();

        $publicForumPaths = $publicForumPosts
            ->flatMap(fn ($post) =>
                $post->images->pluck('image_path')
            )
            ->unique()
            ->values()
            ->all();

        // Generate signed URLs in batches
        $globalUrls = !empty($globalPaths)
            ? $storage->createSignedUrls($globalPaths, 3600)
            : [];

        $publicForumUrls = !empty($publicForumPaths)
            ? $storage->createSignedUrls($publicForumPaths, 300)
            : [];

        foreach ($posts as $post) {
            // Every retrieved post is already bookmarked
            $post->setAttribute('is_bookmarked', true);

            foreach ($post->images as $image) {
                if ($post->forum_id === null) {
                    $image->setAttribute(
                        'signed_url',
                        $globalUrls[$image->image_path] ?? null
                    );
                } elseif ($post->forum?->visibility === 'public') {
                    $image->setAttribute(
                        'signed_url',
                        $publicForumUrls[$image->image_path] ?? null
                    );
                }
            }
        }

        return view('page.saved', compact('posts'));
    }
}