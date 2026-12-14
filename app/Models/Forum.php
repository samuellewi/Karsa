<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Forum extends Model
{
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'category',
        'icon',
        'visibility',
    ];

    // Relationship with forum creator
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Relationship with forum memberships
    public function memberships(): HasMany
    {
        return $this->hasMany(ForumMember::class);
    }

    // Relationship with forum members
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'forum_members')
            ->withPivot('role')
            ->withTimestamps();
    }

    // Relationship with forum posts
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    public function invitations()
    {
        return $this->hasMany(ForumInvitation::class);
    }

}