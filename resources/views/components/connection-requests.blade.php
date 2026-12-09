@extends('layout.app')

@section('title', 'Connection Requests | Karsa')

@section('content')

<!-- SUCCESS MESSAGE -->
@if (session('success'))
    <div class="mb-4 p-4 bg-green-100 text-green-700 rounded-lg">
        {{ session('success') }}
    </div>
@endif

<!-- ERROR MESSAGE -->
@if (session('error'))
    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded-lg">
        {{ session('error') }}
    </div>
@endif

<div class="min-h-screen space-y-6">

    <!-- PAGE HEADER -->
    <section>
        <a href="{{ route('people') }}"
            class="mb-4 inline-flex items-center gap-2 text-sm font-medium text-gray-500 transition hover:text-blue-600">
            <span class="material-icon text-lg">arrow_back</span>
            Back to People
        </a>

        <div>
            <h1 class="text-2xl font-bold text-gray-950">
                Connection Requests
            </h1>

            <p class="mt-1 text-sm text-gray-500">
                Manage your incoming Team Up requests.
            </p>
        </div>
    </section>

    <!-- REQUEST SUMMARY -->
    <section class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm">
        <div class="flex items-center gap-4">
            <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                <span class="material-icon text-2xl">group_add</span>
            </div>

            <div>
                <p class="text-sm text-gray-500">
                    Pending Requests
                </p>

                <h2 class="text-2xl font-bold text-gray-900">
                    {{ $incomingRequests->count() }}
                </h2>
            </div>
        </div>
    </section>

    <!-- INCOMING REQUESTS -->
    <section class="space-y-4">

        <div>
            <h2 class="text-lg font-bold text-gray-900">
                Received Requests
            </h2>

            <p class="mt-1 text-sm text-gray-500">
                Students who want to connect and collaborate with you.
            </p>
        </div>

        <div class="space-y-3">

            @forelse($incomingRequests as $request)

                <article class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm transition hover:border-blue-200 hover:shadow-md md:p-5">

                    <div class="flex flex-col gap-4 sm:flex-row sm:items-center">

                        <!-- PROFILE IMAGE -->
                        <div class="h-16 w-16 shrink-0 overflow-hidden rounded-full bg-gray-100">
                            @if($request->sender->avatar)
                                <img
                                    src="{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . $request->sender->avatar }}"
                                    alt="{{ $request->sender->name }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div class="flex h-full w-full items-center justify-center">
                                    <span class="material-icon text-3xl text-gray-400">
                                        person
                                    </span>
                                </div>
                            @endif
                        </div>

                        <!-- USER INFORMATION -->
                        <div class="min-w-0 flex-1">

                            <h3 class="text-base font-bold text-gray-900">
                                {{ $request->sender->name }}
                            </h3>

                            <p class="mt-1 text-sm text-gray-500">
                                {{ $request->sender->major ?: 'Major not specified' }}
                            </p>

                            <p class="mt-2 line-clamp-2 text-sm text-gray-600">
                                {{ $request->sender->bio ?: 'No introduction added yet.' }}
                            </p>

                            <!-- INTERESTS -->
                            <div class="mt-3 flex flex-wrap gap-1.5">
                                @forelse(collect($request->sender->interests ?? [])->take(3) as $interest)
                                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-700">
                                        {{ $interest }}
                                    </span>
                                @empty
                                    <span class="text-xs text-gray-400">
                                        No interests added.
                                    </span>
                                @endforelse
                            </div>

                            <p class="mt-3 text-xs text-gray-400">
                                Received {{ $request->created_at->diffForHumans() }}
                            </p>
                        </div>

                        <!-- ACCEPT AND REJECT ACTIONS -->
                        <div class="flex w-full flex-col gap-3 sm:w-36">

                            <!-- Accept Button -->
                            <form action="{{ route('people.requests.accept', $request->id) }}" method="POST">
                                @csrf
                                <button
                                    type="submit"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">

                                    <span class="material-icon text-xl">check</span>
                                    Accept
                                </button>
                            </form>

                            <!-- Reject Button -->
                            <form action="{{ route('people.requests.reject', $request->id) }}" method="POST">
                                @csrf
                                <button
                                    type="submit"
                                    onclick="return confirm('Are you sure you want to reject this request?')"
                                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-gray-200 px-6 py-3 font-semibold text-gray-500 transition hover:bg-gray-100">

                                    <span class="material-icon text-xl">close</span>
                                    Reject
                                </button>
                            </form>

                        </div>

                    </div>

                </article>

            @empty

                <!-- EMPTY STATE -->
                <div class="rounded-xl border border-gray-200 bg-white px-5 py-16 text-center shadow-sm">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-gray-100">
                        <span class="material-icon text-3xl text-gray-400">
                            group_off
                        </span>
                    </div>

                    <h3 class="mt-4 text-base font-bold text-gray-900">
                        No Pending Requests
                    </h3>

                    <p class="mx-auto mt-2 max-w-sm text-sm text-gray-500">
                        You don't have any incoming Team Up requests right now.
                        New requests will appear here.
                    </p>

                    <a href="{{ route('people') }}"
                        class="mt-5 inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                        Discover Students
                        <span class="material-icon text-lg">arrow_forward</span>
                    </a>

                </div>

            @endforelse

        </div>
    </section>

</div>

@endsection
