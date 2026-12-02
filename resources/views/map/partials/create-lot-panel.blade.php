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
                for="lot-tree-count"
                class="form-label fw-semibold"
            >
                Number of Trees
            </label>

            <input
                type="number"
                id="lot-tree-count"
                class="form-control"
                min="0"
                step="1"
                value="0"
                placeholder="Enter number of trees"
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

