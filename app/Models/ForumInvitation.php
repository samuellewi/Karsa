<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ForumInvitation extends Model
{
    protected $fillable = [
        'forum_id',
        'invited_by',
        'user_id',
        'status',
    ];

    // Forum associated with the invitation
    public function forum(): BelongsTo
    {
        return $this->belongsTo(Forum::class);
    }

    // User who sent the invitation
    public function inviter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'invited_by');
    }

    // User who received the invitation
    public function recipient(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
