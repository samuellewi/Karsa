<dialog
    id="comment-delete-modal"
    aria-labelledby="comment-delete-title"
    aria-describedby="comment-delete-description"
    class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl backdrop:bg-black/50"
>
    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
        <span class="material-icon text-2xl">
            delete
        </span>
    </div>

    <h2
        id="comment-delete-title"
        class="mt-4 text-lg font-semibold text-gray-900"
    >
        Delete Comment?
    </h2>

    <p
        id="comment-delete-description"
        class="mt-2 text-sm leading-relaxed text-gray-500"
    >
        Are you sure you want to delete this comment?
        Any nested replies under this comment will also
        be deleted. This action cannot be undone.
    </p>

    <form method="dialog" class="mt-6 flex justify-end gap-3">

        <button
            type="submit"
            value="cancel"
            autofocus
            class="cursor-pointer rounded-lg border border-gray-200 px-4 py-2 text-sm font-medium text-gray-600 transition hover:bg-gray-50"
        >
            Cancel
        </button>

        <button
            type="submit"
            value="delete"
            class="cursor-pointer rounded-lg bg-red-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-red-700"
        >
            Delete Comment
        </button>

    </form>
</dialog>