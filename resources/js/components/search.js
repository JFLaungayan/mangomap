    import { showLoader, hideLoader } from '../page-loader.js';

    /** Shared AJAX table search. Fields map query parameter names to input elements.
     * getParams/onClear/onResults keep module-specific state in the caller.
     * JSON endpoints return { html, pagination }; responseType: 'html' supports rows only.
     */
    export function initSearch({
        tableBody, searchInput, fields = {}, applyButton, clearButton,
        pagination, loader, hideRowsWhileLoading = false,
        url = tableBody?.dataset.url, responseType = 'json', delay = 300,
        getParams = () => ({}), onClear = () => {}, onResults = () => {},
    }) {
        if (!tableBody || !url) return null;

        let timer;
        let currentRequest;
        let currentPage = 1;

        const setLoading = loading => {
            if (loading) {
                showLoader(loader);
            } else {
                hideLoader(loader);
            }
            tableBody.setAttribute('aria-busy', String(loading));
            if (hideRowsWhileLoading) tableBody.classList.toggle('d-none', loading);
        };

        const load = async (overrides = {}, quiet = false) => {
            clearTimeout(timer);
            currentRequest?.abort();
            const request = new AbortController();
            currentRequest = request;
            const target = new URL(url, window.location.href);
            const values = {
                search: searchInput?.value.trim(),
                ...Object.fromEntries(Object.entries(fields).map(([name, input]) => [name, input?.value])),
                ...getParams(),
                page: currentPage,
                ...overrides,
            };
            currentPage = Number(values.page) || 1;
            for (const [name, value] of Object.entries(values)) {
                target.searchParams.delete(name);
                if (value !== undefined && value !== null && value !== '') {
                    target.searchParams.set(name, value);
                }
            }
            if (!quiet) setLoading(true);
            try {
                const response = await fetch(target.toString(), {
                    headers: {
                        Accept: responseType === 'json' ? 'application/json' : 'text/html',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    signal: request.signal,
                });
                if (!response.ok) throw new Error(`Unable to load search results (${response.status}).`);
                const result = responseType === 'json' ? await response.json() : await response.text();
                if (currentRequest !== request || request.signal.aborted) return;
                tableBody.innerHTML = responseType === 'json' ? result.html : result;
                if (pagination && responseType === 'json') pagination.innerHTML = result.pagination ?? '';
                onResults(result);
            } catch (error) {
                if (error.name !== 'AbortError') console.error('Search failed:', error);
            } finally {
                if (currentRequest === request) {
                    if (!quiet) setLoading(false);
                    currentRequest = null;
                }
            }
        };

        searchInput?.addEventListener('input', () => {
            clearTimeout(timer);
            currentRequest?.abort();
            timer = setTimeout(() => load(), delay);
        });
        applyButton?.addEventListener('click', event => {
            event.preventDefault();
            load();
        });
        clearButton?.addEventListener('click', event => {
            event.preventDefault();
            if (searchInput) searchInput.value = '';
            Object.values(fields).forEach(input => { if (input) input.value = ''; });
            onClear();
            load();
        });
        pagination?.addEventListener('click', event => {
            const button = event.target.closest('.table-pagination-button');
            if (!button || button.disabled || !pagination.contains(button)) return;
            event.preventDefault();
            load({ page: button.dataset.page });
        });

        return {
            load,
            refresh: () => currentRequest || timer
                ? Promise.resolve()
                : load({ page: currentPage }, true),
        };
    }
