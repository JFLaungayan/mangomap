export const fetchMapLots = async () => {
    const response = await fetch('/map/lots', {
        headers: { Accept: 'application/json' },
    });
    if (!response.ok) throw new Error(`Failed to load lots. Status: ${response.status}`);
    return response.json();
};

const csrfToken = () => document.querySelector('meta[name="csrf-token"]')?.content ?? '';

export const createLot = formData => fetch('/lots', {
    method: 'POST',
    headers: { 'X-CSRF-TOKEN': csrfToken(), Accept: 'application/json' },
    body: formData,
});

export const updateLot = (lotId, lot) => fetch(`/map/lots/${lotId}`, {
    method: 'PUT',
    headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken(),
        Accept: 'application/json',
    },
    body: JSON.stringify(lot),
});

export const deleteLot = lotId => fetch(`/map/lots/${lotId}`, {
    method: 'DELETE',
    headers: {
        'X-CSRF-TOKEN': csrfToken(),
        Accept: 'application/json',
        'X-Requested-With': 'XMLHttpRequest',
    },
});
