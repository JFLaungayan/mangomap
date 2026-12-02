import flatpickr from 'flatpickr';

export function setupDatePickers() {
    document.querySelectorAll('[data-date-picker]').forEach(input => {

        if (input._flatpickr) return;

        flatpickr(input, {
            dateFormat: 'Y-m-d',
            altInput: true,
            altFormat: 'F j, Y',
            altInputClass: input.className,

            minDate: input.dataset.minDate || null,

            allowInput: true,
            disableMobile: true,

            animate: true,
            position: 'auto',
            monthSelectorType: 'dropdown',

            locale: {
                firstDayOfWeek: 0
            },

            onReady: (selectedDates, dateStr, instance) => {

                const calendar = instance.calendarContainer;

                const footer = document.createElement('div');
                footer.className = 'date-picker-footer';

                footer.innerHTML = `
                    <button
                        type="button"
                        class="date-picker-clear"
                    >
                        Clear
                    </button>

                    <div class="date-picker-actions">
                        <button
                            type="button"
                            class="date-picker-today"
                        >
                            Today
                        </button>

                        <button
                            type="button"
                            class="date-picker-done"
                        >
                            Done
                        </button>
                    </div>
                `;

                calendar.appendChild(footer);

                footer.querySelector('.date-picker-clear')
                    .addEventListener('click', () => {
                        instance.clear();
                        instance.close();
                    });

                footer.querySelector('.date-picker-today')
                    .addEventListener('click', () => {
                        instance.setDate(new Date(), true);
                        instance.close();
                    });

                footer.querySelector('.date-picker-done')
                    .addEventListener('click', () => {
                        instance.close();
                    });

            }
        });

    });
}