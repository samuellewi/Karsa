@props([
    'value' => '',
])

@php
    $formattingButtons = [
        ['bold', 'format_bold', 'Bold'],
        ['italic', 'format_italic', 'Italic'],
        ['strikethrough', 'strikethrough_s', 'Strikethrough'],
        ['heading', 'title', 'Heading'],
        ['separator', '', ''],
        ['bullet-list', 'format_list_bulleted', 'Bullet list'],
        ['numbered-list', 'format_list_numbered', 'Numbered list'],
        ['quote', 'format_quote', 'Blockquote'],
        ['separator', '', ''],
        ['link', 'link', 'Insert link'],
        ['inline-code', 'code', 'Inline code'],
        ['code-block', 'terminal', 'Code block'],
    ];
@endphp

<div
    class="mt-5"
    data-markdown-editor
    data-preview-url="{{ route('markdown.preview') }}"
>

    <label for="post-content"
        class="mb-2 block text-sm font-medium text-gray-700">
        Content
        <span class="font-normal text-gray-400">(Optional)</span>
    </label>

    <div class="overflow-hidden rounded-lg border border-gray-200 transition focus-within:border-blue-500 focus-within:ring-2 focus-within:ring-blue-100">

        <!-- Editor Mode -->
        <div class="flex items-center gap-4 border-b border-gray-200 bg-gray-50 px-3">

            <button
                type="button"
                data-markdown-write
                aria-pressed="true"
                class="border-b-2 border-blue-600 px-2 py-2.5 text-sm font-semibold text-blue-600"
            >
                Write
            </button>

            <button
                type="button"
                data-markdown-preview
                aria-pressed="false"
                class="border-b-2 border-transparent px-2 py-2.5 text-sm font-semibold text-gray-500 hover:text-gray-900"
            >
                Preview
            </button>

        </div>

        <!-- Formatting Toolbar -->
        <div
        data-markdown-toolbar
        class="flex flex-wrap items-center gap-1 border-b border-gray-200 bg-gray-50 px-2 py-2"
        >

            @foreach ($formattingButtons as [$action, $icon, $label])

                @if ($action === 'separator')

                    <div class="mx-1 h-5 w-px bg-gray-300"></div>

                @else

                    <button
                        type="button"
                        data-markdown-action="{{ $action }}"
                        title="{{ $label }}"
                        aria-label="{{ $label }}"
                        class="flex h-8 w-8 items-center justify-center rounded-md text-gray-600 transition hover:bg-gray-200 hover:text-gray-900"
                    >
                        <span class="material-icon">
                            {{ $icon }}
                        </span>
                    </button>

                @endif

            @endforeach

        </div>

        <!-- Markdown Input -->
        <textarea
            id="post-content"
            name="content"
            rows="8"
            maxlength="10000"
            data-markdown-input
            placeholder="Write your post here. Markdown formatting is supported."
            class="block w-full resize-y border-0 px-4 py-3 text-sm leading-6 text-gray-900 outline-none placeholder:text-gray-400"
        >{{ $value }}</textarea>

    <!-- Markdown Preview -->
    <div
        data-markdown-preview-panel
        aria-live="polite"
        class="markdown-content hidden min-h-56 min-w-0 px-4 py-3 text-sm text-gray-600"
    ></div>

    </div>

    <!-- Editor Information -->
    <div class="mt-2 flex flex-wrap items-center justify-between gap-2 text-xs text-gray-400">

        <span class="flex items-center gap-1">
            <span class="material-icon" style="font-size: 14px;">
                info
            </span>

            Markdown formatting supported.
        </span>

        <span data-markdown-count>
            0 / 10000
        </span>

    </div>

    @error('content')
        <p class="mt-1 text-sm text-red-500">
            {{ $message }}
        </p>
    @enderror

</div>