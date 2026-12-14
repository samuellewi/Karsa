<?php

namespace App\Models;
use App\Services\ProjectThumbnailService;
use Illuminate\Support\Facades\Storage;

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

    // Resolve project thumbnail URL
    public function getThumbnailUrlAttribute(): ?string
    {
        $path = $this->thumbnail;

        if (!$path) {
            return null;
        }

        // Supabase Storage thumbnail
        if (ProjectThumbnailService::isCloudPath($path)) {

            if (
                !filled(config('services.supabase.url')) ||
                !filled(config('services.supabase.project_bucket'))
            ) {
                return null;
            }

            return app(ProjectThumbnailService::class)
                ->publicUrl($path);
        }

        // Legacy local storage thumbnail
        if (
            preg_match(
                '/\Aprojects\/[a-zA-Z0-9_-]+\.(jpg|jpeg|png)\z/i',
                $path
            ) &&
            Storage::disk('public')->exists($path)
        ) {
            return asset('storage/' . $path);
        }

        return null;
    }

    // Project invitations
    public function invitations()
    {
        return $this->hasMany(ProjectInvitation::class);
    }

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
