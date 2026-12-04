function initializePostContent() {
    const containers = document.querySelectorAll(
        "[data-post-content-container]",
    );

    containers.forEach((container) => {
        const content = container.querySelector("[data-post-content]");
        const toggle = container.querySelector("[data-post-content-toggle]");

        // Skip incomplete or previously initialized components
        if (!content || !toggle || container.dataset.initialized === "true") {
            return;
        }

        container.dataset.initialized = "true";

        let isExpanded = false;

        // Check whether the content exceeds three lines
        function updateToggleVisibility() {
            const wasExpanded = isExpanded;

            // Temporarily collapse content for measurement
            content.classList.add("line-clamp-3");

            const isOverflowing =
                content.scrollHeight > content.clientHeight + 1;

            // Restore expanded content when necessary
            isExpanded = wasExpanded && isOverflowing;

            content.classList.toggle("line-clamp-3", !isExpanded);
            toggle.classList.toggle("hidden", !isOverflowing);

            toggle.textContent = isExpanded ? "Show less" : "Read more";

            toggle.setAttribute("aria-expanded", String(isExpanded));
        }

        // Expand or collapse the current post
        toggle.addEventListener("click", () => {
            isExpanded = !isExpanded;

            content.classList.toggle("line-clamp-3", !isExpanded);

            toggle.textContent = isExpanded ? "Show less" : "Read more";

            toggle.setAttribute("aria-expanded", String(isExpanded));
        });

        // Perform initial overflow detection
        updateToggleVisibility();

        // Recheck when the available content width changes
        let previousWidth = container.clientWidth;

        const resizeObserver = new ResizeObserver(() => {
            const currentWidth = container.clientWidth;

            if (currentWidth !== previousWidth) {
                previousWidth = currentWidth;

                updateToggleVisibility();
            }
        });

        resizeObserver.observe(container);

        // Recheck after web fonts finish loading
        if (document.fonts) {
            document.fonts.ready.then(updateToggleVisibility);
        }
    });
}

// Initialize when the DOM is ready
if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initializePostContent);
} else {
    initializePostContent();
}
