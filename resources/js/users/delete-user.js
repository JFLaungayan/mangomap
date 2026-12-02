import { deleteUser } from './api.js';

document.addEventListener('submit', async event => {
    const form = event.target;
    if (!form.classList.contains('delete-form')) return;
    event.preventDefault();

    const result = await Swal.fire({
        icon: 'warning',
        title: 'Delete User?',
        html: `<div>You are about to delete: <b>${form.dataset.email}</b></div><p class="mt-3 mb-0 text-danger fw-bold">This action cannot be undone.</p>`,
        showCancelButton: true,
        confirmButtonText: 'Delete User',
        cancelButtonText: 'Cancel',
        confirmButtonColor: '#dc3545',
        reverseButtons: true,
        preConfirm: async () => {
            try {
                return await deleteUser(form);
            } catch {
                Swal.showValidationMessage('The user could not be deleted.');
                return false;
            }
        },
    });

    if (!result.isConfirmed || !result.value) return;
    form.closest('tr')?.remove();
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'success',
        title: result.value.message,
        background: '#0E5C17',
        color: '#FFFFFF',
        showConfirmButton: false,
        timer: 3000,
        timerProgressBar: true,
        showClass: { popup: '' },
        hideClass: { popup: '' },
    });
});
