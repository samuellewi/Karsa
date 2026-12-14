
@extends('layout.app')

@section('title', 'Project Invitations | Karsa')

@section('content')

<div class="mx-auto max-w-5xl space-y-6">

    <!-- Back Navigation -->
    <a href="{{ route('projects.index') }}"
        class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 hover:text-blue-600">

        <span class="material-icon">arrow_back</span>
        Back to Projects

    </a>

    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-bold text-gray-900">
            Project Invitations
        </h1>

        <p class="mt-2 text-sm text-gray-500">
            Manage your received invitations and team invitation requests.
        </p>
    </div>

    <!-- Received Invitations -->
    <section class="rounded-xl border border-gray-200 bg-white p-6">

        <h2 class="text-lg font-semibold text-gray-900">
            Received Invitations
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Invitations from other projects.
        </p>

        <div class="mt-5 space-y-4">

            @forelse ($receivedInvitations as $invitation)

                <div class="flex flex-wrap items-center gap-4 rounded-xl border border-gray-200 p-4">

                    <div class="h-20 w-28 shrink-0 overflow-hidden rounded-lg bg-blue-50">

                        @if ($invitation->project->thumbnail_url)

                            <img
                                src="{{ $invitation->project->thumbnail_url }}"
                                alt="Project thumbnail"
                                class="h-full w-full object-cover">

                        @else

                            <div class="flex h-full items-center justify-center text-blue-400">
                                <span class="material-icon text-3xl">
                                    workspaces
                                </span>
                            </div>

                        @endif

                    </div>

                    <div class="min-w-0 flex-1">

                        <h3 class="font-semibold text-gray-900">
                            {{ $invitation->project->title }}
                        </h3>

                        <p class="mt-1 text-sm text-gray-500">
                            Invited by {{ $invitation->inviter?->name ?? 'Unknown user' }}
                        </p>

                        <p class="mt-2 line-clamp-2 text-sm text-gray-600">
                            {{ $invitation->project->description }}
                        </p>

                    </div>

                    <div class="flex items-center gap-2">

                        <form method="POST"
                            action="{{ route('projects.invitations.decline', $invitation) }}">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 hover:bg-gray-50">
                                Decline
                            </button>

                        </form>

                        <form method="POST"
                            action="{{ route('projects.invitations.accept', $invitation) }}">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                Accept
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="rounded-lg bg-gray-50 px-6 py-10 text-center">

                    <span class="material-icon text-4xl text-gray-300">
                        mail
                    </span>

                    <p class="mt-3 font-medium text-gray-700">
                        No pending invitations
                    </p>

                    <p class="mt-1 text-sm text-gray-500">
                        Project invitations will appear here.
                    </p>

                </div>

            @endforelse

        </div>

        @if ($receivedInvitations->hasPages())
            <div class="mt-5">
                {{ $receivedInvitations->withQueryString()->links() }}
            </div>
        @endif

    </section>

    <!-- Owner Approval Requests -->
    <section class="rounded-xl border border-gray-200 bg-white p-6">

        <h2 class="text-lg font-semibold text-gray-900">
            Invitation Approval Requests
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Review requests for projects you own.
        </p>

        <div class="mt-5 space-y-4">

            @forelse ($approvalRequests as $invitation)

                <div class="flex flex-wrap items-center justify-between gap-4 rounded-xl border border-gray-200 p-4">

                    <div>

                        <h3 class="font-semibold text-gray-900">
                            {{ $invitation->project->title }}
                        </h3>

                        <div class="mt-2 flex items-center gap-2">

                            <x-profile-avatar
                                :user="$invitation->inviter"
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-100 text-xs font-semibold text-blue-600">

                                {{ mb_strtoupper(mb_substr($invitation->inviter?->name ?? 'U', 0, 1)) }}

                            </x-profile-avatar>

                            <p class="text-sm text-gray-600">
                                {{ $invitation->inviter?->name ?? 'A member' }}
                                requested to invite
                                <strong>
                                    {{ $invitation->recipient?->name ?? 'A user' }}
                                </strong>.
                            </p>

                            <x-profile-avatar
                                :user="$invitation->recipient"
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600">

                                {{ mb_strtoupper(mb_substr($invitation->recipient?->name ?? 'U', 0, 1)) }}

                            </x-profile-avatar>

                        </div>

                        <p class="mt-2 text-xs text-gray-400">
                            {{ $invitation->updated_at->diffForHumans() }}
                        </p>

                    </div>

                    <div class="flex items-center gap-2">

                        <form method="POST"
                            action="{{ route('projects.invitations.reject', $invitation) }}">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="rounded-lg border border-red-200 px-4 py-2 text-sm font-medium text-red-600 hover:bg-red-50">
                                Reject
                            </button>

                        </form>

                        <form method="POST"
                            action="{{ route('projects.invitations.approve', $invitation) }}">

                            @csrf
                            @method('PATCH')

                            <button type="submit"
                                class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                                Approve
                            </button>

                        </form>

                    </div>

                </div>

            @empty

                <div class="rounded-lg bg-gray-50 p-6 text-center text-sm text-gray-500">
                    No invitation requests awaiting your approval.
                </div>

            @endforelse

        </div>

        @if ($approvalRequests->hasPages())
            <div class="mt-5">
                {{ $approvalRequests->withQueryString()->links() }}
            </div>
        @endif

    </section>

</div>

@endsection
