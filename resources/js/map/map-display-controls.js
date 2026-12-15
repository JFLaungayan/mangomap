export const setupMapDisplayControls = ({
    map,
    satelliteLayer,
    streetLayer,
    setLotPinsVisible,
    setLotBoundariesVisible,
}) => {
    const control = document.querySelector('.map-display-control');
    const toggle = document.getElementById('map-display-toggle');
    const menu = document.getElementById('map-display-menu');

    if (!control || !toggle || !menu) return;

    ['click', 'dblclick', 'mousedown', 'touchstart', 'contextmenu', 'wheel'].forEach(type => {
        control.addEventListener(type, event => event.stopPropagation(), { passive: true });
    });

    const closeMenu = () => {
        menu.hidden = true;
        toggle.setAttribute('aria-expanded', 'false');
    };

    toggle.addEventListener('click', () => {
        const isOpen = !menu.hidden;
        menu.hidden = isOpen;
        toggle.setAttribute('aria-expanded', String(!isOpen));
    });

    document.addEventListener('pointerdown', event => {
        if (!control.contains(event.target)) closeMenu();
    });

    document.addEventListener('keydown', event => {
        if (event.key === 'Escape' && !menu.hidden) {
            closeMenu();
            toggle.focus();
        }
    });

    menu.querySelectorAll('input[name="map-style"]').forEach(input => {
        input.addEventListener('change', () => {
            if (!input.checked) return;
            const nextLayer = input.value === 'satellite' ? satelliteLayer : streetLayer;
            const previousLayer = input.value === 'satellite' ? streetLayer : satelliteLayer;
            if (map.hasLayer(previousLayer)) map.removeLayer(previousLayer);
            if (!map.hasLayer(nextLayer)) map.addLayer(nextLayer);
        });
    });

    document.getElementById('toggle-lot-pins')?.addEventListener('change', event => {
        setLotPinsVisible(event.currentTarget.checked);
    });

    document.getElementById('toggle-lot-boundaries')?.addEventListener('change', event => {
        setLotBoundariesVisible(event.currentTarget.checked);
    });
};
