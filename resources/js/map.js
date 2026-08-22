import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import 'leaflet-draw';
import 'leaflet-draw/dist/leaflet.draw.css';
import * as turf from '@turf/turf'; 
import 'pannellum/build/pannellum.css';
const mapElement = document.getElementById('map');

if (mapElement) {

    // =========================
    // MAP
    // =========================

    const map = L.map('map', {
        zoomControl: false,
        maxZoom: 20
    }).setView([15.7314, 120.9302], 18);

    // =========================
    // CUSTOM ZOOM CONTROLS
    // =========================

    const zoomInButton = document.getElementById('map-zoom-in');
    const zoomOutButton = document.getElementById('map-zoom-out');

    zoomInButton?.addEventListener('click', () => {
        map.zoomIn();
    });

    zoomOutButton?.addEventListener('click', () => {
        map.zoomOut();
    });

    if (zoomInButton) {
        L.DomEvent.disableClickPropagation(zoomInButton);
    }

    if (zoomOutButton) {
        L.DomEvent.disableClickPropagation(zoomOutButton);
    }

    // =========================
    // MAPBOX SATELLITE
    // =========================

    L.tileLayer(
        `https://api.mapbox.com/styles/v1/mapbox/satellite-v9/tiles/{z}/{x}/{y}?access_token=${import.meta.env.VITE_MAPBOX_TOKEN}`,
        {
            maxZoom: 20
        }
    ).addTo(map);

    // =========================
    // MAP RESIZE
    // =========================

    const sidebar = document.getElementById('sidebar');

    sidebar?.addEventListener('transitionend', (event) => {

        if (event.propertyName === 'width') {
            map.invalidateSize();
        }

    });

    window.addEventListener('resize', () => {
        map.invalidateSize();
    });

    // =========================
    // LOT LAYERS
    // =========================

    const drawnItems = new L.FeatureGroup();
    map.addLayer(drawnItems);

    const existingLotItems = new L.FeatureGroup();
    map.addLayer(existingLotItems);

    const existingLots = [];
    let selectedLot = null;
    let editingExistingLot = false;

    // =========================
    // SNAP SETTINGS
    // =========================

    const SNAP_DISTANCE = 2; // meters
    let snapMarker = null;
    const removeSnapMarker = () => {
        if (!snapMarker) {
            return;
        }
        map.removeLayer(snapMarker);
        snapMarker = null;
    };

    // =========================
    // FIND SNAP POINT
    // =========================
    const findSnapPoint = (latlng) => {
        const point = turf.point([
            latlng.lng,
            latlng.lat
        ]);
        let closestPoint = null;

        // =========================
        // SNAP TO EXISTING CORNERS
        // =========================

        for (const lot of existingLots) {

            const coordinates = lot.polygon.getLatLngs()[0];

            for (const vertex of coordinates) {
                const vertexPoint = turf.point([
                    vertex.lng,
                    vertex.lat
                ]);
                const distance = turf.distance(
                    point,
                    vertexPoint,
                    {
                        units: 'meters'
                    }
                );

                if (distance <= SNAP_DISTANCE) {
                    return L.latLng(
                        vertex.lat,
                        vertex.lng
                    );
                }
            }
        }

        // =========================
        // SNAP TO EXISTING EDGES
        // =========================

        let closestDistance = SNAP_DISTANCE;

        for (const lot of existingLots) {

            const feature = lot.polygon.toGeoJSON();

            const boundary = turf.polygonToLine(feature);

            const snapped = turf.nearestPointOnLine(
                boundary,
                point,
                {
                    units: 'meters'
                }
            );

            const distance = turf.distance(
                point,
                snapped,
                {
                    units: 'meters'
                }
            );

            if (distance <= closestDistance) {
                closestDistance = distance;
                const coordinates = snapped.geometry.coordinates;

                closestPoint = L.latLng(
                    coordinates[1],
                    coordinates[0]
                );
            }
        }
        return closestPoint;
    };

    const showExistingLotBorders = () => {
        existingLots.forEach(lot => {
            // Show border
            lot.polygon.setStyle({
                opacity: 1,
                fillOpacity: 0.08
            });
            // Hide lot pin
            if (
                existingLotItems.hasLayer(
                    lot.marker
                )
            ) {
                existingLotItems.removeLayer(
                    lot.marker
                );
            }
        });
    };

    const hideExistingLotBorders = () => {
        existingLots.forEach(lot => {
            // Hide border
            lot.polygon.setStyle({
                opacity: 0,
                fillOpacity: 0
            });
            // Restore lot pin
            if (
                !existingLotItems.hasLayer(
                    lot.marker
                )
            ) {
                existingLotItems.addLayer(
                    lot.marker
                );
            }
        });
    };

// =========================
// OVERLAP TOLERANCE
// =========================

const OVERLAP_TOLERANCE = 0.1; // meters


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

    return existingLots.some(lot => {

        // Ignore the lot currently being edited
        if (
            ignoreLotId !== null &&
            lot.id === ignoreLotId
        ) {
            return false;
        }

        const existingLotFeature =
            lot.polygon.toGeoJSON();

        const adjustedExistingLot =
            turf.buffer(
                existingLotFeature,
                -OVERLAP_TOLERANCE,
                {
                    units: 'meters'
                }
            );

        if (!adjustedExistingLot) {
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

    });

};
// =========================
// LOAD EXISTING LOTS
// =========================

const loadExistingLots = async () => {

    try {

        const response = await fetch('/map/lots', {
            headers: {
                Accept: 'application/json'
            }
        });

        if (!response.ok) {

            throw new Error(
                `Failed to load lots. Status: ${response.status}`
            );

        }

        const lots = await response.json();

        existingLotItems.clearLayers();

        existingLots.length = 0;

        lots.forEach(lot => {

            let coordinates = lot.coordinates;

            if (typeof coordinates === 'string') {

                coordinates =
                    JSON.parse(coordinates);

            }

const latlngs = coordinates.map(point => {

    const lat =
        point.lat ?? point[0];

    const lng =
        point.lng ?? point[1];

    return L.latLng(
        Number(lat),
        Number(lng)
    );

});

            const polygon = L.polygon(
                latlngs,
                {
                    color: '#f57c00',
                    weight: 2,
                    opacity: 0,
                    fillColor: '#f57c00',
                    fillOpacity: 0
                }
            );

            const center = polygon.getBounds().getCenter();
            const lotMarker =
            L.marker(
                center,
                {
                    icon: L.divIcon({
                        className: 'lot-map-pin',
                        html: `
                            <svg
                                viewBox="0 0 60 78"
                                class="lot-pin-svg"
                            >
                                <path
                                    d="
                                        M30 2
                                        C14 2 3 14 3 30
                                        C3 49 30 76 30 76
                                        C30 76 57 49 57 30
                                        C57 14 46 2 30 2
                                        Z
                                    "
                                    fill="#f57c00"
                                    stroke="#ffffff"
                                    stroke-width="3"
                                />

                                <circle
                                    cx="30"
                                    cy="29"
                                    r="17"
                                    fill="#ffffff"
                                />

                                <text
                                    x="30"
                                    y="34"
                                    text-anchor="middle"
                                    font-size="12"
                                    font-weight="700"
                                    fill="#222222"
                                >
                                    ${lot.lot_tag}
                                </text>
                            </svg>
                        `,
                        iconSize: [46, 60],
                        iconAnchor: [23, 60]
                    })
                }
            );
            existingLotItems.addLayer(polygon);
            existingLotItems.addLayer(lotMarker);

            const lotObject = {
                id: lot.id,
                lot_tag: lot.lot_tag,
                lot: lot,
                polygon: polygon,
                marker: lotMarker,
                viewpointMarkers: []
            };

            existingLots.push(
                lotObject
            );

            lotMarker.on(
                'click',
                () => {
                    selectLot(
                        lotObject
                    );
                }
            );

        });

        if (existingLotItems.getLayers().length > 0) {

            const bounds =
                existingLotItems.getBounds();

            map.fitBounds(
                bounds,
                {
                    padding: [100, 100],
                    maxZoom: 20
                }
            );

        }

    } catch (error) {

        console.error(
            'FAILED TO LOAD LOTS:',
            error
        );

    }

};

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

// =========================
// SHOW LOT VIEWPOINTS
// =========================

const showLotViewpoints = (lotObject) => {

    const viewpoints =
        lotObject.lot.viewpoints ?? [];

    viewpoints.forEach(viewpoint => {

        let coordinates =
            viewpoint.coordinates;

        if (
            typeof coordinates ===
            'string'
        ) {
            coordinates =
                JSON.parse(coordinates);
        }

        const marker =
    L.marker(
        [
            Number(coordinates.lat),
            Number(coordinates.lng)
        ],
        {
            icon: createViewpointIcon()
        }
    );

marker.addTo(map);

// CLICK VIEWPOINT → OPEN 360 IMAGE
marker.on(
    'click',
    (event) => {

        L.DomEvent.stopPropagation(
            event
        );

        openViewpointPanorama(
            viewpoint
        );

    }
);

lotObject.viewpointMarkers.push(
    marker
);

    });

};

// =========================
// SELECT EXISTING LOT
// =========================

const selectLot = async (lotObject) => {

    // =========================
    // CANCEL CURRENT EDIT
    // =========================

    if (
        selectedLot &&
        editingExistingLot
    ) {

        const clickedLotId =
            lotObject.id;

        // Stop polygon editing
        if (
            selectedLot.polygon.editing &&
            selectedLot.polygon.editing.enabled()
        ) {

            selectedLot
                .polygon
                .editing
                .disable();

        }

        // Remove viewpoints from the lot being cancelled
        selectedLot.viewpointMarkers.forEach(
            marker => {

                if (map.hasLayer(marker)) {
                    map.removeLayer(marker);
                }

            }
        );

        selectedLot.viewpointMarkers = [];

        editingExistingLot =
            false;

        setLotDetailsEditing(
            false
        );

        editLotDetailsButton.textContent =
            'Edit';

        closeLotDetailsButton.textContent =
            'Close';

        // Reload lots to discard unsaved changes
        await loadExistingLots();

        selectedLot =
            null;

        // Get the freshly loaded version
        // of the lot that was clicked
        lotObject =
            existingLots.find(
                lot =>
                    lot.id === clickedLotId
            );

        if (!lotObject) {
            return;
        }

    }

    // =========================
    // CLOSE CURRENT LOT
    // =========================

    if (selectedLot) {

        deselectLot(
            selectedLot
        );

    }

    selectedLot =
        lotObject;

    // =========================
    // HIDE LOT PIN
    // =========================

    if (
        existingLotItems.hasLayer(
            lotObject.marker
        )
    ) {

        existingLotItems.removeLayer(
            lotObject.marker
        );

    }

    // =========================
    // SHOW LOT BORDER
    // =========================

    lotObject.polygon.setStyle({
        opacity: 1,
        fillOpacity: 0.15
    });

    lotObject.polygon.bringToFront();

    // =========================
    // SHOW VIEWPOINTS
    // =========================

    showLotViewpoints(
        lotObject
    );

    // =========================
    // SHOW DETAILS
    // =========================

    showLotDetails(
        lotObject.lot
    );

};

// =========================
// DESELECT EXISTING LOT
// =========================

const deselectLot = (lotObject) => {

    // Hide lot border
    lotObject.polygon.setStyle({
        opacity: 0,
        fillOpacity: 0
    });

    // Show lot pin again
    if (
        !existingLotItems.hasLayer(
            lotObject.marker
        )
    ) {

        existingLotItems.addLayer(
            lotObject.marker
        );

    }

    // Remove viewpoint markers
    lotObject.viewpointMarkers.forEach(
        marker => {

            map.removeLayer(
                marker
            );

        }
    );

    lotObject.viewpointMarkers = [];

};

const setLotDetailsEditing = (editing) => {

    viewLotTag.disabled =
        !editing;

    viewLotName.disabled =
        !editing;

    viewLotDescription.disabled =
        !editing;

    viewLotStatus.disabled =
        !editing;

};

// =========================
// SHOW LOT DETAILS
// =========================

const showLotDetails = (lot) => {

    if (!viewLotDetailsPanel) {
        return;
    }

    viewLotTag.value =
        lot.lot_tag ?? '';

    viewLotName.value =
        lot.lot_name ?? '';

    viewLotDescription.value =
        lot.description ?? '';

    viewLotStatus.value =
        lot.status;

    const viewpointCount =
        document.getElementById(
            'view-lot-viewpoint-count'
        );

    const count =
        lot.viewpoints?.length ?? 0;

    if (viewpointCount) {

        viewpointCount.textContent =
            count === 0
                ? 'No viewpoints'
                : `${count} viewpoint${count === 1 ? '' : 's'}`;

    }

    setLotDetailsEditing(
        false
    );

    viewLotDetailsPanel.style.display =
        'flex';

};



    // =========================
    // BUTTONS
    // =========================

    const createLotButton =
        document.getElementById(
            'create-lot-button'
        );

    const cancelLotButton =
        document.getElementById(
            'cancel-lot-button'
        );

    const confirmLotButton =
        document.getElementById(
            'confirm-lot-button'
        );

    const cancelLotDetails =
        document.getElementById(
            'cancel-lot-details'
        );

    const saveLotButton =
        document.getElementById(
            'save-lot'
        );

// =========================
// LOT DETAILS PANEL
// =========================

const lotDetailsPanel =
    document.getElementById(
        'lot-details-panel'
    );

const viewLotDetailsPanel =
    document.getElementById(
        'view-lot-details-panel'
    );


const viewLotTag =
    document.getElementById(
        'view-lot-tag'
    );

const viewLotName =
    document.getElementById(
        'view-lot-name'
    );

const viewLotDescription =
    document.getElementById(
        'view-lot-description'
    );

const viewLotStatus =
    document.getElementById(
        'view-lot-status'
    );

const closeLotDetailsButton = document.getElementById('close-lot-details');
const editLotDetailsButton = document.getElementById('edit-lot-details');

let panoramaViewer = null;

const panoramaModal =
    document.getElementById(
        'viewpoint-panorama-modal'
    );

const panoramaContainer =
    document.getElementById(
        'viewpoint-panorama'
    );

const closePanoramaButton =
    document.getElementById(
        'close-viewpoint-panorama'
    );

    if (panoramaModal) {

    L.DomEvent.disableClickPropagation(
        panoramaModal
    );

    L.DomEvent.disableScrollPropagation(
        panoramaModal
    );

}

    // =========================
// OPEN 360 VIEWPOINT
// =========================

const openViewpointPanorama = (
    viewpoint
) => {

    if (
        !viewpoint.image ||
        !panoramaModal ||
        !panoramaContainer
    ) {
        return;
    }

    const imageUrl =
        `/storage/${viewpoint.image}`;

    panoramaModal.style.display =
        'flex';

    if (panoramaViewer) {

        panoramaViewer.destroy();

        panoramaViewer = null;
    }

    panoramaViewer =
        pannellum.viewer(
            panoramaContainer,
            {
                type: 'equirectangular',
                panorama: imageUrl,
                autoLoad: true,
                showControls: true,
                mouseZoom: true
            }
        );

};

// =========================
// CLOSE 360 VIEWPOINT
// =========================

closePanoramaButton?.addEventListener(
    'click',
    () => {

        if (panoramaViewer) {

            panoramaViewer.destroy();

            panoramaViewer = null;

        }

        panoramaModal.style.display =
            'none';

    }
);

if (lotDetailsPanel) {

    L.DomEvent.disableScrollPropagation(
        lotDetailsPanel
    );

    L.DomEvent.disableClickPropagation(
        lotDetailsPanel
    );

}

if (viewLotDetailsPanel) {

    L.DomEvent.disableScrollPropagation(
        viewLotDetailsPanel
    );

    L.DomEvent.disableClickPropagation(
        viewLotDetailsPanel
    );

}

viewLotDetailsPanel?.addEventListener(
    'mousedown',
    event => {
        event.stopPropagation();
    }
);

loadExistingLots();
// =========================
// CLOSE VIEW LOT DETAILS
// =========================

closeLotDetailsButton?.addEventListener(
    'click',
    async () => {

        if (!selectedLot) {
            return;
        }

        // =========================
        // CANCEL EDITING
        // =========================

        if (editingExistingLot) {

            if (
                selectedLot.polygon.editing &&
                selectedLot.polygon.editing.enabled()
            ) {

                selectedLot
                    .polygon
                    .editing
                    .disable();

            }

            editingExistingLot =
                false;

            // Reload database version so any
            // unsaved polygon changes disappear
            selectedLot = null;

            viewLotDetailsPanel.style.display =
                'none';

            await loadExistingLots();

            editLotDetailsButton.textContent =
                'Edit';

            closeLotDetailsButton.textContent =
                'Close';

            return;
        }

        // =========================
        // NORMAL CLOSE
        // =========================

        deselectLot(
            selectedLot
        );

        selectedLot =
            null;

        viewLotDetailsPanel.style.display =
            'none';

    }
);

editLotDetailsButton?.addEventListener(
    'click',
    async () => {

        if (!selectedLot) {
            return;
        }

        const polygon =
            selectedLot.polygon;

        // =========================
        // ENTER EDIT MODE
        // =========================

        if (!editingExistingLot) {

            editingExistingLot =
                true;

            // Enable the panel fields
            setLotDetailsEditing(
                true
            );

            // Enable polygon editing
            if (
                polygon.editing &&
                typeof polygon.editing.enable ===
                    'function'
            ) {

                polygon.editing.enable();

                enableVertexSnapping(
                    polygon
                );

            }

            editLotDetailsButton.textContent =
                'Save Changes';

            closeLotDetailsButton.textContent =
                'Cancel';

            return;
        }

        // =========================
        // CHECK OVERLAP
        // =========================

        if (
            overlapsExistingLot(
                polygon,
                selectedLot.id
            )
        ) {

            alert(
                'This lot overlaps with another lot.'
            );

            return;
        }

        // =========================
        // GET COORDINATES
        // =========================

        const coordinates =
            polygon
                .getLatLngs()[0]
                .map(point => ({
                    lat: point.lat,
                    lng: point.lng
                }));

        const lotId =
            selectedLot.id;

        // =========================
        // SEND UPDATE
        // =========================

        let response;

        try {

            response =
                await fetch(
                    `/map/lots/${lotId}`,
                    {
                        method: 'PUT',

                        headers: {
                            'Content-Type':
                                'application/json',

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
                            JSON.stringify({
                                lot_tag:
                                    viewLotTag.value.trim(),

                                lot_name:
                                    viewLotName.value.trim(),

                                description:
                                    viewLotDescription.value.trim(),

                                status:
                                    viewLotStatus.value,

                                coordinates:
                                    coordinates
                            })
                    }
                );

        } catch (error) {

            console.error(
                'UPDATE REQUEST FAILED:',
                error
            );

            alert(
                'Failed to update lot.'
            );

            return;
        }

        // =========================
        // READ RESPONSE SAFELY
        // =========================

        const contentType =
            response.headers.get(
                'content-type'
            );

        if (
            !contentType ||
            !contentType.includes(
                'application/json'
            )
        ) {

            const errorText =
                await response.text();

            console.error(
                'Laravel returned HTML instead of JSON:',
                errorText
            );

            alert(
                'Laravel encountered an error while updating the lot. Check the console.'
            );

            return;
        }

        const result =
            await response.json();

        if (!response.ok) {

            console.error(
                'UPDATE FAILED:',
                result
            );

            if (result.errors) {

                const firstError =
                    Object.values(
                        result.errors
                    )[0]?.[0];

                alert(
                    firstError ||
                    'Failed to update lot.'
                );

            } else {

                alert(
                    result.message ||
                    'Failed to update lot.'
                );

            }

            return;
        }

        // =========================
        // STOP EDITING
        // =========================

        if (
            polygon.editing &&
            polygon.editing.enabled()
        ) {

            polygon.editing.disable();

        }

        editingExistingLot =
            false;

        setLotDetailsEditing(
            false
        );

        editLotDetailsButton.textContent =
            'Edit';

        closeLotDetailsButton.textContent =
            'Close';

        // =========================
        // REMOVE OLD VIEWPOINT MARKERS
        // =========================

        selectedLot.viewpointMarkers.forEach(
            marker => {

                if (map.hasLayer(marker)) {
                    map.removeLayer(marker);
                }

            }
        );

        selectedLot.viewpointMarkers = [];

        // =========================
        // RELOAD DATABASE VERSION
        // =========================

        selectedLot = null;

        await loadExistingLots();

        // Find updated lot
        const updatedLot =
            existingLots.find(
                lot =>
                    lot.id === lotId
            );

        // Open it again
        if (updatedLot) {

            await selectLot(
                updatedLot
            );

        }

        alert(
            'Lot updated successfully.'
        );

    }
);

    // =========================
    // DRAW STATE
    // =========================

    let drawPolygon = null;
    let newLotPolygon = null;

    // =========================
    // RESET LOT CREATION
    // =========================

    const resetLotCreation = () => {
        hideExistingLotBorders();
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

        drawPolygon = null;
        newLotPolygon = null;

        if (lotDetailsPanel) {

            lotDetailsPanel.style.display =
                'none';

        }

        cancelLotButton.style.display =
            'none';

        confirmLotButton.style.display =
            'none';

        createLotButton.style.display =
            'block';

    };

    // =========================
    // CREATE LOT
    // =========================
    
    createLotButton?.addEventListener(
        'click',
        () => {
    showExistingLotBorders();
            newLotPolygon = null;

            createLotButton.style.display =
                'none';

            cancelLotButton.style.display =
                'block';

            confirmLotButton.style.display =
                'block';

            drawPolygon =
                new L.Draw.Polyline(
                    map,
                    {
                        allowIntersection: false,
                        shapeOptions: {
                            color: '#3388ff',
                            weight: 3
                        }
                    }
                );

            // =========================
            // SNAP VERTEX ON CLICK
            // =========================

            const originalAddVertex =
                drawPolygon
                    .addVertex
                    .bind(drawPolygon);

            drawPolygon.addVertex =
                (latlng) => {

                    const snapPoint =
                        findSnapPoint(
                            latlng
                        );

                    originalAddVertex(
                        snapPoint || latlng
                    );

                };

            drawPolygon.enable();

        }
    );

    // =========================
    // SNAP VISUAL INDICATOR
    // =========================

    map.on(
        'mousemove',
        (event) => {

            if (!drawPolygon) {
                return;
            }

            const snapPoint =
                findSnapPoint(
                    event.latlng
                );

            if (snapPoint) {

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

                } else {

                    snapMarker.setLatLng(
                        snapPoint
                    );

                }

            } else if (snapMarker) {

                map.removeLayer(
                    snapMarker
                );

                snapMarker = null;

            }

        }
    );

   // =========================
// ENABLE VERTEX SNAPPING
// =========================

const enableVertexSnapping = (polygon) => {

    if (
        !polygon.editing ||
        !polygon.editing._verticesHandlers
    ) {
        return;
    }

    const attachSnapping = () => {

        polygon.editing._verticesHandlers.forEach(
            handler => {

                handler._markers.forEach(
                    marker => {

                        // Prevent attaching the same
                        // listener multiple times
                        if (marker._snapEnabled) {
                            return;
                        }

                        marker._snapEnabled = true;

                        marker.on(
                            'drag',
                            () => {

                                const currentLatLng =
                                    marker.getLatLng();

                                const snapPoint =
                                    findSnapPoint(
                                        currentLatLng
                                    );

                                if (!snapPoint) {

                                    removeSnapMarker();
                                    return;

                                }

                                // =========================
                                // MOVE EDIT HANDLE
                                // =========================

                                marker.setLatLng(
                                    snapPoint
                                );

                                // =========================
                                // UPDATE ACTUAL POLYGON POINT
                                // =========================

                                if (marker._origLatLng) {

                                    marker._origLatLng.lat =
                                        snapPoint.lat;

                                    marker._origLatLng.lng =
                                        snapPoint.lng;

                                }

                                // =========================
                                // SHOW SNAP INDICATOR
                                // =========================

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

                                } else {

                                    snapMarker.setLatLng(
                                        snapPoint
                                    );

                                }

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

    // Attach snapping to the current edit handles
    attachSnapping();

    // Leaflet Draw can create new edit handles
    // when a new vertex is inserted.
    polygon.on(
        'edit',
        () => {

            attachSnapping();

        }
    );

};

// =========================
// CONFIRM LOT
// =========================

confirmLotButton?.addEventListener('click', () => {

    if (!drawPolygon || !drawPolygon._poly) {
        return;
    }

    const latlngs =
        drawPolygon._poly.getLatLngs();

    if (latlngs.length < 3) {

        alert('Draw at least three points.');
        return;

    }

    // =========================
    // CREATE TEMPORARY POLYGON
    // =========================

    const polygon = L.polygon(
        latlngs,
        {
            color: '#0098c7',
            weight: 2,
            fillOpacity: 0.15
        }
    );

    // =========================
    // CHECK OVERLAP
    // =========================

    if (overlapsExistingLot(polygon)) {

        alert(
            'This lot overlaps with an existing lot.'
        );

        return;

    }

    // =========================
    // STOP DRAWING
    // =========================

    drawPolygon.disable();

    if (drawPolygon._poly) {

        map.removeLayer(
            drawPolygon._poly
        );

    }

    // =========================
    // SAVE TEMPORARY POLYGON
    // =========================

    newLotPolygon = polygon;

    drawnItems.addLayer(
        newLotPolygon
    );
// =========================
// ENABLE EDITING
// =========================

if (
    newLotPolygon.editing &&
    typeof newLotPolygon.editing.enable ===
        'function'
) {

    newLotPolygon.editing.enable();

    enableVertexSnapping(
        newLotPolygon
    );

}
    // =========================
    // FINISH DRAWING
    // =========================

    drawPolygon = null;

    removeSnapMarker();

    cancelLotButton.style.display =
        'none';

    confirmLotButton.style.display =
        'none';

    // =========================
    // SHOW SIDE PANEL
    // =========================

    if (lotDetailsPanel) {

        lotDetailsPanel.style.display =
            'flex';

    }

});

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
    // 360 VIEWPOINTS
    // =========================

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

    let placingViewpoint = false;
    let viewpoints = [];

    // =========================
    // ADD VIEWPOINT
    // =========================

addViewpointButton?.addEventListener(
    'click',
    () => {

        if (!newLotPolygon) {

            alert(
                'Please confirm the lot shape first.'
            );

            return;

        }

        // Disable shape editing while placing viewpoint
        if (
            newLotPolygon.editing &&
            newLotPolygon.editing.enabled()
        ) {
            newLotPolygon.editing.disable();
        }

        placingViewpoint = true;

        addViewpointButton.disabled =
            true;

        map.getContainer().style.cursor =
            'crosshair';

    }
);

    // =========================
    // PLACE VIEWPOINT
    // =========================

    map.on(
        'click',
        (event) => {

            if (!placingViewpoint) {
                return;
            }

const latlng =
    event.latlng;

// =========================
// CHECK VIEWPOINT LOCATION
// =========================

const viewpointPoint =
    turf.point([
        latlng.lng,
        latlng.lat
    ]);

const lotFeature =
    newLotPolygon.toGeoJSON();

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

// =========================
// CREATE VIEWPOINT MARKER
// =========================

const viewpointMarker =
    L.marker(
        latlng,
        {
            icon: createViewpointIcon()
        }
    ).addTo(map);

            const viewpoint = {
                marker: viewpointMarker,
                lat: latlng.lat,
                lng: latlng.lng,
                image: null
            };

            viewpoints.push(
                viewpoint
            );

            placingViewpoint = false;

            addViewpointButton.disabled =
                false;

            map.getContainer()
                .style.cursor =
                '';

            updateViewpointList();

            viewpointMarker.on(
                'click',
                (event) => {

                    L.DomEvent.stopPropagation(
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
    // SELECT IMAGE
    // =========================

    function selectViewpointImage(
        viewpoint
    ) {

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

    }

    // =========================
    // UPDATE VIEWPOINT LIST
    // =========================

    function updateViewpointList() {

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

    }

    // =========================
    // REMOVE VIEWPOINT
    // =========================

    viewpointList?.addEventListener(
        'click',
        (event) => {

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
// SAVE LOT
// =========================

saveLotButton?.addEventListener(
    'click',
    async () => {

        if (!newLotPolygon) {

            alert('Please draw a lot first.');
            return;

        }

        if (overlapsExistingLot(newLotPolygon)) {

            alert(
                'This lot overlaps with an existing lot.'
            );

            return;

        }

const coordinates =
    newLotPolygon
        .getLatLngs()[0]
        .map(point => ({
            lat: point.lat,
            lng: point.lng
        }));

const formData =
    new FormData();

formData.append(
    'lot_tag',
    document.getElementById('lot-tag').value
);

formData.append(
    'lot_name',
    document.getElementById('lot-name').value
);

formData.append(
    'description',
    document.getElementById('lot-description').value
);

formData.append(
    'status',
    document.getElementById('lot-status').value
);

coordinates.forEach((point, index) => {

    formData.append(
        `coordinates[${index}][lat]`,
        point.lat
    );

    formData.append(
        `coordinates[${index}][lng]`,
        point.lng
    );

});

viewpoints.forEach((viewpoint, index) => {

    formData.append(
        `viewpoints[${index}][lat]`,
        viewpoint.lat
    );

    formData.append(
        `viewpoints[${index}][lng]`,
        viewpoint.lng
    );

    if (viewpoint.image) {

        formData.append(
            `viewpoints[${index}][image]`,
            viewpoint.image
        );

    }

});

const response = await fetch('/lots', {

    method: 'POST',

    headers: {
        'X-CSRF-TOKEN':
            document
                .querySelector(
                    'meta[name="csrf-token"]'
                )
                .getAttribute('content'),

        'Accept': 'application/json'
    },

    body: formData

});

        const result = await response.json();

        if (!response.ok) {

            alert('Failed to save lot.');
            return;

        }

        // =========================
        // REMOVE TEMPORARY LOT
        // =========================

        drawnItems.removeLayer(
            newLotPolygon
        );

        newLotPolygon.editing.disable();

// =========================
// RELOAD SAVED LOTS
// =========================

await loadExistingLots();

        // =========================
        // RESET LOT STATE
        // =========================

        newLotPolygon = null;

        viewpoints.forEach(viewpoint => {

            if (viewpoint.marker) {

                map.removeLayer(
                    viewpoint.marker
                );

            }

        });

        viewpoints = [];

        updateViewpointList();

        if (lotDetailsPanel) {

            lotDetailsPanel.style.display =
                'none';

        }

        createLotButton.style.display =
            'block';

        document
            .getElementById('lot-tag')
            .value = '';

        document
            .getElementById('lot-name')
            .value = '';

        document
            .getElementById('lot-description')
            .value = '';

        alert('Lot saved successfully.');

    }
);


}