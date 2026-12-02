# Requested Source Code Dump

This document consolidates the exact current contents of the requested project files. Each section is labeled by repository-relative filename.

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

## `resources/css/map.css`

```css
body.map-page main {
    padding: 0;
    overflow: hidden;
}

body.map-page #map {
    width: 100%;
    height: 100vh;
}

.lot-label {
    background: transparent;
    border: none;
}

.lot-label span {
    display: block;
    color: white;
    font-size: 16px;
    font-weight: bold;
    text-shadow:
        0 1px 3px rgba(0, 0, 0, 0.9),
        0 -1px 3px rgba(0, 0, 0, 0.9),
        1px 0 3px rgba(0, 0, 0, 0.9),
        -1px 0 3px rgba(0, 0, 0, 0.9);
    white-space: nowrap;
    transform: translate(-50%, -50%);
}

/* =========================
   MAP SEARCH
   ========================= */

.map-search {
    position: relative;
    top: 20px;
    left: 20px;
    z-index: 1100;

    display: flex;

    width: 320px;
    height: 40px;

    background: white;
    border-radius: 8px;

    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.map-search-results {
    position: absolute;

    top: calc(100% + 8px);
    left: 0;

    width: 100%;

    max-height: 300px;

    overflow-y: auto;

    background: #ffffff;

    border-radius: 8px;

    box-shadow:
        0 4px 12px
        rgba(0, 0, 0, 0.2);

    z-index: 1000;
}

.lot-search-result {
    display: block;

    width: 100%;

    padding: 10px 12px;

    border: 0;
    border-bottom: 1px solid #eeeeee;

    background: #ffffff;

    text-align: left;

    cursor: pointer;
}

.lot-search-result:last-child {
    border-bottom: 0;
}

.lot-search-result:hover {
    background: #f5f5f5;
}

.lot-search-result-title {
    overflow: hidden;

    font-weight: 600;

    text-overflow: ellipsis;
    white-space: nowrap;
}

.lot-search-result-description {
    margin-top: 3px;

    overflow: hidden;

    color: var(--bs-secondary-color);

    font-size: 0.8rem;

    text-overflow: ellipsis;
    white-space: nowrap;
}

.map-search input {
    flex: 1;
    min-width: 0;

    border: none;
    outline: none;

    padding: 0 14px;

    font-size: 14px;
}

#map-search-button {
    width: 40px;
    flex-shrink: 0;

    border: none;
    background: white;

    display: flex;
    align-items: center;
    justify-content: center;

    cursor: pointer;
}

#map-search-button:hover {
    background: #f1f1f1;
}


/* =========================
   CREATE LOT
   ========================= */

.map-create-lot {
    position: absolute;
    top: 20px;
    right: 20px;

    z-index: 1000;

    height: 40px;
    padding: 0 14px;
}


/* =========================
   LOT CONTROLS
   ========================= */

.map-lot-controls {
    position: absolute;

    top: 20px;
    left: 360px;

    z-index: 1000;

    display: flex;
    gap: 8px;
}

.map-lot-controls button {
    height: 40px;
}


/* =========================
   ZOOM
   ========================= */

.map-zoom {
    position: absolute;

    top: 72px;
    left: 20px;

    z-index: 1000;

    display: flex;
    flex-direction: column;

    background: white;

    border-radius: 8px;

    overflow: hidden;

    box-shadow: 0 2px 8px rgba(0, 0, 0, 0.2);
}

.map-zoom button {
    width: 36px;
    height: 36px;

    border: none;
    background: white;

    display: flex;
    align-items: center;
    justify-content: center;

    cursor: pointer;
}

.map-zoom button:hover {
    background: #f1f1f1;
}

.map-zoom button + button {
    border-top: 1px solid #ddd;
}


/* =========================
   LOT DETAILS PANEL
   ========================= */

.lot-details-panel {
    position: absolute;

    top: 0;
    right: 0;

    width: 360px;
    height: 100%;

    z-index: 2000;

    display: none;
    flex-direction: column;

    background: var(--bs-body-bg);

    border-left: 1px solid var(--bs-border-color);

    box-shadow:
        -2px 0 8px rgba(0, 0, 0, 0.12);

    overflow: hidden;
}

/* =========================
   LOT DETAILS HEADER
========================= */

.lot-details-header {
    position: relative;

    display: flex;
    align-items: flex-start;
    justify-content: space-between;

    padding: 18px 20px 14px;

    border-bottom: 0;
}

.lot-details-close {
    position: absolute;

    top: 12px;
    right: 12px;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 32px;
    height: 32px;

    padding: 0;

    border: 0;
    border-radius: 6px;

    background: transparent;
}

.lot-details-close:hover {
    background: var(--bs-tertiary-bg);
}
.lot-details-close .material-icons {
    font-size: 20px;
}

/* =========================
   LOT DETAILS BODY
   ========================= */

.lot-details-body {
    flex: 1;
    min-height: 0;

    padding: 12px 20px 20px;

    overflow-y: auto;
}

.lot-details-body .form-control,
.lot-details-body .form-select,
.lot-details-body textarea {
    width: 100%;
    max-width: 100%;

    box-sizing: border-box;
}

/* =========================
   LOT EDIT
========================= */

.lot-edit-boundary-note {
    display: flex;
    align-items: flex-start;
    gap: 10px;

    margin-top: 20px;
    padding: 12px 14px;

    border: 1px solid var(--bs-border-color);
    border-radius: 8px;

    background: var(--bs-tertiary-bg);
}

.lot-edit-boundary-note > .material-icons {
    flex-shrink: 0;

    margin-top: 1px;

    color: var(--bs-secondary-color);

    font-size: 20px;
}

/* =========================
   LOT DETAILS FOOTER
   ========================= */

.lot-details-footer {
    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: space-between;

    padding: 12px 20px;

    background: var(--bs-body-bg);

    border-top: 1px solid var(--bs-border-color);
}

.lot-details-footer .btn {
    min-width: 92px;

    padding: 7px 12px;

    font-size: 13px;
}
/* =========================
   POLYGON EDIT POINTS
   ========================= */

.leaflet-editing-icon {
    width: 12px !important;
    height: 12px !important;

    margin-left: -6px !important;
    margin-top: -6px !important;

    border-radius: 50% !important;

    background: white !important;
    border: 2px solid #3388ff !important;
}


/* =========================
   DARK MODE
   ========================= */

html.dark-mode .lot-details-panel {
    background: #303030;
    color: #f5f5f5;
}

html.dark-mode .lot-details-header {
    border-color: #505050;
}

html.dark-mode .lot-details-footer {
    background: #303030;
    border-color: #505050;
}

html.dark-mode .lot-details-body .text-muted {
    color: #bdbdbd !important;
}

html.dark-mode .lot-details-body .form-control,
html.dark-mode .lot-details-body .form-select {
    background: #3a3a3a;
    border-color: #555;
    color: #f5f5f5;
}

html.dark-mode .lot-details-body .form-control::placeholder {
    color: #aaa;
}

html.dark-mode .lot-details-body .form-select option {
    background: #3a3a3a;
    color: #f5f5f5;
}

.lot-map-pin {
    background: transparent;
    border: none;
}

.lot-map-pin-body {
    width: 46px;
    height: 46px;

    border-radius: 50%;

    background: #0E5C17;
    color: white;

    border: 3px solid white;

    display: flex;
    align-items: center;
    justify-content: center;

    font-size: 12px;
    font-weight: 700;

    box-shadow:
        0 2px 6px rgba(0, 0, 0, 0.35);

    white-space: nowrap;
}

.lot-map-pin-tip {
    width: 0;
    height: 0;

    margin: -4px auto 0;

    border-left: 8px solid transparent;
    border-right: 8px solid transparent;
    border-top: 12px solid #0E5C17;
}

.viewpoint-map-pin-body {
    width: 32px;
    height: 32px;

    border-radius: 50%;

    background: #a855f7;
    border: 3px solid #ffffff;

    display: flex;
    align-items: center;
    justify-content: center;

    box-shadow:
        0 2px 5px rgba(0, 0, 0, 0.4);

    cursor: pointer;
}

.viewpoint-map-pin-body .material-icons {
    color: #ffffff;
    font-size: 18px;
}

.viewpoint-map-pin-body:hover {
    transform: scale(1.1);
}

.viewpoint-map-pin {
    background: transparent !important;
    border: none !important;
}

.viewpoint-pin {
    width: 36px;
    height: 36px;

    background: #9c4dcc;
    border: 3px solid #ffffff;
    border-radius: 50% 50% 50% 0;

    display: flex;
    align-items: center;
    justify-content: center;

    transform: rotate(-45deg);

    box-shadow:
        0 2px 5px rgba(0, 0, 0, 0.45);

    cursor: pointer;
}

.viewpoint-pin .material-icons {
    color: #ffffff;
    font-size: 19px;

    /* Counter the pin rotation */
    transform: rotate(45deg);
}

.viewpoint-panorama-modal {
    position: absolute;
    inset: 0;
    z-index: 9999;
    pointer-events: auto;
    background: rgba(0, 0, 0, 0.65);

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 30px;
}

.viewpoint-panorama-container {
    width: min(1100px, 95%);
    height: min(700px, 90%);

    background: var(--bs-body-bg);
    border-radius: 12px;

    overflow: hidden;

    display: flex;
    flex-direction: column;
}

.viewpoint-panorama-header {
    padding: 14px 18px;

    display: flex;
    align-items: center;
    justify-content: space-between;

    border-bottom: 1px solid var(--bs-border-color);
}

.viewpoint-panorama {
    flex: 1;
    min-height: 0;
}

.create-lot-actions {
    display: flex !important;
    flex-direction: column;
    align-items: stretch !important;

    width: 100%;
    margin: 1.25rem 0 0 !important;
    padding: 0 1.5rem;
}

.create-lot-action-button {
    position: relative;

    width: 100%;
    margin: 0 0 0.75rem !important;
}

.create-lot-action-button:last-child {
    margin-bottom: 0 !important;
}

.create-lot-help {
    position: absolute;
    top: 50%;
    right: 14px;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 22px;
    height: 22px;

    border: 1px solid currentColor;
    border-radius: 50%;

    font-size: 13px;
    font-weight: 600;

    transform: translateY(-50%);
    opacity: 0.8;
}

.remove-coordinate-row {
    display: flex;
    align-items: center;
    justify-content: center;

    width: 38px;
    height: 38px;
    padding: 0;

    color: #dc3545;
    background: transparent;

    border: 1px solid var(--bs-border-color);
    border-radius: 6px;
}

.remove-coordinate-row:hover {
    color: #fff;
    background: #dc3545;
    border-color: #dc3545;
}

.remove-coordinate-row .material-icons {
    font-size: 20px;
}

.lot-upcoming-activity {
    display: block;

    padding: 8px 10px;

    border-bottom: 1px solid var(--bs-border-color);

    color: inherit;
    text-decoration: none;
}

.lot-upcoming-activity:hover {
    background: var(--bs-tertiary-bg);
}

.lot-upcoming-activity-title {
    font-size: 12px;
    font-weight: 600;
}

.lot-upcoming-activity-date,
.lot-upcoming-activity-type {
    font-size: 11px;

    color: var(--bs-secondary-color);
}

/* =========================
   LOT PANEL TABS
========================= */

.lot-panel-tabs {
    flex-shrink: 0;

    display: flex;
    align-items: stretch;

    height: 52px;

    padding: 0 8px 0 12px;

    background: var(--bs-body-bg);

    border-bottom: 1px solid var(--bs-border-color);
}

.lot-panel-tab {
    position: relative;

    display: flex;
    align-items: center;
    justify-content: center;

    padding: 0 10px;

    border: 0;

    background: transparent;

    color: var(--bs-secondary-color);

    font-size: 12px;
    font-weight: 600;

    cursor: pointer;
}

.lot-panel-tab:hover {
    color: var(--bs-body-color);
}

.lot-panel-tab.active {
    color: #198754;
}

.lot-panel-tab.active::after {
    content: '';

    position: absolute;

    right: 8px;
    bottom: -1px;
    left: 8px;

    height: 2px;

    background: #198754;
}

.lot-panel-close {
    flex-shrink: 0;

    display: flex;
    align-items: center;
    justify-content: center;

    width: 36px;
    height: 36px;

    margin: auto 0 auto auto;
    padding: 0;

    border: 0;
    border-radius: 6px;

    background: transparent;

    color: var(--bs-body-color);

    cursor: pointer;
}

.lot-panel-close:hover {
    background: var(--bs-tertiary-bg);
}

.lot-panel-close .material-icons {
    font-size: 20px;
}


/* =========================
   LOT TAB CONTENT
========================= */

#view-lot-details-panel .lot-details-body {
    flex: 1;
    min-height: 0;

    padding: 16px 20px 20px;

    overflow-y: auto;
}

.lot-tab-content {
    display: none;
}

.lot-tab-content.active {
    display: block;
}

.lot-tab-actions {
    display: flex;
    align-items: center;
    gap: 8px;

    margin-bottom: 16px;
}

.lot-tab-actions .btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 5px;

    min-height: 34px;

    padding: 6px 10px;

    font-size: 12px;
}

.lot-tab-actions .material-icons {
    font-size: 16px;
}

.lot-tab-section-title {
    margin-bottom: 10px;

    font-size: 13px;
    font-weight: 700;
}


/* =========================
   DETAILS TAB
========================= */

#lot-tab-details .lot-detail-box {
    display: flex;
    flex-direction: column;
    gap: 3px;

    margin-bottom: 10px;
    padding: 9px 11px;

    min-height: 54px;

    border: 1px solid var(--bs-border-color);
    border-radius: 6px;

    background: var(--bs-body-bg);
}

#lot-tab-details .lot-detail-label {
    color: var(--bs-secondary-color);

    font-size: 10px;
    font-weight: 500;
}

#lot-tab-details .lot-detail-value {
    min-height: 0;

    padding: 0;

    border: 0;

    background: transparent;

    color: var(--bs-body-color);

    font-size: 13px;
    font-weight: 500;
}

#lot-tab-details .lot-detail-description-box {
    min-height: 110px;
}

#lot-tab-details
.lot-detail-description-box
.lot-detail-value {
    white-space: pre-line;
}


/* =========================
   STATUS
========================= */

.lot-status-badge {
    display: inline-flex;
    align-items: center;

    width: auto;

    padding: 3px 8px;

    border-radius: 4px;

    font-size: 11px;
    font-weight: 600;
}

.lot-status-badge.is-active {
    color: #0f5132;
    background: #d1e7dd;
}

.lot-status-badge.is-inactive {
    color: #41464b;
    background: #e2e3e5;
}


/* =========================
   SCHEDULES TAB
========================= */

.lot-upcoming-activities {
    display: flex;
    flex-direction: column;

    margin: 0;
}

.lot-upcoming-activities > .text-muted {
    padding: 10px 0;

    font-size: 12px;
}

.lot-upcoming-activity {
    padding: 10px 0;

    border-bottom: 1px solid var(--bs-border-color);
}

.lot-upcoming-activity:last-child {
    border-bottom: 0;
}

.lot-upcoming-activity-title {
    font-size: 12px;
    font-weight: 600;
}

.lot-upcoming-activity-date,
.lot-upcoming-activity-type {
    color: var(--bs-secondary-color);

    font-size: 11px;
}


/* =========================
   VIEWPOINTS TAB
========================= */

#view-lot-viewpoints-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
}

.lot-saved-viewpoint {
    padding: 10px 12px;

    border: 1px solid var(--bs-border-color);
    border-radius: 6px;
}

.lot-saved-viewpoint-info {
    display: flex;
    align-items: center;
    gap: 8px;
}

.lot-saved-viewpoint-info .material-icons {
    color: var(--bs-secondary-color);

    font-size: 18px;
}

.lot-saved-viewpoint-actions {
    display: flex;
    gap: 6px;

    margin-top: 10px;
}

.create-lot-body {
    padding-top: 20px;
}

.create-lot-viewpoints {
    margin-top: 20px;
    padding-top: 16px;

    border-top: 1px solid var(--bs-border-color);
}

.create-viewpoint-button {
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

.create-viewpoint-button .material-icons {
    font-size: 16px;
}

.lot-empty-viewpoint {
    margin-top: 0;
}

#lot-viewpoints-list .lot-saved-viewpoint {
    padding: 10px 12px;

    border: 1px solid var(--bs-border-color);
    border-radius: 6px;

    background: var(--bs-body-bg);
}

#lot-viewpoints-list .lot-saved-viewpoint-actions .btn {
    display: inline-flex;
    align-items: center;
    gap: 5px;

    font-size: 12px;
}

#lot-viewpoints-list .lot-saved-viewpoint-actions .material-icons {
    font-size: 16px;
}

/* =========================
   VIEWPOINT PLACEMENT CURSOR
========================= */

#map.placing-viewpoint {
    cursor: crosshair !important;
}

#map.placing-viewpoint .leaflet-pane,
#map.placing-viewpoint .leaflet-interactive {
    cursor: crosshair !important;
}

#map.placing-viewpoint .lot-details-panel {
    cursor: default !important;
}

#map.placing-viewpoint button {
    cursor: pointer !important;
}

#map.placing-viewpoint input {
    cursor: text !important;
}

/* =========================
   VIEWPOINT ACTION BUTTONS
========================= */

.viewpoint-action-button {
    display: inline-flex;
    align-items: center;
    gap: 4px;

    padding: 4px 8px;

    font-size: 12px;
    line-height: 1;

    border: none;
}

.viewpoint-action-button .material-icons {
    font-size: 16px;
}

.viewpoint-view-button {
    background: #0dcaf0;
    color: #fff;
}

.viewpoint-view-button:hover {
    background: #31d2f2;
    color: #fff;
}

.viewpoint-delete-button {
    background: #dc3545;
    color: #fff;
}

.viewpoint-delete-button:hover {
    background: #bb2d3b;
    color: #fff;
}

.lot-upcoming-activity-header {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 8px;
}

.leaflet-container .lot-upcoming-activity-title {
    color: #000;
    font-size: 13px;
    font-weight: 700;
    text-decoration: none;
}

.leaflet-container .lot-upcoming-activity-title:hover {
    color: #000;
    text-decoration: underline;
}

.lot-upcoming-activity-buttons {
    display: flex;
    align-items: center;
    gap: 4px;
    flex-shrink: 0;
}

.lot-activity-button {
    display: inline-flex;
    align-items: center;
    gap: 3px;

    padding: 4px 6px;

    font-size: 11px;
    line-height: 1;

    color: #fff;
    border: 0;
}

.lot-activity-button .material-icons {
    font-size: 14px;
}

.lot-activity-button:hover,
.lot-activity-button:focus,
.lot-activity-button:active {
    color: #fff;
}

#edit-lot-details,
#delete-lot {
    display: inline-flex;
    align-items: center;
    gap: 5px;

    color: #fff;
}

#edit-lot-details .material-icons,
#delete-lot .material-icons {
    font-size: 16px;
}

.create-lot-viewpoints {
    margin-top: 20px;
    padding-top: 16px;

    border-top: 1px solid var(--bs-border-color);
}

.create-viewpoint-button {
    display: inline-flex;
    align-items: center;
    gap: 5px;

    font-size: 12px;
}

.create-viewpoint-button .material-icons {
    font-size: 16px;
}

#lot-details-panel textarea {
    min-height: 100px;
    resize: vertical;
}

#save-new-lot-viewpoint {
    display: inline-flex;
    align-items: center;
    gap: 5px;

    padding: 6px 10px;

    font-size: 12px;
    line-height: 1;
}

#save-new-lot-viewpoint .material-icons {
    font-size: 16px;
}

#save-new-viewpoint {
    display: inline-flex;
    align-items: center;
    gap: 5px;

    padding: 6px 10px;

    font-size: 12px;
    line-height: 1;
}

#save-new-viewpoint .material-icons {
    font-size: 16px;
}
```

## `app/Http/Controllers/MapController.php`

```php
<?php

namespace App\Http\Controllers;

use App\Models\Lot;

class MapController extends Controller
{
    public function index()
    {
        $lots = Lot::all();

        return view('map.index', compact('lots'));
    }

    public function destroy(Lot $lot)
    {
        if (auth()->user()->role !== 'Admin') {
            return response()->json([
                'message' => 'You are not authorized to delete lots.'
            ], 403);
        }

        $lot->delete();

        return response()->json([
            'message' => 'Lot deleted successfully.'
        ]);
    }
}
```

## `app/Models/Lot.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
class Lot extends Model
{
    protected $table = 'lots';

    protected $fillable = [
        'lot_tag',
        'lot_name',
        'description',
        'status',
        'coordinates',
    ];

    protected $casts = [
        'coordinates' => 'array',
    ];

    public function viewpoints()
    {
        return $this->hasMany(LotViewpoint::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }
}
```

## `app/Models/Activity.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Activity extends Model
{
    protected $fillable = [
        'lot_id',
        'activity_type',
        'title',
        'description',
        'scheduled_date',
        'status',
        'remarks',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_date' => 'date:Y-m-d',
        ];
    }

    public function lot(): BelongsTo
    {
        return $this->belongsTo(Lot::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(
            User::class,
            'created_by'
        );
    }
}
```

## `app/Models/LotViewpoint.php`

```php
<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LotViewpoint extends Model
{
    protected $fillable = [
        'lot_id',
        'coordinates',
        'image',
    ];

    protected $casts = [
        'coordinates' => 'array',
    ];

    public function lot()
    {
        return $this->belongsTo(Lot::class);
    }
}
```
