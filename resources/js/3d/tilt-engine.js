import { prefersReducedMotion } from './utils.js';

export function initTiltEngine() {
    if (prefersReducedMotion()) return;
    if (window.matchMedia && window.matchMedia('(pointer: coarse)').matches) return;

    const selectors = [
        '.feature-card',
        '.step-card',
        '.stat-card',
        '.quote-card',
        '.quote-panel',
        '.detail-card',
        '.user-profile-card',
        '.welcome-banner',
        '.dashboard-heading',
        '.about-window',
        '.developer-credit',
        '.domain-float-card',
        '.contact-aside',
    ];

    const elements = Array.from(document.querySelectorAll(selectors.join(',')));
    if (!elements.length) return;

    elements.forEach((el) => {
        if (el.dataset.tiltReady) return;
        el.dataset.tiltReady = '1';
        el.classList.add('db-tilt-surface');

        const isLarge =
            el.classList.contains('welcome-banner') ||
            el.classList.contains('dashboard-heading') ||
            el.classList.contains('quote-card') ||
            el.classList.contains('detail-card') ||
            el.classList.contains('auth-card');

        const maxTilt = isLarge ? 5.5 : 10.5;
        const liftZ = isLarge ? 8 : 16;

        let targetRx = 0;
        let targetRy = 0;
        let targetTz = 0;
        let targetGx = 50;
        let targetGy = 50;
        let currentRx = 0;
        let currentRy = 0;
        let currentTz = 0;
        let currentGx = 50;
        let currentGy = 50;
        let rafId = null;
        let hovering = false;

        const animate = () => {
            const ease = hovering ? 0.14 : 0.09;
            currentRx += (targetRx - currentRx) * ease;
            currentRy += (targetRy - currentRy) * ease;
            currentTz += (targetTz - currentTz) * ease;
            currentGx += (targetGx - currentGx) * ease;
            currentGy += (targetGy - currentGy) * ease;

            el.style.setProperty('--db-rx', `${currentRx.toFixed(3)}deg`);
            el.style.setProperty('--db-ry', `${currentRy.toFixed(3)}deg`);
            el.style.setProperty('--db-tz', `${currentTz.toFixed(2)}px`);
            el.style.setProperty('--db-gx', `${currentGx.toFixed(1)}%`);
            el.style.setProperty('--db-gy', `${currentGy.toFixed(1)}%`);

            const settled =
                !hovering &&
                Math.abs(currentRx) < 0.03 &&
                Math.abs(currentRy) < 0.03 &&
                Math.abs(currentTz) < 0.05;

            if (settled) {
                el.style.removeProperty('--db-rx');
                el.style.removeProperty('--db-ry');
                el.style.removeProperty('--db-tz');
                el.classList.remove('is-tilting');
                rafId = null;
                return;
            }
            rafId = requestAnimationFrame(animate);
        };

        const start = () => {
            if (!rafId) rafId = requestAnimationFrame(animate);
        };

        el.addEventListener('pointerenter', () => {
            hovering = true;
            el.classList.add('is-tilting');
            targetTz = liftZ;
            start();
        });

        el.addEventListener('pointermove', (e) => {
            const rect = el.getBoundingClientRect();
            if (!rect.width || !rect.height) return;
            const px = (e.clientX - rect.left) / rect.width;
            const py = (e.clientY - rect.top) / rect.height;
            targetRy = (px - 0.5) * 2 * maxTilt;
            targetRx = -(py - 0.5) * 2 * maxTilt;
            targetGx = px * 100;
            targetGy = py * 100;
            start();
        });

        el.addEventListener('pointerleave', () => {
            hovering = false;
            targetRx = 0;
            targetRy = 0;
            targetTz = 0;
            targetGx = 50;
            targetGy = 50;
            start();
        });
    });
}
