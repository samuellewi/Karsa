<dialog id="forum-invite-member-modal"
    class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-2xl bg-white p-0 shadow-xl backdrop:bg-black/50">

    <div class="p-6">

        {{-- Header --}}
        <div class="flex items-center justify-between">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                <span class="material-symbols-outlined">person_add</span>
            </div>

            <button type="button"
                onclick="closeForumInviteModal()"
                class="text-gray-400 hover:text-gray-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <h2 class="mt-4 text-xl font-bold text-gray-900">
            Invite Members
        </h2>

        <p class="mt-1 text-sm text-gray-500">
            Invite other users to join {{ $forum->name }}.
        </p>

        {{-- Search --}}
        <div class="relative mt-5">
            <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-gray-400">
                search
            </span>

            <input
                id="forum-invite-search"
                type="text"
                maxlength="100"
                autocomplete="off"
                placeholder="Search by name or major..."
                class="w-full rounded-xl border border-gray-200 py-3 pl-11 pr-4 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>

        {{-- Search Results --}}
        <div id="forum-invite-results"
            class="mt-4 max-h-72 space-y-2 overflow-y-auto">

            <p class="py-8 text-center text-sm text-gray-500">
                Search for users to invite.
            </p>

        </div>

        {{-- Footer --}}
        <div class="mt-5 border-t border-gray-100 pt-4">
            <button type="button"
                onclick="closeForumInviteModal()"
                class="w-full rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
                Close
            </button>
        </div>

    </div>
</dialog>


<script>
        const inviteModal = document.getElementById('forum-invite-member-modal');
        const inviteSearch = document.getElementById('forum-invite-search');
        const inviteResults = document.getElementById('forum-invite-results');

        const inviteSearchUrl = @json(route('forum.invitations.users', $forum));
        const inviteStoreUrl = @json(route('forum.invitations.store', $forum));
        const inviteCsrfToken = @json(csrf_token());

        let inviteSearchTimer;
        let inviteSearchController;

        // Open modal
        function openForumInviteModal() {
            inviteModal.showModal();
            inviteSearch.value = '';
            inviteSearch.focus();
            searchInviteUsers();
        }

        // Close modal
        function closeForumInviteModal() {
            inviteModal.close();
        }

        // Display message
        function showInviteMessage(message) {
            inviteResults.replaceChildren();

            const paragraph = document.createElement('p');
            paragraph.className = 'py-8 text-center text-sm text-gray-500';
            paragraph.textContent = message;

            inviteResults.appendChild(paragraph);
        }

        // Search users
        async function searchInviteUsers() {
            inviteSearchController?.abort();

            const controller = new AbortController();
            inviteSearchController = controller;

            showInviteMessage('Searching users...');

            try {
                const url = new URL(inviteSearchUrl);

                url.searchParams.set('search', inviteSearch.value.trim());

                const response = await fetch(url, {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: controller.signal
                });

                if (!response.ok) {
                    throw new Error('Failed to search users.');
                }

                const users = await response.json();

                if (controller.signal.aborted) return;

                renderInviteUsers(users);

            } catch (error) {
                if (error.name !== 'AbortError') {
                    showInviteMessage('Unable to load users. Please try again.');
                }
            }
        }

        // Render search results
        function renderInviteUsers(users) {
            inviteResults.replaceChildren();

            if (users.length === 0) {
                showInviteMessage('No eligible users found.');
                return;
            }

            users.forEach(user => {
                const row = document.createElement('div');

                row.className = 'flex items-center gap-3 rounded-xl border border-gray-200 p-3';

                // Avatar
                const avatar = document.createElement('div');

                avatar.className = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-50 font-semibold text-blue-600';
                avatar.textContent = user.name.charAt(0).toUpperCase();

                // User information
                const info = document.createElement('div');
                info.className = 'min-w-0 flex-1';

                const name = document.createElement('p');
                name.className = 'truncate text-sm font-semibold text-gray-900';
                name.textContent = user.name;

                const major = document.createElement('p');
                major.className = 'truncate text-xs text-gray-500';
                major.textContent = user.major || '';

                info.append(name, major);

                // Invite button
                const button = document.createElement('button');

                button.type = 'button';
                button.className = 'shrink-0 rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700';
                button.textContent = 'Invite';

                button.addEventListener('click', function () {
                    sendForumInvitation(user.id, button);
                });

                row.append(avatar, info, button);
                inviteResults.appendChild(row);
            });
        }

        // Send invitation
        async function sendForumInvitation(userId, button) {
            button.disabled = true;
            button.textContent = 'Sending...';

            try {
                const response = await fetch(inviteStoreUrl, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': inviteCsrfToken
                    },
                    body: JSON.stringify({
                        user_id: userId
                    })
                });

                if (!response.ok || response.redirected) {
                    const data = await response.json().catch(() => ({}));

                    throw new Error(
                        data.message || 'Failed to send invitation.'
                    );
                }

                button.textContent = 'Invited';
                button.className = 'shrink-0 cursor-not-allowed rounded-lg bg-gray-100 px-4 py-2 text-sm font-medium text-gray-500';

            } catch (error) {
                button.disabled = false;
                button.textContent = 'Invite';

                alert(error.message);
            }
        }

        // Debounce search
        inviteSearch.addEventListener('input', function () {
            clearTimeout(inviteSearchTimer);
            inviteSearchController?.abort();

            inviteSearchTimer = setTimeout(searchInviteUsers, 350);
        });

        // Close when clicking outside
        inviteModal.addEventListener('click', function (event) {
            if (event.target === this) {
                closeForumInviteModal();
            }
        });

        // Cancel search when modal closes
        inviteModal.addEventListener('close', function () {
            clearTimeout(inviteSearchTimer);
            inviteSearchController?.abort();
        });
    </script>