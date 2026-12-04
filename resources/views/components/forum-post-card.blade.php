@php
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
@endphp

<article class="rounded-xl border border-gray-200 bg-white p-5 transition hover:border-blue-200 hover:shadow-sm sm:p-6">

    <!-- Post Header -->
    <div class="flex items-start justify-between gap-3">

        <!-- Author -->
        <div class="flex min-w-0 items-center gap-3">

            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-semibold text-blue-600">
                {{ Str::upper(Str::substr($post->user?->name ?? 'U', 0, 1)) }}
            </div>

            <div class="min-w-0">

                <p class="truncate text-sm font-semibold text-gray-900">
                    {{ $post->user?->name ?? 'Unknown User' }}
                </p>

                <p class="mt-0.5 text-xs text-gray-400">

                    @if ($post->user?->major)
                        {{ $post->user->major }}
                        &middot;
                    @endif

                    {{ $post->created_at->diffForHumans() }}

                </p>

            </div>

        </div>

        <!-- Post Category -->
        <span class="inline-flex shrink-0 items-center gap-1.5 rounded-lg px-2.5 py-1.5 text-xs font-medium {{ $categoryStyle }}">

            <span class="material-icon" style="font-size: 16px;">
                {{ $categoryIcon }}
            </span>

            {{ ucfirst($post->category) }}

        </span>

    </div>

    <!-- Post Title -->
    <h2 class="mt-4 break-words text-lg font-semibold tracking-tight text-gray-900">
        {{ $post->title }}
    </h2>

    <!-- Post Content -->
    <p class="mt-2 whitespace-pre-line break-words text-sm leading-7 text-gray-600">{{ $post->content }}</p>


    <!-- Image Gallery -->
    @if ($post->images->isNotEmpty())

        @php
            $imageCount = $post->images->count();
        @endphp

        <div class="mt-4 grid gap-2 {{ $imageCount === 1 ? 'grid-cols-1' : 'grid-cols-2' }}">

            @foreach ($post->images as $image)

                <button type="button"
                    onclick="const dialog = this.nextElementSibling; const preview = dialog.querySelector('img'); if (!preview.getAttribute('src')) preview.src = preview.dataset.src; dialog.showModal();"
                    aria-label="Enlarge image {{ $loop->iteration }}"
                    class="group relative overflow-hidden rounded-xl border border-gray-200 bg-gray-50">

                    <img
                        src="{{ route('post-images.show', $image->id) }}"
                        alt="Post attachment {{ $loop->iteration }}"
                        loading="lazy"
                        class="w-full transition duration-300 group-hover:brightness-90 {{ $imageCount === 1 ? 'max-h-[480px] object-contain' : 'aspect-video object-cover' }}">

                    <span class="absolute bottom-3 right-3 flex h-8 w-8 items-center justify-center rounded-lg bg-black/50 text-white opacity-0 transition group-hover:opacity-100">

                        <span class="material-icon">
                            fullscreen
                        </span>

                    </span>

                </button>

                <!-- Image Lightbox -->
                <dialog
                    aria-label="Image preview"
                    onclick="if (event.target === this) this.close()"
                    class="fixed inset-0 m-auto max-h-[95vh] w-fit max-w-[95vw] overflow-hidden rounded-xl bg-transparent p-0 backdrop:bg-black/80 backdrop:backdrop-blur-sm">

                    <div class="relative flex items-center justify-center">

                        <img
                            data-src="{{ route('post-images.show', $image->id) }}"
                            alt="Full size post attachment"
                            class="max-h-[85vh] max-w-[95vw] rounded-xl object-contain">

                        <button type="button"
                            autofocus
                            aria-label="Close image preview"
                            onclick="this.closest('dialog').close()"
                            class="absolute right-3 top-3 flex h-10 w-10 items-center justify-center rounded-full bg-black/60 text-white transition hover:bg-black/90">

                            <span class="material-icon">
                                close
                            </span>

                        </button>

                    </div>

                </dialog>

            @endforeach

        </div>

        @if ($imageCount > 1)
            <p class="mt-2 text-xs text-gray-400">
                {{ $imageCount }} images
            </p>
        @endif

    @endif


    <!-- Post Tags -->
    @if ($post->tags->isNotEmpty())

        <div class="mt-4 flex flex-wrap gap-2">

            @foreach ($post->tags as $tag)

                <span class="rounded-md bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-600">
                    #{{ $tag->name }}
                </span>

            @endforeach

        </div>

    @endif

    <!-- Post Footer -->
    <div class="mt-5 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100 pt-4">

        <div class="flex items-center gap-4">

            <!-- Comments -->
            <span class="inline-flex items-center gap-2 rounded-full bg-gray-50 px-3 py-2 text-sm text-gray-500">

                <span class="material-icon" style="font-size: 18px;">
                    chat_bubble_outline
                </span>

                {{ $post->comments_count }}
                {{ Str::plural('comment', $post->comments_count) }}

            </span>

        </div>

    </div>

</article>
