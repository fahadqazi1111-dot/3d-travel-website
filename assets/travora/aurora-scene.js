/* ============================================================
   ARCHIPELAGO & CO. — aurora-scene.js
   "Aurora Sky" — lightweight, procedural, no image assets.

   A calm twilight aurora over a dark sea with a small silhouette
   plane cruising across. Fully procedural Canvas 2D.

   Signature visual: 3 soft flowing aurora ribbons (green / teal /
   violet) in the upper sky, drawn as filled polygons with vertical
   gradients fading at both edges, layered with 'lighter' composite
   for an additive glow feel. They drift horizontally and undulate
   on slow sine waves.

   · Sky: vertical gradient deep indigo → soft teal/green, slow tint
     oscillation; scroll 0→1 nudges the tint darker (night).
   · ~60 faint twinkling stars in the upper sky (parallax).
   · Sea: bottom ~30%, dark, horizon shimmer line + 3 sine ripples.
   · Aurora reflection on the water (low-alpha vertical gradient).
   · Small dark side-view airliner, slow horizontal loop, altitude
     follows mouse Y (clamped y 0.12–0.28), faint thin contrail.
   · Mouse parallax on aurora bands + stars.
   · Scroll 0→1 subtly intensifies the aurora and darkens the sky
     (a gentle nod to the journey — mostly ambient).
   · Pauses when offscreen / tab hidden. DPR capped at 2.
   ============================================================ */
(() => {
  'use strict';

  const root = document.querySelector('.travora');
  const host = document.getElementById('cvhost');
  if (!root || !host) return;

  /* ---- canvas setup ---- */
  const canvas = document.createElement('canvas');
  canvas.id = 'c';
  host.appendChild(canvas);
  const ctx = canvas.getContext('2d', { alpha: false });

  let W = 1, H = 1, dpr = 1;
  function resize() {
    dpr = Math.min(2, window.devicePixelRatio || 1);
    const r = host.getBoundingClientRect();
    W = Math.max(1, Math.round(r.width));
    H = Math.max(1, Math.round(r.height));
    canvas.width  = Math.round(W * dpr);
    canvas.height = Math.round(H * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  }
  window.addEventListener('resize', resize, { passive: true });
  resize();

  /* ---- helpers ---- */
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
  const lerp  = (a, b, t) => a + (b - a) * t;

  /* ---- geometry ---- */
  const horizonY = () => H * 0.70;          // sea = bottom 30%

  /* ---- state ---- */
  let mouse = { x: 0.5, y: 0.5, tx: 0.5, ty: 0.5 };
  let scrollProg = 0;
  let visible = true;
  let tabVisible = true;
  let last = performance.now();
  let firstFrame = true;

  /* ---- stars (~60, upper sky only, precomputed) ---- */
  const stars = [];
  for (let i = 0; i < 60; i++) {
    stars.push({
      x: Math.random(),
      y: Math.random() * 0.45,            // upper-sky region
      r: Math.random() * 1.0 + 0.3,
      tw: Math.random() * Math.PI * 2,
      sp: 0.5 + Math.random() * 1.5,
      base: 0.25 + Math.random() * 0.45,
    });
  }

  /* ---- aurora ribbons ----
     Each band: centerline base + two-harmonic sine undulation, drawn
     as a filled polygon (thickness THICK) with a vertical gradient
     fading at both edges, layered with 'lighter' for additive glow. */
  const bands = [
    { baseY: 0.22, amp: 0.035, freq: 0.0042, spd: 0.060, drift:  0.020, thick: 0.10,
      col: [80, 220, 150],  a: 0.16 },   // green
    { baseY: 0.30, amp: 0.045, freq: 0.0034, spd: 0.045, drift: -0.024, thick: 0.12,
      col: [120, 200, 220], a: 0.14 },   // teal
    { baseY: 0.16, amp: 0.028, freq: 0.0055, spd: 0.075, drift:  0.016, thick: 0.08,
      col: [170, 120, 220], a: 0.10 },   // violet
  ];
  const STEP = 10;                         // polygon resolution (px)

  /* ---- plane ---- */
  const trail = [];
  const TRAIL_MAX = 48;
  let planeX = -0.10;
  let planeY = 0.20;

  /* ---- input: mouse parallax ---- */
  window.addEventListener('pointermove', (e) => {
    const r = host.getBoundingClientRect();
    mouse.tx = clamp((e.clientX - r.left) / r.width, 0, 1);
    mouse.ty = clamp((e.clientY - r.top)  / r.height, 0, 1);
  }, { passive: true });

  /* ---- input: scroll progress through the pinned hero ---- */
  const hero = document.getElementById('hero');
  function updateScroll() {
    if (!hero) return;
    const r = hero.getBoundingClientRect();
    scrollProg = clamp(-r.top / Math.max(1, hero.offsetHeight - window.innerHeight), 0, 1);
  }
  window.addEventListener('scroll', updateScroll, { passive: true });
  updateScroll();

  /* ---- pause when offscreen / hidden ---- */
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((es) => { visible = es[0].isIntersecting; },
      { rootMargin: '120px' });
    io.observe(host);
  }
  document.addEventListener('visibilitychange', () => { tabVisible = !document.hidden; });

  /* ============================================================
     RENDER
  ============================================================ */
  function render(now) {
    const t = now * 0.001;
    const hy = horizonY();

    // parallax offsets from mouse
    const px = (mouse.x - 0.5);
    const py = (mouse.y - 0.5);
    const bgOX = -px * 18;
    const bgOY = -py * 10;

    // scroll-driven aurora intensity + night shift
    const intensify = scrollProg;                          // 0..1
    const nightShift = scrollProg * 0.30;                  // up to 0.3 darker

    // slow sky tint breathing (~78s cycle), subtle
    const skyOsc = 0.5 + 0.5 * Math.sin(t * 0.08);

    /* ---- 1. SKY vertical gradient (indigo → teal/green) ---- */
    const topR = lerp(18, 8, nightShift);
    const topG = lerp(20, 12, nightShift);
    const topB = lerp(46, 30, nightShift);
    const horR = lerp(28, 18, nightShift);
    const horG = lerp(78 + skyOsc * 8, 58, nightShift);    // teal/green breathes
    const horB = lerp(86 + skyOsc * 6, 70, nightShift);

    const sky = ctx.createLinearGradient(0, 0, 0, hy);
    sky.addColorStop(0,    `rgb(${topR|0},${topG|0},${topB|0})`);
    sky.addColorStop(0.55, `rgb(${((topR+horR)/2)|0},${((topG+horG)/2)|0},${((topB+horB)/2)|0})`);
    sky.addColorStop(1,    `rgb(${horR|0},${horG|0},${horB|0})`);
    ctx.fillStyle = sky;
    ctx.fillRect(0, 0, W, hy);

    /* ---- 2. STARS + 3. AURORA RIBBONS (parallax-shifted together) ---- */
    ctx.save();
    ctx.translate(bgOX * 0.5, bgOY * 0.5);

    // stars (twinkle)
    for (let i = 0; i < stars.length; i++) {
      const s = stars[i];
      const tw = 0.55 + 0.45 * Math.sin(t * s.sp + s.tw);
      ctx.globalAlpha = s.base * tw;
      ctx.fillStyle = '#e8eeff';
      ctx.beginPath();
      ctx.arc(s.x * W, s.y * hy, s.r, 0, Math.PI * 2);
      ctx.fill();
    }
    ctx.globalAlpha = 1;

    // aurora ribbons — additive glow
    ctx.globalCompositeOperation = 'lighter';
    for (let bi = 0; bi < bands.length; bi++) {
      const b = bands[bi];
      const baseYpx = b.baseY * hy;
      const ampPx   = b.amp   * H;
      const thickPx = b.thick * H;
      const driftPx = b.drift * t * W;               // slow horizontal drift
      const aMul    = 1 + intensify * 0.6;            // scroll intensifies
      const peak    = clamp(b.a * aMul, 0, 0.5);
      const col     = b.col;

      // centerline y(x) with two harmonic sines for organic motion
      const cy = (x) => baseYpx
        + Math.sin((x + driftPx) * b.freq + t * b.spd) * ampPx
        + Math.sin((x + driftPx) * b.freq * 2.3 + t * b.spd * 1.4) * ampPx * 0.35;

      // ribbon polygon: top edge L→R, bottom edge R→L
      ctx.beginPath();
      for (let x = -STEP; x <= W + STEP; x += STEP) {
        const y = cy(x) - thickPx * 0.5;
        if (x === -STEP) ctx.moveTo(x, y); else ctx.lineTo(x, y);
      }
      for (let x = W + STEP; x >= -STEP; x -= STEP) {
        ctx.lineTo(x, cy(x) + thickPx * 0.5);
      }
      ctx.closePath();

      // vertical gradient across a 2*thick window centered at baseYpx
      const g = ctx.createLinearGradient(0, baseYpx - thickPx, 0, baseYpx + thickPx);
      g.addColorStop(0,    `rgba(${col[0]},${col[1]},${col[2]},0)`);
      g.addColorStop(0.5,  `rgba(${col[0]},${col[1]},${col[2]},${peak.toFixed(3)})`);
      g.addColorStop(1,    `rgba(${col[0]},${col[1]},${col[2]},0)`);
      ctx.fillStyle = g;
      ctx.fill();

      // bright thin core line along the centerline
      ctx.beginPath();
      for (let x = -STEP; x <= W + STEP; x += STEP) {
        const y = cy(x);
        if (x === -STEP) ctx.moveTo(x, y); else ctx.lineTo(x, y);
      }
      ctx.strokeStyle = `rgba(${col[0]},${col[1]},${col[2]},${(peak * 1.4).toFixed(3)})`;
      ctx.lineWidth = 1.4;
      ctx.stroke();
    }
    ctx.globalCompositeOperation = 'source-over';
    ctx.restore();

    /* ---- 4. SEA (bottom ~30%, dark) ---- */
    const sea = ctx.createLinearGradient(0, hy, 0, H);
    sea.addColorStop(0,   `rgba(${horR|0},${horG|0},${horB|0},0.55)`);
    sea.addColorStop(0.5, 'rgba(6,12,24,0.88)');
    sea.addColorStop(1,   'rgba(2,4,10,1)');
    ctx.fillStyle = sea;
    ctx.fillRect(0, hy, W, H - hy);

    /* ---- 5. AURORA REFLECTION on the water (low-alpha vertical glow) ---- */
    ctx.globalCompositeOperation = 'lighter';
    const reflA = 0.10 * (1 + intensify * 0.6);
    const rg = ctx.createLinearGradient(0, hy, 0, H);
    rg.addColorStop(0,   `rgba(110,200,170,${reflA.toFixed(3)})`);
    rg.addColorStop(0.5, `rgba(90,170,180,${(reflA * 0.5).toFixed(3)})`);
    rg.addColorStop(1,   `rgba(60,120,140,0)`);
    ctx.fillStyle = rg;
    ctx.fillRect(0, hy, W, H - hy);
    ctx.globalCompositeOperation = 'source-over';

    /* ---- 6. HORIZON shimmer line ---- */
    const shimA = 0.20 + 0.10 * Math.sin(t * 1.2);
    const shim = ctx.createLinearGradient(0, hy - 2, 0, hy + 2);
    shim.addColorStop(0,   'rgba(180,220,210,0)');
    shim.addColorStop(0.5, `rgba(180,220,210,${shimA.toFixed(3)})`);
    shim.addColorStop(1,   'rgba(180,220,210,0)');
    ctx.fillStyle = shim;
    ctx.fillRect(0, hy - 2, W, 4);

    /* ---- 7. RIPPLE LINES (3 slow sine waves on the sea) ---- */
    const seaH = H - hy;
    const ripples = [
      { y: 0.15, amp: 1.4, freq: 0.018, spd: 0.50, a: 0.14 },
      { y: 0.42, amp: 2.6, freq: 0.013, spd: 0.35, a: 0.10 },
      { y: 0.72, amp: 4.0, freq: 0.010, spd: 0.25, a: 0.08 },
    ];
    for (let i = 0; i < ripples.length; i++) {
      const L = ripples[i];
      const baseY = hy + seaH * L.y;
      ctx.strokeStyle = `rgba(200,225,215,${L.a})`;
      ctx.lineWidth = 1;
      ctx.beginPath();
      for (let x = 0; x <= W; x += 6) {
        const y = baseY + Math.sin(x * L.freq + t * L.spd) * L.amp
                       + Math.sin(x * L.freq * 2.1 + t * L.spd * 1.6) * L.amp * 0.4;
        if (x === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
      }
      ctx.stroke();
    }

    /* ---- 8. PLANE (small dark silhouette, mouse-tracked altitude) ---- */
    drawPlane(now, px);

    /* ---- 9. gentle vignette to seat the copy ---- */
    const vg = ctx.createRadialGradient(W * 0.5, H * 0.5, Math.min(W, H) * 0.35,
                                        W * 0.5, H * 0.5, Math.max(W, H) * 0.75);
    vg.addColorStop(0, 'rgba(0,0,0,0)');
    vg.addColorStop(1, 'rgba(2,6,16,0.30)');
    ctx.fillStyle = vg;
    ctx.fillRect(0, 0, W, H);
  }

  /* ---- plane: small dark side-view airliner, heading right ---- */
  function drawPlane(now, dt, px) {
    // advance horizontally on a slow loop
    planeX += dt * 0.045;
    if (planeX > 1.18) { planeX = -0.14; trail.length = 0; }

    // altitude follows mouse Y: mouse up (y→0) → plane up (y→0.12)
    const targetY = clamp(lerp(0.12, 0.28, clamp(mouse.y, 0, 1)), 0.12, 0.28);
    planeY += (targetY - planeY) * Math.min(1, dt * 2.5);

    const cx = planeX * W + px * 18;
    const cy = planeY * H;

    // faint thin contrail
    trail.push({ x: cx, y: cy });
    if (trail.length > TRAIL_MAX) trail.shift();
    if (trail.length > 2) {
      ctx.lineCap = 'round';
      for (let i = 1; i < trail.length; i++) {
        const p0 = trail[i - 1], p1 = trail[i];
        const k = i / trail.length;
        ctx.strokeStyle = `rgba(220,232,250,${(k * 0.14).toFixed(3)})`;
        ctx.lineWidth = k * 4 + 0.5;
        ctx.beginPath(); ctx.moveTo(p0.x, p0.y); ctx.lineTo(p1.x, p1.y); ctx.stroke();
      }
    }

    // silhouette (small, ~36px design size, side-view, heading right)
    const s = Math.max(28, Math.min(W, H) * 0.045);
    ctx.save();
    ctx.translate(cx, cy);
    ctx.scale(s / 60, s / 60);

    ctx.fillStyle = 'rgba(8,12,22,0.92)';

    // fuselage
    ctx.beginPath();
    ctx.moveTo(-26, 0);
    ctx.quadraticCurveTo(-26, -6, -16, -7);
    ctx.lineTo(18, -7);
    ctx.quadraticCurveTo(28, -7, 30, 0);     // nose
    ctx.quadraticCurveTo(28, 5, 18, 5);
    ctx.lineTo(-16, 5);
    ctx.quadraticCurveTo(-26, 5, -26, 0);
    ctx.closePath();
    ctx.fill();

    // tail fin
    ctx.beginPath();
    ctx.moveTo(-20, -3);
    ctx.lineTo(-26, -17);
    ctx.lineTo(-13, -17);
    ctx.lineTo(-11, -3);
    ctx.closePath();
    ctx.fill();

    // horizontal stabiliser
    ctx.beginPath();
    ctx.moveTo(-22, 0);
    ctx.lineTo(-28, -1.5);
    ctx.lineTo(-28, 1.5);
    ctx.closePath();
    ctx.fill();

    // main wing (back-swept)
    ctx.beginPath();
    ctx.moveTo(-2, 2);
    ctx.lineTo(-12, 16);
    ctx.lineTo(2, 16);
    ctx.lineTo(7, 2);
    ctx.closePath();
    ctx.fill();

    // faint window strip
    ctx.fillStyle = 'rgba(120,150,180,0.35)';
    ctx.fillRect(-14, -3, 26, 1.5);

    ctx.restore();
  }

  /* ============================================================
     LOOP
  ============================================================ */
  function frame(now) {
    requestAnimationFrame(frame);
    if (!visible || !tabVisible) { last = now; return; }
    const dt = Math.min(0.05, (now - last) / 1000);
    last = now;

    // smooth pointer
    mouse.x += (mouse.tx - mouse.x) * Math.min(1, dt * 4);
    mouse.y += (mouse.ty - mouse.y) * Math.min(1, dt * 4);

    updateScroll();
    render(now);

    // first real render frame: fade canvas in + hide CSS poster-sky fallback
    if (firstFrame) {
      firstFrame = false;
      canvas.classList.add('on');
      root.classList.add('canvas-on');
    }
  }
  requestAnimationFrame(frame);
})();
