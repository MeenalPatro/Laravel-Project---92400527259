import { prefersReducedMotion } from './utils.js';

function ensureToastDock() {
    let dock = document.getElementById('db-toast-dock');
    if (!dock) {
        dock = document.createElement('div');
        dock.id = 'db-toast-dock';
        dock.className = 'db-toast-dock';
        dock.setAttribute('aria-live', 'polite');
        document.body.appendChild(dock);
    }
    return dock;
}

function dismissToast(toast) {
    if (!toast || toast.dataset.dismissing) return;
    toast.dataset.dismissing = '1';
    toast.classList.add('is-leaving');
    setTimeout(() => toast.remove(), prefersReducedMotion() ? 20 : 420);
}

function enhanceToastElement(el) {
    if (!el || el.dataset.toastEnhanced) return;
    el.dataset.toastEnhanced = '1';

    const isSuccess = el.classList.contains('flash-success');
    const titleText = isSuccess ? 'Success' : 'Attention needed';
    const iconChar = isSuccess ? '✓' : '!';
    const bodyText = el.querySelector('p')?.textContent || el.textContent.trim();

    el.classList.add('db-toast-3d');
    el.innerHTML = `
        <div class="db-toast-glow" aria-hidden="true"></div>
        <div class="db-toast-icon" aria-hidden="true">
            <span class="db-toast-orb">${iconChar}</span>
        </div>
        <div class="db-toast-body">
            <strong>${titleText}</strong>
            <p></p>
        </div>
        <button class="db-toast-close" type="button" aria-label="Dismiss notification">×</button>
        <div class="db-toast-progress" aria-hidden="true"><span></span></div>
    `;
    el.querySelector('p').textContent = bodyText;

    const dock = ensureToastDock();
    dock.appendChild(el);

    requestAnimationFrame(() => {
        requestAnimationFrame(() => el.classList.add('is-entered'));
    });

    const duration = 6200;
    let remaining = duration;
    let startAt = performance.now();
    let timerId = null;
    const progressBar = el.querySelector('.db-toast-progress > span');

    const scheduleDismiss = () => {
        startAt = performance.now();
        if (progressBar) {
            progressBar.style.transition = `transform ${remaining}ms linear`;
            requestAnimationFrame(() => {
                progressBar.style.transform = 'scaleX(0)';
            });
        }
        timerId = setTimeout(() => dismissToast(el), remaining);
    };

    const pauseDismiss = () => {
        if (timerId) {
            clearTimeout(timerId);
            timerId = null;
        }
        const elapsed = performance.now() - startAt;
        remaining = Math.max(400, remaining - elapsed);
        if (progressBar) {
            const pct = Math.max(0, Math.min(1, remaining / duration));
            progressBar.style.transition = 'none';
            progressBar.style.transform = `scaleX(${pct})`;
        }
    };

    el.addEventListener('pointerenter', pauseDismiss);
    el.addEventListener('pointerleave', scheduleDismiss);
    el.querySelector('.db-toast-close')?.addEventListener('click', () => {
        if (timerId) clearTimeout(timerId);
        dismissToast(el);
    });

    scheduleDismiss();
}

export function showCosmicToast(message, type = 'success') {
    const el = document.createElement('div');
    el.className = `flash ${type === 'error' ? 'flash-error' : 'flash-success'}`;
    el.setAttribute('role', type === 'error' ? 'alert' : 'status');
    el.innerHTML = `<p></p>`;
    el.querySelector('p').textContent = message;
    enhanceToastElement(el);
}

export function initNotifications3D() {
    window.DomainBloomToast = showCosmicToast;
    document.querySelectorAll('.flash').forEach((flashEl, idx) => {
        setTimeout(() => enhanceToastElement(flashEl), idx * 110);
    });
}
