<div class="mt-6 rounded-2xl border border-gray-200 bg-white p-6">

    {{-- Header --}}
    <div class="mb-4 flex items-center justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-gray-900">
                Pending Invitations
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Manage invitations sent to other users.
            </p>
        </div>

        <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-600">
            {{ $pendingInvitations->total() }} Pending
        </span>
    </div>

    {{-- Invitation List --}}
    <div class="divide-y divide-gray-100">

        @forelse ($pendingInvitations as $invitation)

            <div class="flex items-center gap-3 py-4">

                {{-- Avatar --}}
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-50 font-semibold text-blue-600">
                    {{ Str::upper(Str::substr($invitation->recipient->name, 0, 1)) }}
                </div>

                {{-- Recipient Information --}}
                <div class="min-w-0 flex-1">
                    <p class="truncate text-sm font-semibold text-gray-900">
                        {{ $invitation->recipient->name }}
                    </p>

                    @if ($invitation->recipient->major)
                        <p class="text-xs text-gray-500">
                            {{ $invitation->recipient->major }}
                        </p>
                    @endif

                    <p class="mt-1 text-xs text-gray-400">
                        Invited by {{ $invitation->inviter->name }}
                        · {{ $invitation->updated_at->diffForHumans() }}
                    </p>
                </div>

                {{-- Cancel Invitation --}}
                <button type="button"
                    data-cancel-url="{{ route('forum.invitations.cancel', $invitation) }}"
                    data-recipient-name="{{ $invitation->recipient->name }}"
                    onclick="openCancelInvitationModal(this)"
                    class="rounded-lg border border-red-200 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-50">
                    Cancel
                </button>

            </div>

        @empty

            <div class="py-8 text-center">

                <span class="material-symbols-outlined text-gray-300"
                    style="font-size: 40px;">
                    mail
                </span>

                <p class="mt-2 text-sm font-medium text-gray-700">
                    No pending invitations
                </p>

                <p class="mt-1 text-xs text-gray-500">
                    Invitations you send will appear here.
                </p>

            </div>

        @endforelse

    </div>

    @if ($pendingInvitations->hasPages())
        <div class="mt-4">
            {{ $pendingInvitations->links() }}
        </div>
    @endif

</div>
