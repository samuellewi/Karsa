@extends('layout.focus')

@section('title', 'Create Community Post | KARSA')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
    <div class="mb-6">
        <a href="{{ route('forum.show', $forum) }}" class="mb-4 inline-flex items-center gap-2 text-sm text-gray-500 transition hover:text-gray-900">
            <span class="material-icon">arrow_back</span>
            Back
        </a>

        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
            Create Community Post
        </h1>

        <div class="mt-4 flex items-center gap-3 rounded-xl border border-blue-100 bg-blue-50 p-4">

            <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-lg bg-white text-blue-600">
                <span class="material-icon">
                    {{ $forum->icon }}
                </span>
            </div>

            <div class="min-w-0 flex-1">
                <p class="text-xs text-gray-500">
                    Posting in
                </p>

                <p class="break-words text-sm font-semibold text-gray-900">
                    {{ $forum->name }}
                </p>
            </div>

            <span class="inline-flex items-center gap-1 text-xs font-medium text-gray-500">

                <span class="material-icon">
                    {{ $forum->visibility === 'private' ? 'lock' : 'public' }}
                </span>

                {{ ucfirst($forum->visibility) }}
            </span>

        </div>
    </div>

    <!-- Form Card -->
    <form action="{{ route('forum.posts.store', $forum) }}"
        method="POST"
        enctype="multipart/form-data"
        class="rounded-xl border border-gray-200 bg-white p-6">

        @csrf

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
                value="{{ old('title') }}"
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
                        @checked(old('category') === 'question')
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
                        @checked(old('category') === 'discussion')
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
                        @checked(old('category') === 'sharing')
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
                        @checked(old('category') === 'collaboration')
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
                class="w-full resize-y rounded-lg border border-gray-200 px-4 py-3 text-sm leading-6 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('content') }}</textarea>

            @error('content')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <!-- Image Upload -->
        <div class="mt-5">

            <div class="mb-2 flex items-center justify-between">
                <label for="post-images" class="text-sm font-medium text-gray-700">
                    Images (Optional)
                </label>

                <span id="image-count" class="text-xs text-gray-400">
                    0/5 images
                </span>
            </div>

            <!-- File Input -->
            <input type="file"
                id="post-images"
                name="images[]"
                accept="image/png,image/jpeg,image/webp"
                multiple
                class="sr-only">

            <!-- Drop Zone -->
            <button type="button"
                id="image-dropzone"
                class="flex w-full cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-200 px-6 py-8 transition hover:border-blue-400 hover:bg-blue-50 focus:outline-none focus:ring-2 focus:ring-blue-100 disabled:cursor-not-allowed disabled:opacity-60">

                <span class="material-icon text-3xl text-gray-400">
                    image
                </span>

                <span id="image-dropzone-text" class="mt-2 text-sm font-medium text-gray-700">
                    Click to upload or drag and drop
                </span>

                <span class="mt-1 text-xs text-gray-400">
                    JPG, JPEG, PNG, or WebP
                </span>

                <span class="mt-1 text-xs text-gray-400">
                    Maximum 2 MB per image
                </span>
            </button>

            <!-- Image Preview -->
            <div id="image-preview"
                class="mt-3 hidden grid-cols-2 gap-3 sm:grid-cols-3">
            </div>

            <!-- Image Error -->
            <p id="image-error"
                class="mt-2 hidden whitespace-pre-line text-xs text-red-600"
                aria-live="polite">
            </p>

            <p class="mt-2 text-xs text-gray-400">
                You can upload up to 5 images, with a maximum size of 2 MB each.
            </p>

            <!-- Backend Image Validation -->
            @error('images')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror

            @foreach ($errors->get('images.*') as $messages)
                @foreach ($messages as $message)
                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                @endforeach
            @endforeach

            @if ($errors->any())
                <p class="mt-2 text-xs text-gray-500">
                    If you previously selected images, please select them again.
                </p>
            @endif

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
            <a href="{{ route('forum.show', $forum) }}" class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                Cancel
            </a>

            <button type="submit"
                id="publish-button"
                class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-60">
                Publish Post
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

        const oldTags = {{ Illuminate\Support\Js::from(old('tags', [])) }};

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

        // Restore old tags after validation failure
        renderTags();
    });
</script>

<!-- Image Upload Script -->
<script>
    document.addEventListener('DOMContentLoaded', function () {

        const MAX_IMAGES = 5;
        const MAX_FILE_SIZE = 2 * 1024 * 1024;

        const ALLOWED_TYPES = [
            'image/jpeg',
            'image/png',
            'image/webp'
        ];

        const imageInput = document.getElementById('post-images');
        const dropzone = document.getElementById('image-dropzone');
        const dropzoneText = document.getElementById('image-dropzone-text');
        const imagePreview = document.getElementById('image-preview');
        const imageCount = document.getElementById('image-count');
        const imageError = document.getElementById('image-error');
        const publishButton = document.getElementById('publish-button');

        const form = imageInput.closest('form');

        let selectedImages = [];

        // Format file size
        function formatFileSize(bytes) {

            if (bytes < 1024) {
                return bytes + ' B';
            }

            if (bytes < 1024 * 1024) {
                return (bytes / 1024).toFixed(1) + ' KB';
            }

            return (bytes / (1024 * 1024)).toFixed(2) + ' MB';
        }

        // Show image error
        function showImageError(message) {

            imageError.textContent = message;
            imageError.classList.remove('hidden');
        }

        // Clear image error
        function clearImageError() {

            imageError.textContent = '';
            imageError.classList.add('hidden');
        }

        // Synchronize selected files with the file input
        function syncFileInput() {

            const dataTransfer = new DataTransfer();

            selectedImages.forEach(function (item) {
                dataTransfer.items.add(item.file);
            });

            imageInput.files = dataTransfer.files;
        }

        // Check for duplicate files
        function isDuplicate(file) {

            return selectedImages.some(function (item) {

                return item.file.name === file.name
                    && item.file.size === file.size
                    && item.file.lastModified === file.lastModified;
            });
        }

        // Render image previews
        function renderImages() {

            imagePreview.replaceChildren();

            imagePreview.classList.toggle(
                'hidden',
                selectedImages.length === 0
            );

            imagePreview.classList.toggle(
                'grid',
                selectedImages.length > 0
            );

            selectedImages.forEach(function (item, index) {

                // Image card
                const card = document.createElement('div');

                card.className =
                    'relative min-w-0 overflow-hidden rounded-lg border border-gray-200 bg-white';

                // Preview image
                const image = document.createElement('img');

                image.src = item.previewUrl;
                image.alt = item.file.name;

                image.className =
                    'aspect-[4/3] w-full object-cover';

                // Remove button
                const removeButton = document.createElement('button');

                removeButton.type = 'button';

                removeButton.className =
                    'absolute right-2 top-2 flex h-7 w-7 items-center justify-center rounded-full bg-gray-900/70 text-white transition hover:bg-red-600';

                removeButton.setAttribute(
                    'aria-label',
                    'Remove image ' + item.file.name
                );

                const removeIcon = document.createElement('span');

                removeIcon.className = 'material-icon text-base';
                removeIcon.textContent = 'close';

                removeButton.appendChild(removeIcon);

                removeButton.addEventListener('click', function () {
                    removeImage(index);
                });

                // File information
                const information = document.createElement('div');

                information.className = 'border-t border-gray-100 p-2';

                const fileName = document.createElement('p');

                fileName.className =
                    'truncate text-xs font-medium text-gray-700';

                fileName.textContent = item.file.name;
                fileName.title = item.file.name;

                const fileSize = document.createElement('p');

                fileSize.className = 'mt-1 text-xs text-gray-400';

                fileSize.textContent = formatFileSize(item.file.size);

                information.appendChild(fileName);
                information.appendChild(fileSize);

                card.appendChild(image);
                card.appendChild(removeButton);
                card.appendChild(information);

                imagePreview.appendChild(card);
            });

            // Update image counter
            imageCount.textContent =
                selectedImages.length + '/' + MAX_IMAGES + ' images';

            const limitReached =
                selectedImages.length >= MAX_IMAGES;

            dropzone.disabled = limitReached;

            dropzoneText.textContent = limitReached
                ? 'Maximum images reached'
                : 'Click to upload or drag and drop';

            // Keep the actual file input synchronized
            syncFileInput();
        }

        // Add selected images
        function addImages(files) {

            clearImageError();

            const errors = [];

            Array.from(files).forEach(function (file) {

                if (selectedImages.length >= MAX_IMAGES) {

                    errors.push(
                        'You can only upload up to 5 images.'
                    );

                    return;
                }

                if (!ALLOWED_TYPES.includes(file.type)) {

                    errors.push(
                        file.name + ': Only JPG, JPEG, PNG, and WebP images are allowed.'
                    );

                    return;
                }

                if (file.size === 0) {

                    errors.push(
                        file.name + ': The image is empty.'
                    );

                    return;
                }

                if (file.size > MAX_FILE_SIZE) {

                    errors.push(
                        file.name + ': Image size must not exceed 2 MB.'
                    );

                    return;
                }

                if (isDuplicate(file)) {

                    errors.push(
                        file.name + ': This image has already been selected.'
                    );

                    return;
                }

                selectedImages.push({
                    file: file,
                    previewUrl: URL.createObjectURL(file)
                });
            });

            renderImages();

            if (errors.length > 0) {

                showImageError(
                    [...new Set(errors)].join('\n')
                );
            }
        }

        // Remove selected image
        function removeImage(index) {

            URL.revokeObjectURL(
                selectedImages[index].previewUrl
            );

            selectedImages.splice(index, 1);

            clearImageError();
            renderImages();
        }

        // Open file picker
        dropzone.addEventListener('click', function () {

            if (selectedImages.length < MAX_IMAGES) {
                imageInput.click();
            }
        });

        // Handle file picker selection
        imageInput.addEventListener('change', function () {

            const files = Array.from(imageInput.files);

            addImages(files);
        });

        // Prevent browser default drag behavior
        ['dragenter', 'dragover', 'dragleave', 'drop']
            .forEach(function (eventName) {

                dropzone.addEventListener(
                    eventName,
                    function (event) {

                        event.preventDefault();
                        event.stopPropagation();
                    }
                );
            });

        // Highlight dropzone
        ['dragenter', 'dragover'].forEach(function (eventName) {

            dropzone.addEventListener(eventName, function () {

                if (selectedImages.length < MAX_IMAGES) {

                    dropzone.classList.add(
                        'border-blue-500',
                        'bg-blue-50'
                    );
                }
            });
        });

        // Remove dropzone highlight
        ['dragleave', 'drop'].forEach(function (eventName) {

            dropzone.addEventListener(eventName, function () {

                dropzone.classList.remove(
                    'border-blue-500',
                    'bg-blue-50'
                );
            });
        });

        // Handle dropped images
        dropzone.addEventListener('drop', function (event) {

            addImages(event.dataTransfer.files);
        });

        // Prepare files before publishing
        form.addEventListener('submit', function (event) {

            // Respect validation from the tags script
            if (event.defaultPrevented) {
                return;
            }

            syncFileInput();

            // Prevent accidental multiple submissions
            publishButton.disabled = true;
            publishButton.textContent = 'Publishing...';
        });

        // Restore button when returning through browser history
        window.addEventListener('pageshow', function () {

            publishButton.disabled = false;
            publishButton.textContent = 'Publish Post';
        });

        // Initial renders
        renderImages();
    });
</script>
@endsection