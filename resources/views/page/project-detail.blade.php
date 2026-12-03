
@extends('layout.focus')

@section('title', $project->title . ' | Karsa')

@section('content')

@php
    $memberCount = 1;
    $maxMembers = $project->max_members;
    $availableSlots = max(0, $maxMembers - $memberCount);

    $progress = min(100, ($memberCount / max(1, $maxMembers)) * 100);

    $isOwner = auth()->check()
        && auth()->id() == $project->user_id;

    $isFull = $memberCount >= $maxMembers;

    $statusColor = match ($project->status) {
        'recruiting' => 'bg-green-100 text-green-700',
        'open' => 'bg-blue-100 text-blue-700',
        'closed' => 'bg-gray-100 text-gray-600',
        default => 'bg-gray-100 text-gray-600',
    };
@endphp

<div class="mx-auto px-4 py-8 sm:px-6"
    style="max-width: 1200px; margin: 0 auto;">

    <!-- Back Navigation -->
    <a href="{{ route('projects.index') }}"
        class="mb-6 inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-blue-600">

        <span class="material-icon">arrow_back</span>
        Back to Projects

    </a>

    <!-- Main Layout -->
    <div class="grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_320px]">

        <!-- Main Content -->
        <div class="min-w-0 space-y-6">

            <!-- Project Header -->
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white">

                <!-- Cover Image -->
                <div class="relative overflow-hidden bg-gray-100"style="height: 240px;">

                    @if ($project->thumbnail && file_exists(public_path('storage/' . $project->thumbnail)))

                        <img src="{{ asset('storage/' . $project->thumbnail) }}"
                            alt="{{ $project->title }}"
                            class="h-full w-full object-cover"
                            style="width: 100%; height: 100%; object-fit: cover;">

                    @else

                        <div class="flex h-full items-center justify-center bg-blue-50 text-blue-300">

                            <span class="material-icon text-5xl">
                                image
                            </span>

                        </div>

                    @endif

                    <span class="absolute right-4 top-4 rounded-lg px-3 py-1.5 text-xs font-semibold {{ $statusColor }}">

                        {{ ucfirst($project->status) }}

                    </span>

                </div>

                <!-- Project Information -->
                <div class="p-6">

                    <span class="text-sm font-medium text-blue-600">

                        {{ ucfirst($project->category) }}

                    </span>

                    <h1 class="mt-2 break-words text-3xl font-bold tracking-tight text-gray-900">

                        {{ $project->title }}

                    </h1>

                    <!-- Project Owner -->
                    <div class="mt-5 flex flex-wrap items-center justify-between gap-4">

                        <div class="flex items-center gap-3">

                            <div class="flex h-11 w-11 items-center justify-center rounded-full bg-blue-100 text-blue-600">

                                <span class="material-icon">
                                    person
                                </span>

                            </div>

                            <div>

                                <p class="text-sm font-semibold text-gray-900">

                                    {{ $project->user?->name ?? 'Unknown user' }}

                                </p>

                                <p class="text-xs text-gray-500">

                                    {{ $project->user?->major ?? 'Student account' }}

                                </p>

                            </div>

                        </div>

                        <div class="flex items-center gap-1 text-xs text-gray-400">

                            <span class="material-icon text-base">
                                schedule
                            </span>

                            {{ $project->created_at?->diffForHumans() }}

                        </div>

                    </div>

                    <!-- Project Actions -->
                    <div class="mt-6 flex flex-wrap gap-3 border-t border-gray-100 pt-5">

                        @if ($isOwner)

                            <div class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-blue-50 px-5 py-3 text-sm font-medium text-blue-600">

                                <span class="material-icon">
                                    verified_user
                                </span>

                                You own this project

                            </div>

                        @elseif ($project->status === 'closed')

                            <button type="button"
                                disabled
                                class="flex-1 cursor-not-allowed rounded-lg bg-gray-100 px-5 py-3 text-sm font-medium text-gray-400">

                                Project Closed

                            </button>

                        @elseif ($isFull)

                            <button type="button"
                                disabled
                                class="flex-1 cursor-not-allowed rounded-lg bg-gray-100 px-5 py-3 text-sm font-medium text-gray-400">

                                Project Full

                            </button>

                        @elseif (auth()->guest())

                            <a href="{{ route('login') }}"
                                class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-blue-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-600">

                                <span class="material-icon">
                                    person_add
                                </span>

                                Sign In to Join

                            </a>

                        @else

                            <button type="button"
                                onclick="showProjectNotice('Join Project is coming soon.')"
                                class="flex flex-1 items-center justify-center gap-2 rounded-lg bg-blue-500 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-600">

                                <span class="material-icon">
                                    person_add
                                </span>

                                Join Project

                            </button>

                        @endif

                        <!-- Share Project -->
                        <button type="button"
                            aria-label="Share project"
                            onclick="shareProject()"
                            class="flex items-center justify-center rounded-lg border border-gray-200 px-4 py-3 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600">

                            <span class="material-icon">
                                share
                            </span>

                        </button>

                    </div>

                    <p id="project-notice"
                        role="status"
                        class="mt-3 hidden text-sm text-blue-600">
                    </p>

                </div>

            </section>

            <!-- About Project -->
            <section class="rounded-xl border border-gray-200 bg-white p-6">

                <div class="mb-4 flex items-center gap-3">

                    <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">

                        <span class="material-icon">
                            description
                        </span>

                    </div>

                    <h2 class="text-lg font-semibold text-gray-900">

                        About this project

                    </h2>

                </div>

                <p class="whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $project->description }}</p>

                <!-- Required Skills -->
                <div class="mt-6 border-t border-gray-100 pt-6">

                    <h3 class="mb-3 text-sm font-semibold text-gray-900">

                        Required Skills

                    </h3>

                    <div class="flex flex-wrap gap-2">

                        @forelse ($project->skills ?? [] as $skill)

                            <span class="rounded-md bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-600">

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

        </div>

        <!-- Right Sidebar -->
        <aside class="space-y-6">

            <!-- Team Members -->
            <section class="rounded-xl border border-gray-200 bg-white p-5">

                <div class="flex items-center justify-between">

                    <h2 class="font-semibold text-gray-900">

                        Team Members

                    </h2>

                    <span class="text-sm font-semibold text-blue-600">

                        {{ $memberCount }}/{{ $maxMembers }}

                    </span>

                </div>

                <!-- Member Progress Bar -->
                <div class="mt-4 h-2 overflow-hidden rounded-full bg-gray-100">

                    <div class="h-full rounded-full bg-blue-500"
                        style="width: {{ $progress }}%">
                    </div>

                </div>

                <p class="mt-2 text-xs text-gray-500">

                    {{ $availableSlots }} spots available

                </p>

                <!-- Project Owner -->
                <div class="mt-5 flex items-center gap-3">

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600">

                        <span class="material-icon">
                            person
                        </span>

                    </div>

                    <div class="min-w-0 flex-1">

                        <p class="truncate text-sm font-medium text-gray-900">

                            {{ $project->user?->name ?? 'Unknown user' }}

                        </p>

                        <p class="text-xs text-gray-500">

                            Project Owner

                        </p>

                    </div>

                    <span class="rounded-md bg-blue-50 px-2 py-1 text-[10px] font-medium text-blue-600">

                        Owner

                    </span>

                </div>

                <div class="mt-5 border-t border-gray-100 pt-4">

                    <p class="text-xs leading-relaxed text-gray-400">

                        Projects support a maximum of 10 members,
                        including the project owner.

                    </p>

                </div>

            </section>

            <!-- Project Details -->
            <section class="rounded-xl border border-gray-200 bg-white p-5">

                <h2 class="mb-5 font-semibold text-gray-900">

                    Project Details

                </h2>

                <div class="space-y-5">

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

                    <!-- Maximum Members -->
                    <div class="flex items-start gap-3">

                        <span class="material-icon text-gray-400">
                            groups
                        </span>

                        <div>

                            <p class="text-xs text-gray-500">
                                Maximum Members
                            </p>

                            <p class="mt-1 text-sm font-medium text-gray-900">

                                {{ $maxMembers }} members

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
                                Created
                            </p>

                            <p class="mt-1 text-sm font-medium text-gray-900">

                                {{ $project->created_at?->format('F d, Y') }}

                            </p>

                        </div>

                    </div>

                    <!-- Project Status -->
                    <div class="flex items-start gap-3">

                        <span class="material-icon text-gray-400">
                            info
                        </span>

                        <div>

                            <p class="text-xs text-gray-500">
                                Project Status
                            </p>

                            <span class="mt-1 inline-block rounded-md px-2 py-1 text-xs font-medium {{ $statusColor }}">

                                {{ ucfirst($project->status) }}

                            </span>

                        </div>

                    </div>

                </div>

            </section>

        </aside>

    </div>

</div>

<script>
    function showProjectNotice(message) {
        const notice = document.getElementById('project-notice');

        notice.textContent = message;
        notice.classList.remove('hidden');
    }

    async function shareProject() {
        try {
            await navigator.clipboard.writeText(window.location.href);

            showProjectNotice('Project link copied successfully!');
        } catch (error) {
            showProjectNotice('Unable to copy the link. Please copy the URL manually.');
        }
    }
</script>

@endsection
