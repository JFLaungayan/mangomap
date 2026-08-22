const searchInput = document.getElementById('user-search');
const roleFilter = document.getElementById('user-role');
const statusFilter = document.getElementById('user-status');
const clearButton = document.getElementById('user-clear-button');
const tableBody = document.getElementById('user-table-body');
const searchLoading = document.getElementById('search-loading');

// Only run this script on the Users page
if (
    searchInput &&
    roleFilter &&
    statusFilter &&
    clearButton &&
    tableBody &&
    searchLoading
) {

    function searchUsers() {

        const search = searchInput.value;
        const role = roleFilter.value;
        const status = statusFilter.value;

        const params = new URLSearchParams({
            search: search,
            role: role,
            status: status
        });

        searchLoading.classList.remove('d-none');

        fetch(`/users?${params.toString()}`, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(response => response.text())
        .then(html => {

            tableBody.innerHTML = html;

        })
        .catch(error => {

            console.error('Search error:', error);

        })
        .finally(() => {

            searchLoading.classList.add('d-none');

        });

    }


    // Live search while typing
    let searchTimeout;

    searchInput.addEventListener('input', function () {

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(function () {

            searchUsers();

        }, 300);

    });


    // Filter by role
    roleFilter.addEventListener('change', searchUsers);


    // Filter by status
    statusFilter.addEventListener('change', searchUsers);


    // Clear search and filters
    clearButton.addEventListener('click', function () {

        searchInput.value = '';
        roleFilter.value = '';
        statusFilter.value = '';

        searchUsers();

    });

}