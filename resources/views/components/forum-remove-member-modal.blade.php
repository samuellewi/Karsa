
<dialog id="remove-member-modal"
    aria-labelledby="remove-member-title"
    class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl backdrop:bg-black/50 backdrop:backdrop-blur-sm">

    <div class="flex items-start justify-between">

        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
            <span class="material-icon" style="font-size: 26px;">
                person_remove
            </span>
        </div>

        <button type="button"
            aria-label="Close confirmation"
            onclick="closeRemoveMemberModal()"
            class="rounded-lg p-2 text-gray-400 hover:bg-gray-100">
            <span class="material-icon">close</span>
        </button>

    </div>

    <h2 id="remove-member-title"
        class="mt-4 text-xl font-semibold text-gray-900">
        Remove member?
    </h2>

    <p class="mt-2 text-sm leading-6 text-gray-500">
        Are you sure you want to remove
        <strong id="remove-member-name"
            class="text-gray-900"></strong>
        from this forum?
    </p>

    <div class="mt-4 rounded-lg bg-red-50 p-3 text-xs leading-5 text-red-600">
        This member will lose their membership privileges.
        Their existing posts and comments will not be deleted.
    </div>

    <form id="remove-member-form"
        method="POST"
        class="mt-6 flex gap-3 border-t border-gray-100 pt-5">

        @csrf
        @method('DELETE')

        <button type="button"
            autofocus
            onclick="closeRemoveMemberModal()"
            class="flex-1 rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-600 hover:bg-gray-50">
            Cancel
        </button>

        <button type="submit"
            id="confirm-remove-member"
            class="flex-1 rounded-lg bg-red-600 px-4 py-2.5 text-sm font-medium text-white hover:bg-red-700 disabled:opacity-50">
            Remove Member
        </button>

    </form>

</dialog>

<script>
    function openRemoveMemberModal(button) {
        document.getElementById('remove-member-name').textContent =
            button.dataset.memberName;

        document.getElementById('remove-member-form').action =
            button.dataset.removeUrl;

        button.closest('details')?.removeAttribute('open');

        document.getElementById('remove-member-modal').showModal();
    }

    function closeRemoveMemberModal() {
        document.getElementById('remove-member-modal').close();
    }

    document.getElementById('remove-member-form')
        .addEventListener('submit', function () {
            const button = document.getElementById('confirm-remove-member');

            button.disabled = true;
            button.textContent = 'Removing...';
        });

    document.getElementById('remove-member-modal')
        .addEventListener('close', function () {
            const button = document.getElementById('confirm-remove-member');

            button.disabled = false;
            button.textContent = 'Remove Member';
        });
</script>
