<header class="fixed left-0 top-0 z-50 flex h-16 w-full items-center border-b border-border bg-white/95 backdrop-blur-md">

    <!-- Logo -->
    <div class="flex h-full w-53 shrink-0 items-center px-5">
        <a href="/" class="flex items-center">
            <img src="{{ asset('image/removebg-logo.png') }}"
                alt="Karsa"
                class="h-9 w-auto object-contain">
        </a>
    </div>

    <!-- Search Bar -->
    <div class="flex flex-1 items-center px-6">
        <div class="flex w-full max-w-xl items-center gap-3 rounded-xl bg-gray-100 px-4 py-2">
            <span class="material-icon text-gray-500">search</span>

            <input type="text"
                placeholder="Search In Karsa..."
                class="w-full border-none bg-transparent text-sm outline-none placeholder:text-gray-400">
        </div>
    </div>

    <!-- Right Section -->
    <div class="flex shrink-0 items-center gap-3 px-6">

        @auth

            <!-- Notifications -->
            <button type="button" class="relative flex h-9 w-9 items-center justify-center text-gray-600 transition hover:text-brand">
                <span class="material-icon text-2xl">notifications</span>
                <span class="absolute right-2 top-1 h-2 w-2 rounded-full bg-blue-500"></span>
            </button>

            <!-- Messages -->
            <button type="button" class="flex h-9 w-9 items-center justify-center text-gray-600 transition hover:text-brand">
                <span class="material-icon text-2xl">mail</span>
            </button>

            <!-- User Profile -->
            <div class="flex items-center gap-2">
                <div class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-600">
                    <span class="material-icon text-2xl">person</span>
                </div>

                <span class="hidden max-w-32 truncate text-sm font-medium text-gray-700 md:block">
                    {{ Auth::user()->name }}
                </span>
            </div>

            <!-- Logout -->
            <form action="{{ route('logout') }}" method="POST">
                @csrf

                <button type="submit"
                    class="flex items-center gap-2 rounded-xl px-3 py-2 text-sm font-medium text-gray-600 transition hover:bg-red-50 hover:text-red-600">

                    <span class="material-icon text-xl">logout</span>
                    <span class="hidden md:inline">Logout</span>
                </button>
            </form>

        @endauth

        @guest

            <!-- Login -->
            <a href="{{ route('login') }}"
                class="rounded-xl px-4 py-2 text-sm font-semibold text-blue-600 transition hover:bg-blue-50">
                Sign In
            </a>

            <!-- Register -->
            <a href="{{ route('register') }}"
                class="rounded-xl bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700">
                Sign Up
            </a>

        @endguest

    </div>
</header>