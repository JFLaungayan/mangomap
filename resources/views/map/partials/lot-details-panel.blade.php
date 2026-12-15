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

        <button type="button" class="lot-panel-tab" data-lot-tab="viewpoints">
            Viewpoints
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
                <div class="lot-detail-label">Lot Tag</div>
                <div id="view-lot-tag" class="lot-detail-value"></div>
            </div>

            <div class="lot-detail-box">
                <div class="lot-detail-label">Lot Name</div>
                <div id="view-lot-name" class="lot-detail-value"></div>
            </div>

            <div class="lot-detail-box">
                <div class="lot-detail-label">Number of Trees</div>
                <div id="view-lot-tree-count" class="lot-detail-value"></div>
            </div>

            <div class="lot-detail-box">
                <div class="lot-detail-label">Status</div>
                <div>
                    <span id="view-lot-status" class="lot-status-badge"></span>
                </div>
            </div>

            <div class="lot-detail-box lot-detail-description-box">
                <div class="lot-detail-label">Description</div>
                <div id="view-lot-description" class="lot-detail-value"></div>
            </div>
        </div>

        <div id="lot-tab-schedules" class="lot-tab-content">
            <div class="lot-tab-actions">
                <button type="button" id="schedule-lot-activity" class="btn btn-success">
                    <span class="material-icons">event_available</span>
                    Schedule Activity
                </button>

                <a href="{{ route('activities.index') }}" class="btn btn-info text-white">
                    <span class="material-icons">list_alt</span>
                    View All
                </a>
            </div>

            <div class="lot-tab-section-title">Upcoming Activities</div>

            <div id="lot-upcoming-activities" class="lot-upcoming-activities"></div>
        </div>

        <div id="lot-tab-viewpoints" class="lot-tab-content">
            <div class="lot-tab-actions">
                <button type="button" id="add-existing-lot-viewpoint" class="btn btn-success">
                    <span class="material-icons">add_location_alt</span>
                    Add Viewpoint
                </button>
            </div>

            <div id="new-viewpoint-form" class="lot-saved-viewpoint mb-3" style="display: none;">
                <div class="d-flex align-items-start gap-2">
                    <div class="flex-grow-1">
                        <div class="fw-semibold mb-2">New Viewpoint</div>

                        <div class="row g-2 mb-2">
                            <div class="col-6">
                                <input
                                    type="number"
                                    step="any"
                                    id="new-viewpoint-lat"
                                    class="form-control form-control-sm"
                                    placeholder="Latitude"
                                >
                            </div>

                            <div class="col-6">
                                <input
                                    type="number"
                                    step="any"
                                    id="new-viewpoint-lng"
                                    class="form-control form-control-sm"
                                    placeholder="Longitude"
                                >
                            </div>
                        </div>

                        <input
                            type="file"
                            id="new-viewpoint-image"
                            class="form-control form-control-sm mb-2"
                            accept="image/*"
                        >

                        <div class="text-muted small mb-2">
                            Click inside the lot or enter coordinates manually.
                        </div>

                        <button type="button" id="save-new-viewpoint" class="btn btn-success btn-sm">
                            Save Viewpoint
                        </button>
                    </div>

                    <button
                        type="button"
                        id="cancel-new-viewpoint"
                        class="btn btn-sm btn-light"
                        aria-label="Cancel"
                    >
                        <span class="material-icons">close</span>
                    </button>
                </div>
            </div>

            <div class="lot-tab-section-title">360 Viewpoints</div>

            <div id="view-lot-viewpoints-list" class="lot-viewpoints-list"></div>
        </div>
    </div>
</div>
