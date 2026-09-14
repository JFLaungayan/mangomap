import { initSearch } from './search.js';

initSearch({
    tableBody: document.getElementById('user-table-body'),
    searchInput: document.getElementById('user-search'),
    fields: {
        role: document.getElementById('user-role'),
        status: document.getElementById('user-status'),
    },
    applyButton: document.getElementById('user-apply-filter'),
    clearButton: document.getElementById('user-clear-button'),
    loader: document.getElementById('user-table-loader'),
    hideRowsWhileLoading: true,
    pagination: document.getElementById('user-pagination'),
});

// =========================
// CREATE USER PAGE
// =========================

const createUserForm =
    document.getElementById(
        'createUserForm'
    );

const createButton =
    document.getElementById(
        'createButton'
    );

const createButtonText =
    document.getElementById(
        'createButtonText'
    );

const createSpinner =
    document.getElementById(
        'createSpinner'
    );

const password =
    document.getElementById(
        'password'
    );

const togglePassword =
    document.getElementById(
        'togglePassword'
    );


if (
    createUserForm &&
    createButton &&
    createButtonText &&
    createSpinner
) {

    // =========================
    // PASSWORD TOGGLE
    // =========================

    if (
        password &&
        togglePassword
    ) {

        togglePassword.addEventListener(
            'click',
            () => {

                if (
                    password.type ===
                    'password'
                ) {

                    password.type =
                        'text';

                    togglePassword.textContent =
                        'Hide';

                } else {

                    password.type =
                        'password';

                    togglePassword.textContent =
                        'Show';

                }

            }
        );

    }


    // =========================
    // CREATE USER LOADING
    // =========================

    createUserForm.addEventListener(
        'submit',
        () => {

            createButton.disabled =
                true;

            createButtonText.textContent =
                'Creating...';

            createSpinner.classList.remove(
                'd-none'
            );

        }
    );

}
