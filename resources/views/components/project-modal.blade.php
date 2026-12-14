
@props(['project'])

@php
    $memberCount = 1 + $project->members_count;
    $maxMembers = $project->max_members;
    $availableSlots = max(0, $maxMembers - $memberCount);
    $progress = min(100, ($memberCount / max(1, $maxMembers)) * 100);

    $isOwner = auth()->check()
        && auth()->id() == $project->user_id;

    $isMember = auth()->check()
        && $project->members->contains('id', auth()->id());

    $isFull = $memberCount >= $maxMembers;

    $statusColor = match ($project->status) {
        'recruiting' => 'bg-green-100 text-green-700',
        'open' => 'bg-blue-100 text-blue-700',
        'closed' => 'bg-gray-100 text-gray-600',
        default => 'bg-gray-100 text-gray-600',
    };
@endphp

<dialog id="project-modal-{{ $project->id }}"
    class="project-modal"
    aria-labelledby="project-title-{{ $project->id }}"
    onclick="if (event.target === this) closeProjectModal(this)">

    <div class="project-modal-panel">

        <!-- Modal Header -->
        <div class="flex items-center justify-between border-b border-gray-100 px-6 py-4">

            <h2 class="text-sm font-semibold text-gray-900">
                Project Details
            </h2>

            <button type="button"
                autofocus
                aria-label="Close project details"
                onclick="closeProjectModal(this.closest('dialog'))"
                class="flex items-center justify-center rounded-lg p-2 text-gray-500 transition hover:bg-gray-100">

                <span class="material-icon">close</span>

            </button>

        </div>

        <!-- Modal Body -->
        <div class="project-modal-body">

            <!-- Thumbnail -->
            <div class="project-modal-cover">

                @if ($project->thumbnail_url)

                    <img src="{{ $project->thumbnail_url }}"
                        alt="{{ $project->title }}"
                        loading="lazy">

                @else

                    <div class="flex h-full w-full items-center justify-center bg-blue-50 text-blue-300">

                        <span class="material-icon text-4xl">
                            image
                        </span>

                    </div>

                @endif

            </div>

            <!-- Category and Status -->
            <div class="mt-5 flex items-center justify-between gap-3">

                <span class="text-xs font-medium text-blue-600">
                    {{ ucfirst($project->category) }}
                </span>

                <span class="rounded-md px-3 py-1 text-xs font-semibold {{ $statusColor }}">
                    {{ ucfirst($project->status) }}
                </span>

            </div>

            <!-- Project Name -->
            <h1 id="project-title-{{ $project->id }}"
                class="mt-2 break-words text-2xl font-bold text-gray-900">

                {{ $project->title }}

            </h1>

            <!-- Project Owner -->
            <div class="mt-4 flex items-center justify-between gap-3">

                <div class="flex items-center gap-3">

                    <x-profile-avatar
                        :user="$project->user"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600">

                        {{ mb_strtoupper(mb_substr($project->user?->name ?? 'U', 0, 1)) }}

                    </x-profile-avatar>

                    <div>

                        <p class="text-sm font-semibold text-gray-900">
                            {{ $project->user?->name ?? 'Unknown user' }}
                        </p>

                        <p class="text-xs text-gray-500">
                            Project Owner
                        </p>

                    </div>

                </div>

                <span class="text-xs text-gray-400">
                    {{ $project->created_at?->diffForHumans() }}
                </span>

            </div>

            <!-- Description -->
            <div class="mt-5 border-t border-gray-100 pt-5">

                <h3 class="mb-3 text-sm font-semibold text-gray-900">
                    About this project
                </h3>

                <p class="whitespace-pre-line break-words text-sm leading-6 text-gray-600">{{ $project->description }}</p>

            </div>

            <!-- Required Skills -->
            <div class="mt-5">

                <h3 class="mb-3 text-sm font-semibold text-gray-900">
                    Required Skills
                </h3>

                <div class="flex flex-wrap gap-2">

                    @forelse ($project->skills ?? [] as $skill)

                        <span class="rounded-md bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-600">

                            {{ $skill }}

                        </span>

                    @empty

                        <p class="text-xs text-gray-400">
                            No specific skills required.
                        </p>

                    @endforelse

                </div>

            </div>

            <!-- Team Members -->
            <div class="mt-5 border-t border-gray-100 pt-5">

                <div class="flex items-center justify-between">

                    <h3 class="text-sm font-semibold text-gray-900">
                        Team Members
                    </h3>

                    <span class="text-sm font-semibold text-blue-600">
                        {{ $memberCount }}/{{ $maxMembers }} members
                    </span>

                </div>

                <!-- Progress Bar -->
                <div class="mt-3 overflow-hidden rounded-full bg-gray-100"
                    style="height: 8px;">

                    <div class="rounded-full bg-blue-500"
                        style="height: 100%; width: {{ $progress }}%;">
                    </div>

                </div>

                <p class="mt-2 text-xs text-gray-500">
                    {{ $availableSlots }} spots available
                </p>

                <!-- Owner Information -->
                <div class="mt-4 flex items-center gap-3">

                    <x-profile-avatar
                        :user="$project->user"
                        class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600">

                        {{ mb_strtoupper(mb_substr($project->user?->name ?? 'U', 0, 1)) }}

                    </x-profile-avatar>

                    <div class="flex-1">

                        <p class="text-sm font-medium text-gray-900">

                            {{ $project->user?->name ?? 'Unknown user' }}

                        </p>

                    </div>

                    <span class="rounded-md bg-blue-50 px-2 py-1 text-xs text-blue-600">
                        Owner
                    </span>

                </div>

                <!-- Joined Project Members (NEW) -->
                @foreach ($project->members as $member)

                    <div class="mt-4 flex items-center gap-3">

                        <x-profile-avatar
                            :user="$member"
                            class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-100 text-sm font-semibold text-gray-600">

                            {{ mb_strtoupper(mb_substr($member->name, 0, 1)) }}

                        </x-profile-avatar>

                        <div class="min-w-0 flex-1">

                            <p class="truncate text-sm font-medium text-gray-900">
                                {{ $member->name }}
                            </p>

                        </div>

                        <span class="rounded-md bg-gray-100 px-2 py-1 text-xs text-gray-600">
                            Member
                        </span>

                    </div>

                @endforeach

                <!-- Empty State (NEW) -->
                @if ($project->members->isEmpty())

                    <div class="mt-4 rounded-lg border border-dashed border-gray-200 p-4 text-center">

                        <span class="material-icon text-2xl text-gray-300">
                            groups
                        </span>

                        <p class="mt-1 text-xs text-gray-500">
                            No other members have joined this project yet.
                        </p>

                    </div>

                @endif

            </div>

        </div>


            <!-- Modal Footer -->
            <div class="project-modal-footer">

                @if ($isOwner)

                    <!-- Open Project -->
                    <a href="{{ route('projects.show', $project) }}"
                        class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-blue-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-600">

                        <span class="material-icon">folder_open</span>
                        Open Project

                    </a>

                    <!-- Edit Project (NEW) -->
                    <a href="{{ route('projects.edit', $project) }}"
                        class="project-edit-button">

                        <span class="material-icon">edit</span>
                        Edit

                    </a>

                    <!-- Delete Project (NEW) -->
                    <button type="button"
                        aria-label="Delete project"
                        onclick="openDeleteConfirmation({{ $project->id }})"
                        class="project-delete-button">

                        <span class="material-icon">delete</span>

                    </button>


                    @elseif ($isMember)

                        <!-- Open Project -->
                        <a href="{{ route('projects.show', $project) }}"
                            class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-blue-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-600">

                            <span class="material-icon">folder_open</span>
                            Open Project

                        </a>

                        <!-- Leave Project -->
                        <button type="button"
                            onclick="openLeaveConfirmation({{ $project->id }})"
                            class="inline-flex items-center justify-center gap-2 rounded-lg border border-red-200 px-4 py-3 text-sm font-semibold text-red-500 transition hover:bg-red-50 active:scale-95">

                            <span class="material-icon">logout</span>
                            Leave Project

                        </button>

                @elseif ($project->status === 'closed')

                    <button type="button"
                        disabled
                        class="flex-1 cursor-not-allowed rounded-lg bg-gray-100 px-5 py-3 text-sm text-gray-400">

                        Project Closed

                    </button>

                @elseif ($isFull)

                    <button type="button"
                        disabled
                        class="flex-1 cursor-not-allowed rounded-lg bg-gray-100 px-5 py-3 text-sm text-gray-400">

                        Project Full

                    </button>

                @elseif (auth()->guest())

                    <a href="{{ route('login') }}"
                        class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-blue-500 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-600">

                        <span class="material-icon">person_add</span>
                        Sign In to Join

                    </a>

                @else

                    <form action="{{ route('projects.join', $project) }}"
                        method="POST"
                        class="flex-1">

                        @csrf

                        <button type="submit"
                            class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-600">

                            <span class="material-icon">person_add</span>
                            Join Project

                        </button>

                    </form>

                @endif

            </div>

    </div>

</dialog>

@if ($isOwner)

    <dialog id="delete-project-{{ $project->id }}"
        class="project-modal delete-confirmation"
        aria-labelledby="delete-title-{{ $project->id }}"
        onclick="if (event.target === this) closeProjectModal(this)">

        <div class="delete-confirmation-panel">

            <!-- Delete Icon -->
            <div class="delete-confirmation-icon">

                <span class="material-icon">
                    delete_outline
                </span>

            </div>

            <!-- Title -->
            <h2 id="delete-title-{{ $project->id }}"
                class="mt-4 text-lg font-bold text-gray-900">

                Delete Project?

            </h2>

            <!-- Warning Message -->
            <p class="mt-2 break-words text-sm leading-relaxed text-gray-500">

                Are you sure you want to delete
                <strong>{{ $project->title }}</strong>?
                This action cannot be undone.

            </p>

            <!-- Action Buttons -->
            <div class="mt-6 flex gap-3">

                <button type="button"
                    autofocus
                    onclick="closeProjectModal(this.closest('dialog'))"
                    class="flex-1 rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-600 transition hover:bg-gray-50">

                    Cancel

                </button>

                <form action="{{ route('projects.destroy', $project) }}"
                    method="POST"
                    class="flex-1">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="w-full rounded-lg bg-red-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-600">

                        Delete Project

                    </button>

                </form>

            </div>

        </div>

    </dialog>

@endif


<!-- Leave Project Confirmation -->
@if ($isMember && !$isOwner)

    <dialog id="leave-project-{{ $project->id }}"
        class="project-modal delete-confirmation"
        aria-labelledby="leave-title-{{ $project->id }}"
        onclick="if (event.target === this) closeProjectModal(this)">

        <div class="delete-confirmation-panel">

            <!-- Leave Icon -->
            <div class="delete-confirmation-icon">

                <span class="material-icon">
                    logout
                </span>

            </div>

            <!-- Title -->
            <h2 id="leave-title-{{ $project->id }}"
                class="mt-4 text-lg font-bold text-gray-900">

                Leave Project?

            </h2>

            <!-- Warning Message -->
            <p class="mt-2 break-words text-sm leading-relaxed text-gray-500">

                Are you sure you want to leave
                <strong>{{ $project->title }}</strong>?
                You will no longer have access to the project workspace.

            </p>

            <!-- Action Buttons -->
            <div class="mt-6 flex gap-3">

                <button type="button"
                    autofocus
                    onclick="closeProjectModal(this.closest('dialog'))"
                    class="flex-1 rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-600 transition hover:bg-gray-50">

                    Cancel

                </button>

                <form action="{{ route('projects.leave', $project) }}"
                    method="POST"
                    class="flex-1">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="w-full rounded-lg bg-red-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-600">

                        Leave Project

                    </button>

                </form>

            </div>

        </div>

    </dialog>

@endif