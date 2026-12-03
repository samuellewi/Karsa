<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'description',
        'category',
        'skills',
        'max_members',
        'status',
        'thumbnail',
    ];

    protected $casts = [
        'skills' => 'array',
        'max_members' => 'integer',
    ];

    // Project Owner
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    // Project Members
    public function members(): BelongsToMany
    {
        return $this->belongsToMany(
            User::class,
            'project_members',
            'project_id',
            'user_id'
        )->withTimestamps();
    }

    // Relationship to Project Messages
    public function messages(): HasMany
    {
        return $this->hasMany(ProjectMessage::class);
    }

    // Relationship to Project Tasks
    public function tasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class);
    }
}
