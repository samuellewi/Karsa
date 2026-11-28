@extends('layout.focus')

@section('title', 'Create Post | KARSA')

@section('content')
<div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">
    <div class="mb-6">
         <a href="/"class="mb-4 inline-flex items-center gap-2 text-sm text-gray-500 transition hover:text-gray-900">
            <span class="material-icon">arrow_back</span>
            Back
        </a>
        <h1 class="text-2xl font-semibold tracking-tight text-gray-900">
            Create post or ask something
        </h1>
    </div>

    <!-- Form Card -->
    <section class="rounded-xl border border-gray-200 bg-white p-6">
        <div>
            <label for="post-title" class="mb-2 block text-sm font-medium text-gray-700">
                Post Title
            </label>

            <input type="text" id="post-title" name="title" placeholder="Give your post a clear title..." 
            class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>

        <!-- Category -->
        <div class="mt-5">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Category
            </label>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
                <label class="cursor-pointer">
                    <input type="radio" name="category" value="question" class="peer sr-only">
                    <div class="flex flex-col items-center gap-2 rounded-lg border border-gray-200 px-4 py-4 text-gray-500 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon text-2xl">help_outline</span>
                        <span class="text-sm font-medium">Question</span>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="category" value="discussion" class="peer sr-only">
                    <div class="flex flex-col items-center gap-2 rounded-lg border border-gray-200 px-4 py-4 text-gray-500 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon text-2xl">forum</span>
                        <span class="text-sm font-medium">Discussion</span>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="category" value="sharing" class="peer sr-only">
                    <div class="flex flex-col items-center gap-2 rounded-lg border border-gray-200 px-4 py-4 text-gray-500 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon text-2xl">lightbulb_outline</span>
                        <span class="text-sm font-medium">Sharing</span>
                    </div>
                </label>

                <label class="cursor-pointer">
                    <input type="radio" name="category" value="collaboration" class="peer sr-only">
                    <div class="flex flex-col items-center gap-2 rounded-lg border border-gray-200 px-4 py-4 text-gray-500 transition hover:border-blue-300 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">
                        <span class="material-icon text-2xl">groups</span>
                        <span class="text-sm font-medium">Collaboration</span>
                    </div>
                </label>
            </div>
        </div>

        <!-- Content -->
        <div class="mt-5">
            <label for="post-content" class="mb-2 block text-sm font-medium text-gray-700">
                Content
            </label>

            <textarea id="post-content" name="content" rows="8" placeholder="Write your post here. Share your thoughts, explain your question, or provide details..."
                class="w-full resize-y rounded-lg border border-gray-200 px-4 py-3 text-sm leading-6 text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"></textarea>
        </div>

        <!-- Image Upload -->
        <div class="mt-5">
            <label class="mb-2 block text-sm font-medium text-gray-700">
                Images
            </label>

            <label for="post-images" class="flex cursor-pointer flex-col items-center justify-center rounded-xl border-2 border-dashed border-gray-200 px-6 py-8 transition hover:border-blue-400 hover:bg-blue-50/50">
                <span class="material-icon text-3xl text-gray-400">image</span>

                <p class="mt-2 text-sm font-medium text-gray-700">
                    Click to upload or drag and drop
                </p>

                <p class="mt-1 text-xs text-gray-400">
                    PNG, JPG, or WebP
                </p>

                <input type="file" id="post-images" name="images[]" accept="image/png, image/jpeg, image/webp" multiple class="sr-only">
            </label>
        </div>

        <!-- Tags -->
        <div class="mt-5">
            <label for="post-tags" class="mb-2 block text-sm font-medium text-gray-700">
                Tags
            </label>

            <div class="flex items-center gap-2">
                <input type="text" id="post-tags" name="tags" placeholder="Enter a tag..." class="min-w-0 flex-1 rounded-lg border border-gray-200 px-4 py-3 text-sm text-gray-900 outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                <button type="button" class="shrink-0 rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-gray-50">
                    Add
                </button>
            </div>

            <p class="mt-2 text-xs text-gray-400">
                Add relevant tags to help others discover your post.
            </p>
        </div>

        <!-- Form Actions -->
        <div class="mt-6 flex justify-end gap-3 border-t border-gray-100 pt-5">
            <a href="/" class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
                Cancel
            </a>

            <button type="button" class="rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                Publish Post
            </button>
        </div>
    </section>
</div>
@endsection