<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Models\Connection;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;


#[Fillable(['name', 'email', 'password', 'major', 'avatar', 'bio', 'interests', 'university', 'location', 'cover_image'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'interests' => 'array',
        ];
    }

    // Relationship with created forums
    public function createdForums(): HasMany
    {
        return $this->hasMany(Forum::class);
    }

    // Relationship with forum memberships
    public function forumMemberships(): HasMany
    {
        return $this->hasMany(ForumMember::class);
    }

    // Relationship with joined forums
    public function joinedForums(): BelongsToMany
    {
        return $this->belongsToMany(Forum::class, 'forum_members')
            ->withPivot('role')
            ->withTimestamps();
    }

    // Relationship with posts
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }

    // Relationship with comments
    public function comments(): HasMany
    {
        return $this->hasMany(Comment::class);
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

    // Relationship with saved posts
    public function savedPosts(): BelongsToMany
    {
        return $this->belongsToMany(Post::class, 'bookmarks')
            ->withTimestamps();
    }

    // Relationship with Project
    public function projects()
    {
        return $this->hasMany(Project::class);
    }

    // Project yang diikuti oleh user
    public function joinedProjects(): BelongsToMany
    {
        return $this->belongsToMany(
            Project::class,
            'project_members',
            'user_id',
            'project_id'
        )->withTimestamps();
    }

    // Relationship to Project Messages
    public function projectMessages(): HasMany
    {
        return $this->hasMany(ProjectMessage::class);
    }

    // Relationship to Created Project Tasks
    public function createdProjectTasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class, 'created_by');
    }

    // Relationship to Assigned Project Tasks
    public function assignedProjectTasks(): HasMany
    {
        return $this->hasMany(ProjectTask::class, 'assigned_to');
    }

    // Invitations received by the user
    public function receivedForumInvitations()
    {
        return $this->hasMany(ForumInvitation::class, 'user_id');
    }

    // Invitations sent by the user
    public function sentForumInvitations()
    {
        return $this->hasMany(ForumInvitation::class, 'invited_by');
    }


    // Get combined skills from created and joined projects
    public function getProfileSkillsAttribute(): array
    {
        $createdSkills = $this->projects()
            ->get()
            ->flatMap(fn ($project) => $project->skills ?? []);

        $joinedSkills = $this->joinedProjects()
            ->get()
            ->flatMap(fn ($project) => $project->skills ?? []);

        return $createdSkills
            ->merge($joinedSkills)
            ->filter()
            ->unique()
            ->values()
            ->all();
    }

    //connections
    // All Accepted Connections (Sent and Received)
    public function connections(): HasMany
    {
        return $this->hasMany(Connection::class, 'sender_id')
            ->where('status', 'accepted')
            ->union(
                $this->hasMany(Connection::class, 'receiver_id')
                    ->where('status', 'accepted')
            );
    }

    // Permintaan koneksi yang dikirim oleh user
    public function sentConnections(): HasMany
    {
        return $this->hasMany(Connection::class, 'sender_id');
    }

    // Permintaan koneksi yang diterima oleh user
    public function receivedConnections(): HasMany
    {
        return $this->hasMany(Connection::class, 'receiver_id');
    }

    // Koneksi yang sudah diterima
    public function acceptedConnections(): HasMany
    {
        return $this->sentConnections()
            ->where('status', 'accepted');
    }

    // Koneksi yang sudah diterima dari request masuk
    public function acceptedReceivedConnections(): HasMany
    {
        return $this->receivedConnections()
            ->where('status', 'accepted');
    }

}