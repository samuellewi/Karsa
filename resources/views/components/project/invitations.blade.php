
<!-- Project Invitations -->
<section class="rounded-xl border border-gray-200 bg-white p-6">

    <!-- Invitation Header -->
    <div class="flex items-center gap-3">

        <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
            <span class="material-icon">person_add</span>
        </div>

        <div>
            <h2 class="text-lg font-semibold text-gray-900">
                {{ $isOwner ? 'Invite Members' : 'Request an Invitation' }}
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                @if ($isOwner)
                    Invite new people to join your project.
                @else
                    Suggest new members for the owner's approval.
                @endif
            </p>
        </div>

    </div>

    @if ($project->status === 'closed' || $availableSlots <= 0)

        <div class="mt-5 rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
            {{ $project->status === 'closed'
                ? 'This project is closed.'
                : 'This project has reached its maximum capacity.' }}
        </div>

    @else

        <!-- Search Users -->
        <div class="mt-6">

            <label for="project-invite-search"
                class="mb-2 block text-sm font-medium text-gray-700">
                Search Users
            </label>

            <div class="relative">

                <span class="material-icon absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                    search
                </span>

                <input
                    type="search"
                    id="project-invite-search"
                    autocomplete="off"
                    maxlength="100"
                    placeholder="Search by name or major..."
                    class="w-full rounded-lg border border-gray-200 py-3 pl-11 pr-4 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

            </div>

            <p id="project-invite-message"
                class="mt-3 text-sm text-gray-500">
                Enter at least 2 characters to search.
            </p>

            <div id="project-invite-results"
                class="mt-3 space-y-2">
            </div>

        </div>

        <form
            id="project-invite-form"
            action="{{ route('projects.invitations.store', $project) }}"
            method="POST"
            hidden>

            @csrf

            <input type="hidden" name="user_id"
                id="project-invite-user-id">

        </form>

    @endif

    <!-- Invitation Requests -->
    @if ($isOwner)

        <div class="mt-6 border-t border-gray-100 pt-6">

            <h3 class="font-semibold text-gray-900">
                Pending Approval
            </h3>

            <p class="mt-1 text-sm text-gray-500">
                Review invitation requests submitted by team members.
            </p>

            <div class="mt-4 space-y-3">

                @forelse ($project->invitations->where('status', 'pending_approval') as $invitation)

                    <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-gray-200 p-4">

                        <div>
                            <p class="text-sm font-medium text-gray-900">
                                {{ $invitation->recipient?->name ?? 'Unknown user' }}
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Requested by
                                {{ $invitation->inviter?->name ?? 'Unknown user' }}
                            </p>
                        </div>

                        <div class="flex items-center gap-2">

                            <form
                                action="{{ route('projects.invitations.approve', $invitation) }}"
                                method="POST">

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-medium text-white transition hover:bg-blue-700">
                                    Approve
                                </button>

                            </form>

                            <form
                                action="{{ route('projects.invitations.reject', $invitation) }}"
                                method="POST">

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="rounded-lg border border-red-200 px-3 py-2 text-xs font-medium text-red-600 transition hover:bg-red-50">
                                    Reject
                                </button>

                            </form>

                        </div>

                    </div>

                @empty

                    <p class="rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                        No invitation requests pending approval.
                    </p>

                @endforelse

            </div>

        </div>

    @endif

    <!-- Active Invitations -->
    <div class="mt-6 border-t border-gray-100 pt-6">

        <h3 class="font-semibold text-gray-900">
            {{ $isOwner ? 'Active Invitations' : 'Your Invitation Requests' }}
        </h3>

        <div class="mt-4 space-y-3">

            @php
                $visibleInvitations = $isOwner
                    ? $project->invitations->where('status', 'pending')
                    : $project->invitations->where('invited_by', auth()->id());
            @endphp

            @forelse ($visibleInvitations as $invitation)

                <div class="flex flex-wrap items-center justify-between gap-3 rounded-lg border border-gray-200 p-4">

                    <div>

                        <p class="text-sm font-medium text-gray-900">
                            {{ $invitation->recipient?->name ?? 'Unknown user' }}
                        </p>

                        <p class="mt-1 text-xs text-gray-500">
                            {{ $invitation->recipient?->major ?? 'Not specified' }}
                        </p>

                    </div>

                    <div class="flex items-center gap-3">

                        <span class="rounded-md bg-gray-100 px-2.5 py-1.5 text-xs font-medium text-gray-600">
                            {{ match ($invitation->status) {
                                'pending_approval' => 'Waiting for Owner',
                                'pending' => 'Waiting for Recipient',
                                'accepted' => 'Accepted',
                                'declined' => 'Declined',
                                'rejected' => 'Rejected by Owner',
                                'cancelled' => 'Cancelled',
                                default => 'Unknown',
                            } }}
                        </span>

                        @if ($isOwner && $invitation->status === 'pending')

                            <form
                                action="{{ route('projects.invitations.cancel', $invitation) }}"
                                method="POST"
                                onsubmit="return confirm('Cancel this invitation?');">

                                @csrf
                                @method('PATCH')

                                <button
                                    type="submit"
                                    class="text-xs font-medium text-red-600 hover:text-red-700">
                                    Cancel
                                </button>

                            </form>

                        @endif

                    </div>

                </div>

            @empty

                <p class="rounded-lg bg-gray-50 p-4 text-sm text-gray-500">
                    No invitations to display.
                </p>

            @endforelse

        </div>

    </div>

</section>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const input = document.getElementById('project-invite-search');
    const results = document.getElementById('project-invite-results');
    const message = document.getElementById('project-invite-message');
    const form = document.getElementById('project-invite-form');
    const userIdInput = document.getElementById('project-invite-user-id');

    if (!input || !results || !message || !form || !userIdInput) {
        return;
    }

    const searchUrl = @json(route('projects.invitations.users', $project));
    const isOwner = @json($isOwner);

    let timer;
    let activeRequest;

    input.addEventListener('input', function () {

        clearTimeout(timer);

        if (activeRequest) {
            activeRequest.abort();
        }

        results.replaceChildren();

        const search = input.value.trim();

        if (search.length < 2) {
            message.textContent = 'Enter at least 2 characters to search.';
            return;
        }

        message.textContent = 'Searching users...';

        timer = setTimeout(async function () {

            const controller = new AbortController();
            activeRequest = controller;

            try {

                const url = new URL(searchUrl);
                url.searchParams.set('search', search);

                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error('Search failed.');
                }

                const users = await response.json();

                if (controller.signal.aborted) {
                    return;
                }

                results.replaceChildren();

                if (!users.length) {
                    message.textContent = 'No eligible users found.';
                    return;
                }

                message.textContent = '';

                users.forEach(function (user) {

                    const row = document.createElement('div');

                    row.className =
                        'flex items-center justify-between gap-3 rounded-lg border border-gray-200 p-3';

                    const info = document.createElement('div');

                    const name = document.createElement('p');
                    name.className = 'text-sm font-medium text-gray-900';
                    name.textContent = user.name;

                    const major = document.createElement('p');
                    major.className = 'mt-1 text-xs text-gray-500';
                    major.textContent = user.major || 'Not specified';

                    info.append(name, major);

                    const button = document.createElement('button');

                    button.type = 'button';
                    button.className =
                        'shrink-0 rounded-lg bg-blue-600 px-3 py-2 text-xs font-medium text-white hover:bg-blue-700';

                    button.textContent = isOwner
                        ? 'Invite'
                        : 'Request Invite';

                    button.addEventListener('click', function () {

                        const confirmation = isOwner
                            ? 'Send an invitation to this user?'
                            : 'Submit this invitation request to the owner?';

                        if (!confirm(confirmation)) {
                            return;
                        }

                        userIdInput.value = user.id;
                        form.requestSubmit();

                    });

                    const avatar = window.createProjectAvatar(
                        user.name,
                        user.avatar,
                        'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600'
                    );

                    const userDetails = document.createElement('div');

                    userDetails.className = 'flex min-w-0 flex-1 items-center gap-3';

                    userDetails.append(avatar, info);

                    row.append(userDetails, button);
                    results.appendChild(row);

                });

            } catch (error) {

                if (error.name !== 'AbortError') {
                    message.textContent =
                        'Unable to search users. Please try again.';
                }

            }

        }, 400);

    });

});
</script>