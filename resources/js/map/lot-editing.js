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
    setLotDetailsEditing,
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

    setLotDetailsEditing(
        false
    );

    editLotDetailsButton.textContent =
        'Edit';

    cancelLotEditButton.style.display =
        'none';

    if (deleteLotButton) {
        deleteLotButton.style.display =
            '';
    }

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
        async () => {

            const selectedLot =
                getSelectedLot();

            if (!selectedLot) {
                return;
            }

            const polygon =
                selectedLot.polygon;

            // =========================
            // ENTER EDIT MODE
            // =========================

            if (
                !getEditingExistingLot()
            ) {

                setEditingExistingLot(
                    true
                );

                showExistingLotBorders();

                polygon.setStyle({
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

                setLotDetailsEditing(
                    true
                );

                setLotViewpointsEditing(
                    selectedLot,
                    true
                );

                if (
                    polygon.editing &&
                    typeof polygon.editing.enable ===
                        'function'
                ) {

                    polygon.editing.enable();

                    enableVertexSnapping(
                        polygon,
                        selectedLot.id
                    );

                }

                editLotDetailsButton.textContent =
                    'Save Changes';

                cancelLotEditButton.style.display =
                    '';

                if (deleteLotButton) {
                    deleteLotButton.style.display =
                        'none';
                }

                return;

            }

            // =========================
            // CHECK OVERLAP
            // =========================

            if (
                overlapsExistingLot(
                    polygon,
                    selectedLot.id
                )
            ) {

                alert(
                    'This lot overlaps with another lot.'
                );

                return;

            }

            // =========================
            // GET COORDINATES
            // =========================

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

            // =========================
            // UPDATE LOT
            // =========================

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

                                'Accept':
                                    'application/json'
                            },

                            body:
                                JSON.stringify({
                                    lot_tag:
                                        viewLotTag.value.trim(),

                                    lot_name:
                                        viewLotName.value.trim(),

                                    description:
                                        viewLotDescription.value.trim(),

                                    status:
                                        viewLotStatus.value,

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

                alert(
                    'Failed to update lot.'
                );

                return;

            }

            const contentType =
                response.headers.get(
                    'content-type'
                );

            if (
                !contentType ||
                !contentType.includes(
                    'application/json'
                )
            ) {

                const errorText =
                    await response.text();

                console.error(
                    'Laravel returned HTML instead of JSON:',
                    errorText
                );

                alert(
                    'Laravel encountered an error while updating the lot. Check the console.'
                );

                return;

            }

            const result =
                await response.json();

            if (!response.ok) {

                console.error(
                    'UPDATE FAILED:',
                    result
                );

                if (result.errors) {

                    const firstError =
                        Object.values(
                            result.errors
                        )[0]?.[0];

                    alert(
                        firstError ||
                        'Failed to update lot.'
                    );

                } else {

                    alert(
                        result.message ||
                        'Failed to update lot.'
                    );

                }

                return;

            }

            // =========================
            // STOP EDITING
            // =========================

            if (
                polygon.editing &&
                polygon.editing.enabled()
            ) {

                polygon.editing.disable();

            }

            setEditingExistingLot(
                false
            );

            setLotDetailsEditing(
                false
            );

editLotDetailsButton.textContent =
    'Edit';

cancelLotEditButton.style.display =
    'none';

if (deleteLotButton) {
    deleteLotButton.style.display =
        '';
}

removeViewpointMarkers(
    selectedLot
);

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

            alert(
                'Lot updated successfully.'
            );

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
};
