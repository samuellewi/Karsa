<div class="relative" id="notification-wrapper">

    <!-- Notification Button -->
    <button type="button"
        id="notification-button"
        aria-label="Notifications"
        aria-expanded="false"
        aria-controls="notification-dropdown"
        class="relative flex h-9 w-9 items-center justify-center rounded-lg text-gray-600 transition hover:bg-gray-100 hover:text-brand">

        <span class="material-icon text-2xl">
            notifications
        </span>

        @if ($notificationInvitationCount > 0)
            <span
                class="absolute -right-1 -top-1 inline-flex min-w-4 items-center justify-center rounded-full bg-blue-600 px-1 py-0.5 text-[10px] font-semibold leading-none text-white">

                {{ $notificationInvitationCount > 99 ? '99+' : $notificationInvitationCount }}

            </span>
        @endif

    </button>

    <!-- Notification Dropdown -->
    <div id="notification-dropdown"
        class="absolute right-0 top-12 hidden w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-gray-200 bg-white shadow-lg sm:w-96">

        <!-- Header -->
        <div class="flex items-center justify-between border-b border-gray-100 px-4 py-4">

            <div>
                <h3 class="font-semibold text-gray-900">
                    Notifications
                </h3>

                <p class="mt-1 text-xs text-gray-500">
                    {{ $notificationInvitationCount }}
                    pending
                    {{ Str::plural('invitation', $notificationInvitationCount) }}
                </p>
            </div>

            <span class="material-icon text-gray-400">
                notifications
            </span>

        </div>

        <!-- Notification List -->
        <div class="max-h-96 overflow-y-auto">

            @forelse ($notificationInvitations as $invitation)

                <div class="flex items-start gap-3 border-b border-gray-100 bg-blue-50/40 px-4 py-4 transition hover:bg-blue-50">

                    <!-- Community Icon -->
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600">

                        <span class="material-icon text-xl">
                            {{ $invitation->forum->icon }}
                        </span>

                    </div>

                    <!-- Content -->
                    <div class="min-w-0 flex-1">

                        <p class="break-words text-sm leading-relaxed text-gray-700">

                            <span class="font-semibold text-gray-900">
                                {{ $invitation->inviter->name }}
                            </span>

                            invited you to join

                            <span class="font-semibold text-gray-900">
                                {{ $invitation->forum->name }}.
                            </span>

                        </p>

                        <!-- Visibility and Time -->
                        <div class="mt-1 flex flex-wrap items-center gap-1.5 text-xs text-gray-400">

                            <span class="material-icon"
                                style="font-size: 14px;">
                                {{ $invitation->forum->visibility === 'private' ? 'lock' : 'public' }}
                            </span>

                            <span>
                                {{ ucfirst($invitation->forum->visibility) }}
                            </span>

                            <span>&middot;</span>

                            <span>
                                {{ $invitation->updated_at->diffForHumans() }}
                            </span>

                        </div>

                        <!-- Invitation Actions -->
                        <div class="mt-3 grid grid-cols-2 gap-2">

                            <!-- Accept -->
                            <form method="POST"
                                action="{{ route('forum.invitations.accept', $invitation) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="w-full rounded-lg bg-blue-600 px-3 py-2 text-xs font-semibold text-white transition hover:bg-blue-700">

                                    Accept

                                </button>

                            </form>

                            <!-- Decline -->
                            <form method="POST"
                                action="{{ route('forum.invitations.decline', $invitation) }}">

                                @csrf
                                @method('PATCH')

                                <button type="submit"
                                    class="w-full rounded-lg border border-gray-200 bg-white px-3 py-2 text-xs font-semibold text-gray-600 transition hover:bg-gray-100">

                                    Decline

                                </button>

                            </form>

                        </div>

                    </div>

                    <!-- Pending Indicator -->
                    <span class="mt-2 h-2 w-2 shrink-0 rounded-full bg-blue-500">
                    </span>

                </div>

            @empty

                <!-- Empty State -->
                <div class="px-6 py-10 text-center">

                    <span class="material-icon text-gray-300"
                        style="font-size: 40px;">
                        notifications_none
                    </span>

                    <p class="mt-3 text-sm font-semibold text-gray-700">
                        No notifications yet
                    </p>

                    <p class="mt-1 text-xs text-gray-400">
                        New activity will appear here.
                    </p>

                </div>

            @endforelse

        </div>

        <!-- Footer -->
        <div class="border-t border-gray-100 px-4 py-3">

            <a href="{{ route('forum.index', ['tab' => 'invitations']) }}"
                class="block text-center text-sm font-medium text-blue-600 transition hover:text-blue-700">

                View all invitations

                @if ($notificationInvitationCount > 0)
                    ({{ $notificationInvitationCount }})
                @endif

            </a>

        </div>

    </div>

</div>

<script>
    (() => {
        const wrapper = document.getElementById('notification-wrapper');
        const button = document.getElementById('notification-button');
        const dropdown = document.getElementById('notification-dropdown');

        function closeDropdown() {
            dropdown.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
        }

        button.addEventListener('click', () => {
            const isHidden = dropdown.classList.toggle('hidden');

            button.setAttribute(
                'aria-expanded',
                String(!isHidden)
            );
        });

        document.addEventListener('click', event => {
            if (!wrapper.contains(event.target)) {
                closeDropdown();
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeDropdown();
            }
        });

        dropdown.querySelectorAll('form').forEach(form => {
            form.addEventListener('submit', () => {
                const buttons = form.parentElement.querySelectorAll(
                    'button[type="submit"]'
                );

                buttons.forEach(button => {
                    button.disabled = true;
                    button.classList.add('opacity-50');
                    button.classList.add('cursor-not-allowed');
                });
            });
        });

    })();
</script>
