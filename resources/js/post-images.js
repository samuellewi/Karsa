/**
 * Handle unavailable post images without breaking the gallery layout.
 */
function handlePostImageFailure(image) {
    if (!(image instanceof HTMLImageElement)) {
        return;
    }

    if (!image.matches("[data-post-image]")) {
        return;
    }

    const container = image.closest("[data-post-image-container]");

    if (!container) {
        return;
    }

    const fallback = container.querySelector("[data-post-image-fallback]");

    if (!fallback) {
        return;
    }

    // Prevent duplicate failure handling
    if (image.dataset.failed === "true") {
        return;
    }

    image.dataset.failed = "true";

    // Hide the failed image
    image.classList.add("hidden");

    // Display the fallback placeholder
    fallback.classList.remove("hidden");
    fallback.classList.add("flex");
}

/**
 * Capture image loading errors.
 * Image error events do not bubble normally.
 */
document.addEventListener(
    "error",
    (event) => {
        handlePostImageFailure(event.target);
    },
    true,
);

/**
 * Handle images that failed before JavaScript was initialized.
 */
function checkExistingPostImages() {
    document.querySelectorAll("img[data-post-image]").forEach((image) => {
        if (image.complete && image.naturalWidth === 0) {
            handlePostImageFailure(image);
        }
    });
}

if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", checkExistingPostImages, {
        once: true,
    });
} else {
    checkExistingPostImages();
}
