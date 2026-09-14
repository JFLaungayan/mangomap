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


// Full-page recovery lives in public/js/page-loader.js, loaded independently
// so a failed application import cannot leave the page blocked.
