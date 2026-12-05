<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Services\SupabaseStorageService;
use Illuminate\Support\Facades\Auth;

class PostReadController extends Controller
{
    public function index(SupabaseStorageService $storage)
    {
        $userId = Auth::id();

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

        // Retrieve bookmark status for authenticated users
        if ($userId !== null) {
            $query->withExists([
                'bookmarks as is_bookmarked' => function ($query) use ($userId) {
                    $query->where('user_id', $userId);
                },
            ]);
        }

        // Sort posts and apply pagination
        $posts = $query
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(10);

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

        // Send posts to the home page
        return view('page.home', compact('posts'));
    }
}
