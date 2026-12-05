<dialog id="forum-cancel-invitation-modal"
    class="m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl bg-white p-0 shadow-xl backdrop:bg-black/50">

    <div class="p-6">

        <div class="flex items-center justify-between">
            <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
                <span class="material-symbols-outlined">
                    person_remove
                </span>
            </div>

            <button type="button"
                onclick="closeCancelInvitationModal()"
                class="text-gray-400 hover:text-gray-700">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <h2 class="mt-4 text-xl font-bold text-gray-900">
            Cancel Invitation?
        </h2>

        <p class="mt-2 text-sm leading-relaxed text-gray-500">
            Are you sure you want to cancel the invitation sent to
            <strong id="cancel-invitation-name"
                class="font-semibold text-gray-900"></strong>?
            They will no longer be able to accept this invitation.
        </p>

        <form id="cancel-invitation-form" method="POST"
            class="mt-6 grid grid-cols-2 gap-3">

            @csrf
            @method('PATCH')

            <button type="button"
                onclick="closeCancelInvitationModal()"
                class="rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-semibold text-gray-600 hover:bg-gray-50">
                Keep Invitation
            </button>

            <button type="submit"
                id="cancel-invitation-submit"
                class="rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700">
                Cancel Invitation
            </button>

        </form>

    </div>
</dialog>

<script>
    function openCancelInvitationModal(button) {
        const modal = document.getElementById('forum-cancel-invitation-modal');
        const form = document.getElementById('cancel-invitation-form');

        form.action = button.dataset.cancelUrl;

        document.getElementById('cancel-invitation-name').textContent =
            button.dataset.recipientName;

        modal.showModal();
    }

    function closeCancelInvitationModal() {
        document.getElementById('forum-cancel-invitation-modal').close();
    }

    document.getElementById('forum-cancel-invitation-modal')
        .addEventListener('click', function (event) {
            if (event.target === this) {
                this.close();
            }
        });

    document.getElementById('cancel-invitation-form')
        .addEventListener('submit', function () {
            const button = document.getElementById('cancel-invitation-submit');

            button.disabled = true;
            button.textContent = 'Cancelling...';
        });
</script>
