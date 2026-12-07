<dialog
    id="post-share-modal"
    aria-labelledby="post-share-title"
    class="fixed inset-0 m-auto w-[calc(100%-2rem)] max-w-md rounded-2xl border border-gray-200 bg-white p-6 shadow-xl backdrop:bg-black/50"
>

    <!-- Modal Header -->
    <div class="flex items-center justify-between gap-3">

        <h2
            id="post-share-title"
            class="text-lg font-semibold text-gray-900"
        >
            Share Post
        </h2>

        <form method="dialog">
            <button
                type="submit"
                aria-label="Close"
                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100"
            >
                <span class="material-icon">close</span>
            </button>
        </form>

    </div>

    <p class="mt-2 text-sm text-gray-500">
        Share this post with your friends.
    </p>

    <!-- Post Title -->
    <div class="mt-5 rounded-xl border border-gray-100 bg-gray-50 p-4">

        <p class="text-xs font-medium text-gray-500">
            Sharing
        </p>

        <p
            data-share-post-title
            class="mt-1 break-words text-sm font-semibold text-gray-900"
        ></p>

    </div>

    <!-- Share Link -->
    <div class="mt-5">

        <label
            for="post-share-link"
            class="mb-2 block text-sm font-medium text-gray-700"
        >
            Post Link
        </label>

        <div class="flex items-center gap-2">

            <input
                id="post-share-link"
                data-share-input
                type="text"
                readonly
                class="min-w-0 flex-1 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2.5 text-sm text-gray-600 outline-none"
            >

            <button
                type="button"
                data-share-copy
                class="flex shrink-0 cursor-pointer items-center gap-2 rounded-lg bg-blue-600 px-3 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700"
            >
                <span
                    data-share-copy-icon
                    class="material-icon text-base"
                >content_copy</span>

                <span data-share-copy-label>
                    Copy Link
                </span>
            </button>

        </div>

    </div>

    <!-- Native Share -->
    <button
        type="button"
        data-native-share
        hidden
        class="mt-4 flex w-full cursor-pointer items-center justify-center gap-2 rounded-xl border border-gray-200 px-4 py-2.5 text-sm font-medium text-gray-700 transition hover:bg-gray-50"
    >
        <span class="material-icon text-lg">share</span>
        More Sharing Options
    </button>

    <!-- Feedback -->
    <p
        data-share-feedback
        role="status"
        aria-live="polite"
        class="mt-3 hidden text-sm"
    ></p>

</dialog>