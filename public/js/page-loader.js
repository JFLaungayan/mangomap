// Load independently of the application bundle so map errors cannot block recovery.
(() => {
    const loader = document.getElementById('page-loader');
    const dismissButton = document.getElementById('page-loader-dismiss');
    const retryButton = document.getElementById('page-loader-retry');

    if (!loader) {
        return;
    }

    let ready = false;
    let dismissed = false;

    const showError = () => {
        if (!ready && !dismissed) {
            loader.classList.remove('is-loading');
            loader.classList.add('is-error');
        }
    };

    const cleanup = () => {
        clearTimeout(timeout);
        window.removeEventListener('mangomap:ready', onReady);
        window.removeEventListener('error', onFailure, true);
        window.removeEventListener('unhandledrejection', onFailure);
        dismissButton?.removeEventListener('click', dismiss);
        retryButton?.removeEventListener('click', retry);
    };

    const dismiss = () => {
        dismissed = true;
        loader.classList.remove('is-loading');
        loader.classList.remove('is-error');
        cleanup();
    };

    const retry = () => window.location.reload();

    const onReady = () => {
        ready = true;
        dismiss();
    };

    const onFailure = () => {
        if (!ready) {
            showError();
        }
    };
    const timeout = setTimeout(showError, 15000);

    window.addEventListener('mangomap:ready', onReady, { once: true });
    window.addEventListener('error', onFailure, true);
    window.addEventListener('unhandledrejection', onFailure);
    dismissButton?.addEventListener('click', dismiss);
    retryButton?.addEventListener('click', retry);
    loader.classList.add('is-loading');
})();
