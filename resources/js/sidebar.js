const sidebar = document.getElementById('sidebar');
const toggleButton = document.getElementById('sidebar-toggle');
const closeButton = document.getElementById('sidebar-close');

toggleButton.addEventListener('click', function () {

    sidebar.classList.toggle('expanded');

});

closeButton.addEventListener('click', function () {

    sidebar.classList.remove('expanded');

});