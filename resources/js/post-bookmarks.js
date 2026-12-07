function initializePostBookmarks() {
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    const buttons = document.querySelectorAll(
        "[data-post-bookmark]"
    );

    buttons.forEach((button) => {
        if (button.dataset.initialized === "true") {
            return;
        }

        const icon = button.querySelector(
            "[data-bookmark-icon]"
        );

        if (!icon) return;

        button.dataset.initialized = "true";

        let saved = button.dataset.bookmarked === "true";
        let pending = false;

        // Update bookmark appearance
        function renderBookmark(state) {
            saved = state;

            button.dataset.bookmarked = String(state);

            icon.setAttribute(
                "fill",
                state ? "currentColor" : "none"
            );

            button.classList.toggle(
                "text-blue-600",
                state
            );

            button.classList.toggle(
                "text-gray-500",
                !state
            );

            const label = state
                ? "Unsave post"
                : "Save post";

            button.title = label;

            button.setAttribute("aria-label", label);

            button.setAttribute(
                "aria-pressed",
                String(state)
            );
        }

        button.addEventListener("click", async () => {
            if (button.dataset.authenticated !== "true") {
                window.location.assign(
                    button.dataset.loginUrl
                );

                return;
            }

            if (pending) return;

            if (!csrfToken) {
                button.title = "Please refresh the page.";
                return;
            }

            const previousState = saved;
            const nextState = !saved;

            pending = true;

            button.setAttribute("aria-busy", "true");

            // Optimistic UI update
            renderBookmark(nextState);

            try {
                const response = await fetch(
                    button.dataset.bookmarkUrl,
                    {
                        method: "POST",

                        credentials: "same-origin",

                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },

                        body: JSON.stringify({
                            saved: nextState,
                        }),
                    }
                );

                if (!response.ok) {
                    const error = new Error(
                        "Bookmark request failed."
                    );

                    error.status = response.status;

                    throw error;
                }

                const data = await response.json();

                if (typeof data.is_bookmarked !== "boolean") {
                    throw new Error(
                        "Invalid bookmark response."
                    );
                }

                renderBookmark(data.is_bookmarked);

                // Notify other components after confirmation
                document.dispatchEvent(
                    new CustomEvent("post-bookmark-updated", {
                        detail: {
                            postId: button.dataset.postId,
                            saved: data.is_bookmarked,
                        },
                    })
                );

            } catch (error) {
                renderBookmark(previousState);

                if (error.status === 401) {
                    window.location.assign(
                        button.dataset.loginUrl
                    );

                    return;
                }

                button.title =
                    "Unable to confirm bookmark. Try again or refresh.";

                console.error(error);

            } finally {
                pending = false;

                button.setAttribute(
                    "aria-busy",
                    "false"
                );
            }
        });

        renderBookmark(saved);
    });
}

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        initializePostBookmarks
    );
} else {
    initializePostBookmarks();
}