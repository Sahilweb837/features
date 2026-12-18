/**
 * Lightweight zero-dependency WebGL implementation of React Bits <ColorBends />
 * Preserves exact GLSL shader math without requiring a 600KB Three.js bundle.
 */
(function () {
    'use strict';

    const MAX_COLORS = 8;

    const vert = `
attribute vec2 position;
attribute vec2 uv;
varying vec2 vUv;
void main() {
  vUv = uv;
  gl_Position = vec4(position, 0.0, 1.0);
}
`;

    const frag = `
precision highp float;
#define MAX_COLORS ${MAX_COLORS}
uniform vec2 uCanvas;
uniform float uTime;
uniform float uSpeed;
uniform vec2 uRot;
uniform int uColorCount;
uniform vec3 uColors[MAX_COLORS];
uniform int uTransparent;
uniform float uScale;
uniform float uFrequency;
uniform float uWarpStrength;
uniform vec2 uPointer;
uniform float uMouseInfluence;
uniform float uParallax;
uniform float uNoise;
uniform int uIterations;
uniform float uIntensity;
uniform float uBandWidth;
varying vec2 vUv;

void main() {
  float t = uTime * uSpeed;
  vec2 p = vUv * 2.0 - 1.0;
  p += uPointer * uParallax * 0.1;
  vec2 rp = vec2(p.x * uRot.x - p.y * uRot.y, p.x * uRot.y + p.y * uRot.x);
  vec2 q = vec2(rp.x * (uCanvas.x / max(uCanvas.y, 1.0)), rp.y);
  q /= max(uScale, 0.0001);
  q /= 0.5 + 0.2 * dot(q, q);
  q += 0.2 * cos(t) - 7.56;
  vec2 shift = vec2(0.2 * cos(t) - 7.56);
  vec2 toward = (uPointer - rp);
  q += toward * uMouseInfluence * 0.2;

  for (int j = 0; j < 5; j++) {
    if (j >= uIterations - 1) break;
    vec2 rr = sin(1.5 * (q.yx * uFrequency) + 2.0 * cos(q * uFrequency));
    q += (rr - q) * 0.15;
    shift *= 0.85;
  }

  vec3 col = vec3(0.0);
  float a = 1.0;

  if (uColorCount > 0) {
    vec2 s = q;
    vec3 sumCol = vec3(0.0);
    float cover = 0.0;
    for (int i = 0; i < MAX_COLORS; ++i) {
      if (i >= uColorCount) break;
      s -= 0.01;
      vec2 r = sin(1.5 * (s.yx * uFrequency) + 2.0 * cos(s * uFrequency));
      float m0 = length(r + sin(5.0 * r.y * uFrequency - 3.0 * t + float(i)) / 4.0);
      float kBelow = clamp(uWarpStrength, 0.0, 1.0);
      float kMix = pow(kBelow, 0.3);
      float gain = 1.0 + max(uWarpStrength - 1.0, 0.0);
      vec2 disp = (r - s) * kBelow;
      vec2 warped = s + disp * gain;
      float spare = 1.0 - kBelow * gain;
      if (spare != 0.0) warped -= shift * spare;
      float m1 = length(warped + sin(5.0 * warped.y * uFrequency - 3.0 * t + float(i)) / 4.0);
      float m = mix(m0, m1, kMix);
      float w = 1.0 - exp(-uBandWidth / exp(uBandWidth * m));
      sumCol += uColors[i] * w;
      cover = max(cover, w);
    }
    col = clamp(sumCol, 0.0, 1.0);
    a = uTransparent > 0 ? cover : 1.0;
  } else {
    vec2 s = q;
    for (int k = 0; k < 3; ++k) {
      s -= 0.01;
      vec2 r = sin(1.5 * (s.yx * uFrequency) + 2.0 * cos(s * uFrequency));
      float m0 = length(r + sin(5.0 * r.y * uFrequency - 3.0 * t + float(k)) / 4.0);
      float kBelow = clamp(uWarpStrength, 0.0, 1.0);
      float kMix = pow(kBelow, 0.3);
      float gain = 1.0 + max(uWarpStrength - 1.0, 0.0);
      vec2 disp = (r - s) * kBelow;
      vec2 warped = s + disp * gain;
      float spare = 1.0 - kBelow * gain;
      if (spare != 0.0) warped -= shift * spare;
      float m1 = length(warped + sin(5.0 * warped.y * uFrequency - 3.0 * t + float(k)) / 4.0);
      float m = mix(m0, m1, kMix);
      float v = 1.0 - exp(-uBandWidth / exp(uBandWidth * m));
      if (k == 0) col.r = v;
      else if (k == 1) col.g = v;
      else col.b = v;
    }
    a = uTransparent > 0 ? max(max(col.r, col.g), col.b) : 1.0;
  }

  col *= uIntensity;

  if (uNoise > 0.0001) {
    float n = fract(sin(dot(gl_FragCoord.xy + vec2(uTime), vec2(12.9898, 78.233))) * 43758.5453123);
    col += (n - 0.5) * uNoise;
    col = clamp(col, 0.0, 1.0);
  }

  if (uTransparent > 0) {
    float alpha = clamp(a * 1.65, 0.0, 0.85);
    gl_FragColor = vec4(col * alpha, alpha);
  } else {
    vec3 baseWhite = vec3(0.965, 0.992, 0.976);
    vec3 blended = mix(baseWhite, col, clamp(a * 0.72, 0.0, 0.75));
    gl_FragColor = vec4(blended, 1.0);
  }
}
`;

    function hexToRgb(hex) {
        const h = String(hex || '').replace('#', '').trim();
        if (h.length === 3) {
            return [
                parseInt(h[0] + h[0], 16) / 255,
                parseInt(h[1] + h[1], 16) / 255,
                parseInt(h[2] + h[2], 16) / 255,
            ];
        }
        return [
            parseInt(h.slice(0, 2), 16) / 255,
            parseInt(h.slice(2, 4), 16) / 255,
            parseInt(h.slice(4, 6), 16) / 255,
        ];
    }

    function compileShader(gl, type, source) {
        const shader = gl.createShader(type);
        gl.shaderSource(shader, source);
        gl.compileShader(shader);
        if (!gl.getShaderParameter(shader, gl.COMPILE_STATUS)) {
            gl.deleteShader(shader);
            return null;
        }
        return shader;
    }

    function initColorBends(container) {
        const canvas = document.createElement('canvas');
        canvas.style.width = '100%';
        canvas.style.height = '100%';
        canvas.style.display = 'block';
        container.appendChild(canvas);

        const gl = canvas.getContext('webgl', {
            alpha: true,
            antialias: false,
            premultipliedAlpha: true,
            powerPreference: 'high-performance',
        });
        if (!gl) return;

        const vs = compileShader(gl, gl.VERTEX_SHADER, vert);
        const fs = compileShader(gl, gl.FRAGMENT_SHADER, frag);
        if (!vs || !fs) return;

        const program = gl.createProgram();
        gl.attachShader(program, vs);
        gl.attachShader(program, fs);
        gl.linkProgram(program);
        if (!gl.getProgramParameter(program, gl.LINK_STATUS)) return;
        gl.useProgram(program);

        // Full-screen quad: position (x,y) + uv (u,v)
        const quad = new Float32Array([
            -1, -1, 0, 0,
             1, -1, 1, 0,
            -1,  1, 0, 1,
             1,  1, 1, 1,
        ]);
        const buffer = gl.createBuffer();
        gl.bindBuffer(gl.ARRAY_BUFFER, buffer);
        gl.bufferData(gl.ARRAY_BUFFER, quad, gl.STATIC_DRAW);

        const posLoc = gl.getAttribLocation(program, 'position');
        const uvLoc = gl.getAttribLocation(program, 'uv');
        gl.enableVertexAttribArray(posLoc);
        gl.vertexAttribPointer(posLoc, 2, gl.FLOAT, false, 16, 0);
        gl.enableVertexAttribArray(uvLoc);
        gl.vertexAttribPointer(uvLoc, 2, gl.FLOAT, false, 16, 8);

        const ds = container.dataset;
        const rotation = parseFloat(ds.rotation ?? '90');
        const autoRotate = parseFloat(ds.autoRotate ?? '0');
        const speed = parseFloat(ds.speed ?? '0.2');
        const scale = parseFloat(ds.scale ?? '1');
        const frequency = parseFloat(ds.frequency ?? '1');
        const warpStrength = parseFloat(ds.warpStrength ?? '1');
        const mouseInfluence = parseFloat(ds.mouseInfluence ?? '1');
        const parallax = parseFloat(ds.parallax ?? '0.5');
        const noise = parseFloat(ds.noise ?? '0.15');
        const iterations = parseInt(ds.iterations ?? '1', 10);
        const intensity = parseFloat(ds.intensity ?? '1.5');
        const bandWidth = parseFloat(ds.bandWidth ?? '6');
        const transparent = ds.transparent !== 'false';
        const colors = (ds.colors || '#126f47,#5cd69a,#d8f5e3')
            .split(',')
            .map((c) => c.trim())
            .filter(Boolean)
            .slice(0, MAX_COLORS);

        const flatColors = new Float32Array(MAX_COLORS * 3);
        colors.forEach((hex, idx) => {
            const rgb = hexToRgb(hex);
            flatColors[idx * 3] = rgb[0];
            flatColors[idx * 3 + 1] = rgb[1];
            flatColors[idx * 3 + 2] = rgb[2];
        });

        const u = (name) => gl.getUniformLocation(program, name);
        const uCanvas = u('uCanvas');
        const uTime = u('uTime');
        const uRot = u('uRot');
        const uPointer = u('uPointer');

        gl.uniform1f(u('uSpeed'), speed);
        gl.uniform1i(u('uColorCount'), colors.length);
        gl.uniform3fv(u('uColors'), flatColors);
        gl.uniform1i(u('uTransparent'), transparent ? 1 : 0);
        gl.uniform1f(u('uScale'), scale);
        gl.uniform1f(u('uFrequency'), frequency);
        gl.uniform1f(u('uWarpStrength'), warpStrength);
        gl.uniform1f(u('uMouseInfluence'), mouseInfluence);
        gl.uniform1f(u('uParallax'), parallax);
        gl.uniform1f(u('uNoise'), noise);
        gl.uniform1i(u('uIterations'), iterations);
        gl.uniform1f(u('uIntensity'), intensity);
        gl.uniform1f(u('uBandWidth'), bandWidth);

        let pointerTargetX = 0;
        let pointerTargetY = 0;
        let pointerCurX = 0;
        let pointerCurY = 0;

        const resize = () => {
            const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
            const w = container.clientWidth || 1;
            const h = container.clientHeight || 1;
            canvas.width = Math.floor(w * dpr);
            canvas.height = Math.floor(h * dpr);
            gl.viewport(0, 0, canvas.width, canvas.height);
            gl.uniform2f(uCanvas, w, h);
        };

        resize();
        if ('ResizeObserver' in window) {
            new ResizeObserver(resize).observe(container);
        } else {
            window.addEventListener('resize', resize);
        }

        const pointerTarget = container.closest('.orbit-hero') || container;
        pointerTarget.addEventListener('pointermove', (e) => {
            const rect = container.getBoundingClientRect();
            pointerTargetX = ((e.clientX - rect.left) / (rect.width || 1)) * 2 - 1;
            pointerTargetY = -(((e.clientY - rect.top) / (rect.height || 1)) * 2 - 1);
        }, { passive: true });

        const reducedMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches;
        let rafId = null;
        let visible = true;
        let lastTime = performance.now();
        let elapsed = 0;

        const renderFrame = (now) => {
            rafId = null;
            if (!visible || document.hidden) return;
            const dt = Math.min(0.05, (now - lastTime) / 1000);
            lastTime = now;
            elapsed += reducedMotion ? 0 : dt;

            const deg = (rotation % 360) + autoRotate * elapsed;
            const rad = (deg * Math.PI) / 180;
            gl.uniform2f(uRot, Math.cos(rad), Math.sin(rad));

            const amt = Math.min(1, dt * 8);
            pointerCurX += (pointerTargetX - pointerCurX) * amt;
            pointerCurY += (pointerTargetY - pointerCurY) * amt;
            gl.uniform2f(uPointer, pointerCurX, pointerCurY);
            gl.uniform1f(uTime, elapsed);

            gl.clearColor(0, 0, 0, transparent ? 0 : 1);
            gl.clear(gl.COLOR_BUFFER_BIT);
            gl.drawArrays(gl.TRIANGLE_STRIP, 0, 4);

            if (!reducedMotion) {
                rafId = requestAnimationFrame(renderFrame);
            }
        };

        const wake = () => {
            if (rafId !== null || !visible || document.hidden) return;
            lastTime = performance.now();
            rafId = requestAnimationFrame(renderFrame);
        };

        if ('IntersectionObserver' in window) {
            new IntersectionObserver((entries) => {
                visible = entries.some((entry) => entry.isIntersecting);
                wake();
            }).observe(container);
        }

        document.addEventListener('visibilitychange', () => {
            if (!document.hidden) wake();
        });

        wake();
    }

    function bootAll() {
        document.querySelectorAll('[data-color-bends]').forEach((el) => {
            if (!el.dataset.cbInit) {
                el.dataset.cbInit = '1';
                initColorBends(el);
            }
        });
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', bootAll);
    } else {
        bootAll();
    }
})();
