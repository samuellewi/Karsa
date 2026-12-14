<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\ProjectTask;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ProjectTaskController extends Controller
{
    // Check Project Membership
    private function authorizeMembership(
        Request $request,
        Project $project
    ): void
    {
        $userId = $request->user()?->id;

        abort_if($userId === null, 403);

        $isOwner = $project->user_id == $userId;

        $isMember = $project->members()
            ->where('users.id', $userId)
            ->exists();

        abort_unless(
            $isOwner || $isMember,
            403,
            'You do not have access to this project.'
        );
    }

    // Check Task Ownership
    private function authorizeTask(
        Project $project,
        ProjectTask $task
    ): void
    {
        abort_unless(
            $task->project_id == $project->id,
            404
        );
    }

    // Validate Task Assignee
    private function validateAssignee(
        Project $project,
        $assigneeId
    ): void
    {
        if ($assigneeId === null) {
            return;
        }

        $isOwner = $project->user_id == $assigneeId;

        $isMember = $project->members()
            ->where('users.id', $assigneeId)
            ->exists();

        if (!$isOwner && !$isMember) {

            throw ValidationException::withMessages([
                'assigned_to' => 'The assignee must be a project member.',
            ]);

        }
    }

    // Task Validation
    private function validateTask(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'assigned_to' => 'nullable|integer|exists:users,id',
            'priority' => 'required|in:low,medium,high',
            'status' => 'required|in:todo,in_progress,done',
            'due_date' => 'nullable|date_format:Y-m-d',
        ]);
    }

    // Get Project Tasks
    public function index(Request $request, Project $project)
    {
        $this->authorizeMembership($request, $project);

        $tasks = $project->tasks()
            ->with([
                'creator:id,name,avatar',
                'assignee:id,name,avatar',
            ])
            ->latest('id')
            ->get();

        $totalTasks = $tasks->count();

        $completedTasks = $tasks
            ->where('status', 'done')
            ->count();

        $progress = $totalTasks > 0
            ? round(($completedTasks / $totalTasks) * 100)
            : 0;

        return response()->json([
            'tasks' => $tasks->map(
                fn ($task) => $this->formatTask($task)
            )->values(),

            'statistics' => [
                'total' => $totalTasks,
                'todo' => $tasks->where('status', 'todo')->count(),
                'in_progress' => $tasks->where('status', 'in_progress')->count(),
                'done' => $completedTasks,
                'progress' => $progress,
            ],
        ])->header('Cache-Control', 'no-store');
    }

    // Create Task
    public function store(Request $request, Project $project)
    {
        $this->authorizeMembership($request, $project);

        $validated = $this->validateTask($request);

        $task = DB::transaction(function () use (
            $request,
            $project,
            $validated
        ) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($project->id);

            $this->authorizeMembership($request, $project);

            $this->validateAssignee(
                $project,
                $validated['assigned_to'] ?? null
            );

            return $project->tasks()->create([
                'created_by' => $request->user()->id,
                'assigned_to' => $validated['assigned_to'] ?? null,
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'priority' => $validated['priority'],
                'status' => $validated['status'],
                'due_date' => $validated['due_date'] ?? null,
            ]);

        });

        $task->load([
            'creator:id,name',
            'assignee:id,name',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task created successfully.',
            'task' => $this->formatTask($task),
        ], 201);
    }

    // Update Task
    public function update(
        Request $request,
        Project $project,
        ProjectTask $task
    )
    {
        $this->authorizeMembership($request, $project);
        $this->authorizeTask($project, $task);

        $validated = $this->validateTask($request);

        $task = DB::transaction(function () use (
            $request,
            $project,
            $task,
            $validated
        ) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($project->id);

            $this->authorizeMembership($request, $project);

            $task = $project->tasks()
                ->lockForUpdate()
                ->findOrFail($task->id);

            $this->validateAssignee(
                $project,
                $validated['assigned_to'] ?? null
            );

            $task->update([
                'title' => $validated['title'],
                'description' => $validated['description'] ?? null,
                'assigned_to' => $validated['assigned_to'] ?? null,
                'priority' => $validated['priority'],
                'status' => $validated['status'],
                'due_date' => $validated['due_date'] ?? null,
            ]);

            return $task;

        });

        $task->load([
            'creator:id,name',
            'assignee:id,name',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task updated successfully.',
            'task' => $this->formatTask($task),
        ]);
    }

    // Update Task Status
    public function updateStatus(
        Request $request,
        Project $project,
        ProjectTask $task
    )
    {
        $this->authorizeMembership($request, $project);
        $this->authorizeTask($project, $task);

        $validated = $request->validate([
            'status' => 'required|in:todo,in_progress,done',
        ]);

        $task = DB::transaction(function () use (
            $request,
            $project,
            $task,
            $validated
        ) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($project->id);

            $this->authorizeMembership($request, $project);

            $task = $project->tasks()
                ->lockForUpdate()
                ->findOrFail($task->id);

            $task->update([
                'status' => $validated['status'],
            ]);

            return $task;

        });

        $task->load([
            'creator:id,name',
            'assignee:id,name',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Task status updated successfully.',
            'task' => $this->formatTask($task),
        ]);
    }

    // Delete Task
    public function destroy(
        Request $request,
        Project $project,
        ProjectTask $task
    )
    {
        $this->authorizeMembership($request, $project);
        $this->authorizeTask($project, $task);

        DB::transaction(function () use (
            $request,
            $project,
            $task
        ) {

            $project = Project::query()
                ->lockForUpdate()
                ->findOrFail($project->id);

            $this->authorizeMembership($request, $project);

            $task = $project->tasks()
                ->lockForUpdate()
                ->findOrFail($task->id);

            abort_unless(
                $project->user_id == $request->user()->id
                || $task->created_by == $request->user()->id,
                403,
                'Only the project owner or task creator can delete this task.'
            );

            $task->delete();

        });

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully.',
        ]);
    }

    // Format Task Response
    private function formatTask(ProjectTask $task): array
    {
        return [
            'id' => $task->id,
            'project_id' => $task->project_id,
            'title' => $task->title,
            'description' => $task->description,
            'priority' => $task->priority,
            'status' => $task->status,
            'due_date' => $task->due_date?->format('Y-m-d'),

            'created_by' => $task->created_by,
            'creator_name' => $task->creator?->name,
            'creator_avatar' => $task->creator?->avatar,

            'assigned_to' => $task->assigned_to,
            'assignee_name' => $task->assignee?->name,
            'assignee_avatar' => $task->assignee?->avatar,

            'created_at' => $task->created_at?->toIso8601String(),
            'updated_at' => $task->updated_at?->toIso8601String(),
        ];
    }
}
