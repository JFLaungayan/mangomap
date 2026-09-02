// =========================
// LOADER
// =========================

export const showLoader =
    loader => {

        loader?.classList.remove(
            'd-none'
        );

    };

export const hideLoader =
    loader => {

        loader?.classList.add(
            'd-none'
        );

    };


// =========================
// PAGE LOADER
// =========================

window.addEventListener(
    'load',
    () => {

        const pageLoader =
            document.getElementById(
                'page-loader'
            );

        hideLoader(
            pageLoader
        );

    }
);