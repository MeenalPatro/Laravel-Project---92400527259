import * as THREE from 'three';
import {
    createRenderer,
    createSoftLighting,
    createFlowerMesh,
    createCrystalStarMesh,
    observeContainerResize,
    observeVisibility,
    prefersReducedMotion,
} from './utils.js';

export function initAboutAndHeroFlowers() {
    const stages = document.querySelectorAll('[data-3d-flower-stage]');
    if (!stages.length) return;

    stages.forEach((stage) => {
        const renderer = createRenderer(stage, { alpha: true, antialias: true });
        if (!renderer) return;

        stage.classList.add('has-webgl-3d');
        stage.prepend(renderer.domElement);

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(40, stage.clientWidth / Math.max(stage.clientHeight, 1), 0.1, 40);
        camera.position.set(0, 0.4, 4.4);

        createSoftLighting(scene);

        const group = new THREE.Group();
        scene.add(group);

        const tone = stage.dataset.tone || 'pink';
        const petalHex = tone === 'lavender' ? 0xd9c2f5 : 0xf2b7cf;
        const flower = createFlowerMesh(petalHex, 0xffe492, 1.55);
        flower.rotation.x = 0.55;
        group.add(flower);

        const star1 = createCrystalStarMesh(0xdcc2f7, 0.55);
        star1.position.set(1.25, 0.8, 0.25);
        const star2 = createCrystalStarMesh(0xaee4f9, 0.45);
        star2.position.set(-1.25, -0.55, 0.3);
        group.add(star1, star2);

        const ring = new THREE.Mesh(
            new THREE.TorusGeometry(1.35, 0.018, 10, 64),
            new THREE.MeshStandardMaterial({
                color: 0xe6d6f5,
                transparent: true,
                opacity: 0.65,
            })
        );
        ring.rotation.set(1.15, 0.25, 0);
        group.add(ring);

        let hoverBoost = 0;
        stage.addEventListener('pointerenter', () => {
            hoverBoost = 0.06;
        });

        observeContainerResize(stage, camera, renderer);
        let visible = true;
        observeVisibility(stage, (v) => {
            visible = v;
        });

        const reduced = prefersReducedMotion();
        const clock = new THREE.Clock();

        const animate = () => {
            if (visible && !document.hidden) {
                const t = clock.getElapsedTime();
                hoverBoost *= 0.94;
                if (!reduced) {
                    flower.rotation.y += 0.01 + hoverBoost;
                    group.position.y = Math.sin(t * 1.5) * 0.12;
                    star1.rotation.y = t * 1.4;
                    star2.rotation.y = -t * 1.2;
                    ring.rotation.z = t * 0.3;
                }
                renderer.render(scene, camera);
            }
            requestAnimationFrame(animate);
        };
        animate();
    });
}
