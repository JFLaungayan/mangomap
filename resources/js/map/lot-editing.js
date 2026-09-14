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
