@props([
    'comment',
    'depth' => 0,
    'canModerateComments' => false,
])

@php
    $isEdited = $comment->updated_at->gt($comment->created_at);

    $isAuthor = auth()->check()
        && auth()->id() == $comment->user_id;

    $canEdit = $isAuthor;

    $canDelete = $isAuthor || $canModerateComments;
@endphp

<div
    data-comment-item
    data-comment-id="{{ $comment->id }}"
    data-comment-depth="{{ $depth }}"
    class="min-w-0"
>
    <div class="flex items-start gap-3">

        <!-- Avatar -->
        <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-50 text-sm font-semibold text-blue-600">
            {{ Str::upper(Str::substr($comment->user?->name ?? 'U', 0, 1)) }}
        </div>

        <div class="min-w-0 flex-1">

            <!-- Author Information -->
            <div class="flex flex-wrap items-center gap-x-2 gap-y-1">

                <span class="text-sm font-semibold text-gray-900">
                    {{ $comment->user?->name ?? 'Unknown User' }}
                </span>

                <span class="text-xs text-gray-400">
                    {{ $comment->created_at->diffForHumans() }}
                </span>

                <span
                    data-comment-edited
                    class="text-xs text-gray-400 {{ $isEdited ? '' : 'hidden' }}"
                >
                    (edited)
                </span>

            </div>

            @if (filled($comment->user?->major))
                <p class="mt-0.5 text-xs text-gray-500">
                    {{ $comment->user->major }}
                </p>
            @endif

            <!-- Comment Content -->
            <div
                data-comment-content
                class="markdown-content mt-2 min-w-0 break-words text-sm leading-relaxed text-gray-700"
            >{!! \App\Support\MarkdownRenderer::render($comment->content) !!}</div>

            <!-- Original Markdown for Editing -->
            <template data-comment-raw>{{ $comment->content }}</template>

            <!-- Comment Actions -->
            @auth
                <div class="mt-2 flex flex-wrap items-center gap-4">

                    <button
                        type="button"
                        data-comment-reply
                        class="flex cursor-pointer items-center gap-1 text-xs font-medium text-gray-500 transition hover:text-blue-600"
                    >
                        <span class="material-icon text-base">reply</span>
                        Reply
                    </button>

                    @if ($canEdit)
                        <button
                            type="button"
                            data-comment-edit
                            data-update-url="{{ route('comments.update', $comment) }}"
                            class="cursor-pointer text-xs font-medium text-gray-500 transition hover:text-blue-600"
                        >
                            Edit
                        </button>
                    @endif

                    @if ($canDelete)
                        <button
                            type="button"
                            data-comment-delete
                            data-delete-url="{{ route('comments.destroy', $comment) }}"
                            class="cursor-pointer text-xs font-medium text-gray-500 transition hover:text-red-600"
                        >
                            Delete
                        </button>
                    @endif

                </div>
            @endauth

            <!-- Inline Form Container -->
            <div data-comment-form-container></div>

        </div>

    </div>

    <!-- Nested Replies -->
    @if ($depth < 2)
        <div
            data-comment-replies
            class="ml-4 mt-4 space-y-4 border-l border-gray-200 pl-3 sm:ml-5 sm:pl-4"
        >
            @foreach ($comment->replies as $reply)
                <x-comment-item
                    :comment="$reply"
                    :depth="$depth + 1"
                    :can-moderate-comments="$canModerateComments"
                />
            @endforeach
        </div>
    @endif

</div>