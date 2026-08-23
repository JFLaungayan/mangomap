import L from 'leaflet';
import 'pannellum/build/pannellum.css';

export const setupPanorama = () => {

    let panoramaViewer = null;

    const panoramaModal =
        document.getElementById(
            'viewpoint-panorama-modal'
        );

    const panoramaContainer =
        document.getElementById(
            'viewpoint-panorama'
        );

    const closePanoramaButton =
        document.getElementById(
            'close-viewpoint-panorama'
        );

    // =========================
    // PREVENT MAP INTERACTION
    // =========================

    if (panoramaModal) {

        L.DomEvent.disableClickPropagation(
            panoramaModal
        );

        L.DomEvent.disableScrollPropagation(
            panoramaModal
        );

    }

    // =========================
    // OPEN 360 VIEWPOINT
    // =========================

    const openViewpointPanorama = (
        viewpoint
    ) => {

        if (
            !viewpoint.image ||
            !panoramaModal ||
            !panoramaContainer
        ) {
            return;
        }

        const imageUrl =
            `/storage/${viewpoint.image}`;

        panoramaModal.style.display =
            'flex';

        if (panoramaViewer) {

            panoramaViewer.destroy();

            panoramaViewer = null;

        }

        panoramaViewer =
            pannellum.viewer(
                panoramaContainer,
                {
                    type: 'equirectangular',
                    panorama: imageUrl,
                    autoLoad: true,
                    showControls: true,
                    mouseZoom: true
                }
            );

    };

    // =========================
    // CLOSE 360 VIEWPOINT
    // =========================

    closePanoramaButton?.addEventListener(
        'click',
        () => {

            if (panoramaViewer) {

                panoramaViewer.destroy();

                panoramaViewer = null;

            }

            if (panoramaModal) {

                panoramaModal.style.display =
                    'none';

            }

        }
    );

    return {
        openViewpointPanorama
    };

};