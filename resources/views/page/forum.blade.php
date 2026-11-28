@extends('layout.app')

@section('title', 'Forum | Karsa')

@section('content')

<div class="space-y-6">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Forum
            </h1>
            <p class="mt-1 text-sm text-gray-500">
                Find communities, share ideas, and collaborate with others.
            </p>
        </div>

        <!-- button -->
        <a href="forum/create-forum" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
            <span class="material-icon">add</span>
            Create Forum
        </a>
    </div>

    <!-- navigation -->
    <div class="border-b border-gray-200">
        <div class="flex items-center gap-6">
            <button type="button" class="border-b-2 border-blue-600 pb-3 text-sm font-medium text-blue-600">
                Discover
            </button>
            <button type="button" class="border-b-2 border-transparent pb-3 text-sm font-medium text-gray-500 transition hover:text-gray-900">
                Joined
            </button>
            <button type="button" class="border-b-2 border-transparent pb-3 text-sm font-medium text-gray-500 transition hover:text-gray-900">
                My Forums
            </button>
        </div>
    </div>

    <!-- search/filter -->
    <section class="space-y-4">
        <div class="relative">
            <span class="material-icon absolute left-4 top-1/2 -translate-y-1/2 text-xl text-gray-400">
                search
            </span>
            <input type="text" placeholder="Search forums..." class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-12 pr-4 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>

        <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">
            <div class="flex flex-wrap items-center gap-2">
                <button type="button"
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                    All
                </button>
                <button type="button"
                    class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    Academic
                </button>
                <button type="button"
                    class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    Technology
                </button>
                <button type="button"
                    class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    Business
                </button>
                <button type="button"
                    class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    Design
                </button>
                <button type="button"
                    class="rounded-lg border border-gray-200 bg-white px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                    Others
                </button>
            </div>

            <div class="flex items-center gap-2 self-start lg:self-auto">
                <span class="text-sm text-gray-500 whitespace-nowrap">
                    Sort by
                </span>
                <select class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                    <option value="active">Most Active</option>
                    <option value="members">Most Members</option>
                    <option value="recent">Recently Created</option>
                </select>
            </div>
        </div>
    </section>

    <!-- forum -->
    <section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">
        <!-- card -->
        <article class="rounded-xl border border-gray-200 bg-white p-5 transition hover:border-blue-200 hover:shadow-sm">
            <div class="flex items-start justify-between">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <span class="material-icon text-2xl">code</span>
                </div>

                <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                    <span class="material-icon text-sm">public</span>
                    Public
                </span>
            </div>

            <div class="mt-4">
                <h3 class="text-base font-semibold text-gray-900">
                    Programming Hub
                </h3>

                <p class="mt-2 line-clamp-2 text-sm leading-5 text-gray-500">
                    A community for programmers to learn, solve problems, share knowledge, and discuss everything about coding.
                </p>
            </div>

            <div class="mt-4 flex flex-wrap gap-2">
                <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                    Technology
                </span>

                <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                    Programming
                </span>
            </div>

            <div class="mt-4 flex items-center gap-4 text-xs text-gray-500">
                <div class="flex items-center gap-1.5">
                    <span class="material-icon text-base">groups</span>
                    <span>128 members</span>
                </div>

                <div class="flex items-center gap-1.5">
                    <span class="h-2 w-2 rounded-full bg-green-500"></span>
                    <span>12 active</span>
                </div>
            </div>

            <div class="mt-5 border-t border-gray-100 pt-4">
                <button type="button" class="w-full rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                    Join Forum
                </button>
            </div>
        </article>
    </section>
</div>

@endsection
