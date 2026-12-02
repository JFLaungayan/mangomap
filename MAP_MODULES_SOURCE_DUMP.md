# Complete Map Feature Source Code Dump

This document consolidates the exact current contents of the requested map entry point, all map modules, the main Blade view, and every available map partial. Each section is labeled by repository-relative filename.

## `resources/js/map.js`

```javascript
import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import 'leaflet-draw';
import 'leaflet-draw/dist/leaflet.draw.css';
import {setupPanorama} from './map/panorama';
import { createLotGeometry } from './map/lot-geometry';
import { setupViewpoints } from './map/viewpoints';
import { setupLotDisplay } from './map/lot-display';
import { setupLotEditing } from './map/lot-editing';
import { setupLotCreation } from './map/lot-creation';
import { setupLotCoordinateEntry } from './map/lot-coordinate-entry';
import { setupLotSearch } from './map/lot-search';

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

    let drawPolygon = null;
    let newLotPolygon = null;
    let currentDrawSnapPoint = null;

    const {
        findSnapPoint,
        overlapsExistingLot,
        enableVertexSnapping,
        removeSnapMarker,
        showSnapMarker
    } = createLotGeometry(
        map,
        existingLots
    );
    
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

    showSelectedLot(
        lotObject
    );

lotObject.polygon.bringToFront();

// =========================
// SHOW DETAILS
// =========================

showLotDetails(
    lotObject.lot
);

// =========================
// FOCUS SELECTED LOT
// =========================

requestAnimationFrame(() => {

    const panelWidth =
        viewLotDetailsPanel
            ?.getBoundingClientRect()
            .width ?? 0;

map.fitBounds(
    lotObject.polygon.getBounds(),
    {
        paddingTopLeft: [
            80,
            80
        ],

        paddingBottomRight: [
            panelWidth + 80,
            80
        ],

        maxZoom: 20,

        animate: false
    }
);
});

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
    const undoLotPointButton =
        document.getElementById(
            'undo-lot-point-button'
        );

    const cancelLotDetails =
        document.getElementById(
            'cancel-lot-details'
        );

    const saveLotButton =
        document.getElementById(
            'save-lot'
        );

const coordinatePanel =
    document.getElementById(
        'lot-coordinate-panel'
    );

const coordinateList =
    document.getElementById(
        'lot-coordinate-list'
    );

const addCoordinateRowButton =
    document.getElementById(
        'add-coordinate-row'
    );

const cancelCoordinateEntryButton =
    document.getElementById(
        'cancel-coordinate-entry'
    );

const confirmCoordinateEntryButton =
    document.getElementById(
        'confirm-coordinate-entry'
    );

// =========================
// LOT DETAILS PANEL
// =========================

const lotDetailsPanel =
    document.getElementById(
        'lot-details-panel'
    );

const closeLotDetailsButton = document.getElementById('close-lot-details');
const editLotDetailsButton = document.getElementById('edit-lot-details');
const cancelLotEditButton =
    document.getElementById(
        'cancel-lot-edit'
    );
const deleteLotButton =
    document.getElementById(
        'delete-lot'
    );
    const scheduleLotActivityButton =
    document.getElementById(
        'schedule-lot-activity'
    );

const {openViewpointPanorama} = setupPanorama();
// =========================
// LOT DISPLAY
// =========================

const {
    loadExistingLots,
    showExistingLotBorders,
    hideExistingLotBorders,
    showSelectedLot,
    deselectLot,
    showLotDetails,
    setLotPanelTab,

    elements: {
        viewLotDetailsPanel,
        viewLotTag,
        viewLotName,
        viewLotDescription,
        viewLotStatus
    }

} = setupLotDisplay({
    map,
    existingLots,
    existingLotItems,
    
onLotClick: lotObject => {

    selectLot(
        lotObject
    );

}
});

// =========================
// SCHEDULE ACTIVITY
// =========================

scheduleLotActivityButton
    ?.addEventListener(
        'click',
        () => {

            if (!selectedLot) {
                return;
            }

window.location.href =
    `/activities/create?lot=${selectedLot.id}&from=map`;

        }
    );
    
// =========================
// LOT SEARCH
// =========================

setupLotSearch({
    map,
    existingLots,
    selectLot
});

// =========================
// VIEWPOINTS
// =========================

const {
    showLotViewpoints,
    hideLotViewpoints,
    setLotViewpointsEditing,
    getLotViewpointCoordinates,
    getViewpoints,
    clearViewpoints
} = setupViewpoints({
    map,

    getNewLotPolygon: () =>
        newLotPolygon,

    getSelectedLot: () =>
        selectedLot,

    reloadSelectedLot:
        async lotId => {

            selectedLot = null;

            await loadExistingLots();

            const lotObject =
                existingLots.find(
                    lot =>
                        lot.id === lotId
                );

            if (!lotObject) {
                return;
            }

await selectLot(
    lotObject
);

setLotPanelTab(
    'viewpoints'
);

showLotViewpoints(
    lotObject
);

        },

    openViewpointPanorama
});

// =========================
// LOT PANEL TAB BEHAVIOR
// =========================

document
    .querySelectorAll(
        '.lot-panel-tab'
    )
    .forEach(
        tab => {

            tab.addEventListener(
                'click',
                () => {

                    if (!selectedLot) {
                        return;
                    }

                    const tabName =
                        tab.dataset.lotTab;

                    if (
                        tabName ===
                        'viewpoints'
                    ) {

                        showLotViewpoints(
                            selectedLot
                        );

                        return;
                    }

                    hideLotViewpoints(
                        selectedLot
                    );

                }
            );

        }
    );
// =========================
// LOT EDITING
// =========================

setupLotEditing({
    map,
    existingLots,
    existingLotItems,
returnToLotManagement:
    new URLSearchParams(
        window.location.search
    ).get('from') === 'lots',

    getSelectedLot: () =>
        selectedLot,

    setSelectedLot: value => {
        selectedLot = value;
    },

    getEditingExistingLot: () =>
        editingExistingLot,

    setEditingExistingLot: value => {
        editingExistingLot = value;
    },

    loadExistingLots,
    selectLot,

    showExistingLotBorders,
    deselectLot,
showLotViewpoints,
setLotViewpointsEditing,
getLotViewpointCoordinates,
    enableVertexSnapping,
    overlapsExistingLot,

elements: {
    viewLotDetailsPanel,
    viewLotTag,
    viewLotName,
    viewLotDescription,
    viewLotStatus,
    closeLotDetailsButton,
    editLotDetailsButton,
    cancelLotEditButton,
    deleteLotButton
}
});

// =========================
// LOT COORDINATE ENTRY
// =========================

const {
    open: openCoordinateEntry
} = setupLotCoordinateEntry({
    map,
    drawnItems,

    setNewLotPolygon: value => {
        newLotPolygon = value;
    },

    overlapsExistingLot,
    enableVertexSnapping,

    showExistingLotBorders,
    hideExistingLotBorders,

    elements: {
        coordinatePanel,
        coordinateList,
        addCoordinateRowButton,
        cancelCoordinateEntryButton,
        confirmCoordinateEntryButton,
        lotDetailsPanel
    }
});

// =========================
// LOT CREATION
// =========================

    const {
        startLotDrawing
    } = setupLotCreation({
    map,
    drawnItems,

    getNewLotPolygon: () =>
        newLotPolygon,

    setNewLotPolygon: value => {
        newLotPolygon = value;
    },

    getDrawPolygon: () =>
        drawPolygon,

    setDrawPolygon: value => {
        drawPolygon = value;
    },

    getCurrentDrawSnapPoint: () =>
        currentDrawSnapPoint,

    setCurrentDrawSnapPoint: value => {
        currentDrawSnapPoint =
            value;
    },

    findSnapPoint,
    overlapsExistingLot,
    enableVertexSnapping,
    removeSnapMarker,
    showSnapMarker,

    showExistingLotBorders,
    hideExistingLotBorders,

    getViewpoints,
    clearViewpoints,

    loadExistingLots,

    elements: {
        createLotButton,
        cancelLotButton,
        confirmLotButton,
        undoLotPointButton,
        cancelLotDetails,
        saveLotButton,
        lotDetailsPanel
    }
});


// =========================
// CREATE LOT METHOD
// =========================

createLotButton?.addEventListener(
    'click',
    async () => {

        const result =
            await Swal.fire({

                title: 'Create Lot',

                text:
                    'Choose how you want to define the lot boundary.',

                showCancelButton: true,
                showDenyButton: true,

                confirmButtonText:
                    'Draw Lot',

                denyButtonText:
                    'Enter Coordinates',

                cancelButtonText:
                    'Cancel',

                confirmButtonColor:
                    '#198754',

                denyButtonColor:
                    '#0d6efd',

                cancelButtonColor:
                    '#6c757d',

                customClass: {
                    actions:
                        'create-lot-actions',

                    confirmButton:
                        'create-lot-action-button',

                    denyButton:
                        'create-lot-action-button',

                    cancelButton:
                        'create-lot-action-button'
                },

                didOpen: () => {

                    const addHelpButton = (
                        button,
                        message
                    ) => {

                        const helpButton =
                            document.createElement(
                                'span'
                            );

                        helpButton.className =
                            'create-lot-help';

                        helpButton.textContent =
                            '?';

                        helpButton.title =
                            message;

                        button.appendChild(
                            helpButton
                        );
                    };

                    addHelpButton(
                        Swal.getConfirmButton(),
                        'Draw the lot boundary manually by placing points on the map.'
                    );

                    addHelpButton(
                        Swal.getDenyButton(),
                        'Create the lot boundary by entering latitude and longitude coordinates.'
                    );

                }
            });

        if (result.isConfirmed) {

            startLotDrawing();

            return;
        }

        if (result.isDenied) {

            openCoordinateEntry();

        }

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

// =========================
// REQUESTED MAP ACTION
// =========================

const openRequestedMapAction =
    async () => {

        const params =
            new URLSearchParams(
                window.location.search
            );

        const requestedAction =
            params.get(
                'action'
            );

        const requestedLotId =
            Number(
                params.get(
                    'lot'
                )
            );
// =========================
// SCHEDULE ACTIVITY
// =========================

if (
    requestedAction ===
    'schedule-activity'
) {

    activityScheduling
        ?.startSchedulingMode();

    return;
}

        // =========================
        // CREATE LOT
        // =========================

        if (
            requestedAction ===
            'create'
        ) {

            createLotButton?.click();

            return;
        }


        // =========================
        // VIEW / EDIT LOT
        // =========================

        if (!requestedLotId) {
            return;
        }

        const lotObject =
            existingLots.find(
                lot =>
                    lot.id ===
                    requestedLotId
            );

        if (!lotObject) {
            return;
        }

        await selectLot(
            lotObject
        );

        // =========================
        // EDIT LOT
        // =========================

        if (
            requestedAction ===
            'edit'
        ) {

            editLotDetailsButton
                ?.click();

        }

    };



// =========================
// INITIAL LOAD
// =========================

loadExistingLots()
    .then(
        openRequestedMapAction
    );


}
```

## `resources/js/map/lot-coordinate-entry.js`

```javascript
import L from 'leaflet';

export const setupLotCoordinateEntry = ({
    map,
    drawnItems,

    setNewLotPolygon,

    overlapsExistingLot,
    enableVertexSnapping,

    showExistingLotBorders,
    hideExistingLotBorders,

    elements
}) => {

    const {
        coordinatePanel,
        coordinateList,
        addCoordinateRowButton,
        cancelCoordinateEntryButton,
        confirmCoordinateEntryButton,
        lotDetailsPanel
    } = elements;

    let previewPolygon = null;
    let previewMarkers = [];

    // =========================
    // CLEAR PREVIEW
    // =========================

    const clearPreview = () => {

        if (previewPolygon) {

            drawnItems.removeLayer(
                previewPolygon
            );

            previewPolygon = null;
        }

        previewMarkers.forEach(
            marker => {

                drawnItems.removeLayer(
                    marker
                );

            }
        );

        previewMarkers = [];
    };

    // =========================
    // GET COORDINATES
    // =========================

    const getCoordinates = () => {

        const rows =
            coordinateList.querySelectorAll(
                '.lot-coordinate-row'
            );

        const coordinates = [];

        rows.forEach(row => {

            const latitude =
                parseFloat(
                    row.querySelector(
                        '.coordinate-latitude'
                    ).value
                );

            const longitude =
                parseFloat(
                    row.querySelector(
                        '.coordinate-longitude'
                    ).value
                );

            if (
                Number.isFinite(latitude) &&
                Number.isFinite(longitude)
            ) {

                coordinates.push(
                    L.latLng(
                        latitude,
                        longitude
                    )
                );

            }

        });

        return coordinates;
    };

    // =========================
    // UPDATE PREVIEW
    // =========================

    const updatePreview = () => {

        clearPreview();

        const coordinates =
            getCoordinates();

        coordinates.forEach(
            coordinate => {

                const marker =
                    L.circleMarker(
                        coordinate,
                        {
                            radius: 6,
                            weight: 2,
                            fillOpacity: 1
                        }
                    );

                drawnItems.addLayer(
                    marker
                );

                previewMarkers.push(
                    marker
                );

            }
        );

        if (coordinates.length < 2) {
            return;
        }

        previewPolygon =
            L.polygon(
                coordinates,
                {
                    weight: 2,
                    fillOpacity: 0.15
                }
            );

        drawnItems.addLayer(
            previewPolygon
        );
    };

    // =========================
    // ADD ROW
    // =========================

    const addCoordinateRow = (
        latitude = '',
        longitude = ''
    ) => {

        const row =
            document.createElement(
                'div'
            );

        row.className =
            'lot-coordinate-row';

        row.innerHTML = `
            <div class="row g-2 mb-2">

                <div class="col">
                    <input
                        type="number"
                        step="any"
                        class="form-control coordinate-latitude"
                        placeholder="Latitude"
                        value="${latitude}"
                    >
                </div>

                <div class="col">
                    <input
                        type="number"
                        step="any"
                        class="form-control coordinate-longitude"
                        placeholder="Longitude"
                        value="${longitude}"
                    >
                </div>

                <div class="col-auto">
                    <button
                        type="button"
                        class="remove-coordinate-row"
                        title="Remove point"
                    >
                        <span class="material-icons">
                            delete_outline
                        </span>
                    </button>
                </div>

            </div>
        `;

        coordinateList.appendChild(
            row
        );

        const latitudeInput =
            row.querySelector(
                '.coordinate-latitude'
            );

        const longitudeInput =
            row.querySelector(
                '.coordinate-longitude'
            );

        latitudeInput.addEventListener(
            'input',
            updatePreview
        );

        longitudeInput.addEventListener(
            'input',
            updatePreview
        );

        row
            .querySelector(
                '.remove-coordinate-row'
            )
            .addEventListener(
                'click',
                () => {

                    row.remove();

                    updatePreview();

                }
            );
    };

    // =========================
    // OPEN
    // =========================

    const open = () => {

        clearPreview();

        coordinateList.innerHTML = '';

        addCoordinateRow();
        addCoordinateRow();
        addCoordinateRow();

        showExistingLotBorders();

        coordinatePanel.style.display =
            'flex';
    };

    // =========================
    // CANCEL
    // =========================

    const cancel = () => {

        clearPreview();

        coordinateList.innerHTML = '';

        coordinatePanel.style.display =
            'none';

        hideExistingLotBorders();
    };

    // =========================
    // ADD POINT
    // =========================

    addCoordinateRowButton?.addEventListener(
        'click',
        () => {

            addCoordinateRow();

        }
    );

    // =========================
    // CANCEL
    // =========================

    cancelCoordinateEntryButton?.addEventListener(
        'click',
        cancel
    );

    // =========================
    // CONFIRM
    // =========================

    confirmCoordinateEntryButton?.addEventListener(
        'click',
        () => {

            const coordinates =
                getCoordinates();

            if (coordinates.length < 3) {
                return;
            }

            const polygon =
                L.polygon(
                    coordinates,
                    {
                        weight: 2,
                        fillOpacity: 0.15
                    }
                );

            if (
                overlapsExistingLot(
                    polygon
                )
            ) {

                return;
            }

            clearPreview();

            drawnItems.addLayer(
                polygon
            );

            setNewLotPolygon(
                polygon
            );

            if (
                polygon.editing
            ) {

                polygon.editing.enable();

            }

            enableVertexSnapping(
                polygon
            );

            coordinatePanel.style.display =
                'none';

            hideExistingLotBorders();

            lotDetailsPanel.style.display =
                'flex';
        }
    );

    return {
        open,
        cancel
    };
};
```

## `resources/js/map/lot-display.js`

```javascript
    import L from 'leaflet';

    export const setupLotDisplay = ({
        map,
        existingLots,
        existingLotItems,
        onLotClick
    }) => {

        // =========================
        // LOT DETAILS ELEMENTS
        // =========================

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
        const lotUpcomingActivities =
        document.getElementById(
            'lot-upcoming-activities'
        );

        const lotPanelTabs =
            document.querySelectorAll(
                '.lot-panel-tab'
            );

        const lotTabContents =
            document.querySelectorAll(
                '.lot-tab-content'
            );

            const setLotPanelTab = (
                tabName
            ) => {

                lotPanelTabs.forEach(
                    tab => {

                        tab.classList.toggle(
                            'active',
                            tab.dataset.lotTab ===
                                tabName
                        );

                    }
                );

                lotTabContents.forEach(
                    content => {

                        content.classList.toggle(
                            'active',
                            content.id ===
                                `lot-tab-${tabName}`
                        );

                    }
                );

            };

            lotPanelTabs.forEach(
                tab => {

                    tab.addEventListener(
                        'click',
                        () => {

                            setLotPanelTab(
                                tab.dataset.lotTab
                            );

                        }
                    );

                }
            );
        // =========================
        // SHOW EXISTING LOT BORDERS
        // =========================

        const showExistingLotBorders = () => {

            existingLots.forEach(
                lot => {

                    lot.polygon.setStyle({
                        opacity: 1,
                        fillOpacity: 0.08
                    });

                    if (
                        existingLotItems.hasLayer(
                            lot.marker
                        )
                    ) {

                        existingLotItems.removeLayer(
                            lot.marker
                        );

                    }

                }
            );

        };

        // =========================
        // HIDE EXISTING LOT BORDERS
        // =========================

        const hideExistingLotBorders = () => {

            existingLots.forEach(
                lot => {

                    lot.polygon.setStyle({
                        opacity: 0,
                        fillOpacity: 0
                    });

                    if (
                        !existingLotItems.hasLayer(
                            lot.marker
                        )
                    ) {

                        existingLotItems.addLayer(
                            lot.marker
                        );

                    }

                }
            );

        };

        // =========================
        // CREATE LOT POLYGON
        // =========================

        const createLotPolygon = (
            lot
        ) => {

            let coordinates =
                lot.coordinates;

            if (
                typeof coordinates ===
                'string'
            ) {

                coordinates =
                    JSON.parse(
                        coordinates
                    );

            }

            const latlngs =
                coordinates.map(
                    point => {

                        const lat =
                            point.lat ??
                            point[0];

                        const lng =
                            point.lng ??
                            point[1];

                        return L.latLng(
                            Number(lat),
                            Number(lng)
                        );

                    }
                );

            return L.polygon(
                latlngs,
                {
                    color: '#f57c00',
                    weight: 2,
                    opacity: 0,
                    fillColor: '#f57c00',
                    fillOpacity: 0
                }
            );

        };

        // =========================
        // CREATE LOT PIN
        // =========================

        const createLotMarker = (
            lot,
            polygon
        ) => {

            const center =
                polygon
                    .getBounds()
                    .getCenter();

            return L.marker(
                center,
                {
                    icon: L.divIcon({
                        className:
                            'lot-map-pin',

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

        };

        // =========================
        // LOAD EXISTING LOTS
        // =========================

        const loadExistingLots = async () => {

            try {

                const response =
                    await fetch(
                        '/map/lots',
                        {
                            headers: {
                                Accept:
                                    'application/json'
                            }
                        }
                    );

                if (!response.ok) {

                    throw new Error(
                        `Failed to load lots. Status: ${response.status}`
                    );

                }

                const lots =
                    await response.json();

                existingLotItems
                    .clearLayers();

                existingLots.length = 0;

                lots.forEach(
                    lot => {

                        const polygon =
                            createLotPolygon(
                                lot
                            );

                        const marker =
                            createLotMarker(
                                lot,
                                polygon
                            );

                        existingLotItems.addLayer(
                            polygon
                        );

                        existingLotItems.addLayer(
                            marker
                        );

                        const lotObject = {
                            id:
                                lot.id,

                            lot_tag:
                                lot.lot_tag,

                            lot:
                                lot,

                            polygon:
                                polygon,

                            marker:
                                marker,

                            viewpointMarkers:
                                []
                        };

                        existingLots.push(
                            lotObject
                        );

                        marker.on(
                            'click',
                            () => {

                                onLotClick(
                                    lotObject
                                );

                            }
                        );

                    }
                );

                if (
                    existingLotItems
                        .getLayers()
                        .length > 0
                ) {

                    const bounds =
                        existingLotItems
                            .getBounds();

                    map.fitBounds(
                        bounds,
                        {
                            padding:
                                [100, 100],

                            maxZoom:
                                20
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
        // DESELECT LOT
        // =========================

        const deselectLot = (
            lotObject
        ) => {

            hideExistingLotBorders();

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

        // =========================
    // SHOW SELECTED LOT
    // =========================

    const showSelectedLot = (
        selectedLot
    ) => {

        existingLots.forEach(
            lot => {

                lot.polygon.setStyle({
                    opacity:
                        lot === selectedLot
                            ? 1
                            : 0,

                    fillOpacity:
                        lot === selectedLot
                            ? 0.08
                            : 0
                });

                if (
                    existingLotItems.hasLayer(
                        lot.marker
                    )
                ) {

                    existingLotItems.removeLayer(
                        lot.marker
                    );

                }

            }
        );

    };

        // =========================
        // SHOW LOT DETAILS
        // =========================

        const showLotDetails = (
            lot
        ) => {

            if (!viewLotDetailsPanel) {
                return;
            }
viewLotTag.textContent =
    lot.lot_tag ?? '';

viewLotName.textContent =
    lot.lot_name ?? '';

viewLotDescription.textContent =
    lot.description?.trim() ||
    'No description provided.';

viewLotStatus.textContent =
    lot.status ?? '';

viewLotStatus.classList.toggle(
    'is-active',
    lot.status === 'Active'
);

viewLotStatus.classList.toggle(
    'is-inactive',
    lot.status === 'Inactive'
);
    if (lotUpcomingActivities) {

        const activities =
            lot.activities ?? [];

        if (activities.length === 0) {

            lotUpcomingActivities.innerHTML = `
                <div class="text-muted small">
                    No upcoming activities scheduled.
                </div>
            `;

        } else {

            lotUpcomingActivities.innerHTML =
                activities
                    .map(
                        activity => {

const scheduledDate =
    new Date(
        `${activity.scheduled_date}T00:00:00`
    );

const formattedDate =
    new Date(
        `${activity.scheduled_date}T00:00:00`
    ).toLocaleDateString();

return `
    <div
        class="lot-upcoming-activity"
        data-activity-id="${activity.id}"
    >

        <div class="lot-upcoming-activity-header">

            <a
                href="/activities/${activity.id}?from=map&lot=${lot.id}"
                class="lot-upcoming-activity-title"
            >
                ${activity.title}
            </a>

            <div class="lot-upcoming-activity-buttons">

                <button
                    type="button"
                    class="btn btn-success lot-activity-button activity-complete-button"
                    data-activity-id="${activity.id}"
                >
                    <span class="material-icons">
                        check
                    </span>

                    Complete
                </button>

                <button
                    type="button"
                    class="btn btn-danger lot-activity-button activity-cancel-button"
                    data-activity-id="${activity.id}"
                >
                    <span class="material-icons">
                        close
                    </span>

                    Cancel
                </button>

            </div>

        </div>

        <div class="lot-upcoming-activity-date">
            ${formattedDate}
        </div>

        <div class="lot-upcoming-activity-type">
            ${activity.activity_type}
        </div>

    </div>
`;

                        }
                    )
                    .join('');

        }

    }

setLotPanelTab(
    'details'
);
            viewLotDetailsPanel.style.display =
                'flex';

        };

return {
    loadExistingLots,
    showExistingLotBorders,
    hideExistingLotBorders,
    showSelectedLot,
    deselectLot,
    showLotDetails,
    setLotPanelTab,

    elements: {
        viewLotDetailsPanel,
        viewLotTag,
        viewLotName,
        viewLotDescription,
        viewLotStatus
    }
};

    };
```

## `resources/js/map/viewpoints.js`

```javascript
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
```

## `resources/js/map/lot-creation.js`

```javascript
import L from 'leaflet';

export const setupLotCreation = ({
    map,
    drawnItems,

    getNewLotPolygon,
    setNewLotPolygon,

    getDrawPolygon,
    setDrawPolygon,

    getCurrentDrawSnapPoint,
    setCurrentDrawSnapPoint,

    findSnapPoint,
    overlapsExistingLot,
    enableVertexSnapping,
    removeSnapMarker,
    showSnapMarker,

    showExistingLotBorders,
    hideExistingLotBorders,

    getViewpoints,
    clearViewpoints,

    loadExistingLots,

    elements: {
        createLotButton,
        cancelLotButton,
        confirmLotButton,
        undoLotPointButton,
        cancelLotDetails,
        saveLotButton,
        lotDetailsPanel
    }
}) => {

    // =========================
    // RESET LOT CREATION
    // =========================

    const resetLotCreation = () => {

        hideExistingLotBorders();

        const drawPolygon =
            getDrawPolygon();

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

        clearViewpoints();

        setDrawPolygon(
            null
        );

        setNewLotPolygon(
            null
        );

        setCurrentDrawSnapPoint(
            null
        );

        if (lotDetailsPanel) {

            lotDetailsPanel.style.display =
                'none';

        }

        cancelLotButton.style.display =
            'none';

        confirmLotButton.style.display =
            'none';

        undoLotPointButton.style.display =
            'none';

        createLotButton.style.display =
            'block';

    };

// =========================
// START LOT DRAWING
// =========================

const startLotDrawing = () => {

    showExistingLotBorders();

    setNewLotPolygon(
        null
    );

    setCurrentDrawSnapPoint(
        null
    );

    createLotButton.style.display =
        'none';

    cancelLotButton.style.display =
        'block';

    confirmLotButton.style.display =
        'block';

    undoLotPointButton.style.display =
        'block';

const drawPolygon =
    new L.Draw.Polygon(
        map,
        {
                allowIntersection:
                    false,

                shapeOptions: {
                    color:
                        '#3388ff',

                    weight:
                        3
                }
            }
        );

    const originalAddVertex =
        drawPolygon
            .addVertex
            .bind(
                drawPolygon
            );

    drawPolygon.addVertex =
        latlng => {

            const currentDrawSnapPoint =
                getCurrentDrawSnapPoint();

            originalAddVertex(
                currentDrawSnapPoint ||
                latlng
            );

        };

    setDrawPolygon(
        drawPolygon
    );

    drawPolygon.enable();

};

// =========================
// FINISH DRAWING LOT
// =========================

map.on(
    L.Draw.Event.CREATED,
    event => {

        const drawPolygon =
            getDrawPolygon();

        if (!drawPolygon) {
            return;
        }

        const polygon =
            event.layer;

        if (
            overlapsExistingLot(
                polygon
            )
        ) {

            window.showErrorNotification(
                'This lot overlaps with an existing lot.'
            );

            map.removeLayer(
                polygon
            );

            return;
        }

        setNewLotPolygon(
            polygon
        );

        drawnItems.addLayer(
            polygon
        );

        if (
            polygon.editing &&
            typeof polygon
                .editing
                .enable ===
                'function'
        ) {

            polygon.editing.enable();

            enableVertexSnapping(
                polygon
            );
        }

        setDrawPolygon(
            null
        );

        setCurrentDrawSnapPoint(
            null
        );

        removeSnapMarker();

        cancelLotButton.style.display =
            'none';

        confirmLotButton.style.display =
            'none';

        undoLotPointButton.style.display =
            'none';

        if (lotDetailsPanel) {

            lotDetailsPanel.style.display =
                'flex';
        }
    }
);

    // =========================
    // UNDO LAST LOT POINT
    // =========================

    undoLotPointButton?.addEventListener(
        'click',
        () => {

            const drawPolygon =
                getDrawPolygon();

            if (
                !drawPolygon ||
                !drawPolygon._markers ||
                drawPolygon._markers.length ===
                    0
            ) {
                return;
            }

            drawPolygon
                .deleteLastVertex();

        }
    );

    // =========================
    // SNAP VISUAL INDICATOR
    // =========================

    map.on(
        'mousemove',
        event => {

            const drawPolygon =
                getDrawPolygon();

            if (!drawPolygon) {
                return;
            }

            const snapPoint =
                findSnapPoint(
                    event.latlng
                );

            setCurrentDrawSnapPoint(
                snapPoint || null
            );

            if (snapPoint) {

                showSnapMarker(
                    snapPoint
                );

            } else {

                removeSnapMarker();

            }

        }
    );

    // =========================
    // CONFIRM LOT
    // =========================

    confirmLotButton?.addEventListener(
        'click',
        () => {

            const drawPolygon =
                getDrawPolygon();

            if (
                !drawPolygon ||
                !drawPolygon._poly
            ) {
                return;
            }

            const latlngs =
                drawPolygon
                    ._poly
                    .getLatLngs();

            if (
                latlngs.length < 3
            ) {

                alert(
                    'Draw at least three points.'
                );

                return;

            }

            const polygon =
                L.polygon(
                    latlngs,
                    {
                        color:
                            '#0098c7',

                        weight:
                            2,

                        fillOpacity:
                            0.15
                    }
                );

            if (
                overlapsExistingLot(
                    polygon
                )
            ) {

                alert(
                    'This lot overlaps with an existing lot.'
                );

                return;

            }

            drawPolygon.disable();

            if (drawPolygon._poly) {

                map.removeLayer(
                    drawPolygon._poly
                );

            }

            setNewLotPolygon(
                polygon
            );

            drawnItems.addLayer(
                polygon
            );

            if (
                polygon.editing &&
                typeof polygon
                    .editing
                    .enable ===
                    'function'
            ) {

                polygon.editing.enable();

                enableVertexSnapping(
                    polygon
                );

            }

            setDrawPolygon(
                null
            );

            setCurrentDrawSnapPoint(
                null
            );

            removeSnapMarker();

            cancelLotButton.style.display =
                'none';

            confirmLotButton.style.display =
                'none';

            undoLotPointButton.style.display =
                'none';

            if (lotDetailsPanel) {

                lotDetailsPanel.style.display =
                    'flex';

            }

        }
    );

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
    // SAVE LOT
    // =========================

    saveLotButton?.addEventListener(
        'click',
        async () => {

            const newLotPolygon =
                getNewLotPolygon();

            if (!newLotPolygon) {

                alert(
                    'Please draw a lot first.'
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

            const response =
                await fetch(
                    '/lots',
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

                            'Accept':
                                'application/json'
                        },

                        body:
                            formData
                    }
                );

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
                    'lot-description'
                )
                .value = '';

            alert(
                'Lot saved successfully.'
            );

        }
    );

    return {
    resetLotCreation,
    startLotDrawing
};

};
```

## `resources/js/map/lot-editing.js`

```javascript
import {
    setButtonLoading
} from '../button-loading';

export const setupLotEditing = ({
    map,
    existingLots,
    existingLotItems,
    returnToLotManagement,
    getSelectedLot,
    setSelectedLot,

    getEditingExistingLot,
    setEditingExistingLot,

    loadExistingLots,
    selectLot,

    showExistingLotBorders,
    deselectLot,
showLotViewpoints,
setLotViewpointsEditing,
getLotViewpointCoordinates,

    enableVertexSnapping,
    overlapsExistingLot,

elements: {
    viewLotDetailsPanel,
    viewLotTag,
    viewLotName,
    viewLotDescription,
    viewLotStatus,
    closeLotDetailsButton,
    editLotDetailsButton,
    cancelLotEditButton,
    deleteLotButton
}
}) => {

const editLotDetailsPanel =
    document.getElementById(
        'edit-lot-details-panel'
    );

const editLotTag =
    document.getElementById(
        'edit-lot-tag'
    );

const editLotName =
    document.getElementById(
        'edit-lot-name'
    );

const editLotDescription =
    document.getElementById(
        'edit-lot-description'
    );

const editLotStatus =
    document.getElementById(
        'edit-lot-status'
    );

const closeLotEditButton =
    document.getElementById(
        'close-lot-edit'
    );

const saveLotEditButton =
    document.getElementById(
        'save-lot-edit'
    );

    // =========================
    // REMOVE VIEWPOINT MARKERS
    // =========================

    const removeViewpointMarkers = (
        lotObject
    ) => {

        lotObject.viewpointMarkers.forEach(
            marker => {

                if (map.hasLayer(marker)) {
                    map.removeLayer(marker);
                }

            }
        );

        lotObject.viewpointMarkers = [];

    };
// =========================
// CANCEL LOT EDIT
// =========================

const cancelLotEdit = async () => {

    const selectedLot =
        getSelectedLot();

    if (
        !selectedLot ||
        !getEditingExistingLot()
    ) {
        return;
    }

    const lotId =
        selectedLot.id;

    if (
        selectedLot.polygon.editing &&
        selectedLot.polygon.editing.enabled()
    ) {
        selectedLot
            .polygon
            .editing
            .disable();
    }

    removeViewpointMarkers(
        selectedLot
    );

    setEditingExistingLot(
        false
    );

    editLotDetailsPanel.style.display =
        'none';

    setSelectedLot(
        null
    );

    await loadExistingLots();

    const reloadedLot =
        existingLots.find(
            lot =>
                lot.id === lotId
        );

    if (reloadedLot) {

        await selectLot(
            reloadedLot
        );

    }
};
// =========================
// CLOSE LOT DETAILS
// =========================

closeLotDetailsButton?.addEventListener(
    'click',
    async () => {

        if (returnToLotManagement) {

            window.location.href =
                '/lots';

            return;
        }

        if (
            getEditingExistingLot()
        ) {

            await cancelLotEdit();

        }

        const selectedLot =
            getSelectedLot();

        if (!selectedLot) {
            return;
        }

        deselectLot(
            selectedLot
        );

        setSelectedLot(
            null
        );

        viewLotDetailsPanel.style.display =
            'none';

    }
);

// =========================
// CANCEL LOT EDIT BUTTON
// =========================

cancelLotEditButton?.addEventListener(
    'click',
    async () => {

        await cancelLotEdit();

    }
);

    // =========================
    // EDIT / SAVE LOT
    // =========================

editLotDetailsButton?.addEventListener(
    'click',
    () => {

        const selectedLot =
            getSelectedLot();

        if (!selectedLot) {
            return;
        }

        const lot =
            selectedLot.lot;

        editLotTag.value =
            lot.lot_tag ?? '';

        editLotName.value =
            lot.lot_name ?? '';

        editLotDescription.value =
            lot.description ?? '';

        editLotStatus.value =
            lot.status ?? 'Active';

        setEditingExistingLot(
            true
        );

        showExistingLotBorders();

        selectedLot.polygon.setStyle({
            opacity: 1,
            fillOpacity: 0.15
        });

        if (
            existingLotItems.hasLayer(
                selectedLot.marker
            )
        ) {
            existingLotItems.removeLayer(
                selectedLot.marker
            );
        }
showLotViewpoints(
    selectedLot
);

setLotViewpointsEditing(
    selectedLot,
    true
);

        if (
            selectedLot.polygon.editing &&
            typeof selectedLot
                .polygon
                .editing
                .enable === 'function'
        ) {

            selectedLot
                .polygon
                .editing
                .enable();

            enableVertexSnapping(
                selectedLot.polygon,
                selectedLot.id
            );
        }

        viewLotDetailsPanel.style.display =
            'none';

        editLotDetailsPanel.style.display =
            'flex';
    }
);

    // =========================
// DELETE LOT
// =========================

deleteLotButton?.addEventListener(
    'click',
    async () => {

        const selectedLot =
            getSelectedLot();

        if (!selectedLot) {
            return;
        }

        const lotTag =
            selectedLot.lot.lot_tag;

        const result =
            await Swal.fire({
                icon: 'warning',

                title: 'Delete Lot?',

                html: `
                    <div>
                        You are about to delete:
                        <b>${lotTag}</b>
                    </div>

                    <p class="mt-3 mb-0 text-danger fw-bold">
                        This action cannot be undone.
                    </p>
                `,

                showCancelButton: true,

                confirmButtonText:
                    'Delete Lot',

                cancelButtonText:
                    'Cancel',

                confirmButtonColor:
                    '#dc3545',

                cancelButtonColor:
                    '#6c757d',

                reverseButtons: true,

                preConfirm: async () => {
const confirmButton =
    Swal.getConfirmButton();

setButtonLoading(
    confirmButton,
    true,
    'Deleting...'
);
                    const response =
                        await fetch(
                            `/map/lots/${selectedLot.id}`,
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

                                    'Accept':
                                        'application/json',

                                    'X-Requested-With':
                                        'XMLHttpRequest'
                                }
                            }
                        );

if (!response.ok) {

    setButtonLoading(
        confirmButton,
        false
    );

    Swal.showValidationMessage(
        'The lot could not be deleted.'
    );

    return false;
}

                    return response.json();
                }
            });

        if (!result.isConfirmed) {
            return;
        }

        removeViewpointMarkers(
            selectedLot
        );

        viewLotDetailsPanel.style.display =
            'none';

        setSelectedLot(
            null
        );

        await loadExistingLots();

        Swal.fire({
            toast: true,
            position: 'top-end',

            icon: 'success',

            title:
                result.value.message ??
                'Lot deleted successfully.',

            background:
                '#0E5C17',

            color:
                '#FFFFFF',

            showConfirmButton:
                false,

            timer:
                3000,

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

saveLotEditButton?.addEventListener(
    'click',
    async () => {

        const selectedLot =
            getSelectedLot();

        if (
            !selectedLot ||
            !getEditingExistingLot()
        ) {
            return;
        }

        setButtonLoading(
            saveLotEditButton,
            true,
            'Saving...'
        );

        const polygon =
            selectedLot.polygon;

if (
    overlapsExistingLot(
        polygon,
        selectedLot.id
    )
) {

    Swal.fire({
        icon: 'error',
        title: 'Invalid Boundary',
        text:
            'This lot overlaps with another lot.'
    });

    setButtonLoading(
        saveLotEditButton,
        false
    );

    return;
}

        const coordinates =
            polygon
                .getLatLngs()[0]
                .map(
                    point => ({
                        lat: point.lat,
                        lng: point.lng
                    })
                );

        const lotId =
            selectedLot.id;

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

                            Accept:
                                'application/json'
                        },

                        body:
                            JSON.stringify({
                                lot_tag:
                                    editLotTag.value.trim(),

                                lot_name:
                                    editLotName.value.trim(),

                                description:
                                    editLotDescription.value.trim(),

                                status:
                                    editLotStatus.value,

                                coordinates:
                                    coordinates,

                                viewpoints:
                                    getLotViewpointCoordinates(
                                        selectedLot
                                    )
                            })
                    }
                );

} catch (error) {

    console.error(
        'UPDATE REQUEST FAILED:',
        error
    );

    Swal.fire({
        icon: 'error',
        title: 'Update Failed',
        text:
            'The lot could not be updated.'
    });

    setButtonLoading(
        saveLotEditButton,
        false
    );

    return;
}

        const result =
            await response.json();

if (!response.ok) {

    const firstError =
        result.errors
            ? Object.values(
                result.errors
            )[0]?.[0]
            : null;

    Swal.fire({
        icon: 'error',
        title: 'Update Failed',
        text:
            firstError ||
            result.message ||
            'The lot could not be updated.'
    });

    setButtonLoading(
        saveLotEditButton,
        false
    );

    return;
}

        if (
            polygon.editing &&
            polygon.editing.enabled()
        ) {
            polygon
                .editing
                .disable();
        }

        removeViewpointMarkers(
            selectedLot
        );

        setEditingExistingLot(
            false
        );

        editLotDetailsPanel.style.display =
            'none';

        setSelectedLot(
            null
        );

        await loadExistingLots();

        const updatedLot =
            existingLots.find(
                lot =>
                    lot.id === lotId
            );

        if (updatedLot) {

            await selectLot(
                updatedLot
            );

        }
setButtonLoading(
    saveLotEditButton,
    false
);
        Swal.fire({
            toast: true,
            position: 'top-end',
            icon: 'success',
            title: 'Lot updated successfully.',
            background: '#0E5C17',
            color: '#FFFFFF',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true,
            showClass: {
                popup: ''
            },
            hideClass: {
                popup: ''
            }
        });
    }
);
};
```

## `resources/js/map/lot-search.js`

```javascript
import L from 'leaflet';

export const setupLotSearch = ({
    map,
    existingLots,
    selectLot
}) => {

const searchContainer =
    document.querySelector(
        '.map-search'
    );

const searchInput =
    document.getElementById(
        'map-search'
    );

const searchResults =
    document.getElementById(
        'map-search-results'
    );

    if (
        !searchContainer ||
        !searchInput ||
        !searchResults
    ) {
        return;
    }

    L.DomEvent.disableClickPropagation(
        searchContainer
    );

    L.DomEvent.disableScrollPropagation(
        searchContainer
    );

    // =========================
    // HIDE RESULTS
    // =========================

    const hideResults = () => {

        searchResults.innerHTML = '';

        searchResults.classList.add(
            'd-none'
        );
    };

    // =========================
    // NORMALIZE VALUE
    // =========================

    const normalize = (value) => {

        return String(
            value ?? ''
        )
            .trim()
            .toLowerCase();
    };

    // =========================
    // FILTER LOTS
    // =========================

    const searchLots = (search) => {

        const query =
            normalize(search);

        if (!query) {
            return [];
        }

        return existingLots.filter(
            (existingLot) => {

                const lot =
                    existingLot.lot;

                if (!lot) {
                    return false;
                }

                return (
                    normalize(
                        lot.lot_tag
                    ).includes(query) ||

                    normalize(
                        lot.lot_name
                    ).includes(query)
                );
            }
        );
    };

    // =========================
    // CREATE RESULT
    // =========================

    const createResult = (
        existingLot
    ) => {

        const lot =
            existingLot.lot;

        const button =
            document.createElement(
                'button'
            );

        button.type =
            'button';

        button.className =
            'lot-search-result';

const title =
    document.createElement(
        'div'
    );

title.className =
    'lot-search-result-title';

title.textContent =
    `${lot.lot_tag || 'No Lot Tag'} - ${lot.lot_name || 'Unnamed Lot'}`;

const description =
    document.createElement(
        'div'
    );

description.className =
    'lot-search-result-description';

description.textContent =
    lot.description ||
    'No description';

button.append(
    title,
    description
);

button.addEventListener(
    'click',
    async () => {

        await selectLot(
            existingLot
        );

        if (
            existingLot.polygon
        ) {
            map.fitBounds(
                existingLot.polygon
                    .getBounds(),
                {
                    padding: [
                        100,
                        100
                    ],

                    maxZoom: 20
                }
            );
        }

        searchInput.value =
            lot.lot_tag ||
            lot.lot_name ||
            '';

        hideResults();
    }
);

        return button;
    };

    // =========================
    // SHOW RESULTS
    // =========================

    const showResults = (
        lots
    ) => {

        searchResults.innerHTML = '';

        if (!lots.length) {

            const empty =
                document.createElement(
                    'div'
                );

            empty.className =
                'lot-search-empty';

            empty.textContent =
                'No lots found.';

            searchResults.appendChild(
                empty
            );

            searchResults.classList.remove(
                'd-none'
            );

            return;
        }

        for (const lot of lots) {

            searchResults.appendChild(
                createResult(
                    lot
                )
            );
        }

        searchResults.classList.remove(
            'd-none'
        );
    };

    // =========================
    // SEARCH INPUT
    // =========================

    searchInput.addEventListener(
        'input',
        () => {

            const search =
                searchInput.value;

            if (!search.trim()) {

                hideResults();

                return;
            }

            const results =
                searchLots(
                    search
                );

            showResults(
                results
            );
        }
    );

    // =========================
    // SEARCH FOCUS
    // =========================

    searchInput.addEventListener(
        'focus',
        () => {

            const search =
                searchInput.value;

            if (!search.trim()) {
                return;
            }

            showResults(
                searchLots(
                    search
                )
            );
        }
    );

    // =========================
    // CLOSE WHEN CLICKING OUTSIDE
    // =========================

    document.addEventListener(
        'click',
        (event) => {

            if (
                searchContainer.contains(
                    event.target
                )
            ) {
                return;
            }

            hideResults();
        }
    );
};
```

## `resources/js/map/panorama.js`

```javascript
import L from 'leaflet';
import 'pannellum/build/pannellum.css';

export const setupPanorama = () => {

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

    // =========================
    // PREVENT MAP INTERACTION
    // =========================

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

            if (panoramaModal) {

                panoramaModal.style.display =
                    'none';

            }

        }
    );

    return {
        openViewpointPanorama
    };

};
```

## `resources/js/map/lot-geometry.js`

```javascript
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
```

## `resources/views/map/index.blade.php`

```blade
@extends('layouts.app')

@section('bodyClass', 'map-page')

@section('content')

<div id="map">

{{-- ========================= --}}
{{-- CREATE LOT DETAILS PANEL --}}
{{-- ========================= --}}

{{-- ========================= --}}
{{-- CREATE LOT DETAILS PANEL --}}
{{-- ========================= --}}

<div
    id="lot-details-panel"
    class="lot-details-panel"
    style="display: none;"
>

    <div class="lot-details-body create-lot-body">

        <div class="mb-3">

            <label
                for="lot-tag"
                class="form-label fw-semibold"
            >
                Lot Tag
            </label>

            <input
                type="text"
                id="lot-tag"
                class="form-control"
                placeholder="e.g. 1B"
            >

        </div>


        <div class="mb-3">

            <label
                for="lot-name"
                class="form-label fw-semibold"
            >
                Lot Name
            </label>

            <input
                type="text"
                id="lot-name"
                class="form-control"
                placeholder="Enter lot name"
            >

        </div>


        <div class="mb-3">

            <label
                for="lot-description"
                class="form-label fw-semibold"
            >
                Description
            </label>

            <textarea
                id="lot-description"
                class="form-control"
                rows="4"
                placeholder="Enter lot description"
            ></textarea>

        </div>


        <div class="mb-3">

            <label
                for="lot-status"
                class="form-label fw-semibold"
            >
                Status
            </label>

            <select
                id="lot-status"
                class="form-select"
            >
                <option value="Active">
                    Active
                </option>

                <option value="Inactive">
                    Inactive
                </option>
            </select>

        </div>


        {{-- ========================= --}}
        {{-- CREATE LOT VIEWPOINTS --}}
        {{-- ========================= --}}

        <div class="create-lot-viewpoints">

            <div class="lot-tab-actions">

                <button
                    type="button"
                    id="add-lot-viewpoint"
                    class="btn btn-success"
                >
                    <span class="material-icons">
                        add_location_alt
                    </span>

                    Add Viewpoint
                </button>

            </div>


            <div
                id="new-lot-viewpoint-form"
                class="lot-saved-viewpoint mb-3"
                style="display: none;"
            >

                <div class="d-flex align-items-start gap-2">

                    <div class="flex-grow-1">

                        <div class="fw-semibold mb-2">
                            New Viewpoint
                        </div>

                        <div class="row g-2 mb-2">

                            <div class="col-6">

                                <input
                                    type="number"
                                    step="any"
                                    id="new-lot-viewpoint-lat"
                                    class="form-control form-control-sm"
                                    placeholder="Latitude"
                                >

                            </div>

                            <div class="col-6">

                                <input
                                    type="number"
                                    step="any"
                                    id="new-lot-viewpoint-lng"
                                    class="form-control form-control-sm"
                                    placeholder="Longitude"
                                >

                            </div>

                        </div>


                        <input
                            type="file"
                            id="new-lot-viewpoint-image"
                            class="form-control form-control-sm mb-2"
                            accept="image/*"
                        >


                        <div class="text-muted small mb-2">
                            Click inside the lot or enter coordinates manually.
                        </div>


<button
    type="button"
    id="save-new-lot-viewpoint"
    class="btn btn-success btn-sm"
>
    <span class="material-icons">
        save
    </span>

    Save Viewpoint
</button>

                    </div>


                    <button
                        type="button"
                        id="cancel-new-lot-viewpoint"
                        class="btn btn-sm btn-light"
                        aria-label="Cancel"
                    >
                        <span class="material-icons">
                            close
                        </span>
                    </button>

                </div>

            </div>


            <div class="lot-tab-section-title">
                360 Viewpoints
            </div>


            <div
                id="lot-viewpoints-list"
                class="lot-viewpoints-list"
            >

                <div
                    id="no-viewpoints"
                    class="lot-saved-viewpoint"
                >

                    <div class="lot-saved-viewpoint-info">

                        <span class="material-icons">
                            location_on
                        </span>

                        <div>

                            <div class="fw-semibold">
                                No viewpoints added
                            </div>

                            <div class="text-muted small">
                                Add a viewpoint to place a 360° image on the map.
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>

    </div>


    <div class="lot-details-footer">

        <button
            type="button"
            id="cancel-lot-details"
            class="btn btn-secondary"
        >
            Cancel
        </button>

        <button
            type="button"
            id="save-lot"
            class="btn btn-success"
        >
            Save Lot
        </button>

    </div>

</div>

{{-- ========================= --}}
{{-- VIEW EXISTING LOT PANEL --}}
{{-- ========================= --}}

@include('map.partials.lot-details-panel')


{{-- ========================= --}}
{{-- EDIT EXISTING LOT PANEL --}}
{{-- ========================= --}}

<div
    id="edit-lot-details-panel"
    class="lot-details-panel"
    style="display: none;"
>

    <div class="lot-details-header">

        <div>
            <h5 class="mb-1 fw-bold">
                Edit Lot
            </h5>

            <small class="text-muted">
                Update lot information and boundary.
            </small>
        </div>

        <button
            type="button"
            id="close-lot-edit"
            class="btn btn-light lot-details-close"
            aria-label="Close"
        >
            <span class="material-icons">
                close
            </span>
        </button>

    </div>

    <div class="lot-details-body">

        <div class="mb-3">

            <label
                for="edit-lot-tag"
                class="form-label fw-semibold"
            >
                Lot Tag
            </label>

            <input
                type="text"
                id="edit-lot-tag"
                class="form-control"
            >

        </div>

        <div class="mb-3">

            <label
                for="edit-lot-name"
                class="form-label fw-semibold"
            >
                Lot Name
            </label>

            <input
                type="text"
                id="edit-lot-name"
                class="form-control"
            >

        </div>

        <div class="lot-detail-box lot-description-box">

            <label
                for="edit-lot-description"
                class="form-label fw-semibold"
            >
                Description
            </label>

            <textarea
                id="edit-lot-description"
                class="form-control"
                rows="4"
            ></textarea>

        </div>

        <div class="mb-3">

            <label
                for="edit-lot-status"
                class="form-label fw-semibold"
            >
                Status
            </label>

            <select
                id="edit-lot-status"
                class="form-select"
            >
                <option value="Active">
                    Active
                </option>

                <option value="Inactive">
                    Inactive
                </option>
            </select>

        </div>

        <div class="lot-edit-boundary-note">

            <span class="material-icons">
                info
            </span>

            <div>
                <div class="fw-semibold">
                    Lot Boundary
                </div>

                <div class="text-muted small">
                    Drag the boundary points on the map to adjust the lot shape.
                </div>
            </div>

        </div>

    </div>

    <div class="lot-details-footer">

        <button
            type="button"
            id="cancel-lot-edit"
            class="btn btn-secondary"
        >
            Cancel
        </button>

        <button
            type="button"
            id="save-lot-edit"
            class="btn btn-success"
        >
            Save Changes
        </button>

    </div>

</div>


    {{-- ========================= --}}
    {{-- SEARCH --}}
    {{-- ========================= --}}

    <div class="map-search">

        <input
            type="text"
            id="map-search"
            placeholder="Search..."
        >

        <button
            type="button"
            id="map-search-button"
        >
            <span class="material-icons">
                search
            </span>
        </button>
<div
    id="map-search-results"
    class="map-search-results d-none"
></div>
    </div>


    {{-- ========================= --}}
    {{-- LOT CONTROLS --}}
    {{-- ========================= --}}

    <div class="map-lot-controls">

        <button
            type="button"
            id="create-lot-button"
            class="btn btn-success"
        >

            <span class="material-icons align-middle">
                add
            </span>

            Create Lot

        </button>

        <button
            type="button"
            id="cancel-lot-button"
            class="btn btn-light"
            style="display: none;"
        >
            Cancel
        </button>

        <button
            type="button"
            id="undo-lot-point-button"
            class="btn btn-secondary"
            style="display: none;"
        >
            Undo
        </button>

        <button
            type="button"
            id="confirm-lot-button"
            class="btn btn-success"
            style="display: none;"
        >
            Confirm
        </button>

    </div>


{{-- ========================= --}}
{{-- COORDINATE ENTRY PANEL --}}
{{-- ========================= --}}

<div
    id="lot-coordinate-panel"
    class="lot-details-panel"
    style="display: none;"
>

    <div class="lot-details-header">

        <div>
            <h5 class="mb-1 fw-bold">
                Enter Coordinates
            </h5>

            <small class="text-muted">
                Add at least three points to create the lot boundary
            </small>
        </div>

    </div>

    <div class="lot-details-body">

        <div
            id="lot-coordinate-list"
        ></div>

        <button
            type="button"
            id="add-coordinate-row"
            class="btn btn-outline-success w-100 mt-2"
        >
            <span class="material-icons align-middle">
                add
            </span>

            Add Point
        </button>

    </div>

    <div class="lot-details-footer">

        <button
            type="button"
            id="cancel-coordinate-entry"
            class="btn btn-light"
        >
            Cancel
        </button>

        <button
            type="button"
            id="confirm-coordinate-entry"
            class="btn btn-success"
        >
            Create
        </button>

    </div>

</div>
{{-- ========================= --}}
{{-- 360 VIEWPOINT MODAL --}}
{{-- ========================= --}}

<div
    id="viewpoint-panorama-modal"
    class="viewpoint-panorama-modal"
    style="display: none;"
>

    <div class="viewpoint-panorama-container">

        <div class="viewpoint-panorama-header">

            <div class="fw-semibold">
                360 Viewpoint
            </div>

            <button
                type="button"
                id="close-viewpoint-panorama"
                class="btn btn-sm btn-light"
                aria-label="Close"
            >
                <span class="material-icons">
                    close
                </span>
            </button>

        </div>

        <div
            id="viewpoint-panorama"
            class="viewpoint-panorama"
        ></div>

    </div>

</div>
    {{-- ========================= --}}
    {{-- ZOOM --}}
    {{-- ========================= --}}

    <div class="map-zoom">

        <button
            type="button"
            id="map-zoom-in"
        >
            <span class="material-icons">
                add
            </span>
        </button>

        <button
            type="button"
            id="map-zoom-out"
        >
            <span class="material-icons">
                remove
            </span>
        </button>

    </div>

</div>

@endsection
```

## `resources/views/map/partials/lot-details-panel.blade.php`

```blade
<div
    id="view-lot-details-panel"
    class="lot-details-panel"
    style="display: none;"
>

    {{-- TABS --}}
    <div class="lot-panel-tabs">

        <button
            type="button"
            class="lot-panel-tab active"
            data-lot-tab="details"
        >
            Details
        </button>

        <button
            type="button"
            class="lot-panel-tab"
            data-lot-tab="schedules"
        >
            Schedules
        </button>

        <button
            type="button"
            class="lot-panel-tab"
            data-lot-tab="viewpoints"
        >
            Viewpoints
        </button>

        <button
            type="button"
            id="close-lot-details"
            class="lot-panel-close"
            aria-label="Close"
        >
            <span class="material-icons">
                close
            </span>
        </button>

    </div>


    <div class="lot-details-body">

        {{-- ========================= --}}
        {{-- DETAILS TAB --}}
        {{-- ========================= --}}

        <div
            id="lot-tab-details"
            class="lot-tab-content active"
        >

            <div class="lot-tab-actions">

<button
    type="button"
    id="edit-lot-details"
    class="btn btn-secondary"
>
    <span class="material-icons align-middle">
        edit
    </span>

    Edit Lot
</button>

                @if(auth()->user()->role === 'Admin')

<button
    type="button"
    id="delete-lot"
    class="btn btn-danger"
>
    <span class="material-icons align-middle">
        delete
    </span>

    Delete
</button>

                @endif

            </div>


            <div class="lot-detail-box">

                <div class="lot-detail-label">
                    Lot Tag
                </div>

                <div
                    id="view-lot-tag"
                    class="lot-detail-value"
                ></div>

            </div>


            <div class="lot-detail-box">

                <div class="lot-detail-label">
                    Lot Name
                </div>

                <div
                    id="view-lot-name"
                    class="lot-detail-value"
                ></div>

            </div>


            <div class="lot-detail-box">

                <div class="lot-detail-label">
                    Status
                </div>

                <div>
                    <span
                        id="view-lot-status"
                        class="lot-status-badge"
                    ></span>
                </div>

            </div>


            <div class="lot-detail-box lot-detail-description-box">

                <div class="lot-detail-label">
                    Description
                </div>

                <div
                    id="view-lot-description"
                    class="lot-detail-value"
                ></div>

            </div>

        </div>


        {{-- ========================= --}}
        {{-- SCHEDULES TAB --}}
        {{-- ========================= --}}

        <div
            id="lot-tab-schedules"
            class="lot-tab-content"
        >

            <div class="lot-tab-actions">

                <button
                    type="button"
                    id="schedule-lot-activity"
                    class="btn btn-success"
                >
                    <span class="material-icons">
                        event_available
                    </span>

                    Schedule Activity
                </button>

<a
    href="{{ route('activities.index') }}"
    class="btn btn-info text-white"
>
    <span class="material-icons">
        list_alt
    </span>

    View All
</a>

            </div>


            <div class="lot-tab-section-title">
                Upcoming Activities
            </div>

            <div
                id="lot-upcoming-activities"
                class="lot-upcoming-activities"
            ></div>

        </div>


        {{-- ========================= --}}
        {{-- VIEWPOINTS TAB --}}
        {{-- ========================= --}}

        <div
            id="lot-tab-viewpoints"
            class="lot-tab-content"
        >

            <div class="lot-tab-actions">

                <button
                    type="button"
                    id="add-existing-lot-viewpoint"
                    class="btn btn-success"
                >
                    <span class="material-icons">
                        add_location_alt
                    </span>

                    Add Viewpoint
                </button>

            </div>

<div
    id="new-viewpoint-form"
    class="lot-saved-viewpoint mb-3"
    style="display: none;"
>

    <div class="d-flex align-items-start gap-2">

        <div class="flex-grow-1">

            <div class="fw-semibold mb-2">
                New Viewpoint
            </div>

            <div class="row g-2 mb-2">

                <div class="col-6">

                    <input
                        type="number"
                        step="any"
                        id="new-viewpoint-lat"
                        class="form-control form-control-sm"
                        placeholder="Latitude"
                    >

                </div>

                <div class="col-6">

                    <input
                        type="number"
                        step="any"
                        id="new-viewpoint-lng"
                        class="form-control form-control-sm"
                        placeholder="Longitude"
                    >

                </div>

            </div>

            <input
                type="file"
                id="new-viewpoint-image"
                class="form-control form-control-sm mb-2"
                accept="image/*"
            >

            <div class="text-muted small mb-2">
                Click inside the lot or enter coordinates manually.
            </div>

            <button
                type="button"
                id="save-new-viewpoint"
                class="btn btn-success btn-sm"
            >
                Save Viewpoint
            </button>

        </div>

        <button
            type="button"
            id="cancel-new-viewpoint"
            class="btn btn-sm btn-light"
            aria-label="Cancel"
        >
            <span class="material-icons">
                close
            </span>
        </button>

    </div>

</div>

            <div class="lot-tab-section-title">
                360 Viewpoints
            </div>

            <div
                id="view-lot-viewpoints-list"
                class="lot-viewpoints-list"
            ></div>

        </div>

    </div>

</div>
```
