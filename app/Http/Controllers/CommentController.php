<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class CommentController extends Controller
{
    // Retrieve paginated discussion comments
    public function index(
        Request $request,
        Post $post
    ): JsonResponse {
        $post->load('forum');

        Gate::authorize('view', $post);

        $validated = $request->validate([
            'comments_page' => 'nullable|integer|min:1',
        ]);

        $page = (int) ($validated['comments_page'] ?? 1);

        $comments = $post->paginatedComments($page);

        // Return to the last valid page if necessary
        if ($page > $comments->lastPage()) {
            $comments = $post->paginatedComments(
                $comments->lastPage()
            );
        }

        $userId = $request->user()?->id;

        $canModerateComments = false;

        if ($userId !== null && $post->forum !== null) {
            $canModerateComments =
                $post->forum->user_id == $userId ||
                $post->forum->memberships()
                    ->where('user_id', $userId)
                    ->where('role', 'moderator')
                    ->exists();
        }

        return response()->json([
            'html' => view('components.comment-list', [
                'comments' => $comments,
                'canModerateComments' => $canModerateComments,
            ])->render(),

            'comments_count' => $post->comments()->count(),

            'current_page' => $comments->currentPage(),

            'last_page' => $comments->lastPage(),
        ]);
    }

    // Create a comment or reply
    public function store(
        Request $request,
        Post $post
    ): JsonResponse {
        $post->load('forum');

        Gate::authorize('view', $post);

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
            'parent_id' => 'nullable|integer|min:1',
        ]);

        $comment = DB::transaction(function () use (
            $request,
            $post,
            $validated
        ) {
            $parentId = $validated['parent_id'] ?? null;

            if ($parentId !== null) {
                $parent = $post->comments()
                    ->lockForUpdate()
                    ->find($parentId);

                if (!$parent) {
                    throw ValidationException::withMessages([
                        'parent_id' => 'Invalid parent comment.',
                    ]);
                }

                // Keep replies at a maximum of two nested levels
                if (
                    $parent->parent_id !== null &&
                    $parent->parent?->parent_id !== null
                ) {
                    $parentId = $parent->parent_id;
                }
            }

            return $post->comments()->create([
                'user_id' => $request->user()->id,
                'parent_id' => $parentId,
                'content' => trim($validated['content']),
            ]);
        });

        $comment->load('user:id,name,major,avatar');

        $comment->setRelation('replies', collect());

        $depth = $comment->parent_id === null
            ? 0
            : ($comment->parent?->parent_id === null ? 1 : 2);

        return response()->json([
            'message' => 'Comment published successfully.',
            'comment' => $comment,
            'html' => view('components.comment-item', [
                'comment' => $comment,
                'depth' => $depth,
                'canModerateComments' => false,
            ])->render(),
            'comments_count' => $post->comments()->count(),
        ], 201);
    }

    // Update an existing comment
    public function update(
        Request $request,
        Comment $comment
    ): JsonResponse {
        $comment->load('post.forum');

        Gate::authorize('update', $comment);

        $validated = $request->validate([
            'content' => 'required|string|max:2000',
        ]);

        $comment->update([
            'content' => trim($validated['content']),
        ]);

        return response()->json([
            'message' => 'Comment updated successfully.',
            'is_edited' => $comment->updated_at->gt($comment->created_at),
            'comment' => $comment->load(
                'user:id,name,major,avatar'
            ),
            'html' => \App\Support\MarkdownRenderer::render(
                $comment->content
            ),
        ]);
    }

    // Delete a comment and its descendants
    public function destroy(
        Comment $comment
    ): JsonResponse {
        $comment->load('post.forum');

        Gate::authorize('delete', $comment);

        $post = $comment->post;

        $comment->delete();

        return response()->json([
            'message' => 'Comment deleted successfully.',
            'comments_count' => $post->comments()->count(),
        ]);
    }
}