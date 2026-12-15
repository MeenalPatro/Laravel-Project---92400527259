import * as THREE from 'three';
import {
    createRenderer,
    createSoftLighting,
    createRealEarthMesh,
    createSpacePlanetMesh,
    createTwinklingStarfield,
    createFlowerMesh,
    createCrystalStarMesh,
    observeContainerResize,
    observeVisibility,
    prefersReducedMotion,
} from './utils.js';

const STATUS_COLORS = {
    active: 0x4ee8a8,
    expiring: 0xffd25a,
    expired: 0xff6b96,
    pending: 0xc28cff,
    inactive: 0x89b8e6,
};

const PLANET_PALETTES = {
    active: { baseHex: '#4ee8a8', bandHex: '#2eb885', spotHex: '#b8ffe0', glowHex: 0x4ee8a8 },
    expiring: { baseHex: '#ffd25a', bandHex: '#eb9e34', spotHex: '#fff1b8', glowHex: 0xffd25a },
    expired: { baseHex: '#ff6b96', bandHex: '#cf3e6c', spotHex: '#ffc2d4', glowHex: 0xff6b96 },
    pending: { baseHex: '#c28cff', bandHex: '#8a52e0', spotHex: '#edd6ff', glowHex: 0xc28cff },
    inactive: { baseHex: '#7cc4ff', bandHex: '#4a8cd9', spotHex: '#ccebff', glowHex: 0x7cc4ff },
};

export function initWelcomePlanet() {
    const stage = document.querySelector('[data-welcome-planet-3d]');
    if (!stage) return;

    const renderer = createRenderer(stage, { alpha: true, antialias: true });
    if (!renderer) return;

    stage.classList.add('has-webgl-3d');
    stage.prepend(renderer.domElement);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(40, stage.clientWidth / Math.max(stage.clientHeight, 1), 0.1, 40);
    camera.position.set(0, 0.35, 4.9);

    createSoftLighting(scene);

    const group = new THREE.Group();
    scene.add(group);

    const { group: planetGroup, earth: planet, clouds } = createRealEarthMesh({
        radius: 0.96,
        showClouds: true,
        showAtmosphere: true,
    });
    group.add(planetGroup);

    const ring = new THREE.Mesh(
        new THREE.TorusGeometry(1.42, 0.025, 12, 64),
        new THREE.MeshStandardMaterial({ color: 0xe8c7de, roughness: 0.25 })
    );
    ring.rotation.set(1.25, 0.25, 0);
    group.add(ring);

    const sun = new THREE.Mesh(
        new THREE.SphereGeometry(0.28, 20, 20),
        new THREE.MeshStandardMaterial({
            color: 0xffe082,
            emissive: 0xffc94d,
            emissiveIntensity: 0.45,
        })
    );
    sun.position.set(1.45, 1.0, -0.3);
    group.add(sun);

    const flower = createFlowerMesh(0xf2b5cf, 0xffe48e, 0.65);
    const star = createCrystalStarMesh(0xd9c2f5, 0.55);
    group.add(flower, star);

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
            if (!reduced) {
                planet.rotation.y += 0.006;
                if (clouds) clouds.rotation.y += 0.0085;
                group.position.y = Math.sin(t * 1.5) * 0.1;
                const a1 = t * 0.9;
                flower.position.set(Math.cos(a1) * 1.42, Math.sin(a1) * 0.45, Math.sin(a1) * 1.32);
                flower.rotation.y = -a1;
                const a2 = -t * 0.75 + 2.5;
                star.position.set(Math.cos(a2) * 1.55, Math.sin(a2) * -0.55, Math.sin(a2) * 1.3);
                star.rotation.y = t * 1.3;
            }
            renderer.render(scene, camera);
        }
        requestAnimationFrame(animate);
    };
    animate();
}

export function initDomainGalaxy() {
    const containers = document.querySelectorAll('[data-domain-galaxy]');
    if (!containers.length) return;

    containers.forEach((container) => {
        const rawNodes = container.dataset.nodes || '[]';
        let nodesData = [];
        try {
            nodesData = JSON.parse(rawNodes);
        } catch {
            nodesData = [];
        }

        const stage = container.querySelector('.galaxy-canvas-wrap') || container;
        const labelsLayer = container.querySelector('[data-galaxy-labels]');
        const tooltip = container.querySelector('[data-galaxy-tooltip]');
        const focusEl = container.querySelector('[data-inspector-focus]');
        const listEl = container.querySelector('[data-inspector-list]');
        const toggleSpinBtn = container.querySelector('[data-galaxy-spin]');
        const resetViewBtn = container.querySelector('[data-galaxy-reset]');

        const renderer = createRenderer(stage, { alpha: true, antialias: true });
        if (!renderer) return;

        stage.classList.add('has-webgl-3d');
        stage.prepend(renderer.domElement);

        const scene = new THREE.Scene();
        const camera = new THREE.PerspectiveCamera(44, stage.clientWidth / Math.max(stage.clientHeight, 1), 0.1, 100);
        camera.position.set(0, 4.2, 8.6);
        camera.lookAt(0, 0, 0);

        createSoftLighting(scene);

        // Warm solar light from central star
        const sunLight = new THREE.PointLight(0xffd28a, 2.2, 24);
        sunLight.position.set(0, 0.3, 0);
        scene.add(sunLight);

        const galaxyRoot = new THREE.Group();
        scene.add(galaxyRoot);

        // 1. Blazing Luminous Solar Core (replaces old lavender ball + flower)
        const sunGroup = new THREE.Group();
        galaxyRoot.add(sunGroup);

        const sunCore = new THREE.Mesh(
            new THREE.SphereGeometry(0.84, 40, 40),
            new THREE.MeshStandardMaterial({
                color: 0xffe08a,
                roughness: 0.25,
                metalness: 0.1,
                emissive: 0xff8b5e,
                emissiveIntensity: 0.82,
            })
        );
        sunGroup.add(sunCore);

        const coronaInner = new THREE.Mesh(
            new THREE.SphereGeometry(1.02, 32, 32),
            new THREE.MeshBasicMaterial({
                color: 0xffb86c,
                transparent: true,
                opacity: 0.28,
                side: THREE.BackSide,
                blending: THREE.AdditiveBlending,
            })
        );
        const coronaOuter = new THREE.Mesh(
            new THREE.SphereGeometry(1.28, 32, 32),
            new THREE.MeshBasicMaterial({
                color: 0xff7ec3,
                transparent: true,
                opacity: 0.14,
                side: THREE.BackSide,
                blending: THREE.AdditiveBlending,
            })
        );
        sunGroup.add(coronaInner, coronaOuter);

        const solarRingA = new THREE.Mesh(
            new THREE.TorusGeometry(1.22, 0.018, 10, 72),
            new THREE.MeshBasicMaterial({ color: 0xffe099, transparent: true, opacity: 0.65 })
        );
        solarRingA.rotation.set(1.22, 0.28, 0);
        const solarRingB = new THREE.Mesh(
            new THREE.TorusGeometry(1.42, 0.014, 10, 72),
            new THREE.MeshBasicMaterial({ color: 0x99e6ff, transparent: true, opacity: 0.45 })
        );
        solarRingB.rotation.set(-1.1, -0.35, 0.2);
        sunGroup.add(solarRingA, solarRingB);

        // 2. Orbit Tracks + Expanding Aurora Sonar Rings
        const orbitRadii = [2.35, 3.45, 4.55];
        orbitRadii.forEach((radius, idx) => {
            const track = new THREE.Mesh(
                new THREE.TorusGeometry(radius, 0.014, 10, 96),
                new THREE.MeshBasicMaterial({
                    color: idx === 0 ? 0x8be8ff : idx === 1 ? 0xd9a8ff : 0xffbae0,
                    transparent: true,
                    opacity: 0.42,
                })
            );
            track.rotation.x = Math.PI / 2;
            galaxyRoot.add(track);
        });

        const sonarWaves = [];
        for (let i = 0; i < 2; i++) {
            const wave = new THREE.Mesh(
                new THREE.RingGeometry(1.05, 1.12, 48),
                new THREE.MeshBasicMaterial({
                    color: i === 0 ? 0xffd27d : 0x8be8ff,
                    side: THREE.DoubleSide,
                    transparent: true,
                    opacity: 0.5,
                })
            );
            wave.rotation.x = Math.PI / 2;
            galaxyRoot.add(wave);
            sonarWaves.push({ mesh: wave, phase: i * 0.5 });
        }

        // 3. Crystal Asteroid Belt between inner & outer orbits
        const asteroidBelt = new THREE.Group();
        const asteroidColors = [0xffb8e0, 0xa8e8ff, 0xffe699, 0xd4b8ff];
        const asteroidGeo = new THREE.OctahedronGeometry(0.055, 0);
        for (let i = 0; i < 72; i++) {
            const ast = new THREE.Mesh(
                asteroidGeo,
                new THREE.MeshBasicMaterial({
                    color: asteroidColors[i % asteroidColors.length],
                    transparent: true,
                    opacity: 0.72,
                })
            );
            const angle = (i / 72) * Math.PI * 2 + Math.random() * 0.2;
            const r = 3.92 + (Math.random() - 0.5) * 0.35;
            ast.position.set(Math.cos(angle) * r, (Math.random() - 0.5) * 0.22, Math.sin(angle) * r);
            ast.rotation.set(Math.random() * 3, Math.random() * 3, 0);
            asteroidBelt.add(ast);
        }
        galaxyRoot.add(asteroidBelt);

        // 4. Real User Domain Planets (or scenic starter nodes if 0 domains)
        const hasRealNodes = nodesData.length > 0;
        const displayNodes = hasRealNodes
            ? nodesData
            : [
                  { name: 'yourfirstdomain.com', registrar: 'Ready to plant', status: 'active', expiry: 'Add a domain', days_left: null, auto_renewal: true, url: null, demo: true },
                  { name: 'mycreative.studio', registrar: 'Seedling planet', status: 'pending', expiry: 'Waiting to grow', days_left: null, auto_renewal: false, url: null, demo: true },
                  { name: 'bloomspace.dev', registrar: 'Seedling planet', status: 'expiring', expiry: 'Stay organized', days_left: null, auto_renewal: true, url: null, demo: true },
              ];

        const planetMeshes = [];
        const nodeObjects = [];
        const floatingLabels = [];

        displayNodes.forEach((item, index) => {
            const ringIdx = index % orbitRadii.length;
            const radius = orbitRadii[ringIdx] + Math.floor(index / orbitRadii.length) * 0.28;
            const angle = (index / displayNodes.length) * Math.PI * 2 + ringIdx * 0.85;
            const color = STATUS_COLORS[item.status] || STATUS_COLORS.active;

            const pivot = new THREE.Group();
            const nodeGroup = new THREE.Group();

            // Make planets generously sized when user has a small portfolio
            const baseScale = displayNodes.length <= 3 ? 0.38 : 0.28;
            const planetSize = baseScale + (index % 3) * 0.035;
            const paletteCfg = PLANET_PALETTES[item.status] || PLANET_PALETTES.active;
            const spacePlanet = createSpacePlanetMesh({
                radius: planetSize,
                ...paletteCfg,
                hasRings: !!item.auto_renewal,
                ringHex: 0xffffff,
                hasMoon: true,
            });
            const planet = spacePlanet.sphere;
            const mat = planet.material;
            planet.userData = { nodeIndex: index };
            nodeGroup.add(spacePlanet.group);
            planetMeshes.push(planet);

            // Selection halo ring
            const selRing = new THREE.Mesh(
                new THREE.RingGeometry(planetSize * 1.45, planetSize * 1.62, 36),
                new THREE.MeshBasicMaterial({
                    color: 0xffffff,
                    side: THREE.DoubleSide,
                    transparent: true,
                    opacity: 0,
                })
            );
            selRing.rotation.x = Math.PI / 2;
            nodeGroup.add(selRing);

            const yOffset = Math.sin(index * 1.7) * 0.35;
            nodeGroup.position.set(Math.cos(angle) * radius, yOffset, Math.sin(angle) * radius);
            pivot.add(nodeGroup);
            galaxyRoot.add(pivot);

            // Glowing tether beam + travelling pulse orb
            const beamGeo = new THREE.BufferGeometry().setFromPoints([
                new THREE.Vector3(0, 0, 0),
                nodeGroup.position.clone(),
            ]);
            const beamMat = new THREE.LineBasicMaterial({
                color,
                transparent: true,
                opacity: 0.42,
            });
            const beam = new THREE.Line(beamGeo, beamMat);
            galaxyRoot.add(beam);

            const pulseOrb = new THREE.Mesh(
                new THREE.SphereGeometry(0.055, 8, 8),
                new THREE.MeshBasicMaterial({ color: 0xffffff })
            );
            galaxyRoot.add(pulseOrb);

            // Projected floating HTML label pill for top 8 domains
            let labelEl = null;
            if (labelsLayer && index < 8) {
                labelEl = document.createElement('button');
                labelEl.type = 'button';
                labelEl.className = `galaxy-planet-label status-${item.status || 'active'}`;
                labelEl.textContent = item.name;
                labelEl.addEventListener('click', () => selectDomain(index, true));
                labelsLayer.appendChild(labelEl);
            }
            floatingLabels.push(labelEl);

            nodeObjects.push({
                data: item,
                group: nodeGroup,
                planet,
                spacePlanet,
                selRing,
                mat,
                beam,
                pulseOrb,
                radius,
                angle,
                baseY: yOffset,
                speed: 0.22 + (ringIdx === 0 ? 0.14 : ringIdx === 1 ? 0.09 : 0.05),
                pulsePhase: index * 0.37,
            });
        });

        // Scenic companion outer planets when user has <= 2 domains so solar system stays rich
        const scenicPlanets = [];
        if (displayNodes.length <= 2) {
            const scenicSpecs = [
                { r: 3.45, angle: 2.3, cfg: { radius: 0.32, baseHex: '#4ed4ff', bandHex: '#357ee8', spotHex: '#b8f3ff', glowHex: 0x5cd8ff, hasRings: true, ringHex: 0x99ebff } },
                { r: 4.55, angle: 4.4, cfg: { radius: 0.36, baseHex: '#c685ff', bandHex: '#ff70b8', spotHex: '#f7c9ff', glowHex: 0xd980ff, hasMoon: true } },
            ];
            scenicSpecs.forEach((sc, idx) => {
                const sp = createSpacePlanetMesh(sc.cfg);
                sp.group.position.set(Math.cos(sc.angle) * sc.r, (idx === 0 ? 0.25 : -0.25), Math.sin(sc.angle) * sc.r);
                galaxyRoot.add(sp.group);
                scenicPlanets.push({ ...sp, r: sc.r, angle: sc.angle, speed: 0.12 + idx * 0.05 });
            });
        }

        // Deep cosmic twinkling starfield inside galaxy
        const galaxyStars = createTwinklingStarfield({
            count: 420,
            spreadX: 22,
            spreadY: 12,
            spreadZ: 20,
            size: 0.19,
        });
        galaxyRoot.add(galaxyStars);

        // Inspector Deck UI Sync
        let selectedIndex = 0;

        const renderFocusCard = (idx) => {
            if (!focusEl) return;
            const item = displayNodes[idx];
            if (!item) return;

            const status = item.status || 'active';
            const statusLabel = status.charAt(0).toUpperCase() + status.slice(1);
            const daysVal = typeof item.days_left === 'number' ? item.days_left : null;
            let healthPct = 75;
            let daysText = item.expiry || '';
            if (daysVal !== null) {
                if (daysVal < 0) {
                    healthPct = 8;
                    daysText = `Expired ${Math.abs(daysVal)} days ago`;
                } else {
                    healthPct = Math.min(100, Math.max(12, Math.round((daysVal / 365) * 100)));
                    daysText = `${daysVal} days remaining`;
                }
            }

            focusEl.innerHTML = `
                <div class="inspector-focus-head">
                    <strong>${escapeHtml(item.name)}</strong>
                    <span class="status-badge status-${escapeHtml(status)}"><span class="status-dot"></span>${escapeHtml(statusLabel)}</span>
                </div>
                <div class="inspector-meta">
                    <span>Registrar: <b>${escapeHtml(item.registrar)}</b></span>
                    <span>${escapeHtml(item.expiry)} · ${escapeHtml(daysText)}</span>
                    <span>Auto-renew: <b>${item.auto_renewal ? 'Enabled ◎' : 'Off'}</b></span>
                </div>
                <div class="inspector-meter" aria-hidden="true">
                    <div class="inspector-meter-fill status-${escapeHtml(status)}" style="width: ${healthPct}%"></div>
                </div>
                ${
                    item.url
                        ? `<div class="inspector-actions">
                            <a class="button button-small" href="${escapeHtml(item.url)}">Inspect record ↗</a>
                            ${item.edit_url ? `<a class="button button-small button-outline" href="${escapeHtml(item.edit_url)}">Edit ✎</a>` : ''}
                           </div>`
                        : ''
                }
            `;
        };

        const renderInspectorList = () => {
            if (!listEl) return;
            listEl.innerHTML = '';
            displayNodes.slice(0, 6).forEach((item, idx) => {
                const btn = document.createElement('button');
                btn.type = 'button';
                btn.className = `inspector-item${idx === selectedIndex ? ' is-selected' : ''}`;
                btn.innerHTML = `
                    <i class="galaxy-dot dot-${escapeHtml(item.status || 'active')}"></i>
                    <span>${escapeHtml(item.name)}</span>
                    <small>${escapeHtml(item.registrar)}</small>
                `;
                btn.addEventListener('click', () => selectDomain(idx, false));
                listEl.appendChild(btn);
            });
        };

        function selectDomain(idx, navigateIfAlreadySelected = false) {
            if (navigateIfAlreadySelected && idx === selectedIndex && displayNodes[idx]?.url) {
                window.location.href = displayNodes[idx].url;
                return;
            }
            selectedIndex = idx;
            renderFocusCard(idx);
            renderInspectorList();
            floatingLabels.forEach((lbl, i) => {
                if (lbl) lbl.classList.toggle('is-selected', i === idx);
            });
        }

        renderFocusCard(selectedIndex);
        renderInspectorList();
        if (floatingLabels[0]) floatingLabels[0].classList.add('is-selected');

        // Orbit drag + Raycasting hover & click
        const raycaster = new THREE.Raycaster();
        const pointer = new THREE.Vector2(-99, -99);
        let hoveredIndex = -1;
        let autoSpin = !prefersReducedMotion();
        let isDragging = false;
        let dragMoved = false;
        let prevX = 0;
        let prevY = 0;
        let camAngleY = 0;
        let camPitch = 0.44;
        let targetCamAngleY = 0;
        let targetCamPitch = 0.44;

        const canvas = renderer.domElement;
        canvas.style.cursor = 'grab';

        const updatePointer = (e) => {
            const rect = canvas.getBoundingClientRect();
            pointer.x = ((e.clientX - rect.left) / rect.width) * 2 - 1;
            pointer.y = -((e.clientY - rect.top) / rect.height) * 2 + 1;
            return rect;
        };

        canvas.addEventListener('pointerdown', (e) => {
            isDragging = true;
            dragMoved = false;
            prevX = e.clientX;
            prevY = e.clientY;
            canvas.style.cursor = 'grabbing';
        });

        canvas.addEventListener('pointermove', (e) => {
            const rect = updatePointer(e);
            if (isDragging) {
                const dx = e.clientX - prevX;
                const dy = e.clientY - prevY;
                if (Math.abs(dx) + Math.abs(dy) > 4) dragMoved = true;
                targetCamAngleY -= dx * 0.008;
                targetCamPitch = Math.max(0.15, Math.min(1.15, targetCamPitch + dy * 0.006));
                prevX = e.clientX;
                prevY = e.clientY;
            }
            if (tooltip && hoveredIndex >= 0) {
                const node = nodeObjects[hoveredIndex].data;
                tooltip.style.left = `${Math.min(Math.max(e.clientX - rect.left + 14, 10), rect.width - 190)}px`;
                tooltip.style.top = `${Math.max(e.clientY - rect.top - 58, 8)}px`;
                tooltip.dataset.status = node.status || 'active';
            }
        });

        canvas.addEventListener('pointerleave', () => {
            isDragging = false;
            hoveredIndex = -1;
            pointer.set(-99, -99);
            if (tooltip) tooltip.hidden = true;
            canvas.style.cursor = 'grab';
        });

        window.addEventListener('pointerup', () => {
            if (isDragging && !dragMoved && hoveredIndex >= 0) {
                selectDomain(hoveredIndex, true);
            }
            isDragging = false;
            if (hoveredIndex < 0) canvas.style.cursor = 'grab';
        });

        toggleSpinBtn?.addEventListener('click', () => {
            autoSpin = !autoSpin;
            toggleSpinBtn.textContent = autoSpin ? '⏸ Pause orbit' : '▶ Resume orbit';
        });

        resetViewBtn?.addEventListener('click', () => {
            targetCamAngleY = 0;
            targetCamPitch = 0.44;
        });

        observeContainerResize(stage, camera, renderer);
        let visible = true;
        observeVisibility(stage, (v) => {
            visible = v;
        });

        const tempVec = new THREE.Vector3();
        const clock = new THREE.Clock();

        const animate = () => {
            if (visible && !document.hidden) {
                const dt = Math.min(clock.getDelta(), 0.05);
                const t = clock.elapsedTime;

                sunGroup.rotation.y += 0.008;
                solarRingA.rotation.z = t * 0.35;
                solarRingB.rotation.z = -t * 0.28;
                sunCore.scale.setScalar(1 + Math.sin(t * 2.4) * 0.03);
                asteroidBelt.rotation.y += autoSpin ? 0.0022 : 0;

                sonarWaves.forEach((sw) => {
                    const p = (t * 0.35 + sw.phase) % 1;
                    sw.mesh.scale.setScalar(1 + p * 3.5);
                    sw.mesh.material.opacity = (1 - p) * 0.42;
                });

                scenicPlanets.forEach((sp) => {
                    if (autoSpin) sp.angle += sp.speed * dt;
                    sp.group.position.x = Math.cos(sp.angle) * sp.r;
                    sp.group.position.z = Math.sin(sp.angle) * sp.r;
                    sp.sphere.rotation.y += 0.01;
                    if (sp.moonPivot) sp.moonPivot.rotation.y = t * 0.9;
                });

                const stageW = stage.clientWidth || 1;
                const stageH = stage.clientHeight || 1;

                // Update orbit positions + projected 3D labels
                nodeObjects.forEach((obj, idx) => {
                    if (autoSpin && idx !== hoveredIndex) {
                        obj.angle += obj.speed * dt;
                    }
                    obj.group.position.x = Math.cos(obj.angle) * obj.radius;
                    obj.group.position.z = Math.sin(obj.angle) * obj.radius;
                    obj.group.position.y = obj.baseY + Math.sin(t * 2.0 + idx) * 0.12;
                    obj.spacePlanet.sphere.rotation.y += 0.016;
                    if (obj.spacePlanet.moonPivot) obj.spacePlanet.moonPivot.rotation.y = t * 1.1 + idx;

                    if (obj.beam) {
                        const posAttr = obj.beam.geometry.attributes.position;
                        posAttr.setXYZ(1, obj.group.position.x, obj.group.position.y, obj.group.position.z);
                        posAttr.needsUpdate = true;
                    }
                    if (obj.pulseOrb) {
                        const u = (t * 0.65 + obj.pulsePhase) % 1;
                        obj.pulseOrb.position.copy(obj.group.position).multiplyScalar(u);
                    }

                    const isFocus = idx === hoveredIndex || idx === selectedIndex;
                    const targetScale = idx === hoveredIndex ? 1.38 : idx === selectedIndex ? 1.18 : 1;
                    obj.group.scale.lerp(new THREE.Vector3(targetScale, targetScale, targetScale), 0.16);
                    obj.mat.emissiveIntensity = isFocus ? 0.45 : 0.18;
                    obj.selRing.material.opacity = idx === selectedIndex ? 0.85 : idx === hoveredIndex ? 0.55 : 0;

                    const lbl = floatingLabels[idx];
                    if (lbl) {
                        tempVec.copy(obj.group.position);
                        tempVec.y += 0.56;
                        tempVec.project(camera);
                        if (tempVec.z < 1) {
                            const sx = (tempVec.x * 0.5 + 0.5) * stageW;
                            const sy = (-tempVec.y * 0.5 + 0.5) * stageH;
                            lbl.style.transform = `translate3d(${sx.toFixed(1)}px, ${sy.toFixed(1)}px, 0) translate(-50%, -100%)`;
                            lbl.style.opacity = '1';
                        } else {
                            lbl.style.opacity = '0';
                        }
                    }
                });

                // Raycast hover check
                if (!isDragging && pointer.x > -2) {
                    raycaster.setFromCamera(pointer, camera);
                    const hits = raycaster.intersectObjects(planetMeshes, false);
                    if (hits.length > 0) {
                        const hitIdx = hits[0].object.userData.nodeIndex;
                        if (hitIdx !== hoveredIndex) {
                            hoveredIndex = hitIdx;
                            const node = nodeObjects[hitIdx].data;
                            if (tooltip) {
                                tooltip.innerHTML = `<strong>${escapeHtml(node.name)}</strong><span>${escapeHtml(node.registrar)} · ${escapeHtml(node.expiry)}</span>`;
                                tooltip.hidden = false;
                            }
                        }
                        canvas.style.cursor = 'pointer';
                    } else {
                        hoveredIndex = -1;
                        if (tooltip) tooltip.hidden = true;
                        canvas.style.cursor = 'grab';
                    }
                }

                if (autoSpin && !isDragging) {
                    targetCamAngleY += 0.0014;
                }
                camAngleY += (targetCamAngleY - camAngleY) * 0.08;
                camPitch += (targetCamPitch - camPitch) * 0.08;

                const dist = 9.4;
                camera.position.x = Math.sin(camAngleY) * Math.cos(camPitch) * dist;
                camera.position.z = Math.cos(camAngleY) * Math.cos(camPitch) * dist;
                camera.position.y = Math.sin(camPitch) * dist;
                camera.lookAt(0, 0, 0);

                renderer.render(scene, camera);
            }
            requestAnimationFrame(animate);
        };
        animate();
    });
}

function escapeHtml(text) {
    return String(text ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}
