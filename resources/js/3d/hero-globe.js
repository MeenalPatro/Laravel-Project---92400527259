import * as THREE from 'three';
import {
    createRenderer,
    createSoftLighting,
    createRealEarthMesh,
    createSpacePlanetMesh,
    createTwinklingStarfield,
    createFlowerMesh,
    createCrystalStarMesh,
    createCloudMesh,
    observeContainerResize,
    observeVisibility,
    prefersReducedMotion,
} from './utils.js';

export function initHeroGlobe() {
    const stage = document.querySelector('[data-hero-3d]');
    if (!stage) return;

    const renderer = createRenderer(stage, { alpha: true, antialias: true });
    if (!renderer) return;

    stage.classList.add('has-webgl-3d');
    stage.prepend(renderer.domElement);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, stage.clientWidth / Math.max(stage.clientHeight, 1), 0.1, 100);
    camera.position.set(0, 0.25, 7.6);

    createSoftLighting(scene);

    const root = new THREE.Group();
    scene.add(root);

    // Hero local twinkling stars
    const heroStars = createTwinklingStarfield({
        count: 320,
        spreadX: 16,
        spreadY: 12,
        spreadZ: 10,
        size: 0.16,
    });
    heroStars.position.z = -1.5;
    scene.add(heroStars);

    // Distant cosmic planets framing the Earth: Saturn, Mars & Neptune
    const saturn = createSpacePlanetMesh({
        radius: 0.42,
        baseHex: '#f7d58b',
        bandHex: '#e2a36b',
        spotHex: '#fff1c9',
        glowHex: 0xffd782,
        hasRings: true,
        ringHex: 0xffe0a6,
    });
    saturn.group.position.set(-2.9, 1.95, -2.8);
    scene.add(saturn.group);

    const mars = createSpacePlanetMesh({
        radius: 0.28,
        baseHex: '#ff7d6b',
        bandHex: '#cf4858',
        spotHex: '#ffc2ad',
        glowHex: 0xff756b,
    });
    mars.group.position.set(-2.65, -1.7, -2.1);
    scene.add(mars.group);

    const neptune = createSpacePlanetMesh({
        radius: 0.34,
        baseHex: '#4fd5ff',
        bandHex: '#357ee8',
        spotHex: '#bdf3ff',
        glowHex: 0x5cd8ff,
        hasRings: true,
        ringHex: 0x9ceeff,
    });
    neptune.group.position.set(2.9, 1.8, -3.0);
    scene.add(neptune.group);

    // Orbiting Moon around the Earth
    const moonPivot = new THREE.Group();
    const moonMesh = new THREE.Mesh(
        new THREE.SphereGeometry(0.24, 24, 24),
        new THREE.MeshStandardMaterial({
            color: 0xe9e6f5,
            roughness: 0.75,
            emissive: 0x9aa4c7,
            emissiveIntensity: 0.12,
        })
    );
    moonMesh.position.set(2.3, 0.55, 0);
    moonPivot.add(moonMesh);
    root.add(moonPivot);

    // Central photorealistic 3D Earth with real satellite map, normal relief, ocean specular & clouds
    const { group: globeGroup, earth, clouds } = createRealEarthMesh({
        radius: 1.62,
        showClouds: true,
        showAtmosphere: true,
    });
    root.add(globeGroup);

    // Glowing 3D domain beacon pins & animated network arcs on the Earth's surface
    const beaconCoords = [
        [28.6, 77.2, 0xf7b8d4],  // India
        [51.5, -0.1, 0xa8d8ff],  // Europe
        [40.7, -74.0, 0x9ef0c3], // North America
        [35.6, 139.7, 0xffe493], // Japan
        [-23.5, -46.6, 0xd8c2ff],// South America
        [1.3, 103.8, 0xf7b8d4],  // Singapore
    ];
    const latLonToVec = (latDeg, lonDeg, r) => {
        const phi = THREE.MathUtils.degToRad(90 - latDeg);
        const theta = THREE.MathUtils.degToRad(lonDeg + 180);
        return new THREE.Vector3(
            -r * Math.sin(phi) * Math.cos(theta),
            r * Math.cos(phi),
            r * Math.sin(phi) * Math.sin(theta)
        );
    };
    const beaconNodes = [];
    const beaconPoints = [];
    beaconCoords.forEach(([lat, lon, color], idx) => {
        const pos = latLonToVec(lat, lon, 1.64);
        beaconPoints.push(pos);
        const pin = new THREE.Mesh(
            new THREE.SphereGeometry(0.045, 12, 12),
            new THREE.MeshBasicMaterial({ color })
        );
        pin.position.copy(pos);
        earth.add(pin);

        const pulseRing = new THREE.Mesh(
            new THREE.RingGeometry(0.055, 0.085, 24),
            new THREE.MeshBasicMaterial({ color, side: THREE.DoubleSide, transparent: true, opacity: 0.8 })
        );
        pulseRing.position.copy(pos);
        pulseRing.lookAt(pos.clone().multiplyScalar(2));
        earth.add(pulseRing);
        beaconNodes.push({ pulseRing, phase: idx * 1.1 });
    });

    const arcPulses = [];
    const arcPairs = [
        [0, 1, 0xf2b5cf],
        [1, 2, 0x9be2ff],
        [0, 3, 0xffe28a],
        [2, 4, 0xd9c2f8],
        [0, 5, 0x8fe8b9],
    ];
    arcPairs.forEach(([a, b, color], idx) => {
        const p1 = beaconPoints[a];
        const p2 = beaconPoints[b];
        const mid = p1.clone().add(p2).multiplyScalar(0.5).normalize().multiplyScalar(2.15);
        const curve = new THREE.QuadraticBezierCurve3(p1, mid, p2);
        const arcGeo = new THREE.TubeGeometry(curve, 32, 0.011, 8, false);
        const arcMat = new THREE.MeshBasicMaterial({
            color,
            transparent: true,
            opacity: 0.55,
        });
        earth.add(new THREE.Mesh(arcGeo, arcMat));

        const packet = new THREE.Mesh(
            new THREE.SphereGeometry(0.04, 10, 10),
            new THREE.MeshBasicMaterial({ color: 0xffffff })
        );
        earth.add(packet);
        arcPulses.push({ curve, packet, offset: idx * 0.2, speed: 0.32 + idx * 0.04 });
    });

    // Two tilted orbital rings
    const orbitOne = new THREE.Mesh(
        new THREE.TorusGeometry(2.38, 0.016, 12, 96),
        new THREE.MeshStandardMaterial({
            color: 0xdcc2f0,
            roughness: 0.25,
            transparent: true,
            opacity: 0.65,
        })
    );
    orbitOne.rotation.set(1.18, 0.28, 0.15);
    root.add(orbitOne);

    const orbitTwo = new THREE.Mesh(
        new THREE.TorusGeometry(2.85, 0.013, 10, 96),
        new THREE.MeshStandardMaterial({
            color: 0xf4c7db,
            roughness: 0.25,
            transparent: true,
            opacity: 0.52,
        })
    );
    orbitTwo.rotation.set(-0.95, 0.45, -0.2);
    root.add(orbitTwo);

    // Orbiting 3D props: flower, crystal star, mini Saturn planet, clouds
    const flowerSat = createFlowerMesh(0xf2b3ce, 0xffe48d, 0.88);
    const starSat = createCrystalStarMesh(0xebd2ff, 0.85);
    const starSatB = createCrystalStarMesh(0xffe09c, 0.62);

    const miniPlanet = new THREE.Group();
    const miniCore = new THREE.Mesh(
        new THREE.SphereGeometry(0.24, 20, 20),
        new THREE.MeshStandardMaterial({ color: 0xf5d6b8, roughness: 0.3 })
    );
    const miniRing = new THREE.Mesh(
        new THREE.TorusGeometry(0.4, 0.035, 10, 32),
        new THREE.MeshStandardMaterial({ color: 0xd7c5f4, roughness: 0.25 })
    );
    miniRing.rotation.x = Math.PI / 2.6;
    miniPlanet.add(miniCore, miniRing);

    const cloudA = createCloudMesh(0.75);
    cloudA.position.set(-2.35, 0.55, 0.6);
    const cloudB = createCloudMesh(0.56);
    cloudB.position.set(2.25, -0.75, 0.85);

    root.add(flowerSat, starSat, starSatB, miniPlanet, cloudA, cloudB);

    // Interactive click sparkle burst pool
    const burstParticles = [];
    const burstGeo = new THREE.OctahedronGeometry(0.09, 0);
    const burstColors = [0xf2b5cf, 0xd8c7f7, 0xbce3fb, 0xffe493, 0x9de0bc];
    const spawnBurst = () => {
        for (let i = 0; i < 16; i++) {
            const mat = new THREE.MeshBasicMaterial({
                color: burstColors[i % burstColors.length],
                transparent: true,
                opacity: 1,
            });
            const p = new THREE.Mesh(burstGeo, mat);
            const theta = Math.random() * Math.PI * 2;
            const phi = Math.acos(2 * Math.random() - 1);
            const speed = 0.045 + Math.random() * 0.055;
            p.position.set(0, 0, 0);
            scene.add(p);
            burstParticles.push({
                mesh: p,
                vel: new THREE.Vector3(
                    Math.sin(phi) * Math.cos(theta) * speed,
                    Math.sin(phi) * Math.sin(theta) * speed,
                    Math.cos(phi) * speed
                ),
                life: 1,
            });
        }
    };

    // Drag-to-spin interaction
    let dragging = false;
    let prevX = 0;
    let prevY = 0;
    let velX = 0;
    let velY = 0.004;
    let pointerX = 0;
    let pointerY = 0;
    let bouncePulse = 0;
    let downMoved = false;

    const canvas = renderer.domElement;
    canvas.style.cursor = 'grab';

    canvas.addEventListener('pointerdown', (e) => {
        dragging = true;
        downMoved = false;
        prevX = e.clientX;
        prevY = e.clientY;
        canvas.style.cursor = 'grabbing';
    });

    window.addEventListener('pointermove', (e) => {
        const rect = stage.getBoundingClientRect();
        if (rect.width && rect.height) {
            pointerX = ((e.clientX - rect.left) / rect.width - 0.5) * 2;
            pointerY = ((e.clientY - rect.top) / rect.height - 0.5) * 2;
        }
        if (!dragging) return;
        const dx = e.clientX - prevX;
        const dy = e.clientY - prevY;
        if (Math.abs(dx) + Math.abs(dy) > 4) downMoved = true;
        velY = dx * 0.008;
        velX = dy * 0.008;
        globeGroup.rotation.y += velY;
        globeGroup.rotation.x = Math.max(-0.9, Math.min(0.9, globeGroup.rotation.x + velX));
        prevX = e.clientX;
        prevY = e.clientY;
    });

    window.addEventListener('pointerup', () => {
        if (dragging && !downMoved) {
            bouncePulse = 0.24;
            velY += 0.06;
            spawnBurst();
        }
        dragging = false;
        canvas.style.cursor = 'grab';
    });

    const stopResize = observeContainerResize(stage, camera, renderer);
    let visible = true;
    const stopVis = observeVisibility(stage, (v) => {
        visible = v;
    });

    const reduced = prefersReducedMotion();
    const clock = new THREE.Clock();

    const animate = () => {
        if (visible && !document.hidden) {
            const t = clock.getElapsedTime();

            if (!dragging) {
                const idleSpeed = reduced ? 0 : 0.0038;
                velY = velY * 0.94 + idleSpeed * 0.06;
                velX *= 0.92;
                globeGroup.rotation.y += velY;
                globeGroup.rotation.x += (0.12 - globeGroup.rotation.x) * 0.02 + velX;
            }
            if (clouds && !reduced) {
                clouds.rotation.y += 0.0014;
            }

            if (!reduced) {
                root.position.y = Math.sin(t * 1.6) * 0.16;
                root.rotation.y += (pointerX * 0.18 - root.rotation.y) * 0.06;
                root.rotation.x += (-pointerY * 0.14 - root.rotation.x) * 0.06;

                orbitOne.rotation.z = t * 0.22;
                orbitTwo.rotation.z = -t * 0.18;

                moonPivot.rotation.y = t * 0.52;
                moonPivot.rotation.z = 0.22;
                saturn.sphere.rotation.y += 0.008;
                saturn.group.position.y = 1.95 + Math.sin(t * 1.1) * 0.12;
                mars.sphere.rotation.y += 0.01;
                mars.group.position.y = -1.7 + Math.cos(t * 1.2) * 0.1;
                neptune.sphere.rotation.y += 0.009;
                neptune.group.position.y = 1.8 + Math.sin(t * 1.3 + 1.5) * 0.11;
                heroStars.rotation.y = t * 0.025;
                heroStars.material.opacity = 0.75 + Math.sin(t * 2.5) * 0.2;

                beaconNodes.forEach((b) => {
                    const p = (t * 1.4 + b.phase) % 1;
                    b.pulseRing.scale.setScalar(1 + p * 1.5);
                    b.pulseRing.material.opacity = (1 - p) * 0.85;
                });

                arcPulses.forEach((ap) => {
                    const u = (t * ap.speed + ap.offset) % 1;
                    ap.packet.position.copy(ap.curve.getPointAt(u));
                });

                bouncePulse *= 0.88;
                const scale = 1 + bouncePulse;
                globeGroup.scale.setScalar(scale);

                // Orbiting 3D objects
                const a1 = t * 0.82;
                flowerSat.position.set(Math.cos(a1) * 2.38, Math.sin(a1) * 0.92, Math.sin(a1) * 2.18);
                flowerSat.rotation.y = -a1;
                flowerSat.rotation.z = Math.sin(t * 1.8) * 0.3;

                const a2 = t * 0.62 + 2.1;
                starSat.position.set(Math.cos(a2) * 2.85, Math.sin(a2) * 1.32, Math.sin(a2) * 2.35);
                starSat.rotation.y = t * 1.8;
                starSat.rotation.x = t * 1.0;

                const a3 = -t * 0.72 + 4.1;
                miniPlanet.position.set(Math.cos(a3) * 2.5, Math.sin(a3) * -1.0, Math.sin(a3) * 2.15);
                miniPlanet.rotation.y = t * 1.1;

                const a4 = t * 1.05 + 0.8;
                starSatB.position.set(Math.cos(a4) * 2.05, Math.sin(a4) * 1.55, Math.sin(a4) * 1.6);
                starSatB.rotation.y = -t * 1.9;

                cloudA.position.y = 0.55 + Math.sin(t * 1.4) * 0.16;
                cloudB.position.y = -0.75 + Math.cos(t * 1.5) * 0.16;
            }

            for (let i = burstParticles.length - 1; i >= 0; i--) {
                const bp = burstParticles[i];
                bp.mesh.position.add(bp.vel);
                bp.mesh.rotation.x += 0.12;
                bp.mesh.rotation.y += 0.12;
                bp.life -= 0.024;
                bp.mesh.material.opacity = Math.max(bp.life, 0);
                bp.mesh.scale.setScalar(Math.max(bp.life, 0.01));
                if (bp.life <= 0) {
                    scene.remove(bp.mesh);
                    bp.mesh.material.dispose();
                    burstParticles.splice(i, 1);
                }
            }

            renderer.render(scene, camera);
        }
        requestAnimationFrame(animate);
    };

    animate();

    return () => {
        stopResize();
        stopVis();
    };
}
