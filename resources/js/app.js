import 'bootstrap';
import './sidebar';
import './notifications';
import './dark-mode-toggle.js'
import './password-toggle.js'
import Swal from 'sweetalert2';

window.Swal = Swal;

// Recheck account status while the user is active in the app. The server-side
// middleware also checks every authenticated request, so this is only needed
// to end an idle session promptly after an administrator deactivates it.
const sessionStatusUrl = document.body.dataset.sessionStatusUrl;

if (sessionStatusUrl) {
    let checkingSession = false;

    const checkSessionStatus = async () => {
        if (checkingSession || document.visibilityState !== 'visible') return;

        checkingSession = true;

        try {
            const response = await fetch(sessionStatusUrl, {
                headers: { Accept: 'application/json' },
                credentials: 'same-origin',
                cache: 'no-store',
            });

            if (response.status === 401) {
                const result = await response.json().catch(() => ({}));
                const destination = result.account_inactive
                    ? '/login?inactive=1'
                    : '/login';

                window.location.assign(destination);
            }
        } catch (error) {
            // Network failures are temporary; retry on the next interval.
            console.warn('Unable to check account status:', error);
        } finally {
            checkingSession = false;
        }
    };

    window.setInterval(checkSessionStatus, 60_000);
}

window.dispatchEvent(new Event('mangomap:ready'));
