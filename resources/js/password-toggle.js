document.addEventListener('DOMContentLoaded', function () {

    const toggleButtons = document.querySelectorAll('.password-toggle');

    toggleButtons.forEach(function (toggleButton) {

        toggleButton.addEventListener('click', function () {

            const input = toggleButton
                .closest('.input-group, .password-group')
                .querySelector('.password-input');

            const icon = toggleButton.querySelector('.password-icon');

            if (!input || !icon) {
                return;
            }

            if (input.type === 'password') {

                input.type = 'text';
                icon.textContent = 'visibility';

            } else {

                input.type = 'password';
                icon.textContent = 'visibility_off';

            }

        });

    });

});