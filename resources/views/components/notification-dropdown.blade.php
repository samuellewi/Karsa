
<div class="relative" id="notification-wrapper">

    <!-- Notification Button -->
    <button type="button"
        id="notification-button"
        aria-label="Notifications"
        aria-expanded="false"
        aria-controls="notification-dropdown"
        class="relative flex h-9 w-9 items-center justify-center rounded-lg text-gray-600 transition hover:bg-gray-100 hover:text-brand">

        <span class="material-icon text-2xl">notifications</span>

        <span id="notification-dot"
            class="absolute right-2 top-1 h-2 w-2 rounded-full bg-blue-500">
        </span>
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

                <p id="notification-count" class="text-xs text-gray-500">
                    2 unread notifications
                </p>
            </div>

            <button type="button"
                id="mark-all-read"
                class="text-xs font-medium text-blue-600 hover:text-blue-700">
                Mark all as read
            </button>

        </div>

        <!-- Notification List -->
        <div class="max-h-96 overflow-y-auto">

            @php
                $notifications = [
                    [
                        'name' => 'Samuel',
                        'message' => 'commented on your post.',
                        'time' => '5 minutes ago',
                        'icon' => 'chat_bubble_outline',
                        'unread' => true,
                    ],
                    [
                        'name' => 'Farrel',
                        'message' => 'upvoted your post.',
                        'time' => '1 hour ago',
                        'icon' => 'arrow_upward',
                        'unread' => true,
                    ],
                    [
                        'name' => 'Febri',
                        'message' => 'replied to your comment.',
                        'time' => 'Yesterday',
                        'icon' => 'reply',
                        'unread' => false,
                    ],
                ];
            @endphp

            @forelse ($notifications as $notification)

                <button type="button"
                    data-notification
                    data-unread="{{ $notification['unread'] ? 'true' : 'false' }}"
                    class="flex w-full items-center gap-3 border-b border-gray-100 px-4 py-4 text-left transition hover:bg-gray-50 {{ $notification['unread'] ? 'bg-blue-50' : '' }}">

                    <!-- Icon -->
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-blue-600">

                        <span class="material-icon text-xl">
                            {{ $notification['icon'] }}
                        </span>

                    </div>

                    <!-- Content -->
                    <div class="min-w-0 flex-1">

                        <p class="text-sm text-gray-700">
                            <span class="font-semibold text-gray-900">
                                {{ $notification['name'] }}
                            </span>

                            {{ $notification['message'] }}
                        </p>

                        <p class="mt-1 text-xs text-gray-400">
                            {{ $notification['time'] }}
                        </p>

                    </div>

                    <!-- Unread Indicator -->
                    <span data-unread-dot
                        class="h-2 w-2 shrink-0 rounded-full bg-blue-500 {{ $notification['unread'] ? '' : 'hidden' }}">
                    </span>

                </button>

            @empty

                <!-- Empty State -->
                <div class="px-6 py-10 text-center">

                    <span class="material-icon text-4xl text-gray-300">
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

    </div>

</div>

<script>
    (() => {
        const wrapper = document.getElementById('notification-wrapper');
        const button = document.getElementById('notification-button');
        const dropdown = document.getElementById('notification-dropdown');
        const dot = document.getElementById('notification-dot');
        const count = document.getElementById('notification-count');
        const markAll = document.getElementById('mark-all-read');
        const items = wrapper.querySelectorAll('[data-notification]');

        function closeDropdown() {
            dropdown.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
        }

        function updateNotificationCount() {
            const unread = wrapper.querySelectorAll(
                '[data-notification][data-unread="true"]'
            ).length;

            count.textContent = `${unread} unread notification${unread === 1 ? '' : 's'}`;
            dot.classList.toggle('hidden', unread === 0);

            markAll.disabled = unread === 0;
            markAll.classList.toggle('opacity-50', unread === 0);
        }

        function markAsRead(item) {
            item.dataset.unread = 'false';
            item.classList.remove('bg-blue-50');
            item.querySelector('[data-unread-dot]').classList.add('hidden');

            updateNotificationCount();
        }

        button.addEventListener('click', () => {
            const isHidden = dropdown.classList.toggle('hidden');
            button.setAttribute('aria-expanded', String(!isHidden));
        });

        markAll.addEventListener('click', () => {
            items.forEach(markAsRead);
        });

        items.forEach(item => {
            item.addEventListener('click', () => {
                markAsRead(item);
            });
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

        updateNotificationCount();
    })();
</script>
