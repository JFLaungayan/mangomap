document.addEventListener('submit', function (event) {

    if (!event.target.classList.contains('reset-password-form')) {
        return;
    }
    event.preventDefault();
    const form = event.target;
    const email = form.dataset.email;

    Swal.fire({
    icon: 'warning',

    title: 'Reset Password?',

    html: `
        <p>You are about to reset the password for:</p>

        <div class="text-muted mt-1 fw-bold">
            ${email}
        </div>
    `,

    showCancelButton: true,

    confirmButtonText: 'Reset Password',
    cancelButtonText: 'Cancel',

    confirmButtonColor: '#e0391c',
    cancelButtonColor: '#6c757d',

    reverseButtons: true,

    preConfirm: () => {

    const confirmButton = Swal.getConfirmButton();
    const cancelButton = Swal.getCancelButton();

    confirmButton.innerHTML = `
        <span class="spinner-border spinner-border-sm me-2"></span>
        Resetting...
    `;

    confirmButton.disabled = true;

    cancelButton.style.display = 'none';

    return fetch(form.action, {

        method: 'POST',

        headers: {
            'X-CSRF-TOKEN': document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute('content'),

            'X-Requested-With': 'XMLHttpRequest',

            'Accept': 'application/json'
        },

        body: new FormData(form)

    })
    .then(response => {

        if (!response.ok) {
            throw new Error('Request failed');
        }

        return response.json();

    })
    .catch(error => {

        Swal.showValidationMessage(
            'The password could not be reset.'
        );

        throw error;

    });

}

}).then(result => {

    if (result.isConfirmed && result.value) {

        const data = result.value;

        // Your existing temporary password modal goes here

        Swal.fire({
            icon: 'warning',
            title: 'Temporary Password',

            html: `
                <p class="mb-3">
                    A new temporary password has been generated for:
                </p>

                <div class="text-muted mb-3 fw-bold">
                    ${data.email}
                </div>

                <div
                    id="temporary-password"
                    class="border rounded p-3 bg-light fw-bold"
                    style="
                        font-family: monospace;
                        font-size: 1.1rem;
                    "
                ></div>
            `,

            showDenyButton: true,
            denyButtonText: 'Copy',
            denyButtonColor: '#0d6efd',

            showConfirmButton: true,
            confirmButtonText: 'Done',
            confirmButtonColor: '#198754',

            showClass: {
                popup: ''
            },

            hideClass: {
                popup: ''
            },

            didOpen: () => {

                document.getElementById(
                    'temporary-password'
                ).textContent = data.password;

                const copyButton = Swal.getDenyButton();

                copyButton.addEventListener('click', async () => {

                    await navigator.clipboard.writeText(
                        data.password
                    );

                    copyButton.textContent = 'Copied!';

                });

            }

        });

    }

});
});

document.addEventListener(
    'DOMContentLoaded',
    function () {

        if (window.successMessage) {

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'success',

                title:
                    window.successMessage,

                background: '#0E5C17',
                color: '#FFFFFF',

                showConfirmButton: false,

                timer: 3000,
                timerProgressBar: true,

                showClass: {
                    popup: ''
                },

                hideClass: {
                    popup: ''
                }
            });

            return;
        }

        if (window.errorMessage) {

            Swal.fire({
                toast: true,
                position: 'top-end',
                icon: 'error',

                title:
                    window.errorMessage,

                showConfirmButton: false,

                timer: 4000,
                timerProgressBar: true,

                showClass: {
                    popup: ''
                },

                hideClass: {
                    popup: ''
                }
            });

        }

    }
);

document.addEventListener('submit', function (event) {

    if (!event.target.classList.contains('delete-form')) {
        return;
    }

    event.preventDefault();

    const form = event.target;
    const email = form.dataset.email;

    Swal.fire({

    icon: 'warning',

    title: 'Delete User?',

    html: `
        <div>
            You are about to delete: <b>${email}</b>
        </div>

        <p class="mt-3 mb-0 text-danger fw-bold">
            This action cannot be undone.
        </p>
    `,

    showCancelButton: true,

    confirmButtonText: 'Delete User',
    cancelButtonText: 'Cancel',

    confirmButtonColor: '#dc3545',
    cancelButtonColor: '#6c757d',

    reverseButtons: true,

    preConfirm: () => {

        const confirmButton = Swal.getConfirmButton();
        const cancelButton = Swal.getCancelButton();

        confirmButton.innerHTML = `
            <span class="spinner-border spinner-border-sm me-2"></span>
            Deleting...
        `;

        cancelButton.style.display = 'none';

        return fetch(form.action, {

            method: 'POST',

            headers: {
                'X-CSRF-TOKEN': document
                    .querySelector('meta[name="csrf-token"]')
                    .getAttribute('content'),

                'X-Requested-With': 'XMLHttpRequest',

                'Accept': 'application/json'
            },

            body: new FormData(form)

        })
        .then(response => {

            if (!response.ok) {
                throw new Error('Request failed');
            }

            return response.json();

        })
        .catch(error => {

            Swal.showValidationMessage(
                'The user could not be deleted.'
            );

            throw error;

        });

    }

}).then(result => {

    if (result.isConfirmed && result.value) {

        const row = form.closest('tr');

        row.remove();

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

            showClass: {
                popup: ''
            },

            hideClass: {
                popup: ''
            }
        });

    }

});

});

window.showErrorNotification = function (
    message
) {

    Swal.fire({
        toast: true,
        position: 'top-end',

        icon: 'error',

        title: message,

        showConfirmButton: false,

        timer: 4000,
        timerProgressBar: true,

        showClass: {
            popup: ''
        },

        hideClass: {
            popup: ''
        }
    });

};