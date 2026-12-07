function initializePostShare() {
    const modal = document.getElementById(
        "post-share-modal"
    );

    if (!modal) return;

    const title = modal.querySelector(
        "[data-share-post-title]"
    );

    const input = modal.querySelector(
        "[data-share-input]"
    );

    const copyButton = modal.querySelector(
        "[data-share-copy]"
    );

    const copyIcon = modal.querySelector(
        "[data-share-copy-icon]"
    );

    const copyLabel = modal.querySelector(
        "[data-share-copy-label]"
    );

    const nativeButton = modal.querySelector(
        "[data-native-share]"
    );

    const feedback = modal.querySelector(
        "[data-share-feedback]"
    );

    let shareData = null;

    function showFeedback(message, success = true) {
        feedback.textContent = message;

        feedback.classList.remove(
            "hidden",
            "text-green-600",
            "text-red-600"
        );

        feedback.classList.add(
            success ? "text-green-600" : "text-red-600"
        );
    }

    function resetFeedback() {
        feedback.textContent = "";
        feedback.classList.add("hidden");

        copyIcon.textContent = "content_copy";
        copyLabel.textContent = "Copy Link";
    }

    // Open share modal
    document.addEventListener("click", (event) => {
        if (!(event.target instanceof Element)) return;

        const button = event.target.closest(
            "[data-post-share]"
        );

        if (!button || modal.open) return;

        shareData = {
            title: button.dataset.shareTitle,
            url: button.dataset.shareUrl,
        };

        title.textContent = shareData.title;
        input.value = shareData.url;

        resetFeedback();

        // Native Share is optional
        const supportsNativeShare =
            typeof navigator.share === "function" &&
            (
                typeof navigator.canShare !== "function" ||
                navigator.canShare(shareData)
            );

        nativeButton.hidden = !supportsNativeShare;

        modal.showModal();
    });

    // Select the full URL when clicked
    input.addEventListener("click", () => {
        input.select();
    });

    // Copy post URL
    copyButton.addEventListener("click", async () => {
        if (!shareData) return;

        try {
            if (!navigator.clipboard?.writeText) {
                throw new Error("Clipboard unavailable");
            }

            await navigator.clipboard.writeText(
                shareData.url
            );

            copyIcon.textContent = "check";
            copyLabel.textContent = "Copied!";

            showFeedback("Link copied to clipboard.");

        } catch (error) {
            input.focus();
            input.select();

            showFeedback(
                "Please press Ctrl + C or copy the selected link manually.",
                false
            );
        }
    });

    // Native device sharing
    nativeButton.addEventListener("click", async () => {
        if (!shareData) return;

        try {
            await navigator.share(shareData);

        } catch (error) {
            if (error.name === "AbortError") return;

            showFeedback(
                "Sharing unavailable. Please use Copy Link.",
                false
            );
        }
    });
}

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        initializePostShare
    );
} else {
    initializePostShare();
}