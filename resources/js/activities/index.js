import { initSearch } from '../components/search.js';
import { setupActivityActions } from './actions.js';
import { setupDatePickers } from '../components/date-picker.js';

setupDatePickers();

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

    let activeDateFilter = new URLSearchParams(window.location.search).get('date_filter') ?? '';

    quickDateButtons.forEach(button => {
        const active = button.dataset.dateFilter === activeDateFilter;
        button.classList.toggle('btn-success', active);
        button.classList.toggle('btn-outline-success', !active);
    });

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
        date_filter: activeDateFilter,
        month: document.getElementById('activity-calendar')?.dataset.month,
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

        const calendarContent = document.getElementById('activity-calendar-content');
        if (calendarContent && data.calendar) {
            calendarContent.outerHTML = data.calendar;

            const calendarParams = {
                status: data.status,
                search: searchInput?.value.trim(),
                lot: lotFilter?.value,
                activity_type: typeFilter?.value,
                date: dateFilter?.value,
                date_filter: activeDateFilter,
            };

            document.querySelectorAll('.activity-calendar-nav-button').forEach(link => {
                const url = new URL(link.href);
                Object.entries(calendarParams).forEach(([name, value]) => {
                    if (value) url.searchParams.set(name, value);
                    else url.searchParams.delete(name);
                });
                link.href = url.toString();
            });
        }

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

    window.setInterval(() => {
        if (document.visibilityState === 'visible') search.refresh();
    }, 30_000);

    statusButtons.forEach(
        button => {

            button.addEventListener(
                'click',
                async event => {
                    event.preventDefault();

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


    setupActivityActions({
        container: activitiesPage,
        getStatus: () => activeStatus,
        reload: loadActivities,
    });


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
