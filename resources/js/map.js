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
