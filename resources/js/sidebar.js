const sidebar = document.getElementById('sidebar');

sidebar.addEventListener('pointerenter', function () {
    sidebar.classList.add('expanded');
});

sidebar.addEventListener('pointerleave', function () {
    if (!sidebar.contains(document.activeElement)) {
        sidebar.classList.remove('expanded');
    }
});

sidebar.addEventListener('focusin', function () {
    sidebar.classList.add('expanded');
});

sidebar.addEventListener('focusout', function (event) {
    if (!sidebar.contains(event.relatedTarget) && !sidebar.matches(':hover')) {
        sidebar.classList.remove('expanded');
    }
});