<footer class="w-full bg-[#101828] text-white">
    <div class="px-8 py-12 lg:px-12">
        <div class="grid grid-cols-2 gap-10 md:grid-cols-4">
            <div>
                <img src="{{ asset('image/removebg-logo.png') }}" alt="Karsa" class="h-12 w-auto brightness-0 invert">
                <p class="mt-5 max-w-xs text-sm leading-6 text-gray-400">
                    Connect, learn, and collaborate.
                    Build meaningful connections through shared ideas.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wide">
                    Explore
                </h3>
                <ul class="mt-5 space-y-4 text-sm text-gray-400">
                    <li><a href="/" class="transition hover:text-white">Home</a></li>
                    <li><a href="#" class="transition hover:text-white">People</a></li>
                    <li><a href="/forum" class="transition hover:text-white">Forum</a></li>
                    <li><a href="#" class="transition hover:text-white">Projects</a></li>
                    <li><a href="#" class="transition hover:text-white">Saved</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wide">
                    Community
                </h3>
                <ul class="mt-5 space-y-4 text-sm text-gray-400">
                    <li><a href="#" class="transition hover:text-white">About Karsa</a></li>
                    <li><a href="#" class="transition hover:text-white">Guidelines</a></li>
                    <li><a href="#" class="transition hover:text-white">Help Center</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wide">
                    Legal
                </h3>
                <ul class="mt-5 space-y-4 text-sm text-gray-400">
                    <li><a href="#" class="transition hover:text-white">Privacy Policy</a></li>
                    <li><a href="#" class="transition hover:text-white">Terms of Service</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-12 border-t border-white/10 pt-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <p class="text-xs text-gray-500">
                    © {{ date('Y') }} Karsa. All rights reserved.
                </p>
                <p class="text-xs text-gray-500">
                    Built for students, by students.
                </p>
            </div>
        </div>
    </div>
</footer>
