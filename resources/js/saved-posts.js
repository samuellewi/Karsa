function initializeSavedPosts() {
    const page = document.querySelector("[data-saved-page]");

    if (!page) return;

    const list = page.querySelector("[data-saved-posts]");
    const count = page.querySelector("[data-saved-count]");
    const empty = page.querySelector("[data-saved-empty]");
    const pagination = page.querySelector("[data-saved-pagination]");

    let total = Number(page.dataset.savedTotal);
    const currentPage = Number(page.dataset.currentPage);
    const lastPage = Number(page.dataset.lastPage);

    document.addEventListener("post-bookmark-updated", (event) => {
        const { postId, saved } = event.detail;

        if (saved) return;

        const card = list.querySelector(
            `[data-saved-post="${postId}"]`
        );

        if (!card) return;

        // Remove the card after server confirmation
        card.remove();

        // Synchronize saved post count
        total = Math.max(0, total - 1);

        page.dataset.savedTotal = String(total);

        count.textContent = `${total} ${
            total === 1 ? "saved post" : "saved posts"
        }`;

        // Display the empty state
        if (total === 0) {
            empty.classList.remove("hidden");
            list.classList.add("hidden");
            pagination?.remove();

            return;
        }

        // Synchronize paginated results
        if (lastPage > 1) {
            const newLastPage = Math.ceil(total / 10);

            const url = new URL(window.location.href);

            const targetPage = Math.min(
                currentPage,
                newLastPage
            );

            if (targetPage <= 1) {
                url.searchParams.delete("page");
            } else {
                url.searchParams.set(
                    "page",
                    String(targetPage)
                );
            }

            window.location.replace(url.toString());
        }
    });
}

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        initializeSavedPosts
    );
} else {
    initializeSavedPosts();
}