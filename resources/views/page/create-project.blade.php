@extends('layout.focus')

@section('title', isset($project) ? 'Edit Project | Karsa' : 'Create Project | Karsa')

@section('content')

@php
    $isEdit = isset($project);
    $currentThumbnail = $isEdit ? $project->thumbnail : null;
    $currentThumbnailUrl = $isEdit ? $project->thumbnail_url : null;
    $hasCurrentThumbnail = !empty($currentThumbnailUrl);
    $initialSkills = old('skills', session()->hasOldInput() ? [] : ($project->skills ?? []));
    $initialSkills = is_array($initialSkills) ? array_values(array_filter($initialSkills, 'is_string')) : [];
@endphp

<div class="mx-auto max-w-3xl px-4 py-10 sm:px-6">

    <!-- Page Header -->
    <div class="mb-8">

        <a href="{{ route('projects.index') }}"
            class="mb-5 inline-flex items-center gap-2 text-sm text-gray-500 transition hover:text-blue-600">
            <span class="material-icon">arrow_back</span>
            Back to Projects
        </a>

        <h1 class="text-3xl font-bold tracking-tight text-gray-900">
            {{ $isEdit ? 'Edit your' : 'Create a' }} <span class="text-blue-600">project.</span>
        </h1>

        <p class="mt-2 text-sm leading-relaxed text-gray-500">
            {{ $isEdit ? 'Update your project information and collaboration preferences.' : 'Bring your ideas to life and find the right people to build with.' }}
        </p>

    </div>

    @if ($errors->any())
        <div class="mb-5 rounded-lg border border-red-200 bg-red-50 p-4 text-sm text-red-600">
            <ul class="list-disc space-y-1 pl-5">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ $isEdit ? route('projects.update', $project) : route('projects.store') }}"
        method="POST"
        enctype="multipart/form-data">

        @csrf

        @if ($isEdit)
            @method('PUT')
        @endif

    <!-- Project Information -->
    <section class="rounded-xl border border-gray-200 bg-white p-6">

        <div class="mb-6 flex items-center gap-3 border-b border-gray-100 pb-5">

            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                <span class="material-icon">create_new_folder</span>
            </div>

            <div>
                <h2 class="font-semibold text-gray-900">
                    Project Information
                </h2>

                <p class="mt-0.5 text-xs text-gray-500">
                    Tell others what your project is about.
                </p>
            </div>

        </div>

        <!-- Project Name -->
        <div>
            <label for="project-name"
                class="mb-2 block text-sm font-medium text-gray-700">
                Project Name <span class="text-red-500">*</span>
            </label>

            <input type="text"
                id="project-name"
                name="project_name"
                value="{{ old('project_name', $project->title ?? '') }}"
                maxlength="255"
                required
                placeholder="e.g. Student Collaboration Platform"
                class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
        </div>

        <!-- Description -->
        <div class="mt-5">
            <label for="description"
                class="mb-2 block text-sm font-medium text-gray-700">
                Project Description <span class="text-red-500">*</span>
            </label>

            <textarea id="description"
                name="description"
                maxlength="5000"
                required
                rows="5"
                placeholder="Describe your project, goals, and what you want to achieve..."
                class="w-full resize-none rounded-lg border border-gray-200 px-4 py-3 text-sm leading-relaxed outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">{{ old('description', $project->description ?? '') }}</textarea>
        </div>

        <!-- Category -->
        <div class="mt-5">

            <label class="mb-3 block text-sm font-medium text-gray-700">
                Category <span class="text-red-500">*</span>
            </label>

            <div class="grid grid-cols-2 gap-3 sm:grid-cols-5">

                @foreach ([
                    'Programming' => 'code',
                    'Business' => 'work',
                    'Design' => 'palette',
                    'Analytics' => 'analytics',
                    'Others' => 'dashboard'
                ] as $category => $icon)

                    <label class="cursor-pointer">

                        <input type="radio"
                            name="category"
                            value="{{ strtolower($category) }}"
                            @checked(old('category', $project->category ?? '') === strtolower($category))
                            required
                            class="peer sr-only">

                        <div class="flex flex-col items-center gap-2 rounded-lg border border-gray-200 px-3 py-4 text-gray-500 transition hover:border-blue-300 hover:bg-blue-50 peer-checked:border-blue-500 peer-checked:bg-blue-50 peer-checked:text-blue-600">

                            <span class="material-icon">
                                {{ $icon }}
                            </span>

                            <span class="text-xs font-medium">
                                {{ $category }}
                            </span>

                        </div>

                    </label>

                @endforeach

            </div>

        </div>

        <!-- Thumbnail -->
        <div class="mt-6">

            <label for="thumbnail"
                class="mb-2 block text-sm font-medium text-gray-700">
                Project Thumbnail
            </label>

            @if ($currentThumbnail)
                <div class="mb-4">
                    <p class="mb-2 text-xs font-medium text-gray-500">Current Thumbnail</p>
                    @if ($hasCurrentThumbnail)
                        <img src="{{ $currentThumbnailUrl }}"
                            alt="Current project thumbnail"
                            class="w-full rounded-lg object-cover"
                            style="height: 180px;">
                    @else
                        <p class="text-xs text-gray-500">Current image is unavailable on this device.</p>
                    @endif
                    <p class="mt-2 text-xs text-gray-400">Upload a new image only if you want to replace the current thumbnail.</p>
                </div>
            @endif

            <label for="thumbnail"
                class="relative flex cursor-pointer flex-col items-center justify-center overflow-hidden rounded-xl border-2 border-dashed border-gray-200 bg-gray-50 p-8 transition hover:border-blue-400 hover:bg-blue-50">

                <div id="upload-placeholder"
                    class="flex flex-col items-center">

                    <div class="flex h-12 w-12 items-center justify-center rounded-full bg-gray-200 text-gray-500">
                        <span class="material-icon">
                            add_photo_alternate
                        </span>
                    </div>

                    <span class="mt-3 text-sm font-semibold text-blue-600">
                        Click to upload an image
                    </span>

                    <span class="mt-1 text-xs text-gray-400">
                        PNG, JPG or JPEG
                    </span>

                    <span class="mt-1 text-xs text-gray-400">
                        Recommended ratio: 16:9
                    </span>

                </div>

                <img id="thumbnail-preview"
                    alt="Project thumbnail preview"
                    class="hidden aspect-video w-full rounded-lg object-cover">

                <input type="file"
                    id="thumbnail"
                    name="thumbnail"
                    accept="image/png,image/jpeg"
                    class="sr-only">

            </label>

            <button type="button"
                id="remove-thumbnail"
                class="mt-3 hidden text-xs font-medium text-red-500 hover:text-red-700">
                {{ $isEdit ? 'Cancel new image' : 'Remove image' }}
            </button>

        </div>

    </section>

    <!-- Team & Collaboration -->
    <section class="mt-5 rounded-xl border border-gray-200 bg-white p-6">

        <div class="mb-6 flex items-center gap-3 border-b border-gray-100 pb-5">

            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                <span class="material-icon">groups</span>
            </div>

            <div>
                <h2 class="font-semibold text-gray-900">
                    Team & Collaboration
                </h2>

                <p class="mt-0.5 text-xs text-gray-500">
                    Find people with the right skills for your project.
                </p>
            </div>

        </div>

        <!-- Required Skills -->
        <div>
            <label for="skills"
                class="mb-2 block text-sm font-medium text-gray-700">
                Required Skills
            </label>

            <div class="flex gap-2">

                <input type="text"
                    id="skills"
                    maxlength="50"
                    placeholder="e.g. Laravel, JavaScript, UI/UX"
                    class="min-w-0 flex-1 rounded-lg border border-gray-200 px-4 py-3 text-sm outline-none transition placeholder:text-gray-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                <button type="button"
                    id="add-skill"
                    class="inline-flex items-center gap-1 rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-700 transition hover:bg-blue-50 hover:text-blue-600">

                    <span class="material-icon">add</span>
                    Add

                </button>

            </div>

            <div id="skill-list"
                class="mt-3 flex flex-wrap gap-2">
            </div>

            <p class="mt-2 text-xs text-gray-400">
                Add relevant skills needed for your project.
            </p>
        </div>

        <!-- Members & Status -->
        <div class="mt-6 grid grid-cols-1 gap-4 sm:grid-cols-2">

            <div>
                <label for="max-members"
                    class="mb-2 block text-sm font-medium text-gray-700">
                    Maximum Members <span class="text-red-500">*</span>
                </label>

                <input type="number"
                    min="{{ $isEdit ? 1 + $project->members()->count() : 1 }}"
                    name="max_members"
                    min="1"
                    max="10"
                    value="{{ old('max_members', $project->max_members ?? 5) }}"
                    required
                    class="w-full rounded-lg border border-gray-200 px-4 py-3 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">
                
                <p class="mt-2 text-xs text-gray-400">
                    Maximum 10 members, including the project owner.
                </p>
            </div>

            <div>
                <label for="status"
                    class="mb-2 block text-sm font-medium text-gray-700">
                    Project Status
                </label>

                <select id="status"
                    name="status"
                    class="w-full rounded-lg border border-gray-200 bg-white px-4 py-3 text-sm text-gray-700 outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-100">

                    <option value="recruiting"
                        @selected(old('status', $project->status ?? 'recruiting') === 'recruiting')>
                        Recruiting
                    </option>

                    <option value="open"
                        @selected(old('status', $project->status ?? 'recruiting') === 'open')>
                        Open
                    </option>

                    <option value="closed"
                        @selected(old('status', $project->status ?? 'recruiting') === 'closed')>
                        Closed
                    </option>

                </select>
            </div>

        </div>

    </section>

    <!-- Form Actions -->
    <div class="mt-6 flex items-center justify-end gap-3">

        <a href="{{ route('projects.index') }}"
            class="rounded-lg border border-gray-200 bg-white px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">
            Cancel
        </a>

        <button type="submit"
            id="create-project"
            class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-medium text-white transition hover:bg-blue-700">

            <span class="material-icon">{{ $isEdit ? 'save' : 'add' }}</span>
            {{ $isEdit ? 'Save Changes' : 'Create Project' }}

        </button>

    </div>

    </form>

</div>

<!-- Frontend Interactivity -->
<script>
    const skillInput = document.getElementById('skills');
    const addSkillButton = document.getElementById('add-skill');
    const skillList = document.getElementById('skill-list');

    const skills = {{ Illuminate\Support\Js::from($initialSkills) }};

    function addSkill() {
        const skill = skillInput.value.trim();

        if (!skill || skills.some(item =>
            item.toLowerCase() === skill.toLowerCase())) {
            return;
        }

        skills.push(skill);
        renderSkills();

        skillInput.value = '';
        skillInput.focus();
    }

    function renderSkills() {
        skillList.replaceChildren();

        skills.forEach((skill, index) => {
            const tag = document.createElement('div');

            tag.className =
                'inline-flex items-center gap-2 rounded-md bg-blue-50 px-3 py-1.5 text-xs font-medium text-blue-600';

            const text = document.createElement('span');
            text.textContent = skill;

            const removeButton = document.createElement('button');

            removeButton.type = 'button';
            removeButton.className = 'transition hover:text-red-500';
            removeButton.textContent = '\u00D7';
            removeButton.setAttribute('aria-label', 'Remove ' + skill);

            removeButton.addEventListener('click', function () {
                skills.splice(index, 1);
                renderSkills();
            });

            const hiddenInput = document.createElement('input');

            hiddenInput.type = 'hidden';
            hiddenInput.name = 'skills[]';
            hiddenInput.value = skill;

            tag.append(text, removeButton, hiddenInput);
            skillList.appendChild(tag);
        });
    }

    addSkillButton.addEventListener('click', addSkill);

    skillInput.addEventListener('keydown', function (event) {
        if (event.key === 'Enter') {
            event.preventDefault();
            addSkill();
        }
    });

    // Thumbnail Preview
    const thumbnailInput = document.getElementById('thumbnail');
    const thumbnailPreview = document.getElementById('thumbnail-preview');
    const uploadPlaceholder = document.getElementById('upload-placeholder');
    const removeThumbnail = document.getElementById('remove-thumbnail');

    let previewUrl = null;

    thumbnailInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) {
            resetThumbnailPreview();
            return;
        }

        if (!['image/jpeg', 'image/png'].includes(file.type)) {
            alert('Please select a JPG or PNG image.');
            resetThumbnailPreview();
            return;
        }

        if (file.size > 2 * 1024 * 1024) {
            alert('Image size must not exceed 2 MB.');
            resetThumbnailPreview();
            return;
        }

        if (previewUrl) URL.revokeObjectURL(previewUrl);

        previewUrl = URL.createObjectURL(file);
        thumbnailPreview.src = previewUrl;

        thumbnailPreview.classList.remove('hidden');
        uploadPlaceholder.classList.add('hidden');
        removeThumbnail.classList.remove('hidden');
    });

    function resetThumbnailPreview() {
        if (previewUrl) URL.revokeObjectURL(previewUrl);

        previewUrl = null;
        thumbnailInput.value = '';
        thumbnailPreview.removeAttribute('src');

        thumbnailPreview.classList.add('hidden');
        uploadPlaceholder.classList.remove('hidden');
        removeThumbnail.classList.add('hidden');
    }

    removeThumbnail.addEventListener('click', resetThumbnailPreview);

    renderSkills();
    
</script>

@endsection