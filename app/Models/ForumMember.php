<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForumMember extends Model
{
    protected $fillable = [
        'forum_id',
        'user_id',
        'role',
    ];

    // Relationship with forum
    public function forum(): BelongsTo
    {
        return $this->belongsTo(Forum::class);
    }

    // Relationship with user
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}