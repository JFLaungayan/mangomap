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


    const getActiveStatus = () => {
        return document
            .querySelector(
                '.activity-status-button.btn-success'
            )
            ?.dataset.status ?? 'Scheduled';
    };


    const loadActivities =
        async (
            status = getActiveStatus(),
            page = 1
        ) => {

            const params =
                new URLSearchParams();

            params.set(
                'status',
                status
            );

            params.set(
                'page',
                page
            );

            const search =
                searchInput?.value.trim();

            if (search) {
                params.set(
                    'search',
                    search
                );
            }

            const response =
                await fetch(
                    `${tableBody.dataset.url}?${params.toString()}`,
                    {
                        headers: {
                            'Accept':
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        }
                    }
                );

            if (!response.ok) {
                throw new Error(
                    'Failed to load activities.'
                );
            }

            const data =
                await response.json();

            tableBody.innerHTML =
                data.html;

            pagination.innerHTML =
                data.pagination;

            statusButtons.forEach(
                button => {

                    const isActive =
                        button.dataset.status ===
                        data.status;

                    button.classList.toggle(
                        'btn-success',
                        isActive
                    );

                    button.classList.toggle(
                        'btn-outline-success',
                        !isActive
                    );

                }
            );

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

            const paginationButton =
                event.target.closest(
                    '.table-pagination-button'
                );

            if (paginationButton) {

                try {

                    await loadActivities(
                        getActiveStatus(),
                        paginationButton.dataset.page
                    );

                } catch (error) {

                    console.error(
                        'FAILED TO LOAD ACTIVITIES:',
                        error
                    );

                }

                return;
            }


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
                getActiveStatus(),
                1
            );

        }
    );

}   