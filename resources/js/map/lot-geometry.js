import L from 'leaflet';
import * as turf from '@turf/turf';
import { attachVertexSnapping, createSnapIndicator } from './lot-snapping.js';

const SNAP_DISTANCE = 2;
const OVERLAP_TOLERANCE = 0.1;

export const createLotGeometry = (
    map,
    existingLots
) => {

    const snapIndicator = createSnapIndicator(map);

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

const enableVertexSnapping = (polygon, ignoreLotId = null) => attachVertexSnapping({
    polygon,
    findSnapPoint,
    showSnapPoint: snapIndicator.show,
    clearSnapPoint: snapIndicator.clear,
    ignoreLotId,
});

    return {
        findSnapPoint,
        overlapsExistingLot,
        enableVertexSnapping,
        removeSnapMarker: snapIndicator.clear,
        showSnapMarker: snapIndicator.show
    };

};
