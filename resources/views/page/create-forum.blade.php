
@extends('layout.focus')

@section('title', 'Create Forum | KARSA')

@section('content')

<div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">

    <!-- Header -->
    <div class="mb-6">
        <a href="{{ route('forum.index') }}"
            class="mb-4 inline-flex items-center gap-2 text-sm text-gray-500 transition hover:text-gray-900">

            <span class="material-icon">arrow_back</span>
            Back
        </a>

        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
            Create A Forum
        </h1>
    </div>

    <!-- Form Card -->
    <form action="{{ route('forum.store') }}"
        method="POST"
        class="rounded-xl border border-gray-200 bg-white p-6">

        @csrf

        <!-- Validation Errors -->
        @if ($errors->any())
            <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4">
                <p class="mb-2 text-sm font-semibold text-red-700">
                    Please correct the following errors:
                </p>

                <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Forum Name -->
        <div>
            <label for="forum_name"
                class="mb-2 block text-sm font-medium text-gray-700">
                Forum Name
            </label>

            <input type="text"
                id="forum_name"
                name="forum_name"
                value="{{ old('forum_name') }}"
                placeholder="Enter forum name"
                maxlength="100"
                required
                class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>

        <!-- Description -->
        <div class="mt-5">
            <label for="description"
                class="mb-2 block text-sm font-medium text-gray-700">
                Description
            </label>

            <textarea id="description"
                name="description"
                rows="3"
                maxlength="2000"
                required
                placeholder="What is your forum about?"
                class="w-full resize-none rounded-lg border border-gray-200 px-4 py-3 text-sm leading-6 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('description') }}</textarea>
        </div>

        <!-- Category -->
        <div class="mt-5">
            <label for="category"
                class="mb-2 block text-sm font-medium text-gray-700">
                Category
            </label>

            <select id="category"
                name="category"
                required
                class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                <option value="" disabled @selected(!old('category'))>
                    Select a category
                </option>

                @foreach (['academic', 'technology', 'business', 'design', 'others'] as $category)
                    <option value="{{ $category }}"
                        @selected(old('category') === $category)>
                        {{ ucfirst($category) }}
                    </option>
                @endforeach

            </select>
        </div>

        <!-- Forum Icon -->
        <div class="mt-5">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Forum Icon
            </label>

            <div class="flex flex-wrap gap-2">

                @php
                    $icons = [
                        'code',
                        'palette',
                        'school',
                        'business',
                        'science',
                        'groups',
                        'analytics',
                        'camera_alt',
                    ];
                @endphp

                @foreach ($icons as $icon)

                    <label class="cursor-pointer">

                        <input type="radio"
                            name="forum_icon"
                            value="{{ $icon }}"
                            aria-label="{{ ucfirst(str_replace('_', ' ', $icon)) }}"
                            class="peer sr-only"
                            @checked(old('forum_icon', 'code') === $icon)>

                        <span class="flex h-11 w-11 items-center justify-center rounded-lg border border-gray-200 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">

                            <span class="material-icon">
                                {{ $icon }}
                            </span>

                        </span>

                    </label>

                @endforeach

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

                <!-- Public -->
                <label class="cursor-pointer">

                    <input type="radio"
                        name="visibility"
                        value="public"
                        class="peer sr-only"
                        @checked(old('visibility', 'public') === 'public')>

                    <div class="rounded-xl border border-gray-200 p-4 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50">

                        <div class="mb-2 flex items-center gap-2">

                            <span class="material-icon text-xl text-gray-500">
                                public
                            </span>

                            <span class="text-sm font-semibold text-gray-900">
                                Public
                            </span>

                        </div>

                        <p class="text-sm text-gray-500">
                            Anyone can discover and join this forum.
                        </p>

                    </div>

                </label>

                <!-- Private -->
                <label class="cursor-pointer">

                    <input type="radio"
                        name="visibility"
                        value="private"
                        class="peer sr-only"
                        @checked(old('visibility') === 'private')>

                    <div class="rounded-xl border border-gray-200 p-4 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50">

                        <div class="mb-2 flex items-center gap-2">

                            <span class="material-icon text-xl text-gray-500">
                                lock
                            </span>

                            <span class="text-sm font-semibold text-gray-900">
                                Private
                            </span>

                        </div>

                        <p class="text-sm text-gray-500">
                            Only authorized members can access this forum.
                        </p>

                    </div>

                </label>

            </div>
        </div>

        <!-- Form Actions -->
        <div class="mt-6 flex justify-end gap-3 border-t border-gray-100 pt-5">

            <a href="{{ route('forum.index') }}"
                class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                Cancel
            </a>

            <button type="submit"
                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                Create Forum
            </button>

        </div>

    </form>

</div>

@endsection
