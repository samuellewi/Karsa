function initializePostCardNavigation() {
    document.addEventListener("click", (event) => {
        const target = event.target;

        if (!(target instanceof Element)) return;

        const card = target.closest(
            "[data-post-card-link]"
        );

        if (!card) return;

        // Respect other click handlers
        if (event.defaultPrevented) return;

        // Only handle normal left clicks
        if (event.button !== 0) return;

        if (
            event.ctrlKey ||
            event.metaKey ||
            event.shiftKey ||
            event.altKey
        ) {
            return;
        }

        // Preserve existing interactive elements
        const interactiveElement = target.closest(
            [
                "a",
                "button",
                "input",
                "textarea",
                "select",
                "label",
                "form",
                "details",
                "summary",
                "dialog",
                "pre",
                "code",
                "[role='button']",
                "[contenteditable='true']",
                "[data-no-card-navigation]",
            ].join(",")
        );

        if (interactiveElement) return;

        // Prevent navigation while selecting text
        const selection = window.getSelection();

        if (
            selection &&
            !selection.isCollapsed &&
            selection.toString().trim()
        ) {
            return;
        }

        const url = card.dataset.postCardLink;

        if (url) {
            window.location.assign(url);
        }
    });
}

initializePostCardNavigation();