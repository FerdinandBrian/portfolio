import * as THREE from 'three';
import { RoomEnvironment } from 'three/addons/environments/RoomEnvironment.js';

/*
 * Permata emas interaktif di section About:
 * - Permata logam berlapis kilap (clearcoat) + garis tepi yang berdenyut
 * - Cahaya lembut di belakang permata
 * - Cincin orbit dari debu emas yang berkelip
 * - Drag untuk memutar (dengan inersia), hover membuatnya lebih bersinar
 */

const sparkleVertex = /* glsl */ `
    uniform float uTime;
    uniform float uPixelRatio;
    uniform float uBoost;
    attribute float aScale;
    attribute float aPhase;
    varying float vAlpha;

    void main() {
        vec4 mv = modelViewMatrix * vec4(position, 1.0);
        gl_Position = projectionMatrix * mv;
        gl_PointSize = aScale * uPixelRatio * (18.0 / -mv.z) * (1.0 + uBoost * 0.4);
        vAlpha = 0.35 + 0.65 * pow(0.5 + 0.5 * sin(uTime * 2.2 + aPhase * 6.2831), 3.0);
    }
`;

const sparkleFragment = /* glsl */ `
    uniform vec3 uColor;
    uniform float uBoost;
    varying float vAlpha;

    void main() {
        float d = length(gl_PointCoord - 0.5);
        float a = pow(smoothstep(0.5, 0.0, d), 2.0);
        gl_FragColor = vec4(uColor, a * vAlpha * (0.75 + uBoost * 0.5));
        #include <colorspace_fragment>
    }
`;

// Tekstur cahaya bulat (dibuat dari canvas, tanpa file gambar)
function makeGlowTexture() {
    const c = document.createElement('canvas');
    c.width = c.height = 128;
    const ctx = c.getContext('2d');
    const g = ctx.createRadialGradient(64, 64, 0, 64, 64, 64);
    g.addColorStop(0, 'rgba(232, 205, 146, 0.9)');
    g.addColorStop(0.35, 'rgba(201, 163, 92, 0.35)');
    g.addColorStop(1, 'rgba(201, 163, 92, 0)');
    ctx.fillStyle = g;
    ctx.fillRect(0, 0, 128, 128);
    const tex = new THREE.CanvasTexture(c);
    tex.colorSpace = THREE.SRGBColorSpace;
    return tex;
}

export function initGem(canvas) {
    // ---------- Setup ----------
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true });
    const pixelRatio = Math.min(window.devicePixelRatio, 2);
    renderer.setPixelRatio(pixelRatio);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(40, 1, 0.1, 50);
    camera.position.z = 7.5;

    const pmrem = new THREE.PMREMGenerator(renderer);
    scene.environment = pmrem.fromScene(new RoomEnvironment(), 0.04).texture;

    // ---------- Cahaya lembut di belakang ----------
    const glow = new THREE.Sprite(
        new THREE.SpriteMaterial({
            map: makeGlowTexture(),
            blending: THREE.AdditiveBlending,
            depthWrite: false,
            transparent: true,
            opacity: 0.55,
        })
    );
    glow.scale.setScalar(5.2);
    glow.position.z = -1.5;
    scene.add(glow);

    // ---------- Permata ----------
    const group = new THREE.Group();
    scene.add(group);

    const gemGeo = new THREE.IcosahedronGeometry(1.4, 0);
    const gem = new THREE.Mesh(
        gemGeo,
        new THREE.MeshPhysicalMaterial({
            color: 0xc9a35c,
            metalness: 1,
            roughness: 0.22,
            clearcoat: 1,
            clearcoatRoughness: 0.08,
            flatShading: true,
        })
    );
    group.add(gem);

    const edgeMaterial = new THREE.LineBasicMaterial({ color: 0xf3e2b8, transparent: true, opacity: 0.6 });
    const edges = new THREE.LineSegments(new THREE.EdgesGeometry(gemGeo), edgeMaterial);
    edges.scale.setScalar(1.003);
    group.add(edges);

    // ---------- Cincin orbit: garis tipis + debu emas ----------
    const orbitGroup = new THREE.Group();
    orbitGroup.rotation.x = Math.PI / 2.4;
    scene.add(orbitGroup);

    orbitGroup.add(
        new THREE.Mesh(
            new THREE.TorusGeometry(2.1, 0.006, 8, 200),
            new THREE.MeshBasicMaterial({ color: 0xc9a35c, transparent: true, opacity: 0.35 })
        )
    );

    const count = 520;
    const positions = new Float32Array(count * 3);
    const scales = new Float32Array(count);
    const phases = new Float32Array(count);
    for (let i = 0; i < count; i++) {
        const angle = Math.random() * Math.PI * 2;
        const r = 2.1 + (Math.random() - 0.5) * 0.35 * Math.random();
        positions.set([Math.cos(angle) * r, Math.sin(angle) * r, (Math.random() - 0.5) * 0.08], i * 3);
        scales[i] = 0.4 + Math.pow(Math.random(), 4) * 2.2;
        phases[i] = Math.random();
    }
    const sparkleGeo = new THREE.BufferGeometry();
    sparkleGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    sparkleGeo.setAttribute('aScale', new THREE.BufferAttribute(scales, 1));
    sparkleGeo.setAttribute('aPhase', new THREE.BufferAttribute(phases, 1));

    const sparkleMaterial = new THREE.ShaderMaterial({
        vertexShader: sparkleVertex,
        fragmentShader: sparkleFragment,
        transparent: true,
        depthWrite: false,
        blending: THREE.AdditiveBlending,
        uniforms: {
            uTime: { value: 0 },
            uPixelRatio: { value: pixelRatio },
            uBoost: { value: 0 },
            uColor: { value: new THREE.Color('#e8cd92') },
        },
    });
    const sparkles = new THREE.Points(sparkleGeo, sparkleMaterial);
    orbitGroup.add(sparkles);

    // Cahaya hangat dari kanan atas
    const light = new THREE.DirectionalLight(0xffe2a8, 2);
    light.position.set(3, 4, 5);
    scene.add(light);

    // ---------- Interaksi: drag & hover ----------
    let dragging = false;
    let hovering = false;
    let boost = 0;
    let lastX = 0;
    let lastY = 0;
    const velocity = { x: 0, y: 0 };

    canvas.addEventListener('pointerenter', () => (hovering = true));
    canvas.addEventListener('pointerleave', () => (hovering = false));

    canvas.addEventListener('pointerdown', (e) => {
        dragging = true;
        lastX = e.clientX;
        lastY = e.clientY;
        canvas.setPointerCapture(e.pointerId);
        document.getElementById('gem-hint')?.classList.add('opacity-0');
    });

    canvas.addEventListener('pointermove', (e) => {
        if (!dragging) return;
        velocity.y = (e.clientX - lastX) * 0.01;
        velocity.x = (e.clientY - lastY) * 0.01;
        lastX = e.clientX;
        lastY = e.clientY;
    });

    const stopDrag = () => (dragging = false);
    canvas.addEventListener('pointerup', stopDrag);
    canvas.addEventListener('pointercancel', stopDrag);

    // ---------- Ukuran ----------
    const resize = () => {
        const size = canvas.clientWidth;
        renderer.setSize(size, size, false);
        camera.aspect = 1;
        camera.updateProjectionMatrix();
    };
    window.addEventListener('resize', resize);
    resize();

    // ---------- Hanya render saat terlihat ----------
    let visible = false;
    new IntersectionObserver(([entry]) => (visible = entry.isIntersecting)).observe(canvas);

    // ---------- Animation loop ----------
    const timer = new THREE.Timer();

    renderer.setAnimationLoop((now) => {
        timer.update(now);
        if (!visible) return;
        const t = timer.getElapsed();

        // Hover/drag membuat permata lebih bersinar (transisi halus)
        boost += ((hovering || dragging ? 1 : 0) - boost) * 0.08;

        group.rotation.x += velocity.x;
        group.rotation.y += velocity.y;
        if (!dragging) {
            velocity.x *= 0.95;
            velocity.y *= 0.95;
            velocity.y += (0.004 + boost * 0.004 - velocity.y) * 0.02;
        }

        group.position.y = Math.sin(t * 1.2) * 0.08;
        orbitGroup.rotation.z = t * 0.18;
        edgeMaterial.opacity = 0.45 + 0.25 * Math.sin(t * 1.5) + boost * 0.3;
        glow.material.opacity = 0.45 + boost * 0.35 + Math.sin(t * 1.2) * 0.05;
        glow.scale.setScalar(5.2 + boost * 0.6);
        renderer.toneMappingExposure = 1.1 + boost * 0.25;

        sparkleMaterial.uniforms.uTime.value = t;
        sparkleMaterial.uniforms.uBoost.value = boost;

        renderer.render(scene, camera);
    });
}
