import { initAmbientScene } from './ambient-scene.js';
import { initHeroGlobe } from './hero-globe.js';
import { initAuthGlobe } from './auth-globe.js';
import { initAboutAndHeroFlowers } from './about-scene.js';
import { initWelcomePlanet, initDomainGalaxy } from './domain-galaxy.js';
import { initDetailOrbs } from './detail-orb.js';
import { initTiltEngine } from './tilt-engine.js';
import { initMotionFX } from './motion-fx.js';
import { initNotifications3D } from './notifications-3d.js';
import { initPageLoader3D } from './page-loader-3d.js';

document.addEventListener('DOMContentLoaded', () => {
    // 1. Reveal page & show any toast notifications immediately (0ms lag)
    initPageLoader3D();
    initNotifications3D();
    initTiltEngine();
    initMotionFX();

    // 2. Mount 3D WebGL scenes right after first paint so navigation/forms stay instant
    requestAnimationFrame(() => {
        initAmbientScene();
        initHeroGlobe();
        initAuthGlobe();
        initAboutAndHeroFlowers();
        initWelcomePlanet();
        initDomainGalaxy();
        initDetailOrbs();
    });
});
