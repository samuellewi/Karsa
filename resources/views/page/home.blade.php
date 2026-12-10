@extends('layout.app')

@section('title', 'Home | Karsa')

@section('content')
    <!-- banner -->
    <div class="space-y-5">

        <!-- Publish Success Notification -->
        @if (session('success'))

            <div id="publish-success-alert"
                role="status"
                class="flex items-center justify-between gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4">

                <div class="flex items-center gap-3">

                    <span class="material-icon shrink-0 text-green-600">
                        check_circle
                    </span>

                    <p class="text-sm font-medium text-green-800">
                        {{ session('success') }}
                    </p>

                </div>

                <button type="button"
                    aria-label="Dismiss notification"
                    onclick="document.getElementById('publish-success-alert').remove()"
                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-green-600 transition hover:bg-green-100">

                    <span class="material-icon">close</span>

                </button>

            </div>

        @endif

        <section>
            <div class="flex items-center justify-between gap-6 overflow-hidden rounded-xl bg-blue-100 px-7 py-6">
                <div class="max-w-xl">
                    <h1 class="text-3xl font-bold leading-tight tracking-tight text-gray-900">
                        Learn Together.<br>Build Together.
                    </h1>
                    <p class="mt-3 max-w-md text-sm leading-6 text-gray-600">
                        Ask questions, share knowledge, and find students
                        to collaborate on assignments and projects.
                    </p>

                    <!-- button -->
                    <div class="mt-4 flex flex-wrap items-center gap-3">
                        <a href="/create-post"
                           class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">
                            <span class="material-icon">add</span>
                            Create Post
                        </a>

                        <a href="#"
                           class="inline-flex items-center gap-2 rounded-lg border border-blue-600 bg-white px-4 py-2.5 text-sm font-medium text-gray-800 transition hover:bg-blue-50">
                            <span class="material-icon">handshake</span>
                            Find Collaborators
                        </a>
                    </div>
                </div>

                <div class="hidden shrink-0 md:block">
                    <img src="{{ asset('image/team-illustration.png') }}"
                        alt="Students collaborating"
                        class="h-48 w-auto object-contain">
                </div>
            </div>
        </section>

        <section class="grid grid-cols-1 gap-5 lg:grid-cols-3">
            <div class="min-w-0 space-y-4 lg:col-span-2">

                <!-- Dynamic Post Feed -->
                @forelse ($posts as $post)

                    <x-post-card :post="$post" />

                @empty

                    <!-- Empty State -->
                    <div class="flex flex-col items-center justify-center rounded-xl border border-dashed border-gray-200 bg-white px-6 py-16 text-center">

                        <div class="flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-blue-500">
                            <span class="material-icon text-4xl">
                                forum
                            </span>
                        </div>

                        <h2 class="mt-4 text-lg font-semibold text-gray-900">
                            No posts yet
                        </h2>

                        <p class="mt-2 max-w-sm text-sm leading-relaxed text-gray-500">
                            Be the first to start a discussion, ask a question,
                            or share your knowledge with the community.
                        </p>

                        <a href="{{ route('post.create') }}"
                            class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">

                            <span class="material-icon">add</span>
                            Create Post

                        </a>

                    </div>

                @endforelse

                <!-- Pagination -->
                @if ($posts->hasPages())

                    <div class="rounded-xl border border-gray-200 bg-white p-4">
                        {{ $posts->links() }}
                    </div>

                @endif

            </div>

            <aside aria-labelledby="coming-soon-heading" class="min-w-0 self-start rounded-xl border border-gray-200 bg-white p-5">
                <h2 id="coming-soon-heading" class="flex items-center gap-2 text-base font-semibold text-gray-900">
                    <span class="material-icon shrink-0 text-blue-600" aria-hidden="true">rocket_launch</span>
                    <span class="min-w-0 wrap-break-word">Coming Soon</span>
                </h2>

                <p class="mt-3 text-sm leading-6 wrap-break-word text-gray-600">
                    Discover more topics and connect with communities based on your interests in future updates.
                </p>

                <ul class="mt-4 space-y-2">
                    @foreach (['Programming' => 'code', 'Business' => 'work', 'Design' => 'palette', 'Analytics' => 'analytics'] as $category => $icon)
                        <li class="flex min-w-0 items-center gap-2 rounded-lg bg-gray-50 px-3 py-2 text-sm text-gray-600">
                            <span class="material-icon shrink-0 text-blue-600" aria-hidden="true">{{ $icon }}</span>
                            <span class="min-w-0 flex-1 wrap-break-word">{{ $category }}</span>
                            <span class="material-icon shrink-0 text-sm! text-gray-400" aria-hidden="true">lock</span>
                        </li>
                    @endforeach
                </ul>

                <p class="mt-4 border-t border-gray-100 pt-4 text-sm wrap-break-word text-gray-500">
                    More features are on the way!
                </p>
            </aside>
        </section>
    </div>
@endsection
