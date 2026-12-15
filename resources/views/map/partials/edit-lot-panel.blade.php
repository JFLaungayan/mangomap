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
            class="lot-panel-close"
            aria-label="Close"
        >
            <span class="material-icons">
                close
            </span>
        </button>

    </div>

    <div class="lot-details-body">

        <div class="row g-2 mb-3">
            <div class="col-5">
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
                    placeholder="e.g. 1A"
                >
            </div>

            <div class="col-7">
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
                placeholder="Enter lot name"
            >

        </div>

        <div class="mb-3">

            <label
                for="edit-lot-tree-count"
                class="form-label fw-semibold"
            >
                Number of Trees
            </label>

            <input
                type="number"
                id="edit-lot-tree-count"
                class="form-control"
                min="0"
                step="1"
            >

        </div>

        <div class="mb-3">

            <label
                for="edit-lot-description"
                class="form-label fw-semibold"
            >
                Description
            </label>

            <textarea
                id="edit-lot-description"
                class="form-control"
                rows="3"
                placeholder="Enter lot description"
            ></textarea>

        </div>

        <div class="lot-edit-boundary-note">

            <span class="lot-edit-boundary-icon material-icons" aria-hidden="true">
                pentagon
            </span>

            <div>
                <div class="lot-edit-boundary-title">
                    Lot Boundary
                </div>

                <div class="lot-edit-boundary-text">
                    Drag the boundary points on the map to adjust the lot shape.
                </div>
            </div>

        </div>

    </div>

    <div class="lot-details-footer">

        <button
            type="button"
            id="cancel-lot-edit"
            class="btn btn-light"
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
