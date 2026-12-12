/* ============================================================
   ARCHIPELAGO & CO. — starfield-scene.js
   "Starfield Night" — lightweight, procedural, no image assets.

   A deep, calm premium night sky. ~150 precomputed twinkling
   stars (each with its own twinkle phase + speed), a soft
   diagonal nebula band built from large muted teal + coral
   radial blobs (additive), and a handful of brighter "hero"
   stars with a tiny cross-glow when their twinkle peaks. No
   plane, no fast motion — slow and cinematic.

   · Sky: vertical gradient near-black indigo → slightly lifted
     navy near the bottom.
   · Nebula: 3 large soft radial blobs along a diagonal (teal,
     coral, muted indigo), additive 'lighter' blend, slow drift.
   · Stars: 150 precomputed (x,y,r,phase,speed,base). Twinkle via
     sin; rendered as small warm-white dots.
   · Hero stars: 6 brighter precomputed stars; when their twinkle
     rises above a threshold, a thin cross-glow is drawn.
   · Vignette to seat the overlay copy.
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
  window.addEventListener('orientationchange', resize, { passive: true });
  resize();

  /* ---- state ---- */
  let visible = true;
  let tabVisible = true;
  let firstFrame = true;

  /* ---- pause when offscreen / hidden ---- */
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((es) => { visible = es[0].isIntersecting; },
      { rootMargin: '120px' });
    io.observe(host);
  }
  document.addEventListener('visibilitychange', () => { tabVisible = !document.hidden; });

  /* ---- stars (150 precomputed, normalised coords) ---- */
  const stars = [];
  for (let i = 0; i < 150; i++) {
    stars.push({
      x: Math.random(),
      y: Math.random() * 0.92,           // keep a little margin from the very bottom
      r: Math.random() * 0.9 + 0.3,
      ph: Math.random() * Math.PI * 2,
      sp: 0.4 + Math.random() * 1.6,
      base: 0.30 + Math.random() * 0.45,
    });
  }

  /* ---- hero stars (6 brighter, with cross-glow) ---- */
  const hero = [];
  for (let i = 0; i < 6; i++) {
    hero.push({
      x: 0.12 + Math.random() * 0.76,
      y: 0.10 + Math.random() * 0.60,
      r: 1.4 + Math.random() * 0.8,
      ph: Math.random() * Math.PI * 2,
      sp: 0.3 + Math.random() * 0.8,
    });
  }

  /* ---- nebula blobs (along a diagonal, additive) ----
     Positions in normalised coords; radii as fraction of min(W,H). */
  const nebula = [
    { cx: 0.30, cy: 0.34, rad: 0.55, col: [50, 130, 130], a: 0.22, dx: 0.05, dy: 0.04, sp: 0.05, ph: 0.0 },
    { cx: 0.66, cy: 0.46, rad: 0.60, col: [200, 110, 95], a: 0.18, dx: -0.04, dy: 0.05, sp: 0.04, ph: 2.1 },
    { cx: 0.48, cy: 0.62, rad: 0.70, col: [70, 80, 130],  a: 0.16, dx: 0.06, dy: -0.03, sp: 0.03, ph: 4.2 },
  ];

  /* ============================================================
     RENDER
  ============================================================ */
  function render(now) {
    const t = now * 0.001;

    /* ---- 1. SKY (deep night gradient) ---- */
    const sky = ctx.createLinearGradient(0, 0, 0, H);
    sky.addColorStop(0,   'rgb(5,7,16)');
    sky.addColorStop(0.5, 'rgb(8,11,24)');
    sky.addColorStop(1,   'rgb(12,16,32)');
    ctx.fillStyle = sky;
    ctx.fillRect(0, 0, W, H);

    /* ---- 2. NEBULA band (soft radial blobs, additive) ---- */
    ctx.globalCompositeOperation = 'lighter';
    const m = Math.min(W, H);
    for (let i = 0; i < nebula.length; i++) {
      const n = nebula[i];
      const x = (n.cx + Math.sin(t * n.sp + n.ph) * n.dx) * W;
      const y = (n.cy + Math.cos(t * n.sp + n.ph) * n.dy) * H;
      const r = n.rad * m;
      const g = ctx.createRadialGradient(x, y, 0, x, y, r);
      const c = n.col;
      g.addColorStop(0,    `rgba(${c[0]},${c[1]},${c[2]},${n.a.toFixed(3)})`);
      g.addColorStop(0.5,  `rgba(${c[0]},${c[1]},${c[2]},${(n.a * 0.4).toFixed(3)})`);
      g.addColorStop(1,    `rgba(${c[0]},${c[1]},${c[2]},0)`);
      ctx.fillStyle = g;
      ctx.fillRect(x - r, y - r, r * 2, r * 2);
    }
    ctx.globalCompositeOperation = 'source-over';

    /* ---- 3. STARS (twinkle) ---- */
    for (let i = 0; i < stars.length; i++) {
      const s = stars[i];
      const tw = 0.45 + 0.55 * Math.sin(t * s.sp + s.ph);
      const a = s.base * tw;
      if (a <= 0.02) continue;
      ctx.globalAlpha = a;
      ctx.fillStyle = '#eef0ff';
      ctx.beginPath();
      ctx.arc(s.x * W, s.y * H, s.r, 0, Math.PI * 2);
      ctx.fill();
    }
    ctx.globalAlpha = 1;

    /* ---- 4. HERO stars (brighter + cross-glow on twinkle peak) ---- */
    for (let i = 0; i < hero.length; i++) {
      const s = hero[i];
      const tw = 0.5 + 0.5 * Math.sin(t * s.sp + s.ph);
      const a = 0.65 + tw * 0.35;
      const x = s.x * W, y = s.y * H;

      // bright core
      ctx.globalAlpha = a;
      ctx.fillStyle = '#f6f4ff';
      ctx.beginPath();
      ctx.arc(x, y, s.r, 0, Math.PI * 2);
      ctx.fill();

      // soft halo when bright
      if (tw > 0.45) {
        const haloA = (tw - 0.45) * 0.9;
        ctx.globalCompositeOperation = 'lighter';
        const halo = ctx.createRadialGradient(x, y, 0, x, y, s.r * 6);
        halo.addColorStop(0, `rgba(220,225,255,${haloA.toFixed(3)})`);
        halo.addColorStop(1, 'rgba(220,225,255,0)');
        ctx.fillStyle = halo;
        ctx.fillRect(x - s.r * 6, y - s.r * 6, s.r * 12, s.r * 12);

        // cross-glow (two thin perpendicular lines)
        const len = s.r * (5 + tw * 4);
        ctx.globalAlpha = haloA * 0.9;
        ctx.strokeStyle = '#e8ecff';
        ctx.lineWidth = 0.8;
        ctx.beginPath();
        ctx.moveTo(x - len, y); ctx.lineTo(x + len, y);
        ctx.moveTo(x, y - len); ctx.lineTo(x, y + len);
        ctx.stroke();
        ctx.globalCompositeOperation = 'source-over';
      }
    }
    ctx.globalAlpha = 1;

    /* ---- 5. vignette to seat the overlay copy ---- */
    const vg = ctx.createRadialGradient(W * 0.5, H * 0.5, Math.min(W, H) * 0.34,
                                        W * 0.5, H * 0.5, Math.max(W, H) * 0.80);
    vg.addColorStop(0, 'rgba(0,0,0,0)');
    vg.addColorStop(1, 'rgba(2,3,8,0.46)');
    ctx.fillStyle = vg;
    ctx.fillRect(0, 0, W, H);
  }

  /* ============================================================
     LOOP
  ============================================================ */
  function frame(now) {
    requestAnimationFrame(frame);
    if (!visible || !tabVisible) return;
    render(now);

    // reveal immediately on first painted frame
    if (firstFrame) {
      firstFrame = false;
      canvas.classList.add('on');
      root.classList.add('canvas-on');
    }
  }
  requestAnimationFrame(frame);
})();
