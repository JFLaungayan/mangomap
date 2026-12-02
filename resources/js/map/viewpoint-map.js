import L from 'leaflet';
import * as turf from '@turf/turf';

export const createViewpointIcon = () => L.divIcon({
    className: 'viewpoint-map-pin',
    html: '<div class="viewpoint-pin"><span class="material-icons">photo_camera</span></div>',
    iconSize: [36, 46],
    iconAnchor: [18, 46],
});

export const setupViewpointMap = ({ map, openPanorama, renderList }) => {
    const createSavedViewpointMarker = viewpoint => {
        const coordinates = typeof viewpoint.coordinates === 'string'
            ? JSON.parse(viewpoint.coordinates)
            : viewpoint.coordinates;
        const marker = L.marker(
            [Number(coordinates.lat), Number(coordinates.lng)],
            { icon: createViewpointIcon(), draggable: false },
        ).addTo(map);

        marker.savedViewpoint = viewpoint;
        marker.on('click', event => {
            L.DomEvent.stopPropagation(event);
            openPanorama(viewpoint);
        });
        return marker;
    };

    const showLotViewpoints = lotObject => {
        if (lotObject.viewpointMarkers.length > 0) {
            renderList(lotObject);
            return;
        }

        (lotObject.lot.viewpoints ?? []).forEach(viewpoint => {
            lotObject.viewpointMarkers.push(createSavedViewpointMarker(viewpoint));
        });
        renderList(lotObject);
    };

    const hideLotViewpoints = lotObject => {
        lotObject.viewpointMarkers.forEach(marker => {
            if (map.hasLayer(marker)) map.removeLayer(marker);
        });
        lotObject.viewpointMarkers = [];
    };

    const setLotViewpointsEditing = (lotObject, editing) => {
        lotObject.viewpointMarkers.forEach(marker => {
            if (editing) marker.dragging.enable();
            else marker.dragging.disable();

            marker.off('drag');
            marker.off('dragend');
            if (!editing) return;

            marker.on('drag', () => {
                const lotFeature = lotObject.polygon.toGeoJSON();
                const position = marker.getLatLng();
                const point = turf.point([position.lng, position.lat]);

                if (!turf.booleanPointInPolygon(point, lotFeature)) {
                    const clipped = turf.nearestPointOnLine(
                        turf.polygonToLine(lotFeature),
                        point,
                    );
                    marker.setLatLng([
                        clipped.geometry.coordinates[1],
                        clipped.geometry.coordinates[0],
                    ]);
                }
            });

            marker.on('dragend', () => {
                const position = marker.getLatLng();
                marker.savedViewpoint.coordinates = {
                    lat: position.lat,
                    lng: position.lng,
                };
                renderList(lotObject);
            });
        });
    };

    const getLotViewpointCoordinates = lotObject => lotObject.viewpointMarkers.map(marker => {
        const position = marker.getLatLng();
        return {
            id: marker.savedViewpoint.id,
            lat: position.lat,
            lng: position.lng,
        };
    });

    return {
        createSavedViewpointMarker,
        showLotViewpoints,
        hideLotViewpoints,
        setLotViewpointsEditing,
        getLotViewpointCoordinates,
    };
};
