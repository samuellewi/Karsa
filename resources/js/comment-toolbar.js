export function initializeCommentToolbar(textarea) {
    if (!textarea || textarea.dataset.toolbarInitialized === "true") {
        return;
    }

    textarea.dataset.toolbarInitialized = "true";

    const actions = [
        ["bold", "format_bold", "Bold"],
        ["italic", "format_italic", "Italic"],
        ["inline-code", "code", "Inline Code"],
        ["code-block", "terminal", "Insert Code Snippet"],
        ["link", "link", "Insert Link"],
    ];

    const toolbar = document.createElement("div");

    toolbar.className =
        "flex flex-wrap items-center gap-1 rounded-t-xl border border-b-0 border-gray-200 bg-gray-50 px-2 py-2";

    textarea.classList.remove(
        "rounded-xl",
        "rounded-lg"
    );

    textarea.classList.add(
        "rounded-b-xl",
        "block"
    );

    function insertFormatting(action) {
        const start = textarea.selectionStart;
        const end = textarea.selectionEnd;
        const selected = textarea.value.slice(start, end);

        let prefix = "";
        let suffix = "";
        let value = selected;

        switch (action) {
            case "bold":
                prefix = "**";
                suffix = "**";
                value ||= "Bold text";
                break;

            case "italic":
                prefix = "*";
                suffix = "*";
                value ||= "Italic text";
                break;

            case "inline-code":
                prefix = "`";
                suffix = "`";
                value ||= "code";
                break;

            case "code-block": {
                const before = textarea.value.slice(0, start);
                const after = textarea.value.slice(end);

                prefix =
                    (before && !before.endsWith("\n\n")
                        ? "\n\n"
                        : "") +
                    "```php\n";

                suffix =
                    "\n```" +
                    (after && !after.startsWith("\n\n")
                        ? "\n\n"
                        : "");

                value ||= "// Your code here";
                break;
            }

            case "link":
                prefix = "[";
                suffix = "](https://example.com)";
                value ||= "Link text";
                break;
        }

        const replacement = prefix + value + suffix;

        const newLength =
            textarea.value.length -
            (end - start) +
            replacement.length;

        if (
            textarea.maxLength >= 0 &&
            newLength > textarea.maxLength
        ) {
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
            start + prefix.length,
            start + prefix.length + value.length
        );

        textarea.dispatchEvent(
            new Event("input", { bubbles: true })
        );
    }

    actions.forEach(([action, iconName, label]) => {
        const button = document.createElement("button");

        button.type = "button";
        button.title = label;
        button.setAttribute("aria-label", label);

        button.className =
            "flex h-8 w-8 cursor-pointer items-center justify-center rounded-md text-gray-500 transition hover:bg-gray-200 hover:text-blue-600";

        const icon = document.createElement("span");

        icon.className = "material-icon";
        icon.textContent = iconName;

        button.append(icon);

        button.addEventListener("mousedown", (event) => {
            event.preventDefault();
        });

        button.addEventListener("click", () => {
            insertFormatting(action);
        });

        toolbar.append(button);
    });

    textarea.before(toolbar);
}