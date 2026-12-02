import { resetUserPassword } from './api.js';

document.addEventListener('submit', async event => {
    const form = event.target;
    if (!form.classList.contains('reset-password-form')) return;
    event.preventDefault();

    const result = await Swal.fire({
        icon: 'warning',
        title: 'Reset Password?',
        text: `You are about to reset the password for ${form.dataset.email}.`,
        showCancelButton: true,
        confirmButtonText: 'Reset Password',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#e0391c',
        reverseButtons: true,
        preConfirm: async () => {
            try {
                return await resetUserPassword(form);
            } catch {
                Swal.showValidationMessage('The password could not be reset.');
                return false;
            }
        },
    });

    if (!result.isConfirmed || !result.value) return;

    const data = result.value;
    await Swal.fire({
        icon: 'warning',
        title: 'Temporary Password',
        html: `<p class="mb-3">A new temporary password has been generated for:</p><div class="text-muted mb-3 fw-bold">${data.email}</div><div id="temporary-password" class="border rounded p-3 bg-light fw-bold" style="font-family: monospace; font-size: 1.1rem;"></div>`,
        showDenyButton: true,
        denyButtonText: 'Copy',
        denyButtonColor: '#0d6efd',
        confirmButtonText: 'Done',
        confirmButtonColor: '#198754',
        didOpen: () => {
            document.getElementById('temporary-password').textContent = data.password;
            Swal.getDenyButton()?.addEventListener('click', async () => {
                await navigator.clipboard.writeText(data.password);
                Swal.getDenyButton().textContent = 'Copied!';
            });
        },
    });
});
