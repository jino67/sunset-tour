import * as THREE from 'three';

const vertexShader = /* glsl */ `
    varying vec2 vUv;

    void main() {
        vUv = uv;
        gl_Position = vec4(position, 1.0);
    }
`;

const fragmentShader = /* glsl */ `
    precision mediump float;

    uniform float uTime;
    uniform float uAspect;
    uniform vec3 uColorDeep;
    uniform vec3 uColorMid;
    uniform vec3 uColorHighlight;
    varying vec2 vUv;

    void main() {
        vec2 uv = vUv;
        uv.x *= uAspect;

        float wave1 = sin(uv.x * 5.0 + uTime * 0.5) * 0.05;
        float wave2 = sin(uv.x * 9.0 - uTime * 0.35 + uv.y * 3.0) * 0.03;
        float y = vUv.y + wave1 + wave2;

        float band = smoothstep(0.0, 1.0, y);
        vec3 color = mix(uColorDeep, uColorMid, band);

        float shimmer = sin(uv.x * 24.0 + uTime * 0.9) * sin(uv.y * 16.0 - uTime * 0.6);
        float highlight = smoothstep(0.88, 1.0, shimmer) * 0.55;
        color = mix(color, uColorHighlight, highlight);

        gl_FragColor = vec4(color, 1.0);
    }
`;

export function initWaterShader(canvas) {
    const renderer = new THREE.WebGLRenderer({ canvas, antialias: true, alpha: false });
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 1.75));

    const scene = new THREE.Scene();
    const camera = new THREE.OrthographicCamera(-1, 1, 1, -1, 0, 1);

    const material = new THREE.ShaderMaterial({
        uniforms: {
            uTime: { value: 0 },
            uAspect: { value: 1 },
            uColorDeep: { value: new THREE.Color('#081620') },
            uColorMid: { value: new THREE.Color('#173d54') },
            uColorHighlight: { value: new THREE.Color('#f5a35d') },
        },
        vertexShader,
        fragmentShader,
    });

    scene.add(new THREE.Mesh(new THREE.PlaneGeometry(2, 2), material));

    function resize() {
        const { clientWidth, clientHeight } = canvas;
        renderer.setSize(clientWidth, clientHeight, false);
        material.uniforms.uAspect.value = clientWidth / clientHeight;
    }

    resize();
    window.addEventListener('resize', resize);

    const clock = new THREE.Clock();
    let frameId = null;
    let running = false;

    function tick() {
        material.uniforms.uTime.value = clock.getElapsedTime();
        renderer.render(scene, camera);
        frameId = requestAnimationFrame(tick);
    }

    function start() {
        if (running) return;
        running = true;
        clock.start();
        tick();
    }

    function stop() {
        running = false;
        if (frameId) cancelAnimationFrame(frameId);
        frameId = null;
    }

    return {
        start,
        stop,
        destroy() {
            stop();
            window.removeEventListener('resize', resize);
            material.dispose();
            renderer.dispose();
        },
    };
}
