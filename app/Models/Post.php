<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Post extends Model
{
    public const CATEGORIES = ['question', 'discussion', 'sharing', 'collaboration'];

    protected $fillable = [
        'user_id',
        'forum_id',
        'title',
        'category',
        'content',
    ];

    // Relationship with post author
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with forum
    public function forum(): BelongsTo
    {
        return $this->belongsTo(Forum::class);
    }

    // Relationship with post images
    public function images(): HasMany
    {
        return $this->hasMany(PostImage::class);
    }

    // Relationship with tags
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'post_tag');
    }

    // Relationship with all comments
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
    }

    // Relationship with top-level comments
    public function rootComments(): HasMany
    {
        return $this->hasMany(Comment::class)
            ->whereNull('parent_id');
    }

    // Retrieve paginated discussion comments
    public function paginatedComments(?int $page = null)
    {
        return $this->rootComments()
            ->with([
                'user:id,name,major,avatar',

                'replies' => function ($query) {
                    $query->oldest('created_at')
                        ->orderBy('id');
                },

                'replies.user:id,name,major,avatar',

                'replies.replies' => function ($query) {
                    $query->oldest('created_at')
                        ->orderBy('id');
                },

                'replies.replies.user:id,name,major,avatar',
            ])
            ->latest('created_at')
            ->orderByDesc('id')
            ->paginate(10, ['*'], 'comments_page', $page)
            ->withPath(route('post.show', $this))
            ->fragment('comments');
    }

    // Relationship with post votes
    public function votes(): HasMany
    {
        return $this->hasMany(PostVote::class);
    }

    // Relationship with bookmarks
    public function bookmarks(): HasMany
    {
        return $this->hasMany(Bookmark::class);
    }

    // Relationship with users who saved the post
    public function savedByUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'bookmarks')
            ->withTimestamps();
    }
}
