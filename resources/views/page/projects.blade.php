
@extends('layout.app')

@section('title', 'Projects | Karsa')

@section('content')

@php
    $categoryIcons = [
        'programming' => 'code',
        'business' => 'work',
        'design' => 'palette',
        'analytics' => 'analytics',
        'others' => 'folder',
    ];
@endphp

<div class="grid grid-cols-1 gap-5 xl:grid-cols-[minmax(0,1fr)_260px]">

    <!-- Main Content -->
    <section class="min-w-0">

        <!-- Page Header -->
        <div class="flex flex-wrap items-start justify-between gap-4">

            <div>
                <h1 class="text-3xl font-bold tracking-tight text-gray-900">
                    Find and build
                    <span class="text-blue-500">projects.</span>
                </h1>

                <p class="mt-2 max-w-sm text-sm leading-relaxed text-gray-500">
                    Ask questions, share knowledge, and find students
                    to collaborate on assignments and projects.
                </p>
            </div>

            <a href="{{ route('projects.create') }}"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-600">

                <span class="material-icon">add</span>
                Create Project

            </a>

        </div>

        <!-- Success Message -->
        @if (session('success'))

            <div class="mt-5 flex items-center gap-3 rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-700">

                <span class="material-icon">check_circle</span>

                {{ session('success') }}

            </div>

        @endif

            @if (session('error'))

                <div class="mt-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600">

                    {{ session('error') }}

                </div>

        @endif


    <!-- Project Scope Navigation -->
    <div class="mt-6 flex flex-wrap items-center gap-6 border-b border-gray-200">

        @foreach ([
            'all' => ['label' => 'All Projects', 'icon' => 'dashboard'],
            'mine' => ['label' => 'My Projects', 'icon' => 'folder_special'],
            'joined' => ['label' => 'Joined Projects', 'icon' => 'groups']
        ] as $value => $item)

            <a href="{{ route('projects.index', [
                    'scope' => $value,
                    'status' => $status,
                    'category' => $category,
                    'sort' => $sort
                ]) }}"

                class="project-scope-tab inline-flex items-center gap-2 border-b-2 px-1 pb-3 text-sm font-medium transition duration-200
                    {{ $scope === $value
                        ? 'border-blue-500 text-blue-600'
                        : 'border-transparent text-gray-500 hover:border-gray-300 hover:text-gray-900' }}">

                <span class="material-icon text-base">
                    {{ $item['icon'] }}
                </span>

                {{ $item['label'] }}

            </a>

        @endforeach

    </div>

    <!-- Navigation and Filter -->
    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">

        <!-- Status Navigation -->
        <div class="flex flex-wrap items-center gap-2">

            @foreach ([
                'all' => 'All Status',
                'open' => 'Open',
                'recruiting' => 'Recruiting',
                'closed' => 'Closed'
            ] as $value => $label)

                <a href="{{ route('projects.index', [
                        'scope' => $scope,
                        'status' => $value,
                        'category' => $category,
                        'sort' => $sort
                    ]) }}"
                    class="rounded-md px-3 py-2 text-xs font-medium transition duration-200
                        {{ $status === $value
                            ? 'bg-blue-500 text-white'
                            : 'border border-gray-200 bg-white text-gray-600 hover:bg-gray-50 hover:text-blue-600' }}">

                    {{ $label }}

                </a>

            @endforeach

        </div>

        <!-- Filter Dropdown -->
        <div class="relative">

            <button type="button"
                id="project-filter-button"
                aria-controls="project-filter-dropdown"
                aria-expanded="false"
                onclick="toggleProjectFilter()"
                class="inline-flex items-center gap-2 rounded-md border border-gray-200 bg-white px-3 py-2 text-xs font-medium text-gray-700 transition hover:border-blue-300 hover:bg-blue-50">

                <span class="material-icon text-base">
                    filter_list
                </span>

                Filter

                @if ($category !== 'all' || $sort !== 'latest')
                    <span class="h-2 w-2 rounded-full bg-blue-500"></span>
                @endif

                <span id="project-filter-arrow"
                    class="material-icon text-base">
                    expand_more
                </span>

            </button>

            <!-- Dropdown Content -->
            <div id="project-filter-dropdown"
                class="project-filter-dropdown"
                hidden>

                <form action="{{ route('projects.index') }}"
                    method="GET">

                    <input type="hidden"
                        name="scope"
                        value="{{ $scope }}">

                    <!-- Filter Header -->
                    <div class="flex items-center justify-between border-b border-gray-100 pb-3">

                        <h3 class="text-sm font-semibold text-gray-900">
                            Filter Projects
                        </h3>

                        <button type="button"
                            aria-label="Close filters"
                            onclick="closeProjectFilter()"
                            class="text-gray-400 hover:text-gray-700">

                            <span class="material-icon text-base">
                                close
                            </span>

                        </button>

                    </div>

                    <!-- Category -->
                    <div class="mt-4">

                        <label for="filter-category"
                            class="mb-2 block text-xs font-semibold text-gray-700">

                            Category

                        </label>

                        <select name="category"
                            id="filter-category"
                            class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm outline-none focus:border-blue-500">

                            @foreach ([
                                'all' => 'All Categories',
                                'programming' => 'Programming',
                                'business' => 'Business',
                                'design' => 'Design',
                                'analytics' => 'Analytics',
                                'others' => 'Others'
                            ] as $value => $label)

                                <option value="{{ $value }}"
                                    @selected($category === $value)>

                                    {{ $label }}

                                </option>

                            @endforeach

                        </select>

                    </div>

                    <!-- Sort By -->
                    <div class="mt-5">

                        <p class="mb-3 text-xs font-semibold text-gray-700">
                            Sort By
                        </p>

                        <div class="space-y-3">

                            @foreach ([
                                'latest' => 'Newest First',
                                'oldest' => 'Oldest First',
                                'az' => 'Name (A-Z)',
                                'za' => 'Name (Z-A)'
                            ] as $value => $label)

                                <label class="flex cursor-pointer items-center gap-3 text-sm text-gray-600">

                                    <input type="radio"
                                        name="sort"
                                        value="{{ $value }}"
                                        @checked($sort === $value)
                                        class="accent-blue-500">

                                    {{ $label }}

                                </label>

                            @endforeach

                        </div>

                    </div>

                    <!-- Filter Actions -->
                    <div class="mt-5 flex gap-2 border-t border-gray-100 pt-4">

                        <a href="{{ route('projects.index', [
                                'scope' => $scope,
                                'status' => $status
                            ]) }}"
                            class="flex-1 rounded-lg border border-gray-200 px-3 py-2.5 text-center text-xs font-medium text-gray-600 transition hover:bg-gray-50">

                            Reset

                        </a>

                        <button type="submit"
                            class="flex-1 rounded-lg bg-blue-500 px-3 py-2.5 text-xs font-medium text-white transition hover:bg-blue-600">

                            Apply Filters

                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <!-- Project Results -->
    <div class="mt-4 text-xs text-gray-500">

        Showing {{ $projects->count() }}
        {{ $projects->count() === 1 ? 'project' : 'projects' }}

    </div>

            <!-- Project Grid -->
            <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

                @forelse ($projects as $project)

                    <a href="{{ route('projects.show', $project) }}"
                        onclick="event.preventDefault(); document.getElementById('project-modal-{{ $project->id }}').showModal();"
                        class="group block cursor-pointer overflow-hidden rounded-lg border border-gray-200 bg-white transition duration-200 hover:-translate-y-1 hover:border-blue-300 hover:shadow-md">

                        <!-- Thumbnail -->
                        <div class="relative h-24 overflow-hidden bg-gray-100">

                            @if ($project->thumbnail_url)

                                <img src="{{ $project->thumbnail_url }}"
                                    alt="{{ $project->title }}"
                                    class="h-full w-full object-cover">

                            @else

                                <div class="flex h-full items-center justify-center bg-blue-50 text-blue-300">

                                    <span class="material-icon text-4xl">
                                        image
                                    </span>

                                </div>

                            @endif

                            <!-- Project Status -->
                            <span class="absolute right-2 top-2 rounded-md px-2 py-1 text-[10px] font-semibold
                                {{ match ($project->status) {
                                    'recruiting' => 'bg-green-100 text-green-700',
                                    'open' => 'bg-blue-100 text-blue-700',
                                    'closed' => 'bg-gray-100 text-gray-600',
                                    default => 'bg-gray-100 text-gray-600',
                                } }}">

                                {{ ucfirst($project->status) }}

                            </span>

                        </div>

                        <!-- Project Information -->
                        <div class="p-3">

                            <h2 class="truncate text-sm font-bold text-gray-900 transition group-hover:text-blue-600">

                                {{ $project->title }}

                            </h2>

                            <p class="mt-1 line-clamp-3 h-12 text-xs leading-4 text-gray-500">

                                {{ $project->description }}

                            </p>

                            <!-- Required Skills -->
                            <div class="mt-2 flex flex-wrap gap-1.5">

                                @foreach ($project->skills ?? [] as $skill)

                                    <span class="rounded bg-blue-100 px-2 py-0.5 text-[10px] font-medium text-blue-500">

                                        {{ $skill }}

                                    </span>

                                @endforeach

                            </div>

                            <!-- Project Owner -->
                            <div class="mt-3 flex items-center gap-2">

                                <x-profile-avatar
                                    :user="$project->user"
                                    class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full border-2 border-white bg-blue-100 text-[10px] font-semibold text-blue-600">

                                    {{ mb_strtoupper(mb_substr($project->user?->name ?? 'U', 0, 1)) }}

                                </x-profile-avatar>

                                <div class="min-w-0">

                                    <p class="truncate text-[11px] font-medium text-gray-700">

                                        {{ $project->user?->name ?? 'Unknown user' }}

                                    </p>

                                    <p class="text-[10px] text-gray-400">
                                        Project Owner
                                    </p>

                                </div>

                            </div>

                            <!-- Maximum Members -->
                            <div class="mt-3 flex items-center gap-1.5 text-[11px] text-gray-500">

                                <span class="material-icon text-sm">
                                    groups
                                </span>

                                {{ 1 + $project->members_count }}/{{ $project->max_members }} members

                            </div>

                            <!-- Project Footer -->
                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 pt-3 text-[10px] text-gray-500">

                                <div class="flex items-center gap-1">

                                    <span class="material-icon text-sm">

                                        {{ $categoryIcons[$project->category] ?? 'folder' }}

                                    </span>

                                    {{ ucfirst($project->category) }}

                                </div>

                                <div class="flex items-center gap-1">

                                    <span class="material-icon text-sm">
                                        schedule
                                    </span>

                                    {{ $project->created_at?->diffForHumans() }}

                                </div>

                            </div>

                        </div>

                    </a>

                @empty


                <!-- Empty State -->
                <div class="col-span-full flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-200 bg-white px-6 py-16 text-center">

                    <div class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-blue-500">

                        <span class="material-icon text-4xl">
                            {{ $scope === 'joined' ? 'groups' : 'folder_open' }}
                        </span>

                    </div>

                    <!-- Empty State Title -->
                    <h2 class="mt-4 text-lg font-semibold text-gray-900">

                        {{ match (true) {
                            $status !== 'all' || $category !== 'all' => 'No matching projects',
                            $scope === 'mine' => 'You have no projects yet',
                            $scope === 'joined' => 'No joined projects yet',
                            default => 'No projects yet',
                        } }}

                    </h2>

                    <!-- Empty State Description -->
                    <p class="mt-2 max-w-sm text-sm leading-relaxed text-gray-500">

                        {{ match (true) {
                            $status !== 'all' || $category !== 'all' => 'Try changing your filters to find other projects.',
                            $scope === 'mine' => 'Create your first project and start collaborating with other students.',
                            $scope === 'joined' => 'Explore available projects and join a team to start collaborating.',
                            default => 'Be the first to create a project and start collaborating with other students.',
                        } }}

                    </p>

                    <!-- Empty State Action -->
                    @if ($status !== 'all' || $category !== 'all')

                        <a href="{{ route('projects.index', [
                                'scope' => $scope,
                                'sort' => $sort
                            ]) }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-600">

                            <span class="material-icon">filter_list_off</span>
                            Reset Filters

                        </a>

                    @elseif ($scope === 'joined')

                        <a href="{{ route('projects.index') }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-600">

                            <span class="material-icon">explore</span>
                            Explore Projects

                        </a>

                    @else

                        <a href="{{ route('projects.create') }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-600">

                            <span class="material-icon">add</span>
                            Create Project

                        </a>

                    @endif

                </div>

                @endforelse

            </div>

        </section>

    <!-- Right Sidebar -->
    <aside class="hidden space-y-4 xl:block">

        <div class="h-36 rounded-lg border border-gray-200 bg-white"></div>

        <div class="h-[560px] rounded-lg border border-gray-200 bg-white"></div>

        <div class="h-64 rounded-lg border border-gray-200 bg-white"></div>

    </aside>

</div>

    <!-- Project Modals -->
    @foreach ($projects as $project)
        <x-project-modal :project="$project" />
    @endforeach

<style>
    .project-modal {
        position: fixed;
        inset: 0;
        margin: auto;
        padding: 0;
        width: min(620px, calc(100% - 32px));
        max-width: 620px;
        max-height: 90vh;
        border: none;
        border-radius: 16px;
        background: white;
        color: #111827;
        overflow: hidden;
        box-shadow: 0 20px 60px rgba(0, 0, 0, 0.2);
    }

    .project-modal::backdrop {
        background: rgba(15, 23, 42, 0.55);
        backdrop-filter: blur(3px);
    }

    .project-modal-panel {
        display: flex;
        flex-direction: column;
        max-height: 90vh;
    }

    .project-modal-body {
        padding: 24px;
        overflow-y: auto;
        min-height: 0;
    }

    .project-modal-cover {
        width: 100%;
        height: 180px;
        overflow: hidden;
        border-radius: 10px;
        background: #eff6ff;
    }

    .project-modal-cover img {
        display: block;
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .project-modal-footer {
        display: flex;
        gap: 12px;
        padding: 16px 24px;
        border-top: 1px solid #e5e7eb;
        background: white;
        flex-shrink: 0;
    }

    body:has(.project-modal[open]) {
        overflow: hidden;
    }

    @media (max-width: 640px) {
        .project-modal-body {
            padding: 16px;
        }

        .project-modal-cover {
            height: 140px;
        }

        .project-modal-footer {
            padding: 16px;
        }
    }


    /* Project Card Click Animation */
    a.group:active {
        transform: scale(0.98);
    }

    /* Modal Opening Animation */
    .project-modal[open] {
        animation: projectModalOpen 0.25s cubic-bezier(0.16, 1, 0.3, 1) forwards;
    }

    /* Background Opening Animation */
    .project-modal[open]::backdrop {
        animation: projectBackdropOpen 0.25s ease-out forwards;
    }

    /* Modal Closing Animation */
    .project-modal.is-closing {
        animation: projectModalClose 0.18s ease-in forwards;
    }

    .project-modal.is-closing::backdrop {
        animation: projectBackdropClose 0.18s ease-in forwards;
    }

    /* Opening Keyframes */
    @keyframes projectModalOpen {
        from {
            opacity: 0;
            transform: translateY(20px) scale(0.95);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    /* Closing Keyframes */
    @keyframes projectModalClose {
        from {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        to {
            opacity: 0;
            transform: translateY(10px) scale(0.95);
        }
    }

    /* Background Fade In */
    @keyframes projectBackdropOpen {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    /* Background Fade Out */
    @keyframes projectBackdropClose {
        from {
            opacity: 1;
        }

        to {
            opacity: 0;
        }
    }

    /* Accessibility */
    @media (prefers-reduced-motion: reduce) {
        .project-modal[open],
        .project-modal[open]::backdrop,
        .project-modal.is-closing,
        .project-modal.is-closing::backdrop {
            animation-duration: 0.01ms;
        }
    }

    /* Project Filter Dropdown */
    .project-filter-dropdown {
        position: absolute;
        top: calc(100% + 10px);
        right: 0;
        width: 280px;
        max-width: calc(100vw - 40px);
        padding: 18px;
        z-index: 40;
        background: white;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.10);
        transform-origin: top right;
    }

    .project-filter-dropdown[hidden] {
        display: none;
    }

    .project-filter-dropdown:not([hidden]) {
        animation: projectFilterOpen 0.2s ease-out both;
    }

    #project-filter-arrow {
        transition: transform 0.2s ease;
    }

    #project-filter-arrow.is-open {
        transform: rotate(180deg);
    }

    @keyframes projectFilterOpen {
        from {
            opacity: 0;
            transform: translateY(-8px) scale(0.96);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @media (prefers-reduced-motion: reduce) {
        .project-filter-dropdown {
            animation: none !important;
        }

        #project-filter-arrow {
            transition: none;
        }
    }


    /* Edit Project Button */
    .project-edit-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 6px;
        padding: 10px 16px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        color: #475569;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.2s ease;
    }

    .project-edit-button:hover {
        background: #eff6ff;
        border-color: #93c5fd;
        color: #2563eb;
    }

    .project-edit-button:active {
        transform: scale(0.95);
    }

    /* Delete Project Button */
    .project-delete-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 10px 14px;
        border: 1px solid #fecaca;
        border-radius: 8px;
        background: white;
        color: #ef4444;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .project-delete-button:hover {
        background: #fef2f2;
        border-color: #ef4444;
    }

    .project-delete-button:active {
        transform: scale(0.95);
    }

    /* Delete Confirmation Popup */
    .delete-confirmation {
        width: min(420px, calc(100% - 32px));
        max-width: 420px;
    }

    .delete-confirmation-panel {
        padding: 28px;
        text-align: center;
    }

    .delete-confirmation-icon {
        display: flex;
        align-items: center;
        justify-content: center;
        width: 64px;
        height: 64px;
        margin: 0 auto;
        border-radius: 50%;
        background: #fef2f2;
        color: #ef4444;
    }

    .delete-confirmation-icon .material-icon {
        font-size: 32px;
    }

    @media (prefers-reduced-motion: reduce) {
        .project-edit-button,
        .project-delete-button {
            transition: none;
        }
    }

    /* Project Scope Tab Animation */
    .project-scope-tab {
        transition: color 0.2s ease,
                    border-color 0.2s ease,
                    transform 0.2s ease;
    }

    .project-scope-tab:active {
        transform: scale(0.97);
    }

    @media (prefers-reduced-motion: reduce) {
        .project-scope-tab {
            transition: none;
        }
    }
</style>


<script>
    function closeProjectModal(modal) {
        if (!modal.open || modal.classList.contains('is-closing')) {
            return;
        }

        modal.classList.add('is-closing');

        function finishClosing() {
            modal.close();
            modal.classList.remove('is-closing');
        }

        modal.addEventListener('animationend', function (event) {
            if (event.target === modal && !event.pseudoElement) {
                finishClosing();
            }
        }, { once: true });

        // Fallback jika animasi tidak selesai
        setTimeout(() => {
            if (modal.classList.contains('is-closing')) {
                finishClosing();
            }
        }, 250);
    }

    document.querySelectorAll('.project-modal').forEach(modal => {
        modal.addEventListener('cancel', function (event) {
            event.preventDefault();
            closeProjectModal(modal);
        });
    });

    // Open and close project filter
    function toggleProjectFilter() {
        const dropdown = document.getElementById(
            'project-filter-dropdown'
        );

        const arrow = document.getElementById(
            'project-filter-arrow'
        );

        const button = document.getElementById(
            'project-filter-button'
        );

        dropdown.hidden = !dropdown.hidden;

        arrow.classList.toggle(
            'is-open',
            !dropdown.hidden
        );

        button.setAttribute(
            'aria-expanded',
            String(!dropdown.hidden)
        );
    }

    // Close project filter
    function closeProjectFilter() {
        const dropdown = document.getElementById(
            'project-filter-dropdown'
        );

        const arrow = document.getElementById(
            'project-filter-arrow'
        );

        const button = document.getElementById(
            'project-filter-button'
        );

        dropdown.hidden = true;
        arrow.classList.remove('is-open');
        button.setAttribute('aria-expanded', 'false');
    }

    // Close when clicking outside
    document.addEventListener('click', function (event) {
        const dropdown = document.getElementById(
            'project-filter-dropdown'
        );

        const button = document.getElementById(
            'project-filter-button'
        );

        if (
            !dropdown.hidden &&
            !dropdown.contains(event.target) &&
            !button.contains(event.target)
        ) {
            closeProjectFilter();
        }
    });

    // Close when pressing Escape
    document.addEventListener('keydown', function (event) {
        const dropdown = document.getElementById(
            'project-filter-dropdown'
        );

        if (event.key === 'Escape' && !dropdown.hidden) {
            closeProjectFilter();

            document.getElementById(
                'project-filter-button'
            ).focus();
        }
    });

    function openDeleteConfirmation(projectId) {
        const confirmation = document.getElementById(
            `delete-project-${projectId}`
        );

        if (confirmation && !confirmation.open) {
            confirmation.showModal();
        }
    }

    // Leave Confirmation (NEW)
    function openLeaveConfirmation(projectId) {
        const confirmation = document.getElementById(
            `leave-project-${projectId}`
        );

        if (confirmation && !confirmation.open) {
            confirmation.showModal();
        }
    }
</script>

@endsection
