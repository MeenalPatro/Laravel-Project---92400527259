import * as THREE from 'three';
import {
    createRenderer,
    createSoftLighting,
    observeContainerResize,
    prefersReducedMotion,
} from './utils.js';

const ORB_COLORS = {
    active: 0x77d4a2,
    expiring: 0xf4c561,
    expired: 0xe68499,
    pending: 0xbba0e8,
    inactive: 0xb6acbc,
    profile: 0xd9b8eb,
};

export function initDetailOrbs() {
    const orbs = document.querySelectorAll('[data-detail-orb]');
    if (!orbs.length) return;

    orbs.forEach((el) => {
        const status = el.dataset.status || 'active';
        const color = ORB_COLORS[status] || ORB_COLORS.active;

        const renderer = createRenderer(el, { alpha: true, antialias: true });
        if (!renderer) return;

        el.innerHTML = '';
        el.classList.add('has-webgl-3d');
        el.appendChild(renderer.domElement);

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(40, el.clientWidth / Math.max(el.clientHeight, 1), 0.1, 30);
        camera.position.set(0, 0.2, 3.3);

        createSoftLighting(scene);

        const group = new THREE.Group();
        scene.add(group);

        const gem = new THREE.Mesh(
            new THREE.IcosahedronGeometry(0.75, 1),
            new THREE.MeshPhysicalMaterial({
                color,
                roughness: 0.14,
                metalness: 0.15,
                clearcoat: 0.9,
                emissive: color,
                emissiveIntensity: 0.26,
            })
        );
        group.add(gem);

        const ring = new THREE.Mesh(
            new THREE.TorusGeometry(1.05, 0.032, 10, 48),
            new THREE.MeshStandardMaterial({
                color: 0xffffff,
                roughness: 0.2,
                transparent: true,
                opacity: 0.8,
            })
        );
        ring.rotation.set(1.2, 0.35, 0);
        group.add(ring);

        observeContainerResize(el, camera, renderer);
        const reduced = prefersReducedMotion();
        const clock = new THREE.Clock();

        const animate = () => {
            if (!document.hidden) {
                const t = clock.getElapsedTime();
                if (!reduced) {
                    gem.rotation.y += 0.015;
                    gem.rotation.x = Math.sin(t * 1.1) * 0.2;
                    ring.rotation.z -= 0.012;
                    group.position.y = Math.sin(t * 1.8) * 0.06;
                }
                renderer.render(scene, camera);
            }
            requestAnimationFrame(animate);
        };
        animate();
    });
}
