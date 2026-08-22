document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('createUserForm');
    const createButton = document.getElementById('createButton');
    const createButtonText = document.getElementById('createButtonText');
    const createSpinner = document.getElementById('createSpinner');

    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');


    // Show / Hide Password
    togglePassword.addEventListener('click', function () {

        if (password.type === 'password') {
            password.type = 'text';
            togglePassword.textContent = 'Hide';
        } else {
            password.type = 'password';
            togglePassword.textContent = 'Show';
        }

    });


    // Create User Loading State
    form.addEventListener('submit', function () {

        createButton.disabled = true;

        createButtonText.textContent = 'Creating...';

        createSpinner.classList.remove('d-none');

    });

});