// =========================
// Dashboard
// =========================

const dashboard =
    document.getElementById('dashboard-page');

if (dashboard) {

    const dataUrl =
        dashboard.dataset.url;

    const upcomingFilter =
        document.getElementById(
            'upcoming-activities-filter'
        );

    const recentFilter =
        document.getElementById(
            'recent-activities-filter'
        );

    const statisticsFilter =
        document.getElementById(
            'activity-statistics-filter'
        );


    // =========================
    // ELEMENTS
    // =========================

    const totalLots =
        document.getElementById(
            'dashboard-total-lots'
        );

    const activeLots =
        document.getElementById(
            'dashboard-active-lots'
        );

    const scheduledActivities =
        document.getElementById(
            'dashboard-scheduled'
        );

    const completedActivities =
        document.getElementById(
            'dashboard-completed'
        );

    const upcomingBody =
        document.getElementById(
            'dashboard-upcoming-body'
        );

    const recentList =
        document.getElementById(
            'dashboard-recent-list'
        );

    const statisticsTotal =
        document.getElementById(
            'dashboard-statistics-total'
        );

    const statisticsScheduled =
        document.getElementById(
            'dashboard-statistics-scheduled'
        );

    const statisticsCompleted =
        document.getElementById(
            'dashboard-statistics-completed'
        );

    const statisticsCancelled =
        document.getElementById(
            'dashboard-statistics-cancelled'
        );

    const pieChart =
        document.querySelector(
            '.dashboard-pie-chart'
        );


    // =========================
    // LOAD DASHBOARD
    // =========================

    const loadDashboard = async () => {

        const params =
            new URLSearchParams({
                upcoming_period:
                    upcomingFilter.value,

                recent_period:
                    recentFilter.value,

                statistics_period:
                    statisticsFilter.value,
            });


        try {

            const response =
                await fetch(
                    `${dataUrl}?${params.toString()}`,
                    {
                        headers: {
                            Accept:
                                'application/json',
                        },

                        credentials:
                            'same-origin',

                        cache:
                            'no-store',
                    }
                );


            if (!response.ok) {
                throw new Error(
                    'Failed to load dashboard data.'
                );
            }


            const data =
                await response.json();


            updateSummary(
                data.summary
            );

            updateUpcomingActivities(
                data.upcoming
            );

            updateRecentActivities(
                data.recent
            );

            updateStatistics(
                data.statistics
            );


        } catch (error) {

            console.error(
                'Dashboard loading failed:',
                error
            );

        }

    };


    // =========================
    // SUMMARY
    // =========================

    const updateSummary =
        summary => {

            totalLots.textContent =
                summary.total_lots;

            activeLots.textContent =
                summary.active_lots;

            scheduledActivities.textContent =
                summary.scheduled_activities;

            completedActivities.textContent =
                summary.completed_activities;
        };


    // =========================
    // UPCOMING
    // =========================

    const updateUpcomingActivities =
        activities => {

            if (!activities.length) {

                upcomingBody.innerHTML = `
                    <tr>
                        <td
                            colspan="5"
                            class="dashboard-empty"
                        >
                            No upcoming activities
                            for this period.
                        </td>
                    </tr>
                `;

                return;
            }


            upcomingBody.innerHTML =
                activities.map(activity => `

                    <tr>

                        <td>
                            ${escapeHtml(
                                activity.activity
                            )}
                        </td>

                        <td>
                            ${escapeHtml(
                                activity.lot
                            )}
                        </td>

                        <td>
                            ${escapeHtml(
                                activity.date
                            )}
                        </td>

                        <td>
                            ${escapeHtml(activity.time)}
                        </td>

                        <td>
                            ${escapeHtml(activity.assigned_to)}
                        </td>

                    </tr>

                `).join('');
        };


    // =========================
    // RECENT
    // =========================

    const updateRecentActivities =
        activities => {

            if (!activities.length) {

                recentList.innerHTML = `
                    <div class="dashboard-empty">
                        No recent activities
                        for this period.
                    </div>
                `;

                return;
            }


            recentList.innerHTML =
                activities.map(activity => {

                    const completed =
                        activity.status ===
                        'Completed';

                    return `

                        <div
                            class="dashboard-activity-item"
                        >

                            <div
                                class="
                                    dashboard-activity-icon
                                    ${completed
                                        ? 'completed'
                                        : 'cancelled'}
                                "
                            >

                                <span class="material-icons">
                                    ${completed
                                        ? 'check'
                                        : 'close'}
                                </span>

                            </div>


                            <div
                                class="dashboard-activity-info"
                            >

                                <strong>
                                    ${escapeHtml(
                                        activity.activity
                                    )}
                                </strong>

                                <span>
                                    Lot
                                    ${escapeHtml(
                                        activity.lot
                                    )}
                                    ·
                                    ${escapeHtml(
                                        activity.date
                                    )}
                                </span>

                            </div>


                            <span
                                class="
                                    dashboard-activity-status
                                    ${completed
                                        ? 'completed'
                                        : 'cancelled'}
                                "
                            >
                                ${escapeHtml(
                                    activity.status
                                )}
                            </span>

                        </div>

                    `;
                }).join('');
        };


    // =========================
    // STATISTICS
    // =========================

    const updateStatistics =
        statistics => {

            const total =
                statistics.scheduled +
                statistics.completed +
                statistics.cancelled;


            statisticsTotal.textContent =
                total;

            statisticsScheduled.textContent =
                statistics.scheduled;

            statisticsCompleted.textContent =
                statistics.completed;

            statisticsCancelled.textContent =
                statistics.cancelled;


            if (!total) {

                pieChart.style.background =
                    '#e5e5e5';

                return;
            }


            const scheduledDegrees =
                (
                    statistics.scheduled /
                    total
                ) * 360;

            const completedDegrees =
                (
                    statistics.completed /
                    total
                ) * 360;


            const completedEnd =
                scheduledDegrees +
                completedDegrees;


            pieChart.style.background = `
                conic-gradient(
                    #8dbb91 0deg
                    ${scheduledDegrees}deg,

                    #0e5c17
                    ${scheduledDegrees}deg
                    ${completedEnd}deg,

                    #d4d4d4
                    ${completedEnd}deg
                    360deg
                )
            `;
        };


    // =========================
    // HTML ESCAPE
    // =========================

    const escapeHtml =
        value => {

            const div =
                document.createElement('div');

            div.textContent =
                value ?? '';

            return div.innerHTML;
        };


    // =========================
    // FILTER EVENTS
    // =========================

    upcomingFilter.addEventListener(
        'change',
        loadDashboard
    );

    recentFilter.addEventListener(
        'change',
        loadDashboard
    );

    statisticsFilter.addEventListener(
        'change',
        loadDashboard
    );


    // =========================
    // INITIAL LOAD
    // =========================

    loadDashboard();

}