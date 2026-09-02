@extends('layouts.app')

@section('bodyClass', 'map-page')

@section('content')

<div id="map">

    {{-- ========================= --}}
    {{-- CREATE LOT DETAILS PANEL --}}
    {{-- ========================= --}}

    <div
        id="lot-details-panel"
        class="lot-details-panel"
    >

        <div class="lot-details-header">

            <div>
                <h5 class="mb-1 fw-bold">
                    Create Lot
                </h5>

                <small class="text-muted">
                    Enter the details for this lot
                </small>
            </div>

        </div>

        <div class="lot-details-body">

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
                    rows="3"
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


            {{-- 360 VIEWPOINTS --}}

            <div class="lot-viewpoints-section">

                <div
                    class="d-flex justify-content-between align-items-center mb-2"
                >

                    <div>

                        <div class="fw-semibold">
                            360 Viewpoints
                        </div>

                        <div class="text-muted small">
                            Add 360° images to specific points around the lot.
                        </div>

                    </div>

                    <span class="material-icons text-muted">
                        three_sixty
                    </span>

                </div>

                <button
                    type="button"
                    id="add-lot-viewpoint"
                    class="btn btn-outline-success w-100 mb-3"
                >

                    <span class="material-icons align-middle me-1">
                        add_location_alt
                    </span>

                    Add 360 Viewpoint

                </button>

                <div
                    id="lot-viewpoints-list"
                    class="lot-viewpoints-list"
                >

                    <div
                        id="no-viewpoints"
                        class="lot-no-viewpoints"
                    >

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


        {{-- CREATE LOT FOOTER --}}

        <div class="lot-details-footer">

            <button
                type="button"
                id="cancel-lot-details"
                class="btn btn-light"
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

        <div class="lot-details-header">

            <div>

                <div class="d-flex align-items-center gap-2">

                    <span class="material-icons text-success">
                        landscape
                    </span>

                </div>

                <small class="text-muted">
                    Lot information and viewpoints
                </small>

            </div>

        </div>

<div class="lot-details-body">

    <div class="mb-3">
        <label
            for="view-lot-tag"
            class="form-label fw-semibold"
        >
            Lot Tag
        </label>

        <input
            type="text"
            id="view-lot-tag"
            class="form-control"
            disabled
        >
    </div>

    <div class="mb-3">
        <label
            for="view-lot-name"
            class="form-label fw-semibold"
        >
            Lot Name
        </label>

        <input
            type="text"
            id="view-lot-name"
            class="form-control"
            disabled
        >
    </div>

    <div class="mb-3">
        <label
            for="view-lot-description"
            class="form-label fw-semibold"
        >
            Description
        </label>

        <textarea
            id="view-lot-description"
            class="form-control"
            rows="3"
            disabled
        ></textarea>
    </div>

    <div class="mb-3">
        <label
            for="view-lot-status"
            class="form-label fw-semibold"
        >
            Status
        </label>

        <select
            id="view-lot-status"
            class="form-select"
            disabled
        >
            <option value="Active">
                Active
            </option>

            <option value="Inactive">
                Inactive
            </option>
        </select>
    </div>

    <div class="lot-viewpoints-section">

        <div class="d-flex justify-content-between align-items-center mb-2">

            <div>
                <div class="fw-semibold">
                    360 Viewpoints
                </div>

                <div class="text-muted small">
                    Viewpoints assigned to this lot
                </div>
            </div>

            <span class="material-icons text-muted">
                three_sixty
            </span>

        </div>

        <div
            id="view-lot-viewpoint-count"
            class="text-muted small"
        ></div>

        <div
            id="view-lot-viewpoints-list"
            class="lot-viewpoints-list mt-2"
        ></div>

    </div>

</div>


        {{-- VIEW LOT FOOTER --}}

<div class="lot-details-footer d-flex gap-2">

    <button
        type="button"
        id="edit-lot-details"
        class="btn btn-success flex-fill"
    >
        Edit
    </button>

    @if(auth()->user()->role === 'Admin')

        <button
            type="button"
            id="delete-lot"
            class="btn btn-danger flex-fill"
        >
            Delete
        </button>

    @endif

    <button
        type="button"
        id="close-lot-details"
        class="btn btn-light flex-fill"
    >
        Close
    </button>

</div>

</div>

<div
    id="viewpoint-panorama-modal"
    class="viewpoint-panorama-modal"
    style="display: none;"
>
    <div class="viewpoint-panorama-container">

        <div class="viewpoint-panorama-header">
            <div>
                <h5 class="mb-0 fw-bold">
                    360 View
                </h5>

                <small class="text-muted">
                    Drag to look around
                </small>
            </div>

            <button
                type="button"
                id="close-viewpoint-panorama"
                class="btn btn-light"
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
