import { prefersReducedMotion } from './utils.js';

export function initMotionFX() {
    if (prefersReducedMotion()) return;

    // 1. Magnetic tactile pull on primary buttons
    const isTouch = window.matchMedia && window.matchMedia('(pointer: coarse)').matches;
    if (!isTouch) {
        document.querySelectorAll('.button').forEach((btn) => {
            if (btn.dataset.magneticReady) return;
            btn.dataset.magneticReady = '1';

            btn.addEventListener('pointermove', (e) => {
                const rect = btn.getBoundingClientRect();
                const dx = (e.clientX - (rect.left + rect.width / 2)) * 0.14;
                const dy = (e.clientY - (rect.top + rect.height / 2)) * 0.18;
                btn.style.setProperty('--db-mag-x', `${dx.toFixed(1)}px`);
                btn.style.setProperty('--db-mag-y', `${dy.toFixed(1)}px`);
            });

            btn.addEventListener('pointerleave', () => {
                btn.style.removeProperty('--db-mag-x');
                btn.style.removeProperty('--db-mag-y');
            });
        });
    }

    // 2. Click / tap pastel stardust burst anywhere on interactive elements
    const burstColors = ['#e8a6c4', '#c5a6eb', '#95ccf2', '#8fdcb3', '#f7d17c'];
    document.addEventListener('pointerdown', (e) => {
        if (e.button !== 0) return;
        const target = e.target.closest('a, button, .feature-card, .stat-card, .step-card, [data-hero-3d]');
        if (!target) return;

        const count = target.matches('.button') ? 10 : 6;
        for (let i = 0; i < count; i++) {
            const dot = document.createElement('span');
            dot.className = 'db-click-spark';
            const angle = (Math.PI * 2 * i) / count + (Math.random() - 0.5) * 0.4;
            const dist = 22 + Math.random() * 26;
            dot.style.left = `${e.clientX}px`;
            dot.style.top = `${e.clientY}px`;
            dot.style.setProperty('--tx', `${Math.cos(angle) * dist}px`);
            dot.style.setProperty('--ty', `${Math.sin(angle) * dist}px`);
            dot.style.setProperty('--spark-color', burstColors[i % burstColors.length]);
            dot.textContent = i % 2 === 0 ? '✦' : '✿';
            document.body.appendChild(dot);
            setTimeout(() => dot.remove(), 680);
        }
    });

    // 3. Staggered 3D cascade for table rows & compact records
    const cascadeItems = document.querySelectorAll('.data-table tbody tr, .compact-record, .owner-row, .mobile-domain-card');
    cascadeItems.forEach((row, index) => {
        row.classList.add('db-cascade-item');
        row.style.setProperty('--cascade-delay', `${Math.min(index, 10) * 55}ms`);
    });

    // 4. Scroll-driven subtle parallax on hero & section headings
    let ticking = false;
    const updateScrollFx = () => {
        ticking = false;
        const sy = window.scrollY || 0;
        document.documentElement.style.setProperty('--db-scroll-y', `${Math.min(sy, 1200)}px`);
    };
    window.addEventListener(
        'scroll',
        () => {
            if (!ticking) {
                ticking = true;
                requestAnimationFrame(updateScrollFx);
            }
        },
        { passive: true }
    );
}
