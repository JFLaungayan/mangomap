import L from 'leaflet';
import * as turf from '@turf/turf';
import {
    setButtonLoading
} from '../button-loading';

export const setupViewpoints = ({
    map,
    getNewLotPolygon,
    getSelectedLot,
    reloadSelectedLot,
    openViewpointPanorama
}) => {

    const addViewpointButton =
        document.getElementById(
            'add-lot-viewpoint'
        );
    const newLotViewpointForm =
    document.getElementById(
        'new-lot-viewpoint-form'
    );

const newLotViewpointLat =
    document.getElementById(
        'new-lot-viewpoint-lat'
    );

const newLotViewpointLng =
    document.getElementById(
        'new-lot-viewpoint-lng'
    );

const newLotViewpointImage =
    document.getElementById(
        'new-lot-viewpoint-image'
    );

const saveNewLotViewpointButton =
    document.getElementById(
        'save-new-lot-viewpoint'
    );

const cancelNewLotViewpointButton =
    document.getElementById(
        'cancel-new-lot-viewpoint'
    );
    const addExistingViewpointButton =
        document.getElementById(
            'add-existing-lot-viewpoint'
        );
    const viewpointList =
        document.getElementById(
            'lot-viewpoints-list'
        );

    const noViewpoints =
        document.getElementById(
            'no-viewpoints'
        );

    const savedViewpointList =
        document.getElementById(
            'view-lot-viewpoints-list'
        );
const newViewpointForm =
    document.getElementById(
        'new-viewpoint-form'
    );

const newViewpointLat =
    document.getElementById(
        'new-viewpoint-lat'
    );

const newViewpointLng =
    document.getElementById(
        'new-viewpoint-lng'
    );

const cancelNewViewpointButton =
    document.getElementById(
        'cancel-new-viewpoint'
    );

const newViewpointImage =
    document.getElementById(
        'new-viewpoint-image'
    );

const saveNewViewpointButton =
    document.getElementById(
        'save-new-viewpoint'
    );
    let placingViewpoint = false;

    let placingExistingViewpoint = false;
    let viewpoints = [];

    // =========================
    // VIEWPOINT ICON
    // =========================

    const createViewpointIcon = () => {

        return L.divIcon({
            className: 'viewpoint-map-pin',

            html: `
                <div class="viewpoint-pin">
                    <span class="material-icons">
                        photo_camera
                    </span>
                </div>
            `,

            iconSize: [36, 46],
            iconAnchor: [18, 46]
        });

    };

    const renderSavedViewpointList = (
        lotObject
    ) => {

        if (!savedViewpointList) {
            return;
        }

        savedViewpointList.innerHTML = '';

        const savedViewpoints =
            lotObject.lot.viewpoints ?? [];

        savedViewpoints.forEach(
            (viewpoint, index) => {

                const coordinates =
                    typeof viewpoint.coordinates === 'string'
                        ? JSON.parse(viewpoint.coordinates)
                        : viewpoint.coordinates;

                const item =
                    document.createElement('div');

                item.className =
                    'lot-viewpoint-item';

item.innerHTML = `
    <div class="lot-saved-viewpoint">

        <div class="lot-saved-viewpoint-info">

            <span class="material-icons">
                three_sixty
            </span>

            <div>
                <div class="fw-semibold">
                    Viewpoint ${index + 1}
                </div>

                <div class="text-muted small">
                    ${Number(coordinates.lat).toFixed(7)},
                    ${Number(coordinates.lng).toFixed(7)}
                </div>
            </div>

        </div>

        <div class="lot-saved-viewpoint-actions">

<button
    type="button"
    class="btn viewpoint-action-button viewpoint-view-button view-saved-viewpoint"
    data-index="${index}"
>
    <span class="material-icons">
        visibility
    </span>
    View
</button>

<button
    type="button"
    class="btn viewpoint-action-button viewpoint-delete-button delete-saved-viewpoint"
    data-index="${index}"
>
    <span class="material-icons">
        delete
    </span>
    Delete
</button>

        </div>

    </div>
`;

                savedViewpointList.appendChild(item);

            }
        );

    };
savedViewpointList?.addEventListener(
    'click',
    async event => {

        const selectedLot =
            getSelectedLot();

        if (!selectedLot) {
            return;
        }

        // =========================
        // VIEW VIEWPOINT
        // =========================

        const viewButton =
            event.target.closest(
                '.view-saved-viewpoint'
            );

        if (viewButton) {

            const index =
                Number(
                    viewButton.dataset.index
                );

            const viewpoint =
                selectedLot
                    .lot
                    .viewpoints?.[index];

            if (!viewpoint) {
                return;
            }

            openViewpointPanorama(
                viewpoint
            );

            return;
        }

        // =========================
        // DELETE VIEWPOINT
        // =========================

        const deleteButton =
            event.target.closest(
                '.delete-saved-viewpoint'
            );

        if (!deleteButton) {
            return;
        }

        const index =
            Number(
                deleteButton.dataset.index
            );

        const viewpoint =
            selectedLot
                .lot
                .viewpoints?.[index];

        if (!viewpoint) {
            return;
        }

        const confirmation =
            await Swal.fire({
                icon: 'warning',

                title:
                    'Delete Viewpoint?',

                text:
                    'This action cannot be undone.',

                showCancelButton:
                    true,

                confirmButtonText:
                    'Delete',

                cancelButtonText:
                    'Cancel',

                confirmButtonColor:
                    '#dc3545',

                reverseButtons:
                    true
            });

        if (
            !confirmation.isConfirmed
        ) {
            return;
        }

        setButtonLoading(
            deleteButton,
            true,
            'Deleting...'
        );

        let response;

        try {

            response =
                await fetch(
                    `/map/lots/${selectedLot.id}/viewpoints/${viewpoint.id}`,
                    {
                        method:
                            'DELETE',

                        headers: {
                            'X-CSRF-TOKEN':
                                document
                                    .querySelector(
                                        'meta[name="csrf-token"]'
                                    )
                                    .getAttribute(
                                        'content'
                                    ),

                            Accept:
                                'application/json',

                            'X-Requested-With':
                                'XMLHttpRequest'
                        }
                    }
                );

        } catch (error) {

            console.error(
                'VIEWPOINT DELETE FAILED:',
                error
            );

            setButtonLoading(
                deleteButton,
                false
            );

            window.showErrorNotification(
                'The viewpoint could not be deleted.'
            );

            return;
        }

        let result = {};

        try {

            result =
                await response.json();

        } catch {
            //
        }

        if (!response.ok) {

            setButtonLoading(
                deleteButton,
                false
            );

            window.showErrorNotification(
                result.message ||
                'The viewpoint could not be deleted.'
            );

            return;
        }

        // Remove marker from map
        const marker =
            selectedLot
                .viewpointMarkers?.[index];

        if (
            marker &&
            map.hasLayer(marker)
        ) {

            map.removeLayer(
                marker
            );

        }

        selectedLot
            .viewpointMarkers
            .splice(
                index,
                1
            );

        // Remove viewpoint locally
        selectedLot
            .lot
            .viewpoints
            .splice(
                index,
                1
            );

        // Refresh list immediately
        renderSavedViewpointList(
            selectedLot
        );

        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',

            title:
                result.message ||
                'Viewpoint deleted successfully.',

            showConfirmButton:
                false,

            timer:
                2500,

            timerProgressBar:
                true,

            showClass: {
                popup: ''
            },

            hideClass: {
                popup: ''
            }
        });

    }
);
    // =========================
    // SHOW SAVED VIEWPOINTS
    // =========================

const showLotViewpoints = (
    lotObject
) => {

    if (
        lotObject.viewpointMarkers.length > 0
    ) {
        renderSavedViewpointList(
            lotObject
        );

        return;
    }

        const savedViewpoints =
            lotObject.lot.viewpoints ?? [];

        savedViewpoints.forEach(
            viewpoint => {

                let coordinates =
                    viewpoint.coordinates;

                if (
                    typeof coordinates ===
                    'string'
                ) {
                    coordinates =
                        JSON.parse(
                            coordinates
                        );
                }

                const marker =
                    L.marker(
                        [
                            Number(
                                coordinates.lat
                            ),
                            Number(
                                coordinates.lng
                            )
                        ],
                        {
                            icon:
                                createViewpointIcon(),
                            draggable: false
                        }
                    )
                    .addTo(map);

                marker.on(
                    'click',
                    event => {

                        L.DomEvent
                            .stopPropagation(
                                event
                            );

                        openViewpointPanorama(
                            viewpoint
                        );

                    }
                );

                lotObject
                    .viewpointMarkers
                    .push(marker);

                marker.savedViewpoint =
                    viewpoint;

            }
        );

        renderSavedViewpointList(
            lotObject
        );

    };

    const hideLotViewpoints = (
    lotObject
) => {

    lotObject
        .viewpointMarkers
        .forEach(
            marker => {

                if (
                    map.hasLayer(
                        marker
                    )
                ) {

                    map.removeLayer(
                        marker
                    );

                }

            }
        );

    lotObject.viewpointMarkers = [];

};

    const setLotViewpointsEditing = (
        lotObject,
        editing
    ) => {

        lotObject.viewpointMarkers.forEach(
            marker => {

                if (editing) {
                    marker.dragging.enable();
                } else {
                    marker.dragging.disable();
                }

                marker.off('drag');
                marker.off('dragend');

                if (!editing) {
                    return;
                }

                marker.on('drag', () => {

                    const lotFeature =
                        lotObject.polygon.toGeoJSON();

                    const latlng = marker.getLatLng();
                    const point = turf.point([
                        latlng.lng,
                        latlng.lat
                    ]);

                    if (
                        !turf.booleanPointInPolygon(
                            point,
                            lotFeature
                        )
                    ) {

                        const clipped =
                            turf.nearestPointOnLine(
                                turf.polygonToLine(
                                    lotFeature
                                ),
                                point
                            );

                        marker.setLatLng([
                            clipped.geometry.coordinates[1],
                            clipped.geometry.coordinates[0]
                        ]);

                    }

                });

                marker.on('dragend', () => {

                    const latlng = marker.getLatLng();

                    marker.savedViewpoint.coordinates = {
                        lat: latlng.lat,
                        lng: latlng.lng
                    };

                    renderSavedViewpointList(
                        lotObject
                    );

                });

            }
        );

    };

    const getLotViewpointCoordinates = (
        lotObject
    ) => lotObject.viewpointMarkers.map(
        marker => {
            const latlng = marker.getLatLng();

            return {
                id: marker.savedViewpoint.id,
                lat: latlng.lat,
                lng: latlng.lng
            };
        }
    );

    // =========================
    // UPDATE VIEWPOINT LIST
    // =========================

    const updateViewpointList = () => {

        if (!viewpointList) {
            return;
        }

        viewpointList
            .querySelectorAll(
                '.lot-viewpoint-item'
            )
            .forEach(
                item => item.remove()
            );

        if (
            viewpoints.length === 0
        ) {

            if (noViewpoints) {
                noViewpoints.style.display =
                    'flex';
            }

            return;

        }

        if (noViewpoints) {
            noViewpoints.style.display =
                'none';
        }

        viewpoints.forEach(
            (viewpoint, index) => {

                const item =
                    document.createElement(
                        'div'
                    );

                item.className =
                    'lot-viewpoint-item';

item.innerHTML = `
    <div class="lot-saved-viewpoint">

        <div class="lot-saved-viewpoint-info">

            <span class="material-icons">
                three_sixty
            </span>

            <div>
                <div class="fw-semibold">
                    Viewpoint ${index + 1}
                </div>

                <div class="text-muted small">
                    ${
                        viewpoint.image
                            ? viewpoint.image.name
                            : 'No image attached'
                    }
                </div>
            </div>

        </div>

        <div class="lot-saved-viewpoint-actions">

            <button
                type="button"
                class="btn btn-danger btn-sm remove-viewpoint"
                data-index="${index}"
            >
                <span class="material-icons">
                    close
                </span>

                Remove
            </button>

        </div>

    </div>
`;

                viewpointList.appendChild(
                    item
                );

            }
        );

    };

    // =========================
    // SELECT IMAGE
    // =========================

    const selectViewpointImage = (
        viewpoint
    ) => {

        const input =
            document.createElement(
                'input'
            );

        input.type = 'file';
        input.accept = 'image/*';

        input.addEventListener(
            'change',
            () => {

                const file =
                    input.files[0];

                if (!file) {
                    return;
                }

                viewpoint.image =
                    file;

                updateViewpointList();

            }
        );

        input.click();

    };

    // =========================
    // ADD VIEWPOINT
    // =========================

addViewpointButton?.addEventListener(
    'click',
    () => {

        const newLotPolygon =
            getNewLotPolygon();

        if (!newLotPolygon) {

            window.showErrorNotification(
                'Please confirm the lot shape first.'
            );

            return;
        }

        placingViewpoint =
            true;

        newLotViewpointLat.value =
            '';

        newLotViewpointLng.value =
            '';

        newLotViewpointImage.value =
            '';

        newLotViewpointForm.style.display =
            'block';

        map.getContainer()
            .classList.add(
                'placing-viewpoint'
            );
    }
);

cancelNewLotViewpointButton
    ?.addEventListener(
        'click',
        () => {

            placingViewpoint =
                false;

            newLotViewpointLat.value =
                '';

            newLotViewpointLng.value =
                '';

            newLotViewpointImage.value =
                '';

            newLotViewpointForm.style.display =
                'none';

            map.getContainer()
                .classList.remove(
                    'placing-viewpoint'
                );
        }
    );
addExistingViewpointButton
    ?.addEventListener(
        'click',
        () => {

            const selectedLot =
                getSelectedLot();

            if (!selectedLot) {
                return;
            }

            placingExistingViewpoint =
                true;

newViewpointLat.value =
    '';

newViewpointLng.value =
    '';

newViewpointImage.value =
    '';

newViewpointForm.style.display =
    'block';

map.getContainer()
    .classList.add(
        'placing-viewpoint'
    );

        }
    );

    cancelNewViewpointButton
    ?.addEventListener(
        'click',
        () => {

            placingExistingViewpoint =
                false;

newViewpointLat.value =
    '';

newViewpointLng.value =
    '';

newViewpointImage.value =
    '';

newViewpointForm.style.display =
    'none';

map.getContainer()
    .classList.remove(
        'placing-viewpoint'
    );

        }
    );

// =========================
// SAVE EXISTING VIEWPOINT
// =========================

saveNewViewpointButton
    ?.addEventListener(
        'click',
        async () => {
            setButtonLoading(
                saveNewViewpointButton,
                true,
                'Saving...'
            );
            const selectedLot =
                getSelectedLot();

            if (!selectedLot) {
                return;
            }

            const lat =
                Number(
                    newViewpointLat.value
                );

            const lng =
                Number(
                    newViewpointLng.value
                );

if (
    !Number.isFinite(lat) ||
    !Number.isFinite(lng)
) {

    window.showErrorNotification(
        'Enter valid viewpoint coordinates.'
    );

    setButtonLoading(
        saveNewViewpointButton,
        false
    );

    return;
}

            const point =
                turf.point([
                    lng,
                    lat
                ]);

            const lotFeature =
                selectedLot
                    .polygon
                    .toGeoJSON();

if (
    !turf.booleanPointInPolygon(
        point,
        lotFeature
    )
) {

    window.showErrorNotification(
        "You can't put a viewpoint there."
    );

    setButtonLoading(
        saveNewViewpointButton,
        false
    );

    return;
}

            const image =
                newViewpointImage
                    .files[0];

if (!image) {

    window.showErrorNotification(
        'Select a 360 image first.'
    );

    setButtonLoading(
        saveNewViewpointButton,
        false
    );

    return;
}

            const formData =
                new FormData();

            formData.append(
                'lat',
                lat
            );

            formData.append(
                'lng',
                lng
            );

            formData.append(
                'image',
                image
            );

            const response =
                await fetch(
                    `/map/lots/${selectedLot.id}/viewpoints`,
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

                            Accept:
                                'application/json'
                        },

                        body:
                            formData
                    }
                );

            const result =
                await response.json();

if (!response.ok) {

    const firstError =
        result.errors
            ? Object.values(
                result.errors
            )[0]?.[0]
            : null;

    window.showErrorNotification(
        firstError ||
        result.message ||
        'The viewpoint could not be saved.'
    );

    setButtonLoading(
        saveNewViewpointButton,
        false
    );

    return;
}
placingExistingViewpoint =
    false;

newViewpointLat.value =
    '';

newViewpointLng.value =
    '';

newViewpointImage.value =
    '';

newViewpointForm.style.display =
    'none';

map.getContainer()
    .classList.remove(
        'placing-viewpoint'
    );

selectedLot.lot.viewpoints.push(
    result.viewpoint
);

let coordinates =
    result.viewpoint.coordinates;

if (
    typeof coordinates ===
    'string'
) {
    coordinates =
        JSON.parse(
            coordinates
        );
}

const marker =
    L.marker(
        [
            Number(
                coordinates.lat
            ),
            Number(
                coordinates.lng
            )
        ],
        {
            icon:
                createViewpointIcon(),
            draggable:
                false
        }
    )
    .addTo(map);

marker.savedViewpoint =
    result.viewpoint;

marker.on(
    'click',
    event => {

        L.DomEvent
            .stopPropagation(
                event
            );

        openViewpointPanorama(
            result.viewpoint
        );

    }
);

selectedLot
    .viewpointMarkers
    .push(
        marker
    );

renderSavedViewpointList(
    selectedLot
);

setButtonLoading(
    saveNewViewpointButton,
    false
);

        }
    );

map.on(
    'click',
    event => {

        if (
            !placingViewpoint &&
            !placingExistingViewpoint
        ) {
            return;
        }

        const latlng =
            event.latlng;

        const viewpointPoint =
            turf.point([
                latlng.lng,
                latlng.lat
            ]);

        // =========================
        // EXISTING LOT VIEWPOINT
        // =========================

        if (placingExistingViewpoint) {

            const selectedLot =
                getSelectedLot();

            if (!selectedLot) {
                return;
            }

            const lotFeature =
                selectedLot
                    .polygon
                    .toGeoJSON();

            const insideLot =
                turf.booleanPointInPolygon(
                    viewpointPoint,
                    lotFeature
                );

if (!insideLot) {

    window.showErrorNotification(
        "You can't put a viewpoint there."
    );

    return;
}

            newViewpointLat.value =
    latlng.lat.toFixed(7);

newViewpointLng.value =
    latlng.lng.toFixed(7);

return;
        }

        // =========================
        // NEW LOT VIEWPOINT
        // =========================

        const newLotPolygon =
            getNewLotPolygon();

        if (!newLotPolygon) {
            return;
        }

        const lotFeature =
            newLotPolygon
                .toGeoJSON();

        const insideLot =
            turf.booleanPointInPolygon(
                viewpointPoint,
                lotFeature
            );

if (!insideLot) {

    window.showErrorNotification(
        "You can't put a viewpoint there."
    );

    return;
}

newLotViewpointLat.value =
    latlng.lat.toFixed(7);

newLotViewpointLng.value =
    latlng.lng.toFixed(7);

return;

    }
);
saveNewLotViewpointButton
    ?.addEventListener(
        'click',
        () => {

            const newLotPolygon =
                getNewLotPolygon();

            if (!newLotPolygon) {
                return;
            }

            const lat =
                Number(
                    newLotViewpointLat.value
                );

            const lng =
                Number(
                    newLotViewpointLng.value
                );

            if (
                !Number.isFinite(lat) ||
                !Number.isFinite(lng)
            ) {

                window.showErrorNotification(
                    'Enter valid viewpoint coordinates.'
                );

                return;
            }

            const point =
                turf.point([
                    lng,
                    lat
                ]);

            const lotFeature =
                newLotPolygon.toGeoJSON();

            if (
                !turf.booleanPointInPolygon(
                    point,
                    lotFeature
                )
            ) {

                window.showErrorNotification(
                    "You can't put a viewpoint there."
                );

                return;
            }

            const image =
                newLotViewpointImage
                    .files[0];

            if (!image) {

                window.showErrorNotification(
                    'Select a 360 image first.'
                );

                return;
            }

            const marker =
                L.marker(
                    [
                        lat,
                        lng
                    ],
                    {
                        icon:
                            createViewpointIcon()
                    }
                )
                .addTo(map);

            viewpoints.push({
                marker,
                lat,
                lng,
                image
            });

            placingViewpoint =
                false;

            newLotViewpointLat.value =
                '';

            newLotViewpointLng.value =
                '';

            newLotViewpointImage.value =
                '';

            newLotViewpointForm.style.display =
                'none';

            map.getContainer()
                .classList.remove(
                    'placing-viewpoint'
                );

            updateViewpointList();
        }
    );
    // =========================
    // REMOVE VIEWPOINT
    // =========================

    viewpointList?.addEventListener(
        'click',
        event => {

            const button =
                event.target.closest(
                    '.remove-viewpoint'
                );

            if (!button) {
                return;
            }

            const index =
                Number(
                    button.dataset.index
                );

            const viewpoint =
                viewpoints[index];

            if (
                viewpoint?.marker
            ) {

                map.removeLayer(
                    viewpoint.marker
                );

            }

            viewpoints.splice(
                index,
                1
            );

            updateViewpointList();

        }
    );

    // =========================
    // CLEAR VIEWPOINTS
    // =========================

    const clearViewpoints = () => {

        viewpoints.forEach(
            viewpoint => {

                if (
                    viewpoint.marker &&
                    map.hasLayer(
                        viewpoint.marker
                    )
                ) {

                    map.removeLayer(
                        viewpoint.marker
                    );

                }

            }
        );

        viewpoints = [];

        placingViewpoint = false;

        if (addViewpointButton) {
            addViewpointButton.disabled =
                false;
        }

        map.getContainer()
            .style.cursor =
            '';

        updateViewpointList();

    };

    const getViewpoints = () => {
        return viewpoints;
    };

return {
    showLotViewpoints,
    hideLotViewpoints,
    setLotViewpointsEditing,
    getLotViewpointCoordinates,
    getViewpoints,
    clearViewpoints
};

};
