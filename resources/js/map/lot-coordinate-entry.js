import L from 'leaflet';

export const setupLotCoordinateEntry = ({
    map,
    drawnItems,

    setNewLotPolygon,

    overlapsExistingLot,
    enableVertexSnapping,

    showExistingLotBorders,
    hideExistingLotBorders,

    elements
}) => {

    const {
        coordinatePanel,
        coordinateList,
        addCoordinateRowButton,
        cancelCoordinateEntryButton,
        confirmCoordinateEntryButton,
        lotDetailsPanel
    } = elements;

    let previewPolygon = null;
    let previewMarkers = [];

    // =========================
    // CLEAR PREVIEW
    // =========================

    const clearPreview = () => {

        if (previewPolygon) {

            drawnItems.removeLayer(
                previewPolygon
            );

            previewPolygon = null;
        }

        previewMarkers.forEach(
            marker => {

                drawnItems.removeLayer(
                    marker
                );

            }
        );

        previewMarkers = [];
    };

    // =========================
    // GET COORDINATES
    // =========================

    const getCoordinates = () => {

        const rows =
            coordinateList.querySelectorAll(
                '.lot-coordinate-row'
            );

        const coordinates = [];

        rows.forEach(row => {

            const latitude =
                parseFloat(
                    row.querySelector(
                        '.coordinate-latitude'
                    ).value
                );

            const longitude =
                parseFloat(
                    row.querySelector(
                        '.coordinate-longitude'
                    ).value
                );

            if (
                Number.isFinite(latitude) &&
                Number.isFinite(longitude)
            ) {

                coordinates.push(
                    L.latLng(
                        latitude,
                        longitude
                    )
                );

            }

        });

        return coordinates;
    };

    // =========================
    // UPDATE PREVIEW
    // =========================

    const updatePreview = () => {

        clearPreview();

        const coordinates =
            getCoordinates();

        coordinates.forEach(
            coordinate => {

                const marker =
                    L.circleMarker(
                        coordinate,
                        {
                            radius: 6,
                            weight: 2,
                            fillOpacity: 1
                        }
                    );

                drawnItems.addLayer(
                    marker
                );

                previewMarkers.push(
                    marker
                );

            }
        );

        if (coordinates.length < 2) {
            return;
        }

        previewPolygon =
            L.polygon(
                coordinates,
                {
                    weight: 2,
                    fillOpacity: 0.15
                }
            );

        drawnItems.addLayer(
            previewPolygon
        );
    };

    // =========================
    // ADD ROW
    // =========================

    const addCoordinateRow = (
        latitude = '',
        longitude = ''
    ) => {

        const row =
            document.createElement(
                'div'
            );

        row.className =
            'lot-coordinate-row';

        row.innerHTML = `
            <div class="row g-2 mb-2">

                <div class="col">
                    <input
                        type="number"
                        step="any"
                        class="form-control coordinate-latitude"
                        placeholder="Latitude"
                        value="${latitude}"
                    >
                </div>

                <div class="col">
                    <input
                        type="number"
                        step="any"
                        class="form-control coordinate-longitude"
                        placeholder="Longitude"
                        value="${longitude}"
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
        `;

        coordinateList.appendChild(
            row
        );

        const latitudeInput =
            row.querySelector(
                '.coordinate-latitude'
            );

        const longitudeInput =
            row.querySelector(
                '.coordinate-longitude'
            );

        latitudeInput.addEventListener(
            'input',
            updatePreview
        );

        longitudeInput.addEventListener(
            'input',
            updatePreview
        );

        row
            .querySelector(
                '.remove-coordinate-row'
            )
            .addEventListener(
                'click',
                () => {

                    row.remove();

                    updatePreview();

                }
            );
    };

    // =========================
    // OPEN
    // =========================

    const open = () => {

        clearPreview();

        coordinateList.innerHTML = '';

        addCoordinateRow();
        addCoordinateRow();
        addCoordinateRow();

        showExistingLotBorders();

        coordinatePanel.style.display =
            'flex';
    };

    // =========================
    // CANCEL
    // =========================

    const cancel = () => {

        clearPreview();

        coordinateList.innerHTML = '';

        coordinatePanel.style.display =
            'none';

        hideExistingLotBorders();
    };

    // =========================
    // ADD POINT
    // =========================

    addCoordinateRowButton?.addEventListener(
        'click',
        () => {

            addCoordinateRow();

        }
    );

    // =========================
    // CANCEL
    // =========================

    cancelCoordinateEntryButton?.addEventListener(
        'click',
        cancel
    );

    // =========================
    // CONFIRM
    // =========================

    confirmCoordinateEntryButton?.addEventListener(
        'click',
        () => {

            const coordinates =
                getCoordinates();

            if (coordinates.length < 3) {
                return;
            }

            const polygon =
                L.polygon(
                    coordinates,
                    {
                        weight: 2,
                        fillOpacity: 0.15
                    }
                );

            if (
                overlapsExistingLot(
                    polygon
                )
            ) {

                return;
            }

            clearPreview();

            drawnItems.addLayer(
                polygon
            );

            setNewLotPolygon(
                polygon
            );

            if (
                polygon.editing
            ) {

                polygon.editing.enable();

            }

            enableVertexSnapping(
                polygon
            );

            coordinatePanel.style.display =
                'none';

            hideExistingLotBorders();

            lotDetailsPanel.style.display =
                'flex';
        }
    );

    return {
        open,
        cancel
    };
};