<aside class="sticky top-16 z-40 flex h-[calc(100vh-4rem)] w-53 shrink-0 flex-col self-start border-r border-border bg-white px-4 py-5">

    <!-- Main Menu -->
    <div class="mb-3 px-2 text-xs font-semibold uppercase tracking-wider text-muted">
        Main Menu
    </div>

    <nav class="space-y-1">
        <a href="/" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-600 transition hover:bg-blue-200">
            <span class="material-icon">home</span>
            Home
        </a>

        <a href="/people" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-600 transition hover:bg-blue-200">
            <span class="material-icon">people</span>
            People
        </a>

        <a href="/forum" class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm text-gray-600 transition hover:bg-blue-200">
            <span class="material-icon">forum</span>
            Forum
        </a>

        <a href="{{ route('projects.index') }}"
            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
            {{ request()->routeIs('projects.*')
                ? 'bg-blue-100 font-medium text-blue-600'
                : 'text-gray-600 hover:bg-blue-200' }}">

            <span class="material-icon">folder</span>
            Projects

        </a>

        <a href="{{ route('saved') }}"
            class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm transition
            {{ request()->routeIs('saved') ? 'bg-blue-100 font-medium text-blue-600' : 'text-gray-600 hover:bg-blue-200' }}">
            <span class="material-icon">bookmark</span>
            Saved
        </a>
    </nav>

    <!-- Interests -->
    <div class="mb-3 mt-8 px-2 text-xs font-semibold uppercase tracking-wider text-muted">
        Interests
    </div>

    <nav class="space-y-1">
        <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-gray-600 transition hover:bg-blue-200">
            <span class="material-icon">code</span>
            Programming
        </a>

        <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-gray-600 transition hover:bg-blue-200">
            <span class="material-icon">work</span>
            Business
        </a>

        <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-gray-600 transition hover:bg-blue-200">
            <span class="material-icon">palette</span>
            Design
        </a>

        <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-gray-600 transition hover:bg-blue-200">
            <span class="material-icon">analytics</span>
            Analytics
        </a>

        <a href="#" class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm text-gray-600 transition hover:bg-blue-200">
            <span class="material-icon">add_circle</span>
            Add
        </a>
    </nav>

    <!-- User Account -->
    <div class="mt-auto border-t border-border pt-4">

        @auth

            <div class="flex items-center gap-3 rounded-lg px-2 py-2">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600">
                    <span class="material-icon">person</span>
                </div>

                <div class="min-w-0">
                    <p class="truncate text-sm font-medium">
                        {{ Auth::user()->name }}
                    </p>

                    <p class="truncate text-xs text-muted">
                        {{ Auth::user()->major ?? 'Student account' }}
                    </p>
                </div>
            </div>

        @endauth

        @guest

            <a href="{{ route('login') }}" class="flex items-center gap-3 rounded-lg px-2 py-2 transition hover:bg-gray-50">
                <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-semibold text-blue-600">
                    <span class="material-icon">person</span>
                </div>

                <div class="min-w-0">
                    <p class="truncate text-sm font-medium">
                        Guest
                    </p>

                    <p class="text-xs text-muted">
                        Sign in to your account
                    </p>
                </div>
            </a>

        @endguest

    </div>
</aside>