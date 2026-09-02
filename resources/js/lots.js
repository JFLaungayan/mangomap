import {
    showLoader,
    hideLoader
} from './page-loader';

const lotsPage =
    document.getElementById(
        'lots-page'
    );

if (lotsPage) {

    const searchInput =
        document.getElementById(
            'lot-search'
        );

    const statusFilter =
        document.getElementById(
            'lot-status'
        );

    const sortFilter =
        document.getElementById(
            'lot-sort'
        );

    const clearButton =
        document.getElementById(
            'lot-clear-button'
        );

    const tableBody =
        document.getElementById(
            'lot-table-body'
        );

    const tableLoader =
        document.getElementById(
            'lot-table-loader'
        );

    const searchUrl =
        tableBody.dataset.url;

    let searchTimer = null;
    let currentRequest = null;


    // =========================
    // LOAD LOTS
    // =========================

    const loadLots = async () => {

        if (currentRequest) {
            currentRequest.abort();
        }

        const request =
            new AbortController();

        currentRequest =
            request;

        const params =
            new URLSearchParams();

        const search =
            searchInput.value.trim();

        const status =
            statusFilter.value;

        const sort =
            sortFilter.value;

        if (search) {
            params.set(
                'search',
                search
            );
        }

        if (status) {
            params.set(
                'status',
                status
            );
        }

        if (sort) {
            params.set(
                'sort',
                sort
            );
        }

        tableBody.classList.add(
            'd-none'
        );

        showLoader(
            tableLoader
        );

        try {

            const response =
                await fetch(
                    `${searchUrl}?${params.toString()}`,
                    {
                        headers: {
                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        },

                        signal:
                            request.signal
                    }
                );

            if (!response.ok) {
                throw new Error(
                    'Unable to load lots.'
                );
            }

            const result =
                await response.json();

            tableBody.innerHTML =
                result.html;

        } catch (error) {

            if (
                error.name ===
                'AbortError'
            ) {
                return;
            }

            console.error(
                'LOT SEARCH FAILED:',
                error
            );

        } finally {

            if (
                currentRequest !==
                request
            ) {
                return;
            }

            hideLoader(
                tableLoader
            );

            tableBody.classList.remove(
                'd-none'
            );

            currentRequest =
                null;

        }

    };


    // =========================
    // SEARCH
    // =========================

    searchInput.addEventListener(
        'input',
        () => {

            clearTimeout(
                searchTimer
            );

            searchTimer =
                setTimeout(
                    loadLots,
                    300
                );

        }
    );


    // =========================
    // STATUS FILTER
    // =========================

    statusFilter.addEventListener(
        'change',
        loadLots
    );


    // =========================
    // ORDER
    // =========================

    sortFilter.addEventListener(
        'change',
        loadLots
    );


    // =========================
    // CLEAR
    // =========================

    clearButton.addEventListener(
        'click',
        () => {

            searchInput.value =
                '';

            statusFilter.value =
                '';

            sortFilter.value =
                '';

            loadLots();

        }
    );


    // =========================
    // DELETE LOT
    // =========================

    tableBody.addEventListener(
        'click',
        async event => {

            const deleteButton =
                event.target.closest(
                    '.lot-delete-button'
                );

            if (!deleteButton) {
                return;
            }

            const lotId =
                deleteButton.dataset.id;

            const lotTag =
                deleteButton.dataset.tag;

            const result =
                await Swal.fire({
                    icon:
                        'warning',

                    title:
                        'Delete Lot?',

                    html: `
                        <div>
                            You are about to delete:
                            <b>${lotTag}</b>
                        </div>

                        <p class="mt-3 mb-0 text-danger fw-bold">
                            This action cannot be undone.
                        </p>
                    `,

                    showCancelButton:
                        true,

                    confirmButtonText:
                        'Delete Lot',

                    cancelButtonText:
                        'Cancel',

                    confirmButtonColor:
                        '#dc3545',

                    cancelButtonColor:
                        '#6c757d',

                    reverseButtons:
                        true,

                    preConfirm:
                        async () => {

                            const response =
                                await fetch(
                                    `/map/lots/${lotId}`,
                                    {
                                        method:
                                            'DELETE',

                                        headers: {
                                            'X-CSRF-TOKEN':
                                                document
                                                    .querySelector(
                                                        'meta[name="csrf-token"]'
                                                    )
                                                    .getAttribute(
                                                        'content'
                                                    ),

                                            'Accept':
                                                'application/json',

                                            'X-Requested-With':
                                                'XMLHttpRequest'
                                        }
                                    }
                                );

                            if (
                                !response.ok
                            ) {

                                Swal.showValidationMessage(
                                    'The lot could not be deleted.'
                                );

                                return false;
                            }

                            return response.json();

                        }
                });

            if (!result.isConfirmed) {
                return;
            }

            await loadLots();

            Swal.fire({
                toast:
                    true,

                position:
                    'top-end',

                icon:
                    'success',

                title:
                    result.value.message ??
                    'Lot deleted successfully.',

                background:
                    '#0E5C17',

                color:
                    '#FFFFFF',

                showConfirmButton:
                    false,

                timer:
                    3000,

                timerProgressBar:
                    true,

                showClass: {
                    popup: ''
                },

                hideClass: {
                    popup: ''
                }
            });

        }
    );

}