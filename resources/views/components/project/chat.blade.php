
<!-- Project Group Chat -->
<section id="project-chat"
    data-fetch-url="{{ route('projects.messages.index', $project) }}"
    data-send-url="{{ route('projects.messages.store', $project) }}"
    class="overflow-hidden rounded-xl border border-gray-200 bg-white">

    <!-- Chat Header -->
    <div class="flex flex-wrap items-center justify-between gap-4 border-b border-gray-200 p-5">

        <div class="flex items-center gap-3">

            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-blue-600">

                <span class="material-icon">forum</span>

            </div>

            <div>

                <h2 class="text-lg font-semibold text-gray-900">
                    Group Chat
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Communicate with your project team.
                </p>

            </div>

        </div>

        <div class="flex items-center gap-2 text-sm text-gray-500">

            <span class="material-icon">groups</span>

            {{ $memberCount }} members

        </div>

    </div>

    <!-- Chat Messages -->
    <div id="project-chat-messages"
        class="overflow-y-auto bg-gray-50 p-5"
        style="height: 420px;"
        role="log"
        aria-label="Project chat messages">

        <!-- Loading State -->
        <div class="flex h-full items-center justify-center">

            <p class="text-sm text-gray-400">
                Loading messages...
            </p>

        </div>

    </div>

    <!-- Chat Error -->
    <div id="project-chat-error"
        role="alert"
        class="hidden border-t border-red-100 bg-red-50 px-5 py-3 text-sm text-red-600">
    </div>

    <!-- Message Input -->
    <form id="project-chat-form"
        class="border-t border-gray-200 bg-white p-4">

        @csrf

        <div class="flex items-end gap-3">

            <textarea id="project-chat-input"
                name="message"
                rows="1"
                maxlength="2000"
                required
                placeholder="Write a message..."
                class="min-w-0 flex-1 resize-none rounded-xl border border-gray-200 bg-gray-50 px-4 py-3 text-sm text-gray-900 outline-none transition focus:border-blue-400 focus:bg-white"
                style="min-height: 48px; max-height: 120px;"></textarea>

            <button type="submit"
                id="project-chat-send"
                aria-label="Send message"
                class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-500 text-white transition hover:bg-blue-600 active:scale-95 disabled:cursor-not-allowed disabled:opacity-50">

                <span class="material-icon">send</span>

            </button>

        </div>

        <div class="mt-2 flex items-center justify-between gap-3">

            <p class="text-xs text-gray-400">
                Enter to send, Shift + Enter for a new line.
            </p>

            <span id="project-chat-counter"
                class="text-xs text-gray-400">
                0/2000
            </span>

        </div>

    </form>

</section>

<style>

    .project-chat-bubble {
        max-width: 78%;
        overflow-wrap: anywhere;
        white-space: pre-wrap;
    }

    #project-chat-messages {
        scrollbar-width: thin;
        scrollbar-color: #cbd5e1 transparent;
    }

</style>

<script>

    (() => {

        const chat = document.getElementById('project-chat');
        const panel = document.getElementById('panel-chat');

        const messagesContainer =
            document.getElementById('project-chat-messages');

        const form = document.getElementById('project-chat-form');
        const input = document.getElementById('project-chat-input');
        const sendButton = document.getElementById('project-chat-send');
        const errorBox = document.getElementById('project-chat-error');
        const counter = document.getElementById('project-chat-counter');

        const csrfToken =
            form.querySelector('input[name="_token"]').value;

        let isFetching = false;
        let isSending = false;
        let accessDenied = false;
        let previousMessages = null;

        // Show Error
        function showError(message) {

            errorBox.textContent = message;
            errorBox.classList.remove('hidden');

        }

        // Clear Error
        function clearError() {

            errorBox.textContent = '';
            errorBox.classList.add('hidden');

        }

        // Disable Chat Access
        function disableChat() {

            accessDenied = true;

            messagesContainer.replaceChildren();
            input.disabled = true;
            sendButton.disabled = true;

            showError('You no longer have access to this project chat.');

        }

        // Format Message Time
        function formatTime(value) {

            if (!value) return '';

            const date = new Date(value);

            if (Number.isNaN(date.getTime())) return '';

            return date.toLocaleTimeString([], {
                hour: '2-digit',
                minute: '2-digit',
                hour12: false
            });

        }

        // Create Empty State
        function createEmptyState() {

            const wrapper = document.createElement('div');

            wrapper.className =
                'flex h-full flex-col items-center justify-center text-center';

            const icon = document.createElement('span');

            icon.className = 'material-icon text-blue-300';
            icon.style.fontSize = '48px';
            icon.textContent = 'forum';

            const title = document.createElement('h3');

            title.className =
                'mt-4 text-base font-semibold text-gray-900';

            title.textContent = 'Start a conversation';

            const description = document.createElement('p');

            description.className =
                'mt-2 max-w-sm text-sm text-gray-500';

            description.textContent =
                'Send the first message to your project team.';

            wrapper.append(icon, title, description);

            return wrapper;

        }

        // Create Message Bubble
        function createMessageBubble(message) {

            const isMine = message.is_mine;

            const row = document.createElement('div');

            row.className = isMine
                ? 'mb-4 flex justify-end'
                : 'mb-4 flex items-start gap-3';

            // Sender Avatar
            if (!isMine) {

                const avatar = document.createElement('div');

                avatar.className =
                    'flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-gray-200 text-sm font-semibold text-gray-600';

                avatar.textContent =
                    (message.sender_name || 'U').charAt(0).toUpperCase();

                row.appendChild(avatar);

            }

            // Message Content
            const wrapper = document.createElement('div');

            wrapper.className = isMine
                ? 'flex min-w-0 max-w-[78%] flex-col items-end'
                : 'flex min-w-0 max-w-[78%] flex-col items-start';

            // Sender Name and Time
            const metadata = document.createElement('p');

            metadata.className =
                'mb-1 text-xs text-gray-500';

            metadata.textContent =
                `${isMine ? 'You' : message.sender_name} · ${formatTime(message.created_at)}`;

            // Bubble
            const bubble = document.createElement('div');

            bubble.className = isMine
                ? 'project-chat-bubble rounded-2xl rounded-br-md bg-blue-500 px-4 py-3 text-sm leading-relaxed text-white'
                : 'project-chat-bubble rounded-2xl rounded-bl-md border border-gray-200 bg-white px-4 py-3 text-sm leading-relaxed text-gray-700';

            bubble.style.maxWidth = '100%';

            bubble.textContent = message.message;

            wrapper.append(metadata, bubble);
            row.appendChild(wrapper);

            return row;

        }

        // Scroll to Latest Message
        function scrollToBottom() {

            messagesContainer.scrollTop =
                messagesContainer.scrollHeight;

        }

        // Render Messages
        function renderMessages(messages, forceScroll = false) {

            const signature = JSON.stringify(messages);

            if (signature === previousMessages) {

                if (forceScroll) scrollToBottom();

                return;

            }

            const isNearBottom =
                messagesContainer.scrollHeight
                - messagesContainer.scrollTop
                - messagesContainer.clientHeight < 100;

            const firstLoad = previousMessages === null;
            const previousScroll = messagesContainer.scrollTop;

            previousMessages = signature;

            messagesContainer.replaceChildren();

            if (messages.length === 0) {

                messagesContainer.appendChild(createEmptyState());

                return;

            }

            messages.forEach(message => {

                messagesContainer.appendChild(
                    createMessageBubble(message)
                );

            });

            if (firstLoad || isNearBottom || forceScroll) {

                scrollToBottom();

            } else {

                messagesContainer.scrollTop = previousScroll;

            }

        }

        // Fetch Messages from Laravel
        async function fetchMessages(forceScroll = false) {

            if (isFetching || accessDenied) return;

            isFetching = true;

            try {

                const response = await fetch(chat.dataset.fetchUrl, {

                    method: 'GET',

                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    credentials: 'same-origin',
                    cache: 'no-store'

                });

                if ([401, 403, 404].includes(response.status)) {

                    disableChat();

                    return;

                }

                if (!response.ok) {

                    throw new Error('Unable to load messages.');

                }

                const data = await response.json();

                renderMessages(data.messages, forceScroll);

                if (!isSending) clearError();

            } catch (error) {

                showError('Unable to load messages. Please try again.');

            } finally {

                isFetching = false;

            }

        }

        // Send Message to Laravel
        form.addEventListener('submit', async (event) => {

            event.preventDefault();

            const message = input.value.trim();

            if (!message || isSending || accessDenied) return;

            isSending = true;

            sendButton.disabled = true;
            input.disabled = true;

            clearError();

            try {

                const response = await fetch(chat.dataset.sendUrl, {

                    method: 'POST',

                    headers: {
                        'Accept': 'application/json',
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': csrfToken,
                        'X-Requested-With': 'XMLHttpRequest'
                    },

                    credentials: 'same-origin',

                    body: JSON.stringify({
                        message: message
                    })

                });

                if ([401, 403, 404].includes(response.status)) {

                    disableChat();

                    return;

                }

                if (response.status === 429) {

                    throw new Error(
                        'Too many messages. Please wait before sending again.'
                    );

                }

                if (response.status === 419) {

                    throw new Error(
                        'Your session has expired. Please refresh the page.'
                    );

                }

                if (!response.ok) {

                    throw new Error('Unable to send message.');

                }

                input.value = '';

                updateInput();

                // Wait for any active polling request to finish
                while (isFetching && !accessDenied) {

                    await new Promise(resolve => setTimeout(resolve, 50));

                }

                await fetchMessages(true);

            } catch (error) {

                showError(error.message || 'Failed to send message.');

            } finally {

                isSending = false;

                if (!accessDenied) {

                    sendButton.disabled = false;
                    input.disabled = false;
                    input.focus();

                }

            }

        });

        // Character Counter and Auto Resize
        function updateInput() {

            counter.textContent = `${input.value.length}/2000`;

            input.style.height = 'auto';

            input.style.height =
                Math.min(input.scrollHeight, 120) + 'px';

        }

        input.addEventListener('input', updateInput);

        // Enter to Send
        input.addEventListener('keydown', (event) => {

            if (
                event.key === 'Enter'
                && !event.shiftKey
                && !event.isComposing
            ) {

                event.preventDefault();

                form.requestSubmit();

            }

        });

        // Load Messages When Chat Tab Opens
        document.querySelector('[data-project-tab="chat"]')
            .addEventListener('click', () => {

                fetchMessages();

            });

        // Automatic Refresh Every 3 Seconds
        setInterval(() => {

            if (
                !panel.hidden
                && !document.hidden
                && !isSending
                && !accessDenied
            ) {

                fetchMessages();

            }

        }, 3000);

    })();

</script>