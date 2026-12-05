
<dialog id="delete-forum-modal"
    aria-labelledby="delete-forum-title"
    class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl backdrop:bg-black/50 backdrop:backdrop-blur-sm">

    <!-- Modal Header -->
    <div class="flex items-start justify-between">

        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">

            <span class="material-icon" style="font-size: 26px;">
                delete
            </span>

        </div>

        <button type="button"
            aria-label="Close confirmation"
            onclick="closeDeleteForumModal()"
            class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-400 transition hover:bg-gray-100 hover:text-gray-700">

            <span class="material-icon">close</span>

        </button>

    </div>

    <!-- Modal Content -->
    <div class="mt-4">

        <h2 id="delete-forum-title"
            class="text-xl font-semibold text-gray-900">

            Delete forum?

        </h2>

        <p class="mt-2 text-sm leading-6 text-gray-500">

            Are you sure you want to delete
            <strong class="font-semibold text-gray-900">
                {{ $forum->name }}
            </strong>?

        </p>

    </div>

    <!-- Deletion Summary -->
    <div class="mt-4 space-y-3 rounded-xl border border-gray-100 bg-gray-50 p-4">

        <p class="text-xs font-medium text-gray-500">
            The following data will be permanently removed:
        </p>

        <div class="flex items-center gap-3 text-sm text-gray-600">

            <span class="material-icon text-gray-400">groups</span>

            {{ $forum->members_count }}
            {{ Str::plural('membership', $forum->members_count) }}

        </div>

        <div class="flex items-center gap-3 text-sm text-gray-600">

            <span class="material-icon text-gray-400">article</span>

            {{ $forum->posts_count }}
            {{ Str::plural('post', $forum->posts_count) }}

        </div>

        <div class="flex items-center gap-3 text-sm text-gray-600">

            <span class="material-icon text-gray-400">forum</span>

            Related comments and interactions

        </div>

    </div>

    <!-- Warning -->
    <div class="mt-4 flex items-start gap-2 rounded-lg bg-red-50 p-3 text-xs leading-5 text-red-600">

        <span class="material-icon">warning</span>

        <p>
            This action is permanent and cannot be undone.
        </p>

    </div>

    <!-- Modal Actions -->
    <form action="{{ route('forum.destroy', $forum) }}"
        method="POST"
        onsubmit="submitDeleteForum()"
        class="mt-6 flex gap-3 border-t border-gray-100 pt-5">

        @csrf
        @method('DELETE')

        <button type="button"
            autofocus
            onclick="closeDeleteForumModal()"
            class="flex-1 rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">

            Cancel

        </button>

        <button type="submit"
            id="confirm-delete-forum"
            class="flex-1 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-red-700 disabled:opacity-50">

            Delete Forum

        </button>

    </form>

</dialog>

<script>
    function openDeleteForumModal() {
        document.getElementById('forum-owner-menu')
            .removeAttribute('open');

        document.getElementById('delete-forum-modal')
            .showModal();
    }

    function closeDeleteForumModal() {
        document.getElementById('delete-forum-modal')
            .close();
    }

    function submitDeleteForum() {
        const button = document.getElementById(
            'confirm-delete-forum'
        );

        button.disabled = true;
        button.textContent = 'Deleting...';
    }

    document.getElementById('delete-forum-modal')
        .addEventListener('click', function (event) {

            if (event.target === this) {
                const rect = this.getBoundingClientRect();

                if (
                    event.clientX < rect.left ||
                    event.clientX > rect.right ||
                    event.clientY < rect.top ||
                    event.clientY > rect.bottom
                ) {
                    closeDeleteForumModal();
                }
            }
        });
</script>
