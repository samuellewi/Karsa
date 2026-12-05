<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class PostManagementController extends Controller
{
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