import { initSearch } from './search.js';

const activitiesPage =
    document.getElementById(
        'activities-page'
    );

if (activitiesPage) {

    const tableBody =
        document.getElementById(
            'activity-table-body'
        );

    const pagination =
        document.getElementById(
            'activity-pagination'
        );

    const statusButtons =
        document.querySelectorAll(
            '.activity-status-button'
        );

    const searchInput =
        document.getElementById(
            'activity-search'
        );

    const lotFilter =
        document.getElementById(
            'activity-lot'
        );

    const typeFilter =
        document.getElementById(
            'activity-type'
        );

    const dateFilter =
        document.getElementById(
            'activity-date'
        );

    const applyFilterButton =
        document.getElementById(
            'activity-apply-filter'
        );

    const clearButton =
        document.getElementById(
            'activity-clear-button'
        );

    const quickDateButtons =
        document.querySelectorAll(
            '.activity-date-filter'
        );

    let activeDateFilter = '';

const tableLoader =
    document.getElementById(
        'activity-table-loader'
    );

    const getActiveStatus = () => {
    return document
        .querySelector(
            '.activity-status-button.btn-secondary'
        )
        ?.dataset.status ?? 'Scheduled';
};


    let activeStatus = getActiveStatus();

const search = initSearch({
    tableBody,
    searchInput,
    pagination,

    loader: tableLoader,
    hideRowsWhileLoading: true,

    fields: {
        lot: lotFilter,
        activity_type: typeFilter,
        date: dateFilter
    },

    applyButton: applyFilterButton,
    clearButton,

    getParams: () => ({
        status: activeStatus,
        date_filter: activeDateFilter
    }),

    onClear: () => {

        activeDateFilter = '';

        quickDateButtons.forEach(
            button => {

                button.classList.remove(
                    'btn-success'
                );

                button.classList.add(
                    'btn-outline-success'
                );

            }
        );

    },

    onResults: data => {

        activeStatus =
            data.status;

        statusButtons.forEach(
            button => {

                const active =
                    button.dataset.status ===
                    data.status;

button.classList.toggle(
    'btn-secondary',
    active
);

button.classList.toggle(
    'btn-outline-secondary',
    !active
);

            }
        );

    },
});
    const loadActivities = (status = activeStatus, page = 1) => {
        activeStatus = status;
        return search.load({ status, page });
    };

    statusButtons.forEach(
        button => {

            button.addEventListener(
                'click',
                async () => {

                    try {

                        await loadActivities(
                            button.dataset.status,
                            1
                        );

                    } catch (error) {

                        console.error(
                            'FAILED TO LOAD ACTIVITIES:',
                            error
                        );

                    }

                }
            );

        }
    );


    activitiesPage.addEventListener(
        'click',
        async event => {

            const completeButton =
                event.target.closest(
                    '.activity-complete-button'
                );


            if (!completeButton) {
                return;
            }


            const activityId =
                completeButton.dataset.activityId;


            const activityTitle =
                completeButton.dataset.activityTitle;


            const result =
                await Swal.fire({
                    icon: 'question',
                    title: 'Complete Activity?',
                    text:
                        `Mark "${activityTitle}" as completed?`,
                    showCancelButton: true,
                    confirmButtonText:
                        'Complete',
                    cancelButtonText:
                        'Cancel',
                    confirmButtonColor:
                        '#198754',
                    cancelButtonColor:
                        '#6c757d',
                    reverseButtons: true
                });


            if (!result.isConfirmed) {
                return;
            }


            const response =
                await fetch(
                    `/activities/${activityId}/complete`,
                    {
                        method: 'PATCH',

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


            if (!response.ok) {

                Swal.fire({
                    icon: 'error',
                    title: 'Failed',
                    text:
                        'The activity could not be completed.'
                });

                return;
            }


            await loadActivities(
                activeStatus,
                1
            );

        }
    );


    quickDateButtons.forEach(
        button => {

            button.addEventListener(
                'click',
                () => {

                    activeDateFilter =
                        button.dataset.dateFilter;


                    if (dateFilter) {
                        dateFilter.value = '';
                    }


                    quickDateButtons.forEach(
                        item => {

                            const active =
                                item === button;

                            item.classList.toggle(
                                'btn-success',
                                active
                            );

                            item.classList.toggle(
                                'btn-outline-success',
                                !active
                            );

                        }
                    );

                }
            );

        }
    );


    dateFilter?.addEventListener(
        'change',
        () => {

            activeDateFilter = '';


            quickDateButtons.forEach(
                button => {

                    button.classList.remove(
                        'btn-success'
                    );

                    button.classList.add(
                        'btn-outline-success'
                    );

                }
            );

        }
    );


}
