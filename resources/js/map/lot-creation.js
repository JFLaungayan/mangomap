import { createLot } from '../lots/api.js';

export const setupLotCreation = ({
    drawnItems,

    getNewLotPolygon,
    setNewLotPolygon,
    overlapsExistingLot,

    getViewpoints,
    clearViewpoints,

    loadExistingLots,

    elements: {
        createLotButton,
        cancelLotDetails,
        saveLotButton,
        lotDetailsPanel
    }
}) => {

    const resetLotCreation = () => {
        drawnItems.clearLayers();
        clearViewpoints();
        setNewLotPolygon(null);

        if (lotDetailsPanel) {
            lotDetailsPanel.style.display = 'none';
        }
    };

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
                    'Enter coordinates for the lot boundary first.'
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
                'tree_count',
                document
                    .getElementById(
                        'lot-tree-count'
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

            const response = await createLot(formData);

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
                    'lot-tree-count'
                )
                .value = '0';
                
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

    return { resetLotCreation };

};
