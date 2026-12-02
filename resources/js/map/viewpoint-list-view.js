const readCoordinates = coordinates => typeof coordinates === 'string'
    ? JSON.parse(coordinates)
    : coordinates;

export const renderSavedViewpoints = (container, lotObject) => {
    if (!container) return;
    container.replaceChildren();

    (lotObject.lot.viewpoints ?? []).forEach((viewpoint, index) => {
        const coordinates = readCoordinates(viewpoint.coordinates);
        const item = document.createElement('div');
        item.className = 'lot-viewpoint-item';
        item.innerHTML = `
            <div class="lot-saved-viewpoint">
                <div class="lot-saved-viewpoint-info">
                    <span class="material-icons">three_sixty</span>
                    <div>
                        <div class="fw-semibold">Viewpoint ${index + 1}</div>
                        <div class="text-muted small">${Number(coordinates.lat).toFixed(7)}, ${Number(coordinates.lng).toFixed(7)}</div>
                    </div>
                </div>
                <div class="lot-saved-viewpoint-actions">
                    <button type="button" class="btn viewpoint-action-button viewpoint-view-button view-saved-viewpoint" data-index="${index}">
                        <span class="material-icons">visibility</span> View
                    </button>
                    <button type="button" class="btn viewpoint-action-button viewpoint-delete-button delete-saved-viewpoint" data-index="${index}">
                        <span class="material-icons">delete</span> Delete
                    </button>
                </div>
            </div>`;
        container.append(item);
    });
};

export const renderDraftViewpoints = (container, emptyState, viewpoints) => {
    if (!container) return;
    container.replaceChildren();

    if (emptyState) emptyState.style.display = viewpoints.length ? 'none' : 'flex';

    viewpoints.forEach((viewpoint, index) => {
        const item = document.createElement('div');
        item.className = 'lot-viewpoint-item';
        item.innerHTML = `
            <div class="lot-saved-viewpoint">
                <div class="lot-saved-viewpoint-info">
                    <span class="material-icons">three_sixty</span>
                    <div>
                        <div class="fw-semibold">Viewpoint ${index + 1}</div>
                        <div class="text-muted small"></div>
                    </div>
                </div>
                <div class="lot-saved-viewpoint-actions">
                    <button type="button" class="btn btn-danger btn-sm remove-viewpoint" data-index="${index}">
                        <span class="material-icons">close</span> Remove
                    </button>
                </div>
            </div>`;
        item.querySelector('.text-muted').textContent = viewpoint.image?.name ?? 'No image attached';
        container.append(item);
    });
};
