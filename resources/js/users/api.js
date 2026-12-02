const requestJson = async (url, options) => {
    const response = await fetch(url, options);
    if (!response.ok) throw new Error('Request failed');
    return response.json();
};

const headers = () => ({
    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
    'X-Requested-With': 'XMLHttpRequest',
    Accept: 'application/json',
});

export const resetUserPassword = form => requestJson(form.action, {
    method: 'POST',
    headers: headers(),
    body: new FormData(form),
});

export const deleteUser = form => requestJson(form.action, {
    method: 'POST',
    headers: headers(),
    body: new FormData(form),
});
