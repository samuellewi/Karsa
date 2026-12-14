
@extends('layout.app')

@section('title', 'Edit Forum | Karsa')

@section('content')

<div class="mx-auto max-w-3xl space-y-6">

    <!-- Back Button -->
    <a href="{{ route('forum.show', $forum) }}"
        class="inline-flex items-center gap-2 text-sm text-gray-500 transition hover:text-gray-900">

        <span class="material-icon">arrow_back</span>
        Back to Forum

    </a>

    <!-- Page Header -->
    <div>
        <h1 class="text-2xl font-bold tracking-tight text-gray-900">
            Edit Forum
        </h1>

        <p class="mt-1 text-sm text-gray-500">
            Update your community information and preferences.
        </p>
    </div>

    <!-- Validation Errors -->
    @if ($errors->any())
        <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">

            <p class="font-semibold">
                Please fix the following errors:
            </p>

            <ul class="mt-2 list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>

        </div>
    @endif

    <!-- Edit Form -->
    <form action="{{ route('forum.update', $forum) }}"
        method="POST"
        class="space-y-6">

        @csrf
        @method('PUT')

        <!-- Forum Information -->
        <section class="space-y-6 rounded-2xl border border-gray-200 bg-white p-6">

            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Forum Information
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Manage the basic information of your forum.
                </p>
            </div>

            <!-- Forum Name -->
            <div>
                <label for="forum_name"
                    class="mb-2 block text-sm font-medium text-gray-700">

                    Forum Name
                    <span class="text-red-500">*</span>

                </label>

                <input type="text"
                    id="forum_name"
                    name="forum_name"
                    value="{{ old('forum_name', $forum->name) }}"
                    maxlength="100"
                    required
                    class="w-full rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                @error('forum_name')
                    <p class="mt-1 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description"
                    class="mb-2 block text-sm font-medium text-gray-700">

                    Description
                    <span class="text-red-500">*</span>

                </label>

                <textarea id="description"
                    name="description"
                    rows="5"
                    maxlength="2000"
                    required
                    class="w-full resize-y rounded-xl border border-gray-200 px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('description', $forum->description) }}</textarea>

                @error('description')
                    <p class="mt-1 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Category -->
            <div>
                <label for="category"
                    class="mb-2 block text-sm font-medium text-gray-700">

                    Category
                    <span class="text-red-500">*</span>

                </label>

                @php
                    $categories = [
                        'academic' => 'Academic',
                        'technology' => 'Technology',
                        'business' => 'Business',
                        'design' => 'Design',
                        'others' => 'Others',
                    ];
                @endphp

                <select id="category"
                    name="category"
                    required
                    class="w-full rounded-xl border border-gray-200 bg-white px-4 py-3 text-sm text-gray-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    @foreach ($categories as $value => $label)

                        <option value="{{ $value }}"
                            @selected(old('category', $forum->category) === $value)>

                            {{ $label }}

                        </option>

                    @endforeach

                </select>

                @error('category')
                    <p class="mt-1 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <!-- Forum Icon -->
            <div>
                <p class="mb-2 text-sm font-medium text-gray-700">
                    Forum Icon
                </p>

                <p class="mb-3 text-xs text-gray-500">
                    Choose an icon that represents your community.
                </p>

                @php
                    $icons = [
                        'code' => 'Programming',
                        'palette' => 'Design',
                        'school' => 'Academic',
                        'business' => 'Business',
                        'science' => 'Science',
                        'groups' => 'Community',
                        'analytics' => 'Analytics',
                        'camera_alt' => 'Photography',
                    ];
                @endphp

                <div class="grid grid-cols-4 gap-3 sm:grid-cols-8">

                    @foreach ($icons as $value => $label)

                        <label class="cursor-pointer">

                            <input type="radio"
                                name="forum_icon"
                                value="{{ $value }}"
                                class="peer sr-only"
                                aria-label="{{ $label }}"
                                required
                                @checked(old('forum_icon', $forum->icon) === $value)>

                            <div title="{{ $label }}"
                                class="flex aspect-square items-center justify-center rounded-xl border border-gray-200 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-checked:text-blue-600 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500">

                                <span class="material-icon"
                                    style="font-size: 26px;">

                                    {{ $value }}

                                </span>

                            </div>

                        </label>

                    @endforeach

                </div>

                @error('forum_icon')
                    <p class="mt-1 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </div>

        </section>

        <!-- Forum Visibility -->
        <section class="space-y-4 rounded-2xl border border-gray-200 bg-white p-6">

            <div>
                <h2 class="text-lg font-semibold text-gray-900">
                    Forum Visibility
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Manage who can discover and access your community.
                </p>
            </div>

            <!-- Public Forum -->
            <label class="block cursor-pointer">

                <input type="radio"
                    name="visibility"
                    value="public"
                    class="peer sr-only"
                    required
                    @checked(old('visibility', $forum->visibility) === 'public')>

                <div class="flex items-center gap-4 rounded-xl border border-gray-200 p-4 transition hover:bg-gray-50 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white text-blue-600">

                        <span class="material-icon">
                            public
                        </span>

                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-900">
                            Public Forum
                        </p>

                        <p class="mt-1 text-xs leading-5 text-gray-500">
                            Anyone can discover and join this forum.
                        </p>
                    </div>

                </div>

            </label>

            <!-- Private Forum -->
            <label class="block cursor-pointer">

                <input type="radio"
                    name="visibility"
                    value="private"
                    class="peer sr-only"
                    required
                    @checked(old('visibility', $forum->visibility) === 'private')>

                <div class="flex items-center gap-4 rounded-xl border border-gray-200 p-4 transition hover:bg-gray-50 peer-checked:border-blue-600 peer-checked:bg-blue-50 peer-focus-visible:ring-2 peer-focus-visible:ring-blue-500">

                    <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white text-gray-600">

                        <span class="material-icon">
                            lock
                        </span>

                    </div>

                    <div>
                        <p class="text-sm font-semibold text-gray-900">
                            Private Forum
                        </p>

                        <p class="mt-1 text-xs leading-5 text-gray-500">
                            Only existing or authorized members can access this forum.
                        </p>
                    </div>

                </div>

            </label>

            @error('visibility')
                <p class="mt-1 text-xs text-red-600">
                    {{ $message }}
                </p>
            @enderror

            <!-- Information -->
            <div class="flex items-start gap-3 rounded-lg bg-gray-50 p-4">

                <span class="material-icon text-gray-500">
                    info
                </span>

                <p class="text-xs leading-5 text-gray-500">
                    Changing forum visibility will not remove existing members.
                </p>

            </div>

        </section>

        <!-- Form Actions -->
        <div class="flex flex-wrap items-center justify-end gap-3 border-t border-gray-200 pt-5">

            <a href="{{ route('forum.show', $forum) }}"
                class="rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">

                Cancel

            </a>

            <button type="submit"
                class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">

                <span class="material-icon">save</span>

                Save Changes

            </button>

        </div>

    </form>

</div>

@endsection
