@extends('layout.app')

@section('title', $post->title . ' | Karsa')

@section('content')

<div class="mx-auto max-w-4xl space-y-5">

    <!-- Back Navigation -->
    <a href="{{ $post->forum_id !== null
        ? route('forum.show', ['forum' => $post->forum_id, 'tab' => 'posts'])
        : route('home') }}"
        class="inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-blue-600">

        <span class="material-icon">arrow_back</span>

        {{ $post->forum_id !== null ? 'Back to Forum' : 'Back to Home' }}

    </a>

    <!-- Forum Information -->
    @if ($post->forum)

        <div class="flex items-center gap-3 rounded-xl border border-gray-200 bg-white p-4">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-lg bg-blue-50 text-blue-600">

                <span class="material-icon">
                    {{ $post->forum->icon }}
                </span>

            </div>

            <div class="min-w-0 flex-1">

                <p class="text-xs text-gray-500">Posted in</p>

                <a href="{{ route('forum.show', $post->forum) }}"
                    class="break-words text-sm font-semibold text-gray-900 hover:text-blue-600">

                    {{ $post->forum->name }}

                </a>

            </div>

            <span class="inline-flex items-center gap-1 text-xs text-gray-500">

                <span class="material-icon" style="font-size: 16px;">
                    {{ $post->forum->visibility === 'private' ? 'lock' : 'public' }}
                </span>

                {{ ucfirst($post->forum->visibility) }}

            </span>

        </div>

    @endif

    <!-- Full Post -->
    <x-post-card :post="$post" :detail="true" />

    <!-- Discussion Section -->
    <section id="comments"
        class="scroll-mt-24 rounded-xl border border-gray-200 bg-white p-5 sm:p-6">

        <div class="flex items-center justify-between gap-3">

            <h2 class="text-lg font-semibold text-gray-900">
                Discussion
            </h2>

            <span class="text-sm text-gray-500">
                {{ $post->comments_count ?? 0 }}
                {{ ($post->comments_count ?? 0) == 1 ? 'Comment' : 'Comments' }}
            </span>

        </div>

        <!-- Comment Composer -->
        @auth

            <div class="mt-5">

                <textarea
                    rows="4"
                    disabled
                    placeholder="Join the conversation..."
                    class="w-full resize-none rounded-xl border border-gray-200 bg-gray-50 p-4 text-sm outline-none"></textarea>

                <div class="mt-3 flex items-center justify-between gap-3">

                    <p class="text-xs text-gray-400">
                        Comment functionality coming soon.
                    </p>

                    <button
                        type="button"
                        disabled
                        class="cursor-not-allowed rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white opacity-50">

                        Post Comment

                    </button>

                </div>

            </div>

        @else

            <div class="mt-5 rounded-xl bg-gray-50 p-4 text-sm text-gray-600">

                <a href="{{ route('login') }}"
                    class="font-semibold text-blue-600 hover:underline">

                    Log in

                </a>

                to join the conversation.

            </div>

        @endauth

        <!-- Discussion Placeholder -->
        <div class="mt-6 flex flex-col items-center border-t border-gray-100 py-10 text-center">

            <div class="flex h-14 w-14 items-center justify-center rounded-full bg-blue-50 text-blue-500">

                <span class="material-icon text-3xl">
                    forum
                </span>

            </div>

            <h3 class="mt-3 text-sm font-semibold text-gray-900">
                Discussion coming soon
            </h3>

            <p class="mt-2 max-w-sm text-sm text-gray-500">
                Comments and replies will be available in the next development phase.
            </p>

        </div>

    </section>

</div>

@endsection