/**
 * TechVerse - Atmospheric WebGL Shader Background
 * Conforms strictly to STYLE.md specification:
 * - Scene: Full-bleed background field
 * - Effect: Noise haze with soft amber and moss tones
 * - Primitives: Shader field with slow breathing pulse
 * - Passivity: Ambient loop with no pointer blocking
 * - Accessibility: Respects prefers-reduced-motion + DOM fallback
 */
(function initWebGLAtmosphere() {
  const canvas = document.getElementById("gl");
  if (!canvas) return;

  // Check for prefers-reduced-motion
  const prefersReduced = window.matchMedia("(prefers-reduced-motion: reduce)").matches;

  let gl = null;
  try {
    gl = canvas.getContext("webgl", { alpha: true, antialias: false, powerPreference: "low-power" }) ||
         canvas.getContext("experimental-webgl", { alpha: true, antialias: false });
  } catch (e) {
    console.info("WebGL not supported, falling back to static gradient field.");
    return;
  }

  if (!gl) return;

  // Vertex Shader per STYLE.md
  const VS = 'attribute vec2 p;void main(){gl_Position=vec4(p,0.,1.);}';

  // Fragment Shader per STYLE.md: Noise haze, soft amber (#F3EAD9) and moss (#4B7A3D)
  const FS = [
    'precision mediump float;',
    'uniform vec2 uRes;',
    'uniform float uTime;',
    'uniform vec4 uCalm;',

    'float h21(vec2 p){',
    '  return fract(sin(dot(p,vec2(127.1,311.7)))*43758.5453);',
    '}',

    'vec2 h22(vec2 p){',
    '  return fract(vec2(sin(dot(p,vec2(127.1,311.7))),sin(dot(p,vec2(269.5,183.3))))*43758.5453);',
    '}',

    'float noise(vec2 p){',
    '  vec2 i = floor(p);',
    '  vec2 f = fract(p);',
    '  vec2 u = f*f*(3.0-2.0*f);',
    '  return mix(mix(h21(i + vec2(0.0,0.0)), h21(i + vec2(1.0,0.0)), u.x),',
    '             mix(h21(i + vec2(0.0,1.0)), h21(i + vec2(1.0,1.0)), u.x), u.y);',
    '}',

    'void main(){',
    '  vec2 uv = gl_FragCoord.xy / uRes.xy;',
    '  vec2 st = (gl_FragCoord.xy * 2.0 - uRes.xy) / min(uRes.x, uRes.y);',
    '  float t = uTime * 0.08;', // Slow breathing pulse

    '  // Multi-layered soft noise haze',
    '  float n1 = noise(st * 1.5 + vec2(t * 0.2, -t * 0.15));',
    '  float n2 = noise(st * 3.0 - vec2(-t * 0.1, t * 0.25));',
    '  float haze = mix(n1, n2, 0.45);',

    '  // Slow breathing pulse modulation',
    '  float pulse = 0.5 + 0.5 * sin(uTime * 0.4);',

    '  // Color palette: Foundation charcoal (#2B2A24) with soft amber/parchment (#F3EAD9) and subtle moss (#4B7A3D)',
    '  vec3 colBase = vec3(0.168, 0.165, 0.141); // #2B2A24',
    '  vec3 colMoss = vec3(0.294, 0.478, 0.239); // #4B7A3D',
    '  vec3 colAmber = vec3(0.953, 0.918, 0.851); // #F3EAD9',

    '  vec3 finalColor = mix(colBase, colMoss, haze * 0.18 + pulse * 0.06);',
    '  finalColor = mix(finalColor, colAmber, pow(haze, 3.0) * 0.12);',

    '  gl_FragColor = vec4(finalColor, 0.14);', // Subtle atmospheric overlay
    '}'
  ].join('\n');

  function compileShader(src, type) {
    const s = gl.createShader(type);
    gl.shaderSource(s, src);
    gl.compileShader(s);
    if (!gl.getShaderParameter(s, gl.COMPILE_STATUS)) {
      console.warn("Shader compilation error:", gl.getShaderInfoLog(s));
      gl.deleteShader(s);
      return null;
    }
    return s;
  }

  const vShader = compileShader(VS, gl.VERTEX_SHADER);
  const fShader = compileShader(FS, gl.FRAGMENT_SHADER);
  if (!vShader || !fShader) return;

  const prog = gl.createProgram();
  gl.attachShader(prog, vShader);
  gl.attachShader(prog, fShader);
  gl.linkProgram(prog);

  if (!gl.getProgramParameter(prog, gl.LINK_STATUS)) {
    console.warn("Program link error:", gl.getProgramInfoLog(prog));
    return;
  }

  gl.useProgram(prog);

  // Fullscreen quad buffer
  const buf = gl.createBuffer();
  gl.bindBuffer(gl.ARRAY_BUFFER, buf);
  gl.bufferData(
    gl.ARRAY_BUFFER,
    new Float32Array([-1, -1, 1, -1, -1, 1, -1, 1, 1, -1, 1, 1]),
    gl.STATIC_DRAW
  );

  const posLoc = gl.getAttribLocation(prog, "p");
  gl.enableVertexAttribArray(posLoc);
  gl.vertexAttribPointer(posLoc, 2, gl.FLOAT, false, 0, 0);

  const uResLoc = gl.getUniformLocation(prog, "uRes");
  const uTimeLoc = gl.getUniformLocation(prog, "uTime");

  function resize() {
    const dpr = Math.min(window.devicePixelRatio || 1, 1.5);
    const w = Math.floor(window.innerWidth * dpr);
    const h = Math.floor(window.innerHeight * dpr);
    if (canvas.width !== w || canvas.height !== h) {
      canvas.width = w;
      canvas.height = h;
      gl.viewport(0, 0, w, h);
    }
    gl.uniform2f(uResLoc, canvas.width, canvas.height);
  }

  window.addEventListener("resize", resize, { passive: true });
  resize();

  let startTime = performance.now();
  let rafId = null;

  function render(now) {
    const elapsed = (now - startTime) * 0.001;
    gl.uniform1f(uTimeLoc, elapsed);
    gl.drawArrays(gl.TRIANGLES, 0, 6);

    if (!prefersReduced) {
      rafId = requestAnimationFrame(render);
    }
  }

  // Render initial frame
  render(performance.now());
})();
