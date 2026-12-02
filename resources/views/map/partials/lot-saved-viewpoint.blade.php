<template id="lot-saved-viewpoint-template">
    <div class="lot-viewpoint-item">
        <div class="lot-saved-viewpoint">
            <div class="lot-saved-viewpoint-info">
                <span class="material-icons">
                    three_sixty
                </span>

                <div>
                    <div class="fw-semibold viewpoint-number"></div>
                    <div class="text-muted small viewpoint-coordinates"></div>
                </div>
            </div>

            <div class="lot-saved-viewpoint-actions">
                <button
                    type="button"
                    class="btn viewpoint-action-button viewpoint-view-button view-saved-viewpoint"
                >
                    <span class="material-icons">
                        visibility
                    </span>
                    View
                </button>

                <button
                    type="button"
                    class="btn viewpoint-action-button viewpoint-delete-button delete-saved-viewpoint"
                >
                    <span class="material-icons">
                        delete
                    </span>
                    Delete
                </button>
            </div>
        </div>
    </div>
</template>

<template id="lot-new-viewpoint-template">
    <div class="lot-viewpoint-item">
        <div class="lot-saved-viewpoint">
            <div class="lot-saved-viewpoint-info">
                <span class="material-icons">
                    three_sixty
                </span>

                <div>
                    <div class="fw-semibold viewpoint-number"></div>
                    <div class="text-muted small viewpoint-image-name"></div>
                </div>
            </div>

            <div class="lot-saved-viewpoint-actions">
                <button
                    type="button"
                    class="btn btn-danger btn-sm remove-viewpoint"
                >
                    <span class="material-icons">
                        close
                    </span>
                    Remove
                </button>
            </div>
        </div>
    </div>
</template>
