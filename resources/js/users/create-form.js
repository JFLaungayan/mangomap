export const setupCreateUserForm = () => {
    const form = document.getElementById('createUserForm');
    const button = document.getElementById('createButton');
    const buttonText = document.getElementById('createButtonText');
    const spinner = document.getElementById('createSpinner');
    const password = document.getElementById('password');
    const togglePassword = document.getElementById('togglePassword');

    if (password && togglePassword) {
        togglePassword.addEventListener('click', () => {
            const showing = password.type === 'password';
            password.type = showing ? 'text' : 'password';
            togglePassword.textContent = showing ? 'Hide' : 'Show';
        });
    }

    if (!form || !button || !buttonText || !spinner) return;

    form.addEventListener('submit', () => {
        button.disabled = true;
        buttonText.textContent = 'Creating...';
        spinner.classList.remove('d-none');
    });
};
