/* ============================================================
   ARCHIPELAGO & CO. — minimal-scene.js
   "Minimal Solid" — lightweight, procedural, no image assets.

   Ultra-premium minimal: a deep solid charcoal background
   (#0e1116) with a subtle procedural film-grain shimmer and a
   single thin warm amber accent line near the bottom (~85%).
   Almost static — the grain drifts faintly. Elegant, restrained,
   high-end editorial.

   · Base: solid charcoal #0e1116, filled every frame.
   · Grain: a 160×160 offscreen noise tile (precomputed ONCE per
     resize), drawn as a repeated pattern at very low alpha with
     a small random per-frame jitter to shimmer. The tile is
     regenerated every ~28 frames so the noise itself breathes.
   · Accent line: a thin (1.5px) warm amber gradient bar at ~85%
     with a soft horizontal glow, very slowly pulsing.
   · Soft vignette to seat the overlay copy.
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
    buildGrainTile();
  }
  window.addEventListener('resize', resize, { passive: true });
  window.addEventListener('orientationchange', resize, { passive: true });

  /* ---- state ---- */
  let visible = true;
  let tabVisible = true;
  let firstFrame = true;
  let grainTick = 0;

  /* ---- pause when offscreen / hidden ---- */
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((es) => { visible = es[0].isIntersecting; },
      { rootMargin: '120px' });
    io.observe(host);
  }
  document.addEventListener('visibilitychange', () => { tabVisible = !document.hidden; });

  /* ---- grain tile (offscreen canvas + pattern, rebuilt on resize/regen) ---- */
  const TILE = 160;                       // logical px
  const tile = document.createElement('canvas');
  let tileCtx, grainPattern;

  function buildGrainTile() {
    const td = Math.min(2, dpr);
    tile.width  = Math.round(TILE * td);
    tile.height = Math.round(TILE * td);
    tileCtx = tile.getContext('2d');
    regenGrain();
  }
  function regenGrain() {
    if (!tileCtx) return;
    const w = tile.width, h = tile.height;
    const img = tileCtx.createImageData(w, h);
    const d = img.data;
    for (let i = 0; i < d.length; i += 4) {
      // grayscale noise, slight tonal bias toward mid-dark for charcoal feel
      const n = (Math.random() * 255) | 0;
      d[i] = n; d[i + 1] = n; d[i + 2] = n; d[i + 3] = 255;
    }
    tileCtx.putImageData(img, 0, 0);
    grainPattern = ctx.createPattern(tile, 'repeat');
  }

  // first build (after resize sets dpr)
  resize();

  /* ============================================================
     RENDER
  ============================================================ */
  function render(now) {
    const t = now * 0.001;

    /* ---- 1. BASE charcoal ---- */
    ctx.fillStyle = '#0e1116';
    ctx.fillRect(0, 0, W, H);

    /* ---- 2. GRAIN shimmer (low-alpha repeated noise, jittered) ---- */
    // regenerate the tile every ~28 frames so the noise breathes
    grainTick++;
    if (grainTick % 28 === 0) regenGrain();

    if (grainPattern) {
      ctx.save();
      // small integer jitter to drift the grain (~±4px)
      const jx = ((Math.random() * 8) | 0) - 4;
      const jy = ((Math.random() * 8) | 0) - 4;
      ctx.translate(jx, jy);
      ctx.globalAlpha = 0.045;                 // very low — faint shimmer
      ctx.fillStyle = grainPattern;
      ctx.fillRect(-8, -8, W + 16, H + 16);
      ctx.globalAlpha = 1;
      ctx.restore();
    }

    /* ---- 3. ACCENT line — thin warm amber gradient near bottom (~85%) ---- */
    const ly = H * 0.85;
    const pulse = 0.5 + 0.5 * Math.sin(t * 0.7);          // slow pulse
    const lineA = 0.55 + pulse * 0.25;

    // soft horizontal glow underlay
    const glow = ctx.createLinearGradient(0, ly - 14, 0, ly + 14);
    glow.addColorStop(0,   'rgba(220,150,80,0)');
    glow.addColorStop(0.5, `rgba(220,150,80,${(0.10 + pulse * 0.05).toFixed(3)})`);
    glow.addColorStop(1,   'rgba(220,150,80,0)');
    ctx.fillStyle = glow;
    ctx.fillRect(W * 0.06, ly - 14, W * 0.88, 28);

    // the line itself — warm amber gradient, centred brighter
    const line = ctx.createLinearGradient(0, 0, W, 0);
    line.addColorStop(0.00, 'rgba(200,130,70,0)');
    line.addColorStop(0.18, `rgba(220,150,80,${(lineA * 0.6).toFixed(3)})`);
    line.addColorStop(0.50, `rgba(244,180,110,${lineA.toFixed(3)})`);
    line.addColorStop(0.82, `rgba(220,150,80,${(lineA * 0.6).toFixed(3)})`);
    line.addColorStop(1.00, 'rgba(200,130,70,0)');
    ctx.fillStyle = line;
    ctx.fillRect(W * 0.06, ly - 0.75, W * 0.88, 1.5);

    /* ---- 4. soft vignette to seat the overlay copy ---- */
    const vg = ctx.createRadialGradient(W * 0.5, H * 0.5, Math.min(W, H) * 0.34,
                                        W * 0.5, H * 0.5, Math.max(W, H) * 0.82);
    vg.addColorStop(0, 'rgba(0,0,0,0)');
    vg.addColorStop(1, 'rgba(0,0,0,0.42)');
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
