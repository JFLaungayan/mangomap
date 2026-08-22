document.addEventListener('DOMContentLoaded', function () {

    const darkModeToggle = document.getElementById('darkModeToggle');

    // Load saved preference
    if (localStorage.getItem('darkMode') === 'true') {
        document.documentElement.classList.add('dark-mode');

        if (darkModeToggle) {
            darkModeToggle.checked = true;
        }
    }

    // Toggle dark mode immediately
    if (darkModeToggle) {

        darkModeToggle.addEventListener('change', function () {

            document.documentElement.classList.toggle(
                'dark-mode',
                this.checked
            );

            localStorage.setItem(
                'darkMode',
                this.checked
            );

        });

    }

});