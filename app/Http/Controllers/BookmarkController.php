<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class BookmarkController extends Controller
{
    // Save or unsave a post
    public function store(
        Request $request,
        Post $post
    ): JsonResponse {
        $validated = $request->validate([
            'saved' => 'required|boolean',
        ]);

        $userId = $request->user()->id;
        $saved = (bool) $validated['saved'];

        if ($saved) {
            // Only accessible posts can be saved
            $post->load('forum');

            Gate::authorize('view', $post);

            Bookmark::firstOrCreate([
                'user_id' => $userId,
                'post_id' => $post->id,
            ]);
        } else {
            // Users can remove their own bookmarks
            Bookmark::query()
                ->where('user_id', $userId)
                ->where('post_id', $post->id)
                ->delete();
        }

        return response()->json([
            'post_id' => $post->id,
            'is_bookmarked' => $saved,
            'message' => $saved
                ? 'Post saved successfully.'
                : 'Post removed from saved posts.',
        ]);
    }
}