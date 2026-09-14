@extends('layouts.app')

@section('bodyClass', 'map-page')

@section('content')

<div id="map">

{{-- ========================= --}}
{{-- CREATE LOT DETAILS PANEL --}}
{{-- ========================= --}}

{{-- ========================= --}}
{{-- CREATE LOT DETAILS PANEL --}}
{{-- ========================= --}}

<div
    id="lot-details-panel"
    class="lot-details-panel"
    style="display: none;"
>

    <div class="lot-details-body create-lot-body">

        <div class="mb-3">

            <label
                for="lot-tag"
                class="form-label fw-semibold"
            >
                Lot Tag
            </label>

            <input
                type="text"
                id="lot-tag"
                class="form-control"
                placeholder="e.g. 1B"
            >

        </div>


        <div class="mb-3">

            <label
                for="lot-name"
                class="form-label fw-semibold"
            >
                Lot Name
            </label>

            <input
                type="text"
                id="lot-name"
                class="form-control"
                placeholder="Enter lot name"
            >

        </div>


        <div class="mb-3">

            <label
                for="lot-description"
                class="form-label fw-semibold"
            >
                Description
            </label>

            <textarea
                id="lot-description"
                class="form-control"
                rows="4"
                placeholder="Enter lot description"
            ></textarea>

        </div>


        <div class="mb-3">

            <label
                for="lot-status"
                class="form-label fw-semibold"
            >
                Status
            </label>

            <select
                id="lot-status"
                class="form-select"
            >
                <option value="Active">
                    Active
                </option>

                <option value="Inactive">
                    Inactive
                </option>
            </select>

        </div>


        {{-- ========================= --}}
        {{-- CREATE LOT VIEWPOINTS --}}
        {{-- ========================= --}}

        <div class="create-lot-viewpoints">

            <div class="lot-tab-actions">

                <button
                    type="button"
                    id="add-lot-viewpoint"
                    class="btn btn-success"
                >
                    <span class="material-icons">
                        add_location_alt
                    </span>

                    Add Viewpoint
                </button>

            </div>


            <div
                id="new-lot-viewpoint-form"
                class="lot-saved-viewpoint mb-3"
                style="display: none;"
            >

                <div class="d-flex align-items-start gap-2">

                    <div class="flex-grow-1">

                        <div class="fw-semibold mb-2">
                            New Viewpoint
                        </div>

                        <div class="row g-2 mb-2">

                            <div class="col-6">

                                <input
                                    type="number"
                                    step="any"
                                    id="new-lot-viewpoint-lat"
                                    class="form-control form-control-sm"
                                    placeholder="Latitude"
                                >

                            </div>

                            <div class="col-6">

                                <input
                                    type="number"
                                    step="any"
                                    id="new-lot-viewpoint-lng"
                                    class="form-control form-control-sm"
                                    placeholder="Longitude"
                                >

                            </div>

                        </div>


                        <input
                            type="file"
                            id="new-lot-viewpoint-image"
                            class="form-control form-control-sm mb-2"
                            accept="image/*"
                        >


                        <div class="text-muted small mb-2">
                            Click inside the lot or enter coordinates manually.
                        </div>


<button
    type="button"
    id="save-new-lot-viewpoint"
    class="btn btn-success btn-sm"
>
    <span class="material-icons">
        save
    </span>

    Save Viewpoint
</button>

                    </div>


                    <button
                        type="button"
                        id="cancel-new-lot-viewpoint"
                        class="btn btn-sm btn-light"
                        aria-label="Cancel"
                    >
                        <span class="material-icons">
                            close
                        </span>
                    </button>

                </div>

            </div>


            <div class="lot-tab-section-title">
                360 Viewpoints
            </div>


            <div
                id="lot-viewpoints-list"
                class="lot-viewpoints-list"
            >

                <div
                    id="no-viewpoints"
                    class="lot-saved-viewpoint"
                >

                    <div class="lot-saved-viewpoint-info">

                        <span class="material-icons">
                            location_on
                        </span>

                        <div>

                            <div class="fw-semibold">
                                No viewpoints added
                            </div>

                            <div class="text-muted small">
                                Add a viewpoint to place a 360° image on the map.
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="lot-details-footer">

        <button
            type="button"
            id="cancel-lot-details"
            class="btn btn-secondary"
        >
            Cancel
        </button>

        <button
            type="button"
            id="save-lot"
            class="btn btn-success"
        >
            Save Lot
        </button>

    </div>

</div>

{{-- ========================= --}}
{{-- VIEW EXISTING LOT PANEL --}}
{{-- ========================= --}}

<div
    id="view-lot-details-panel"
    class="lot-details-panel"
    style="display: none;"
>

    {{-- TABS --}}
    <div class="lot-panel-tabs">

        <button
            type="button"
            class="lot-panel-tab active"
            data-lot-tab="details"
        >
            Details
        </button>

        <button
            type="button"
            class="lot-panel-tab"
            data-lot-tab="schedules"
        >
            Schedules
        </button>

        <button
            type="button"
            class="lot-panel-tab"
            data-lot-tab="viewpoints"
        >
            Viewpoints
        </button>

        <button
            type="button"
            id="close-lot-details"
            class="lot-panel-close"
            aria-label="Close"
        >
            <span class="material-icons">
                close
            </span>
        </button>

    </div>


    <div class="lot-details-body">

        {{-- ========================= --}}
        {{-- DETAILS TAB --}}
        {{-- ========================= --}}

        <div
            id="lot-tab-details"
            class="lot-tab-content active"
        >

            <div class="lot-tab-actions">

<button
    type="button"
    id="edit-lot-details"
    class="btn btn-secondary"
>
    <span class="material-icons align-middle">
        edit
    </span>

    Edit Lot
</button>

                @if(auth()->user()->role === 'Admin')

<button
    type="button"
    id="delete-lot"
    class="btn btn-danger"
>
    <span class="material-icons align-middle">
        delete
    </span>

    Delete
</button>

                @endif

            </div>


            <div class="lot-detail-box">

                <div class="lot-detail-label">
                    Lot Tag
                </div>

                <div
                    id="view-lot-tag"
                    class="lot-detail-value"
                ></div>

            </div>


            <div class="lot-detail-box">

                <div class="lot-detail-label">
                    Lot Name
                </div>

                <div
                    id="view-lot-name"
                    class="lot-detail-value"
                ></div>

            </div>


            <div class="lot-detail-box">

                <div class="lot-detail-label">
                    Status
                </div>

                <div>
                    <span
                        id="view-lot-status"
                        class="lot-status-badge"
                    ></span>
                </div>

            </div>


            <div class="lot-detail-box lot-detail-description-box">

                <div class="lot-detail-label">
                    Description
                </div>

                <div
                    id="view-lot-description"
                    class="lot-detail-value"
                ></div>

            </div>

        </div>


        {{-- ========================= --}}
        {{-- SCHEDULES TAB --}}
        {{-- ========================= --}}

        <div
            id="lot-tab-schedules"
            class="lot-tab-content"
        >

            <div class="lot-tab-actions">

                <button
                    type="button"
                    id="schedule-lot-activity"
                    class="btn btn-success"
                >
                    <span class="material-icons">
                        event_available
                    </span>

                    Schedule Activity
                </button>

<a
    href="{{ route('activities.index') }}"
    class="btn btn-info text-white"
>
    <span class="material-icons">
        list_alt
    </span>

    View All
</a>

            </div>


            <div class="lot-tab-section-title">
                Upcoming Activities
            </div>

            <div
                id="lot-upcoming-activities"
                class="lot-upcoming-activities"
            ></div>

        </div>


        {{-- ========================= --}}
        {{-- VIEWPOINTS TAB --}}
        {{-- ========================= --}}

        <div
            id="lot-tab-viewpoints"
            class="lot-tab-content"
        >

            <div class="lot-tab-actions">

                <button
                    type="button"
                    id="add-existing-lot-viewpoint"
                    class="btn btn-success"
                >
                    <span class="material-icons">
                        add_location_alt
                    </span>

                    Add Viewpoint
                </button>

            </div>

<div
    id="new-viewpoint-form"
    class="lot-saved-viewpoint mb-3"
    style="display: none;"
>

    <div class="d-flex align-items-start gap-2">

        <div class="flex-grow-1">

            <div class="fw-semibold mb-2">
                New Viewpoint
            </div>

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

            <button
                type="button"
                id="save-new-viewpoint"
                class="btn btn-success btn-sm"
            >
                Save Viewpoint
            </button>

        </div>

        <button
            type="button"
            id="cancel-new-viewpoint"
            class="btn btn-sm btn-light"
            aria-label="Cancel"
        >
            <span class="material-icons">
                close
            </span>
        </button>

    </div>

</div>

            <div class="lot-tab-section-title">
                360 Viewpoints
            </div>

            <div
                id="view-lot-viewpoints-list"
                class="lot-viewpoints-list"
            ></div>

        </div>

    </div>

</div>


{{-- ========================= --}}
{{-- EDIT EXISTING LOT PANEL --}}
{{-- ========================= --}}

<div
    id="edit-lot-details-panel"
    class="lot-details-panel"
    style="display: none;"
>

    <div class="lot-details-header">

        <div>
            <h5 class="mb-1 fw-bold">
                Edit Lot
            </h5>

            <small class="text-muted">
                Update lot information and boundary.
            </small>
        </div>

        <button
            type="button"
            id="close-lot-edit"
            class="btn btn-light lot-details-close"
            aria-label="Close"
        >
            <span class="material-icons">
                close
            </span>
        </button>

    </div>

    <div class="lot-details-body">

        <div class="mb-3">

            <label
                for="edit-lot-tag"
                class="form-label fw-semibold"
            >
                Lot Tag
            </label>

            <input
                type="text"
                id="edit-lot-tag"
                class="form-control"
            >

        </div>

        <div class="mb-3">

            <label
                for="edit-lot-name"
                class="form-label fw-semibold"
            >
                Lot Name
            </label>

            <input
                type="text"
                id="edit-lot-name"
                class="form-control"
            >

        </div>

        <div class="lot-detail-box lot-description-box">

            <label
                for="edit-lot-description"
                class="form-label fw-semibold"
            >
                Description
            </label>

            <textarea
                id="edit-lot-description"
                class="form-control"
                rows="4"
            ></textarea>

        </div>

        <div class="mb-3">

            <label
                for="edit-lot-status"
                class="form-label fw-semibold"
            >
                Status
            </label>

            <select
                id="edit-lot-status"
                class="form-select"
            >
                <option value="Active">
                    Active
                </option>

                <option value="Inactive">
                    Inactive
                </option>
            </select>

        </div>

        <div class="lot-edit-boundary-note">

            <span class="material-icons">
                info
            </span>

            <div>
                <div class="fw-semibold">
                    Lot Boundary
                </div>

                <div class="text-muted small">
                    Drag the boundary points on the map to adjust the lot shape.
                </div>
            </div>

        </div>

    </div>

    <div class="lot-details-footer">

        <button
            type="button"
            id="cancel-lot-edit"
            class="btn btn-secondary"
        >
            Cancel
        </button>

        <button
            type="button"
            id="save-lot-edit"
            class="btn btn-success"
        >
            Save Changes
        </button>

    </div>

</div>


    {{-- ========================= --}}
    {{-- SEARCH --}}
    {{-- ========================= --}}

    <div class="map-search">

        <input
            type="text"
            id="map-search"
            placeholder="Search..."
        >

        <button
            type="button"
            id="map-search-button"
        >
            <span class="material-icons">
                search
            </span>
        </button>
<div
    id="map-search-results"
    class="map-search-results d-none"
></div>
    </div>


    {{-- ========================= --}}
    {{-- LOT CONTROLS --}}
    {{-- ========================= --}}

    <div class="map-lot-controls">

        <button
            type="button"
            id="create-lot-button"
            class="btn btn-success"
        >

            <span class="material-icons align-middle">
                add
            </span>

            Create Lot

        </button>

        <button
            type="button"
            id="cancel-lot-button"
            class="btn btn-light"
            style="display: none;"
        >
            Cancel
        </button>

        <button
            type="button"
            id="undo-lot-point-button"
            class="btn btn-secondary"
            style="display: none;"
        >
            Undo
        </button>

        <button
            type="button"
            id="confirm-lot-button"
            class="btn btn-success"
            style="display: none;"
        >
            Confirm
        </button>

    </div>


{{-- ========================= --}}
{{-- COORDINATE ENTRY PANEL --}}
{{-- ========================= --}}

<div
    id="lot-coordinate-panel"
    class="lot-details-panel"
    style="display: none;"
>

    <div class="lot-details-header">

        <div>
            <h5 class="mb-1 fw-bold">
                Enter Coordinates
            </h5>

            <small class="text-muted">
                Add at least three points to create the lot boundary
            </small>
        </div>

    </div>

    <div class="lot-details-body">

        <div
            id="lot-coordinate-list"
        ></div>

        <button
            type="button"
            id="add-coordinate-row"
            class="btn btn-outline-success w-100 mt-2"
        >
            <span class="material-icons align-middle">
                add
            </span>

            Add Point
        </button>

    </div>

    <div class="lot-details-footer">

        <button
            type="button"
            id="cancel-coordinate-entry"
            class="btn btn-light"
        >
            Cancel
        </button>

        <button
            type="button"
            id="confirm-coordinate-entry"
            class="btn btn-success"
        >
            Create
        </button>

    </div>

</div>
{{-- ========================= --}}
{{-- 360 VIEWPOINT MODAL --}}
{{-- ========================= --}}

<div
    id="viewpoint-panorama-modal"
    class="viewpoint-panorama-modal"
    style="display: none;"
>

    <div class="viewpoint-panorama-container">

        <div class="viewpoint-panorama-header">

            <div class="fw-semibold">
                360 Viewpoint
            </div>

            <button
                type="button"
                id="close-viewpoint-panorama"
                class="btn btn-sm btn-light"
                aria-label="Close"
            >
                <span class="material-icons">
                    close
                </span>
            </button>

        </div>

        <div
            id="viewpoint-panorama"
            class="viewpoint-panorama"
        ></div>

    </div>

</div>
    {{-- ========================= --}}
    {{-- ZOOM --}}
    {{-- ========================= --}}

    <div class="map-zoom">

        <button
            type="button"
            id="map-zoom-in"
        >
            <span class="material-icons">
                add
            </span>
        </button>

        <button
            type="button"
            id="map-zoom-out"
        >
            <span class="material-icons">
                remove
            </span>
        </button>

    </div>

</div>

@endsection
