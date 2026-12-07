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
    <x-post-card
        :post="$post"
        :detail="true"
        :show-forum="true"
    />

    <!-- Discussion Section -->
    <x-post-discussion
    :post="$post"
    :comments="$comments"
    :can-moderate-comments="$canModerateComments"
    />

</div>

@endsection