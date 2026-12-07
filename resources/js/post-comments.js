import {
    initializeMarkdownCodeBlocks
} from "./markdown-code";

import {
    initializeCommentToolbar
} from "./comment-toolbar";

function initializePostComments() {
    const section = document.querySelector("[data-post-discussion]");

    if (!section || section.dataset.initialized === "true") {
        return;
    }

    section.dataset.initialized = "true";

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    const region = section.querySelector("[data-comments-region]");

    let list = section.querySelector("[data-comments-list]");
    const empty = section.querySelector("[data-comments-empty]");
    const composer = section.querySelector("[data-comment-composer]");

    if (!composer) return;

    const input = composer.querySelector("[data-comment-input]");
    const counter = composer.querySelector("[data-comment-count]");
    const feedback = composer.querySelector("[data-comment-feedback]");

    let pending = false;

    // Send authenticated requests
    async function request(url, method, body = {}) {
        if (!csrfToken) {
            throw new Error("Please refresh the page.");
        }

        const response = await fetch(url, {
            method,
            credentials: "same-origin",
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
                "X-CSRF-TOKEN": csrfToken,
            },
            body: JSON.stringify(body),
        });

        const data = await response.json();

        if (!response.ok) {
            throw new Error(
                data.message || "Request failed."
            );
        }

        return data;
    }

    function showFeedback(message = "") {
        feedback.textContent = message;
        feedback.classList.toggle("hidden", !message);
    }

    function updateCount(count) {
        count = Number(count);

        const label = `${count} ${count === 1 ? "Comment" : "Comments"}`;

        section.dataset.commentsCount = String(count);

        // Update discussion header
        section.querySelector(
            "[data-discussion-count]"
        ).textContent = label;

        // Update shared post card comment count
        const postId = section.dataset.postId;

        document.querySelectorAll(
            `[data-post-comment-count="${postId}"]`
        ).forEach((element) => {
            element.textContent = label;
        });

        // Update empty state
        empty.classList.toggle(
            "hidden",
            list.children.length > 0
        );
    }

    // Refresh only the comment list and pagination
    async function refreshComments(page = 1) {
        const url = new URL(
            section.dataset.fetchUrl,
            window.location.origin
        );

        url.searchParams.set("comments_page", String(page));

        const response = await fetch(url, {
            method: "GET",
            credentials: "same-origin",
            headers: {
                "Accept": "application/json",
            },
        });

        if (!response.ok) {
            throw new Error(
                "Unable to refresh comments. Please refresh the page."
            );
        }

        const data = await response.json();

        region.innerHTML = data.html;

        list = region.querySelector("[data-comments-list]");

        initializeMarkdownCodeBlocks(region);

        updateCount(data.comments_count);

        // Keep browser pagination URL synchronized
        const currentUrl = new URL(window.location.href);

        if (data.current_page === 1) {
            currentUrl.searchParams.delete("comments_page");
        } else {
            currentUrl.searchParams.set(
                "comments_page",
                String(data.current_page)
            );
        }

        window.history.replaceState(
            window.history.state,
            "",
            currentUrl.toString()
        );
    }

    // Prevent overlapping comment mutations
    async function execute(button, action) {
        if (pending) return;

        pending = true;
        button.disabled = true;
        showFeedback();

        try {
            await action();
        } catch (error) {
            showFeedback(error.message);
        } finally {
            pending = false;
            button.disabled = false;
        }
    }

    // Initialize comment formatting toolbar
    initializeCommentToolbar(input);

    // Character counter
    input.addEventListener("input", () => {
        counter.textContent = `${input.value.length} / 2000`;
    });

    // Create root comment
    composer.addEventListener("submit", (event) => {
        event.preventDefault();

        const content = input.value.trim();
        const button = composer.querySelector('[type="submit"]');

        if (!content) return;

        execute(button, async () => {
            const data = await request(
                section.dataset.storeUrl,
                "POST",
                { content }
            );

            input.value = "";
            counter.textContent = "0 / 2000";

            const currentPage = Number(
                list.dataset.currentPage ?? 1
            );

            const lastPage = Number(
                list.dataset.lastPage ?? 1
            );

            // Update directly when pagination is unnecessary
            if (
                currentPage === 1 &&
                lastPage === 1 &&
                list.children.length < 10
            ) {
                list.insertAdjacentHTML(
                    "afterbegin",
                    data.html
                );

                initializeMarkdownCodeBlocks(list);

                updateCount(data.comments_count);
            } else {
                updateCount(data.comments_count);

                // Refresh page one when pagination is affected
                await refreshComments(1);
            }
        });
    });

    // Create reusable inline form for reply and edit
    function openInlineForm(item, mode, url = null) {
        if (pending) return;

        section.querySelectorAll("[data-inline-comment-form]")
            .forEach((form) => form.remove());

        const host = item.querySelector("[data-comment-form-container]");
        const content = item.querySelector("[data-comment-content]");

        const form = document.createElement("form");

        form.dataset.inlineCommentForm = "";
        form.className = "mt-3 space-y-2";

        // Static HTML only; user content is assigned using value
        form.innerHTML = `
            <textarea
                required
                maxlength="2000"
                rows="3"
                class="w-full resize-y rounded-lg border border-gray-200 p-3 text-sm outline-none focus:border-blue-500"
            ></textarea>

            <div class="flex justify-end gap-2">
                <button type="button"
                    data-cancel
                    class="cursor-pointer px-3 py-2 text-xs text-gray-500">
                    Cancel
                </button>

                <button type="submit"
                    class="cursor-pointer rounded-lg bg-blue-600 px-3 py-2 text-xs font-medium text-white disabled:opacity-50">
                    ${mode === "edit" ? "Save Changes" : "Post Reply"}
                </button>
            </div>

            <p data-inline-feedback
                role="status"
                class="hidden text-xs text-red-500"></p>
        `;

        const textarea = form.querySelector("textarea");
        const button = form.querySelector('[type="submit"]');

        textarea.value = mode === "edit"
            ? item.querySelector("[data-comment-raw]").content.textContent
            : "";

        textarea.placeholder = mode === "edit"
            ? "Edit your comment..."
            : "Write a reply...";

        host.append(form);

        initializeCommentToolbar(textarea);

        textarea.focus();

        form.querySelector("[data-cancel]")
            .addEventListener("click", () => {
                if (!pending) form.remove();
            });

        form.addEventListener("submit", (event) => {
            event.preventDefault();

            const value = textarea.value.trim();

            if (!value) return;

            execute(button, async () => {
                const errorDisplay = form.querySelector(
                    "[data-inline-feedback]"
                );

                errorDisplay.classList.add("hidden");

                try {
                    if (mode === "edit") {
                        const data = await request(url, "PUT", {
                            content: value,
                        });

                        content.innerHTML = data.html;

                        item.querySelector("[data-comment-raw]")
                            .content.textContent = data.comment.content;

                        initializeMarkdownCodeBlocks(content);

                        item.querySelector("[data-comment-edited]")
                            .classList.toggle("hidden", !data.is_edited);
                    } else {
                        const data = await request(
                            section.dataset.storeUrl,
                            "POST",
                            {
                                content: value,
                                parent_id: Number(item.dataset.commentId),
                            }
                        );

                        const depth = Number(item.dataset.commentDepth);

                        const replyContainer = depth >= 2
                            ? item.parentElement
                            : item.querySelector("[data-comment-replies]");

                        replyContainer.insertAdjacentHTML(
                            "beforeend",
                            data.html
                        );

                        initializeMarkdownCodeBlocks(replyContainer);

                        updateCount(data.comments_count);
                    }

                    form.remove();
                } catch (error) {
                    errorDisplay.textContent = error.message;
                    errorDisplay.classList.remove("hidden");
                }
            });
        });
    }

    // Open custom delete confirmation
    function confirmDeleteComment() {
        const modal = document.getElementById(
            "comment-delete-modal"
        );

        if (!modal || modal.open) {
            return Promise.resolve(false);
        }

        return new Promise((resolve) => {
            modal.returnValue = "cancel";

            modal.addEventListener("close", () => {
                resolve(modal.returnValue === "delete");
            }, { once: true });

            modal.showModal();
        });
    }

    // Event delegation supports newly added comments
    section.addEventListener("click", async (event) => {
        const button = event.target.closest("button");

        if (!button || pending) return;

        const item = button.closest("[data-comment-item]");

        if (!item) return;

        if (button.hasAttribute("data-comment-reply")) {
            openInlineForm(item, "reply");
        }

        if (button.hasAttribute("data-comment-edit")) {
            openInlineForm(
                item,
                "edit",
                button.dataset.updateUrl
            );
        }

        if (button.hasAttribute("data-comment-delete")) {
            const confirmed = await confirmDeleteComment();

            if (!confirmed) return;

            if (!confirmed) return;

            execute(button, async () => {
                const data = await request(
                    button.dataset.deleteUrl,
                    "DELETE"
                );

                const isRootComment =
                    Number(item.dataset.commentDepth) === 0;

                const currentPage = Number(
                    list.dataset.currentPage ?? 1
                );

                const lastPage = Number(
                    list.dataset.lastPage ?? 1
                );

                item.remove();

                updateCount(data.comments_count);

                // Refresh pagination when deleting a root comment
                if (isRootComment && lastPage > 1) {
                    await refreshComments(currentPage);
                }
            });
        }
    });
}

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        initializePostComments
    );
} else {
    initializePostComments();
}