/** Creates the map's lot-selection workflow around shared map state. */
export const createLotSelector = ({
    map,
    existingLots,
    getSelectedLot,
    setSelectedLot,
    getEditingExistingLot,
    setEditingExistingLot,
    loadExistingLots,
    deselectLot,
    showSelectedLot,
    showLotDetails,
    detailsPanel,
}) => async lotObject => {
    let selectedLot = getSelectedLot();

    if (selectedLot && getEditingExistingLot()) {
        const clickedLotId = lotObject.id;

        if (selectedLot.polygon.editing?.enabled()) {
            selectedLot.polygon.editing.disable();
        }

        selectedLot.viewpointMarkers.forEach(marker => {
            if (map.hasLayer(marker)) map.removeLayer(marker);
        });
        selectedLot.viewpointMarkers = [];
        setEditingExistingLot(false);

        await loadExistingLots();
        setSelectedLot(null);
        lotObject = existingLots.find(lot => lot.id === clickedLotId);

        if (!lotObject) return;
        selectedLot = null;
    }

    if (selectedLot) deselectLot(selectedLot);

    setSelectedLot(lotObject);
    showSelectedLot(lotObject);
    lotObject.polygon.bringToFront();
    showLotDetails(lotObject.lot);

    requestAnimationFrame(() => {
        const panelWidth = detailsPanel?.getBoundingClientRect().width ?? 0;

        map.fitBounds(lotObject.polygon.getBounds(), {
            paddingTopLeft: [80, 80],
            paddingBottomRight: [panelWidth + 80, 80],
            maxZoom: 20,
            animate: false,
        });
    });
};
