import L from 'leaflet';

export const createCoordinatePreview = drawnItems => {
    let polygon = null;
    let markers = [];

    const clear = () => {
        if (polygon) drawnItems.removeLayer(polygon);
        polygon = null;
        markers.forEach(marker => drawnItems.removeLayer(marker));
        markers = [];
    };

    const render = coordinates => {
        clear();

        coordinates.forEach(coordinate => {
            const marker = L.circleMarker(coordinate, {
                radius: 6,
                weight: 2,
                fillOpacity: 1,
                color: '#ffffff',
                fillColor: '#4d96d1',
            });
            drawnItems.addLayer(marker);
            markers.push(marker);
        });

        if (coordinates.length < 2) return;

        polygon = L.polygon(coordinates, {
            color: '#4d96d1',
            fillColor: '#4d96d1',
            weight: 2.5,
            fillOpacity: 0.15,
        });
        drawnItems.addLayer(polygon);
    };

    return { clear, render };
};
