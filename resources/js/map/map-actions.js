/** Opens a map action requested through the page URL. */
export const openRequestedMapAction = async ({
    search,
    existingLots,
    selectLot,
    createLotButton,
    editLotButton,
    scheduleLotActivityButton,
    setLotPanelTab,
}) => {
    const params = new URLSearchParams(search);
    const action = params.get('action');
    const requestedLotId = Number(params.get('lot'));

    if (action === 'schedule-activity') {
        const lotObject = existingLots.find(lot => lot.id === requestedLotId);
        if (!lotObject) return;

        await selectLot(lotObject);
        scheduleLotActivityButton?.click();
        return;
    }

    if (action === 'create') {
        createLotButton?.click();
        return;
    }

    if (!requestedLotId) return;

    const lotObject = existingLots.find(lot => lot.id === requestedLotId);
    if (!lotObject) return;

    await selectLot(lotObject);

    if (action === 'edit') editLotButton?.click();
    if (params.get('tab')) setLotPanelTab?.(params.get('tab'));
};
