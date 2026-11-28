@extends('layout.focus')

@section('title', 'Create Forum | KARSA')

@section('content')

<div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
    <div class="mb-6">
        <a href="/forum" class="mb-4 inline-flex items-center gap-2 text-sm text-gray-500 transition hover:text-gray-900">
            <span class="material-icon">arrow_back</span>
            Back 
        </a>
        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
            Create A Forum
        </h1>
    </div>

    <!-- Form Card -->
    <section class="rounded-xl border border-gray-200 bg-white p-6">
        <div>
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Forum Name
            </label>

            <input type="text" name="forum_name" placeholder="Enter forum name" 
            class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>

        <div class="mt-5">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Description
            </label>

            <textarea name="description" rows="3" placeholder="What is your forum about?" 
            class="w-full resize-none rounded-lg border border-gray-200 px-4 py-3 text-sm leading-6 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"></textarea>
        </div>

        <!-- Category -->
        <div class="mt-5">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Forum Icon
            </label>

            <div class="flex flex-wrap gap-2">
                <label class="cursor-pointer">
                    <input type="radio" name="forum_icon" value="code"
                        class="peer sr-only" checked>
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon">code</span>
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="forum_icon" value="palette"
                        class="peer sr-only">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon">palette</span>
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="forum_icon" value="school"
                        class="peer sr-only">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon">school</span>
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="forum_icon" value="business"
                        class="peer sr-only">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon">business</span>
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="forum_icon" value="science"
                        class="peer sr-only">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon">science</span>
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="forum_icon" value="groups"
                        class="peer sr-only">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon">groups</span>
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="forum_icon" value="sports_esports"
                        class="peer sr-only">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon">analytics</span>
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="forum_icon" value="camera_alt"
                        class="peer sr-only">
                    <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon">camera_alt</span>
                    </span>
                </label>
            </div>

            <p class="mt-2 text-xs text-gray-400">
                Select an icon to represent your forum.
            </p>
        </div>

        <!-- Visibility -->
        <div class="mt-5">
            <label class="mb-3 block text-sm font-medium text-gray-700">
                Visibility
            </label>

            <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
                <label class="cursor-pointer">
                    <input type="radio" name="visibility" value="public" class="peer sr-only" checked>

                    <div class="rounded-xl border border-gray-200 p-4 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50">
                        <div class="mb-2 flex items-center gap-2">
                            <!-- buat icon -->
                            <span class="material-icon text-xl text-gray-500">
                                public
                            </span>
                            <!-- buat text -->
                            <span class="text-sm font-semibold text-gray-900">
                                Public
                            </span>
                        </div>

                        <p class="text-sm text-gray-500">
                            Anyone can discover and join this forum.
                        </p>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="visibility" value="private" class="peer sr-only">

                    <div class="rounded-xl border border-gray-200 p-4 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50">
                        <div class="mb-2 flex items-center gap-2">
                            <!-- buat icon -->
                            <span class="material-icon text-xl text-gray-500">
                                lock
                            </span>
                            <!-- buat text -->
                            <span class="text-sm font-semibold text-gray-900">
                                Private
                            </span>
                        </div>

                        <p class="text-sm text-gray-500">
                            Only invited members can join this forum.
                        </p>
                    </div>
                </label>
            </div>
        </div>


        <!-- Form Actions -->
        <div class="mt-6 flex justify-end gap-3 border-t border-gray-100 pt-5">
            <a href="#" class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                Cancel
            </a>
            <button type="button" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                Create Forum
            </button>
        </div>
    </section>
</div>

@endsection