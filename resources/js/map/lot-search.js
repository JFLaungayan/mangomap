import L from 'leaflet';

export const setupLotSearch = ({
    map,
    existingLots,
    selectLot
}) => {

const searchContainer =
    document.querySelector(
        '.map-search'
    );

const searchInput =
    document.getElementById(
        'map-search'
    );

const searchResults =
    document.getElementById(
        'map-search-results'
    );

    if (
        !searchContainer ||
        !searchInput ||
        !searchResults
    ) {
        return;
    }

    L.DomEvent.disableClickPropagation(
        searchContainer
    );

    L.DomEvent.disableScrollPropagation(
        searchContainer
    );

    // =========================
    // HIDE RESULTS
    // =========================

    const hideResults = () => {

        searchResults.innerHTML = '';

        searchResults.classList.add(
            'd-none'
        );
    };

    // =========================
    // NORMALIZE VALUE
    // =========================

    const normalize = (value) => {

        return String(
            value ?? ''
        )
            .trim()
            .toLowerCase();
    };

    // =========================
    // FILTER LOTS
    // =========================

    const searchLots = (search) => {

        const query =
            normalize(search);

        if (!query) {
            return [];
        }

        return existingLots.filter(
            (existingLot) => {

                const lot =
                    existingLot.lot;

                if (!lot) {
                    return false;
                }

                return (
                    normalize(
                        lot.lot_tag
                    ).includes(query) ||

                    normalize(
                        lot.lot_name
                    ).includes(query)
                );
            }
        );
    };

    // =========================
    // CREATE RESULT
    // =========================

    const createResult = (
        existingLot
    ) => {

        const lot =
            existingLot.lot;

        const button =
            document.createElement(
                'button'
            );

        button.type =
            'button';

        button.className =
            'lot-search-result';

const title =
    document.createElement(
        'div'
    );

title.className =
    'lot-search-result-title';

title.textContent =
    `${lot.lot_tag || 'No Lot Tag'} - ${lot.lot_name || 'Unnamed Lot'}`;

const description =
    document.createElement(
        'div'
    );

description.className =
    'lot-search-result-description';

description.textContent =
    lot.description ||
    'No description';

button.append(
    title,
    description
);

button.addEventListener(
    'click',
    async () => {

        await selectLot(
            existingLot
        );

        if (
            existingLot.polygon
        ) {
            map.fitBounds(
                existingLot.polygon
                    .getBounds(),
                {
                    padding: [
                        100,
                        100
                    ],

                    maxZoom: 20
                }
            );
        }

        searchInput.value =
            lot.lot_tag ||
            lot.lot_name ||
            '';

        hideResults();
    }
);

        return button;
    };

    // =========================
    // SHOW RESULTS
    // =========================

    const showResults = (
        lots
    ) => {

        searchResults.innerHTML = '';

        if (!lots.length) {

            const empty =
                document.createElement(
                    'div'
                );

            empty.className =
                'lot-search-empty';

            empty.textContent =
                'No lots found.';

            searchResults.appendChild(
                empty
            );

            searchResults.classList.remove(
                'd-none'
            );

            return;
        }

        for (const lot of lots) {

            searchResults.appendChild(
                createResult(
                    lot
                )
            );
        }

        searchResults.classList.remove(
            'd-none'
        );
    };

    // =========================
    // SEARCH INPUT
    // =========================

    searchInput.addEventListener(
        'input',
        () => {

            const search =
                searchInput.value;

            if (!search.trim()) {

                hideResults();

                return;
            }

            const results =
                searchLots(
                    search
                );

            showResults(
                results
            );
        }
    );

    // =========================
    // SEARCH FOCUS
    // =========================

    searchInput.addEventListener(
        'focus',
        () => {

            const search =
                searchInput.value;

            if (!search.trim()) {
                return;
            }

            showResults(
                searchLots(
                    search
                )
            );
        }
    );

    // =========================
    // CLOSE WHEN CLICKING OUTSIDE
    // =========================

    document.addEventListener(
        'click',
        (event) => {

            if (
                searchContainer.contains(
                    event.target
                )
            ) {
                return;
            }

            hideResults();
        }
    );
};