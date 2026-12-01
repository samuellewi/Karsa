
<div class="relative" id="messages-wrapper">

    <!-- Messages Button -->
    <button type="button"
        id="messages-button"
        aria-label="Messages"
        aria-expanded="false"
        aria-controls="messages-dropdown"
        class="flex h-9 w-9 items-center justify-center rounded-lg text-gray-600 transition hover:bg-gray-100 hover:text-brand">

        <span class="material-icon text-2xl">
            chat_bubble_outline
        </span>

    </button>

    <!-- Coming Soon Dropdown -->
    <div id="messages-dropdown"
        class="absolute right-0 top-12 hidden w-80 max-w-[calc(100vw-2rem)] rounded-xl border border-gray-200 bg-white p-6 text-center shadow-lg">

        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-blue-50 text-blue-600">

            <span class="material-icon text-3xl">
                forum
            </span>

        </div>

        <span class="mt-4 inline-block rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
            Coming Soon
        </span>

        <h3 class="mt-3 text-lg font-semibold text-gray-900">
            Messages
        </h3>

        <p class="mt-2 text-sm leading-relaxed text-gray-500">
            Connect and collaborate with fellow students
            through private messaging in a future Karsa update.
        </p>

        <button type="button"
            id="close-messages"
            class="mt-5 w-full rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
            Got it
        </button>

    </div>

</div>

<script>
    (() => {
        const wrapper = document.getElementById('messages-wrapper');
        const button = document.getElementById('messages-button');
        const dropdown = document.getElementById('messages-dropdown');
        const closeButton = document.getElementById('close-messages');

        function closeDropdown() {
            dropdown.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
        }

        button.addEventListener('click', () => {
            const isHidden = dropdown.classList.toggle('hidden');
            button.setAttribute('aria-expanded', String(!isHidden));
        });

        closeButton.addEventListener('click', closeDropdown);

        document.addEventListener('click', event => {
            if (!wrapper.contains(event.target)) {
                closeDropdown();
            }
        });

        document.addEventListener('keydown', event => {
            if (event.key === 'Escape') {
                closeDropdown();
            }
        });
    })();
</script>
