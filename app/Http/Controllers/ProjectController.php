<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Services\ProjectThumbnailService;
use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    // Menampilkan seluruh project
    public function index(Request $request)
    {
        $validated = $request->validate([
            'scope' => 'nullable|in:all,mine,joined',
            'status' => 'nullable|in:all,open,recruiting,closed',
            'category' => 'nullable|in:all,programming,business,design,analytics,others',
            'sort' => 'nullable|in:latest,oldest,az,za',
        ]);

        $scope = $validated['scope'] ?? 'all';
        $status = $validated['status'] ?? 'all';
        $category = $validated['category'] ?? 'all';
        $sort = $validated['sort'] ?? 'latest';

        $userId = $request->user()?->id;

        // My Projects dan Joined Projects membutuhkan login
        if ($scope !== 'all' && !$userId) {
            return redirect()->route('login');
        }

        $query = Project::with(['user', 'members'])
            ->withCount('members');

        // Filter berdasarkan kepemilikan project
        if ($scope === 'mine') {
            $query->where('user_id', $userId);
        }

        // Filter berdasarkan membership
        if ($scope === 'joined') {
            $query->whereHas('members', function ($query) use ($userId) {
                $query->where('users.id', $userId);
            });
        }

        // Filter berdasarkan status
        if ($status !== 'all') {
            $query->where('status', $status);
        }

        // Filter berdasarkan kategori
        if ($category !== 'all') {
            $query->where('category', $category);
        }

        // Mengurutkan project
        switch ($sort) {
            case 'oldest':
                $query->oldest();
                break;

            case 'az':
                $query->orderBy('title', 'asc');
                break;

            case 'za':
                $query->orderBy('title', 'desc');
                break;

            default:
                $query->latest();
                break;
        }

        $projects = $query->get();

        return view('page.projects', compact(
            'projects',
            'scope',
            'status',
            'category',
            'sort'
        ));
    }

    // Menampilkan form Create Project
    public function create()
    {
        return view('page.create-project');
    }

    // Menyimpan project baru
    public function store(
    Request $request,
    ProjectThumbnailService $thumbnailService
    )
    {
        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'category' => 'required|in:programming,business,design,analytics,others',
            'skills' => 'nullable|array',
            'skills.*' => 'string|max:50',
            'max_members' => 'required|integer|min:1|max:10',
            'status' => 'required|in:recruiting,open,closed',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $thumbnailPath = null;

        try {

            // Upload thumbnail to Supabase Storage
            if ($request->hasFile('thumbnail')) {

                $file = $request->file('thumbnail');

                $thumbnailPath = $thumbnailService
                    ->generateImagePath($file);

                $thumbnailService->uploadImage(
                    $file,
                    $thumbnailPath
                );
            }

            // Save project data
            Project::create([
                'user_id' => $request->user()->id,
                'title' => $validated['project_name'],
                'description' => $validated['description'],
                'category' => $validated['category'],
                'skills' => $validated['skills'] ?? [],
                'max_members' => $validated['max_members'],
                'status' => $validated['status'],
                'thumbnail' => $thumbnailPath,
            ]);

        } catch (\Throwable $e) {

            Log::error('Project creation failed.', [
                'user_id' => $request->user()->id,
                'exception_type' => get_class($e),
                'curl_error' => preg_match(
                    '/cURL error (\d+)/',
                    $e->getMessage(),
                    $matches
                ) ? $matches[1] : null,
            ]);

            // Clean up unreferenced thumbnail
            if ($thumbnailPath) {

                try {

                    $isReferenced = Project::query()
                        ->where('thumbnail', $thumbnailPath)
                        ->exists();

                    if (!$isReferenced) {
                        $thumbnailService->deleteImage($thumbnailPath);
                    }

                } catch (\Throwable $cleanupException) {

                    Log::warning('Project thumbnail cleanup failed.', [
                        'path' => $thumbnailPath,
                        'exception_type' => get_class($cleanupException),
                    ]);

                }
            }

            return back()
                ->withInput()
                ->withErrors([
                    'thumbnail' => 'Failed to create project. Please try again.',
                ]);
        }

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project created successfully!');
    }

    // Menampilkan detail project berdasarkan ID
    public function show(Request $request, Project $project)
    {
        $userId = $request->user()?->id;

        $isOwner = $userId !== null
            && $project->user_id == $userId;

        $isMember = $userId !== null
            && $project->members()
                ->where('users.id', $userId)
                ->exists();

        abort_unless($isOwner || $isMember, 403);

        $project->load(['user', 'members']);

        $project->load([
            'invitations' => function ($query) use ($request, $project) {
                if ($project->user_id == $request->user()->id) {
                    $query->whereIn('status', [
                        'pending',
                        'pending_approval',
                    ]);
                } else {
                    $query->where('invited_by', $request->user()->id);
                }

                $query->with([
                    'inviter:id,name,avatar',
                    'recipient:id,name,major,avatar',
                ])->latest('updated_at');
            },
        ]);

        $project->loadCount([
            'members',
            'tasks',
            'tasks as completed_tasks_count' => function ($query) {
                $query->where('status', 'done');
            },
        ]);

        return view('page.project-detail', compact('project'));
    }

    // Menampilkan form Edit Project
    public function edit(Request $request, Project $project)
    {
        abort_unless(
            $request->user()->id == $project->user_id,
            403
        );

        return view('page.create-project', compact('project'));
    }

    // Memperbarui data project
    public function update(
    Request $request,
    Project $project,
    ProjectThumbnailService $thumbnailService
    )
    {
        abort_unless(
            $request->user()->id == $project->user_id,
            403
        );

        $validated = $request->validate([
            'project_name' => 'required|string|max:255',
            'description' => 'required|string|max:5000',
            'category' => 'required|in:programming,business,design,analytics,others',
            'skills' => 'nullable|array',
            'skills.*' => 'string|max:50',
            'max_members' => 'required|integer|min:1|max:10',
            'status' => 'required|in:recruiting,open,closed',
            'thumbnail' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $newThumbnail = null;
        $oldThumbnail = null;

        try {
            // Upload thumbnail before acquiring database lock
            if ($request->hasFile('thumbnail')) {
                $file = $request->file('thumbnail');

                $newThumbnail = $thumbnailService
                    ->generateImagePath($file);

                $thumbnailService->uploadImage(
                    $file,
                    $newThumbnail
                );
            }

            DB::transaction(function () use (
                $request,
                $project,
                $validated,
                $newThumbnail,
                &$oldThumbnail
            ) {
                $project = Project::query()
                    ->lockForUpdate()
                    ->findOrFail($project->id);
                abort_unless(
                    $project->user_id == $request->user()->id,
                    403
                );
                // Menghitung anggota termasuk owner
                $memberCount = 1 + $project->members()->count();

                // Validasi kapasitas anggota
                if ($validated['max_members'] < $memberCount) {
                    throw \Illuminate\Validation\ValidationException::withMessages([
                        'max_members' =>
                            "Maximum members cannot be less than the current number of members ({$memberCount}).",
                    ]);
                }

                $oldThumbnail = $project->thumbnail;
                $thumbnailPath = $newThumbnail ?? $oldThumbnail;

                // Update project
                $project->update([
                    'title' => $validated['project_name'],
                    'description' => $validated['description'],
                    'category' => $validated['category'],
                    'skills' => $validated['skills'] ?? [],
                    'max_members' => $validated['max_members'],
                    'status' => $validated['status'],
                    'thumbnail' => $thumbnailPath,
                ]);
            });

        } catch (\Throwable $e) {

            // Clean up unreferenced cloud thumbnail
            if ($newThumbnail) {

                try {

                    $isReferenced = Project::query()
                        ->where('thumbnail', $newThumbnail)
                        ->exists();

                    if (!$isReferenced) {
                        $thumbnailService->deleteImage($newThumbnail);
                    }

                } catch (\Throwable $cleanupException) {

                    Log::warning('Project thumbnail cleanup failed.', [
                        'path' => $newThumbnail,
                        'exception_type' => get_class($cleanupException),
                    ]);

                }
            }

            if (
                $e instanceof \Illuminate\Validation\ValidationException ||
                $e instanceof \Symfony\Component\HttpKernel\Exception\HttpExceptionInterface ||
                $e instanceof \Illuminate\Database\Eloquent\ModelNotFoundException
            ) {
                throw $e;
            }

            Log::error('Project update failed.', [
                'project_id' => $project->id,
                'exception_type' => get_class($e),
            ]);

            return back()
                ->withInput()
                ->withErrors([
                    'thumbnail' => 'Failed to update project. Please try again.',
                ]);
        }

        // Hapus thumbnail lama setelah update berhasil
        if ($newThumbnail && $oldThumbnail) {

            try {

                $isReferenced = Project::query()
                    ->where('thumbnail', $oldThumbnail)
                    ->exists();

                if (!$isReferenced) {

                    if (ProjectThumbnailService::isCloudPath($oldThumbnail)) {

                        $thumbnailService->deleteImage($oldThumbnail);

                    } elseif (preg_match(
                        '/\Aprojects\/[a-zA-Z0-9_-]+\.(jpg|jpeg|png)\z/i',
                        $oldThumbnail
                    )) {

                        Storage::disk('public')->delete($oldThumbnail);

                    }
                }

            } catch (\Throwable $cleanupException) {

                Log::warning('Old project thumbnail deletion failed.', [
                    'project_id' => $project->id,
                    'path' => $oldThumbnail,
                    'exception_type' => get_class($cleanupException),
                ]);

            }
        }

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project updated successfully!');
    }

    // Menghapus project
    public function destroy(
    Request $request,
    Project $project,
    ProjectThumbnailService $thumbnailService
    )
    {
        abort_unless(
            $request->user()->id == $project->user_id,
            403
        );

        $thumbnailPath = DB::transaction(function () use ($request, $project) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($project->id);

            abort_unless(
                $project->user_id == $request->user()->id,
                403
            );

            abort_unless(
                $request->user()->id == $project->user_id,
                403
            );

            $thumbnailPath = $project->thumbnail;

            $project->delete();

            return $thumbnailPath;
        });

        // Cleanup thumbnail after successful project deletion
        if ($thumbnailPath) {

            try {

                $isReferenced = Project::query()
                    ->where('thumbnail', $thumbnailPath)
                    ->exists();

                if (!$isReferenced) {

                    // Delete cloud thumbnail
                    if (ProjectThumbnailService::isCloudPath($thumbnailPath)) {

                        $thumbnailService->deleteImage($thumbnailPath);

                    // Delete legacy local thumbnail
                    } elseif (preg_match(
                        '/\Aprojects\/[a-zA-Z0-9_-]+\.(jpg|jpeg|png)\z/i',
                        $thumbnailPath
                    )) {

                        Storage::disk('public')->delete($thumbnailPath);

                    }
                }

            } catch (\Throwable $cleanupException) {

                Log::warning('Project thumbnail deletion failed.', [
                    'project_id' => $project->id,
                    'path' => $thumbnailPath,
                    'exception_type' => get_class($cleanupException),
                ]);

            }
        }

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project deleted successfully!');
    }


    // Bergabung ke project
    public function join(Request $request, Project $project)
    {
        $userId = $request->user()->id;

        return DB::transaction(function () use ($project, $userId) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($project->id);

            // Owner tidak perlu join project sendiri
            if ($project->user_id == $userId) {
                return redirect()
                    ->route('projects.index')
                    ->with('error', 'You already own this project.');
            }

            // Mencegah duplicate membership
            if ($project->members()->where('users.id', $userId)->exists()) {
                return redirect()
                    ->route('projects.index')
                    ->with('error', 'You have already joined this project.');
            }

            // Memeriksa status project
            if (!in_array($project->status, ['open', 'recruiting'], true)) {
                return redirect()
                    ->route('projects.index')
                    ->with('error', 'This project is not accepting new members.');
            }

            // Menghitung anggota termasuk owner
            $memberCount = 1 + $project->members()->count();

            // Memeriksa kapasitas project
            if ($memberCount >= $project->max_members) {
                return redirect()
                    ->route('projects.index')
                    ->with('error', 'This project is already full.');
            }

            // Menyimpan membership ke Supabase
            $project->members()->attach($userId);

            // Resolve pending invitations after direct join
            $project->invitations()
                ->where('user_id', $userId)
                ->whereIn('status', [
                    'pending',
                    'pending_approval',
                ])
                ->update([
                    'status' => 'cancelled',
                ]);

            return redirect()
                ->route('projects.index')
                ->with('success', 'You have successfully joined the project!');
        });
    }

    // Remove project member (owner only)
    public function removeMember(
        Request $request,
        Project $project,
        int $member
    ) {
        return DB::transaction(function () use (
            $request,
            $project,
            $member
        ) {
            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($project->id);

            // Only the project owner can remove members
            abort_unless(
                $project->user_id == $request->user()->id,
                403
            );

            // Prevent removal of the project owner
            if ($project->user_id == $member) {
                return back()->with(
                    'error',
                    'The project owner cannot be removed.'
                );
            }

            // Check existing membership
            $isMember = $project->members()
                ->where('users.id', $member)
                ->exists();

            if (!$isMember) {
                return back()->with(
                    'error',
                    'This user is not a project member.'
                );
            }

            // Unassign tasks from removed member
            $project->tasks()
                ->where('assigned_to', $member)
                ->update([
                    'assigned_to' => null,
                ]);

            // Remove project membership
            $project->members()->detach($member);

            // Cancel unresolved invitation requests from removed member
            $project->invitations()
                ->where('invited_by', $member)
                ->where('status', 'pending_approval')
                ->update([
                    'status' => 'cancelled',
                ]);

            return back()->with(
                'success',
                'Project member removed successfully.'
            );
        });
    }

    // Keluar dari project
    public function leave(Request $request, Project $project)
    {
        $userId = $request->user()->id;

        return DB::transaction(function () use ($project, $userId) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($project->id);

            // Prevent owner from leaving
            if ($project->user_id == $userId) {

                return redirect()
                    ->route('projects.index')
                    ->with('error', 'The project owner cannot leave the project.');

            }

            // Check existing membership
            $isMember = $project->members()
                ->where('users.id', $userId)
                ->exists();

            if (!$isMember) {

                return redirect()
                    ->route('projects.index')
                    ->with('error', 'You are not a member of this project.');

            }

            // Unassign tasks from leaving member
            $project->tasks()
                ->where('assigned_to', $userId)
                ->update([
                    'assigned_to' => null,
                ]);

            // Remove project membership
            $project->members()->detach($userId);

            // Cancel unresolved invitation requests from former member
            $project->invitations()
                ->where('invited_by', $userId)
                ->where('status', 'pending_approval')
                ->update([
                    'status' => 'cancelled',
                ]);

            return redirect()
                ->route('projects.index')
                ->with('success', 'You have successfully left the project.');

        });
    }

}
