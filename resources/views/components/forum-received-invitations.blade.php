<div class="space-y-4">

    @forelse ($receivedInvitations as $invitation)

        <div class="rounded-2xl border border-gray-200 bg-white p-6">

            {{-- Community Information --}}
            <div class="flex items-start gap-4">

                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <span class="material-symbols-outlined">
                        {{ $invitation->forum->icon }}
                    </span>
                </div>

                <div class="min-w-0 flex-1">

                    <h3 class="text-lg font-semibold text-gray-900">
                        {{ $invitation->forum->name }}
                    </h3>

                    <p class="mt-1 text-sm text-gray-500">
                        Invited by
                        <span class="font-medium text-gray-700">
                            {{ $invitation->inviter->name }}
                        </span>
                    </p>

                </div>

                <span class="inline-flex items-center gap-1 rounded-lg bg-gray-100 px-2.5 py-1 text-xs text-gray-600">

                    <span class="material-symbols-outlined"
                        style="font-size: 15px;">
                        {{ $invitation->forum->visibility === 'private' ? 'lock' : 'public' }}
                    </span>

                    {{ ucfirst($invitation->forum->visibility) }}

                </span>

            </div>

            {{-- Description --}}
            <p class="mt-4 line-clamp-2 text-sm leading-relaxed text-gray-600">
                {{ $invitation->forum->description }}
            </p>

            <p class="mt-3 text-xs text-gray-400">
                Invited {{ $invitation->updated_at->diffForHumans() }}
            </p>

            {{-- Actions --}}
            <div class="mt-5 flex justify-end gap-3 border-t border-gray-100 pt-4">

                <form method="POST"
                    action="{{ route('forum.invitations.decline', $invitation) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="rounded-xl border border-gray-200 px-5 py-2.5 text-sm font-semibold text-gray-600 transition hover:bg-gray-50">
                        Decline
                    </button>

                </form>

                <form method="POST"
                    action="{{ route('forum.invitations.accept', $invitation) }}">

                    @csrf
                    @method('PATCH')

                    <button type="submit"
                        class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Accept Invitation
                    </button>

                </form>

            </div>

        </div>

    @empty

        <div class="rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-100 text-gray-400">

                <span class="material-symbols-outlined"
                    style="font-size: 32px;">
                    mail
                </span>

            </div>

            <h3 class="mt-4 font-semibold text-gray-900">
                No pending invitations
            </h3>

            <p class="mt-2 text-sm text-gray-500">
                Invitations from communities will appear here.
            </p>

        </div>

    @endforelse

    @if ($receivedInvitations->hasPages())
        {{ $receivedInvitations->links() }}
    @endif

</div>
