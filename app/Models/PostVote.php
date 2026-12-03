<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PostVote extends Model
{
    protected $fillable = [
        'post_id',
        'user_id',
        'vote',
    ];

    protected $casts = [
        'vote' => 'integer',
    ];

    // Relationship with post
    public function post(): BelongsTo
    {
        return $this->belongsTo(Post::class);
    }

    // Relationship with user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}