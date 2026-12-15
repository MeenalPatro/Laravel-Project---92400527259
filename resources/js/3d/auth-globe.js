import * as THREE from 'three';
import {
    createRenderer,
    createSoftLighting,
    createRealEarthMesh,
    createFlowerMesh,
    createCrystalStarMesh,
    observeContainerResize,
    prefersReducedMotion,
} from './utils.js';

export function initAuthGlobe() {
    const container = document.querySelector('[data-auth-3d]');
    if (!container) return;

    const renderer = createRenderer(container, { alpha: true, antialias: true });
    if (!renderer) return;

    container.classList.add('has-webgl-3d');
    container.prepend(renderer.domElement);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, container.clientWidth / Math.max(container.clientHeight, 1), 0.1, 60);
    camera.position.set(0, 0.1, 5.6);

    createSoftLighting(scene);

    const root = new THREE.Group();
    scene.add(root);

    const { group: core, earth, clouds } = createRealEarthMesh({
        radius: 1.08,
        showClouds: true,
        showAtmosphere: true,
    });
    const coreMat = earth.material;
    root.add(core);

    const ringMatA = new THREE.MeshStandardMaterial({
        color: 0xe3b9d8,
        roughness: 0.22,
        metalness: 0.35,
        emissive: 0xd49ec8,
        emissiveIntensity: 0.2,
    });
    const ringA = new THREE.Mesh(new THREE.TorusGeometry(1.55, 0.03, 14, 72), ringMatA);
    ringA.rotation.set(1.1, 0.3, 0);
    root.add(ringA);

    const ringMatB = new THREE.MeshStandardMaterial({
        color: 0xc2d8f8,
        roughness: 0.22,
        metalness: 0.35,
        emissive: 0xa2c6f2,
        emissiveIntensity: 0.2,
    });
    const ringB = new THREE.Mesh(new THREE.TorusGeometry(1.85, 0.022, 12, 72), ringMatB);
    ringB.rotation.set(-0.9, -0.4, 0.3);
    root.add(ringB);

    const flower = createFlowerMesh(0xf2b5cf, 0xffe48f, 0.72);
    const starA = createCrystalStarMesh(0xdcc2f8, 0.7);
    const starB = createCrystalStarMesh(0xaee6c8, 0.58);
    root.add(flower, starA, starB);

    // Reactive input boost: typing makes the orb spin joyfully & glow mint when ready
    let typingBoost = 0;
    let targetEmissive = new THREE.Color(0x0b1a2e);
    const authForm = document.querySelector('.auth-card');
    if (authForm) {
        const inputs = authForm.querySelectorAll('input');
        inputs.forEach((input) => {
            input.addEventListener('focus', () => {
                typingBoost = 0.045;
            });
            input.addEventListener('input', () => {
                typingBoost = 0.075;
                const filled = Array.from(inputs)
                    .filter((i) => i.type !== 'checkbox' && i.type !== 'hidden')
                    .every((i) => i.value.trim().length >= 3);
                targetEmissive.setHex(filled ? 0x103c33 : 0x19183c);
            });
        });
    }

    observeContainerResize(container, camera, renderer);
    const reduced = prefersReducedMotion();
    const clock = new THREE.Clock();

    const animate = () => {
        if (!document.hidden) {
            const t = clock.getElapsedTime();
            typingBoost *= 0.95;
            coreMat.emissive.lerp(targetEmissive, 0.06);

            if (!reduced) {
                earth.rotation.y += 0.005 + typingBoost;
                if (clouds) clouds.rotation.y += 0.007 + typingBoost;
                root.position.y = Math.sin(t * 1.5) * 0.12;
                ringA.rotation.z += 0.008 + typingBoost * 0.6;
                ringB.rotation.z -= 0.007 + typingBoost * 0.5;

                const a1 = t * 0.8;
                flower.position.set(Math.cos(a1) * 1.65, Math.sin(a1) * 0.7, Math.sin(a1) * 1.45);
                flower.rotation.y = -a1;

                const a2 = -t * 0.7 + 2.2;
                starA.position.set(Math.cos(a2) * 1.9, Math.sin(a2) * -0.8, Math.sin(a2) * 1.5);
                starA.rotation.y = t * 1.4;

                const a3 = t * 0.95 + 4.0;
                starB.position.set(Math.cos(a3) * 1.45, Math.sin(a3) * 1.0, Math.cos(a3) * 1.2);
                starB.rotation.x = t * 1.1;
            }
            renderer.render(scene, camera);
        }
        requestAnimationFrame(animate);
    };
    animate();
}
