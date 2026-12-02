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
