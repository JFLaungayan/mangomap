    import { fetchMapLots } from '../lots/api.js';
    import { createLotPolygon, createLotMarker } from './lot-layer.js';
    import { setupLotActivityCalendar } from './lot-activity-calendar.js';

    export const setupLotDisplay = ({
        map,
        existingLots,
        existingLotPins,
        existingLotBoundaries,
        onLotClick
    }) => {
        let lotPinsVisible = true;
        let lotBoundariesVisible = true;
        let selectedLotId = null;

        const renderLotLayers = () => {
            existingLots.forEach(lot => {
                const isSelected = lot.id === selectedLotId;
                lot.polygon.setStyle({
                    color: '#4d96d1',
                    fillColor: '#4d96d1',
                    weight: isSelected ? 3 : 2.5,
                    opacity: lotBoundariesVisible ? 1 : 0,
                    fillOpacity: lotBoundariesVisible ? (isSelected ? 0.22 : 0.11) : 0,
                });
            });

            if (lotPinsVisible && !map.hasLayer(existingLotPins)) {
                map.addLayer(existingLotPins);
            } else if (!lotPinsVisible && map.hasLayer(existingLotPins)) {
                map.removeLayer(existingLotPins);
            }

            if (lotBoundariesVisible && !map.hasLayer(existingLotBoundaries)) {
                map.addLayer(existingLotBoundaries);
            } else if (!lotBoundariesVisible && map.hasLayer(existingLotBoundaries)) {
                map.removeLayer(existingLotBoundaries);
            }
        };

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

        const viewLotTreeCount =
            document.getElementById(
                'view-lot-tree-count'
            );

        const viewLotDescription =
            document.getElementById(
                'view-lot-description'
            );

        const viewLotStatus =
            document.getElementById(
                'view-lot-status'
            );
        const lotActivityCalendar =
        document.getElementById(
            'lot-activity-calendar'
        );
        const { renderLot: renderLotActivityCalendar } = setupLotActivityCalendar(lotActivityCalendar);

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

        const showExistingLotBorders = renderLotLayers;

        // =========================
        // HIDE EXISTING LOT BORDERS
        // =========================

        const hideExistingLotBorders = renderLotLayers;

        // =========================
        // LOAD EXISTING LOTS
        // =========================

        const loadExistingLots = async () => {

            try {

                const lots = await fetchMapLots();

                existingLotPins.clearLayers();
                existingLotBoundaries.clearLayers();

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

                        existingLotBoundaries.addLayer(
                            polygon
                        );

                        existingLotPins.addLayer(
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

                        polygon.on(
                            'click',
                            () => {
                                onLotClick(lotObject);
                            }
                        );

                    }
                );

                renderLotLayers();

                if (
                    existingLotBoundaries
                        .getLayers()
                        .length > 0
                ) {

                    const bounds =
                        existingLotBoundaries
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

        const deselectLot = () => {
            selectedLotId = null;
            renderLotLayers();
        };

        // =========================
    // SHOW SELECTED LOT
    // =========================

    const showSelectedLot = selectedLot => {
        selectedLotId = selectedLot.id;
        renderLotLayers();
    };

    const setLotPinsVisible = visible => {
        lotPinsVisible = visible;
        renderLotLayers();
    };

    const setLotBoundariesVisible = visible => {
        lotBoundariesVisible = visible;
        renderLotLayers();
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

viewLotTreeCount.textContent =
    Number(lot.tree_count ?? 0).toLocaleString();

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
    renderLotActivityCalendar(lot);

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
    setLotPinsVisible,
    setLotBoundariesVisible,

    elements: {
        viewLotDetailsPanel,
        viewLotTag,
        viewLotName,
        viewLotTreeCount,
        viewLotDescription,
        viewLotStatus
    }
};

    };
