<?php

namespace App\Policies;

use App\Models\Post;
use App\Models\User;

class PostPolicy
{
    // Determine whether the user can view the post
    public function view(?User $user, Post $post): bool
    {
        // General posts are publicly accessible
        if ($post->forum_id === null) {
            return true;
        }

        $forum = $post->forum;

        // Protect posts with unavailable forums
        if (!$forum) {
            return false;
        }

        // Public forum posts are accessible to everyone
        if ($forum->visibility === 'public') {
            return true;
        }

        // Private forum posts require authentication
        if (!$user) {
            return false;
        }

        // Forum owner can access the post
        if ($forum->user_id == $user->id) {
            return true;
        }

        // Only existing forum members can access private posts
        return $forum->memberships()
            ->where('user_id', $user->id)
            ->exists();
    }

        // Only the author can update an accessible post
    public function update(User $user, Post $post): bool
    {
        return $post->user_id == $user->id
            && $this->view($user, $post);
    }

    // Determine whether the user can delete the post
    public function delete(User $user, Post $post): bool
    {
        if (!$this->view($user, $post)) {
            return false;
        }

        // Author can delete their own post
        if ($post->user_id == $user->id) {
            return true;
        }

        // General posts can only be deleted by the author
        if ($post->forum_id === null) {
            return false;
        }

        $forum = $post->forum;

        if (!$forum) {
            return false;
        }

        // Forum owner can moderate posts
        if ($forum->user_id == $user->id) {
            return true;
        }

        // Forum moderators can moderate posts
        return $forum->memberships()
            ->where('user_id', $user->id)
            ->where('role', 'moderator')
            ->exists();
    }
}