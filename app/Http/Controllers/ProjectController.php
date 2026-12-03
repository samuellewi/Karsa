<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProjectController extends Controller
{
    // Menampilkan seluruh project
    
    public function index(Request $request)
    {
    $validated = $request->validate([
        'status' => 'nullable|in:all,open,recruiting,closed',
        'category' => 'nullable|in:all,programming,business,design,analytics,others',
        'sort' => 'nullable|in:latest,oldest,az,za',
    ]);

    $status = $validated['status'] ?? 'all';
    $category = $validated['category'] ?? 'all';
    $sort = $validated['sort'] ?? 'latest';

    $query = Project::with('user');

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
    public function show(Project $project)
    {
        $project->load('user');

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

        $oldThumbnail = $project->thumbnail;
        $thumbnailPath = $oldThumbnail;

        // Upload thumbnail baru jika pengguna memilih gambar
        if ($request->hasFile('thumbnail')) {
            $thumbnailPath = $request->file('thumbnail')
                ->store('projects', 'public');

            abort_if(!$thumbnailPath, 500, 'Thumbnail upload failed.');
        }

        $project->update([
            'title' => $validated['project_name'],
            'description' => $validated['description'],
            'category' => $validated['category'],
            'skills' => $validated['skills'] ?? [],
            'max_members' => $validated['max_members'],
            'status' => $validated['status'],
            'thumbnail' => $thumbnailPath,
        ]);

        // Hapus thumbnail lokal lama setelah update berhasil
        if ($oldThumbnail && $oldThumbnail !== $thumbnailPath) {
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
}
