
<!-- Project Tasks -->
<section id="project-tasks"
    data-url="{{ route('projects.tasks.index', $project) }}"
    data-user-id="{{ auth()->id() }}"
    data-is-owner="{{ $isOwner ? 'true' : 'false' }}"
    class="space-y-6">

    <!-- Tasks Header -->
    <div class="flex flex-wrap items-center justify-between gap-4">

        <div class="flex items-center gap-3">

            <div class="flex h-11 w-11 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                <span class="material-icon">task_alt</span>
            </div>

            <div>
                <h2 class="text-xl font-semibold text-gray-900">
                    Project Tasks
                </h2>

                <p class="mt-1 text-sm text-gray-500">
                    Organize and track your team's progress.
                </p>
            </div>

        </div>

        <button type="button"
            id="add-task-button"
            class="inline-flex items-center gap-2 rounded-lg bg-blue-500 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-600 active:scale-95">

            <span class="material-icon">add</span>
            Add Task

        </button>

    </div>

    <!-- Task Notification -->
    <div id="task-notice"
        role="status"
        class="hidden rounded-lg border px-4 py-3 text-sm">
    </div>

    <!-- Task Statistics -->
    <div class="grid grid-cols-1 gap-4 sm:grid-cols-3">

        <!-- Total Tasks -->
        <div class="rounded-xl border border-gray-200 bg-white p-5">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-gray-500">
                    Total Tasks
                </p>

                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                    <span class="material-icon">assignment</span>
                </div>

            </div>

            <h3 id="task-total"
                class="mt-3 text-3xl font-bold text-gray-900">
                —
            </h3>

        </div>

        <!-- In Progress -->
        <div class="rounded-xl border border-gray-200 bg-white p-5">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-gray-500">
                    In Progress
                </p>

                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-amber-50 text-amber-600">
                    <span class="material-icon">schedule</span>
                </div>

            </div>

            <h3 id="task-in-progress"
                class="mt-3 text-3xl font-bold text-gray-900">
                —
            </h3>

        </div>

        <!-- Completed Tasks -->
        <div class="rounded-xl border border-gray-200 bg-white p-5">

            <div class="flex items-center justify-between">

                <p class="text-sm font-medium text-gray-500">
                    Completed
                </p>

                <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-green-50 text-green-600">
                    <span class="material-icon">check_circle</span>
                </div>

            </div>

            <h3 id="task-completed"
                class="mt-3 text-3xl font-bold text-gray-900">
                —
            </h3>

        </div>

    </div>

    <!-- Task Progress -->
    <div class="rounded-xl border border-gray-200 bg-white p-5">

        <div class="flex items-center justify-between">

            <h3 class="text-sm font-semibold text-gray-900">
                Project Progress
            </h3>

            <span id="task-progress-text"
                class="text-sm font-semibold text-blue-600">
                —
            </span>

        </div>

        <div class="mt-4 h-2.5 overflow-hidden rounded-full bg-gray-100">

            <div id="task-progress-bar"
                class="h-full rounded-full bg-blue-500 transition-all duration-500"
                style="width: 0%;">
            </div>

        </div>

        <p id="task-progress-description"
            class="mt-2 text-xs text-gray-500">
            Loading task progress...
        </p>

    </div>

    <!-- Kanban Board -->
    <div class="grid grid-cols-1 items-start gap-4 lg:grid-cols-3">

        @foreach ([
            'todo' => [
                'label' => 'To Do',
                'color' => 'bg-gray-400'
            ],
            'in_progress' => [
                'label' => 'In Progress',
                'color' => 'bg-amber-500'
            ],
            'done' => [
                'label' => 'Done',
                'color' => 'bg-green-500'
            ],
        ] as $status => $column)

            <div class="min-w-0 rounded-xl border border-gray-200 bg-gray-50 p-4"
                style="min-height: 320px;">

                <!-- Column Header -->
                <div class="mb-4 flex items-center gap-2">

                    <span class="h-2.5 w-2.5 rounded-full {{ $column['color'] }}">
                    </span>

                    <h3 class="text-sm font-semibold text-gray-800">
                        {{ $column['label'] }}
                    </h3>

                    <span id="count-{{ $status }}"
                        class="ml-auto rounded-md bg-gray-200 px-2 py-1 text-xs font-medium text-gray-600">
                        —
                    </span>

                </div>

                <!-- Column Tasks -->
                <div id="tasks-{{ $status }}"
                    class="space-y-3">

                    <p class="py-5 text-center text-xs text-gray-400">
                        Loading tasks...
                    </p>

                </div>

            </div>

        @endforeach

    </div>

    <!-- Create / Edit Task Modal -->
    <dialog id="task-form-modal"
        class="task-modal"
        aria-labelledby="task-modal-title">

        <form id="task-form">

            @csrf

            <!-- Modal Header -->
            <div class="flex items-center justify-between border-b border-gray-100 p-6">

                <div>

                    <h2 id="task-modal-title"
                        class="text-xl font-bold text-gray-900">
                        Create Task
                    </h2>

                    <p class="mt-1 text-sm text-gray-500">
                        Organize your project responsibilities.
                    </p>

                </div>

                <button type="button"
                    data-close-task-modal
                    aria-label="Close task form"
                    class="rounded-lg p-2 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">

                    <span class="material-icon">close</span>

                </button>

            </div>

            <!-- Modal Body -->
            <div class="task-modal-body space-y-5 p-6">

                <input type="hidden" id="task-id">

                <!-- Title -->
                <div>

                    <label for="task-title"
                        class="mb-2 block text-sm font-medium text-gray-700">
                        Task Title *
                    </label>

                    <input type="text"
                        id="task-title"
                        required
                        maxlength="255"
                        placeholder="Enter task title"
                        class="task-input">

                </div>

                <!-- Description -->
                <div>

                    <label for="task-description"
                        class="mb-2 block text-sm font-medium text-gray-700">
                        Description
                    </label>

                    <textarea id="task-description"
                        rows="4"
                        maxlength="5000"
                        placeholder="Describe this task..."
                        class="task-input resize-y"></textarea>

                </div>

                <!-- Assign Member -->
                <div>

                    <label for="task-assignee"
                        class="mb-2 block text-sm font-medium text-gray-700">
                        Assign To
                    </label>

                    <select id="task-assignee" class="task-input">

                        <option value="">Unassigned</option>

                        <!-- Project Owner -->
                        @if ($project->user)

                            <option value="{{ $project->user->id }}">
                                {{ $project->user->name }} (Owner)
                            </option>

                        @endif

                        <!-- Joined Members -->
                        @foreach ($project->members as $member)

                            <option value="{{ $member->id }}">
                                {{ $member->name }}
                            </option>

                        @endforeach

                    </select>

                </div>

                <!-- Priority and Status -->
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div>

                        <label for="task-priority"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Priority
                        </label>

                        <select id="task-priority"
                            class="task-input">

                            <option value="low">Low</option>
                            <option value="medium" selected>Medium</option>
                            <option value="high">High</option>

                        </select>

                    </div>

                    <div>

                        <label for="task-status"
                            class="mb-2 block text-sm font-medium text-gray-700">
                            Status
                        </label>

                        <select id="task-status"
                            class="task-input">

                            <option value="todo">To Do</option>
                            <option value="in_progress">In Progress</option>
                            <option value="done">Done</option>

                        </select>

                    </div>

                </div>

                <!-- Due Date -->
                <div>

                    <label for="task-due-date"
                        class="mb-2 block text-sm font-medium text-gray-700">
                        Due Date
                    </label>

                    <input type="date"
                        id="task-due-date"
                        class="task-input">

                </div>

                <!-- Form Error -->
                <p id="task-form-error"
                    role="alert"
                    class="hidden rounded-lg bg-red-50 p-3 text-sm text-red-600">
                </p>

            </div>

            <!-- Modal Footer -->
            <div class="flex justify-end gap-3 border-t border-gray-100 p-6">

                <button type="button"
                    data-close-task-modal
                    class="rounded-lg border border-gray-200 px-5 py-2.5 text-sm font-medium text-gray-600 transition hover:bg-gray-50">

                    Cancel

                </button>

                <button type="submit"
                    id="task-save-button"
                    class="rounded-lg bg-blue-500 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-600 disabled:opacity-50">

                    Create Task

                </button>

            </div>

        </form>

    </dialog>

    <!-- Delete Task Confirmation -->
    <dialog id="task-delete-modal"
        class="task-modal task-delete-modal"
        aria-labelledby="task-delete-title">

        <div class="p-6 text-center">

            <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-red-50 text-red-500">

                <span class="material-icon"
                    style="font-size: 32px;">
                    delete
                </span>

            </div>

            <h2 id="task-delete-title"
                class="mt-4 text-xl font-bold text-gray-900">

                Delete Task?

            </h2>

            <p class="mt-3 break-words text-sm leading-relaxed text-gray-500">

                Are you sure you want to delete
                <strong id="task-delete-name"></strong>?
                This action cannot be undone.

            </p>

            <p id="task-delete-error"
                role="alert"
                class="mt-3 hidden text-sm text-red-600">
            </p>

            <div class="mt-6 flex gap-3">

                <button type="button"
                    data-close-task-modal
                    autofocus
                    class="flex-1 rounded-lg border border-gray-200 px-4 py-3 text-sm font-medium text-gray-600 transition hover:bg-gray-50">

                    Cancel

                </button>

                <button type="button"
                    id="confirm-task-delete"
                    class="flex-1 rounded-lg bg-red-500 px-4 py-3 text-sm font-semibold text-white transition hover:bg-red-600 disabled:opacity-50">

                    Delete Task

                </button>

            </div>

        </div>

    </dialog>

</section>

<style>

    /* Task Modal */
    .task-modal {
        position: fixed;
        inset: 0;
        margin: auto;
        width: min(560px, 92vw);
        max-height: 90vh;
        padding: 0;
        border: 1px solid #e5e7eb;
        border-radius: 16px;
        background: white;
        overflow-y: auto;
        box-shadow: 0 20px 60px rgba(0, 0, 0, .15);
    }

    .task-modal::backdrop {
        background: rgba(15, 23, 42, .45);
        backdrop-filter: blur(3px);
    }

    .task-modal[open] {
        animation: taskModalEnter .22s ease-out both;
    }

    .task-modal.is-closing {
        animation: taskModalExit .18s ease-in both;
    }

    .task-delete-modal {
        width: min(420px, 92vw);
    }

    .task-input {
        display: block;
        width: 100%;
        padding: 11px 13px;
        border: 1px solid #e5e7eb;
        border-radius: 8px;
        background: white;
        color: #111827;
        font-size: 14px;
        outline: none;
        transition: border-color .2s, box-shadow .2s;
    }

    .task-input:focus {
        border-color: #60a5fa;
        box-shadow: 0 0 0 3px rgba(59, 130, 246, .1);
    }

    .task-card {
        transition: transform .2s, box-shadow .2s;
    }

    .task-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(15, 23, 42, .06);
    }

    @keyframes taskModalEnter {
        from {
            opacity: 0;
            transform: translateY(10px) scale(.96);
        }

        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }

    @keyframes taskModalExit {
        from {
            opacity: 1;
            transform: translateY(0) scale(1);
        }

        to {
            opacity: 0;
            transform: translateY(10px) scale(.96);
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .task-modal,
        .task-card {
            animation: none !important;
            transition: none !important;
        }

    }

</style>

<script>

    (() => {

        const workspace = document.getElementById('project-tasks');

        const baseUrl = workspace.dataset.url;
        const currentUserId = Number(workspace.dataset.userId);
        const isOwner = workspace.dataset.isOwner === 'true';

        const form = document.getElementById('task-form');

        const formModal = document.getElementById('task-form-modal');
        const deleteModal = document.getElementById('task-delete-modal');

        const saveButton = document.getElementById('task-save-button');
        const deleteButton = document.getElementById('confirm-task-delete');

        const formError = document.getElementById('task-form-error');
        const deleteError = document.getElementById('task-delete-error');

        const csrfToken =
            form.querySelector('input[name="_token"]').value;

        const fields = {
            id: document.getElementById('task-id'),
            title: document.getElementById('task-title'),
            description: document.getElementById('task-description'),
            assignee: document.getElementById('task-assignee'),
            priority: document.getElementById('task-priority'),
            status: document.getElementById('task-status'),
            dueDate: document.getElementById('task-due-date')
        };

        const statuses = {
            todo: 'To Do',
            in_progress: 'In Progress',
            done: 'Done'
        };

        const priorityStyles = {
            low: 'bg-green-50 text-green-600',
            medium: 'bg-amber-50 text-amber-600',
            high: 'bg-red-50 text-red-600'
        };

        let selectedDeleteId = null;
        let isBusy = false;
        let isLoading = false;
        let accessDenied = false;

        // Create Safe HTML Elements
        function element(tag, className = '', text = '') {

            const node = document.createElement(tag);

            node.className = className;
            node.textContent = text;

            return node;

        }

        // Notification
        function showNotice(message, type = 'success') {

            const notice = document.getElementById('task-notice');

            notice.className = type === 'success'
                ? 'rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm text-green-700'
                : 'rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-600';

            notice.textContent = message;

        }

        function showError(target, message) {

            target.textContent = message;
            target.classList.remove('hidden');

        }

        function clearError(target) {

            target.textContent = '';
            target.classList.add('hidden');

        }

        // Modal Animation
        function openModal(modal) {

            if (!modal.open) {

                modal.classList.remove('is-closing');
                modal.showModal();

            }

        }

        function closeModal(modal, force = false) {

            if (
                (!force && isBusy)
                || !modal.open
                || modal.classList.contains('is-closing')
            ) return;

            modal.classList.add('is-closing');

            let finished = false;

            const finish = () => {

                if (finished) return;

                finished = true;

                modal.close();
                modal.classList.remove('is-closing');

            };

            modal.addEventListener(
                'animationend',
                finish,
                { once: true }
            );

            setTimeout(finish, 220);

        }

        workspace.querySelectorAll('[data-close-task-modal]')
            .forEach(button => {

                button.addEventListener('click', () => {

                    closeModal(button.closest('dialog'));

                });

            });

        [formModal, deleteModal].forEach(modal => {

            modal.addEventListener('cancel', event => {

                event.preventDefault();
                closeModal(modal);

            });

            modal.addEventListener('click', event => {

                if (event.target === modal) {

                    const rect = modal.getBoundingClientRect();

                    if (
                        event.clientX < rect.left
                        || event.clientX > rect.right
                        || event.clientY < rect.top
                        || event.clientY > rect.bottom
                    ) {

                        closeModal(modal);

                    }

                }

            });

        });

        // AJAX Request
        async function request(url, method = 'GET', body = null) {

            const options = {
                method: method,

                headers: {
                    'Accept': 'application/json',
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest'
                },

                credentials: 'same-origin',
                cache: 'no-store'
            };

            if (body !== null) {

                options.body = JSON.stringify(body);

            }

            const response = await fetch(url, options);

            const data = await response.json().catch(() => ({}));

            if (response.status === 419) {

                throw new Error(
                    'Your session has expired. Please refresh the page.'
                );

            }

            if (!response.ok) {

                const validationErrors = Object.values(
                    data.errors || {}
                ).flat();

                const error = new Error(
                    validationErrors[0]
                    || data.message
                    || 'Something went wrong. Please try again.'
                );

                error.status = response.status;

                throw error;

            }

            return data;

        }

        // Remove Board Access
        function disableBoard() {

            accessDenied = true;

            Object.keys(statuses).forEach(status => {

                document.getElementById(`tasks-${status}`)
                    .replaceChildren();

                document.getElementById(`count-${status}`)
                    .textContent = '—';

            });

            [
                'task-total',
                'task-in-progress',
                'task-completed',
                'task-progress-text'
            ].forEach(id => {

                document.getElementById(id).textContent = '—';

            });

            document.getElementById('task-progress-bar')
                .style.width = '0%';

            document.getElementById('task-progress-description')
                .textContent = 'Workspace access unavailable.';

            document.getElementById('add-task-button')
                .disabled = true;

            if (formModal.open) closeModal(formModal, true);
            if (deleteModal.open) closeModal(deleteModal, true);

            showNotice(
                'You no longer have access to this project.',
                'error'
            );

        }

        // Format Date
        function formatDate(value) {

            if (!value) return 'No due date';

            const date = new Date(`${value}T00:00:00`);

            if (Number.isNaN(date.getTime())) {

                return 'No due date';

            }

            return date.toLocaleDateString('en-US', {
                month: 'short',
                day: 'numeric',
                year: 'numeric'
            });

        }

        // Create Empty State
        function emptyState() {

            const wrapper = element(
                'div',
                'rounded-lg border border-dashed border-gray-200 bg-white px-3 py-8 text-center'
            );

            const icon = element(
                'span',
                'material-icon text-gray-300',
                'assignment'
            );

            icon.style.fontSize = '30px';

            const text = element(
                'p',
                'mt-2 text-xs text-gray-400',
                'No tasks yet'
            );

            wrapper.append(icon, text);

            return wrapper;

        }

        // Create Task Card
        function createTaskCard(task) {

            const card = element(
                'article',
                'task-card min-w-0 rounded-xl border border-gray-200 bg-white p-4'
            );

            // Header
            const header = element(
                'div',
                'flex items-start justify-between gap-2'
            );

            const title = element(
                'h4',
                'min-w-0 break-words text-sm font-semibold text-gray-900',
                task.title
            );

            const actions = element(
                'div',
                'flex shrink-0 items-center gap-1'
            );

            // Edit Button
            const edit = element(
                'button',
                'rounded-md p-1 text-gray-400 transition hover:bg-blue-50 hover:text-blue-600'
            );

            edit.type = 'button';
            edit.title = 'Edit Task';
            edit.setAttribute('aria-label', 'Edit task');

            edit.appendChild(
                element('span', 'material-icon text-lg', 'edit')
            );

            edit.addEventListener('click', () => {

                openEditTask(task);

            });

            actions.appendChild(edit);

            // Delete Button
            const canDelete = isOwner
                || Number(task.created_by) === currentUserId;

            if (canDelete) {

                const remove = element(
                    'button',
                    'rounded-md p-1 text-gray-400 transition hover:bg-red-50 hover:text-red-600'
                );

                remove.type = 'button';
                remove.title = 'Delete Task';
                remove.setAttribute('aria-label', 'Delete task');

                remove.appendChild(
                    element(
                        'span',
                        'material-icon text-lg',
                        'delete'
                    )
                );

                remove.addEventListener('click', () => {

                    openDeleteTask(task);

                });

                actions.appendChild(remove);

            }

            header.append(title, actions);
            card.appendChild(header);

            // Description
            if (task.description) {

                card.appendChild(
                    element(
                        'p',
                        'mt-2 whitespace-pre-line break-words text-xs leading-relaxed text-gray-500',
                        task.description
                    )
                );

            }

            // Priority
            const priorityRow = element('div', 'mt-3');

            const priority = element(
                'span',
                `inline-flex rounded-md px-2 py-1 text-xs font-medium ${priorityStyles[task.priority] || 'bg-gray-100 text-gray-600'}`,
                task.priority.charAt(0).toUpperCase()
                    + task.priority.slice(1)
            );

            priorityRow.appendChild(priority);
            card.appendChild(priorityRow);

            // Due Date
            const dueDate = element(
                'div',
                'mt-3 flex items-center gap-2 text-xs text-gray-500'
            );

            dueDate.append(
                element(
                    'span',
                    'material-icon text-base',
                    'calendar_today'
                ),

                element(
                    'span',
                    '',
                    formatDate(task.due_date)
                )
            );

            card.appendChild(dueDate);

            // Assignee
            const assignee = element(
                'div',
                'mt-3 flex items-center gap-2 border-t border-gray-100 pt-3'
            );

            const avatar = window.createProjectAvatar(
                task.assignee_name || '?',
                task.assignee_avatar,
                'flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-blue-50 text-xs font-semibold text-blue-600'
            );

            const name = element(
                'span',
                'min-w-0 truncate text-xs text-gray-600',
                task.assignee_name || 'Unassigned'
            );

            assignee.append(avatar, name);
            card.appendChild(assignee);

            // Status Dropdown
            const statusLabel = element(
                'p',
                'mb-1 mt-4 text-xs font-medium text-gray-500',
                'Move to'
            );

            const select = element(
                'select',
                'w-full rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-xs text-gray-600 outline-none focus:border-blue-400'
            );

            select.setAttribute('aria-label', 'Change task status');

            Object.entries(statuses).forEach(([value, label]) => {

                const option = element('option', '', label);

                option.value = value;
                option.selected = task.status === value;

                select.appendChild(option);

            });

            select.addEventListener('change', async () => {

                if (isBusy || accessDenied) {

                    select.value = task.status;

                    return;

                }

                await updateTaskStatus(task, select);

            });

            card.append(statusLabel, select);

            return card;

        }

        // Render Statistics
        function renderStatistics(statistics) {

            document.getElementById('task-total')
                .textContent = statistics.total;

            document.getElementById('task-in-progress')
                .textContent = statistics.in_progress;

            document.getElementById('task-completed')
                .textContent = statistics.done;

            document.getElementById('task-progress-text')
                .textContent = `${statistics.progress}%`;

            document.getElementById('task-progress-bar')
                .style.width = `${statistics.progress}%`;

            document.getElementById('task-progress-description')
                .textContent =
                    `${statistics.done} of ${statistics.total} tasks completed`;

            // For Overview Integration Later
            document.dispatchEvent(
                new CustomEvent('project:tasks-updated', {
                    detail: statistics
                })
            );

        }

        // Render Kanban Board
        function renderTasks(tasks) {

            Object.keys(statuses).forEach(status => {

                const container =
                    document.getElementById(`tasks-${status}`);

                const filtered = tasks.filter(
                    task => task.status === status
                );

                document.getElementById(`count-${status}`)
                    .textContent = filtered.length;

                container.replaceChildren();

                if (filtered.length === 0) {

                    container.appendChild(emptyState());

                    return;

                }

                filtered.forEach(task => {

                    container.appendChild(createTaskCard(task));

                });

            });

        }

        // Fetch Tasks
        async function loadTasks() {

            if (isLoading || accessDenied) return;

            isLoading = true;

            try {

                const data = await request(baseUrl);

                renderTasks(data.tasks);
                renderStatistics(data.statistics);

            } catch (error) {

                if ([401, 403, 404].includes(error.status)) {

                    disableBoard();

                } else {

                    showNotice(
                        'Unable to load tasks. Please reopen the Tasks tab.',
                        'error'
                    );

                }

            } finally {

                isLoading = false;

            }

        }

        // Create Task Modal
        function openCreateTask() {

            if (isBusy || accessDenied) return;

            form.reset();

            fields.id.value = '';
            fields.priority.value = 'medium';
            fields.status.value = 'todo';

            document.getElementById('task-modal-title')
                .textContent = 'Create Task';

            saveButton.textContent = 'Create Task';

            clearError(formError);

            openModal(formModal);

            fields.title.focus();

        }

        // Edit Task Modal
        function openEditTask(task) {

            if (isBusy || accessDenied) return;

            form.reset();

            fields.id.value = task.id;
            fields.title.value = task.title;
            fields.description.value = task.description || '';
            fields.assignee.value = task.assigned_to || '';
            fields.priority.value = task.priority;
            fields.status.value = task.status;
            fields.dueDate.value = task.due_date || '';

            document.getElementById('task-modal-title')
                .textContent = 'Edit Task';

            saveButton.textContent = 'Save Changes';

            clearError(formError);

            openModal(formModal);

        }

        document.getElementById('add-task-button')
            .addEventListener('click', openCreateTask);

        // Create and Update Task
        form.addEventListener('submit', async event => {

            event.preventDefault();

            if (isBusy || accessDenied || isLoading) return;

            clearError(formError);

            const taskId = fields.id.value;
            const isEdit = Boolean(taskId);

            const payload = {
                title: fields.title.value.trim(),
                description: fields.description.value.trim() || null,
                assigned_to: fields.assignee.value || null,
                priority: fields.priority.value,
                status: fields.status.value,
                due_date: fields.dueDate.value || null
            };

            if (!payload.title) {

                showError(formError, 'Task title is required.');

                return;

            }

            isBusy = true;

            saveButton.disabled = true;
            saveButton.textContent = 'Saving...';

            try {

                const data = await request(
                    isEdit ? `${baseUrl}/${taskId}` : baseUrl,
                    isEdit ? 'PUT' : 'POST',
                    payload
                );

                closeModal(formModal, true);

                showNotice(data.message);

                await loadTasks();

            } catch (error) {

                showError(formError, error.message);

            } finally {

                isBusy = false;

                saveButton.disabled = false;

                saveButton.textContent = isEdit
                    ? 'Save Changes'
                    : 'Create Task';

            }

        });

        // Update Task Status
        async function updateTaskStatus(task, select) {

            if (isLoading) {

                select.value = task.status;

                return;

            }

            isBusy = true;
            select.disabled = true;

            try {

                const data = await request(
                    `${baseUrl}/${task.id}/status`,
                    'PATCH',
                    { status: select.value }
                );

                showNotice(data.message);

                await loadTasks();

            } catch (error) {

                select.value = task.status;

                showNotice(error.message, 'error');

            } finally {

                isBusy = false;
                select.disabled = false;

            }

        }

        // Open Delete Confirmation
        function openDeleteTask(task) {

            if (isBusy || accessDenied) return;

            selectedDeleteId = task.id;

            document.getElementById('task-delete-name')
                .textContent = task.title;

            clearError(deleteError);

            openModal(deleteModal);

        }

        // Delete Task
        deleteButton.addEventListener('click', async () => {

            if (
                isBusy
                || isLoading
                || accessDenied
                || !selectedDeleteId
            ) return;

            isBusy = true;

            deleteButton.disabled = true;
            deleteButton.textContent = 'Deleting...';

            clearError(deleteError);

            try {

                const data = await request(
                    `${baseUrl}/${selectedDeleteId}`,
                    'DELETE'
                );

                closeModal(deleteModal, true);

                selectedDeleteId = null;

                showNotice(data.message);

                await loadTasks();

            } catch (error) {

                showError(deleteError, error.message);

            } finally {

                isBusy = false;

                deleteButton.disabled = false;
                deleteButton.textContent = 'Delete Task';

            }

        });

        // Load Tasks When Tab Opens
        document.querySelector('[data-project-tab="tasks"]')
            .addEventListener('click', () => {

                if (!isBusy) loadTasks();

            });

    })();

</script>