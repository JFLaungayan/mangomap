import L from 'leaflet';

export const setupLotCreation = ({
    map,
    drawnItems,

    getNewLotPolygon,
    setNewLotPolygon,

    getDrawPolygon,
    setDrawPolygon,

    getCurrentDrawSnapPoint,
    setCurrentDrawSnapPoint,

    findSnapPoint,
    overlapsExistingLot,
    enableVertexSnapping,
    removeSnapMarker,
    showSnapMarker,

    showExistingLotBorders,
    hideExistingLotBorders,

    getViewpoints,
    clearViewpoints,

    loadExistingLots,

    elements: {
        createLotButton,
        cancelLotButton,
        confirmLotButton,
        undoLotPointButton,
        cancelLotDetails,
        saveLotButton,
        lotDetailsPanel
    }
}) => {

    // =========================
    // RESET LOT CREATION
    // =========================

    const resetLotCreation = () => {

        hideExistingLotBorders();

        const drawPolygon =
            getDrawPolygon();

        if (drawPolygon) {

            drawPolygon.disable();

            if (drawPolygon._poly) {

                map.removeLayer(
                    drawPolygon._poly
                );

            }

        }

        removeSnapMarker();

        drawnItems.clearLayers();

        clearViewpoints();

        setDrawPolygon(
            null
        );

        setNewLotPolygon(
            null
        );

        setCurrentDrawSnapPoint(
            null
        );

        if (lotDetailsPanel) {

            lotDetailsPanel.style.display =
                'none';

        }

        cancelLotButton.style.display =
            'none';

        confirmLotButton.style.display =
            'none';

        undoLotPointButton.style.display =
            'none';

        createLotButton.style.display =
            'block';

    };

// =========================
// START LOT DRAWING
// =========================

const startLotDrawing = () => {

    showExistingLotBorders();

    setNewLotPolygon(
        null
    );

    setCurrentDrawSnapPoint(
        null
    );

    createLotButton.style.display =
        'none';

    cancelLotButton.style.display =
        'block';

    confirmLotButton.style.display =
        'block';

    undoLotPointButton.style.display =
        'block';

const drawPolygon =
    new L.Draw.Polygon(
        map,
        {
                allowIntersection:
                    false,

                shapeOptions: {
                    color:
                        '#3388ff',

                    weight:
                        3
                }
            }
        );

    const originalAddVertex =
        drawPolygon
            .addVertex
            .bind(
                drawPolygon
            );

    drawPolygon.addVertex =
        latlng => {

            const currentDrawSnapPoint =
                getCurrentDrawSnapPoint();

            originalAddVertex(
                currentDrawSnapPoint ||
                latlng
            );

        };

    setDrawPolygon(
        drawPolygon
    );

    drawPolygon.enable();

};

// =========================
// FINISH DRAWING LOT
// =========================

map.on(
    L.Draw.Event.CREATED,
    event => {

        const drawPolygon =
            getDrawPolygon();

        if (!drawPolygon) {
            return;
        }

        const polygon =
            event.layer;

        if (
            overlapsExistingLot(
                polygon
            )
        ) {

            window.showErrorNotification(
                'This lot overlaps with an existing lot.'
            );

            map.removeLayer(
                polygon
            );

            return;
        }

        setNewLotPolygon(
            polygon
        );

        drawnItems.addLayer(
            polygon
        );

        if (
            polygon.editing &&
            typeof polygon
                .editing
                .enable ===
                'function'
        ) {

            polygon.editing.enable();

            enableVertexSnapping(
                polygon
            );
        }

        setDrawPolygon(
            null
        );

        setCurrentDrawSnapPoint(
            null
        );

        removeSnapMarker();

        cancelLotButton.style.display =
            'none';

        confirmLotButton.style.display =
            'none';

        undoLotPointButton.style.display =
            'none';

        if (lotDetailsPanel) {

            lotDetailsPanel.style.display =
                'flex';
        }
    }
);

    // =========================
    // UNDO LAST LOT POINT
    // =========================

    undoLotPointButton?.addEventListener(
        'click',
        () => {

            const drawPolygon =
                getDrawPolygon();

            if (
                !drawPolygon ||
                !drawPolygon._markers ||
                drawPolygon._markers.length ===
                    0
            ) {
                return;
            }

            drawPolygon
                .deleteLastVertex();

        }
    );

    // =========================
    // SNAP VISUAL INDICATOR
    // =========================

    map.on(
        'mousemove',
        event => {

            const drawPolygon =
                getDrawPolygon();

            if (!drawPolygon) {
                return;
            }

            const snapPoint =
                findSnapPoint(
                    event.latlng
                );

            setCurrentDrawSnapPoint(
                snapPoint || null
            );

            if (snapPoint) {

                showSnapMarker(
                    snapPoint
                );

            } else {

                removeSnapMarker();

            }

        }
    );

    // =========================
    // CONFIRM LOT
    // =========================

    confirmLotButton?.addEventListener(
        'click',
        () => {

            const drawPolygon =
                getDrawPolygon();

            if (
                !drawPolygon ||
                !drawPolygon._poly
            ) {
                return;
            }

            const latlngs =
                drawPolygon
                    ._poly
                    .getLatLngs();

            if (
                latlngs.length < 3
            ) {

                alert(
                    'Draw at least three points.'
                );

                return;

            }

            const polygon =
                L.polygon(
                    latlngs,
                    {
                        color:
                            '#0098c7',

                        weight:
                            2,

                        fillOpacity:
                            0.15
                    }
                );

            if (
                overlapsExistingLot(
                    polygon
                )
            ) {

                alert(
                    'This lot overlaps with an existing lot.'
                );

                return;

            }

            drawPolygon.disable();

            if (drawPolygon._poly) {

                map.removeLayer(
                    drawPolygon._poly
                );

            }

            setNewLotPolygon(
                polygon
            );

            drawnItems.addLayer(
                polygon
            );

            if (
                polygon.editing &&
                typeof polygon
                    .editing
                    .enable ===
                    'function'
            ) {

                polygon.editing.enable();

                enableVertexSnapping(
                    polygon
                );

            }

            setDrawPolygon(
                null
            );

            setCurrentDrawSnapPoint(
                null
            );

            removeSnapMarker();

            cancelLotButton.style.display =
                'none';

            confirmLotButton.style.display =
                'none';

            undoLotPointButton.style.display =
                'none';

            if (lotDetailsPanel) {

                lotDetailsPanel.style.display =
                    'flex';

            }

        }
    );

    // =========================
    // CANCEL WHILE DRAWING
    // =========================

    cancelLotButton?.addEventListener(
        'click',
        () => {

            resetLotCreation();

        }
    );

    // =========================
    // CANCEL FROM DETAILS PANEL
    // =========================

    cancelLotDetails?.addEventListener(
        'click',
        () => {

            resetLotCreation();

        }
    );

    // =========================
    // SAVE LOT
    // =========================

    saveLotButton?.addEventListener(
        'click',
        async () => {

            const newLotPolygon =
                getNewLotPolygon();

            if (!newLotPolygon) {

                alert(
                    'Please draw a lot first.'
                );

                return;

            }

            if (
                overlapsExistingLot(
                    newLotPolygon
                )
            ) {

                alert(
                    'This lot overlaps with an existing lot.'
                );

                return;

            }

            const coordinates =
                newLotPolygon
                    .getLatLngs()[0]
                    .map(
                        point => ({
                            lat:
                                point.lat,

                            lng:
                                point.lng
                        })
                    );

            const formData =
                new FormData();

            formData.append(
                'lot_tag',
                document
                    .getElementById(
                        'lot-tag'
                    )
                    .value
            );

            formData.append(
                'lot_name',
                document
                    .getElementById(
                        'lot-name'
                    )
                    .value
            );

            formData.append(
                'description',
                document
                    .getElementById(
                        'lot-description'
                    )
                    .value
            );

            formData.append(
                'status',
                document
                    .getElementById(
                        'lot-status'
                    )
                    .value
            );

            coordinates.forEach(
                (point, index) => {

                    formData.append(
                        `coordinates[${index}][lat]`,
                        point.lat
                    );

                    formData.append(
                        `coordinates[${index}][lng]`,
                        point.lng
                    );

                }
            );

            getViewpoints().forEach(
                (
                    viewpoint,
                    index
                ) => {

                    formData.append(
                        `viewpoints[${index}][lat]`,
                        viewpoint.lat
                    );

                    formData.append(
                        `viewpoints[${index}][lng]`,
                        viewpoint.lng
                    );

                    if (
                        viewpoint.image
                    ) {

                        formData.append(
                            `viewpoints[${index}][image]`,
                            viewpoint.image
                        );

                    }

                }
            );

            const response =
                await fetch(
                    '/lots',
                    {
                        method:
                            'POST',

                        headers: {
                            'X-CSRF-TOKEN':
                                document
                                    .querySelector(
                                        'meta[name="csrf-token"]'
                                    )
                                    .getAttribute(
                                        'content'
                                    ),

                            'Accept':
                                'application/json'
                        },

                        body:
                            formData
                    }
                );

            const contentType =
                response.headers.get(
                    'content-type'
                ) ?? '';

            if (
                !contentType.includes(
                    'application/json'
                )
            ) {

                console.error(
                    'SAVE LOT FAILED: Expected JSON but received:',
                    await response.text()
                );

                alert(
                    'The server returned an invalid response while saving the lot.'
                );

                return;
            }

            const result =
                await response.json();

            if (!response.ok) {

    console.error(
        'SAVE LOT FAILED:',
        result
    );

    if (
        response.status === 422 &&
        result.errors
    ) {

        const firstError =
            Object.values(
                result.errors
            )[0]?.[0];

        alert(
            firstError ??
            'The lot details are invalid.'
        );

        return;
    }

    alert(
        'Failed to save lot.'
    );

    return;
}

            drawnItems.removeLayer(
                newLotPolygon
            );

            if (
                newLotPolygon.editing &&
                newLotPolygon.editing
                    .enabled()
            ) {

                newLotPolygon.editing
                    .disable();

            }

            await loadExistingLots();

            setNewLotPolygon(
                null
            );

            clearViewpoints();

            if (lotDetailsPanel) {

                lotDetailsPanel.style.display =
                    'none';

            }

            createLotButton.style.display =
                'block';

            document
                .getElementById(
                    'lot-tag'
                )
                .value = '';

            document
                .getElementById(
                    'lot-name'
                )
                .value = '';

            document
                .getElementById(
                    'lot-description'
                )
                .value = '';

            alert(
                'Lot saved successfully.'
            );

        }
    );

    return {
    resetLotCreation,
    startLotDrawing
};

};
