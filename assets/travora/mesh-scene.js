/* ============================================================
   ARCHIPELAGO & CO. — mesh-scene.js
   "Mesh Gradient" — lightweight, procedural, no image assets.

   A modern premium animated mesh gradient: four large soft radial
   color blobs drift and additively blend over a deep dark base.
   Refined warm-leaning palette — deep teal, warm coral, soft gold,
   deep navy — no harsh blue/purple. Slow, hypnotic, smooth. The
   feel is premium SaaS / editorial-tech.

   · Base: a near-black charcoal fill (drawn every frame, opaque).
   · 4 blobs, each precomputed with its own palette, radius, drift
     centre, and per-axis sine motion (different freq/phase/speed).
   · Each blob drawn as a large soft radial gradient (centre colour
     → transparent) using globalCompositeOperation 'lighter' for
     smooth additive blending.
   · Subtle radial vignette to seat the overlay copy.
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

  /* ---- blobs (precomputed once) ----
     Each: centre (cx,cy in 0..1), base radius (fraction of min(W,H)),
     per-axis drift amplitude/freq/phase, peak colour (rgb) + alpha. */
  const blobs = [
    { cx: 0.22, cy: 0.30, rad: 0.62,
      ax: 0.10, fx: 0.05, px: 0.00,
      ay: 0.08, fy: 0.07, py: 1.20,
      col: [24, 96, 96],  a: 0.55 },           // deep teal
    { cx: 0.78, cy: 0.36, rad: 0.58,
      ax: 0.09, fx: 0.045, px: 2.10,
      ay: 0.07, fy: 0.06, py: 0.40,
      col: [220, 110, 88], a: 0.48 },          // warm coral
    { cx: 0.50, cy: 0.78, rad: 0.66,
      ax: 0.12, fx: 0.038, px: 4.00,
      ay: 0.06, fy: 0.052, py: 2.80,
      col: [196, 152, 70], a: 0.42 },          // soft gold
    { cx: 0.66, cy: 0.18, rad: 0.54,
      ax: 0.08, fx: 0.06, px: 1.00,
      ay: 0.09, fy: 0.045, py: 3.50,
      col: [28, 36, 70],  a: 0.60 },           // deep navy
  ];

  /* ============================================================
     RENDER
  ============================================================ */
  function render(now) {
    const t = now * 0.001;

    /* ---- 1. BASE (deep charcoal) ---- */
    ctx.fillStyle = '#0c0e14';
    ctx.fillRect(0, 0, W, H);

    /* ---- 2. BLOBS (additive, soft radial) ---- */
    ctx.globalCompositeOperation = 'lighter';
    const m = Math.min(W, H);
    for (let i = 0; i < blobs.length; i++) {
      const b = blobs[i];
      // per-axis slow sine drift around centre
      const x = (b.cx + Math.sin(t * b.fx * Math.PI * 2 + b.px) * b.ax) * W;
      const y = (b.cy + Math.sin(t * b.fy * Math.PI * 2 + b.py) * b.ay) * H;
      const r = b.rad * m;
      const g = ctx.createRadialGradient(x, y, 0, x, y, r);
      const c = b.col;
      g.addColorStop(0,    `rgba(${c[0]},${c[1]},${c[2]},${b.a.toFixed(3)})`);
      g.addColorStop(0.45, `rgba(${c[0]},${c[1]},${c[2]},${(b.a * 0.42).toFixed(3)})`);
      g.addColorStop(1,    `rgba(${c[0]},${c[1]},${c[2]},0)`);
      ctx.fillStyle = g;
      ctx.fillRect(x - r, y - r, r * 2, r * 2);
    }
    ctx.globalCompositeOperation = 'source-over';

    /* ---- 3. subtle vignette to seat the overlay copy ---- */
    const vg = ctx.createRadialGradient(W * 0.5, H * 0.5, Math.min(W, H) * 0.30,
                                        W * 0.5, H * 0.5, Math.max(W, H) * 0.80);
    vg.addColorStop(0, 'rgba(0,0,0,0)');
    vg.addColorStop(1, 'rgba(4,5,10,0.42)');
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
