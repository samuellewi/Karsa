
<dialog id="leave-forum-modal"
    aria-labelledby="leave-forum-title"
    class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl backdrop:bg-black/50 backdrop:backdrop-blur-sm">

    <!-- Header -->
    <div class="flex items-start justify-between">

        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
            <span class="material-icon text-2xl">logout</span>
        </div>

        <button type="button"
            aria-label="Close confirmation"
            onclick="closeLeaveForumModal()"
            class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100 hover:text-gray-700">

            <span class="material-icon">close</span>

        </button>

    </div>

    <!-- Content -->
    <div class="mt-4">

        <h2 id="leave-forum-title" class="text-xl font-semibold text-gray-900">
            Leave forum?
        </h2>

        <p class="mt-2 text-sm leading-6 text-gray-500">
            Are you sure you want to leave
            <strong id="leave-forum-name" class="font-semibold text-gray-900"></strong>?
        </p>

        <p id="leave-forum-description"
            class="mt-2 text-sm leading-6 text-gray-500">
        </p>

    </div>

    <!-- Actions -->
    <div class="mt-6 flex gap-3 border-t border-gray-100 pt-5">

        <button type="button"
            autofocus
            onclick="closeLeaveForumModal()"
            class="flex-1 rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
            Cancel
        </button>

        <button type="button"
            id="confirm-leave-forum"
            onclick="confirmLeaveForum()"
            class="flex-1 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-red-700 disabled:opacity-50">
            Leave Forum
        </button>

    </div>

</dialog>

<script>
    let selectedLeaveForm = null;

    function openLeaveForumModal(form) {
        selectedLeaveForm = form;

        document.getElementById('leave-forum-name').textContent =
            form.dataset.forumName;

        document.getElementById('leave-forum-description').textContent =
            form.dataset.visibility === 'public'
                ? 'You can rejoin this public forum at any time.'
                : 'You will need permission to rejoin this private forum.';

        document.getElementById('leave-forum-modal').showModal();
    }

    function closeLeaveForumModal() {
        document.getElementById('leave-forum-modal').close();
    }

    function confirmLeaveForum() {
        if (selectedLeaveForm) {
            const button = document.getElementById('confirm-leave-forum');

            button.disabled = true;
            button.textContent = 'Leaving...';

            selectedLeaveForm.submit();
        }
    }

    document.getElementById('leave-forum-modal')
        .addEventListener('close', function () {
            selectedLeaveForm = null;

            const button = document.getElementById('confirm-leave-forum');
            button.disabled = false;
            button.textContent = 'Leave Forum';
        });

    document.getElementById('leave-forum-modal')
        .addEventListener('click', function (event) {
            if (event.target === this) {
                const rect = this.getBoundingClientRect();

                if (
                    event.clientX < rect.left ||
                    event.clientX > rect.right ||
                    event.clientY < rect.top ||
                    event.clientY > rect.bottom
                ) {
                    closeLeaveForumModal();
                }
            }
        });
</script>
