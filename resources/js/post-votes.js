function initializePostVotes() {
    const csrfToken = document.querySelector(
        'meta[name="csrf-token"]'
    )?.content;

    const containers = document.querySelectorAll(
        "[data-post-votes]"
    );

    containers.forEach((container) => {
        if (container.dataset.initialized === "true") {
            return;
        }

        const buttons = container.querySelectorAll(
            "[data-vote-value]"
        );

        const scoreDisplay = container.querySelector(
            "[data-vote-score-display]"
        );

        const feedback = container.querySelector(
            "[data-vote-feedback]"
        );

        if (!scoreDisplay || !feedback || !buttons.length) {
            return;
        }

        container.dataset.initialized = "true";

        const voteUrl = container.dataset.voteUrl;
        const loginUrl = container.dataset.loginUrl;

        const isAuthenticated =
            container.dataset.authenticated === "true";

        let currentVote = Number(
            container.dataset.userVote ?? 0
        );

        let currentScore = Number(
            container.dataset.voteScore ?? 0
        );

        let isPending = false;

        // Update voting appearance
        function renderVote(vote, score) {
            currentVote = vote;
            currentScore = score;

            container.dataset.userVote = String(vote);
            container.dataset.voteScore = String(score);

            scoreDisplay.textContent = String(score);

            scoreDisplay.classList.remove(
                "text-gray-700",
                "text-orange-600",
                "text-blue-600"
            );

            scoreDisplay.classList.add(
                vote === 1
                    ? "text-orange-600"
                    : vote === -1
                        ? "text-blue-600"
                        : "text-gray-700"
            );

            buttons.forEach((button) => {
                const value = Number(
                    button.dataset.voteValue
                );

                const isActive = value === vote;

                button.classList.remove(
                    "text-gray-500",
                    "text-orange-600",
                    "text-blue-600"
                );

                button.classList.add(
                    isActive
                        ? value === 1
                            ? "text-orange-600"
                            : "text-blue-600"
                        : "text-gray-500"
                );

                button.setAttribute(
                    "aria-pressed",
                    String(isActive)
                );
            });
        }

        // Prevent overlapping vote requests
        function setPending(pending) {
            isPending = pending;

            container.setAttribute(
                "aria-busy",
                String(pending)
            );

            buttons.forEach((button) => {
                button.disabled = pending;
            });
        }

        // Display voting feedback
        function showFeedback(message = "") {
            feedback.textContent = message;

            feedback.classList.toggle(
                "hidden",
                !message
            );
        }

        buttons.forEach((button) => {
            button.addEventListener("click", async () => {
                // Redirect guests to login
                if (!isAuthenticated) {
                    window.location.assign(loginUrl);
                    return;
                }

                if (isPending) {
                    return;
                }

                if (!csrfToken || !voteUrl) {
                    showFeedback("Please refresh the page.");
                    return;
                }

                const clickedVote = Number(
                    button.dataset.voteValue
                );

                // Clicking an active vote removes it
                const nextVote =
                    currentVote === clickedVote
                        ? 0
                        : clickedVote;

                const previousVote = currentVote;
                const previousScore = currentScore;

                const optimisticScore =
                    currentScore + nextVote - currentVote;

                showFeedback();
                setPending(true);

                // Update UI immediately
                renderVote(nextVote, optimisticScore);

                try {
                    const response = await fetch(voteUrl, {
                        method: "POST",

                        credentials: "same-origin",

                        headers: {
                            "Content-Type": "application/json",
                            "Accept": "application/json",
                            "X-CSRF-TOKEN": csrfToken,
                        },

                        body: JSON.stringify({
                            vote: nextVote,
                        }),
                    });

                    if (!response.ok) {
                        const error = new Error("Voting failed");

                        error.status = response.status;

                        throw error;
                    }

                    const data = await response.json();

                    if (
                        ![-1, 0, 1].includes(data.user_vote) ||
                        !Number.isInteger(data.vote_score)
                    ) {
                        throw new Error("Invalid voting response");
                    }

                    // Synchronize with the database result
                    renderVote(
                        data.user_vote,
                        data.vote_score
                    );

                } catch (error) {
                    // Restore previous UI state
                    renderVote(
                        previousVote,
                        previousScore
                    );

                    switch (error.status) {
                        case 401:
                            window.location.assign(loginUrl);
                            break;

                        case 403:
                            showFeedback("Access denied.");
                            break;

                        case 404:
                            showFeedback("Post unavailable.");
                            break;

                        case 419:
                            showFeedback("Please refresh the page.");
                            break;

                        case 429:
                            showFeedback("Too many requests.");
                            break;

                        default:
                            showFeedback("Unable to confirm vote. Try again or refresh.");
                    }

                } finally {
                    setPending(false);
                }
            });
        });

        renderVote(currentVote, currentScore);
    });
}

if (document.readyState === "loading") {
    document.addEventListener(
        "DOMContentLoaded",
        initializePostVotes
    );
} else {
    initializePostVotes();
}