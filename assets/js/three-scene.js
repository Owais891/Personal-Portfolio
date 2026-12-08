/* =====================================================================
   three-scene.js  — Three.js 3D scenes for the portfolio
   Loaded as an ES module (see importmap in header.php).

   Two independent, optimised scenes:
     1. #bg-particles  -> full-screen ambient particle field + floating
                          wireframe shapes (background, behind everything).
     2. #hero-three    -> central interactive 3D object in the hero,
                          reacts to mouse movement (parallax).

   Respects prefers-reduced-motion: renders a single static frame and
   does not run the animation loop.
   ===================================================================== */

import * as THREE from 'three';

const REDUCED_MOTION = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

/* Mouse position normalised to [-1, 1], smoothed */
const mouse = { x: 0, y: 0, tx: 0, ty: 0 };
window.addEventListener('mousemove', (e) => {
    mouse.tx = (e.clientX / window.innerWidth) * 2 - 1;
    mouse.ty = (e.clientY / window.innerHeight) * 2 - 1;
}, { passive: true });

/* Touch parallax (mobile) */
window.addEventListener('touchmove', (e) => {
    if (!e.touches[0]) return;
    mouse.tx = (e.touches[0].clientX / window.innerWidth) * 2 - 1;
    mouse.ty = (e.touches[0].clientY / window.innerHeight) * 2 - 1;
}, { passive: true });

/* =====================================================================
   1. BACKGROUND SCENE — particles + floating shapes
   ===================================================================== */
function initBackground() {
    const canvas = document.getElementById('bg-particles');
    if (!canvas) return;

    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true, powerPreference: 'high-performance' });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.5));
    renderer.setSize(window.innerWidth, window.innerHeight);

    const scene = new THREE.Scene();
    scene.fog = new THREE.FogExp2(0x05060d, 0.045);

    const camera = new THREE.PerspectiveCamera(60, window.innerWidth / window.innerHeight, 0.1, 100);
    camera.position.z = 14;

    /* ---- Particle field (points) ---- */
    const COUNT = window.innerWidth < 768 ? 900 : 1800;
    const positions = new Float32Array(COUNT * 3);
    const colors    = new Float32Array(COUNT * 3);
    const cA = new THREE.Color(0x4f8cff);
    const cB = new THREE.Color(0x9b5cff);
    const cC = new THREE.Color(0x29e3ff);

    for (let i = 0; i < COUNT; i++) {
        const i3 = i * 3;
        // Spread in a spherical-ish volume
        const r = 6 + Math.random() * 16;
        const theta = Math.random() * Math.PI * 2;
        const phi = Math.acos(2 * Math.random() - 1);
        positions[i3]     = r * Math.sin(phi) * Math.cos(theta);
        positions[i3 + 1] = r * Math.sin(phi) * Math.sin(theta);
        positions[i3 + 2] = r * Math.cos(phi);

        const t = Math.random();
        const col = t < 0.4 ? cA : (t < 0.8 ? cB : cC);
        colors[i3] = col.r; colors[i3 + 1] = col.g; colors[i3 + 2] = col.b;
    }

    const pGeo = new THREE.BufferGeometry();
    pGeo.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    pGeo.setAttribute('color', new THREE.BufferAttribute(colors, 3));

    // Soft round particle via canvas texture
    const tex = (() => {
        const c = document.createElement('canvas');
        c.width = c.height = 64;
        const ctx = c.getContext('2d');
        const g = ctx.createRadialGradient(32, 32, 0, 32, 32, 32);
        g.addColorStop(0, 'rgba(255,255,255,1)');
        g.addColorStop(0.4, 'rgba(255,255,255,0.5)');
        g.addColorStop(1, 'rgba(255,255,255,0)');
        ctx.fillStyle = g;
        ctx.fillRect(0, 0, 64, 64);
        return new THREE.CanvasTexture(c);
    })();

    const pMat = new THREE.PointsMaterial({
        size: 0.16, vertexColors: true, map: tex, transparent: true,
        opacity: 0.9, depthWrite: false, blending: THREE.AdditiveBlending, sizeAttenuation: true
    });
    const points = new THREE.Points(pGeo, pMat);
    scene.add(points);

    /* ---- Floating wireframe shapes ---- */
    const shapes = [];
    const shapeMakers = [
        () => new THREE.IcosahedronGeometry(1, 0),
        () => new THREE.OctahedronGeometry(1, 0),
        () => new THREE.TetrahedronGeometry(1.2, 0),
        () => new THREE.TorusGeometry(0.9, 0.28, 8, 20),
    ];
    const shapeCount = window.innerWidth < 768 ? 4 : 7;
    for (let i = 0; i < shapeCount; i++) {
        const geo = shapeMakers[i % shapeMakers.length]();
        const mat = new THREE.MeshBasicMaterial({
            color: i % 2 ? 0x4f8cff : 0x9b5cff, wireframe: true,
            transparent: true, opacity: 0.35
        });
        const mesh = new THREE.Mesh(geo, mat);
        mesh.position.set(
            (Math.random() - 0.5) * 22,
            (Math.random() - 0.5) * 14,
            (Math.random() - 0.5) * 14 - 4
        );
        const s = 0.6 + Math.random() * 0.9;
        mesh.scale.setScalar(s);
        mesh.userData = {
            rx: (Math.random() - 0.5) * 0.4,
            ry: (Math.random() - 0.5) * 0.4,
            floatPhase: Math.random() * Math.PI * 2,
            floatSpeed: 0.4 + Math.random() * 0.5,
            baseY: mesh.position.y,
        };
        scene.add(mesh);
        shapes.push(mesh);
    }

    /* ---- Resize ---- */
    function onResize() {
        const w = window.innerWidth, h = window.innerHeight;
        renderer.setSize(w, h);
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }
    window.addEventListener('resize', onResize);

    /* ---- Animation loop ---- */
    const clock = new THREE.Clock();
    function animate() {
        const t = clock.getElapsedTime();

        // Smooth mouse
        mouse.x += (mouse.tx - mouse.x) * 0.05;
        mouse.y += (mouse.ty - mouse.y) * 0.05;

        points.rotation.y = t * 0.02 + mouse.x * 0.15;
        points.rotation.x = mouse.y * 0.1;

        shapes.forEach((m) => {
            m.rotation.x += m.userData.rx * 0.01;
            m.rotation.y += m.userData.ry * 0.01;
            m.position.y = m.userData.baseY + Math.sin(t * m.userData.floatSpeed + m.userData.floatPhase) * 0.8;
        });

        // Camera parallax
        camera.position.x += (mouse.x * 1.5 - camera.position.x) * 0.04;
        camera.position.y += (-mouse.y * 1.0 - camera.position.y) * 0.04;
        camera.lookAt(scene.position);

        renderer.render(scene, camera);
        if (!REDUCED_MOTION) requestAnimationFrame(animate);
    }

    if (REDUCED_MOTION) {
        renderer.render(scene, camera); // single static frame
    } else {
        animate();
    }
}

/* =====================================================================
   2. HERO SCENE — central interactive 3D object
   ===================================================================== */
function initHero() {
    const canvas = document.getElementById('hero-three');
    if (!canvas) return;

    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: true, powerPreference: 'high-performance' });
    const parent = canvas.parentElement;

    function applySize() {
        const w = Math.max(1, parent.clientWidth);
        const h = Math.max(1, parent.clientHeight);
        renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        renderer.setSize(w, h, false);
        canvas.style.width = w + 'px';
        canvas.style.height = h + 'px';
        camera.aspect = w / h;
        camera.updateProjectionMatrix();
    }

    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(50, 1, 0.1, 100);
    camera.position.z = 6;

    /* Lights for the solid material */
    scene.add(new THREE.AmbientLight(0x4f8cff, 0.6));
    const key = new THREE.PointLight(0x9b5cff, 2.2, 50);
    key.position.set(5, 5, 5); scene.add(key);
    const rim = new THREE.PointLight(0x29e3ff, 1.6, 50);
    rim.position.set(-5, -3, 4); scene.add(rim);

    /* ---- Central group ---- */
    const group = new THREE.Group();
    scene.add(group);

    // Inner solid distorted icosahedron
    const innerGeo = new THREE.IcosahedronGeometry(1.5, 1);
    const innerMat = new THREE.MeshStandardMaterial({
        color: 0x0e1430, metalness: 0.7, roughness: 0.25,
        emissive: 0x1a2bff, emissiveIntensity: 0.35, flatShading: true
    });
    const inner = new THREE.Mesh(innerGeo, innerMat);
    group.add(inner);

    // Outer wireframe shell
    const wireGeo = new THREE.IcosahedronGeometry(2.05, 1);
    const wireMat = new THREE.MeshBasicMaterial({ color: 0x6db4ff, wireframe: true, transparent: true, opacity: 0.55 });
    const wire = new THREE.Mesh(wireGeo, wireMat);
    group.add(wire);

    // Orbiting torus ring
    const ringGeo = new THREE.TorusGeometry(2.6, 0.05, 12, 80);
    const ringMat = new THREE.MeshBasicMaterial({ color: 0x9b5cff, transparent: true, opacity: 0.7 });
    const ring = new THREE.Mesh(ringGeo, ringMat);
    ring.rotation.x = Math.PI / 2.4;
    group.add(ring);

    const ring2 = new THREE.Mesh(
        new THREE.TorusGeometry(3.0, 0.04, 10, 80),
        new THREE.MeshBasicMaterial({ color: 0x29e3ff, transparent: true, opacity: 0.5 })
    );
    ring2.rotation.x = Math.PI / 3;
    group.add(ring2);

    // Small orbiting cubes
    const orbiters = [];
    for (let i = 0; i < 6; i++) {
        const m = new THREE.Mesh(
            new THREE.BoxGeometry(0.18, 0.18, 0.18),
            new THREE.MeshBasicMaterial({ color: i % 2 ? 0x9b5cff : 0x29e3ff })
        );
        m.userData = { r: 2.8, speed: 0.3 + i * 0.08, offset: (i / 6) * Math.PI * 2, tilt: i * 0.5 };
        group.add(m);
        orbiters.push(m);
    }

    /* ---- Pointer drag to spin ---- */
    let dragging = false, lastX = 0, lastY = 0, spinX = 0, spinY = 0;
    canvas.style.cursor = 'grab';
    canvas.addEventListener('pointerdown', (e) => { dragging = true; lastX = e.clientX; lastY = e.clientY; canvas.style.cursor = 'grabbing'; });
    window.addEventListener('pointerup', () => { dragging = false; canvas.style.cursor = 'grab'; });
    window.addEventListener('pointermove', (e) => {
        if (!dragging) return;
        spinY += (e.clientX - lastX) * 0.01;
        spinX += (e.clientY - lastY) * 0.01;
        lastX = e.clientX; lastY = e.clientY;
    });

    applySize();
    window.addEventListener('resize', applySize);

    const clock = new THREE.Clock();
    function animate() {
        const t = clock.getElapsedTime();
        mouse.x += (mouse.tx - mouse.x) * 0.06;
        mouse.y += (mouse.ty - mouse.y) * 0.06;

        // Auto spin + drag spin
        group.rotation.y += 0.004 + spinY * 0.04;
        group.rotation.x += 0.002 + spinX * 0.04;
        spinX *= 0.92; spinY *= 0.92; // damp drag

        // Mouse parallax tilt of the whole group
        group.rotation.y += (mouse.x * 0.4 - group.rotation.y) * 0; // (auto already)
        inner.rotation.x = t * 0.3;
        wire.rotation.x = -t * 0.2;
        wire.rotation.y = t * 0.15;

        ring.rotation.z = t * 0.4;
        ring2.rotation.z = -t * 0.3;

        // Pulsing emissive
        innerMat.emissiveIntensity = 0.25 + Math.sin(t * 1.5) * 0.15;

        // Orbiters
        orbiters.forEach((m) => {
            const a = t * m.userData.speed + m.userData.offset;
            m.position.set(
                Math.cos(a) * m.userData.r,
                Math.sin(a) * m.userData.r * Math.cos(m.userData.tilt),
                Math.sin(a) * m.userData.r * Math.sin(m.userData.tilt)
            );
            m.rotation.x = t; m.rotation.y = t * 1.3;
        });

        // Camera subtle parallax
        camera.position.x += (mouse.x * 0.6 - camera.position.x) * 0.05;
        camera.position.y += (-mouse.y * 0.6 - camera.position.y) * 0.05;
        camera.lookAt(0, 0, 0);

        renderer.render(scene, camera);
        if (!REDUCED_MOTION) requestAnimationFrame(animate);
    }

    if (REDUCED_MOTION) {
        renderer.render(scene, camera);
    } else {
        animate();
    }
}

/* ---- Boot once DOM is ready ---- */
function boot() {
    try { initBackground(); } catch (e) { console.warn('Three bg failed:', e); }
    try { initHero(); } catch (e) { console.warn('Three hero failed:', e); }
}

if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
} else {
    boot();
}
