@props([
    'post',
    'detail' => false,
    'showForum' => false,
])

@php
    // Current voting state
    $userVote = (int) ($post->user_vote ?? 0);
    $voteScore = (int) ($post->vote_score ?? 0);

    // Post category appearance
    $categoryIcon = match ($post->category) {
        'question' => 'help_outline',
        'discussion' => 'forum',
        'sharing' => 'lightbulb_outline',
        'collaboration' => 'groups',
        default => 'article',
    };

    $categoryStyle = match ($post->category) {
        'question' => 'bg-blue-50 text-blue-600',
        'discussion' => 'bg-purple-50 text-purple-600',
        'sharing' => 'bg-amber-50 text-amber-700',
        'collaboration' => 'bg-green-50 text-green-700',
        default => 'bg-gray-100 text-gray-600',
    };

    // Retrieve available post images
    $availableImages = $post->images
    ->map(function ($image) use ($post) {
        $image->setAttribute(
            'display_url',
            filled($image->signed_url)
                ? $image->signed_url
                : ($post->forum_id !== null
                    ? route('post-images.show', $image->id)
                    : null)
        );

        return $image;
    })
    ->filter(fn ($image) => filled($image->display_url))
    ->sortBy('id')
    ->take(5)
    ->values();

    $imageCount = $availableImages->count();

    // Determine image grid layout
    $imageGridClass = match ($imageCount) {
        1 => 'grid-cols-1',
        2 => 'grid-cols-2',
        3 => 'grid-cols-2 grid-rows-2',
        4 => 'grid-cols-2 grid-rows-2',
        5 => 'grid-cols-4 grid-rows-2',
        default => '',
    };

    // Determine responsive gallery height
    $imageHeightClass = match ($imageCount) {
        1 => 'h-56 sm:h-80',
        2 => 'h-48 sm:h-64',
        3, 4, 5 => 'h-56 sm:h-80',
        default => '',
    };
@endphp

<article
    @unless ($detail)
        data-post-card-link="{{ route('post.show', $post) }}"
    @endunless
    class="rounded-xl border border-gray-200 bg-white p-5 {{ !$detail ? 'cursor-pointer transition-colors hover:border-gray-300' : '' }}"
>

    <!-- Forum Source -->
    @if ($showForum && $post->forum_id !== null && $post->forum)

        <div class="mb-4 flex flex-wrap items-center gap-2 border-b border-gray-100 pb-3">

            <a
                href="{{ route('forum.show', $post->forum) }}"
                class="group inline-flex min-w-0 items-center gap-2 text-sm font-semibold text-blue-600 no-underline transition hover:text-blue-700"
            >
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-blue-50">
                    <span class="material-icon text-base">
                        {{ $post->forum->icon ?: 'forum' }}
                    </span>
                </span>

                <span class="break-words group-hover:underline">
                    {{ $post->forum->name }}
                </span>
            </a>

            <span class="text-gray-300">&middot;</span>

            <span class="inline-flex items-center gap-1 text-xs text-gray-500">
                <span class="material-icon text-sm">
                    {{ $post->forum->visibility === 'private' ? 'lock' : 'public' }}
                </span>

                {{ $post->forum->visibility === 'private' ? 'Private Forum' : 'Public Forum' }}
            </span>

        </div>

    @endif

    <!-- Post Author -->
    <div class="flex items-start justify-between gap-3">

        <div class="flex min-w-0 items-center gap-3">

            <x-profile-avatar :user="$post->user" class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-semibold text-blue-600">
                {{ Str::upper(Str::substr($post->user?->name ?? 'U', 0, 1)) }}
            </x-profile-avatar>

            <!-- Author Information -->
            <div class="min-w-0">
                <h3 class="break-words text-sm font-semibold text-gray-900">
                    {{ $post->user?->name ?? 'Unknown User' }}
                </h3>

                <p class="text-xs text-gray-500">
                    {{ $post->user?->major ?: 'Student' }}
                    &middot;
                    {{ $post->created_at?->diffForHumans() ?? 'Unknown time' }}

                    @if ($post->created_at && $post->updated_at && $post->updated_at->gt($post->created_at))
                        <span class="text-gray-400">
                            (edited {{ $post->updated_at->format('j M Y') }})
                        </span>
                    @endif
                </p>
            </div>

        </div>

        <!-- Category and Post Options -->
        <div class="flex shrink-0 items-center gap-2">

            <!-- Post Category -->
            <span class="inline-flex items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium {{ $categoryStyle }}">

                <span class="material-icon" style="font-size: 16px;">
                    {{ $categoryIcon }}
                </span>

                {{ ucfirst($post->category) }}

            </span>

            <!-- More Options -->
            @can('delete', $post)

                <details class="relative shrink-0">

                    <summary
                        aria-label="More options"
                        class="flex h-8 w-8 cursor-pointer list-none items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-gray-900 [&::-webkit-details-marker]:hidden">

                        <span class="material-icon">more_horiz</span>

                    </summary>

                    <div class="absolute right-0 top-full z-20 mt-2 w-44 overflow-hidden rounded-xl border border-gray-200 bg-white p-1 shadow-lg">

                        @can('update', $post)

                            <a href="{{ route('post.edit', $post) }}"
                                class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm font-medium text-gray-700 transition hover:bg-blue-50 hover:text-blue-600">

                                <span class="material-icon">edit</span>

                                Edit Post

                            </a>

                        @endcan

                        <button type="button"
                            data-action="{{ route('post.destroy', $post) }}"
                            data-title="{{ $post->title }}"
                            onclick="openDeletePostModal(this)"
                            class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-left text-sm font-medium text-red-600 transition hover:bg-red-50">

                            <span class="material-icon">delete_outline</span>

                            Delete Post

                        </button>

                    </div>

                </details>

            @endcan

        </div>

    </div>

        <!-- Post Title -->
        @if ($detail)

            <h1 class="mt-4 break-words text-2xl font-bold leading-tight tracking-tight text-gray-900">
                {{ $post->title }}
            </h1>

        @else

            <h3 class="mt-3 break-words text-base font-semibold leading-6 text-gray-900">

                <a href="{{ route('post.show', $post) }}"
                    class="cursor-pointer transition hover:text-blue-600">

                    {{ $post->title }}

                </a>

            </h3>

        @endif

    <!-- Post Content -->
    @if (filled($post->content))

        @if ($detail)

            <div class="markdown-content mt-3 min-w-0 text-sm text-gray-600">
                {!! \App\Support\MarkdownRenderer::render($post->content) !!}
            </div>

        @else

            <div class="mt-2 min-w-0" data-post-content-container>

                <div
                    id="post-content-{{ $post->id }}"
                    data-post-content
                    class="markdown-content line-clamp-3 min-w-0 text-sm text-gray-600"
                >
                    {!! \App\Support\MarkdownRenderer::render($post->content) !!}
                </div>

                <button
                    type="button"
                    data-post-content-toggle
                    aria-expanded="false"
                    aria-controls="post-content-{{ $post->id }}"
                    class="mt-1.5 hidden text-sm font-medium text-blue-600 transition hover:text-blue-700 hover:underline"
                >
                    Read more
                </button>

            </div>

        @endif

    @endif

    <!-- Post Images -->
    @if ($imageCount > 0)

        <div data-post-gallery class="mt-4 grid min-w-0 gap-1.5 overflow-hidden rounded-xl {{ $imageGridClass }} {{ $imageHeightClass }}">

            @foreach ($availableImages as $image)

                @php
                    $imageSpanClass = match (true) {
                        $imageCount === 3 && $loop->first => 'row-span-2',
                        $imageCount === 5 && $loop->first => 'col-span-2 row-span-2',
                        default => '',
                    };
                @endphp

                <div
                    data-post-image-container
                    class="relative min-h-0 min-w-0 overflow-hidden bg-gray-100 {{ $imageSpanClass }}">

                    <!-- Clickable Post Image -->
                    <button
                        type="button"
                        data-post-image-open
                        aria-label="Enlarge image {{ $loop->iteration }}"
                        class="group relative block h-full w-full cursor-zoom-in overflow-hidden">

                        <img
                            data-post-image
                            src="{{ $image->display_url }}"
                            alt="Image {{ $loop->iteration }} attached to {{ $post->title }}"
                            loading="lazy"
                            decoding="async"
                            referrerpolicy="no-referrer"
                            class="block h-full w-full object-cover transition duration-200 group-hover:brightness-90"
                        >

                        <span class="pointer-events-none absolute bottom-2 right-2 flex h-8 w-8 items-center justify-center rounded-lg bg-black/50 text-white opacity-0 transition group-hover:opacity-100">

                            <span class="material-icon" style="font-size: 20px;">
                                fullscreen
                            </span>

                        </span>

                    </button>

                    <!-- Image Failure Placeholder -->
                    <div
                        data-post-image-fallback
                        role="img"
                        aria-label="Image {{ $loop->iteration }} unavailable"
                        class="absolute inset-0 hidden flex-col items-center justify-center gap-1.5 bg-gray-100 p-2 text-center text-gray-400">

                        <span class="material-icon text-3xl" aria-hidden="true">
                            broken_image
                        </span>

                        <span class="break-words text-xs font-medium text-gray-500">
                            Image unavailable
                        </span>

                    </div>

                </div>

            @endforeach

        </div>

    @endif

    <!-- Post Tags -->
    @if ($post->tags->isNotEmpty())

        <div class="mt-4 flex flex-wrap gap-2">

            @foreach ($post->tags as $tag)

                <span class="break-all rounded-lg bg-gray-100 px-2.5 py-1 text-xs font-semibold text-gray-600">
                    #{{ $tag->name }}
                </span>

            @endforeach

        </div>

    @endif

    <!-- Post Actions -->
    <div class="mt-5 flex flex-wrap items-center justify-between gap-2 border-t border-gray-100 pt-4">

        <div class="flex items-center gap-4">

        <!-- Vote Score -->
        <div
            data-post-votes
            data-vote-url="{{ route('post.vote', $post) }}"
            data-user-vote="{{ $userVote }}"
            data-vote-score="{{ $voteScore }}"
            data-authenticated="{{ auth()->check() ? 'true' : 'false' }}"
            data-login-url="{{ route('login') }}"
            class="flex items-center gap-2"
        >
            <!-- Upvote -->
            <button
                type="button"
                data-vote-value="1"
                aria-label="Upvote"
                aria-pressed="{{ $userVote === 1 ? 'true' : 'false' }}"
                title="Upvote"
                class="flex cursor-pointer items-center justify-center rounded-md transition hover:text-orange-600 disabled:cursor-wait {{ $userVote === 1 ? 'text-orange-600' : 'text-gray-500' }}"
            >
                <span class="material-icon">
                    arrow_circle_up
                </span>
            </button>

            <!-- Current Score -->
            <span
                data-vote-score-display
                aria-live="polite"
                class="text-sm font-semibold tabular-nums {{ match ($userVote) {
                    1 => 'text-orange-600',
                    -1 => 'text-blue-600',
                    default => 'text-gray-700',
                } }}"
            >
                {{ $voteScore }}
            </span>

            <!-- Downvote -->
            <button
                type="button"
                data-vote-value="-1"
                aria-label="Downvote"
                aria-pressed="{{ $userVote === -1 ? 'true' : 'false' }}"
                title="Downvote"
                class="flex cursor-pointer items-center justify-center rounded-md transition hover:text-blue-600 disabled:cursor-wait {{ $userVote === -1 ? 'text-blue-600' : 'text-gray-500' }}"
            >
                <span class="material-icon">
                    arrow_circle_down
                </span>
            </button>

            <!-- Voting Feedback -->
            <span
                data-vote-feedback
                role="status"
                class="hidden text-xs text-red-500"
            ></span>
        </div>

            <!-- Comment Count -->
            <a href="{{ $detail ? '#comments' : route('post.show', $post) . '#comments' }}"
                class="flex cursor-pointer items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-blue-600">

                <span class="material-icon">
                    chat_bubble_outline
                </span>

                <span data-post-comment-count="{{ $post->id }}">
                    {{ $post->comments_count ?? 0 }}
                    {{ ($post->comments_count ?? 0) == 1 ? 'Comment' : 'Comments' }}
                </span>

            </a>

        </div>

        <!-- Share and Bookmark -->
        <div class="flex items-center gap-1">

            <!-- Share -->
            <button
                type="button"
                data-post-share
                data-share-url="{{ route('post.show', $post) }}"
                data-share-title="{{ $post->title }}"
                aria-label="Share post"
                aria-haspopup="dialog"
                title="Share post"
                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg text-gray-500 transition hover:bg-blue-50 hover:text-blue-600"
            >
                <span class="material-icon">share</span>
            </button>

            <!-- Bookmark Status -->
            <button
                type="button"
                data-post-bookmark
                data-post-id="{{ $post->id }}"
                data-bookmark-url="{{ route('post.bookmark', $post) }}"
                data-bookmarked="{{ ($post->is_bookmarked ?? false) ? 'true' : 'false' }}"
                data-authenticated="{{ auth()->check() ? 'true' : 'false' }}"
                data-login-url="{{ route('login') }}"
                aria-label="{{ ($post->is_bookmarked ?? false) ? 'Unsave post' : 'Save post' }}"
                aria-pressed="{{ ($post->is_bookmarked ?? false) ? 'true' : 'false' }}"
                title="{{ ($post->is_bookmarked ?? false) ? 'Unsave post' : 'Save post' }}"
                class="flex h-8 w-8 cursor-pointer items-center justify-center rounded-lg transition hover:bg-blue-50 hover:text-blue-600 {{ ($post->is_bookmarked ?? false) ? 'text-blue-600' : 'text-gray-500' }}"
            >
                <svg
                    data-bookmark-icon
                    xmlns="http://www.w3.org/2000/svg"
                    viewBox="0 0 24 24"
                    fill="{{ ($post->is_bookmarked ?? false) ? 'currentColor' : 'none' }}"
                    stroke="currentColor"
                    stroke-width="1.8"
                    stroke-linecap="round"
                    stroke-linejoin="round"
                    class="h-5 w-5"
                    aria-hidden="true"
                >
                    <path d="M6 4h12v17l-6-4-6 4V4z"/>
                </svg>
            </button>

        </div>

    </div>

</article>
