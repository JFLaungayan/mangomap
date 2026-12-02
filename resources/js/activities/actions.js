import { completeActivity } from './api.js';

export const setupActivityActions = ({ container, getStatus, reload }) => {
    container?.addEventListener('click', async event => {
        const button = event.target.closest('.activity-complete-button');
        if (!button) return;

        const activityId = button.dataset.activityId;
        const activityTitle = button.dataset.activityTitle;
        const confirmation = await Swal.fire({
            icon: 'question',
            title: 'Complete Activity?',
            text: `Mark "${activityTitle}" as completed?`,
            showCancelButton: true,
            confirmButtonText: 'Complete',
            cancelButtonText: 'Cancel',
            confirmButtonColor: '#198754',
            cancelButtonColor: '#6c757d',
            reverseButtons: true,
        });

        if (!confirmation.isConfirmed) return;

        const response = await completeActivity(activityId);

        if (!response.ok) {
            await Swal.fire({
                icon: 'error',
                title: 'Failed',
                text: 'The activity could not be completed.',
            });
            return;
        }

        await reload(getStatus(), 1);
    });
};
