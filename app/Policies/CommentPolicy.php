<?php

namespace App\Policies;

use App\Models\Comment;
use App\Models\User;

class CommentPolicy
{
    // Only the author can edit an accessible comment
    public function update(
        User $user,
        Comment $comment
    ): bool {
        return $comment->user_id == $user->id
            && $user->can('view', $comment->post);
    }

    // Author, forum owner, or moderator can delete
    public function delete(
        User $user,
        Comment $comment
    ): bool {
        $post = $comment->post;

        if (!$user->can('view', $post)) {
            return false;
        }

        if ($comment->user_id == $user->id) {
            return true;
        }

        if ($post->forum_id === null) {
            return false;
        }

        $forum = $post->forum;

        if (!$forum) {
            return false;
        }

        if ($forum->user_id == $user->id) {
            return true;
        }

        return $forum->memberships()
            ->where('user_id', $user->id)
            ->where('role', 'moderator')
            ->exists();
    }
}