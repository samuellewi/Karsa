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

/**
 * Shared post image lightbox.
 */
function initializePostLightbox() {
    const dialog = document.getElementById("post-image-lightbox");

    if (!dialog || dialog.dataset.initialized === "true") {
        return;
    }

    dialog.dataset.initialized = "true";

    const preview = document.getElementById("lightbox-image");
    const closeButton = document.getElementById("lightbox-close");
    const previousButton = document.getElementById("lightbox-prev");
    const nextButton = document.getElementById("lightbox-next");
    const counter = document.getElementById("lightbox-counter");
    const errorMessage = document.getElementById("lightbox-error");

    let images = [];
    let currentIndex = 0;
    let previousOverflow = "";
    let opener = null;

    // Display the selected image
    function displayImage() {
        const image = images[currentIndex];

        if (!image) {
            return;
        }

        errorMessage.classList.add("hidden");
        preview.classList.remove("hidden");

        preview.alt = image.alt;
        preview.src = image.currentSrc || image.src;

        counter.textContent = `${currentIndex + 1} / ${images.length}`;

        previousButton.classList.toggle("hidden", images.length <= 1);
        nextButton.classList.toggle("hidden", images.length <= 1);
    }

    // Navigate between images
    function navigateImage(direction) {
        if (images.length <= 1) {
            return;
        }

        currentIndex =
            (currentIndex + direction + images.length) % images.length;

        displayImage();
    }

    // Open lightbox using event delegation
    document.addEventListener("click", (event) => {
        const button = event.target.closest("[data-post-image-open]");

        if (!button) {
            return;
        }

        const gallery = button.closest("[data-post-gallery]");
        const selectedImage = button.querySelector("[data-post-image]");

        if (!gallery || !selectedImage) {
            return;
        }

        images = Array.from(
            gallery.querySelectorAll("[data-post-image]"),
        ).filter((image) => image.dataset.failed !== "true");

        currentIndex = images.indexOf(selectedImage);

        if (currentIndex === -1) {
            return;
        }

        opener = button;
        previousOverflow = document.body.style.overflow;

        displayImage();

        dialog.showModal();

        document.body.style.overflow = "hidden";
    });

    // Close lightbox
    closeButton.addEventListener("click", () => {
        dialog.close();
    });

    // Previous and next navigation
    previousButton.addEventListener("click", () => {
        navigateImage(-1);
    });

    nextButton.addEventListener("click", () => {
        navigateImage(1);
    });

    // Keyboard navigation
    dialog.addEventListener("keydown", (event) => {
        if (event.key === "ArrowLeft") {
            event.preventDefault();
            navigateImage(-1);
        }

        if (event.key === "ArrowRight") {
            event.preventDefault();
            navigateImage(1);
        }
    });

    // Close when clicking the empty background
    dialog.addEventListener("click", (event) => {
        if (
            event.target === dialog ||
            event.target === dialog.firstElementChild
        ) {
            dialog.close();
        }
    });

    // Handle unavailable preview images
    preview.addEventListener("error", () => {
        preview.classList.add("hidden");
        errorMessage.classList.remove("hidden");
    });

    // Restore page state when lightbox closes
    dialog.addEventListener("close", () => {
        document.body.style.overflow = previousOverflow;

        preview.removeAttribute("src");

        images = [];
        currentIndex = 0;

        opener?.focus();
        opener = null;
    });
}

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        initializePostLightbox,
    );
} else {
    initializePostLightbox();
}