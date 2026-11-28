
@extends('layout.app')

@section('title', 'Home | Karsa')

@section('content')
    <!-- banner -->
    <div class="space-y-5">  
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

        <!-- feed -->
        <section>
            <div class="grid grid-cols-1 gap-5 lg:grid-cols-3">
                <div class="space-y-4 lg:col-span-2">
                    <!-- card post -->
                    <article class="rounded-xl border border-gray-200 bg-white p-5">
                        <div class="flex items-start justify-between">
                            <div class="flex min-w-0 items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-gray-100 text-gray-500">
                                    <span class="material-icon">person</span>
                                </div>

                                <div class="min-w-0">
                                    <p class="truncate text-sm font-semibold text-gray-900">
                                        Student Name
                                    </p>
                                    <div class="mt-0.5 flex flex-wrap items-center gap-1 text-xs text-gray-500">
                                        <span>Computer Science</span>
                                        <span>·</span>
                                        <span>2 hours ago</span>
                                    </div>
                                </div>
                            </div>

                            <button type="button" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-gray-900">
                                <span class="material-icon">more_horiz</span>
                            </button>
                        </div>

                        <div class="mt-4">
                            <span class="inline-flex items-center rounded-md bg-blue-50 px-2.5 py-1 text-xs font-medium text-blue-700">
                                Programming
                            </span>
                        </div>

                        <div class="mt-3">
                            <h3 class="text-base font-semibold leading-6 text-gray-900">
                                How do I start learning Machine Learning from scratch?
                            </h3>
                            <p class="mt-2 line-clamp-3 text-sm leading-6 text-gray-600">
                                I've been interested in Machine Learning lately, but I'm still confused about where to start. Should I learn Python libraries first, understand the mathematics behind ML, or start building small projects? Would appreciate any recommendations from people who have been learning this field.
                            </p>
                        </div>

                        <!-- bagian tag -->
                        <div class="mt-4 flex flex-wrap gap-2">
                            <span class="px-2.5 py-1 text-xs font-semibold text-gray-600">
                                #machinelearning
                            </span>
                            <span class="px-2.5 py-1 text-xs font-semibold text-gray-600">
                                #python
                            </span>
                            <span class="px-2.5 py-1 text-xs font-semibold text-gray-600">
                                #beginner
                            </span>
                        </div>

                        <!-- action -->
                        <div class="mt-5 flex items-center justify-between border-t border-gray-100 pt-4">
                            <div class="flex items-center gap-4">
                                <!-- upvote downvote -->
                                <div class="flex items-center gap-1">
                                    <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 transition hover:bg-blue-50 hover:text-blue-600">
                                        <span class="material-icon">arrow_circle_up</span>
                                    </button>
                                    <span class="text-sm font-medium text-gray-700">
                                        0
                                    </span>
                                    <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 transition hover:bg-red-50 hover:text-red-600">
                                        <span class="material-icon">arrow_circle_down</span>
                                    </button>
                                </div>

                                <!-- coments -->
                                <button type="button" class="flex items-center gap-1.5 text-sm text-gray-500 transition hover:text-gray-900">
                                    <span class="material-icon text-[20px]">
                                        chat_bubble_outline
                                    </span>
                                    <span>Comments</span>
                                </button>
                            </div>

                            <!-- share dan save -->
                            <div class="flex items-center gap-1">
                                <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-gray-900">
                                    <span class="material-icon">share</span>
                                </button>

                                <button type="button" class="flex h-8 w-8 items-center justify-center rounded-lg text-gray-500 transition hover:bg-gray-100 hover:text-gray-900">
                                    <span class="material-icon">bookmark_border</span>
                                </button>
                            </div>
                        </div>
                    </article>
                </div>

                <!-- widget kanan -->
                <aside class="space-y-4">
                    <div class="rounded-xl border border-gray-200 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <h2 class="text-base font-semibold text-gray-900">
                                Trending Topics
                            </h2>
                            <span class="material-icon text-gray-400">
                                trending_up
                            </span>
                        </div>

                        <div class="mt-4 space-y-4">
                            <a href="#" class="flex items-center gap-3">
                                <span class="text-sm font-medium text-gray-400">01</span>
                                <span class="text-sm font-medium text-gray-700 transition hover:text-blue-600">
                                    #database
                                </span>
                            </a>
                            <a href="#" class="flex items-center gap-3">
                                <span class="text-sm font-medium text-gray-400">02</span>
                                <span class="text-sm font-medium text-gray-700 transition hover:text-blue-600">
                                    #webdevelopment
                                </span>
                            </a>
                            <a href="#" class="flex items-center gap-3">
                                <span class="text-sm font-medium text-gray-400">03</span>
                                <span class="text-sm font-medium text-gray-700 transition hover:text-blue-600">
                                    #uiux
                                </span>
                            </a>
                            <a href="#" class="flex items-center gap-3">
                                <span class="text-sm font-medium text-gray-400">04</span>
                                <span class="text-sm font-medium text-gray-700 transition hover:text-blue-600">
                                    #machinelearning
                                </span>
                            </a>
                            <a href="#" class="flex items-center gap-3">
                                <span class="text-sm font-medium text-gray-400">05</span>
                                <span class="text-sm font-medium text-gray-700 transition hover:text-blue-600">
                                    #projectcollab
                                </span>
                            </a>
                        </div>

                        <div class="mt-5 border-t border-gray-100 pt-4">
                            <a href="#" class="text-sm font-medium text-blue-600 transition hover:text-blue-700">
                                Explore all topics
                                <span class="material-icon align-middle text-base">arrow_forward</span>
                            </a>
                        </div>
                    </div>

                    <div class="rounded-xl border border-gray-200 bg-white p-5">
                        <div class="flex items-center justify-between">
                            <h2 class="text-base font-semibold text-gray-900">
                                Top Forum
                            </h2>
                            <span class="material-icon text-gray-400">
                                groups
                            </span>
                        </div>

                        <div class="mt-4 space-y-4">
                            <a href="#" class="group flex items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-purple-50 text-purple-600">
                                    <span class="material-icon">database</span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-gray-800 transition group-hover:text-blue-600">
                                        Data Science Hub
                                    </p>
                                    <p class="truncate text-xs text-gray-500">
                                        Data, AI & Machine Learning
                                    </p>
                                </div>

                                <span class="material-icon text-gray-400 transition group-hover:translate-x-1 group-hover:text-blue-600">
                                    chevron_right
                                </span>
                            </a>
                            
                            <a href="#" class="group flex items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                    <span class="material-icon">code</span>
                                </div>

                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-gray-800 transition group-hover:text-blue-600">
                                        Web Dev Indonesia
                                    </p>
                                    <p class="truncate text-xs text-gray-500">
                                        Web Development & Programming
                                    </p>
                                </div>

                                <span class="material-icon text-gray-400 transition group-hover:translate-x-1 group-hover:text-blue-600">
                                    chevron_right
                                </span>
                            </a>

                            <a href="#" class="group flex items-center gap-3">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-pink-50 text-pink-600">
                                    <span class="material-icon">palette</span>
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-sm font-semibold text-gray-800 transition group-hover:text-blue-600">
                                        Creative Space
                                    </p>
                                    <p class="truncate text-xs text-gray-500">
                                        Design & Creative Projects
                                    </p>
                                </div>

                                <span class="material-icon text-gray-400 transition group-hover:translate-x-1 group-hover:text-blue-600">
                                    chevron_right
                                </span>
                            </a>
                        </div>

                        <div class="mt-5 border-t border-gray-100 pt-4">
                            <a href="/forum" class="text-sm font-medium text-blue-600 transition hover:text-blue-700">
                                Explore forums
                                <span class="material-icon align-middle text-base">
                                    arrow_forward
                                </span>
                            </a>
                        </div>
                    </div>
                </aside>
            </div>
        </section>
    </div>
@endsection
