    import { fetchMapLots } from '../lots/api.js';
    import { createLotPolygon, createLotMarker } from './lot-layer.js';
    import { renderUpcomingActivities } from './upcoming-activities-view.js';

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
        // LOAD EXISTING LOTS
        // =========================

        const loadExistingLots = async () => {

            try {

                const lots = await fetchMapLots();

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
    renderUpcomingActivities(lotUpcomingActivities, lot);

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
        viewLotTreeCount,
        viewLotDescription,
        viewLotStatus
    }
};

    };
