
{{-- Project Invitation Notifications --}}
@foreach ($notificationProjectInvitations as $invitation)

    <div class="flex items-start gap-3 border-b border-gray-100 bg-blue-50/40 px-4 py-4 transition hover:bg-blue-50">

        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600">
            <span class="material-icon text-xl">
                workspaces
            </span>
        </div>

        <div class="min-w-0 flex-1">

            <p class="break-words text-sm leading-relaxed text-gray-700">

                <span class="font-semibold text-gray-900">
                    {{ $invitation->inviter?->name ?? 'A user' }}
                </span>

                invited you to join the project

                <span class="font-semibold text-gray-900">
                    {{ $invitation->project?->title ?? 'Unknown project' }}.
                </span>

            </p>

            <p class="mt-1 text-xs text-gray-400">
                Project Invitation
                &middot;
                {{ $invitation->updated_at->diffForHumans() }}
            </p>

            <div class="mt-3 grid grid-cols-2 gap-2">

                <form method="POST"
                    action="{{ route('projects.invitations.accept', $invitation) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="w-full rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                        Accept
                    </button>

                </form>

                <form method="POST"
                    action="{{ route('projects.invitations.decline', $invitation) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-100">
                        Decline
                    </button>

                </form>

            </div>

        </div>

        <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-blue-500"></span>

    </div>

@endforeach


{{-- Owner Approval Notifications --}}
@foreach ($notificationProjectApprovals as $invitation)

    <div class="flex items-start gap-3 border-b border-gray-100 bg-amber-50/40 px-4 py-4 transition hover:bg-amber-50">

        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-amber-100 text-amber-600">
            <span class="material-icon text-xl">
                person_add
            </span>
        </div>

        <div class="min-w-0 flex-1">

            <p class="break-words text-sm leading-relaxed text-gray-700">

                <span class="font-semibold text-gray-900">
                    {{ $invitation->inviter?->name ?? 'A member' }}
                </span>

                requested to invite

                <span class="font-semibold text-gray-900">
                    {{ $invitation->recipient?->name ?? 'A user' }}
                </span>

                to

                <span class="font-semibold text-gray-900">
                    {{ $invitation->project?->title ?? 'Unknown project' }}.
                </span>

            </p>

            <p class="mt-1 text-xs text-gray-400">
                Approval Required
                &middot;
                {{ $invitation->updated_at->diffForHumans() }}
            </p>

            <div class="mt-3 grid grid-cols-2 gap-2">

                <form method="POST"
                    action="{{ route('projects.invitations.approve', $invitation) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="w-full rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">
                        Approve
                    </button>

                </form>

                <form method="POST"
                    action="{{ route('projects.invitations.reject', $invitation) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-100">
                        Reject
                    </button>

                </form>

            </div>

        </div>

        <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-amber-500"></span>

    </div>

@endforeach
