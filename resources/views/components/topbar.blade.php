<header class="fixed left-0 top-0 z-50 flex h-16 w-full items-center border-b border-border bg-white/95 backdrop-blur-md">

    <!-- Logo -->
    <div class="flex h-full w-53 shrink-0 items-center px-5">
        <a href="/" class="flex items-center">
            <img
                src="{{ asset('image/removebg-logo.png') }}"
                alt="Karsa"
                class="h-9 w-auto object-contain"
            >
        </a>
    </div>

    <!-- Search Bar -->
    <div class="flex flex-1 items-center px-6">
        <div class="flex w-full max-w-xl items-center gap-3 rounded-xl bg-gray-100 px-4 py-2">
            <span class="material-icon text-gray-500">search</span>

            <input
                type="text"
                placeholder="Search In Karsa..."
                class="w-full border-none bg-transparent text-sm outline-none placeholder:text-gray-400"
            >
        </div>
    </div>

    <!-- Right Section -->
    <div class="flex shrink-0 items-center gap-3 px-6">

        @auth

            <!-- Notifications -->
            @include('components.notification-dropdown')

            <!-- Messages -->
            @include('components.messages-coming-soon')

            <!-- User Profile Dropdown -->
            <div class="relative">
                <details class="group" id="profileDropdown">
                    <!-- PROFILE TRIGGER -->
                    <summary class="flex cursor-pointer list-none items-center rounded-xl p-1.5 transition hover:bg-gray-100 [&::-webkit-details-marker]:hidden">
                        <!-- PROFILE IMAGE -->
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center overflow-hidden rounded-full bg-blue-100 text-blue-600">

                            @if(Auth::user()->avatar)
                                <img
                                    src="{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . Auth::user()->avatar }}"
                                    alt="{{ Auth::user()->name }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <span class="material-icon text-2xl">
                                    person
                                </span>
                            @endif
                        </div>
                    </summary>

                    <!-- PROFILE POPUP -->
                    <div class="absolute right-0 top-full z-[60] mt-3 w-80 max-w-[calc(100vw-2rem)] overflow-hidden rounded-xl border border-gray-200 bg-white shadow-xl">
                        <!-- PROFILE INFORMATION -->
                        <div class="flex items-center gap-4 p-5">
                            <!-- PROFILE IMAGE -->
                            <div class="h-16 w-16 shrink-0 overflow-hidden rounded-full bg-blue-100">
                                @if(Auth::user()->avatar)
                                    <img
                                        src="{{ 'https://fvdqkhhrimequphlplcu.supabase.co/storage/v1/object/public/profile-images/' . Auth::user()->avatar }}"
                                        alt="{{ Auth::user()->name }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-full w-full items-center justify-center text-blue-600">
                                        <span class="material-icon text-3xl">
                                            person
                                        </span>
                                    </div>
                                @endif
                            </div>

                            <!-- USER DETAILS -->
                            <div class="min-w-0 flex-1">
                                <h3 class="truncate text-base font-bold text-gray-900">
                                    {{ Auth::user()->name }}
                                </h3>

                                <p class="mt-1 text-sm text-gray-500">
                                    {{ Auth::user()->major ?: 'Student Account' }}
                                </p>
                            </div>
                        </div>

                        <div class="border-t border-gray-200"></div>

                        <!-- PROFILE MENU -->
                        <div class="p-2">
                            <a
                                href="{{ route('profile') }}"
                                class="flex items-center gap-3 rounded-lg px-3 py-3 text-sm text-gray-700 transition hover:bg-gray-100"
                            >
                                <span class="material-icon text-xl">
                                    person
                                </span>

                                My Profile
                            </a>
                        </div>

                        <div class="border-t border-gray-200"></div>

                        <!-- LOGOUT -->
                        <div class="p-2">
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button
                                    type="submit"
                                    class="flex w-full items-center gap-3 rounded-lg px-3 py-3 text-sm font-medium text-red-600 transition hover:bg-red-50"
                                >
                                    <span class="material-icon text-xl">
                                        logout
                                    </span>

                                    Logout
                                </button>
                            </form>
                        </div>
                    </div>
                </details>
            </div>

        @endauth

        @guest

            <!-- Login -->
            <a
                href="{{ route('login') }}"
                class="rounded-xl px-4 py-2 text-sm font-semibold text-blue-600 transition hover:bg-blue-50"
            >
                Sign In
            </a>

            <!-- Register -->
            <a
                href="{{ route('register') }}"
                class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700"
            >
                Sign Up
            </a>
        @endguest
    </div>
</header>

