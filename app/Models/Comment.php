<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Comment extends Model
{
    protected $fillable = [
        'post_id',
        'user_id',
        'parent_id',
        'content',
    ];

    // Relationship with post
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    // Relationship with comment author
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Relationship with parent comment
    public function parent(): BelongsTo
    {
        return $this->belongsTo(Comment::class, 'parent_id');
    }

    // Relationship with comment replies
    public function replies(): HasMany
    {
        return $this->hasMany(Comment::class, 'parent_id');
    }
}