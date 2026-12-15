import * as THREE from 'three';
import {
    createRenderer,
    createSoftLighting,
    isWebGLAvailable,
    observeContainerResize,
    observeVisibility,
    prefersReducedMotion,
} from './utils.js';

const STATUS_META = [
    { hex: 0x4ee8a8, css: '#4ee8a8' },
    { hex: 0xffd25a, css: '#ffd25a' },
    { hex: 0x7cc4ff, css: '#7cc4ff' },
    { hex: 0xff6b96, css: '#ff6b96' },
];

const WAVE_COLORS = [0xc88cff, 0x8be8ff, 0x4ee8a8, 0xff85c0, 0xffd25a, 0x99b8ff];

function mount3DDonutStatusScene({ container, labels, values }) {
    container.innerHTML = '';
    container.classList.add('has-webgl-3d', 'chart-3d-shell');

    const canvasBox = document.createElement('div');
    canvasBox.className = 'chart-3d-canvas-box';

    const total = values.reduce((acc, v) => acc + v, 0);
    const centerHud = document.createElement('div');
    centerHud.className = 'chart-donut-center';
    centerHud.innerHTML = `<strong>${total}</strong><small>Total</small>`;
    canvasBox.appendChild(centerHud);

    const tooltip = document.createElement('div');
    tooltip.className = 'chart-3d-tooltip';
    tooltip.hidden = true;
    canvasBox.appendChild(tooltip);

    const pillsWrap = document.createElement('div');
    pillsWrap.className = 'chart-status-pills';

    container.append(canvasBox, pillsWrap);

    const renderer = createRenderer(canvasBox, { alpha: true, antialias: true });
    if (!renderer) return false;
    canvasBox.prepend(renderer.domElement);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(36, canvasBox.clientWidth / Math.max(canvasBox.clientHeight, 1), 0.1, 40);
    camera.position.set(0, 0.45, 5.2);
    camera.lookAt(0, 0, 0);

    createSoftLighting(scene);

    const root = new THREE.Group();
    root.rotation.x = 0.34;
    scene.add(root);

    // Central faceted glowing crystal inside the donut
    const crystal = new THREE.Mesh(
        new THREE.OctahedronGeometry(0.42, 0),
        new THREE.MeshPhysicalMaterial({
            color: 0xd9b8ff,
            roughness: 0.14,
            metalness: 0.2,
            clearcoat: 0.9,
            emissive: 0xa474f2,
            emissiveIntensity: 0.35,
        })
    );
    root.add(crystal);

    // Outer tilted scanner gyroscope ring
    const outerGyro = new THREE.Mesh(
        new THREE.TorusGeometry(1.62, 0.022, 10, 72),
        new THREE.MeshBasicMaterial({ color: 0xa6e8ff, transparent: true, opacity: 0.48 })
    );
    outerGyro.rotation.set(0.55, 0.25, 0);
    root.add(outerGyro);

    // Orbiting spark node on gyro ring
    const gyroDot = new THREE.Mesh(
        new THREE.SphereGeometry(0.065, 12, 12),
        new THREE.MeshBasicMaterial({ color: 0xffffff })
    );
    outerGyro.add(gyroDot);

    // Segmented 3D Donut Arcs
    const segments = [];
    const hitMeshes = [];
    const pillEls = [];
    const safeTotal = Math.max(total, 1);

    if (total === 0) {
        const emptyRing = new THREE.Mesh(
            new THREE.TorusGeometry(1.12, 0.22, 20, 64),
            new THREE.MeshPhysicalMaterial({
                color: 0x7c6aa8,
                roughness: 0.3,
                transparent: true,
                opacity: 0.45,
            })
        );
        root.add(emptyRing);
    } else {
        let cursorAngle = 0;
        const nonZeroCount = values.filter((v) => v > 0).length;
        const gap = nonZeroCount > 1 ? 0.08 : 0.0;

        values.forEach((val, idx) => {
            if (val <= 0) return;
            const meta = STATUS_META[idx % STATUS_META.length];
            const sliceAngle = Math.max(0.18, (val / safeTotal) * Math.PI * 2 - gap);
            const geo = new THREE.TorusGeometry(1.12, 0.25, 22, 48, sliceAngle);
            const mat = new THREE.MeshPhysicalMaterial({
                color: meta.hex,
                roughness: 0.16,
                metalness: 0.12,
                clearcoat: 0.9,
                emissive: meta.hex,
                emissiveIntensity: 0.28,
            });
            const seg = new THREE.Mesh(geo, mat);
            seg.rotation.z = cursorAngle;
            seg.userData = { index: idx, label: labels[idx], value: val };
            root.add(seg);
            segments.push({ mesh: seg, mat, index: idx });
            hitMeshes.push(seg);
            cursorAngle += sliceAngle + gap;
        });
    }

    let hoveredIdx = -1;
    labels.forEach((label, idx) => {
        const val = Number(values[idx] || 0);
        const pct = total > 0 ? Math.round((val / total) * 100) : 0;
        const meta = STATUS_META[idx % STATUS_META.length];

        const pill = document.createElement('div');
        pill.className = 'chart-status-pill';
        pill.innerHTML = `
            <div class="pill-head">
                <span><i style="background:${meta.css}"></i>${label}</span>
                <strong>${val}</strong>
            </div>
            <div class="pill-bar"><span style="width:${val > 0 ? Math.max(pct, 8) : 0}%;background:${meta.css}"></span></div>
        `;
        pill.addEventListener('pointerenter', () => {
            hoveredIdx = idx;
            pill.classList.add('is-active');
        });
        pill.addEventListener('pointerleave', () => {
            hoveredIdx = -1;
            pill.classList.remove('is-active');
        });
        pillsWrap.appendChild(pill);
        pillEls.push(pill);
    });

    const raycaster = new THREE.Raycaster();
    const pointer = new THREE.Vector2(-99, -99);
    let tiltX = 0;
    let tiltY = 0;

    const canvas = renderer.domElement;
    canvas.addEventListener('pointermove', (e) => {
        const rect = canvas.getBoundingClientRect();
        const nx = ((e.clientX - rect.left) / rect.width) * 2 - 1;
        const ny = -((e.clientY - rect.top) / rect.height) * 2 + 1;
        pointer.set(nx, ny);
        tiltY = nx * 0.35;
        tiltX = -ny * 0.22;

        if (hoveredIdx >= 0) {
            tooltip.style.left = `${Math.min(Math.max(e.clientX - rect.left + 10, 8), rect.width - 135)}px`;
            tooltip.style.top = `${Math.max(e.clientY - rect.top - 36, 6)}px`;
        }
    });

    canvas.addEventListener('pointerleave', () => {
        pointer.set(-99, -99);
        hoveredIdx = -1;
        tiltX = 0;
        tiltY = 0;
        tooltip.hidden = true;
        pillEls.forEach((p) => p.classList.remove('is-active'));
    });

    observeContainerResize(canvasBox, camera, renderer);
    let visible = true;
    observeVisibility(canvasBox, (v) => {
        visible = v;
    });

    const reduced = prefersReducedMotion();
    const clock = new THREE.Clock();

    const animate = () => {
        if (visible && !document.hidden) {
            const t = clock.getElapsedTime();

            if (!reduced) {
                crystal.rotation.y += 0.018;
                crystal.rotation.x = Math.sin(t * 1.4) * 0.25;
                outerGyro.rotation.z = t * 0.45;
                gyroDot.position.set(Math.cos(t * 1.5) * 1.62, Math.sin(t * 1.5) * 1.62, 0);

                root.rotation.y += (tiltY + Math.sin(t * 0.8) * 0.14 - root.rotation.y) * 0.08;
                root.rotation.x += (0.34 + tiltX - root.rotation.x) * 0.08;
            }

            if (pointer.x > -2 && hitMeshes.length) {
                raycaster.setFromCamera(pointer, camera);
                const hits = raycaster.intersectObjects(hitMeshes, false);
                if (hits.length > 0) {
                    const hit = hits[0].object.userData;
                    hoveredIdx = hit.index;
                    tooltip.textContent = `${hit.label}: ${hit.value}`;
                    tooltip.hidden = false;
                    pillEls.forEach((p, idx) => p.classList.toggle('is-active', idx === hoveredIdx));
                } else {
                    tooltip.hidden = true;
                    hoveredIdx = -1;
                    pillEls.forEach((p) => p.classList.remove('is-active'));
                }
            }

            segments.forEach((seg) => {
                const isHov = seg.index === hoveredIdx;
                const s = isHov ? 1.09 : 1;
                seg.mesh.scale.lerp(new THREE.Vector3(s, s, s), 0.14);
                seg.mat.emissiveIntensity = isHov ? 0.65 : 0.28;
            });

            renderer.render(scene, camera);
        }
        requestAnimationFrame(animate);
    };
    animate();
    return true;
}

function mount3DWavePillarsScene({ container, labels, values }) {
    container.innerHTML = '';
    container.classList.add('has-webgl-3d', 'chart-3d-shell');

    const canvasBox = document.createElement('div');
    canvasBox.className = 'chart-3d-canvas-box';

    const tooltip = document.createElement('div');
    tooltip.className = 'chart-3d-tooltip';
    tooltip.hidden = true;
    canvasBox.appendChild(tooltip);

    const labelsRow = document.createElement('div');
    labelsRow.className = 'chart-wave-labels';

    container.append(canvasBox, labelsRow);

    const renderer = createRenderer(canvasBox, { alpha: true, antialias: true });
    if (!renderer) return false;
    canvasBox.prepend(renderer.domElement);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(35, canvasBox.clientWidth / Math.max(canvasBox.clientHeight, 1), 0.1, 60);
    camera.position.set(0, 2.35, 6.2);
    camera.lookAt(0, 0.72, 0);

    createSoftLighting(scene);

    const stageGroup = new THREE.Group();
    scene.add(stageGroup);

    const count = Math.max(labels.length, 1);
    const totalWidth = Math.max(4.4, count * 0.92);

    // Translucent circular holographic horizon disc + horizontal grid
    const disc = new THREE.Mesh(
        new THREE.CylinderGeometry(totalWidth * 0.56, totalWidth * 0.58, 0.06, 48),
        new THREE.MeshPhysicalMaterial({
            color: 0x261852,
            roughness: 0.25,
            metalness: 0.15,
            transparent: true,
            opacity: 0.72,
        })
    );
    disc.position.y = -0.03;
    stageGroup.add(disc);

    const discRim = new THREE.Mesh(
        new THREE.TorusGeometry(totalWidth * 0.56, 0.015, 8, 64),
        new THREE.MeshBasicMaterial({ color: 0x9ce6ff, transparent: true, opacity: 0.45 })
    );
    discRim.rotation.x = Math.PI / 2;
    stageGroup.add(discRim);

    const maxVal = Math.max(1, ...values);
    const spacing = totalWidth / count;
    const maxHeight = 1.68;
    const pillars = [];
    const hitMeshes = [];
    const labelEls = [];
    const peakPoints = [];

    labels.forEach((label, idx) => {
        const val = Number(values[idx] || 0);
        const targetH = val > 0 ? Math.max(0.32, (val / maxVal) * maxHeight) : 0.14;
        const x = -totalWidth / 2 + spacing * (idx + 0.5);
        const color = WAVE_COLORS[idx % WAVE_COLORS.length];

        // Glowing cylindrical glass pillar
        const pGeo = new THREE.CylinderGeometry(0.15, 0.18, 1, 24);
        pGeo.translate(0, 0.5, 0);
        const pMat = new THREE.MeshPhysicalMaterial({
            color,
            roughness: 0.15,
            metalness: 0.1,
            clearcoat: 0.9,
            emissive: color,
            emissiveIntensity: val > 0 ? 0.35 : 0.12,
            transparent: true,
            opacity: val > 0 ? 0.9 : 0.45,
        });
        const pillar = new THREE.Mesh(pGeo, pMat);
        pillar.position.set(x, 0, 0);
        pillar.scale.y = 0.02;
        pillar.userData = { index: idx, label, value: val };
        stageGroup.add(pillar);

        // Luminous floating orb at top of pillar
        const orbMat = new THREE.MeshBasicMaterial({ color: val > 0 ? 0xffffff : color });
        const orb = new THREE.Mesh(new THREE.SphereGeometry(val > 0 ? 0.11 : 0.065, 16, 16), orbMat);
        orb.position.set(x, 0.2, 0);
        orb.userData = { index: idx, label, value: val };
        stageGroup.add(orb);

        // Glowing halo ring around active peak orb
        const halo = new THREE.Mesh(
            new THREE.TorusGeometry(0.18, 0.015, 8, 28),
            new THREE.MeshBasicMaterial({ color, transparent: true, opacity: val > 0 ? 0.85 : 0.25 })
        );
        halo.rotation.x = Math.PI / 2;
        halo.position.set(x, 0.2, 0);
        stageGroup.add(halo);

        peakPoints.push(new THREE.Vector3(x, targetH + 0.16, 0));
        pillars.push({ pillar, orb, halo, pMat, targetH, currentH: 0.02, val, index: idx });
        hitMeshes.push(pillar, orb);

        // Month label pill cleanly below canvas
        const chip = document.createElement('div');
        chip.className = `wave-label-chip${val > 0 ? ' has-value' : ''}`;
        chip.innerHTML = `<strong>${val}</strong><small>${label}</small>`;
        chip.addEventListener('pointerenter', () => {
            hoverIdx = idx;
            chip.classList.add('is-active');
        });
        chip.addEventListener('pointerleave', () => {
            hoverIdx = -1;
            chip.classList.remove('is-active');
        });
        labelsRow.appendChild(chip);
        labelEls.push(chip);
    });

    // Iridescent 3D Aurora Spline Wave connecting all 6 months
    let splineMesh = null;
    if (peakPoints.length >= 2) {
        const curve = new THREE.CatmullRomCurve3(peakPoints);
        const tubeGeo = new THREE.TubeGeometry(curve, 64, 0.032, 10, false);
        const tubeMat = new THREE.MeshBasicMaterial({
            color: 0xa6e8ff,
            transparent: true,
            opacity: 0.82,
        });
        splineMesh = new THREE.Mesh(tubeGeo, tubeMat);
        splineMesh.scale.y = 0.02;
        stageGroup.add(splineMesh);
    }

    const raycaster = new THREE.Raycaster();
    const pointer = new THREE.Vector2(-99, -99);
    let hoverIdx = -1;
    let tiltX = 0;
    let tiltY = 0;

    const canvas = renderer.domElement;
    canvas.addEventListener('pointermove', (e) => {
        const rect = canvas.getBoundingClientRect();
        const nx = ((e.clientX - rect.left) / rect.width) * 2 - 1;
        const ny = -((e.clientY - rect.top) / rect.height) * 2 + 1;
        pointer.set(nx, ny);
        tiltY = nx * 0.25;
        tiltX = -ny * 0.1;

        if (hoverIdx >= 0) {
            tooltip.style.left = `${Math.min(Math.max(e.clientX - rect.left + 10, 8), rect.width - 135)}px`;
            tooltip.style.top = `${Math.max(e.clientY - rect.top - 38, 6)}px`;
        }
    });

    canvas.addEventListener('pointerleave', () => {
        pointer.set(-99, -99);
        hoverIdx = -1;
        tiltX = 0;
        tiltY = 0;
        tooltip.hidden = true;
        labelEls.forEach((el) => el.classList.remove('is-active'));
    });

    observeContainerResize(canvasBox, camera, renderer);
    let visible = true;
    observeVisibility(canvasBox, (v) => {
        visible = v;
    });

    const reduced = prefersReducedMotion();
    const clock = new THREE.Clock();
    let waveGrow = 0.02;

    const animate = () => {
        if (visible && !document.hidden) {
            const t = clock.getElapsedTime();
            waveGrow += (1 - waveGrow) * (reduced ? 1 : 0.08);
            if (splineMesh) splineMesh.scale.y = waveGrow;

            pillars.forEach((p, i) => {
                p.currentH += (p.targetH - p.currentH) * (reduced ? 1 : 0.09);
                const breath = reduced ? 0 : Math.sin(t * 2.2 + i * 0.7) * 0.035;
                const h = Math.max(0.08, p.currentH + breath);
                p.pillar.scale.y = h;
                p.orb.position.y = h + 0.16;
                p.halo.position.y = h + 0.16;
                p.halo.rotation.z = t * 1.6 + i;

                const isHov = i === hoverIdx;
                const sx = isHov ? 1.25 : 1;
                p.pillar.scale.x += (sx - p.pillar.scale.x) * 0.15;
                p.pillar.scale.z += (sx - p.pillar.scale.z) * 0.15;
                p.orb.scale.setScalar(isHov ? 1.4 : 1);
                p.pMat.emissiveIntensity = isHov ? 0.7 : p.val > 0 ? 0.35 : 0.12;
            });

            if (pointer.x > -2) {
                raycaster.setFromCamera(pointer, camera);
                const hits = raycaster.intersectObjects(hitMeshes, false);
                if (hits.length > 0) {
                    const hit = hits[0].object.userData;
                    hoverIdx = hit.index;
                    tooltip.textContent = `${hit.label}: ${hit.value} ${hit.value === 1 ? 'record' : 'records'}`;
                    tooltip.hidden = false;
                    labelEls.forEach((el, idx) => el.classList.toggle('is-active', idx === hoverIdx));
                } else {
                    hoverIdx = -1;
                    tooltip.hidden = true;
                    labelEls.forEach((el) => el.classList.remove('is-active'));
                }
            }

            if (!reduced) {
                const idleBreath = Math.sin(t * 0.9) * 0.12;
                stageGroup.rotation.y += (tiltY + idleBreath - stageGroup.rotation.y) * 0.07;
                stageGroup.rotation.x += (tiltX - stageGroup.rotation.x) * 0.07;
            }

            renderer.render(scene, camera);
        }
        requestAnimationFrame(animate);
    };
    animate();
    return true;
}

export function initCharts3D() {
    if (!isWebGLAvailable()) return;

    document.querySelectorAll('[data-domain-chart]').forEach((canvas) => {
        const labels = JSON.parse(canvas.dataset.labels || '[]');
        const values = JSON.parse(canvas.dataset.values || '[]').map(Number);
        const parent = canvas.parentElement;
        if (!parent) return;

        const host = document.createElement('div');
        host.className = 'chart-3d-stage';
        host.setAttribute('aria-label', canvas.getAttribute('aria-label') || '3D domain status chart');
        canvas.replaceWith(host);

        mount3DDonutStatusScene({ container: host, labels, values });
    });

    document.querySelectorAll('[data-bar-chart]').forEach((container) => {
        const labels = JSON.parse(container.dataset.labels || '[]');
        const values = JSON.parse(container.dataset.values || '[]').map(Number);
        if (!labels.length) return;

        mount3DWavePillarsScene({ container, labels, values });
    });
}
