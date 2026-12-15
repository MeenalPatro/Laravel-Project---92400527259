import * as THREE from 'three';
import {
    createRenderer,
    createSoftLighting,
    createFlowerMesh,
    createCrystalStarMesh,
    createSpacePlanetMesh,
    createTwinklingStarfield,
    prefersReducedMotion,
} from './utils.js';

export function initAmbientScene() {
    if (prefersReducedMotion()) return;

    const existing = document.getElementById('db-ambient-3d');
    if (existing) return;

    const host = document.createElement('div');
    host.id = 'db-ambient-3d';
    host.className = 'db-ambient-3d';
    host.setAttribute('aria-hidden', 'true');
    document.body.prepend(host);

    const renderer = createRenderer(host, { alpha: true, antialias: true });
    if (!renderer) {
        host.remove();
        return;
    }
    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 1.5));
    host.appendChild(renderer.domElement);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(50, window.innerWidth / Math.max(window.innerHeight, 1), 0.1, 80);
    camera.position.z = 15;

    createSoftLighting(scene);

    const isPanel = document.body.classList.contains('panel-body');
    const group = new THREE.Group();
    scene.add(group);

    // 1. Deep multi-color twinkling starfield layers
    const farStars = createTwinklingStarfield({
        count: isPanel ? 420 : 820,
        spreadX: 46,
        spreadY: 32,
        spreadZ: 24,
        size: isPanel ? 0.22 : 0.28,
    });
    const nearStars = createTwinklingStarfield({
        count: isPanel ? 140 : 260,
        spreadX: 34,
        spreadY: 22,
        spreadZ: 12,
        size: isPanel ? 0.32 : 0.42,
    });
    scene.add(farStars, nearStars);

    // 2. Other 3D Space Planets floating across the cosmic background
    const spacePlanets = [];
    const planetSpecs = [
        {
            pos: [-9.2, 4.6, -4.5],
            cfg: { radius: 0.72, baseHex: '#f6d28b', bandHex: '#e3a56b', spotHex: '#fff0c4', glowHex: 0xffd782, hasRings: true, ringHex: 0xf7dca6 },
            speed: 0.32,
        },
        {
            pos: [9.8, 3.8, -5.5],
            cfg: { radius: 0.56, baseHex: '#ff7b6b', bandHex: '#cf4858', spotHex: '#ffbea8', glowHex: 0xff756b, hasMoon: true },
            speed: 0.45,
        },
        {
            pos: [-8.6, -4.8, -5.0],
            cfg: { radius: 0.62, baseHex: '#4ed4ff', bandHex: '#357ee8', spotHex: '#b8f3ff', glowHex: 0x5cd8ff, hasRings: true, ringHex: 0x99ebff },
            speed: 0.38,
        },
        {
            pos: [8.8, -4.4, -3.8],
            cfg: { radius: 0.66, baseHex: '#c685ff', bandHex: '#ff70b8', spotHex: '#f7c9ff', glowHex: 0xd980ff, hasMoon: true },
            speed: 0.35,
        },
    ];

    planetSpecs.forEach((spec, i) => {
        const p = createSpacePlanetMesh(spec.cfg);
        p.group.position.set(...spec.pos);
        if (isPanel) p.group.scale.setScalar(0.72);
        group.add(p.group);
        spacePlanets.push({
            ...p,
            basePos: new THREE.Vector3(...spec.pos),
            phase: i * 1.6,
            speed: spec.speed,
        });
    });

    // 3. Floating 3D blossoms & crystal stars
    const itemCount = isPanel ? 16 : 24;
    const palette = [0xff8dc7, 0xb896ff, 0x6ce2ff, 0x6ef0b4, 0xffd966];
    const items = [];
    for (let i = 0; i < itemCount; i++) {
        const color = palette[i % palette.length];
        const mesh =
            i % 2 === 0
                ? createFlowerMesh(color, 0xffe493, 0.48 + (i % 4) * 0.08)
                : createCrystalStarMesh(color, 0.54 + (i % 3) * 0.12);

        mesh.position.set(
            (Math.random() - 0.5) * 26,
            (Math.random() - 0.5) * 16,
            (Math.random() - 0.5) * 6 - 2
        );
        mesh.rotation.set(Math.random() * Math.PI, Math.random() * Math.PI, 0);
        items.push({
            mesh,
            baseY: mesh.position.y,
            baseX: mesh.position.x,
            speed: 0.55 + Math.random() * 0.55,
            phase: Math.random() * Math.PI * 2,
            rotSpeedX: (Math.random() - 0.5) * 0.015,
            rotSpeedY: (Math.random() - 0.5) * 0.02,
        });
        group.add(mesh);
    }

    // 4. Shooting Stars / Comets streaking periodically across space
    const comets = [];
    const cometColors = [0x9be8ff, 0xffb3e1, 0xffe699];
    for (let i = 0; i < 3; i++) {
        const comet = new THREE.Group();
        const head = new THREE.Mesh(
            new THREE.SphereGeometry(0.08, 10, 10),
            new THREE.MeshBasicMaterial({ color: 0xffffff })
        );
        const tail = new THREE.Mesh(
            new THREE.ConeGeometry(0.06, 1.45, 8),
            new THREE.MeshBasicMaterial({
                color: cometColors[i % cometColors.length],
                transparent: true,
                opacity: 0.72,
            })
        );
        tail.rotation.z = Math.PI / 2;
        tail.position.x = 0.72;
        comet.add(head, tail);
        comet.rotation.z = 0.42;
        comet.position.set(18 + i * 10, 8 - i * 4, -3);
        scene.add(comet);
        comets.push({
            mesh: comet,
            speed: 0.16 + i * 0.04,
            delay: i * 3.2,
        });
    }

    let mouseX = 0;
    let mouseY = 0;
    window.addEventListener(
        'pointermove',
        (e) => {
            mouseX = (e.clientX / Math.max(window.innerWidth, 1) - 0.5) * 2;
            mouseY = (e.clientY / Math.max(window.innerHeight, 1) - 0.5) * 2;
        },
        { passive: true }
    );

    const onResize = () => {
        camera.aspect = window.innerWidth / Math.max(window.innerHeight, 1);
        camera.updateProjectionMatrix();
        renderer.setSize(window.innerWidth, window.innerHeight, false);
    };
    window.addEventListener('resize', onResize, { passive: true });

    const clock = new THREE.Clock();
    const tick = () => {
        if (!document.hidden) {
            const t = clock.getElapsedTime();
            const scrollShift = (window.scrollY || 0) * 0.0022;
            camera.position.x += (mouseX * 0.85 - camera.position.x) * 0.045;
            camera.position.y += (-mouseY * 0.55 - scrollShift - camera.position.y) * 0.045;
            camera.lookAt(0, -scrollShift, 0);

            farStars.rotation.y = t * 0.012;
            nearStars.rotation.y = -t * 0.018;
            nearStars.material.opacity = 0.72 + Math.sin(t * 2.4) * 0.22;

            spacePlanets.forEach((p) => {
                p.sphere.rotation.y += 0.005;
                p.group.position.y = p.basePos.y + Math.sin(t * p.speed + p.phase) * 0.45;
                if (p.moonPivot) p.moonPivot.rotation.y = t * 0.85;
            });

            items.forEach((item) => {
                item.mesh.position.y = item.baseY + Math.sin(t * item.speed + item.phase) * 0.6;
                item.mesh.position.x = item.baseX + Math.cos(t * item.speed * 0.6 + item.phase) * 0.35;
                item.mesh.rotation.x += item.rotSpeedX;
                item.mesh.rotation.y += item.rotSpeedY;
            });

            comets.forEach((c) => {
                c.mesh.position.x -= c.speed * 1.4;
                c.mesh.position.y -= c.speed * 0.62;
                if (c.mesh.position.x < -18) {
                    c.mesh.position.x = 18 + Math.random() * 12;
                    c.mesh.position.y = 4 + Math.random() * 7;
                }
            });

            renderer.render(scene, camera);
        }
        requestAnimationFrame(tick);
    };
    tick();
}
