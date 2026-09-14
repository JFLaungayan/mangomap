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
