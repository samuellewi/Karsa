@extends('layout.app')

@section('title', 'Saved | Karsa')

@section('content')

    {{-- Temporary dummy data --}}
    @php
        $savedPosts = [
            [
                'id' => 1,
                'name' => 'Student Name',
                'major' => 'Computer Science',
                'time' => '2 hours ago',
                'category' => 'Programming',
                'title' => 'How do I start learning Machine Learning from scratch?',
                'content' => "I've been interested in Machine Learning lately, but I'm still confused about where to start.",
                'tags' => ['machinelearning', 'python', 'beginner'],
                'votes' => 0,
            ],
            [
                'id' => 2,
                'name' => 'Alex',
                'major' => 'Information Systems',
                'time' => '5 hours ago',
                'category' => 'Programming',
                'title' => 'Best practices for building a Laravel project',
                'content' => 'What are the best practices for organizing a Laravel project when working in a team?',
                'tags' => ['laravel', 'webdevelopment', 'php'],
                'votes' => 8,
            ],
            [
                'id' => 3,
                'name' => 'Jessica',
                'major' => 'Visual Communication Design',
                'time' => '1 day ago',
                'category' => 'Design',
                'title' => 'How to improve UI/UX design skills?',
                'content' => 'Looking for recommendations on how to improve my design skills and build a better portfolio.',
                'tags' => ['uiux', 'design', 'figma'],
                'votes' => 12,
            ],
        ];
    @endphp

    <div class="max-w-5xl space-y-6">

        <!-- Page Header -->
        <section>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900">
                Saved Posts
            </h1>

            <p class="mt-2 text-sm text-gray-500">
                Easily access the posts and discussions you've saved.
            </p>
        </section>

        <!-- Saved Post Count -->
        <p id="saved-count" class="text-sm text-gray-500">
            {{ count($savedPosts) }} {{ count($savedPosts) === 1 ? 'saved post' : 'saved posts' }}
        </p>

        <!-- Saved Posts -->
        <section id="saved-posts" class="space-y-4">

            @foreach ($savedPosts as $post)

                <article data-saved-post
                    class="rounded-xl border border-gray-200 bg-white p-5">

                    <!-- User Information -->
                    <div class="flex items-start justify-between">

                        <div class="flex min-w-0 items-center gap-3">

                            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-500">
                                <span class="material-icon">person</span>
                            </div>

                            <div class="min-w-0">

                                <p class="truncate text-sm font-semibold text-gray-900">
                                    {{ $post['name'] }}
                                </p>

                                <div class="mt-0.5 flex flex-wrap items-center gap-1 text-xs text-gray-500">
                                    <span>{{ $post['major'] }}</span>
                                    <span>&middot;</span>
                                    <span>{{ $post['time'] }}</span>
                                </div>

                            </div>

                        </div>

                        <button type="button"
                            class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100">
                            <span class="material-icon">more_horiz</span>
                        </button>

                    </div>

                    <!-- Category -->
                    <div class="mt-4">
                        <span class="inline-flex items-center rounded-md bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                            {{ $post['category'] }}
                        </span>
                    </div>

                    <!-- Post Content -->
                    <div class="mt-3">

                        <h3 class="text-base font-semibold leading-6 text-gray-900">
                            {{ $post['title'] }}
                        </h3>

                        <p class="mt-2 line-clamp-3 text-sm leading-6 text-gray-600">
                            {{ $post['content'] }}
                        </p>

                    </div>

                    <!-- Tags -->
                    <div class="mt-4 flex flex-wrap gap-2">

                        @foreach ($post['tags'] as $tag)

                            <span class="px-2.5 py-1 text-xs font-semibold text-gray-600">
                                #{{ $tag }}
                            </span>

                        @endforeach

                    </div>

                    <!-- Post Actions -->
                    <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">

                        <div class="flex items-center gap-4">

                            <!-- Voting -->
                            <div class="flex items-center gap-1">

                                <button type="button"
                                    class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 transition hover:bg-blue-50 hover:text-blue-600">
                                    <span class="material-icon">arrow_circle_up</span>
                                </button>

                                <span class="text-sm font-medium text-gray-700">
                                    {{ $post['votes'] }}
                                </span>

                                <button type="button"
                                    class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 transition hover:bg-red-50 hover:text-red-600">
                                    <span class="material-icon">arrow_circle_down</span>
                                </button>

                            </div>

                            <!-- Comments -->
                            <button type="button"
                                class="flex items-center gap-1.5 text-sm text-gray-500 transition hover:text-gray-900">
                                <span class="material-icon">chat_bubble_outline</span>
                                <span>Comments</span>
                            </button>

                        </div>

                        <div class="flex items-center gap-1">

                            <!-- Share -->
                            <button type="button"
                                class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100">
                                <span class="material-icon">share</span>
                            </button>

                            <!-- Unsave -->
                            <button type="button"
                                data-unsave
                                title="Remove from saved"
                                aria-label="Remove from saved"
                                class="flex h-8 w-8 items-center justify-center rounded-lg bg-blue-50 text-blue-600 transition hover:bg-blue-100">

                                <svg xmlns="http://www.w3.org/2000/svg"
                                    width="20" height="20"
                                    viewBox="0 0 24 24"
                                    fill="currentColor">

                                    <path d="M6 3h12a1 1 0 0 1 1 1v17l-7-5-7 5V4a1 1 0 0 1 1-1z"/>

                                </svg>

                            </button>

                        </div>

                    </div>

                </article>

            @endforeach

        </section>

        <!-- Empty State -->
        <section id="empty-state"
            class="{{ count($savedPosts) > 0 ? 'hidden' : '' }} rounded-xl border border-gray-200 bg-white px-6 py-16 text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-blue-600">
                <span class="material-icon">bookmark_border</span>
            </div>

            <h2 class="mt-4 text-lg font-semibold text-gray-900">
                No saved posts yet
            </h2>

            <p class="mx-auto mt-2 max-w-sm text-sm leading-6 text-gray-500">
                Save interesting discussions and helpful posts
                to easily find them again later.
            </p>

            <a href="{{ route('home') }}"
                class="mt-6 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">

                <span class="material-icon">explore</span>
                Explore Posts

            </a>

        </section>

    </div>

    <!-- Temporary frontend interaction -->
    <script>
        const savedPosts = document.getElementById('saved-posts');
        const savedCount = document.getElementById('saved-count');
        const emptyState = document.getElementById('empty-state');

        document.querySelectorAll('[data-unsave]').forEach(button => {
            button.addEventListener('click', function () {

                const post = this.closest('[data-saved-post]');
                post.remove();

                const remainingPosts =
                    savedPosts.querySelectorAll('[data-saved-post]').length;

                savedCount.textContent =
                    remainingPosts + (remainingPosts === 1
                        ? ' saved post'
                        : ' saved posts');

                if (remainingPosts === 0) {
                    emptyState.classList.remove('hidden');
                }

            });
        });
    </script>

@endsection