document.addEventListener('DOMContentLoaded', function () {

    const alerts = document.querySelectorAll('.alert');

    alerts.forEach(function (alert) {

        const closeButton = alert.querySelector('.alert-close');

        if (!closeButton) {
            return;
        }

        closeButton.addEventListener('click', function () {
            alert.remove();
        });

    });

});