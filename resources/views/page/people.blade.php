@extends('layout.app')

@section('title', 'People | Karsa')

@section('content')

<div class="min-h-screen">
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-[minmax(0,1fr)_300px]">
        <main class="min-w-0 space-y-7">
            <!--  CONNECTION REQUESTS  -->
            <section class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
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

                    <button type="button"
                        class="flex items-center gap-1 text-sm font-semibold text-blue-600 transition hover:text-blue-700">
                        View all
                        <span class="material-icon text-lg transition group-hover:translate-x-1">
                            arrow_forward
                        </span>
                    </button>
                </div>

                <div class="border-t border-gray-100 px-4 py-4 md:px-6">
                    <div class="flex items-center justify-between gap-4">
                        <div class="flex items-center gap-3">
                            <div class="flex -space-x-3">
                                <div class="h-10 w-10 rounded-full border-2 border-white bg-gray-100"></div>
                                <div class="h-10 w-10 rounded-full border-2 border-white bg-gray-100"></div>
                                <div class="h-10 w-10 rounded-full border-2 border-white bg-gray-100"></div>
                            </div>

                            <div>
                                <p class="text-sm font-semibold text-gray-800">
                                    Pending connection requests
                                </p>
                                <p class="mt-1 text-xs text-gray-500">
                                    Review your incoming requests.
                                </p>
                            </div>
                        </div>

                        <button type="button"
                            class="whitespace-nowrap rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                            Review Requests
                        </button>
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

                    <button type="button"
                        class="whitespace-nowrap text-sm font-semibold text-blue-600 transition hover:text-blue-700">
                        See all
                        <span class="material-icon align-middle text-lg">arrow_forward</span>
                    </button>
                </div>

                <!-- PROFILE CARDS TEMPLATE -->
                <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">
                    @for($i = 0; $i < 4; $i++)
                        <article class="rounded-xl border border-gray-200 bg-white p-3 text-center shadow-sm transition duration-200 hover:-translate-y-1 hover:border-blue-200 hover:shadow-md md:p-4">
                            {{-- PROFILE IMAGE --}}
                            <div class="mx-auto mb-3 h-16 w-16 rounded-full bg-gray-100 transition duration-200 hover:scale-105 md:h-[76px] md:w-[76px]">

                            </div>

                            {{-- NAME --}}
                            <div class="mx-auto h-4 w-3/4 rounded bg-gray-100">
                                
                            </div>

                            {{-- MAJOR --}}
                            <div class="mx-auto mt-2 h-3 w-1/2 rounded bg-gray-100">

                            </div>

                            {{-- SKILLS --}}
                            <div class="mb-4 mt-4 flex flex-wrap justify-center gap-1.5">
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-transparent">Skill</span>
                                <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-transparent">Skill</span>
                            </div>

                            {{-- CONNECT --}}
                            <button type="button"
                                class="flex w-full items-center justify-center gap-1.5 rounded-lg bg-blue-600 py-2 text-xs font-semibold text-white transition hover:bg-blue-700 md:text-sm">
                                <span class="material-icon text-lg">add</span>
                                Connect
                            </button>

                        </article>
                    @endfor
                </div>
            </section>


            {{-- DISCOVER STUDENTS --}}
            <section>
                <div class="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-950">
                            Discover Students
                        </h2>
                        <p class="mt-1 text-sm text-gray-500">
                            Explore students and find your next collaborator.
                        </p>
                    </div>

                    <select
                        class="rounded-lg border border-gray-200 bg-white px-3 py-2.5 text-sm font-medium text-gray-700 outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                        <option>Sort: Relevance</option>
                        <option>Newest</option>
                        <option>Name: A-Z</option>
                    </select>
                </div>

                {{-- STUDENT LIST TEMPLATE --}}
                <div class="rounded-xl border border-gray-200 bg-white px-4 shadow-sm md:px-5">
                    @for($i = 0; $i < 3; $i++)
                        <article class="flex flex-col gap-4 border-b border-gray-100 py-4 transition last:border-0 hover:bg-gray-50/50 sm:flex-row sm:items-center">
                            {{-- PROFILE IMAGE --}}
                            <div class="h-16 w-16 shrink-0 rounded-full bg-gray-100 transition hover:scale-105 md:h-[76px] md:w-[76px]"></div>
                            <div class="min-w-0 flex-1">

                                {{-- NAME --}}
                                <div class="h-4 w-40 rounded bg-gray-100">

                                </div>

                                {{-- MAJOR --}}
                                <div class="mt-2 h-3 w-52 rounded bg-gray-100">

                                </div>

                                {{-- BIO --}}
                                <div class="mt-3 h-3 w-full max-w-sm rounded bg-gray-100">

                                </div>

                                {{-- SKILLS --}}
                                <div class="mt-3 flex flex-wrap gap-1.5">
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-transparent">Skill</span>
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-transparent">Skill</span>
                                    <span class="rounded-full bg-gray-100 px-3 py-1 text-xs text-transparent">Skill</span>
                                </div>
                            </div>

                            {{-- CONNECT --}}
                            <div class="sm:ml-3">
                                <button type="button"
                                    class="flex w-full items-center justify-center gap-1.5 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700 sm:w-auto">
                                    <span class="material-icon text-lg">add</span>
                                    Connect
                                </button>
                            </div>
                        </article>
                    @endfor
                </div>
            </section>
        </main>


        {{-- RIGHT SIDEBAR --}}
        <aside class="space-y-5">
            {{-- YOUR NETWORK --}}
            <section class="bg-white border border-gray-200 rounded-xl p-4 shadow-sm">
                {{-- HEADER --}}
                <div class="flex items-center justify-between mb-4">
                    <h2 class="font-bold text-gray-900">
                        Your Network
                    </h2>

                    <button class="flex items-center gap-1 text-xs text-blue-600 font-semibold hover:text-blue-700 transition">
                        View all
                        <span class="material-icon text-lg">
                            arrow_forward
                        </span>
                    </button>
                </div>

                {{-- MUTUAL CONNECTIONS --}}
                <div class="bg-blue-50 hover:bg-blue-100 rounded-xl p-4 transition cursor-pointer">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-blue-100 flex items-center justify-center shrink-0">
                            <span class="material-icon text-2xl text-blue-600">
                                diversity_3
                            </span>
                        </div>

                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-gray-800">
                                Mutual Connections
                            </p>

                            <p class="text-sm text-gray-500 mt-1">
                                Discover mutual connections.
                            </p>
                        </div>
                    </div>
                </div>
            </section>



            {{-- PEOPLE YOU MAY KNOW --}}
            <section class="rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-sm font-bold text-gray-900">
                        People You May Know
                    </h2>

                    <button type="button"
                        class="whitespace-nowrap text-xs font-semibold text-blue-600 transition hover:text-blue-700">
                        See all
                        <span class="material-icon align-middle text-base">arrow_forward</span>
                    </button>
                </div>

                {{-- PEOPLE TEMPLATE --}}
                <div class="space-y-4">
                    @for($i = 0; $i < 5; $i++)
                        <div class="group flex items-center gap-3">
                            <div class="h-10 w-10 shrink-0 rounded-full bg-gray-100 transition group-hover:scale-105">

                            </div>

                            <div class="min-w-0 flex-1 space-y-2">
                                <div class="h-3 w-3/4 rounded bg-gray-100"></div>
                                <div class="h-2.5 w-1/2 rounded bg-gray-100"></div>
                            </div>

                            <button type="button"
                                class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full bg-blue-50 text-blue-600 transition hover:bg-blue-600 hover:text-white">
                                <span class="material-icon text-xl">add</span>
                            </button>
                        </div>
                    @endfor
                </div>
            </section>
        </aside>
    </div>
</div>

@endsection
