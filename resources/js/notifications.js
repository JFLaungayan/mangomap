document.addEventListener('DOMContentLoaded', () => {
    // Keep dismiss behavior global so alerts rendered by any page or partial
    // can be closed, including content inserted after page load.
    document.addEventListener('click', event => {
        const closeButton = event.target.closest('.alert-close, .login-alert-close');
        if (closeButton) {
            closeButton.closest('.alert, .login-alert')?.remove();
        }
    });

    if (window.successMessage) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: window.successMessage,
            background: '#0E5C17',
            color: '#FFFFFF',
            showConfirmButton: false,
            showCloseButton: true,
            timer: 3000,
            timerProgressBar: true,
            showClass: { popup: '' },
            hideClass: { popup: '' },
        });
        return;
    }

    if (window.errorMessage) {
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'error',
            title: window.errorMessage,
            showConfirmButton: false,
            showCloseButton: true,
            timer: 4000,
            timerProgressBar: true,
            showClass: { popup: '' },
            hideClass: { popup: '' },
        });
    }
});

window.showErrorNotification = message => {
    Swal.fire({
        toast: true,
        position: 'top-end',
        icon: 'error',
        title: message,
        showConfirmButton: false,
        showCloseButton: true,
        timer: 4000,
        timerProgressBar: true,
        showClass: { popup: '' },
        hideClass: { popup: '' },
    });
};
