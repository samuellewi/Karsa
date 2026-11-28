<header class="fixed left-0 top-0 z-50 flex h-16 w-full items-center border-b border-border bg-white/95 backdrop-blur-md">
    <div class="flex h-full w-53 shrink-0 items-center px-5">
        <a href="/" class="flex items-center">
            <img src="{{ asset('image/removebg-logo.png') }}" alt="Karsa" class="h-9 w-auto object-contain">
        </a>
    </div>

    <div class="flex flex-1 items-center px-6">
        <div class="flex w-full max-w-xl items-center gap-3 rounded-xl bg-gray-100 px-4 py-2">
            <span class="material-icon text-gray-500">search</span>
            <input type="text" placeholder="Search In Karsa..." class="w-full border-none bg-transparent text-sm outline-none placeholder:text-gray-400">
        </div>
    </div>

    <div class="flex shrink-0 items-center gap-3 px-6">
        <button class="relative flex h-9 w-9 items-center justify-center text-gray-600 transition hover:text-brand">
            <span class="material-icon text-2xl">notifications</span>
            <span class="absolute right-2 top-1 h-2 w-2 rounded-full bg-blue-500"></span>
        </button>

        <button class="flex h-9 w-9 items-center justify-center text-gray-600 transition hover:text-brand">
            <span class="material-icon text-2xl">mail</span>
        </button>

        <button class="flex h-10 w-10 items-center justify-center rounded-full bg-blue-100 text-blue-600 transition hover:bg-blue-200">
            <span class="material-icon text-2xl">person</span>
        </button>
    </div>
</header>