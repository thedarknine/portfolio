/*
 * Scripts de l'admin, chargés par DashboardController::configureAssets().
 */

// Toasts : les messages de succès et d'information disparaissent seuls ;
// les avertissements et les erreurs restent jusqu'à ce qu'on les ferme.
const TOAST_DELAY = 5000;

function dismiss(alert) {
    alert.classList.add('is-leaving');
    alert.addEventListener('transitionend', () => alert.remove(), { once: true });
}

document.addEventListener('DOMContentLoaded', () => {
    const toasts = document.querySelectorAll('#flash-messages .alert-success, #flash-messages .alert-info');

    for (const alert of toasts) {
        let timer = setTimeout(() => dismiss(alert), TOAST_DELAY);

        // Pause au survol, pour laisser le temps de lire
        alert.addEventListener('mouseenter', () => clearTimeout(timer));
        alert.addEventListener('mouseleave', () => {
            timer = setTimeout(() => dismiss(alert), TOAST_DELAY);
        });
    }
});
