@props([
    'post',
    'comments',
    'canModerateComments' => false,
])

<section
    id="comments"
    data-post-discussion
    data-post-id="{{ $post->id }}"
    data-store-url="{{ route('comments.store', $post) }}"
    data-fetch-url="{{ route('comments.index', $post) }}"
    data-comments-count="{{ $post->comments_count ?? 0 }}"
    class="scroll-mt-24 rounded-xl border border-gray-200 bg-white p-5 sm:p-6"
>

    <!-- Discussion Header -->
    <div class="flex items-center justify-between gap-3">

        <h2 class="text-lg font-semibold text-gray-900">
            Discussion
        </h2>

        <span
            data-discussion-count
            class="text-sm text-gray-500"
        >
            {{ $post->comments_count ?? 0 }}
            {{ ($post->comments_count ?? 0) == 1 ? 'Comment' : 'Comments' }}
        </span>

    </div>

    <!-- Comment Composer -->
    @auth

        <form
            method="POST"
            action="{{ route('comments.store', $post) }}"
            data-comment-composer
            class="mt-5"
        >
            @csrf

            <textarea
                name="content"
                rows="4"
                required
                maxlength="2000"
                data-comment-input
                placeholder="Join the conversation..."
                class="w-full resize-y rounded-xl border border-gray-200 bg-white p-4 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
            ></textarea>

            <div class="mt-3 flex items-center justify-between gap-3">

                <div class="flex flex-col gap-1 text-xs text-gray-400">

                    <span class="flex items-center gap-1">
                        <span class="material-icon text-base">code</span>
                        Markdown & code snippets supported
                    </span>

                    <span data-comment-count>
                        0 / 2000
                    </span>

                </div>

                <button
                    type="submit"
                    class="cursor-pointer rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 disabled:opacity-50"
                >
                    Post Comment
                </button>

            </div>

            <p
                data-comment-feedback
                role="status"
                class="mt-2 hidden text-sm text-red-500"
            ></p>

        </form>

    @else

        <div class="mt-5 rounded-xl bg-gray-50 p-4 text-sm text-gray-600">

            <a href="{{ route('login') }}"
                class="font-semibold text-blue-600 hover:underline">
                Log in
            </a>

            to join the conversation.

        </div>

    @endauth

    <!-- Empty State -->
    <div
        data-comments-empty
        class="{{ $comments->isEmpty() ? '' : 'hidden' }} mt-6 border-t border-gray-100 py-10 text-center"
    >

        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 text-blue-500">
            <span class="material-icon text-3xl">forum</span>
        </div>

        <h3 class="mt-3 text-sm font-semibold text-gray-900">
            No comments yet
        </h3>

        <p class="mt-2 text-sm text-gray-500">
            Be the first to start the discussion.
        </p>

    </div>

    <!-- Comment List & Pagination -->
    <div data-comments-region>

        <x-comment-list
            :comments="$comments"
            :can-moderate-comments="$canModerateComments"
        />

    </div>

    @auth
        <x-comment-delete-modal />
    @endauth

</section>