import { initSearch } from '../components/search.js';

export const setupUsersList = () => {
    const search = initSearch({
        tableBody: document.getElementById('user-table-body'),
        searchInput: document.getElementById('user-search'),
        fields: {
            role: document.getElementById('user-role'),
            status: document.getElementById('user-status'),
        },
        applyButton: document.getElementById('user-apply-filter'),
        clearButton: document.getElementById('user-clear-button'),
        loader: document.getElementById('user-table-loader'),
        hideRowsWhileLoading: true,
        pagination: document.getElementById('user-pagination'),
    });

    if (search) {
        window.setInterval(() => {
            if (document.visibilityState === 'visible') search.refresh();
        }, 30_000);
    }
};
