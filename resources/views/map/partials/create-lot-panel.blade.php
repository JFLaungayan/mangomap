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

