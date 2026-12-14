document.addEventListener('DOMContentLoaded', function () {
    const dropdown = document.getElementById('profileDropdown');

    if (!dropdown) return;

    // Close dropdown when clicking outside
    document.addEventListener('click', function (event) {
        if (!dropdown.contains(event.target)) {
            dropdown.removeAttribute('open');
        }
    });

    // Close dropdown when pressing Escape
    document.addEventListener('keydown', function (event) {
        if (event.key === 'Escape') {
            dropdown.removeAttribute('open');
        }
    });
});
