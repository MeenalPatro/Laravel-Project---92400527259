import * as THREE from 'three';

export function prefersReducedMotion() {
    return window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
}

export function isWebGLAvailable() {
    try {
        const canvas = document.createElement('canvas');
        return !!(
            window.WebGLRenderingContext &&
            (canvas.getContext('webgl2') || canvas.getContext('webgl') || canvas.getContext('experimental-webgl'))
        );
    } catch {
        return false;
    }
}

export function createRenderer(container, { alpha = true, antialias = true } = {}) {
    if (!container || !isWebGLAvailable()) return null;

    let renderer;
    try {
        renderer = new THREE.WebGLRenderer({
            alpha,
            antialias,
            powerPreference: 'high-performance',
        });
    } catch {
        return null;
    }

    renderer.setPixelRatio(Math.min(window.devicePixelRatio || 1, 2));
    renderer.outputColorSpace = THREE.SRGBColorSpace;
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.08;

    const width = Math.max(container.clientWidth || 300, 1);
    const height = Math.max(container.clientHeight || 220, 1);
    renderer.setSize(width, height, false);
    renderer.domElement.style.width = '100%';
    renderer.domElement.style.height = '100%';
    renderer.domElement.style.display = 'block';

    return renderer;
}

export function createSoftLighting(scene) {
    const hemi = new THREE.HemisphereLight(0xfff9f4, 0xd8c8ea, 1.35);
    scene.add(hemi);

    const key = new THREE.DirectionalLight(0xffffff, 1.45);
    key.position.set(5, 7, 6);
    scene.add(key);

    const fill = new THREE.DirectionalLight(0xf6c9df, 0.9);
    fill.position.set(-6, -2, 4);
    scene.add(fill);

    const rim = new THREE.PointLight(0xbbe4ff, 1.2, 24);
    rim.position.set(0, 4, -5);
    scene.add(rim);

    return { hemi, key, fill, rim };
}

export function createFlowerMesh(petalColor = 0xf2b5cf, centerColor = 0xffe28a, scale = 1) {
    const group = new THREE.Group();
    const petalGeo = new THREE.SphereGeometry(0.24, 16, 14);
    petalGeo.scale(1, 0.48, 1.45);

    const petalMat = new THREE.MeshStandardMaterial({
        color: petalColor,
        roughness: 0.32,
        metalness: 0.08,
        emissive: petalColor,
        emissiveIntensity: 0.14,
    });

    const petalCount = 5;
    for (let i = 0; i < petalCount; i++) {
        const angle = (i / petalCount) * Math.PI * 2;
        const petal = new THREE.Mesh(petalGeo, petalMat);
        petal.position.set(Math.cos(angle) * 0.25, 0, Math.sin(angle) * 0.25);
        petal.rotation.y = -angle + Math.PI / 2;
        petal.rotation.x = 0.18;
        group.add(petal);
    }

    const centerGeo = new THREE.SphereGeometry(0.17, 16, 16);
    const centerMat = new THREE.MeshStandardMaterial({
        color: centerColor,
        roughness: 0.25,
        metalness: 0.12,
        emissive: centerColor,
        emissiveIntensity: 0.22,
    });
    const center = new THREE.Mesh(centerGeo, centerMat);
    center.position.y = 0.05;
    group.add(center);

    group.scale.setScalar(scale);
    return group;
}

export function createCrystalStarMesh(color = 0xdcb8f2, scale = 1) {
    const group = new THREE.Group();
    const geo = new THREE.OctahedronGeometry(0.26, 0);
    const mat = new THREE.MeshStandardMaterial({
        color,
        roughness: 0.15,
        metalness: 0.35,
        emissive: color,
        emissiveIntensity: 0.28,
        flatShading: true,
    });
    const core = new THREE.Mesh(geo, mat);
    core.scale.set(0.85, 1.35, 0.85);
    group.add(core);

    const ringGeo = new THREE.TorusGeometry(0.32, 0.025, 10, 28);
    const ringMat = new THREE.MeshStandardMaterial({
        color: 0xffffff,
        roughness: 0.2,
        metalness: 0.4,
        transparent: true,
        opacity: 0.72,
    });
    const ring = new THREE.Mesh(ringGeo, ringMat);
    ring.rotation.x = Math.PI / 2.4;
    group.add(ring);

    group.scale.setScalar(scale);
    return group;
}

export function createCloudMesh(scale = 1) {
    const group = new THREE.Group();
    const mat = new THREE.MeshStandardMaterial({
        color: 0xffffff,
        roughness: 0.55,
        metalness: 0.02,
        emissive: 0xf7eefc,
        emissiveIntensity: 0.2,
        transparent: true,
        opacity: 0.94,
    });

    const puffs = [
        [0, 0.05, 0, 0.34],
        [-0.32, -0.04, 0.03, 0.25],
        [0.33, -0.03, -0.02, 0.27],
        [0.12, 0.14, 0.08, 0.22],
    ];
    puffs.forEach(([x, y, z, r]) => {
        const puff = new THREE.Mesh(new THREE.SphereGeometry(r, 16, 14), mat);
        puff.position.set(x, y, z);
        group.add(puff);
    });

    group.scale.setScalar(scale);
    return group;
}

export function observeContainerResize(container, camera, renderer, onResize) {
    if (!container || !renderer) return () => {};
    const handle = () => {
        const width = Math.max(container.clientWidth, 1);
        const height = Math.max(container.clientHeight, 1);
        if (camera && camera.isPerspectiveCamera) {
            camera.aspect = width / height;
            camera.updateProjectionMatrix();
        }
        renderer.setSize(width, height, false);
        if (onResize) onResize(width, height);
    };

    if ('ResizeObserver' in window) {
        let raf = 0;
        const ro = new ResizeObserver(() => {
            if (raf) cancelAnimationFrame(raf);
            raf = requestAnimationFrame(handle);
        });
        ro.observe(container);
        return () => {
            if (raf) cancelAnimationFrame(raf);
            ro.disconnect();
        };
    }
    window.addEventListener('resize', handle, { passive: true });
    return () => window.removeEventListener('resize', handle);
}

const textureLoader = new THREE.TextureLoader();
const textureCache = new Map();

function getTexturesBaseUrl() {
    const meta = document.querySelector('meta[name="db-textures-url"]');
    return (meta?.content || '/images/textures').replace(/\/$/, '');
}

function loadCachedTexture(filename, isColor = false) {
    const key = `${filename}:${isColor}`;
    if (textureCache.has(key)) return textureCache.get(key);
    const tex = textureLoader.load(`${getTexturesBaseUrl()}/${filename}`);
    if (isColor) {
        tex.colorSpace = THREE.SRGBColorSpace;
    }
    tex.anisotropy = 8;
    textureCache.set(key, tex);
    return tex;
}

export function createRealEarthMesh({ radius = 1.55, showClouds = true, showAtmosphere = true } = {}) {
    const group = new THREE.Group();
    group.rotation.z = THREE.MathUtils.degToRad(14);

    const earthMap = loadCachedTexture('earth_atmos_2048.jpg', true);
    const normalMap = loadCachedTexture('earth_normal_2048.jpg', false);
    const specularMap = loadCachedTexture('earth_specular_2048.jpg', false);

    const earthMat = new THREE.MeshPhongMaterial({
        map: earthMap,
        normalMap,
        normalScale: new THREE.Vector2(0.85, 0.85),
        specularMap,
        specular: new THREE.Color(0x7cb9f2),
        shininess: 22,
        emissive: new THREE.Color(0x0b1a2e),
        emissiveIntensity: 0.14,
    });

    const earth = new THREE.Mesh(new THREE.SphereGeometry(radius, 64, 64), earthMat);
    // Start oriented towards Africa/Europe/Asia/India region nicely
    earth.rotation.y = -1.35;
    group.add(earth);

    let clouds = null;
    if (showClouds) {
        const cloudsMap = loadCachedTexture('earth_clouds_1024.png', true);
        const cloudsMat = new THREE.MeshStandardMaterial({
            map: cloudsMap,
            transparent: true,
            opacity: 0.72,
            roughness: 0.9,
            depthWrite: false,
        });
        clouds = new THREE.Mesh(new THREE.SphereGeometry(radius * 1.018, 48, 48), cloudsMat);
        group.add(clouds);
    }

    if (showAtmosphere) {
        const atmosMat = new THREE.ShaderMaterial({
            uniforms: {
                glowColor: { value: new THREE.Color(0x88ccff) },
            },
            vertexShader: `
                varying vec3 vNormal;
                void main() {
                    vNormal = normalize(normalMatrix * normal);
                    gl_Position = projectionMatrix * modelViewMatrix * vec4(position, 1.0);
                }
            `,
            fragmentShader: `
                uniform vec3 glowColor;
                varying vec3 vNormal;
                void main() {
                    float intensity = pow(0.68 - dot(vNormal, vec3(0.0, 0.0, 1.0)), 3.0);
                    gl_FragColor = vec4(glowColor, 1.0) * intensity * 0.95;
                }
            `,
            side: THREE.BackSide,
            blending: THREE.AdditiveBlending,
            transparent: true,
            depthWrite: false,
        });
        const atmosphere = new THREE.Mesh(new THREE.SphereGeometry(radius * 1.14, 48, 48), atmosMat);
        group.add(atmosphere);
    }

    return { group, earth, clouds };
}

function createGlowDotTexture() {
    const canvas = document.createElement('canvas');
    canvas.width = 64;
    canvas.height = 64;
    const ctx = canvas.getContext('2d');
    const grad = ctx.createRadialGradient(32, 32, 0, 32, 32, 32);
    grad.addColorStop(0, 'rgba(255,255,255,1)');
    grad.addColorStop(0.28, 'rgba(255,255,255,0.85)');
    grad.addColorStop(0.65, 'rgba(255,255,255,0.22)');
    grad.addColorStop(1, 'rgba(255,255,255,0)');
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 64, 64);
    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

function createPlanetTexture(baseHex, bandHex, spotHex) {
    const canvas = document.createElement('canvas');
    canvas.width = 512;
    canvas.height = 256;
    const ctx = canvas.getContext('2d');

    const grad = ctx.createLinearGradient(0, 0, 0, 256);
    grad.addColorStop(0, baseHex);
    grad.addColorStop(0.32, bandHex);
    grad.addColorStop(0.55, baseHex);
    grad.addColorStop(0.78, bandHex);
    grad.addColorStop(1, baseHex);
    ctx.fillStyle = grad;
    ctx.fillRect(0, 0, 512, 256);

    // Organic gas bands / craters
    for (let i = 0; i < 18; i++) {
        ctx.fillStyle = i % 2 === 0 ? `${bandHex}55` : `${spotHex}44`;
        const y = Math.random() * 256;
        const h = 4 + Math.random() * 14;
        ctx.fillRect(0, y, 512, h);
    }
    for (let i = 0; i < 22; i++) {
        ctx.beginPath();
        ctx.arc(Math.random() * 512, Math.random() * 256, 4 + Math.random() * 16, 0, Math.PI * 2);
        ctx.fillStyle = `${spotHex}48`;
        ctx.fill();
    }

    const tex = new THREE.CanvasTexture(canvas);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

export function createSpacePlanetMesh({
    radius = 0.55,
    baseHex = '#ff8b7b',
    bandHex = '#d95c68',
    spotHex = '#ffd2b8',
    glowHex = 0xff9a8b,
    hasRings = false,
    ringHex = 0xf8d9a0,
    hasMoon = false,
} = {}) {
    const group = new THREE.Group();
    const tex = createPlanetTexture(baseHex, bandHex, spotHex);
    const mat = new THREE.MeshStandardMaterial({
        map: tex,
        roughness: 0.45,
        metalness: 0.08,
        emissive: glowHex,
        emissiveIntensity: 0.14,
    });
    const sphere = new THREE.Mesh(new THREE.SphereGeometry(radius, 36, 36), mat);
    group.add(sphere);

    // Atmospheric rim shell
    const rim = new THREE.Mesh(
        new THREE.SphereGeometry(radius * 1.12, 28, 28),
        new THREE.MeshBasicMaterial({
            color: glowHex,
            transparent: true,
            opacity: 0.18,
            side: THREE.BackSide,
            blending: THREE.AdditiveBlending,
        })
    );
    group.add(rim);

    if (hasRings) {
        const ringA = new THREE.Mesh(
            new THREE.RingGeometry(radius * 1.42, radius * 1.95, 64),
            new THREE.MeshBasicMaterial({
                color: ringHex,
                side: THREE.DoubleSide,
                transparent: true,
                opacity: 0.68,
            })
        );
        ringA.rotation.x = Math.PI / 2.4;
        ringA.rotation.y = 0.25;
        group.add(ringA);

        const ringB = new THREE.Mesh(
            new THREE.RingGeometry(radius * 2.04, radius * 2.24, 64),
            new THREE.MeshBasicMaterial({
                color: 0xffffff,
                side: THREE.DoubleSide,
                transparent: true,
                opacity: 0.35,
            })
        );
        ringB.rotation.x = Math.PI / 2.4;
        ringB.rotation.y = 0.25;
        group.add(ringB);
    }

    let moonPivot = null;
    if (hasMoon) {
        moonPivot = new THREE.Group();
        const moon = new THREE.Mesh(
            new THREE.SphereGeometry(radius * 0.22, 18, 18),
            new THREE.MeshStandardMaterial({ color: 0xe6e4f2, roughness: 0.6 })
        );
        moon.position.set(radius * 1.9, radius * 0.25, 0);
        moonPivot.add(moon);
        group.add(moonPivot);
    }

    return { group, sphere, moonPivot };
}

export function createTwinklingStarfield({ count = 650, spreadX = 32, spreadY = 20, spreadZ = 18, size = 0.22 } = {}) {
    const positions = new Float32Array(count * 3);
    const colors = new Float32Array(count * 3);
    const starPalette = [
        new THREE.Color(0xffffff),
        new THREE.Color(0x9be8ff),
        new THREE.Color(0xffb8e0),
        new THREE.Color(0xffe799),
        new THREE.Color(0xcfb5ff),
        new THREE.Color(0x96f5cb),
    ];

    for (let i = 0; i < count; i++) {
        positions[i * 3] = (Math.random() - 0.5) * spreadX;
        positions[i * 3 + 1] = (Math.random() - 0.5) * spreadY;
        positions[i * 3 + 2] = -Math.random() * spreadZ - 1;

        const c = starPalette[i % starPalette.length];
        colors[i * 3] = c.r;
        colors[i * 3 + 1] = c.g;
        colors[i * 3 + 2] = c.b;
    }

    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geo.setAttribute('color', new THREE.BufferAttribute(colors, 3));

    const mat = new THREE.PointsMaterial({
        size,
        map: createGlowDotTexture(),
        vertexColors: true,
        transparent: true,
        opacity: 0.92,
        blending: THREE.AdditiveBlending,
        depthWrite: false,
    });

    return new THREE.Points(geo, mat);
}

export function observeVisibility(element, callback) {
    if (!('IntersectionObserver' in window)) {
        callback(true);
        return () => {};
    }
    const io = new IntersectionObserver(
        (entries) => {
            entries.forEach((entry) => callback(entry.isIntersecting));
        },
        { threshold: 0.02 }
    );
    io.observe(element);
    return () => io.disconnect();
}
