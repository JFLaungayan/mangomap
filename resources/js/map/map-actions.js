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

    if (document.getElementById('quick-activity-card')?.querySelector('.quick-activity-errors')) {
        const lotId = Number(document.getElementById('quick-activity-lot-id')?.value);
        const lotObject = existingLots.find(lot => lot.id === lotId);
        if (lotObject) {
            await selectLot(lotObject);
            setLotPanelTab?.('schedules');
            const card = document.getElementById('quick-activity-card');
            if (card) card.hidden = false;
            return;
        }
    }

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
