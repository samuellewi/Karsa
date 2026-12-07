@extends('layout.app')

@section('title', 'Saved | Karsa')

@section('content')

    <div
        data-saved-page
        data-saved-total="{{ $posts->total() }}"
        data-current-page="{{ $posts->currentPage() }}"
        data-last-page="{{ $posts->lastPage() }}"
        class="mx-auto w-full max-w-4xl space-y-6"
    >

        <!-- Page Header -->
        <div class="flex flex-wrap items-center justify-between gap-3">

            <div>
                <h1 class="text-2xl font-bold text-gray-900">
                    Saved Posts
                </h1>

                <p class="mt-1 text-sm text-gray-500">
                    Revisit posts you've saved for later.
                </p>
            </div>

            <span
                data-saved-count
                class="text-sm font-medium text-gray-500"
            >
                {{ $posts->total() }}
                {{ $posts->total() === 1 ? 'saved post' : 'saved posts' }}
            </span>

        </div>

        <!-- Saved Posts -->
        <div data-saved-posts class="space-y-5">

            @foreach ($posts as $post)

                <div data-saved-post="{{ $post->id }}">

                    <x-post-card :post="$post" :show-forum="true" />

                </div>

            @endforeach

        </div>

        <!-- Empty State -->
        <div
            data-saved-empty
            class="{{ $posts->total() > 0 ? 'hidden' : '' }} rounded-2xl border border-gray-200 bg-white px-6 py-16 text-center"
        >

            <div class="mx-auto mb-4 flex h-16 w-16 items-center justify-center rounded-full bg-blue-50">

                <span class="material-icon text-3xl text-blue-600">
                    bookmark_border
                </span>

            </div>

            <h2 class="text-lg font-semibold text-gray-900">
                No saved posts yet
            </h2>

            <p class="mx-auto mt-2 max-w-sm text-sm leading-relaxed text-gray-500">
                Save posts you find interesting so you can easily
                revisit them later.
            </p>

            <a
                href="{{ route('home') }}"
                class="mt-6 inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                Explore Posts
            </a>

        </div>

        <!-- Pagination -->
        @if ($posts->hasPages())

            <div data-saved-pagination>
                {{ $posts->links() }}
            </div>

        @endif

    </div>

@endsection