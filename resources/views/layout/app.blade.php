<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Karsa')</title>

    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,400,0,0"/>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-white text-brand antialiased">

    @include('components.topbar')

    <div class="h-16"></div>

    <div class="flex items-stretch">

        @include('components.sidebar')

        <main class="min-w-0 flex-1 p-8">
            @yield('content')
        </main> 

    </div>

    @include('components.footer')

<!-- Shared Post Image Lightbox -->
<dialog
    id="post-image-lightbox"
    aria-label="Post image preview"
    class="fixed inset-0 m-auto h-dvh max-h-none w-screen max-w-none overflow-hidden border-0 bg-transparent p-0 text-white backdrop:bg-black/95">

    <div class="relative flex h-full w-full items-center justify-center">

        <!-- Preview Image -->
        <img
            id="lightbox-image"
            alt="Post image preview"
            referrerpolicy="no-referrer"
            class="max-h-[85dvh] max-w-[85vw] object-contain"
        >

        <!-- Image Error -->
        <p
            id="lightbox-error"
            role="status"
            class="hidden text-sm text-gray-300">
            Image unavailable. Please refresh the page.
        </p>

        <!-- Close Button -->
        <button
            id="lightbox-close"
            type="button"
            autofocus
            aria-label="Close image preview"
            class="absolute right-5 top-5 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 transition hover:bg-white/20">

            <span class="material-icon">close</span>

        </button>

        <!-- Previous Image -->
        <button
            id="lightbox-prev"
            type="button"
            aria-label="Previous image"
            class="absolute left-3 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 transition hover:bg-white/20 sm:left-6">

            <span class="material-icon">chevron_left</span>

        </button>

        <!-- Next Image -->
        <button
            id="lightbox-next"
            type="button"
            aria-label="Next image"
            class="absolute right-3 flex h-10 w-10 items-center justify-center rounded-full bg-white/10 transition hover:bg-white/20 sm:right-6">

            <span class="material-icon">chevron_right</span>

        </button>

        <!-- Image Counter -->
        <div
            id="lightbox-counter"
            aria-live="polite"
            class="absolute bottom-5 rounded-full bg-white/10 px-4 py-2 text-sm font-medium">
            1 / 1
        </div>

    </div>

</dialog>

    @auth
        @include('components.post-delete-modal')
    @endauth

    <x-post-share-modal />

</body>
</html>
