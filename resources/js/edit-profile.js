window.openEditProfile = function () {
    const modal = document.getElementById("editProfileModal");

    if (!modal) return;

    modal.classList.remove("hidden");
    modal.classList.add("flex");
    document.body.style.overflow = "hidden";

    updateBioCounter();
};

window.closeEditProfile = function () {
    const modal = document.getElementById("editProfileModal");

    if (!modal) return;

    modal.classList.add("hidden");
    modal.classList.remove("flex");
    document.body.style.overflow = "";
};

window.closeEditProfileOnBackdrop = function (event) {
    if (event.target.id === "editProfileModal") {
        window.closeEditProfile();
    }
};