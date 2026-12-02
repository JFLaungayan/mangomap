<template id="lot-upcoming-activity-template">
    <div class="lot-upcoming-activity">
        <div class="lot-upcoming-activity-header">
            <a
                class="lot-upcoming-activity-title"
            ></a>

            <div class="lot-upcoming-activity-buttons">
                <button
                    type="button"
                    class="btn btn-success lot-activity-button activity-complete-button"
                >
                    <span class="material-icons">
                        check
                    </span>
                    Complete
                </button>

                <button
                    type="button"
                    class="btn btn-danger lot-activity-button activity-cancel-button"
                >
                    <span class="material-icons">
                        close
                    </span>
                    Cancel
                </button>
            </div>
        </div>

        <div class="lot-upcoming-activity-date"></div>
        <div class="lot-upcoming-activity-type"></div>
    </div>
</template>

<template id="lot-upcoming-activities-empty-template">
    <div class="text-muted small">
        No upcoming activities scheduled.
    </div>
</template>
