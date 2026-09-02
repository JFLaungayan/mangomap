import L from 'leaflet';
import * as turf from '@turf/turf';

export const setupViewpoints = ({
    map,
    getNewLotPolygon,
    openViewpointPanorama
}) => {

    const addViewpointButton =
        document.getElementById(
            'add-lot-viewpoint'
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

    let placingViewpoint = false;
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
                    <div class="d-flex align-items-center gap-2">
                        <span class="material-icons">three_sixty</span>
                        <div>
                            <div class="fw-semibold">Viewpoint ${index + 1}</div>
                            <div class="text-muted small">
                                ${Number(coordinates.lat).toFixed(7)},
                                ${Number(coordinates.lng).toFixed(7)}
                            </div>
                        </div>
                    </div>
                `;

                savedViewpointList.appendChild(item);

            }
        );

    };

    // =========================
    // SHOW SAVED VIEWPOINTS
    // =========================

    const showLotViewpoints = (
        lotObject
    ) => {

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
                    <div class="d-flex align-items-center gap-2">

                        <span class="material-icons">
                            three_sixty
                        </span>

                        <div class="flex-grow-1">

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

                        <button
                            type="button"
                            class="btn btn-sm btn-outline-danger remove-viewpoint"
                            data-index="${index}"
                        >
                            <span class="material-icons">
                                delete
                            </span>
                        </button>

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

                alert(
                    'Please confirm the lot shape first.'
                );

                return;

            }

            if (
                newLotPolygon.editing &&
                newLotPolygon.editing.enabled()
            ) {

                newLotPolygon
                    .editing
                    .disable();

            }

            placingViewpoint =
                true;

            addViewpointButton.disabled =
                true;

            map.getContainer()
                .style.cursor =
                'crosshair';

        }
    );

    // =========================
    // PLACE VIEWPOINT
    // =========================

    map.on(
        'click',
        event => {

            if (!placingViewpoint) {
                return;
            }

            const newLotPolygon =
                getNewLotPolygon();

            if (!newLotPolygon) {
                return;
            }

            const latlng =
                event.latlng;

            const viewpointPoint =
                turf.point([
                    latlng.lng,
                    latlng.lat
                ]);

            const lotFeature =
                newLotPolygon
                    .toGeoJSON();

            const insideLot =
                turf.booleanPointInPolygon(
                    viewpointPoint,
                    lotFeature
                );

            if (!insideLot) {

                alert(
                    'The viewpoint must be inside or on the edge of the lot.'
                );

                return;

            }

            const viewpointMarker =
                L.marker(
                    latlng,
                    {
                        icon:
                            createViewpointIcon()
                    }
                )
                .addTo(map);

            const viewpoint = {
                marker:
                    viewpointMarker,

                lat:
                    latlng.lat,

                lng:
                    latlng.lng,

                image:
                    null
            };

            viewpoints.push(
                viewpoint
            );

            placingViewpoint =
                false;

            addViewpointButton.disabled =
                false;

            map.getContainer()
                .style.cursor =
                '';

            updateViewpointList();

            viewpointMarker.on(
                'click',
                event => {

                    L.DomEvent
                        .stopPropagation(
                            event
                        );

                    selectViewpointImage(
                        viewpoint
                    );

                }
            );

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
        setLotViewpointsEditing,
        getLotViewpointCoordinates,
        getViewpoints,
        clearViewpoints
    };

};
