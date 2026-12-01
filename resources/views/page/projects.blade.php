
@extends('layout.app')

@section('title', 'Projects | Karsa')

@section('content')

@php
    $projects = [
        [
            'title' => 'Case Data Analytics',
            'description' => 'Ask questions, share knowledge, and find students to collaborate on assignments and projects.',
            'image' => 'analytics.jpg',
            'tags' => ['EDA', 'Analytics', 'Power BI'],
            'category' => 'Data Analytics',
            'icon' => 'analytics',
        ],
        [
            'title' => 'Mobile App For Campus',
            'description' => 'A mobile app to connect students on campus.',
            'image' => 'mobile-app.jpg',
            'tags' => ['Python', 'UI/UX', 'React'],
            'category' => 'Mobile Development',
            'icon' => 'smartphone',
        ],
        [
            'title' => 'MR.COFFEE Website',
            'description' => 'A coffee shop website prototype with menu, rewards, and online order.',
            'image' => 'website.png',
            'tags' => ['HTML', 'CSS', 'JavaScript'],
            'category' => 'Web Development',
            'icon' => 'code',
        ],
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

        <!-- Navigation and Filter -->
        <div class="mt-5 flex flex-wrap items-center justify-between gap-3">

            <div class="flex flex-wrap items-center gap-2">

                <button type="button"
                    class="flex items-center gap-2 rounded-md bg-blue-500 px-3 py-2 text-xs font-medium text-white">

                    All Projects

                </button>

                @foreach (['Open', 'Recruiting', 'Closed'] as $status)

                    <button type="button"
                        class="rounded-md border border-gray-200 bg-white px-3 py-2 text-xs text-gray-600 transition hover:bg-gray-50">

                        {{ $status }}

                    </button>

                @endforeach

            </div>

            <button type="button"
                class="inline-flex items-center gap-2 rounded-md border border-gray-200 bg-white px-3 py-2 text-xs font-medium text-gray-700 transition hover:bg-gray-50">

                <span class="material-icon text-base">filter_list</span>
                Filter
                <span class="material-icon text-base">expand_more</span>

            </button>

        </div>

        <!-- Project Grid -->
        <div class="mt-5 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3">

            @for ($i = 0; $i < 3; $i++)

                @foreach ($projects as $project)

                    <article class="overflow-hidden rounded-lg border border-gray-200 bg-white transition hover:shadow-md">

                        <!-- Thumbnail -->
                        <div class="h-24 overflow-hidden bg-gray-200">

                            @if (file_exists(public_path('image/' . $project['image'])))

                                    <img src="{{ asset('image/' . $project['image']) }}"
                                    alt="{{ $project['title'] }}"
                                    class="h-full w-full object-cover">

                            @else

                                <div class="flex h-full items-center justify-center text-gray-400">
                                    <span class="material-icon text-4xl">image</span>
                                </div>

                            @endif

                        </div>

                        <!-- Project Information -->
                        <div class="p-3">

                            <h2 class="truncate text-sm font-bold text-gray-900">
                                {{ $project['title'] }}
                            </h2>

                            <p class="mt-1 line-clamp-3 h-12 text-xs leading-4 text-gray-500">
                                {{ $project['description'] }}
                            </p>

                            <!-- Tags -->
                            <div class="mt-2 flex flex-wrap gap-1.5">

                                @foreach ($project['tags'] as $tag)

                                    <span class="rounded bg-blue-100 px-2 py-0.5 text-[10px] font-medium text-blue-500">
                                        {{ $tag }}
                                    </span>

                                @endforeach

                            </div>

                            <!-- Members -->
                            <div class="mt-3 flex items-center gap-2">

                                <div class="flex -space-x-2">

                                    @for ($member = 1; $member <= 3; $member++)

                                        <div class="flex h-7 w-7 items-center justify-center rounded-full border-2 border-white bg-gray-200 text-gray-500">
                                            <span class="material-icon text-sm">person</span>
                                        </div>

                                    @endfor

                                </div>

                                <span class="text-[11px] text-gray-500">
                                    3/5 members
                                </span>

                            </div>

                            <!-- Project Footer -->
                            <div class="mt-3 flex flex-wrap items-center justify-between gap-2 text-[10px] text-gray-500">

                                <div class="flex items-center gap-1">

                                    <span class="material-icon text-sm">
                                        {{ $project['icon'] }}
                                    </span>

                                    {{ $project['category'] }}

                                </div>

                                <div class="flex items-center gap-1">
                                    <span class="material-icon text-sm">schedule</span>
                                    2 weeks ago
                                </div>

                            </div>

                        </div>

                    </article>

                @endforeach

            @endfor

        </div>

    </section>

    <!-- Right Sidebar -->
    <aside class="hidden space-y-4 xl:block">

        <div class="h-36 rounded-lg border border-gray-200 bg-white"></div>

        <div class="h-[560px] rounded-lg border border-gray-200 bg-white"></div>

        <div class="h-64 rounded-lg border border-gray-200 bg-white"></div>

    </aside>

</div>

@endsection
