@extends('layout.app')

@section('title', 'People | Karsa')

@section('content')

<div class="min-h-screen">

    <!-- FLASH MESSAGES -->
    @if(session('success'))
        <div class="mb-4 rounded-lg bg-green-50 px-4 py-3 text-sm text-green-700">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="mb-4 rounded-lg bg-red-50 px-4 py-3 text-sm text-red-700">
            {{ session('error') }}
        </div>
    @endif

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_300px]">

        <main class="min-w-0 space-y-7">

            <!-- CONNECTION REQUESTS -->
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">

                <!-- HEADER -->
                <div class="flex items-center justify-between gap-4 p-4 md:px-6">
                    <div class="flex items-center gap-4">
                        <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-100 text-blue-600">
                            <span class="material-icon text-2xl">person_add</span>
                        </div>

                        <div>
                            <h2 class="font-bold text-gray-900">
                                Connection Requests
                            </h2>

                            <p class="mt-1 text-sm text-gray-500">
                                Manage your incoming connection requests.
                            </p>
                        </div>
                    </div>
                </div>

                <!-- REQUEST SUMMARY -->
                <div class="border-t border-gray-100 px-4 py-4 md:px-6">
                    <div class="flex items-center justify-between gap-4">

                        <div class="flex min-w-0 items-center gap-3">

                            <!-- INCOMING REQUEST AVATARS -->
                            <div class="flex shrink-0 -space-x-3">

                                @forelse($incomingRequests->take(3) as $request)

                                    <div class="h-10 w-10 overflow-hidden rounded-full border-2 border-white bg-gray-100">

                                        @if($request->sender->avatar)
                                            <img
                                                src="{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . $request->sender->avatar }}"
                                                alt="{{ $request->sender->name }}"
                                                class="h-full w-full object-cover"
                                            >
                                        @else
                                            <div class="flex h-full w-full items-center justify-center">
                                                <span class="material-icon text-xl text-gray-400">
                                                    person
                                                </span>
                                            </div>
                                        @endif

                                    </div>

                                @empty

                                    <div class="flex h-10 w-10 items-center justify-center rounded-full border-2 border-white bg-gray-100">
                                        <span class="material-icon text-xl text-gray-400">
                                            group_off
                                        </span>
                                    </div>

                                @endforelse

                            </div>

                            <!-- REQUEST INFORMATION -->
                            <div class="min-w-0">
                                <p class="text-sm font-semibold text-gray-800">
                                    {{ $incomingRequests->count() }} Pending Connection {{ $incomingRequests->count() === 1 ? 'Request' : 'Requests' }}
                                </p>

                                <p class="mt-1 text-xs text-gray-500">
                                    Review your incoming requests.
                                </p>
                            </div>

                        </div>

                        <!-- REVIEW REQUESTS BUTTON -->
                        <a href="{{ route('people.requests') }}"
                            class="flex shrink-0 items-center justify-center gap-2 whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

                            Review Requests

                            <span class="material-icon text-lg">
                                arrow_forward
                            </span>

                        </a>

                    </div>
                </div>

            </section>


            <!-- SUGGESTIONS FOR YOU -->
            <section>

                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-950">
                            Suggestions for You
                        </h2>

                        <p class="mt-1 text-sm text-gray-500">
                            Students you might be interested to connect with.
                        </p>
                    </div>
                </div>

                <!-- PROFILE CARDS -->
                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

                    @forelse($people->take(4) as $person)

                        <article class="rounded-xl border border-gray-200 bg-white p-3 text-center shadow-sm transition duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-md md:p-4">

                            <!-- PROFILE IMAGE -->
                            <div class="mx-auto mb-3 h-16 w-16 overflow-hidden rounded-full bg-gray-100 md:h-[76px] md:w-[76px]">

                                @if($person->avatar)
                                    <img
                                        src="{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . $person->avatar }}"
                                        alt="{{ $person->name }}"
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

                            <!-- NAME -->
                            <h3 class="truncate text-sm font-semibold text-gray-900">
                                {{ $person->name }}
                            </h3>

                            <!-- MAJOR -->
                            <p class="mt-1 truncate text-xs text-gray-500">
                                {{ $person->major ?: 'Major not specified' }}
                            </p>

                            <!-- INTERESTS -->
                            <div class="mb-4 mt-4 flex flex-wrap justify-center gap-1.5">

                                @foreach(collect($person->interests ?? [])->take(2) as $interest)
                                    <span class="rounded-full bg-blue-50 px-2 py-1 text-xs text-blue-700">
                                        {{ $interest }}
                                    </span>
                                @endforeach

                            </div>

                            <!-- TEAM UP BUTTON -->
                            <form action="{{ route('people.team-up', $person->id) }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="flex w-full items-center justify-center gap-1.5 rounded-lg bg-blue-600 py-2 text-xs font-semibold text-white transition hover:bg-blue-700 md:text-sm">

                                    <span class="material-icon text-lg">group</span>
                                    Team Up

                                </button>
                            </form>

                        </article>

                    @empty

                        <div class="col-span-full py-8 text-center">
                            <span class="material-icon text-4xl text-gray-300">
                                group_off
                            </span>

                            <p class="mt-2 text-sm text-gray-400">
                                No students available yet.
                            </p>
                        </div>

                    @endforelse

                </div>

            </section>


            <!-- DISCOVER STUDENTS -->
            <section>

                <div class="rounded-xl border border-gray-200 bg-white px-4 shadow-sm md:px-5">

                    @forelse($people as $person)

                        <article class="flex flex-col gap-4 border-b border-gray-100 py-4 transition last:border-0 hover:bg-gray-50/50 sm:flex-row sm:items-center">

                            <!-- PROFILE IMAGE -->
                            <div class="h-16 w-16 shrink-0 overflow-hidden rounded-full bg-gray-100 transition hover:scale-105 md:h-[76px] md:w-[76px]">

                                @if($person->avatar)
                                    <img
                                        src="{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . $person->avatar }}"
                                        alt="{{ $person->name }}"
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

                            <!-- STUDENT INFORMATION -->
                            <div class="min-w-0 flex-1">

                                <!-- NAME -->
                                <h3 class="text-sm font-semibold text-gray-900">
                                    {{ $person->name }}
                                </h3>

                                <!-- MAJOR -->
                                <p class="mt-2 text-xs text-gray-500">
                                    {{ $person->major ?: 'Major not specified' }}
                                </p>

                                <!-- BIO -->
                                <p class="mt-3 line-clamp-2 text-sm text-gray-600">
                                    {{ $person->bio ?: 'No introduction added yet.' }}
                                </p>

                                <!-- INTERESTS -->
                                <div class="mt-3 flex flex-wrap gap-1.5">

                                    @forelse(collect($person->interests ?? [])->take(3) as $interest)
                                        <span class="rounded-full bg-blue-50 px-3 py-1 text-xs text-blue-700">
                                            {{ $interest }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400">
                                            No interests added.
                                        </span>
                                    @endforelse

                                </div>

                            </div>

                            <!-- TEAM UP BUTTON -->
                            <div class="sm:ml-3">

                                <form action="{{ route('people.team-up', $person->id) }}" method="POST">
                                    @csrf

                                    <button type="submit"
                                        class="flex w-full items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 sm:w-auto">

                                        <span class="material-icon text-lg">group</span>
                                        Team Up

                                    </button>
                                </form>

                            </div>

                        </article>

                    @empty

                        <div class="py-10 text-center">
                            <span class="material-icon text-4xl text-gray-300">
                                group
                            </span>

                            <p class="mt-3 text-sm text-gray-500">
                                No students available yet.
                            </p>
                        </div>

                    @endforelse

                </div>

            </section>

        </main>


        <!-- RIGHT SIDEBAR -->
        <aside class="space-y-5">

            <!-- YOUR NETWORK -->
            <section class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">

                <!-- HEADER -->
                <div class="mb-4 flex items-center justify-between">

                    <h2 class="font-bold text-gray-900">
                        Your Network
                    </h2>

                    <div class="flex items-center gap-1 text-xs font-semibold text-blue-600">
                        {{ $connections->count() }}

                        <span>Connections</span>
                    </div>

                </div>

                <!-- CONNECTION LIST -->
                <div class="space-y-4">

                    @forelse($connections->take(5) as $connection)

                        <div class="flex items-center gap-3">

                            <!-- PROFILE IMAGE -->
                            <div class="h-11 w-11 shrink-0 overflow-hidden rounded-full bg-gray-100">

                                @if($connection->avatar)
                                    <img
                                        src="{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . $connection->avatar }}"
                                        alt="{{ $connection->name }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center">
                                        <span class="material-icon text-2xl text-gray-400">
                                            person
                                        </span>
                                    </div>
                                @endif

                            </div>

                            <!-- USER INFORMATION -->
                            <div class="min-w-0 flex-1">

                                <p class="truncate text-sm font-semibold text-gray-900">
                                    {{ $connection->name }}
                                </p>

                                <p class="truncate text-xs text-gray-500">
                                    {{ $connection->major ?: 'Student' }}
                                </p>

                            </div>

                            <!-- CONNECTION STATUS -->
                            <span class="material-icon text-xl text-blue-600">
                                check_circle
                            </span>

                        </div>

                    @empty

                        <!-- EMPTY STATE -->
                        <div class="py-6 text-center">

                            <span class="material-icon text-3xl text-gray-400">
                                diversity_3
                            </span>

                            <p class="mt-2 text-sm font-semibold text-gray-700">
                                No Connections Yet
                            </p>

                            <p class="mt-1 text-xs text-gray-500">
                                Start connecting with other students.
                            </p>

                        </div>

                    @endforelse

                </div>

            </section>


            <!-- PEOPLE YOU MAY KNOW -->
            <section class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">

                <!-- HEADER -->
                <div class="mb-5 flex items-center justify-between">

                    <h2 class="text-sm font-bold text-gray-900">
                        People You May Know
                    </h2>

                    <span class="text-xs font-semibold text-gray-400">
                        {{ $people->count() }} Students
                    </span>

                </div>

                <!-- PEOPLE LIST -->
                <div class="space-y-4">

                    @forelse($people->skip(4)->take(5) as $person)

                        <div class="group flex items-center gap-3">

                            <!-- PROFILE IMAGE -->
                            <div class="h-10 w-10 shrink-0 overflow-hidden rounded-full bg-gray-100 transition group-hover:scale-105">

                                @if($person->avatar)
                                    <img
                                        src="{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . $person->avatar }}"
                                        alt="{{ $person->name }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center">
                                        <span class="material-icon text-xl text-gray-400">
                                            person
                                        </span>
                                    </div>
                                @endif

                            </div>

                            <!-- USER INFORMATION -->
                            <div class="min-w-0 flex-1">

                                <h3 class="truncate text-sm font-semibold text-gray-800">
                                    {{ $person->name }}
                                </h3>

                                <p class="truncate text-xs text-gray-500">
                                    {{ $person->major ?: 'Major not specified' }}
                                </p>

                            </div>

                            <!-- TEAM UP BUTTON -->
                            <form action="{{ route('people.team-up', $person->id) }}" method="POST">
                                @csrf

                                <button type="submit"
                                    class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-600 transition hover:bg-blue-600 hover:text-white">

                                    <span class="material-icon text-xl">
                                        add
                                    </span>

                                </button>
                            </form>

                        </div>

                    @empty

                        <p class="py-4 text-center text-xs text-gray-400">
                            No more students to discover.
                        </p>

                    @endforelse

                </div>

            </section>

        </aside>

    </div>

</div>

@endsection
