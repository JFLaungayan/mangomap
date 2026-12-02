import L from 'leaflet';

export const createSnapIndicator = map => {
    let marker = null;

    const clear = () => {
        if (!marker) return;
        map.removeLayer(marker);
        marker = null;
    };

    const show = point => {
        if (!marker) {
            marker = L.circleMarker(point, {
                radius: 6,
                color: '#ffffff',
                weight: 2,
                fillColor: '#0E5C17',
                fillOpacity: 1,
                interactive: false,
            }).addTo(map);
            return;
        }
        marker.setLatLng(point);
    };

    return { clear, show };
};

export const attachVertexSnapping = ({ polygon, findSnapPoint, showSnapPoint, clearSnapPoint, ignoreLotId = null }) => {
    if (!polygon.editing?._verticesHandlers) return;

    const attachHandlers = () => {
        polygon.editing._verticesHandlers.forEach(handler => {
            handler._markers.forEach(marker => {
                if (marker._snapEnabled) return;
                marker._snapEnabled = true;

                marker.on('drag', () => {
                    const snapPoint = findSnapPoint(marker.getLatLng(), ignoreLotId);
                    if (!snapPoint) {
                        clearSnapPoint();
                        return;
                    }

                    marker.setLatLng(snapPoint);
                    if (marker._origLatLng) {
                        marker._origLatLng.lat = snapPoint.lat;
                        marker._origLatLng.lng = snapPoint.lng;
                    }
                    showSnapPoint(snapPoint);
                    polygon.redraw();
                });

                marker.on('dragend', clearSnapPoint);
            });
        });
    };

    attachHandlers();
    polygon.on('edit', attachHandlers);
};
