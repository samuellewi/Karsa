import {
    initializeMarkdownCodeBlocks
} from "./markdown-code";

function initializeMarkdownEditors() {
    const editors = document.querySelectorAll(
        "[data-markdown-editor]"
    );

    editors.forEach((editor) => {
        if (editor.dataset.initialized === "true") {
            return;
        }

        const textarea = editor.querySelector(
            "[data-markdown-input]"
        );

        const counter = editor.querySelector(
            "[data-markdown-count]"
        );

        if (!textarea || !counter) {
            return;
        }

        editor.dataset.initialized = "true";

        const maxLength = textarea.maxLength;

        // Update character counter
        function updateCounter() {
            const length = textarea.value.length;

            counter.textContent = `${length} / ${maxLength}`;

            counter.classList.toggle(
                "text-red-500",
                length >= maxLength
            );
        }

        // Insert Markdown into the selected text
        function insertMarkdown(
            replacement,
            selectionOffset = 0,
            selectionLength = 0
        ) {
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;

            const nextLength =
                textarea.value.length -
                (end - start) +
                replacement.length;

            if (nextLength > maxLength) {
                return;
            }

            textarea.focus();

            textarea.setRangeText(
                replacement,
                start,
                end,
                "end"
            );

            textarea.setSelectionRange(
                start + selectionOffset,
                start + selectionOffset + selectionLength
            );

            textarea.dispatchEvent(
                new Event("input", { bubbles: true })
            );
        }

        // Wrap selected text with Markdown syntax
        function wrapText(
            prefix,
            suffix,
            placeholder
        ) {
            const selected = textarea.value.slice(
                textarea.selectionStart,
                textarea.selectionEnd
            );

            const text = selected || placeholder;

            insertMarkdown(
                prefix + text + suffix,
                prefix.length,
                text.length
            );
        }

        // Insert block-level Markdown
        function insertBlock(transform, placeholder) {
            const start = textarea.selectionStart;
            const end = textarea.selectionEnd;

            const selected = textarea.value.slice(
                start,
                end
            );

            const text = selected || placeholder;

            const before = textarea.value.slice(0, start);
            const after = textarea.value.slice(end);

            const prefix =
                before && !before.endsWith("\n\n")
                    ? before.endsWith("\n")
                        ? "\n"
                        : "\n\n"
                    : "";

            const suffix =
                after && !after.startsWith("\n\n")
                    ? after.startsWith("\n")
                        ? "\n"
                        : "\n\n"
                    : "";

            const formatted = transform(text);

            insertMarkdown(
                prefix + formatted + suffix,
                prefix.length + formatted.length
            );
        }

        // Formatting actions
        const actions = {
            bold: () => {
                wrapText("**", "**", "bold text");
            },

            italic: () => {
                wrapText("*", "*", "italic text");
            },

            strikethrough: () => {
                wrapText("~~", "~~", "text");
            },

            heading: () => {
                insertBlock(
                    (text) => `## ${text}`,
                    "Heading"
                );
            },

            "bullet-list": () => {
                insertBlock(
                    (text) =>
                        text
                            .split("\n")
                            .map((line) => `- ${line}`)
                            .join("\n"),
                    "List item"
                );
            },

            "numbered-list": () => {
                insertBlock(
                    (text) =>
                        text
                            .split("\n")
                            .map(
                                (line, index) =>
                                    `${index + 1}. ${line}`
                            )
                            .join("\n"),
                    "List item"
                );
            },

            quote: () => {
                insertBlock(
                    (text) =>
                        text
                            .split("\n")
                            .map((line) => `> ${line}`)
                            .join("\n"),
                    "Quote"
                );
            },

            link: () => {
                wrapText(
                    "[",
                    "](https://example.com)",
                    "Link text"
                );
            },

            "inline-code": () => {
                wrapText("`", "`", "code");
            },

            "code-block": () => {
                insertBlock(
                    (text) => `\`\`\`\n${text}\n\`\`\``,
                    "// Your code here"
                );
            },
        };

        // Register toolbar buttons
        editor
            .querySelectorAll("[data-markdown-action]")
            .forEach((button) => {
                button.addEventListener(
                    "mousedown",
                    (event) => {
                        event.preventDefault();
                    }
                );

                button.addEventListener("click", () => {
                    const action =
                        button.dataset.markdownAction;

                    if (actions[action]) {
                        actions[action]();
                    }
                });
            });

        textarea.addEventListener(
            "input",
            updateCounter
        );

    // Initialize counter for existing content
    updateCounter();

    // Initialize Markdown preview
    const writeButton = editor.querySelector(
        "[data-markdown-write]"
    );

    const previewButton = editor.querySelector(
        "[data-markdown-preview]"
    );

    const previewPanel = editor.querySelector(
        "[data-markdown-preview-panel]"
    );

    const toolbar = editor.querySelector(
        "[data-markdown-toolbar]"
    );

    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    const previewUrl = editor.dataset.previewUrl;

    if (
        !writeButton ||
        !previewButton ||
        !previewPanel ||
        !toolbar ||
        !csrfToken ||
        !previewUrl
    ) {
        return;
    }

    let isPreview = false;
    let cachedContent = null;
    let cachedHtml = "";
    let activeRequest = null;

    // Switch between Write and Preview
    function setEditorMode(previewMode) {
        isPreview = previewMode;

        textarea.classList.toggle("hidden", previewMode);
        toolbar.classList.toggle("hidden", previewMode);
        previewPanel.classList.toggle("hidden", !previewMode);

        [
            [writeButton, !previewMode],
            [previewButton, previewMode],
        ].forEach(([button, active]) => {
            button.classList.toggle("border-blue-600", active);
            button.classList.toggle("text-blue-600", active);

            button.classList.toggle(
                "border-transparent",
                !active
            );

            button.classList.toggle(
                "text-gray-500",
                !active
            );

            button.setAttribute(
                "aria-pressed",
                String(active)
            );
        });
    }

    // Return to Write mode
    writeButton.addEventListener("click", () => {
        activeRequest?.abort();
        activeRequest = null;

        setEditorMode(false);

        textarea.focus();
    });

    // Render Markdown preview
    previewButton.addEventListener("click", async () => {
        if (isPreview) {
            return;
        }

        setEditorMode(true);

        const content = textarea.value;

        // Empty content needs no server request
        if (!content.trim()) {
            previewPanel.textContent =
                "Nothing to preview yet.";

            return;
        }

        // Reuse preview if content has not changed
        if (content === cachedContent) {
            previewPanel.innerHTML = cachedHtml;

            initializeMarkdownCodeBlocks(previewPanel);

            return;
        }

        activeRequest?.abort();

        const controller = new AbortController();

        activeRequest = controller;

        previewPanel.textContent = "Loading preview...";

        try {
            const response = await fetch(previewUrl, {
                method: "POST",

                credentials: "same-origin",

                headers: {
                    "Content-Type": "application/json",
                    "Accept": "application/json",
                    "X-CSRF-TOKEN": csrfToken,
                },

                body: JSON.stringify({ content }),

                signal: controller.signal,
            });

            if (!response.ok) {
                throw new Error(
                    `Preview failed: ${response.status}`
                );
            }

            const data = await response.json();

            if (typeof data.html !== "string") {
                throw new Error("Invalid preview response");
            }

            if (
                activeRequest !== controller ||
                !isPreview
            ) {
                return;
            }

            cachedContent = content;
            cachedHtml = data.html;

            // HTML comes from the secure Laravel renderer
            previewPanel.innerHTML = cachedHtml;

            initializeMarkdownCodeBlocks(previewPanel);

        } catch (error) {
            if (
                error.name === "AbortError" ||
                activeRequest !== controller
            ) {
                return;
            }

            previewPanel.textContent =
                "Unable to load preview. Return to Write and try again.";

        } finally {
            if (activeRequest === controller) {
                activeRequest = null;
            }
        }
    });
    });
}

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        initializeMarkdownEditors
    );
} else {
    initializeMarkdownEditors();
}