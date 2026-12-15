import L from 'leaflet';
import 'leaflet/dist/leaflet.css';
import 'leaflet-draw';
import 'leaflet-draw/dist/leaflet.draw.css';
import { setupPanorama } from './panorama.js';
import { createLotGeometry } from './lot-geometry.js';
import { setupViewpoints } from './viewpoints.js';
import { setupLotDisplay } from './lot-display.js';
import { setupLotEditing } from './lot-editing.js';
import { setupLotCreation } from './lot-creation.js';
import { setupLotCoordinateEntry } from './lot-coordinate-entry.js';
import { setupLotSearch } from './lot-search.js';
import { createLotSelector } from './lot-selection.js';
import { openRequestedMapAction } from './map-actions.js';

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
    let selectLot;

    let newLotPolygon = null;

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

    // =========================
    // BUTTONS
    // =========================

    const createLotButton =
        document.getElementById(
            'create-lot-button'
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

selectLot = createLotSelector({
    map,
    existingLots,
    getSelectedLot: () => selectedLot,
    setSelectedLot: value => { selectedLot = value; },
    getEditingExistingLot: () => editingExistingLot,
    setEditingExistingLot: value => { editingExistingLot = value; },
    loadExistingLots,
    deselectLot,
    showSelectedLot,
    showLotDetails,
    detailsPanel: viewLotDetailsPanel,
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

    setupLotCreation({
    drawnItems,

    getNewLotPolygon: () =>
        newLotPolygon,

    setNewLotPolygon: value => {
        newLotPolygon = value;
    },

    overlapsExistingLot,

    getViewpoints,
    clearViewpoints,

    loadExistingLots,

    elements: {
        createLotButton,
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
    () => {

        openCoordinateEntry();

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

// =========================
// INITIAL LOAD
// =========================

loadExistingLots()
    .then(() => openRequestedMapAction({
        search: window.location.search,
        existingLots,
        selectLot,
        createLotButton,
        editLotButton: editLotDetailsButton,
        scheduleLotActivityButton,
    }));

// Refresh map data when idle. Avoid rebuilding layers while a lot is selected
// or being edited so the refresh cannot interrupt an in-progress interaction.
window.setInterval(() => {
    if (
        document.visibilityState === 'visible' &&
        !editingExistingLot
    ) {
        const selectedLotId = selectedLot?.id;
        const activeTab = document.querySelector('.lot-panel-tab.active')?.dataset.lotTab;

        loadExistingLots().then(async () => {
            if (!selectedLotId) return;

            const refreshedLot = existingLots.find(lot => lot.id === selectedLotId);
            if (!refreshedLot) return;

            await selectLot(refreshedLot);
            setLotPanelTab(activeTab || 'details');
        });
    }
}, 30_000);


}
