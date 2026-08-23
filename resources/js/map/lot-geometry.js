import L from 'leaflet';
import * as turf from '@turf/turf';

const SNAP_DISTANCE = 2;
const OVERLAP_TOLERANCE = 0.1;

export const createLotGeometry = (
    map,
    existingLots
) => {

    let snapMarker = null;

    // =========================
    // REMOVE SNAP MARKER
    // =========================

    const removeSnapMarker = () => {

        if (!snapMarker) {
            return;
        }

        map.removeLayer(
            snapMarker
        );

        snapMarker = null;

    };

    // =========================
    // SHOW SNAP MARKER
    // =========================

    const showSnapMarker = (
        snapPoint
    ) => {

        if (!snapMarker) {

            snapMarker =
                L.circleMarker(
                    snapPoint,
                    {
                        radius: 6,
                        color: '#ffffff',
                        weight: 2,
                        fillColor: '#0E5C17',
                        fillOpacity: 1,
                        interactive: false
                    }
                ).addTo(map);

            return;

        }

        snapMarker.setLatLng(
            snapPoint
        );

    };

    // =========================
    // FIND SNAP POINT
    // =========================

const findSnapPoint = (
    latlng,
    ignoreLotId = null
) => {

        const point =
            turf.point([
                latlng.lng,
                latlng.lat
            ]);

        let closestPoint = null;

        // SNAP TO EXISTING CORNERS

        for (const lot of existingLots) {
            if (
                ignoreLotId !== null &&
                lot.id === ignoreLotId
            ) {
                continue;
            }
            const coordinates =
                lot.polygon
                    .getLatLngs()[0];

            for (
                const vertex of coordinates
            ) {

                const vertexPoint =
                    turf.point([
                        vertex.lng,
                        vertex.lat
                    ]);

                const distance =
                    turf.distance(
                        point,
                        vertexPoint,
                        {
                            units: 'meters'
                        }
                    );

                if (
                    distance <=
                    SNAP_DISTANCE
                ) {

                    return L.latLng(
                        vertex.lat,
                        vertex.lng
                    );

                }

            }

        }

        // SNAP TO EXISTING EDGES

        let closestDistance =
            SNAP_DISTANCE;

        for (const lot of existingLots) {
            if (
                ignoreLotId !== null &&
                lot.id === ignoreLotId
            ) {
                continue;
            }
            const feature =
                lot.polygon.toGeoJSON();

            const boundary =
                turf.polygonToLine(
                    feature
                );

            const snapped =
                turf.nearestPointOnLine(
                    boundary,
                    point,
                    {
                        units: 'meters'
                    }
                );

            const distance =
                turf.distance(
                    point,
                    snapped,
                    {
                        units: 'meters'
                    }
                );

            if (
                distance <=
                closestDistance
            ) {

                closestDistance =
                    distance;

                const coordinates =
                    snapped.geometry
                        .coordinates;

                closestPoint =
                    L.latLng(
                        coordinates[1],
                        coordinates[0]
                    );

            }

        }

        return closestPoint;

    };

    // =========================
    // CHECK LOT OVERLAP
    // =========================

    const overlapsExistingLot = (
        polygon,
        ignoreLotId = null
    ) => {

        const newLotFeature =
            polygon.toGeoJSON();

        const adjustedNewLot =
            turf.buffer(
                newLotFeature,
                -OVERLAP_TOLERANCE,
                {
                    units: 'meters'
                }
            );

        if (!adjustedNewLot) {
            return false;
        }

        return existingLots.some(
            lot => {

                if (
                    ignoreLotId !== null &&
                    lot.id === ignoreLotId
                ) {
                    return false;
                }

                const existingLotFeature =
                    lot.polygon
                        .toGeoJSON();

                const adjustedExistingLot =
                    turf.buffer(
                        existingLotFeature,
                        -OVERLAP_TOLERANCE,
                        {
                            units: 'meters'
                        }
                    );

                if (
                    !adjustedExistingLot
                ) {
                    return false;
                }

                if (
                    turf.booleanOverlap(
                        adjustedNewLot,
                        adjustedExistingLot
                    )
                ) {
                    return true;
                }

                if (
                    turf.booleanWithin(
                        adjustedNewLot,
                        adjustedExistingLot
                    )
                ) {
                    return true;
                }

                if (
                    turf.booleanWithin(
                        adjustedExistingLot,
                        adjustedNewLot
                    )
                ) {
                    return true;
                }

                return false;

            }
        );

    };

    // =========================
    // ENABLE VERTEX SNAPPING
    // =========================

const enableVertexSnapping = (
    polygon,
    ignoreLotId = null
) => {

        if (
            !polygon.editing ||
            !polygon.editing
                ._verticesHandlers
        ) {
            return;
        }

        const attachSnapping = () => {

            polygon.editing
                ._verticesHandlers
                .forEach(
                    handler => {

                        handler._markers
                            .forEach(
                                marker => {

                                    if (
                                        marker
                                            ._snapEnabled
                                    ) {
                                        return;
                                    }

                                    marker
                                        ._snapEnabled =
                                        true;

                                    marker.on(
                                        'drag',
                                        () => {

                                            const currentLatLng =
                                                marker
                                                    .getLatLng();

                                            const snapPoint =
                                                findSnapPoint(
                                                    currentLatLng,
                                                    ignoreLotId
                                                );

                                            if (
                                                !snapPoint
                                            ) {

                                                removeSnapMarker();

                                                return;

                                            }

                                            marker.setLatLng(
                                                snapPoint
                                            );

                                            if (
                                                marker
                                                    ._origLatLng
                                            ) {

                                                marker
                                                    ._origLatLng
                                                    .lat =
                                                    snapPoint.lat;

                                                marker
                                                    ._origLatLng
                                                    .lng =
                                                    snapPoint.lng;

                                            }

                                            showSnapMarker(
                                                snapPoint
                                            );

                                            polygon.redraw();

                                        }
                                    );

                                    marker.on(
                                        'dragend',
                                        () => {

                                            removeSnapMarker();

                                        }
                                    );

                                }
                            );

                    }
                );

        };

        attachSnapping();

        polygon.on(
            'edit',
            () => {

                attachSnapping();

            }
        );

    };

    return {
        findSnapPoint,
        overlapsExistingLot,
        enableVertexSnapping,
        removeSnapMarker,
        showSnapMarker
    };

};