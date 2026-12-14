function initializeMarkdownCodeBlocks(root = document) {
    const blocks = root.querySelectorAll(
        ".markdown-content pre"
    );

    blocks.forEach((pre) => {
        const code = pre.querySelector("code");

        if (
            !code ||
            pre.dataset.codeInitialized === "true"
        ) {
            return;
        }

        pre.dataset.codeInitialized = "true";

        // Detect programming language
        const languageClass = Array.from(
            code.classList
        ).find((className) =>
            className.startsWith("language-")
        );

        const language = languageClass
            ? languageClass.slice(9).toUpperCase()
            : "Code";

        // Create code block wrapper
        const wrapper = document.createElement("div");

        wrapper.className = "markdown-code-block";

        // Create header
        const header = document.createElement("div");

        header.className = "markdown-code-header";

        // Language indicator
        const label = document.createElement("span");

        label.className = "markdown-code-language";
        label.textContent = language;

        // Copy button
        const button = document.createElement("button");

        button.type = "button";
        button.className = "markdown-copy-button";
        button.setAttribute("aria-label", "Copy code");

        const icon = document.createElement("span");

        icon.className = "material-icon";
        icon.textContent = "content_copy";

        const buttonText = document.createElement("span");

        buttonText.textContent = "Copy code";

        button.append(icon, buttonText);
        header.append(label, button);

        // Wrap existing code block
        pre.before(wrapper);
        wrapper.append(header, pre);

        let resetTimer;

        // Copy original code
        button.addEventListener("click", async () => {
            clearTimeout(resetTimer);

            try {
                await navigator.clipboard.writeText(
                    code.textContent
                );

                icon.textContent = "check";
                buttonText.textContent = "Copied!";

            } catch {
                icon.textContent = "error_outline";
                buttonText.textContent = "Copy failed";
            }

            resetTimer = setTimeout(() => {
                icon.textContent = "content_copy";
                buttonText.textContent = "Copy code";
            }, 2000);
        });
    });
}

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        () => initializeMarkdownCodeBlocks()
    );
} else {
    initializeMarkdownCodeBlocks();
}

export { initializeMarkdownCodeBlocks };