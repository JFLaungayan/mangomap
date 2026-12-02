export const completeActivity = activityId => fetch(
    `/activities/${activityId}/complete`,
    {
        method: 'PATCH',
        headers: {
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    },
);
