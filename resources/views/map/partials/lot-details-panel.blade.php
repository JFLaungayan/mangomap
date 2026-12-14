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
                    New activity
                </button>

                <a href="{{ route('activities.index') }}" class="btn btn-info text-white">
                    <span class="material-icons">list_alt</span>
                    View All
                </a>
            </div>

            <div class="lot-tab-section-title">Upcoming Activities</div>

            <section id="quick-activity-card" class="quick-activity-card" @if (!$errors->any()) hidden @endif>
                <div class="quick-activity-heading">
                    <span class="quick-activity-icon material-icons">event_available</span>
                    <div>
                        <h3>Schedule an activity</h3>
                        <p>Set the task, time and person responsible.</p>
                    </div>
                    <button type="button" id="close-quick-activity" class="quick-activity-close" aria-label="Close form">
                        <span class="material-icons">close</span>
                    </button>
                </div>

                @if ($errors->any())
                    <div class="quick-activity-errors" role="alert">Please check the highlighted fields and try again.</div>
                @endif

                <form method="POST" action="{{ route('activities.store') }}" id="quick-activity-form">
                    @csrf
                    <input type="hidden" name="from" value="map">
                    <input type="hidden" name="return_lot" value="{{ request('lot') }}" id="quick-activity-lot">
                    <input type="hidden" name="lot_id" id="quick-activity-lot-id" value="{{ old('lot_id', request('lot')) }}">

                    <label for="quick-activity-type">Activity</label>
                    <select id="quick-activity-type" name="activity_type" class="form-select @error('activity_type') is-invalid @enderror" required>
                        <option value="">Choose a task</option>
                        @foreach (['Fertilization', 'Irrigation', 'Pruning', 'Pest Control', 'Disease Treatment', 'Weeding', 'Harvesting', 'Inspection', 'Maintenance', 'Other'] as $type)
                            <option value="{{ $type }}" @selected(old('activity_type') === $type)>{{ $type }}</option>
                        @endforeach
                    </select>
                    @error('activity_type')<div class="invalid-feedback">{{ $message }}</div>@enderror

                    <input type="hidden" name="title" id="quick-activity-title" value="{{ old('title') }}">
                    <div class="quick-activity-title-preview" id="quick-activity-title-preview">Choose a task to set the activity title</div>

                    <div class="quick-activity-grid">
                        <div>
                            <label for="quick-activity-date">Date</label>
                            <input type="date" id="quick-activity-date" name="scheduled_date" min="{{ today()->toDateString() }}" value="{{ old('scheduled_date', today()->toDateString()) }}" class="form-control @error('scheduled_date') is-invalid @enderror" required>
                            @error('scheduled_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label for="quick-activity-staff">Assign to</label>
                            <select id="quick-activity-staff" name="assigned_to" class="form-select @error('assigned_to') is-invalid @enderror" required>
                                <option value="">Choose staff</option>
                                @foreach ($staff as $member)
                                    <option value="{{ $member->id }}" @selected(old('assigned_to') == $member->id)>{{ $member->username }}</option>
                                @endforeach
                            </select>
                            @error('assigned_to')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label for="quick-activity-start">Starts</label>
                            <input type="time" id="quick-activity-start" name="start_time" value="{{ old('start_time') }}" class="form-control @error('start_time') is-invalid @enderror" required>
                            @error('start_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                        <div>
                            <label for="quick-activity-end">Ends</label>
                            <input type="time" id="quick-activity-end" name="end_time" value="{{ old('end_time') }}" class="form-control @error('end_time') is-invalid @enderror" required>
                            @error('end_time')<div class="invalid-feedback">{{ $message }}</div>@enderror
                        </div>
                    </div>

                    <details class="quick-activity-notes">
                        <summary>Add notes <span>Optional</span></summary>
                        <textarea name="description" rows="2" class="form-control" placeholder="Anything the assigned person should know?">{{ old('description') }}</textarea>
                    </details>

                    <div class="quick-activity-footer">
                        <button type="button" id="cancel-quick-activity" class="btn btn-light">Cancel</button>
                        <button type="submit" class="btn btn-success"><span class="material-icons">check</span> Save activity</button>
                    </div>
                </form>
            </section>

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
