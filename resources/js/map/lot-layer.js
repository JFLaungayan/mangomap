import L from 'leaflet';

export const createLotPolygon = lot => {
    const coordinates = typeof lot.coordinates === 'string'
        ? JSON.parse(lot.coordinates)
        : lot.coordinates;

    const points = coordinates.map(point => L.latLng(
        Number(point.lat ?? point[0]),
        Number(point.lng ?? point[1]),
    ));

    return L.polygon(points, {
        color: '#4d96d1',
        weight: 2.5,
        opacity: 0,
        fillColor: '#4d96d1',
        fillOpacity: 0,
    });
};

export const createLotMarker = (lot, polygon) => {
    const center = polygon.getBounds().getCenter();
    const icon = L.divIcon({
        className: 'lot-map-pin',
        html: `
            <svg viewBox="0 0 60 78" class="lot-pin-svg">
                <path d="M30 2 C14 2 3 14 3 30 C3 49 30 76 30 76 C30 76 57 49 57 30 C57 14 46 2 30 2 Z"
                    fill="#4d96d1" stroke="#ffffff" stroke-width="3" />
                <circle cx="30" cy="29" r="17" fill="#ffffff" />
                <text x="30" y="34" text-anchor="middle" font-size="12"
                    font-weight="700" fill="#1f3242">${lot.lot_tag}</text>
            </svg>`,
        iconSize: [46, 60],
        iconAnchor: [23, 60],
    });

    return L.marker(center, { icon });
};
