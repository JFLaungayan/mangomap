<div
    id="view-lot-details-panel"
    class="lot-details-panel"
    style="display: none;"
>
    <div class="lot-panel-tabs">
        <button type="button" class="lot-panel-tab active" data-lot-tab="details">
            Details
        </button>

        <button type="button" class="lot-panel-tab" data-lot-tab="schedules">
            Schedules
        </button>

        <button
            type="button"
            id="close-lot-details"
            class="lot-panel-close"
            aria-label="Close"
        >
            <span class="material-icons">close</span>
        </button>
    </div>

    <div class="lot-details-body">
        <div id="lot-tab-details" class="lot-tab-content active">
            <div class="lot-tab-actions">
                <button type="button" id="edit-lot-details" class="btn btn-secondary">
                    <span class="material-icons align-middle">edit</span>
                    Edit Lot
                </button>

                @if(auth()->user()->role === 'Admin')
                    <button type="button" id="delete-lot" class="btn btn-danger">
                        <span class="material-icons align-middle">delete</span>
                        Delete
                    </button>
                @endif
            </div>

            <div class="lot-detail-box">
                <div class="lot-detail-metric-icon material-icons" aria-hidden="true">tag</div>
                <div class="lot-detail-box-content">
                    <div class="lot-detail-label">Lot Tag</div>
                    <div id="view-lot-tag" class="lot-detail-value"></div>
                </div>
            </div>

            <div class="lot-detail-box">
                <div class="lot-detail-metric-icon material-icons" aria-hidden="true">grid_view</div>
                <div class="lot-detail-box-content">
                    <div class="lot-detail-label">Lot Name</div>
                    <div id="view-lot-name" class="lot-detail-value"></div>
                </div>
            </div>

            <div class="lot-detail-box">
                <div class="lot-detail-metric-icon material-icons" aria-hidden="true">park</div>
                <div class="lot-detail-box-content">
                    <div class="lot-detail-label">Number of Trees</div>
                    <div id="view-lot-tree-count" class="lot-detail-value"></div>
                </div>
            </div>

            <div class="lot-detail-box">
                <div class="lot-detail-metric-icon material-icons" aria-hidden="true">verified</div>
                <div class="lot-detail-box-content">
                    <div class="lot-detail-label">Status</div>
                    <div>
                        <span id="view-lot-status" class="lot-status-badge"></span>
                    </div>
                </div>
            </div>

            <div class="lot-detail-box lot-detail-description-box">
                <div class="lot-detail-label">Description</div>
                <div id="view-lot-description" class="lot-detail-value"></div>
            </div>
        </div>

        <div id="lot-tab-schedules" class="lot-tab-content">
            <div class="lot-schedule-toolbar">
                <button
                    type="button"
                    id="schedule-lot-activity"
                    class="lot-add-activity-btn"
                >
                    <span class="lot-add-activity-icon" aria-hidden="true">
                        <span class="material-icons">event_available</span>
                    </span>
                    <span class="lot-add-activity-text">
                        <strong>Add Activity</strong>
                        <span>Schedule a task for this lot</span>
                    </span>
                    <span class="lot-add-activity-arrow material-icons" aria-hidden="true">arrow_forward</span>
                </button>
            </div>

            <div id="lot-activity-calendar" class="lot-activity-calendar"></div>
        </div>

    </div>
</div>
