@php
    $totalTasks = $project->tasks_count;
    $completedTasks = $project->completed_tasks_count;

    $taskProgress = $totalTasks > 0
        ? round(($completedTasks / $totalTasks) * 100)
        : 0;
@endphp

<!-- Project Overview -->
<div class="space-y-6">

    <!-- Overview Statistics -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

        <!-- Team Members -->
        <div class="rounded-xl border border-gray-200 bg-white p-5">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-gray-500">
                    Team Members
                </p>

                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">

                    <span class="material-icon">groups</span>

                </div>

            </div>

            <h2 class="mt-3 text-3xl font-bold text-gray-900">
                {{ $memberCount }}/{{ $maxMembers }}
            </h2>

            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-100">

                <div class="h-full rounded-full bg-blue-500"
                    style="width: {{ $progress }}%;">
                </div>

            </div>

            <p class="mt-2 text-xs text-gray-500">
                {{ $availableSlots }} spots available
            </p>

        </div>

        <!-- Project Status -->
        <div class="rounded-xl border border-gray-200 bg-white p-5">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-gray-500">
                    Project Status
                </p>

                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-50 text-green-600">

                    <span class="material-icon">flag</span>

                </div>

            </div>

            <span class="mt-4 inline-flex rounded-lg px-3 py-2 text-lg font-semibold {{ $statusColor }}">

                {{ ucfirst($project->status) }}

            </span>

            <p class="mt-3 text-xs text-gray-500">

                {{ match ($project->status) {
                    'recruiting' => 'Looking for new team members.',
                    'open' => 'Open to new collaborations.',
                    'closed' => 'Not accepting new members.',
                    default => 'Project status unavailable.',
                } }}

            </p>

        </div>

        <!-- Tasks Completed -->
        <div class="rounded-xl border border-gray-200 bg-white p-5">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-gray-500">
                    Tasks Completed
                </p>

                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-purple-50 text-purple-600">

                    <span class="material-icon">task_alt</span>

                </div>

            </div>

            <h2 id="overview-task-count"
                class="mt-3 text-3xl font-bold text-gray-900">

                {{ $completedTasks }}/{{ $totalTasks }}

            </h2>

            <div class="mt-3 h-2 overflow-hidden rounded-full bg-gray-100">

                <div id="overview-task-bar"
                    class="h-full rounded-full bg-purple-500 transition-all duration-500"
                    style="width: {{ $taskProgress }}%;">

                </div>

            </div>

            <p id="overview-task-caption"
                class="mt-2 text-xs text-gray-500">

                {{ $taskProgress }}% completed

            </p>

        </div>

    </div>

    <!-- Main Overview Content -->
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_300px]">

        <!-- About Project -->
        <section class="min-w-0 rounded-xl border border-gray-200 bg-white p-6">

            <div class="flex items-center gap-3">

                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">

                    <span class="material-icon">description</span>

                </div>

                <h2 class="text-lg font-semibold text-gray-900">
                    About Project
                </h2>

            </div>

            <p class="mt-5 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $project->description }}</p>

            <!-- Required Skills -->
            <div class="mt-6 border-t border-gray-100 pt-6">

                <h3 class="mb-4 text-sm font-semibold text-gray-900">
                    Required Skills
                </h3>

                <div class="flex flex-wrap gap-2">

                    @forelse ($project->skills ?? [] as $skill)

                        <span class="break-all rounded-lg border border-blue-100 bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-600">

                            {{ $skill }}

                        </span>

                    @empty

                        <p class="text-sm text-gray-400">
                            No specific skills required.
                        </p>

                    @endforelse

                </div>

            </div>

        </section>

        <!-- Project Information -->
        <section class="rounded-xl border border-gray-200 bg-white p-6">

            <h2 class="text-lg font-semibold text-gray-900">
                Project Details
            </h2>

            <div class="mt-5 space-y-5">

                <!-- Project Owner -->
                <div class="flex items-start gap-3">

                    <span class="material-icon text-gray-400">
                        person
                    </span>

                    <div class="min-w-0">

                        <p class="text-xs text-gray-500">
                            Project Owner
                        </p>

                        <p class="mt-1 break-words text-sm font-medium text-gray-900">
                            {{ $project->user?->name ?? 'Unknown user' }}
                        </p>

                    </div>

                </div>

                <!-- Category -->
                <div class="flex items-start gap-3">

                    <span class="material-icon text-gray-400">
                        folder
                    </span>

                    <div>

                        <p class="text-xs text-gray-500">
                            Category
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ ucfirst($project->category) }}
                        </p>

                    </div>

                </div>

                <!-- Created Date -->
                <div class="flex items-start gap-3">

                    <span class="material-icon text-gray-400">
                        calendar_today
                    </span>

                    <div>

                        <p class="text-xs text-gray-500">
                            Created Date
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $project->created_at?->format('F d, Y') }}
                        </p>

                    </div>

                </div>

                <!-- Last Updated -->
                <div class="flex items-start gap-3">

                    <span class="material-icon text-gray-400">
                        update
                    </span>

                    <div>

                        <p class="text-xs text-gray-500">
                            Last Updated
                        </p>

                        <p class="mt-1 text-sm font-medium text-gray-900">
                            {{ $project->updated_at?->diffForHumans() }}
                        </p>

                    </div>

                </div>

            </div>

        </section>

    </div>

    <!-- Project Progress -->
    <section class="rounded-xl border border-gray-200 bg-white p-6">

        <div class="flex items-center gap-3">

            <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">

                <span class="material-icon">trending_up</span>

            </div>

            <div>

                <h2 class="text-lg font-semibold text-gray-900">
                    Project Progress
                </h2>

                <p class="mt-1 text-xs text-gray-500">
                    Track your team's task completion.
                </p>

            </div>

        </div>

        <!-- Progress Information -->
        <div class="mt-6 rounded-xl border border-gray-100 bg-gray-50 p-5">

            <div class="flex items-center justify-between">

                <div>

                    <p class="text-sm font-medium text-gray-500">
                        Overall Completion
                    </p>

                    <h3 id="overview-progress-percent"
                        class="mt-2 text-3xl font-bold text-gray-900">

                        {{ $taskProgress }}%

                    </h3>

                </div>

                <div class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-100 text-blue-600">

                    <span class="material-icon"
                        style="font-size: 30px;">
                        monitoring
                    </span>

                </div>

            </div>

            <!-- Progress Bar -->
            <div class="mt-5 h-3 overflow-hidden rounded-full bg-gray-200">

                <div id="overview-progress-bar"
                    class="h-full rounded-full bg-blue-500 transition-all duration-500"
                    style="width: {{ $taskProgress }}%;">

                </div>

            </div>

            <p id="overview-progress-description"
                class="mt-3 text-sm text-gray-500">

                {{ $completedTasks }} of {{ $totalTasks }} tasks completed

            </p>

        </div>

        <!-- Dynamic Progress Message -->
        <p id="overview-progress-message"
            class="mt-4 text-sm text-gray-500">

            @if ($totalTasks === 0)

                Create your first task to start tracking project progress.

            @elseif ($completedTasks === $totalTasks)

                Great work! All project tasks have been completed.

            @else

                Keep collaborating to complete your project tasks.

            @endif

        </p>

    </section>

</div>


<script>

    // Synchronize Overview with Task Statistics
    document.addEventListener('project:tasks-updated', (event) => {

        const statistics = event.detail;

        const total = statistics.total;
        const completed = statistics.done;
        const progress = statistics.progress;

        // Tasks Completed Card
        document.getElementById('overview-task-count')
            .textContent = `${completed}/${total}`;

        document.getElementById('overview-task-bar')
            .style.width = `${progress}%`;

        document.getElementById('overview-task-caption')
            .textContent = `${progress}% completed`;

        // Project Progress Section
        document.getElementById('overview-progress-percent')
            .textContent = `${progress}%`;

        document.getElementById('overview-progress-bar')
            .style.width = `${progress}%`;

        document.getElementById('overview-progress-description')
            .textContent = `${completed} of ${total} tasks completed`;

        // Progress Message
        const message = document.getElementById(
            'overview-progress-message'
        );

        if (total === 0) {

            message.textContent =
                'Create your first task to start tracking project progress.';

        } else if (completed === total) {

            message.textContent =
                'Great work! All project tasks have been completed.';

        } else {

            message.textContent =
                'Keep collaborating to complete your project tasks.';

        }

    });

</script>