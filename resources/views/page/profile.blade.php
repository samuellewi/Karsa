@extends('layout.app')

@section('title', 'Profile | Karsa')

@section('content')

@php
    /* PROFILE CONFIGURATION */

    $isOwnProfile = $isOwnProfile ?? true;
@endphp

<div class="min-h-screen max-w-6xl mx-auto px-14">
    <div class="grid grid-cols-1 gap-6">
        
        <!-- MAIN CONTENT -->
        <main class="min-w-0 space-y-6">
            <!-- PROFILE HEADER -->
            <section class="bg-white border border-gray-200 rounded-xl shadow-sm overflow-hidden">
                
                <!-- COVER -->
                <div
                    class="relative h-36 md:h-48 bg-gradient-to-r from-blue-100 via-blue-50 to-indigo-100 bg-cover bg-center"
                    @if($user->cover_image)
                        style="background-image: url('{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . $user->cover_image }}')"
                    @endif
                >
                    @if($isOwnProfile)
                        <form
                            action="{{ route('profile.image.update') }}"
                            method="POST"
                            enctype="multipart/form-data"
                        >
                            @csrf

                            <input
                                type="hidden"
                                name="type"
                                value="cover"
                            >

                            <label
                                for="coverUpload"
                                class="absolute top-4 right-4 w-9 h-9 rounded-full bg-white/90 hover:bg-white text-gray-700 flex items-center justify-center shadow-sm transition cursor-pointer"
                            >
                                <span class="material-icon text-xl">edit</span>
                            </label>

                            <input
                                type="file"
                                id="coverUpload"
                                name="image"
                                accept="image/jpeg,image/png,image/webp"
                                class="hidden"
                                onchange="this.form.submit()"
                            >
                        </form>
                    @endif
                </div>

                <!-- PROFILE INFORMATION -->
                <div class="px-5 md:px-7 pb-6">
                    <div class="flex flex-col sm:flex-row sm:items-end sm:justify-between gap-4">
                        <!-- AVATAR -->
                        <div class="-mt-12 relative">
                            @if($isOwnProfile)
                                <form
                                    action="{{ route('profile.image.update') }}"
                                    method="POST"
                                    enctype="multipart/form-data"
                                >
                                    @csrf
                                    <input type="hidden" name="type" value="avatar">
                                    <label for="avatarUpload" class="cursor-pointer block">
                                        @if($user->avatar)
                                            <img
                                                src="{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . $user->avatar }}"
                                                alt="{{ $user->name }}"
                                                class="w-24 h-24 md:w-28 md:h-28 rounded-full border-4 border-white object-cover shadow-sm"
                                            >
                                        @else
                                            <div class="w-24 h-24 md:w-28 md:h-28 rounded-full bg-blue-50 border-4 border-white flex items-center justify-center shadow-sm">
                                                <span class="material-icon text-5xl text-blue-300">
                                                    person
                                                </span>
                                            </div>
                                        @endif
                                    </label>

                                    <label
                                        for="avatarUpload"
                                        class="absolute bottom-0 right-0 w-8 h-8 rounded-full bg-white border border-gray-200 shadow-sm flex items-center justify-center cursor-pointer hover:bg-gray-50 transition"
                                    >
                                        <span class="material-icon text-lg text-gray-600">
                                            camera_alt
                                        </span>
                                    </label>

                                    <input
                                        type="file"
                                        id="avatarUpload"
                                        name="image"
                                        accept="image/jpeg,image/png,image/webp"
                                        class="hidden"
                                        onchange="this.form.submit()"
                                    >
                                </form>
                            @else

                                <!-- OTHER USER AVATAR -->
                                @if($user->avatar)
                                    <img
                                        src="{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . $user->avatar }}"
                                        alt="{{ $user->name }}"
                                        class="w-24 h-24 md:w-28 md:h-28 rounded-full border-4 border-white object-cover shadow-sm"
                                    >
                                @else
                                    <div class="w-24 h-24 md:w-28 md:h-28 rounded-full bg-blue-50 border-4 border-white flex items-center justify-center shadow-sm">
                                        <span class="material-icon text-5xl text-blue-300">
                                            person
                                        </span>
                                    </div>
                                @endif
                            @endif
                        </div>
    
                        <!-- ACTION BUTTONS -->
                        <div class="flex items-center gap-2">
                            @if($isOwnProfile)
                                <button
                                    type="button"
                                    onclick="openEditProfile()"
                                    class="flex items-center justify-center gap-2 px-4 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition"
                                >
                                    <span class="material-icon text-lg">edit</span>
                                    Edit Profile
                                </button>
                            @else
                                @if($connectionStatus === 'accepted')
                                    <button
                                        type="button"
                                        disabled
                                        class="flex items-center justify-center gap-2 px-5 py-2.5 bg-green-50 text-green-700 rounded-lg text-sm font-semibold cursor-default"
                                    >
                                        <span class="material-icon text-lg">check_circle</span>
                                        Connected
                                    </button>

                                @elseif($connectionStatus === 'pending')

                                    <button
                                        type="button"
                                        disabled
                                        class="flex items-center justify-center gap-2 px-5 py-2.5 bg-gray-100 text-gray-600 rounded-lg text-sm font-semibold cursor-default"
                                    >
                                        <span class="material-icon text-lg">schedule</span>
                                        Pending
                                    </button>

                                @else

                                    <form
                                        action="{{ route('people.team-up', $user->id) }}"
                                        method="POST"
                                    >
                                        @csrf
                                        <button
                                            type="submit"
                                            class="flex items-center justify-center gap-2 px-5 py-2.5 bg-blue-600 hover:bg-blue-700 text-white rounded-lg text-sm font-semibold transition"
                                        >
                                            <span class="material-icon text-lg">person_add</span>
                                            Team Up
                                        </button>
                                    </form>
                                @endif
                            @endif
                        </div>
                    </div>

                    <!-- BASIC INFORMATION -->
                    <div class="mt-4">
                        <h1 class="text-2xl font-bold text-gray-950">
                            {{ $user->name }}
                        </h1>

                        <!-- MAJOR -->
                        <p class="text-sm text-gray-600 mt-1">
                            {{ $user->major ?: 'Major not specified' }}
                        </p>

                        <!-- BIO -->
                        <p class="text-sm text-gray-500 mt-3 max-w-2xl leading-relaxed">
                            {{ $user->bio ?: 'Add a short introduction about yourself.' }}
                        </p>

                        <!-- PROFILE DETAILS -->
                        <div class="flex flex-wrap items-center gap-x-5 gap-y-2 mt-4 text-sm text-gray-500">

                            <!-- LOCATION -->
                            @if($user->location)
                                <div class="flex items-center gap-1.5">
                                    <span class="material-icon text-lg">location_on</span>
                                    {{ $user->location }}
                                </div>
                            @endif

                            <!-- UNIVERSITY -->
                            @if($user->university)
                                <div class="flex items-center gap-1.5">
                                    <span class="material-icon text-lg">school</span>
                                    {{ $user->university }}
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </section>

            <!-- ABOUT -->
            <section class="bg-white border border-gray-200 rounded-xl p-5 md:p-6 shadow-sm">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-bold text-gray-900">
                        About
                    </h2>
                </div>

                <p class="text-sm text-gray-600 leading-relaxed">
                    {{ $user->bio ?: 'This student has not added an introduction yet.' }}
                </p>
            </section>


            <!--  Skill  -->
            <section class="bg-white border border-gray-200 rounded-xl p-6">
                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-lg font-semibold text-gray-900">
                        Skills
                    </h2>
                </div>

                <div class="flex flex-wrap gap-2">
                    @forelse ($user->profile_skills as $skill)
                        <span class="inline-flex items-center rounded-lg bg-blue-50 px-3 py-2 text-sm font-medium text-blue-700">
                            {{ $skill }}
                        </span>
                    @empty
                        <p class="text-sm text-gray-400">
                            No skills added yet.
                        </p>
                    @endforelse
                </div>
            </section>

            <!-- Interests -->
            <section class="bg-white border border-gray-200 rounded-xl p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-gray-900">
                        Interests
                    </h3>
                </div>

                @if(!empty($user->interests))
                    <div class="flex flex-wrap gap-2">
                        @foreach($user->interests as $interest)
                            <span class="px-3 py-2 rounded-lg bg-blue-50
                                text-blue-700 text-sm font-medium">
                                {{ $interest }}
                            </span>
                        @endforeach
                    </div>
                @else
                    <p class="text-sm text-gray-400">
                        No interests added yet.
                    </p>
                @endif
            </section>

            <!-- PROJECTS -->
            <section class="bg-white border border-gray-200 rounded-xl p-5 md:p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            Projects
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            Projects and collaborations.
                        </p>
                    </div>

                    @if($isOwnProfile)
                        <a href="{{ route('projects.create') }}"
                            class="w-8 h-8 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-500 transition">
                            <span class="material-icon text-xl">add</span>
                        </a>
                    @endif
                </div>

                <div class="space-y-4">
                    @forelse($projects as $project)
                        <article class="flex flex-col sm:flex-row gap-4 p-4 border border-gray-100 rounded-xl hover:border-blue-200 transition">
                            <!-- PROJECT IMAGE -->
                            <div class="w-full sm:w-32 h-36 sm:h-28 rounded-xl bg-blue-50 shrink-0 overflow-hidden flex items-center justify-center">
                                @if($project->thumbnail)
                                    <img
                                        src="{{ asset('storage/' . $project->thumbnail) }}"
                                        alt="{{ $project->title }}"
                                        class="w-full h-full object-cover"
                                        onerror="this.style.display='none'; this.nextElementSibling.style.display='flex';"
                                    >
                                @endif

                                <!-- FALLBACK IMAGE -->
                                <div
                                    class="w-full h-full items-center justify-center {{ $project->thumbnail ? 'hidden' : 'flex' }}"
                                >
                                    <span class="material-icon text-3xl text-blue-300">
                                        image
                                    </span>
                                </div>
                            </div>

                            <!-- PROJECT INFORMATION -->
                            <div class="flex-1 min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h3 class="font-semibold text-gray-900">
                                        {{ $project->title }}
                                    </h3>

                                    @if($project->user_id === $user->id)
                                        <span class="px-2 py-1 rounded-md bg-blue-50 text-blue-600 text-xs font-medium">
                                            Created
                                        </span>
                                    @else
                                        <span class="px-2 py-1 rounded-md bg-gray-100 text-gray-600 text-xs font-medium">
                                            Joined
                                        </span>
                                    @endif
                                </div>

                                <p class="text-xs text-gray-500 mt-1">
                                    {{ $project->category ?? 'Uncategorized' }}
                                </p>

                                <p class="text-sm text-gray-600 mt-2 line-clamp-2">
                                    {{ $project->description ?? 'No description available.' }}
                                </p>

                                <!-- SKILLS -->
                                <div class="flex flex-wrap gap-2 mt-3">
                                    @forelse($project->skills ?? [] as $skill)
                                        <span class="px-3 py-1 rounded-full bg-blue-50 text-blue-700 text-xs font-medium">
                                            {{ $skill }}
                                        </span>
                                    @empty
                                        <span class="text-xs text-gray-400">
                                            No skills specified.
                                        </span>
                                    @endforelse
                                </div>
                            </div>
                        </article>
                    @empty
                        <div class="text-center py-10">
                            <span class="material-icon text-4xl text-gray-300">
                                folder_open
                            </span>

                            <p class="text-sm font-medium text-gray-600 mt-3">
                                No projects yet.
                            </p>

                            <p class="text-xs text-gray-400 mt-1">
                                Projects created or joined by this student will appear here.
                            </p>
                        </div>
                    @endforelse
                </div>
            </section>

            <!-- CONNECTIONS -->
            <section class="bg-white border border-gray-200 rounded-xl p-5 md:p-6 shadow-sm">
                <div class="flex items-center justify-between mb-5">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">
                            Connections
                        </h2>

                        <p class="text-sm text-gray-500 mt-1">
                            People in this student's network.
                        </p>
                    </div>

                    <span class="text-sm text-gray-500">
                        {{ $connections->count() }} connections
                    </span>
                </div>

                @if($connections->isNotEmpty())
                    <div class="grid grid-cols-2 sm:grid-cols-3 gap-3">
                        @foreach($connections->take(3) as $connection)
                            <a
                                href="{{ route('profile.show', $connection->id) }}"
                                class="border border-gray-100 rounded-xl p-3 flex flex-col items-center text-center hover:border-blue-200 hover:bg-blue-50/30 transition"
                            >
                                <!-- PROFILE IMAGE -->
                                <div class="w-14 h-14 rounded-full overflow-hidden bg-blue-50 flex items-center justify-center">
                                    @if($connection->avatar)
                                        <img
                                            src="{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . $connection->avatar }}"
                                            alt="{{ $connection->name }}"
                                            class="w-full h-full object-cover"
                                        >
                                    @else
                                        <span class="material-icon text-2xl text-blue-300">
                                            person
                                        </span>

                                    @endif

                                </div>

                                <!-- NAME -->
                                <h3 class="text-sm font-semibold text-gray-900 mt-3 truncate max-w-full">
                                    {{ $connection->name }}
                                </h3>

                                <!-- MAJOR -->
                                <p class="text-xs text-gray-500 mt-1 truncate max-w-full">
                                    {{ $connection->major ?: 'Student' }}
                                </p>
                            </a>
                        @endforeach
                    </div>
                @else

                    <div class="text-center py-8">
                        <span class="material-icon text-4xl text-gray-300">
                            people
                        </span>

                        <p class="text-sm font-medium text-gray-600 mt-3">
                            No connections yet.
                        </p>

                        <p class="text-xs text-gray-400 mt-1">
                            Connected students will appear here.
                        </p>
                    </div>

                @endif
            </section>
        </main>
    </div>
</div>

@if($isOwnProfile)
    <x-edit-profile :user="$user" />
@endif

@endsection
