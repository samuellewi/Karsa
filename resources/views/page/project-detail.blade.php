
@extends('layout.app')

@section('title', $project->title . ' | Karsa')

@section('content')
@include('components.project.avatar-helper')

@php
    $memberCount = 1 + $project->members_count;
    $maxMembers = $project->max_members;
    $availableSlots = max(0, $maxMembers - $memberCount);
    $progress = min(100, ($memberCount / max(1, $maxMembers)) * 100);

    $isOwner = auth()->check()
        && auth()->id() == $project->user_id;

    $statusColor = match ($project->status) {
        'recruiting' => 'bg-green-100 text-green-700',
        'open' => 'bg-blue-100 text-blue-700',
        'closed' => 'bg-gray-100 text-gray-600',
        default => 'bg-gray-100 text-gray-600',
    };

    $tabs = [
        'overview' => ['label' => 'Overview', 'icon' => 'dashboard'],
        'chat' => ['label' => 'Group Chat', 'icon' => 'forum'],
        'tasks' => ['label' => 'Tasks', 'icon' => 'task_alt'],
        'members' => ['label' => 'Members', 'icon' => 'groups'],
        'files' => ['label' => 'Files', 'icon' => 'folder_open'],
    ];
@endphp

<div class="mx-auto max-w-7xl space-y-6">

    <!-- Back Navigation -->
    <a href="{{ route('projects.index') }}"
        class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-blue-600">

        <span class="material-icon">arrow_back</span>
        Back to Projects

    </a>

    <!-- Project Header -->
    <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">

        <!-- Project Cover -->
        <div class="relative overflow-hidden bg-blue-50"
            style="height: 200px;">

            @if ($project->thumbnail_url)

                <img src="{{ $project->thumbnail_url }}"
                    alt="{{ $project->title }}"
                    class="h-full w-full object-cover">

            @else

                <div class="flex h-full items-center justify-center text-blue-300">

                    <span class="material-icon"
                        style="font-size: 64px;">
                        folder_open
                    </span>

                </div>

            @endif

            <!-- Status -->
            <span class="absolute right-4 top-4 rounded-lg px-3 py-1.5 text-xs font-semibold {{ $statusColor }}">

                {{ ucfirst($project->status) }}

            </span>

        </div>

        <!-- Project Information -->
        <div class="p-6">

            <div class="flex flex-wrap items-start justify-between gap-4">

                <div class="min-w-0 flex-1">

                    <!-- Category -->
                    <span class="text-sm font-medium text-blue-600">

                        {{ ucfirst($project->category) }}

                    </span>

                    <!-- Project Title -->
                    <h1 class="mt-2 break-words text-3xl font-bold tracking-tight text-gray-900">

                        {{ $project->title }}

                    </h1>

                    <!-- Project Metadata -->
                    <div class="mt-3 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-gray-500">

                        <div class="flex items-center gap-2">

                            <span class="material-icon text-base">
                                person
                            </span>

                            {{ $project->user?->name ?? 'Unknown user' }}

                        </div>

                        <div class="flex items-center gap-2">

                            <span class="material-icon text-base">
                                groups
                            </span>

                            {{ $memberCount }}/{{ $maxMembers }} members

                        </div>

                        <div class="flex items-center gap-2">

                            <span class="material-icon text-base">
                                calendar_today
                            </span>

                            {{ $project->created_at?->format('M d, Y') }}

                        </div>

                    </div>

                </div>

                <!-- Project Actions -->
                <div class="flex flex-wrap items-center gap-2">

                    @if ($isOwner)

                        <a href="{{ route('projects.edit', $project) }}"
                            class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600">

                            <span class="material-icon">edit</span>
                            Edit Project

                        </a>

                    @endif

                    <button type="button"
                        onclick="shareProject()"
                        aria-label="Copy project workspace link"
                        class="inline-flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600">

                        <span class="material-icon">share</span>
                        Share

                    </button>

                </div>

            </div>

            <!-- Membership Role -->
            <div class="mt-5 flex flex-wrap items-center gap-2">

                @if ($isOwner)

                    <span class="inline-flex items-center gap-1.5 rounded-md bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-600">

                        <span class="material-icon text-base">
                            verified_user
                        </span>

                        Project Owner

                    </span>

                @else

                    <span class="inline-flex items-center gap-1.5 rounded-md bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-600">

                        <span class="material-icon text-base">
                            groups
                        </span>

                        Team Member

                    </span>

                @endif

            </div>

            <!-- Notification -->
            <p id="project-notice"
                role="status"
                class="mt-3 hidden text-sm text-blue-600">
            </p>

        </div>

        <!-- Horizontal Navigation -->
        <nav class="flex items-center gap-6 overflow-x-auto border-t border-gray-100 px-6"
            aria-label="Project workspace navigation"
            role="tablist">

            @foreach ($tabs as $key => $tab)

                <button type="button"
                    id="tab-{{ $key }}"
                    role="tab"
                    data-project-tab="{{ $key }}"
                    aria-controls="panel-{{ $key }}"
                    aria-selected="{{ $key === 'overview' ? 'true' : 'false' }}"
                    class="project-tab {{ $key === 'overview' ? 'is-active' : '' }}">

                    <span class="material-icon text-lg">
                        {{ $tab['icon'] }}
                    </span>

                    {{ $tab['label'] }}

                </button>

            @endforeach

        </nav>

    </section>

    <!-- Overview Tab -->
    <div id="panel-overview"
        role="tabpanel"
        aria-labelledby="tab-overview"
        class="project-tab-panel"
        data-project-panel="overview">

        @include('components.project.overview')

    </div>

    <!-- Group Chat Tab -->
    <div id="panel-chat"
        role="tabpanel"
        aria-labelledby="tab-chat"
        class="project-tab-panel"
        data-project-panel="chat"
        hidden>

        @include('components.project.chat')

    </div>

    <!-- Tasks Tab -->
    <div id="panel-tasks"
        role="tabpanel"
        aria-labelledby="tab-tasks"
        class="project-tab-panel"
        data-project-panel="tasks"
        hidden>

        @include('components.project.tasks')

    </div>

    <!-- Members Tab -->
    <div id="panel-members"
        role="tabpanel"
        aria-labelledby="tab-members"
        class="project-tab-panel"
        data-project-panel="members"
        hidden>

        @include('components.project.members')
        <div class="mt-6">
            @include('components.project.invitations')
        </div>
    </div>

    <!-- Files Tab -->
    <div id="panel-files"
        role="tabpanel"
        aria-labelledby="tab-files"
        class="project-tab-panel"
        data-project-panel="files"
        hidden>

        @include('components.project.files')

    </div>

</div>

<style>

    /* Horizontal Tabs */
    .project-tab {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        padding: 16px 4px;
        border-bottom: 2px solid transparent;
        color: #6b7280;
        font-size: 14px;
        font-weight: 500;
        white-space: nowrap;
        cursor: pointer;
        transition:
            color 0.2s ease,
            border-color 0.2s ease,
            transform 0.2s ease;
    }

    .project-tab:hover {
        color: #2563eb;
    }

    .project-tab:active {
        transform: scale(0.97);
    }

    .project-tab.is-active {
        color: #2563eb;
        border-bottom-color: #3b82f6;
        font-weight: 600;
    }

    /* Tab Content Animation */
    .project-tab-panel[hidden] {
        display: none;
    }

    .project-tab-panel.is-entering {
        animation: projectTabEnter 0.22s ease-out both;
    }

    @keyframes projectTabEnter {
        from {
            opacity: 0;
            transform: translateY(8px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .project-tab,
        .project-tab-panel {
            animation: none !important;
            transition: none !important;
        }
    }

</style>

<script>

    // Horizontal Tab Navigation
    const projectTabs = document.querySelectorAll('[data-project-tab]');
    const projectPanels = document.querySelectorAll('[data-project-panel]');

    function activateProjectTab(tabName) {

        projectTabs.forEach(button => {

            const isActive = button.dataset.projectTab === tabName;

            button.classList.toggle('is-active', isActive);
            button.setAttribute('aria-selected', String(isActive));

        });

        projectPanels.forEach(panel => {

            const isActive = panel.dataset.projectPanel === tabName;

            panel.hidden = !isActive;
            panel.classList.remove('is-entering');

            if (isActive) {

                void panel.offsetWidth;

                panel.classList.add('is-entering');

            }

        });

    }

    projectTabs.forEach(button => {

        button.addEventListener('click', () => {

            activateProjectTab(button.dataset.projectTab);

        });

    });

    // Project Notification
    function showProjectNotice(message) {

        const notice = document.getElementById('project-notice');

        notice.textContent = message;
        notice.classList.remove('hidden');

    }

    // Copy Workspace Link
    async function shareProject() {

        try {

            await navigator.clipboard.writeText(window.location.href);

            showProjectNotice(
                'Workspace link copied. Only project members can access it.'
            );

        } catch (error) {

            showProjectNotice(
                'Unable to copy the link. Please copy the URL manually.'
            );

        }

    }

</script>

@endsection
