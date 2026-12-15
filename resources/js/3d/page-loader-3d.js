import { prefersReducedMotion } from './utils.js';

export function initPageLoader3D() {
    const loader = document.getElementById('db-page-loader');
    if (!loader || prefersReducedMotion()) return;

    const statusEl = loader.querySelector('[data-loader-text]');
    let hideTimer = null;

    const showLoader = (message = 'Opening page…') => {
        if (hideTimer) clearTimeout(hideTimer);
        if (statusEl) statusEl.textContent = message;
        loader.classList.remove('is-hidden');
        loader.classList.add('is-active');
        hideTimer = setTimeout(hideLoader, 7000);
    };

    const hideLoader = () => {
        if (hideTimer) {
            clearTimeout(hideTimer);
            hideTimer = null;
        }
        loader.classList.remove('is-active');
        loader.classList.add('is-hidden');
    };

    window.addEventListener('pageshow', hideLoader);

    document.addEventListener('click', (e) => {
        if (e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
        const link = e.target.closest('a[href]');
        if (!link) return;
        if (link.hasAttribute('download') || (link.target && link.target !== '_self')) return;

        const href = link.getAttribute('href') || '';
        if (!href || href.startsWith('#') || href.startsWith('mailto:') || href.startsWith('tel:') || href.startsWith('javascript:')) {
            return;
        }

        let targetUrl;
        try {
            targetUrl = new URL(link.href, window.location.href);
        } catch {
            return;
        }
        if (targetUrl.origin !== window.location.origin) return;
        if (targetUrl.pathname === window.location.pathname && targetUrl.search === window.location.search && targetUrl.hash) {
            return;
        }

        showLoader('Loading space…');
    });

    document.addEventListener('submit', (e) => {
        if (e.defaultPrevented) return;
        const form = e.target;
        if (!(form instanceof HTMLFormElement)) return;
        if (typeof form.checkValidity === 'function' && !form.checkValidity()) return;

        const action = (form.getAttribute('action') || '').toLowerCase();
        let msg = 'Saving & redirecting…';
        if (action.includes('login')) msg = 'Signing you in…';
        else if (action.includes('register')) msg = 'Creating account…';
        else if (action.includes('logout')) msg = 'Signing out…';
        else if (action.includes('contact')) msg = 'Sending message…';

        setTimeout(() => showLoader(msg), 0);
    });
}
