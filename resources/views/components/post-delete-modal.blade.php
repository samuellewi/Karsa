<dialog id="post-delete-modal"
    aria-labelledby="post-delete-title"
    aria-describedby="post-delete-description"
    class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl backdrop:bg-black/50 backdrop:backdrop-blur-sm">

    <!-- Modal Header -->
    <div class="flex items-start justify-between">

        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">

            <span class="material-icon" style="font-size: 26px;">
                delete_outline
            </span>

        </div>

        <button type="button"
            aria-label="Close confirmation"
            onclick="document.getElementById('post-delete-modal').close()"
            class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100">

            <span class="material-icon">close</span>

        </button>

    </div>

    <!-- Modal Description -->
    <h2 id="post-delete-title"
        class="mt-4 text-xl font-semibold text-gray-900">

        Delete Post?

    </h2>

    <p id="post-delete-description"
        class="mt-2 text-sm leading-6 text-gray-500">

        Are you sure you want to delete this post?
        This action cannot be undone.

    </p>

    <!-- Selected Post -->
    <div class="mt-4 rounded-xl border border-gray-200 bg-gray-50 p-4">

        <p class="text-xs font-medium text-gray-500">
            Post to be deleted
        </p>

        <p id="post-delete-name"
            class="mt-1 break-words text-sm font-semibold text-gray-900">
        </p>

    </div>

    <!-- Confirmation Form -->
    <form id="post-delete-form" method="POST" class="mt-6 flex gap-3">

        @csrf
        @method('DELETE')

        <button type="button"
            autofocus
            onclick="document.getElementById('post-delete-modal').close()"
            class="flex-1 rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">

            Cancel

        </button>

        <button type="submit"
            id="post-delete-confirm"
            class="flex-1 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-red-700 disabled:cursor-not-allowed disabled:opacity-50">

            Delete Post

        </button>

    </form>

</dialog>

<script>
    (() => {
        const dialog = document.getElementById('post-delete-modal');
        const form = document.getElementById('post-delete-form');
        const confirmButton = document.getElementById('post-delete-confirm');
        const postName = document.getElementById('post-delete-name');

        let activeTrigger = null;
        let submitting = false;

        // Open confirmation modal
        window.openDeletePostModal = function (trigger) {
            activeTrigger = trigger;

            const dropdown = trigger.closest('details');

            if (dropdown) {
                dropdown.open = false;
            }

            form.action = trigger.dataset.action;
            postName.textContent = trigger.dataset.title;

            submitting = false;
            confirmButton.disabled = false;
            confirmButton.textContent = 'Delete Post';

            dialog.showModal();
        };

        // Prevent duplicate submissions
        form.addEventListener('submit', (event) => {
            if (submitting || !activeTrigger) {
                event.preventDefault();
                return;
            }

            submitting = true;
            confirmButton.disabled = true;
            confirmButton.textContent = 'Deleting...';
        });

        // Close when clicking outside the modal
        dialog.addEventListener('click', (event) => {
            if (event.target !== dialog || submitting) return;

            const rect = dialog.getBoundingClientRect();

            if (
                event.clientX < rect.left ||
                event.clientX > rect.right ||
                event.clientY < rect.top ||
                event.clientY > rect.bottom
            ) {
                dialog.close();
            }
        });

        // Restore focus after closing
        dialog.addEventListener('close', () => {
            if (activeTrigger) {
                const summary = activeTrigger
                    .closest('details')
                    ?.querySelector('summary');

                summary?.focus();
            }

            activeTrigger = null;
        });
    })();
</script>