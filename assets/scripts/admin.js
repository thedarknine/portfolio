/*
 * Admin scripts, loaded by DashboardController::configureAssets().
 */

// Toasts: success and info messages close on their own;
// warnings and errors stay until they are closed.
const TOAST_DELAY = 5000;

function dismiss(alert) {
    alert.classList.add('is-leaving');
    alert.addEventListener('transitionend', () => alert.remove(), { once: true });
}

document.addEventListener('DOMContentLoaded', () => {
    const toasts = document.querySelectorAll('#flash-messages .alert-success, #flash-messages .alert-info');

    for (const alert of toasts) {
        let timer = setTimeout(() => dismiss(alert), TOAST_DELAY);

        // Pause on hover, to leave time to read
        alert.addEventListener('mouseenter', () => clearTimeout(timer));
        alert.addEventListener('mouseleave', () => {
            timer = setTimeout(() => dismiss(alert), TOAST_DELAY);
        });
    }
});
