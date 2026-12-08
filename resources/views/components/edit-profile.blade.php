
{{-- EDIT PROFILE MODAL --}}
<div
    id="editProfileModal"
    class="fixed inset-0 z-[100] hidden items-center justify-center bg-black/50 backdrop-blur-sm px-4 py-6"
    onclick="closeEditProfileOnBackdrop(event)"
>
    <div
        class="bg-white w-full max-w-2xl max-h-[85vh] rounded-2xl shadow-xl overflow-y-auto"
        onclick="event.stopPropagation()"
    >

        {{-- HEADER --}}
        <div class="flex items-center justify-between px-6 py-5 border-b border-gray-100">
            <div>
                <h2 class="text-lg font-bold text-gray-900">
                    Edit Profile
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    Update your personal information.
                </p>
            </div>

            <button
                type="button"
                onclick="closeEditProfile()"
                class="w-9 h-9 rounded-lg hover:bg-gray-100 flex items-center justify-center text-gray-500 transition"
            >
                <span class="material-icon text-xl">close</span>
            </button>
        </div>

        {{-- FORM --}}
        <form
            action="{{ route('profile.update') }}"
            method="POST"
            class="p-6"
        >
            @csrf
            @method('PUT')

            {{-- BIO --}}
            <div>
                <label
                    for="bio"
                    class="block text-sm font-semibold text-gray-800 mb-2"
                >
                    About Me
                </label>

                <textarea
                    id="bio"
                    name="bio"
                    rows="5"
                    maxlength="300"
                    placeholder="Tell others a little about yourself..."
                    class="w-full rounded-xl border border-gray-200 p-3 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500 resize-none transition"
                >{{ old('bio', $user->bio) }}</textarea>

                @error('bio')
                    <p class="text-sm text-red-500 mt-2">
                        {{ $message }}
                    </p>
                @enderror

                <div class="flex justify-end mt-2">
                    <span id="bioCounter" class="text-xs text-gray-400">
                        0/300 characters
                    </span>
                </div>
            </div>

            {{-- MAJOR --}}
            <div class="mt-6">
                <label
                    for="major"
                    class="block text-sm font-semibold text-gray-800 mb-2"
                >
                    Major
                </label>

                <input
                    type="text"
                    name="major"
                    id="major"
                    value="{{ old('major', $user->major) }}"
                    placeholder="e.g. Computer Science"
                    class="w-full rounded-xl border border-gray-200 p-3 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition"
                >

                @error('major')
                    <p class="text-sm text-red-500 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- UNIVERSITY --}}
            <div class="mt-6">
                <label
                    for="university"
                    class="block text-sm font-semibold text-gray-800 mb-2"
                >
                    University
                </label>

                <input
                    type="text"
                    name="university"
                    id="university"
                    value="{{ old('university', $user->university) }}"
                    placeholder="Enter your university"
                    class="w-full rounded-xl border border-gray-200 p-3 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition"
                >

                @error('university')
                    <p class="text-sm text-red-500 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- LOCATION --}}
            <div class="mt-6">
                <label
                    for="location"
                    class="block text-sm font-semibold text-gray-800 mb-2"
                >
                    Location
                </label>

                <input
                    type="text"
                    name="location"
                    id="location"
                    value="{{ old('location', $user->location) }}"
                    placeholder="e.g. Jakarta, Indonesia"
                    class="w-full rounded-xl border border-gray-200 p-3 text-sm text-gray-700 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-100 focus:border-blue-500 transition"
                >

                @error('location')
                    <p class="text-sm text-red-500 mt-2">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            {{-- INTERESTS --}}
            @php
                $interestOptions = [
                    'Data Science',
                    'Data Analytics',
                    'Web Development',
                    'Mobile Development',
                    'UI/UX Design',
                    'Artificial Intelligence',
                    'Machine Learning',
                    'Cybersecurity',
                    'Cloud Computing',
                    'Database Management',
                    'Game Development',
                    'Graphic Design',
                ];

                $selectedInterests = old('interests', $user->interests ?? []);
            @endphp

            <div class="mt-7">
                <div class="flex items-center justify-between mb-2">
                    <label class="text-sm font-semibold text-gray-800">
                        Interests
                    </label>

                    <span id="interestCounter" class="text-xs text-gray-400">
                        {{ count($selectedInterests) }}/5 selected
                    </span>
                </div>

                <p class="text-xs text-gray-500 mb-4">
                    Select up to 5 topics you're interested in.
                </p>

                <div class="grid grid-cols-2 sm:grid-cols-3 gap-2">
                    @foreach($interestOptions as $interest)
                        <label class="cursor-pointer">
                            <input
                                type="checkbox"
                                name="interests[]"
                                value="{{ $interest }}"
                                class="interest-checkbox peer sr-only"
                                {{ in_array($interest, $selectedInterests) ? 'checked' : '' }}
                            >

                            <div class="flex items-center justify-center min-h-10 px-3 py-2 rounded-lg border border-gray-200 text-xs font-medium text-gray-600 text-center transition
                                hover:border-blue-300 hover:bg-blue-50
                                peer-checked:border-blue-500
                                peer-checked:bg-blue-50
                                peer-checked:text-blue-700">
                                {{ $interest }}
                            </div>
                        </label>
                    @endforeach
                </div>

                @error('interests')
                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                @enderror

                @error('interests.*')
                    <p class="text-sm text-red-500 mt-2">{{ $message }}</p>
                @enderror
            </div>

            {{-- FOOTER --}}
            <div class="flex justify-end items-center gap-3 mt-6 pt-5 border-t border-gray-100">

                <button
                    type="button"
                    onclick="closeEditProfile()"
                    class="px-5 py-2.5 rounded-lg border border-gray-200 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition"
                >
                    Cancel
                </button>

                <button
                    type="submit"
                    class="px-5 py-2.5 rounded-lg bg-blue-600 hover:bg-blue-700 text-white text-sm font-semibold transition"
                >
                    Save Changes
                </button>

            </div>
        </form>
    </div>
</div>
