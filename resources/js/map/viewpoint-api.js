const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

export const createViewpoint = (lotId, formData) => fetch(`/map/lots/${lotId}/viewpoints`, {
    method: 'POST',
    headers: {
        'X-CSRF-TOKEN': csrfToken(),
        Accept: 'application/json',
    },
    body: formData,
});

export const deleteViewpoint = (lotId, viewpointId) => fetch(
    `/map/lots/${lotId}/viewpoints/${viewpointId}`,
    {
        method: 'DELETE',
        headers: {
            'X-CSRF-TOKEN': csrfToken(),
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
    },
);
