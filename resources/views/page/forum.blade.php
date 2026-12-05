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
        <a href="{{ route('forum.create-forum') }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
            <span class="material-icon">add</span>
            Create Forum
        </a>
    </div>

    
<!-- Navigation -->
<div class="border-b border-gray-200">
    <div class="flex items-center gap-6">

        @php
            $tabs = [
                'discover' => 'Discover',
                'joined' => 'Joined',
                'mine' => 'My Forums',
            ];

            if (auth()->check()) {
                $tabs['invitations'] = 'Invitations';
            }
        @endphp

        @foreach ($tabs as $value => $label)

            <a href="{{ route('forum.index', [
                'tab' => $value,
                'search' => $search,
                'category' => $category,
                'sort' => $sort,
            ]) }}"
                class="inline-flex items-center gap-1.5 border-b-2 pb-3 text-sm font-medium transition
                {{ $tab === $value
                    ? 'border-blue-600 text-blue-600'
                    : 'border-transparent text-gray-500 hover:text-gray-900' }}">

                {{ $label }}

                @if ($value === 'invitations' && $pendingInvitationCount > 0)
                    <span class="inline-flex min-w-5 items-center justify-center rounded-full bg-blue-600 px-1.5 py-0.5 text-[10px] font-semibold text-white">
                        {{ $pendingInvitationCount }}
                    </span>
                @endif

            </a>

        @endforeach

    </div>
</div>

<!-- Success Message -->
@if (session('success'))
    <div class="flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
        <span class="material-icon">check_circle</span>
        {{ session('success') }}
    </div>
@endif

<!-- Error Message -->
@if (session('error'))
    <div class="flex items-center gap-3 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">

        <span class="material-icon">error</span>

        {{ session('error') }}

    </div>
@endif

@if ($tab === 'invitations' && auth()->check())

    @include('components.forum-received-invitations')

@else

<!-- Search and Filters -->
<section class="space-y-4">

    <!-- Search Form -->
    <form action="{{ route('forum.index') }}"
        method="GET"
        class="flex items-center gap-2">

        <input type="hidden" name="tab" value="{{ $tab }}">
        <input type="hidden" name="category" value="{{ $category }}">
        <input type="hidden" name="sort" value="{{ $sort }}">

        <div class="relative flex-1">

            <span class="material-icon absolute left-4 top-1/2 -translate-y-1/2 text-xl text-gray-400">
                search
            </span>

            <input type="text"
                name="search"
                value="{{ $search }}"
                maxlength="100"
                placeholder="Search forums..."
                class="w-full rounded-xl border border-gray-200 bg-white py-3 pl-12 pr-4 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

        </div>

        <button type="submit"
            class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-medium text-white transition hover:bg-blue-700">
            Search
        </button>

        @if ($search !== '')
            <a href="{{ route('forum.index', [
                'tab' => $tab,
                'category' => $category,
                'sort' => $sort,
            ]) }}"
                class="rounded-xl border border-gray-200 px-3 py-3 text-gray-500 transition hover:bg-gray-100"
                aria-label="Clear search">

                <span class="material-icon">close</span>

            </a>
        @endif

    </form>

    <!-- Categories and Sorting -->
    <div class="flex flex-col gap-4 lg:flex-row lg:items-center lg:justify-between">

        <!-- Category Filtering -->
        <div class="flex flex-wrap items-center gap-2">

            @php
                $categories = [
                    'all' => 'All',
                    'academic' => 'Academic',
                    'technology' => 'Technology',
                    'business' => 'Business',
                    'design' => 'Design',
                    'others' => 'Others',
                ];
            @endphp

            @foreach ($categories as $value => $label)

                <a href="{{ route('forum.index', [
                    'tab' => $tab,
                    'search' => $search,
                    'category' => $value,
                    'sort' => $sort,
                ]) }}"
                    class="rounded-lg px-4 py-2 text-sm font-medium transition
                    {{ $category === $value
                        ? 'bg-blue-600 text-white hover:bg-blue-700'
                        : 'border border-gray-200 bg-white text-gray-600 hover:bg-gray-50' }}">

                    {{ $label }}

                </a>

            @endforeach

        </div>

        <!-- Sorting -->
        <form action="{{ route('forum.index') }}"
            method="GET"
            class="flex items-center gap-2 self-start lg:self-auto">

            <input type="hidden" name="tab" value="{{ $tab }}">
            <input type="hidden" name="search" value="{{ $search }}">
            <input type="hidden" name="category" value="{{ $category }}">

            <label for="sort"
                class="whitespace-nowrap text-sm text-gray-500">
                Sort by
            </label>

            <select id="sort"
                name="sort"
                onchange="this.form.submit()"
                class="rounded-lg border border-gray-200 bg-white px-3 py-2 text-sm text-gray-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                <option value="active" @selected($sort === 'active')>
                    Most Active
                </option>

                <option value="members" @selected($sort === 'members')>
                    Most Members
                </option>

                <option value="recent" @selected($sort === 'recent')>
                    Recently Created
                </option>

            </select>

        </form>

    </div>

    <!-- Results Count -->
    <p class="text-xs text-gray-500">
        {{ $forums->total() }}
        {{ Str::plural('forum', $forums->total()) }} found
    </p>

</section>
    


<!-- Dynamic Forum Cards -->
<section class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-3">

    @forelse ($forums as $forum)

        <article class="group/card relative flex cursor-pointer flex-col rounded-xl border border-gray-200 bg-white p-5 transition hover:border-blue-300 hover:shadow-md focus-within:border-blue-300">

            <!-- Icon and Visibility -->
            <div class="flex items-start justify-between">

                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <span class="material-icon text-2xl">
                        {{ $forum->icon }}
                    </span>
                </div>

                <div class="flex items-center gap-2">
                    @if ($forum->visibility === 'public')

                        <span class="inline-flex items-center gap-1 rounded-full bg-green-50 px-2.5 py-1 text-xs font-medium text-green-700">
                            <span class="material-icon text-sm">public</span>
                            Public
                        </span>

                    @else

                        <span class="inline-flex items-center gap-1 rounded-full bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                            <span class="material-icon text-sm">lock</span>
                            Private
                        </span>

                    @endif

                    <span aria-hidden="true" class="material-icon text-gray-400 transition group-hover/card:-translate-y-0.5 group-hover/card:translate-x-0.5 group-hover/card:text-blue-600">
                        arrow_outward
                    </span>
                </div>

            </div>

            <!-- Forum Information -->
            <div class="mt-4">
                <h3 class="break-words text-base font-semibold text-gray-900">
                    <a href="{{ route('forum.show', $forum) }}"
                        class="transition after:absolute after:inset-0 after:z-10 after:rounded-xl focus-visible:after:outline-2 focus-visible:after:outline-blue-600 group-hover/card:text-blue-600">

                        {{ $forum->name }}

                    </a>
                </h3>

                <p class="mt-2 line-clamp-2 break-words text-sm leading-5 text-gray-500">
                    {{ $forum->description }}
                </p>
            </div>

            <!-- Category -->
            <div class="mt-4 flex flex-wrap gap-2">

                <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                    {{ ucfirst($forum->category) }}
                </span>

            </div>

            <!-- Forum Statistics -->
            <div class="mt-4 flex items-center gap-4 text-xs text-gray-500">

                <div class="flex items-center gap-1.5">
                    <span class="material-icon text-base">groups</span>

                    <span>
                        {{ $forum->members_count }}
                        {{ Str::plural('member', $forum->members_count) }}
                    </span>
                </div>

                <div class="flex items-center gap-1.5">
                    <span class="material-icon text-base">article</span>

                    <span>
                        {{ $forum->posts_count }}
                        {{ Str::plural('post', $forum->posts_count) }}
                    </span>
                </div>

            </div>

           
        <!-- Forum Actions -->
        <div class="relative z-20 mt-auto cursor-default pt-5">
            <div class="border-t border-gray-100 pt-4">

                @auth

                    @if (auth()->id() == $forum->user_id)

                <!-- Owner -->
                <div class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-50 px-4 py-2.5 text-sm font-medium text-blue-600">
                    <span class="material-icon text-lg">verified</span>
                    Owner
                </div>

            @elseif ($forum->is_joined)

                <!-- Leave Forum -->
                <form action="{{ route('forum.leave', $forum) }}"
                    method="POST"
                    data-forum-name="{{ $forum->name }}"
                    data-visibility="{{ $forum->visibility }}"
                    onsubmit="openLeaveForumModal(this); return false;">

                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="group/leave flex w-full items-center justify-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">

                        <span class="material-icon text-lg">
                            check_circle
                        </span>

                        <span class="group-hover/leave:hidden">
                            Joined
                        </span>

                        <span class="hidden group-hover/leave:inline">
                            Leave Forum
                        </span>

                    </button>

                </form>

            @elseif ($forum->visibility === 'public')

                <!-- Join Forum -->
                <form action="{{ route('forum.join', $forum) }}"
                    method="POST">

                    @csrf

                    <button type="submit"
                        class="flex w-full items-center justify-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">

                        <span class="material-icon text-lg">
                            group_add
                        </span>

                        Join Forum

                    </button>

                </form>

                @else

                    <!-- Private Forum -->
                    <div class="flex w-full items-center justify-center gap-2 rounded-lg bg-gray-100 px-4 py-2.5 text-sm font-medium text-gray-500">

                        <span class="material-icon text-lg">
                            lock
                        </span>

                        Private Forum

                    </div>

                @endif

                @else

                    <!-- Guest -->
                    <a href="{{ route('login') }}"
                        class="block w-full rounded-lg bg-blue-600 px-4 py-2.5 text-center text-sm font-medium text-white transition hover:bg-blue-700">

                        Sign In to Join

                    </a>

                @endauth

            </div>
        </div>

        </article>

    @empty

        <!-- Empty State -->
        <div class="col-span-full rounded-xl border border-dashed border-gray-200 bg-white px-6 py-12 text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                <span class="material-icon text-3xl">forum</span>
            </div>

            <h3 class="mt-4 font-semibold text-gray-900">
                No forums found
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                Discover new communities or create your own forum.
            </p>

            @auth
                <a href="{{ route('forum.create-forum') }}"
                    class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">

                    <span class="material-icon text-lg">add</span>
                    Create Forum

                </a>
            @endauth

        </div>

    @endforelse

    </section>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $forums->links() }}
    </div>

    @endif

    </div>

</div>

@include('components.forum-leave-modal')

@endsection
