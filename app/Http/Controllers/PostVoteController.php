<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostVote;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PostVoteController extends Controller
{
    public function store(
        Request $request,
        Post $post
    ): JsonResponse {
        // Protect inaccessible posts
        $post->load('forum');

        Gate::authorize('view', $post);

        // Validate requested vote
        $validated = $request->validate([
            'vote' => 'required|integer|in:-1,0,1',
        ]);

        $userId = $request->user()->id;
        $vote = (int) $validated['vote'];

        $score = DB::transaction(function () use (
            $post,
            $userId,
            $vote
        ) {
            if ($vote === 0) {
                // Remove existing vote
                PostVote::query()
                    ->where('post_id', $post->id)
                    ->where('user_id', $userId)
                    ->delete();
            } else {
                // Insert or update existing vote
                PostVote::upsert(
                    [
                        [
                            'post_id' => $post->id,
                            'user_id' => $userId,
                            'vote' => $vote,
                        ],
                    ],
                    ['post_id', 'user_id'],
                    ['vote']
                );
            }

            // Retrieve current post score
            return (int) $post->votes()->sum('vote');
        });

        return response()->json([
            'post_id' => $post->id,
            'user_vote' => $vote,
            'vote_score' => $score,
        ]);
    }
}