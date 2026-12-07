@props([
    'comments',
    'canModerateComments' => false,
])

<!-- Comment List -->
<div
    data-comments-list
    data-current-page="{{ $comments->currentPage() }}"
    data-last-page="{{ $comments->lastPage() }}"
    class="mt-6 space-y-6"
>
    @foreach ($comments as $comment)

        <x-comment-item
            :comment="$comment"
            :can-moderate-comments="$canModerateComments"
        />

    @endforeach
</div>

<!-- Comment Pagination -->
@if ($comments->hasPages())

    <div class="mt-6 border-t border-gray-100 pt-5">
        {{ $comments->links() }}
    </div>

@endif