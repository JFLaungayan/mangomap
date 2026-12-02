<template id="lot-coordinate-row-template">
    <div class="lot-coordinate-row">
        <div class="row g-2 mb-2">
            <div class="col">
                <input
                    type="number"
                    step="any"
                    class="form-control coordinate-latitude"
                    placeholder="Latitude"
                >
            </div>

            <div class="col">
                <input
                    type="number"
                    step="any"
                    class="form-control coordinate-longitude"
                    placeholder="Longitude"
                >
            </div>

            <div class="col-auto">
                <button
                    type="button"
                    class="remove-coordinate-row"
                    title="Remove point"
                >
                    <span class="material-icons">
                        delete_outline
                    </span>
                </button>
            </div>
        </div>
    </div>
</template>
