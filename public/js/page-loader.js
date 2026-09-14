// Load independently of the application bundle so map errors cannot block recovery.
(() => {
    const loader = document.getElementById('page-loader');
    const dismissButton = document.getElementById('page-loader-dismiss');

    if (!loader || !dismissButton || document.readyState !== 'loading') {
        return;
    }

    const dismiss = () => {
        loader.classList.remove('is-loading');
        clearTimeout(timeout);
        document.removeEventListener('DOMContentLoaded', dismiss);
        dismissButton.removeEventListener('click', dismiss);
    };
    const timeout = setTimeout(dismiss, 8000);

    dismissButton.addEventListener('click', dismiss);
    document.addEventListener('DOMContentLoaded', dismiss, { once: true });
    loader.classList.add('is-loading');
})();
