@extends('layout.app')

@section('title', $forum->name . ' | Karsa')

@section('content')

<div class="mx-auto max-w-5xl space-y-6">

    <!-- Back Button -->
    <a href="{{ route('forum.index') }}"
        class="inline-flex items-center gap-2 text-sm text-gray-500 transition hover:text-gray-900">

        <span class="material-icon">arrow_back</span>
        Back to Forums

    </a>

    <!-- Success Message -->
    @if (session('success'))
        <div class="rounded-xl border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Message -->
    @if (session('error'))
        <div class="rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <!-- Forum Header -->
    <section class="rounded-2xl border border-gray-200 bg-white">

        <!-- Cover -->
        <div class="h-28 rounded-t-2xl bg-gradient-to-r from-blue-100 via-blue-50 to-indigo-100 sm:h-36">
        </div>

        <div class="px-6 pb-6">

            <!-- Icon and Actions -->
            <div class="flex items-end justify-between">

                <div class="-mt-9 flex h-20 w-20 items-center justify-center rounded-2xl border-4 border-white bg-blue-100 text-blue-600 shadow-sm">

                    <span class="material-icon" style="font-size: 36px;">
                        {{ $forum->icon }}
                    </span>

                </div>

                <div class="flex items-center gap-2 pt-4">

                    @auth

                        @if ($isOwner)

                            <!-- Owner Badge -->
                            <span class="inline-flex items-center gap-2 rounded-lg bg-blue-50 px-4 py-2.5 text-sm font-medium text-blue-600">

                                <span class="material-icon">verified</span>
                                Owner

                            </span>

                            <!-- Edit Forum Button -->
                            <a href="{{ route('forum.edit', $forum) }}"
                                class="inline-flex items-center gap-2 rounded-lg border border-gray-200 bg-white px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600">

                                <span class="material-icon">edit</span>
                                Edit Forum

                            </a>

                            <!-- Owner More Actions -->
                            <details id="forum-owner-menu" class="relative">

                                <summary
                                    aria-label="More forum actions"
                                    class="flex h-11 w-11 cursor-pointer list-none items-center justify-center rounded-lg border border-gray-200 bg-white text-gray-600 transition hover:bg-gray-50 [&::-webkit-details-marker]:hidden">

                                    <span class="material-icon">more_vert</span>

                                </summary>

                                <div class="absolute right-0 top-full z-30 mt-2 w-48 overflow-hidden rounded-xl border border-gray-200 bg-white p-1.5 shadow-lg">

                                    <button type="button"
                                        onclick="openDeleteForumModal()"
                                        class="flex w-full items-center gap-3 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-red-600 transition hover:bg-red-50">

                                        <span class="material-icon">delete</span>

                                        Delete Forum

                                    </button>

                                </div>

                            </details>


                        @elseif ($isJoined)

                            <form action="{{ route('forum.leave', $forum) }}"
                                method="POST"
                                data-forum-name="{{ $forum->name }}"
                                data-visibility="{{ $forum->visibility }}"
                                onsubmit="openLeaveForumModal(this); return false;">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="group flex items-center gap-2 rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">

                                    <span class="material-icon">check_circle</span>

                                    <span class="group-hover:hidden">
                                        Joined
                                    </span>

                                    <span class="hidden group-hover:inline">
                                        Leave Forum
                                    </span>

                                </button>

                            </form>

                        @elseif ($forum->visibility === 'public')

                            <form action="{{ route('forum.join', $forum) }}" method="POST">

                                @csrf

                                <button type="submit"
                                    class="flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">

                                    <span class="material-icon">group_add</span>
                                    Join Forum

                                </button>

                            </form>

                        @endif

                    @else

                        <a href="{{ route('login') }}"
                            class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            Sign In to Join
                        </a>

                    @endauth

                </div>

            </div>

            <!-- Forum Information -->
            <div class="mt-4">

                <h1 class="break-words text-2xl font-bold tracking-tight text-gray-900">
                    {{ $forum->name }}
                </h1>

                <p class="mt-2 whitespace-pre-line break-words text-sm leading-6 text-gray-500">{{ $forum->description }}</p>

            </div>

            <!-- Forum Metadata -->
            <div class="mt-5 flex flex-wrap items-center gap-4 text-sm text-gray-500">

                <span class="flex items-center gap-1.5">
                    <span class="material-icon">groups</span>
                    {{ $forum->members_count }}
                    {{ Str::plural('member', $forum->members_count) }}
                </span>

                <span class="flex items-center gap-1.5">
                    <span class="material-icon">article</span>
                    {{ $forum->posts_count }}
                    {{ Str::plural('post', $forum->posts_count) }}
                </span>

                <span class="flex items-center gap-1.5">
                    <span class="material-icon">
                        {{ $forum->visibility === 'public' ? 'public' : 'lock' }}
                    </span>
                    {{ ucfirst($forum->visibility) }}
                </span>

                <span class="rounded-md bg-gray-100 px-2.5 py-1 text-xs font-medium text-gray-600">
                    {{ ucfirst($forum->category) }}
                </span>

            </div>

        </div>

    </section>

    <!-- Forum Navigation -->
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200">

        <nav class="flex items-center gap-6" aria-label="Forum sections">
            @foreach (['posts' => 'Posts', 'members' => 'Members', 'about' => 'About'] as $value => $label)
                <a href="{{ route('forum.show', ['forum' => $forum, 'tab' => $value]) }}"
                    @if ($tab === $value) aria-current="page" @endif
                    class="border-b-2 pb-3 text-sm font-medium transition {{ $tab === $value ? 'border-blue-600 text-blue-600' : 'border-transparent text-gray-500 hover:text-gray-900' }}">
                    {{ $label }}
                </a>
            @endforeach
        </nav>

        @if ($tab === 'posts' && ($isOwner || $isJoined))

            <button type="button"
                disabled
                title="Forum post creation is not available yet"
                class="mb-3 flex cursor-not-allowed items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white opacity-50">

                <span class="material-icon">add</span>
                Create Post

            </button>

        @endif

    </div>

    @if ($tab === 'posts')
    <!-- Forum Posts -->
    <section class="space-y-4">

        @forelse ($posts as $post)

            <article class="rounded-xl border border-gray-200 bg-white p-5 transition hover:border-blue-200 hover:shadow-sm">

                <!-- Author -->
                <div class="flex items-center gap-3">

                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600">
                        <span class="material-icon">person</span>
                    </div>

                    <div class="min-w-0">

                        <p class="truncate text-sm font-semibold text-gray-900">
                            {{ $post->user?->name ?? 'Unknown User' }}
                        </p>

                        <p class="text-xs text-gray-400">
                            {{ $post->user?->major }}
                            &middot;
                            {{ $post->created_at->diffForHumans() }}
                        </p>

                    </div>

                </div>

                <!-- Post Content -->
                <h2 class="mt-4 break-words text-lg font-semibold text-gray-900">
                    {{ $post->title }}
                </h2>

                <p class="mt-2 whitespace-pre-line break-words text-sm leading-6 text-gray-600">{{ $post->content }}</p>

                <!-- Tags -->
                @if ($post->tags->isNotEmpty())

                    <div class="mt-4 flex flex-wrap gap-2">

                        @foreach ($post->tags as $tag)

                            <span class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-600">
                                #{{ $tag->name }}
                            </span>

                        @endforeach

                    </div>

                @endif

                <!-- Post Statistics -->
                <div class="mt-5 flex items-center gap-4 border-t border-gray-100 pt-4 text-sm text-gray-500">

                    <span class="flex items-center gap-1.5">
                        <span class="material-icon">chat_bubble_outline</span>
                        {{ $post->comments_count }}
                        {{ Str::plural('comment', $post->comments_count) }}
                    </span>

                </div>

            </article>

        @empty

            <!-- Empty State -->
            <div class="rounded-xl border border-dashed border-gray-200 bg-white px-6 py-16 text-center">

                <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-blue-600">

                    <span class="material-icon text-3xl">
                        forum
                    </span>

                </div>

                <h3 class="mt-4 text-base font-semibold text-gray-900">
                    No posts yet
                </h3>

                <p class="mt-2 text-sm text-gray-500">
                    Discussions from this community will appear here.
                </p>

            </div>

        @endforelse

    </section>

    <!-- Pagination -->
    {{ $posts->links() }}

    @elseif ($tab === 'members')
        <section class="rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
            <div class="mb-4 flex items-center justify-between gap-3">

                <div>
                    <h2 class="text-lg font-semibold text-gray-900">
                        Community Members
                    </h2>

                    <span class="text-sm text-gray-500">
                        {{ $forum->members_count }}
                        {{ Str::plural('member', $forum->members_count) }}
                    </span>
                </div>

                @if ($isOwner || $isModerator)
                    <button type="button"
                        onclick="openForumInviteModal()"
                        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

                        <span class="material-symbols-outlined">
                            person_add
                        </span>

                        Invite Member
                    </button>
                @endif

            </div>
            <div class="divide-y divide-gray-100">

                <!-- Member Search and Role Filter -->
                <form action="{{ route('forum.show', $forum) }}"
                    method="GET"
                    class="mb-4 flex flex-col gap-3 border-b border-gray-100 pb-4 sm:flex-row sm:items-center">

                    <input type="hidden" name="tab" value="members">

                    <!-- Search Member -->
                    <div class="relative flex-1">

                        <span class="material-icon absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                            search
                        </span>

                        <input type="text"
                            name="member_search"
                            value="{{ $memberSearch }}"
                            maxlength="100"
                            placeholder="Search by name or major..."
                            aria-label="Search members"
                            class="w-full rounded-lg border border-gray-200 bg-white py-2.5 pl-10 pr-4 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    </div>

                    <!-- Filter Role -->
                    <select name="member_role"
                        aria-label="Filter member role"
                        class="rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm text-gray-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                        <option value="all" @selected($memberRole === 'all')>
                            All Roles
                        </option>

                        <option value="owner" @selected($memberRole === 'owner')>
                            Owner
                        </option>

                        <option value="moderator" @selected($memberRole === 'moderator')>
                            Moderator
                        </option>

                        <option value="member" @selected($memberRole === 'member')>
                            Member
                        </option>

                    </select>

                    <!-- Search Button -->
                    <button type="submit"
                        class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">

                        Search

                    </button>

                    <!-- Clear Filter -->
                    @if ($memberSearch !== '' || $memberRole !== 'all')

                        <a href="{{ route('forum.show', ['forum' => $forum, 'tab' => 'members']) }}"
                            aria-label="Clear member filters"
                            title="Clear filters"
                            class="flex items-center justify-center rounded-lg border border-gray-200 p-2.5 text-gray-500 transition hover:bg-gray-100">

                            <span class="material-icon">close</span>

                        </a>

                    @endif

                </form>

                <!-- Member Search Results -->
                <p class="mb-2 text-xs text-gray-500">
                    {{ $members->total() }}
                    {{ Str::plural('member', $members->total()) }} found
                </p>

                @forelse ($members as $member)
                    @php
                        $role = $member->pivot->role;
                        $roleStyle = match ($role) {
                            'owner' => 'bg-blue-50 text-blue-600',
                            'moderator' => 'bg-purple-50 text-purple-700',
                            default => 'bg-gray-100 text-gray-600',
                        };
                        $roleIcon = match ($role) {
                            'owner' => 'verified',
                            'moderator' => 'shield',
                            default => 'person',
                        };
                    @endphp
                    <div class="flex items-center gap-3 py-4">
                        <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-blue-50 font-semibold text-blue-600">
                            {{ Str::upper(Str::substr($member->name, 0, 1)) }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="break-words text-sm font-semibold text-gray-900">
                                {{ $member->name }}
                                @if (auth()->id() == $member->id)
                                    <span class="font-normal text-gray-400">(You)</span>
                                @endif
                            </p>
                            <p class="text-xs text-gray-500">{{ $member->major }}</p>
                        </div>
                        <span class="inline-flex shrink-0 items-center gap-1 rounded-lg px-2.5 py-1.5 text-xs font-medium {{ $roleStyle }}">
                            <span class="material-icon" style="font-size: 16px;">{{ $roleIcon }}</span>
                            {{ ucfirst($role) }}
                        </span>
                        @if (
                            $member->id != auth()->id()
                            && $member->id != $forum->user_id
                            && (
                                ($isOwner && in_array($role, ['member', 'moderator'], true))
                                || ($isModerator && $role === 'member')
                            )
                        )
                            <details class="relative shrink-0">
                                <summary aria-label="Manage {{ $member->name }}"
                                    class="flex h-9 w-9 cursor-pointer list-none items-center justify-center rounded-lg text-gray-500 hover:bg-gray-100 [&::-webkit-details-marker]:hidden">
                                    <span class="material-icon">more_vert</span>
                                </summary>

                                <div class="absolute right-0 top-full z-30 mt-1 w-56 rounded-xl border border-gray-200 bg-white p-1.5 shadow-lg">

                                    @if ($isOwner)

                                        <!-- Promote or Demote -->
                                        <button type="button"
                                            data-action="{{ route('forum.members.role', ['forum' => $forum, 'member' => $member->id]) }}"
                                            data-name="{{ $member->name }}"
                                            data-role="{{ $role === 'member' ? 'moderator' : 'member' }}"
                                            onclick="openForumRoleModal(this)"
                                            class="flex w-full items-center gap-2 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-gray-700 hover:bg-blue-50 hover:text-blue-600">

                                            <span class="material-icon">
                                                {{ $role === 'member' ? 'shield' : 'person' }}
                                            </span>

                                            {{ $role === 'member' ? 'Promote to Moderator' : 'Demote to Member' }}

                                        </button>

                                        <div class="my-1 border-t border-gray-100"></div>

                                    @endif

                                    <!-- Remove Member -->
                                    <button type="button"
                                        data-remove-url="{{ route('forum.members.remove', ['forum' => $forum, 'member' => $member->id]) }}"
                                        data-member-name="{{ $member->name }}"
                                        onclick="openRemoveMemberModal(this)"
                                        class="flex w-full items-center gap-2 rounded-lg px-3 py-2.5 text-left text-sm font-medium text-red-600 transition hover:bg-red-50">

                                        <span class="material-icon">person_remove</span>

                                        Remove Member

                                    </button>

                                </div>

                            </details>
                        @elseif ($isOwner || $isModerator)
                            <div class="w-9 shrink-0"></div>
                        @endif
                    </div>
                @empty
                    <p class="py-8 text-center text-sm text-gray-500">No members found.</p>
                @endforelse
            </div>
            <div class="mt-4">{{ $members->links() }}</div>
        </section>

    @elseif ($tab === 'about')
        <section class="space-y-5 rounded-xl border border-gray-200 bg-white p-5 sm:p-6">
            <div>
                <h2 class="text-lg font-semibold text-gray-900">About Community</h2>
                <p class="mt-3 whitespace-pre-line break-words text-sm leading-6 text-gray-600">{{ $forum->description }}</p>
            </div>
            <dl class="divide-y divide-gray-100 border-t border-gray-100 text-sm">
                @foreach ([
                    ['calendar_today', 'Created on', $forum->created_at?->format('F j, Y') ?? 'Unknown'],
                    ['person', 'Created by', $forum->creator?->name ?? 'Unknown User'],
                    [$forum->visibility === 'public' ? 'public' : 'lock', 'Visibility', ucfirst($forum->visibility)],
                    ['category', 'Category', ucfirst($forum->category)],
                    ['groups', 'Total Members', $forum->members_count],
                    ['article', 'Total Posts', $forum->posts_count],
                ] as [$icon, $label, $value])
                    <div class="flex items-center justify-between gap-4 py-4">
                        <dt class="flex items-center gap-2 text-gray-500">
                            <span class="material-icon">{{ $icon }}</span>{{ $label }}
                        </dt>
                        <dd class="break-words text-right font-medium text-gray-900">{{ $value }}</dd>
                    </div>
                @endforeach
            </dl>
        </section>
    @endif

</div>

@include('components.forum-leave-modal')

@if ($isOwner)
    @include('components.forum-delete-modal')
@endif


@if ($isOwner && $tab === 'members')
    <dialog id="forum-role-modal" aria-labelledby="forum-role-title"
        class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl backdrop:bg-black/50 backdrop:backdrop-blur-sm">
        <div class="flex items-start justify-between">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-purple-50 text-purple-700">
                <span class="material-icon" style="font-size: 26px;">shield</span>
            </div>
            <button type="button" aria-label="Close confirmation" onclick="document.getElementById('forum-role-modal').close()"
                class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 hover:bg-gray-100">
                <span class="material-icon">close</span>
            </button>
        </div>
        <h2 id="forum-role-title" class="mt-4 text-xl font-semibold text-gray-900"></h2>
        <p class="mt-2 text-sm leading-6 text-gray-500">
            Change the role of <strong id="forum-role-name" class="font-semibold text-gray-900"></strong>?
        </p>
        <p id="forum-role-description" class="mt-2 text-sm leading-6 text-gray-500"></p>
        <form id="forum-role-form" method="POST" class="mt-6 flex gap-3 border-t border-gray-100 pt-5">
            @csrf
            @method('PATCH')
            <input type="hidden" name="role" id="forum-role-value">
            <button type="button" autofocus onclick="document.getElementById('forum-role-modal').close()"
                class="flex-1 rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">Cancel</button>
            <button type="submit" id="forum-role-confirm"
                class="flex-1 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-blue-700 disabled:opacity-50">Confirm</button>
        </form>
    </dialog>
    <script>
        (() => {
            const dialog = document.getElementById('forum-role-modal');
            const form = document.getElementById('forum-role-form');
            const confirmButton = document.getElementById('forum-role-confirm');
            window.openForumRoleModal = function (trigger) {
                const promote = trigger.dataset.role === 'moderator';
                trigger.closest('details').open = false;
                form.action = trigger.dataset.action;
                document.getElementById('forum-role-value').value = trigger.dataset.role;
                document.getElementById('forum-role-name').textContent = trigger.dataset.name;
                document.getElementById('forum-role-title').textContent = promote ? 'Promote to Moderator?' : 'Demote to Member?';
                document.getElementById('forum-role-description').textContent = promote
                    ? 'This member will be assigned the Moderator role.'
                    : 'This moderator will return to the Member role.';
                confirmButton.textContent = promote ? 'Promote' : 'Demote';
                confirmButton.disabled = false;
                dialog.showModal();
            };
            form.addEventListener('submit', () => {
                confirmButton.disabled = true;
                confirmButton.textContent = 'Saving...';
            });
            dialog.addEventListener('click', (event) => {
                if (event.target !== dialog) return;
                const rect = dialog.getBoundingClientRect();
                if (event.clientX < rect.left || event.clientX > rect.right || event.clientY < rect.top || event.clientY > rect.bottom) dialog.close();
            });
        })();
    </script>

    <!-- Dropdown Management -->
    <script>
        document.addEventListener('click', function (event) {
            document.querySelectorAll('details[open]').forEach(function (dropdown) {
                if (!dropdown.contains(event.target)) {
                    dropdown.removeAttribute('open');
                }
            });
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                document.querySelectorAll('details[open]').forEach(function (dropdown) {
                    dropdown.removeAttribute('open');
                });
            }
        });
    </script>
@endif

@if ($tab === 'members' && ($isOwner || $isModerator))
    @include('components.forum-remove-member-modal')
@endif

@if ($tab === 'members' && ($isOwner || $isModerator))
    <div class="mx-auto w-full max-w-5xl">
        @include('components.forum-sent-invitations')
    </div>

    @include('components.forum-invite-member-modal')
    @include('components.forum-cancel-invitation-modal')
@endif

@endsection