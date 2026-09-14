export const setButtonLoading = (
    button,
    loading,
    loadingText = 'Loading...'
) => {

    if (!button) {
        return;
    }

    if (loading) {

        button.dataset.originalHtml =
            button.innerHTML;

        button.disabled =
            true;

        button.innerHTML = `
            <span
                class="spinner-border spinner-border-sm me-2"
                aria-hidden="true"
            ></span>

            ${loadingText}
        `;

        return;
    }

    button.disabled =
        false;

    if (
        button.dataset.originalHtml
    ) {

        button.innerHTML =
            button.dataset.originalHtml;

        delete button.dataset.originalHtml;
    }

};