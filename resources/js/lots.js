import { initSearch } from './search.js';

const lotsPage = document.getElementById('lots-page');

if (lotsPage) {
    const tableBody = document.getElementById('lot-table-body');
    const search = initSearch({
        tableBody,
        searchInput: document.getElementById('lot-search'),
        fields: {
            status: document.getElementById('lot-status'),
            sort: document.getElementById('lot-sort'),
        },
        applyButton: document.getElementById('lot-apply-filter'),
        clearButton: document.getElementById('lot-clear-button'),
        loader: document.getElementById('lot-table-loader'),
        hideRowsWhileLoading: true,
        pagination: document.getElementById('lot-pagination'),
    });
    const loadLots = () => search.load();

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