@extends('layout.focus')

@section('title', 'Edit Post | KARSA')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
    <div class="mb-6">
        <a href="{{ route('post.show', $post) }}" class="mb-4 inline-flex items-center gap-2 text-sm text-gray-500 transition hover:text-gray-900">
            <span class="material-icon">arrow_back</span>
            Back
        </a>

        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
            Edit Post
        </h1>
    </div>

    <!-- Form Card -->
    <form action="{{ route('post.update', $post) }}"
        method="POST"
        enctype="multipart/form-data"
        class="rounded-xl border border-gray-200 bg-white p-6">

        @csrf
        @method('PUT')

        <!-- Publish Error -->
        @error('publish')
            <div role="alert" class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-600">
                {{ $message }}
            </div>
        @enderror

        <!-- Post Title -->
        <div>
            <label for="post-title" class="mb-2 block text-sm font-medium text-gray-700">
                Post Title
            </label>

            <input type="text"
                id="post-title"
                name="title"
                value="{{ old('title', $post->title) }}"
                maxlength="255"
                required
                placeholder="Give your post a clear title..."
                class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

            @error('title')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Category -->
        <div class="mt-5">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Category
            </label>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <label class="cursor-pointer">
                    <input type="radio"
                        name="category"
                        value="question"
                        @checked(old('category', $post->category) === 'question')
                        required
                        class="peer sr-only">

                    <div class="flex flex-col items-center gap-2 rounded-lg border border-gray-200 px-4 py-4 text-gray-500 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon text-2xl">help_outline</span>
                        <span class="text-sm font-medium">Question</span>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio"
                        name="category"
                        value="discussion"
                        @checked(old('category', $post->category) === 'discussion')
                        class="peer sr-only">

                    <div class="flex flex-col items-center gap-2 rounded-lg border border-gray-200 px-4 py-4 text-gray-500 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon text-2xl">forum</span>
                        <span class="text-sm font-medium">Discussion</span>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio"
                        name="category"
                        value="sharing"
                        @checked(old('category', $post->category) === 'sharing')
                        class="peer sr-only">

                    <div class="flex flex-col items-center gap-2 rounded-lg border border-gray-200 px-4 py-4 text-gray-500 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon text-2xl">lightbulb_outline</span>
                        <span class="text-sm font-medium">Sharing</span>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio"
                        name="category"
                        value="collaboration"
                        @checked(old('category', $post->category) === 'collaboration')
                        class="peer sr-only">

                    <div class="flex flex-col items-center gap-2 rounded-lg border border-gray-200 px-4 py-4 text-gray-500 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon text-2xl">groups</span>
                        <span class="text-sm font-medium">Collaboration</span>
                    </div>
                </label>
            </div>

            @error('category')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Content -->
        <div class="mt-5">
            <label for="post-content" class="mb-2 block text-sm font-medium text-gray-700">
                Content <span class="font-normal text-gray-400">(Optional)</span>
            </label>

            <textarea
                id="post-content"
                name="content"
                rows="8"
                maxlength="10000"
                placeholder="Write your post here. Share your thoughts, explain your question, or provide details..."
                class="w-full resize-y rounded-lg border border-gray-200 px-4 py-3 text-sm leading-6 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('content', $post->content) }}</textarea>

            @error('content')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

                <!-- Attached Images -->
        <div class="mt-5">

            <div class="mb-2 flex items-center justify-between">

                <label class="text-sm font-medium text-gray-700">
                    Attached Images
                </label>

                <span class="flex items-center gap-1 text-xs text-gray-400">

                    <span class="material-icon text-base">lock</span>

                    Read-only

                </span>

            </div>

            @if ($post->images->isNotEmpty())

                <div class="grid grid-cols-2 gap-3 sm:grid-cols-3">

                    @foreach ($post->images as $image)

                        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">

                            <img src="{{ $image->display_url }}"
                                alt="Attached post image"
                                loading="lazy"
                                referrerpolicy="no-referrer"
                                class="aspect-[4/3] w-full object-cover">

                        </div>

                    @endforeach

                </div>

            @else

                <div class="rounded-lg border border-dashed border-gray-200 bg-gray-50 p-5 text-center">

                    <span class="material-icon text-3xl text-gray-400">
                        image
                    </span>

                    <p class="mt-1 text-sm text-gray-500">
                        No images attached to this post.
                    </p>

                </div>

            @endif

            <div class="mt-3 flex items-start gap-2 text-gray-400">

                <span class="material-icon text-base">info</span>

                <p class="text-xs leading-5">
                    To maintain the integrity of discussions, images cannot be added, removed, or replaced after a post has been published.
                </p>

            </div>

        </div>

        <!-- Tags -->
        <div class="mt-5">

            <div class="mb-2 flex items-center justify-between">
                <label for="post-tags" class="text-sm font-medium text-gray-700">
                    Tags
                </label>

                <span id="tag-count" class="text-xs text-gray-400">
                    0/7 tags
                </span>
            </div>

            <div class="flex items-center gap-2">
                <input type="text"
                    id="post-tags"
                    placeholder="Enter a tag..."
                    autocomplete="off"
                    class="min-w-0 flex-1 rounded-lg border border-gray-200 px-4 py-3 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-60">

                <button type="button"
                    id="add-tag-button"
                    class="shrink-0 rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-60">
                    Add
                </button>
            </div>

            <!-- Selected Tags -->
            <div id="tag-list" class="mt-3 flex flex-wrap gap-2"></div>

            <!-- Hidden Tag Inputs -->
            <div id="tag-inputs"></div>

            <!-- Tag Error -->
            <p id="tag-error"
                class="mt-2 hidden text-xs text-red-600"
                aria-live="polite">
            </p>

            <p class="mt-2 text-xs text-gray-400">
                Add relevant tags to help others discover your post.
                Maximum 7 tags, 50 characters each.
            </p>

            @error('tags')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @foreach ($errors->get('tags.*') as $messages)
                @foreach ($messages as $message)
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @endforeach
            @endforeach
        </div>

        <!-- Form Actions -->
        <div class="mt-6 flex justify-end gap-3 border-t border-gray-100 pt-5">
            <a href="{{ route('post.show', $post) }}" class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                Cancel
            </a>

            <button type="submit"
                id="publish-button"
                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60">
                Save Changes
            </button>
        </div>

    </form>
</div>

<!-- Tags Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const MAX_TAGS = 7;
        const MAX_TAG_LENGTH = 50;

        const tagInput = document.getElementById('post-tags');
        const addTagButton = document.getElementById('add-tag-button');
        const tagList = document.getElementById('tag-list');
        const tagInputs = document.getElementById('tag-inputs');
        const tagCount = document.getElementById('tag-count');
        const tagError = document.getElementById('tag-error');
        const form = tagInput.closest('form');

        const oldTags = {{ Illuminate\Support\Js::from(
            old('_method') === 'PUT'
                ? old('tags', [])
                : $post->tags->pluck('name')->all()
        ) }};

        let tags = Array.isArray(oldTags)
            ? oldTags.filter(tag => typeof tag === 'string')
            : [];

        // Normalize tag
        function normalizeTag(value) {
            return value
                .trim()
                .replace(/^#+/, '')
                .trim()
                .toLowerCase();
        }

        // Show error message
        function showError(message) {
            tagError.textContent = message;
            tagError.classList.remove('hidden');
        }

        // Clear error message
        function clearError() {
            tagError.textContent = '';
            tagError.classList.add('hidden');
        }

        // Render tags
        function renderTags() {

            tagList.replaceChildren();
            tagInputs.replaceChildren();

            tags.forEach(function (tag, index) {

                // Create tag badge
                const badge = document.createElement('span');

                badge.className =
                    'inline-flex max-w-full items-center gap-2 rounded-lg bg-blue-50 px-3 py-1.5 text-sm font-medium text-blue-600';

                // Create tag text
                const text = document.createElement('span');
                text.className = 'break-all';
                text.textContent = '#' + tag;

                // Create remove button
                const removeButton = document.createElement('button');

                removeButton.type = 'button';
                removeButton.className =
                    'shrink-0 text-blue-500 transition hover:text-blue-800';

                removeButton.setAttribute(
                    'aria-label',
                    'Remove tag ' + tag
                );

                const icon = document.createElement('span');

                icon.className = 'material-icon text-base';
                icon.textContent = 'close';

                removeButton.appendChild(icon);

                removeButton.addEventListener('click', function () {
                    removeTag(index);
                });

                badge.appendChild(text);
                badge.appendChild(removeButton);
                tagList.appendChild(badge);

                // Create hidden input for backend
                const hiddenInput = document.createElement('input');

                hiddenInput.type = 'hidden';
                hiddenInput.name = 'tags[]';
                hiddenInput.value = tag;

                tagInputs.appendChild(hiddenInput);
            });

            // Update tag counter
            tagCount.textContent = tags.length + '/' + MAX_TAGS + ' tags';

            const limitReached = tags.length >= MAX_TAGS;

            tagInput.disabled = limitReached;
            addTagButton.disabled = limitReached;

            tagInput.placeholder = limitReached
                ? 'Maximum tags reached'
                : 'Enter a tag...';
        }

        // Add tag
        function addTag() {

            clearError();

            const tag = normalizeTag(tagInput.value);

            if (!tag) {
                showError('Please enter a valid tag.');
                return false;
            }

            if (Array.from(tag).length > MAX_TAG_LENGTH) {
                showError('A tag cannot exceed 50 characters.');
                return false;
            }

            if (tags.includes(tag)) {
                showError('This tag already exists.');
                return false;
            }

            if (tags.length >= MAX_TAGS) {
                showError('You can only add up to 7 tags.');
                return false;
            }

            tags.push(tag);

            tagInput.value = '';

            renderTags();

            if (!tagInput.disabled) {
                tagInput.focus();
            }

            return true;
        }

        // Remove tag
        function removeTag(index) {

            tags.splice(index, 1);

            clearError();
            renderTags();
        }

        // Add tag using button
        addTagButton.addEventListener('click', addTag);

        // Add tag using Enter key
        tagInput.addEventListener('keydown', function (event) {

            if (event.key === 'Enter') {
                event.preventDefault();
                addTag();
            }
        });

        // Clear error when typing
        tagInput.addEventListener('input', clearError);

        // Include unfinished tag before publishing
        form.addEventListener('submit', function (event) {

            if (tagInput.value.trim() !== '') {

                if (!addTag()) {
                    event.preventDefault();
                    tagInput.focus();
                }
            }
        });

        // Prevent duplicate submissions
        const saveButton = document.getElementById('publish-button');

        form.addEventListener('submit', function (event) {
            if (event.defaultPrevented) {
                return;
            }

            saveButton.disabled = true;
            saveButton.textContent = 'Saving...';
        });

        window.addEventListener('pageshow', function () {
            saveButton.disabled = false;
            saveButton.textContent = 'Save Changes';
        });

        // Restore old tags after validation failure
        renderTags();
            });
</script>

@endsection