<?php

namespace App\Http\Controllers;

use App\Models\Project;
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
    public function store(Request $request)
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

        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')
                ->store('projects', 'public');
        }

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
    public function update(Request $request, Project $project)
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
            DB::transaction(function () use (
                $request,
                $project,
                $validated,
                &$newThumbnail,
                &$oldThumbnail
            ) {
                $project = Project::query()
                    ->lockForUpdate()
                    ->findOrFail($project->id);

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
                $thumbnailPath = $oldThumbnail;

                // Upload thumbnail baru jika tersedia
                if ($request->hasFile('thumbnail')) {
                    $newThumbnail = $request->file('thumbnail')
                        ->store('projects', 'public');

                    abort_if(!$newThumbnail, 500, 'Thumbnail upload failed.');

                    $thumbnailPath = $newThumbnail;
                }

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

            if ($newThumbnail) {
                Storage::disk('public')->delete($newThumbnail);
            }

            throw $e;
        }

        // Hapus thumbnail lama setelah update berhasil
        if ($newThumbnail && $oldThumbnail) {
            Storage::disk('public')->delete($oldThumbnail);
        }

        return redirect()
            ->route('projects.index')
            ->with('success', 'Project updated successfully!');
    }

    // Menghapus project
    public function destroy(Request $request, Project $project)
    {
        abort_unless(
            $request->user()->id == $project->user_id,
            403
        );

        $thumbnailPath = $project->thumbnail;

        $project->delete();

        // Hapus thumbnail dari local storage
        if ($thumbnailPath) {
            Storage::disk('public')->delete($thumbnailPath);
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

            return redirect()
                ->route('projects.index')
                ->with('success', 'You have successfully joined the project!');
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

            return redirect()
                ->route('projects.index')
                ->with('success', 'You have successfully left the project.');

        });
    }

}
