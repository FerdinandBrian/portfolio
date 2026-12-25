import * as THREE from 'three';

/*
 * Background 3D seluruh halaman:
 * 1. Debu emas yang berkelip dan melayang (shader custom)
 * 2. Galaksi spiral emas di ujung jalur scroll
 * 3. Cincin emas bercahaya di sisi kiri-kanan
 * Semua cahaya dibuat langsung di shader (tanpa post-processing),
 * jadi tetap ringan di laptop maupun HP.
 */

const INK = 0x0a0a0b;

// ---------- Shader partikel bersinar ----------
const glowVertex = /* glsl */ `
    uniform float uTime;
    uniform float uPixelRatio;
    uniform float uSize;
    uniform float uFar;
    attribute float aScale;
    attribute float aPhase;
    attribute float aMix;
    varying float vAlpha;
    varying float vMix;

    void main() {
        vec3 p = position;
        // Melayang pelan, tiap partikel punya ritme sendiri
        p.x += cos(uTime * 0.20 + aPhase * 1.3) * 0.12;
        p.y += sin(uTime * 0.25 + aPhase) * 0.15;

        vec4 mv = modelViewMatrix * vec4(p, 1.0);
        gl_Position = projectionMatrix * mv;

        float depth = -mv.z;
        gl_PointSize = uSize * aScale * uPixelRatio * (8.0 / max(depth, 0.1));

        // Berkelip + memudar kalau terlalu jauh / terlalu dekat kamera
        float twinkle = 0.65 + 0.35 * sin(uTime * 1.6 + aPhase * 6.2831);
        float fog = smoothstep(uFar, 6.0, depth) * smoothstep(0.3, 2.5, depth);
        vAlpha = twinkle * fog;
        vMix = aMix;
    }
`;

const glowFragment = /* glsl */ `
    uniform vec3 uGold;
    uniform vec3 uCream;
    uniform float uOpacity;
    varying float vAlpha;
    varying float vMix;

    void main() {
        // Titik bulat dengan pinggiran lembut (bukan kotak)
        float d = length(gl_PointCoord - 0.5);
        float core = pow(smoothstep(0.5, 0.0, d), 6.0);   // inti terang
        float halo = pow(smoothstep(0.5, 0.0, d), 1.6) * 0.35; // pendar lembut
        gl_FragColor = vec4(mix(uGold, uCream, vMix), (core + halo) * vAlpha * uOpacity);
        #include <colorspace_fragment>
    }
`;

function makeGlowMaterial({ size, opacity = 1, far = 45 }) {
    return new THREE.ShaderMaterial({
        vertexShader: glowVertex,
        fragmentShader: glowFragment,
        transparent: true,
        depthWrite: false,
        blending: THREE.AdditiveBlending,
        uniforms: {
            uTime: { value: 0 },
            uPixelRatio: { value: 1 },
            uSize: { value: size },
            uFar: { value: far },
            uOpacity: { value: opacity },
            uGold: { value: new THREE.Color('#c9a35c') },
            uCream: { value: new THREE.Color('#f3e2b8') },
        },
    });
}

function makePoints(count, place, material) {
    const positions = new Float32Array(count * 3);
    const scales = new Float32Array(count);
    const phases = new Float32Array(count);
    const mixes = new Float32Array(count);
    const v = new THREE.Vector3();

    for (let i = 0; i < count; i++) {
        const extra = place(i, v);
        positions.set([v.x, v.y, v.z], i * 3);
        scales[i] = extra.scale;
        phases[i] = Math.random() * Math.PI * 2;
        mixes[i] = extra.mix;
    }

    const geo = new THREE.BufferGeometry();
    geo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geo.setAttribute('aScale', new THREE.BufferAttribute(scales, 1));
    geo.setAttribute('aPhase', new THREE.BufferAttribute(phases, 1));
    geo.setAttribute('aMix', new THREE.BufferAttribute(mixes, 1));
    return new THREE.Points(geo, material);
}

export function initBackground(canvas) {
    const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const isMobile = window.innerWidth < 768;

    // ---------- Setup ----------
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: false, powerPreference: 'high-performance' });
    const pixelRatio = Math.min(window.devicePixelRatio, isMobile ? 1.5 : 1.75);
    renderer.setPixelRatio(pixelRatio);
    renderer.setClearColor(INK, 1);

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(60, 1, 0.1, 120);
    camera.position.z = 8;

    // ---------- 1. Debu emas ----------
    const dustMaterial = makeGlowMaterial({ size: 1.4, opacity: 1.0 });
    const dust = makePoints(
        isMobile ? 1200 : 2600,
        (i, v) => {
            v.set((Math.random() - 0.5) * 34, (Math.random() - 0.5) * 22, 6 - Math.random() * 62);
            return { scale: 0.6 + Math.pow(Math.random(), 3) * 3.0, mix: Math.random() * 0.6 };
        },
        dustMaterial
    );
    scene.add(dust);

    // ---------- 2. Galaksi spiral emas (ujung jalur scroll) ----------
    const galaxyMaterial = makeGlowMaterial({ size: 1.6, opacity: 1.0, far: 42 }); // baru terlihat saat didekati
    const arms = 3;
    const galaxy = makePoints(
        isMobile ? 2500 : 6000,
        (i, v) => {
            const r = Math.pow(Math.random(), 1.6) * 9;
            const arm = (i % arms) * ((Math.PI * 2) / arms);
            const spin = r * 0.75;
            const spread = (1 - r / 9) * 0.9 + 0.15;
            const jitter = () => (Math.random() - 0.5) * spread * Math.random();
            v.set(Math.cos(arm + spin) * r + jitter(), jitter() * 0.6, Math.sin(arm + spin) * r + jitter());
            return { scale: 0.5 + Math.random() * 1.2, mix: 1 - r / 9 }; // tengah lebih terang (krem)
        },
        galaxyMaterial
    );
    galaxy.position.set(0, -1.5, -46);
    galaxy.rotation.x = 1.05;
    scene.add(galaxy);

    // ---------- 3. Cincin emas di sisi kiri-kanan ----------
    // Tiap cincin = garis inti tipis + "halo" tebal transparan supaya terlihat berpendar
    // Cincin hanya muncul saat kamera mendekat, jadi tidak menumpuk di belakang teks
    const rings = [];
    for (let i = 0; i < 5; i++) {
        const radius = 2.4 + (i % 2) * 0.8;
        const ring = new THREE.Group();
        const core = new THREE.MeshBasicMaterial({
            color: 0xe8cd92, transparent: true, opacity: 0, blending: THREE.AdditiveBlending, depthWrite: false,
        });
        const halo = new THREE.MeshBasicMaterial({
            color: 0xc9a35c, transparent: true, opacity: 0, blending: THREE.AdditiveBlending, depthWrite: false,
        });
        ring.add(new THREE.Mesh(new THREE.TorusGeometry(radius, 0.012, 8, 200), core));
        ring.add(new THREE.Mesh(new THREE.TorusGeometry(radius, 0.09, 8, 200), halo));
        ring.userData = { core, halo };
        ring.position.set(i % 2 ? 11 : -11, ((i % 3) - 1) * 2, -10 - i * 6);
        ring.rotation.set(Math.random() * Math.PI, Math.random() * Math.PI, 0);
        scene.add(ring);
        rings.push(ring);
    }

    const materials = [dustMaterial, galaxyMaterial];
    materials.forEach((m) => (m.uniforms.uPixelRatio.value = pixelRatio));

    // ---------- Input: mouse & scroll ----------
    const mouse = { x: 0, y: 0 };
    window.addEventListener('pointermove', (e) => {
        mouse.x = (e.clientX / window.innerWidth) * 2 - 1;
        mouse.y = (e.clientY / window.innerHeight) * 2 - 1;
    });

    const scrollProgress = () => {
        const max = document.documentElement.scrollHeight - window.innerHeight;
        return max > 0 ? Math.min(window.scrollY / max, 1) : 0;
    };

    // ---------- Ukuran layar ----------
    const resize = () => {
        const w = window.innerWidth;
        const h = window.innerHeight;
        renderer.setSize(w, h, false);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    };
    window.addEventListener('resize', resize);
    resize();

    // ---------- Animation loop ----------
    const timer = new THREE.Timer();
    let time = 0;

    renderer.setAnimationLoop((now) => {
        timer.update(now);
        const delta = Math.min(timer.getDelta(), 0.05);
        if (!reduceMotion) time += delta;

        materials.forEach((m) => (m.uniforms.uTime.value = time));

        dust.rotation.y = time * 0.006;
        galaxy.rotation.z = time * 0.04;
        rings.forEach((ring, i) => {
            ring.rotation.z += (i % 2 ? 1 : -1) * delta * 0.12;
            const d = camera.position.z - ring.position.z; // jarak kamera ke cincin
            const fade = THREE.MathUtils.smoothstep(d, 1, 5) * (1 - THREE.MathUtils.smoothstep(d, 10, 16));
            ring.userData.core.opacity = 0.5 * fade;
            ring.userData.halo.opacity = 0.07 * fade;
        });

        // Scroll: kamera maju ke dalam, menuju galaksi di ujung halaman
        const p = scrollProgress();
        const targetZ = 8 - p * 38;
        camera.position.z += (targetZ - camera.position.z) * 0.06;
        camera.rotation.z += (p * 0.25 - camera.rotation.z) * 0.05;

        // Mouse: parallax halus
        camera.position.x += (mouse.x * 0.7 - camera.position.x) * 0.04;
        camera.position.y += (-mouse.y * 0.45 - camera.position.y) * 0.04;

        renderer.render(scene, camera);
    });
}
