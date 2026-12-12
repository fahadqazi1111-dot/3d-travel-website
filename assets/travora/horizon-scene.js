/* ============================================================
   ARCHIPELAGO & CO. — horizon-scene.js
   "Horizon Glow" — lightweight, procedural, no image assets.

   A warm, premium golden-hour sunset horizon. Deep indigo sky at
   the top melts into a warm amber/orange glow at the horizon
   (~70% down), with a dark sea below. A soft sun-glow orb sits
   just above the horizon and very slowly breathes (size + warmth
   pulse) and drifts a hair sideways. No plane, no fast motion —
   purely calm, cinematic, travel-poster mood.

   · Sky: vertical gradient deep indigo → warm amber at horizon,
     drawn once per frame (cheap), with a slow warm-throb term.
   · Sun orb: large soft radial gradient (amber → coral → transparent)
     near the horizon; breathes on a ~14s cycle and drifts ±1.5%.
   · Horizon haze band: a thin warm horizontal glow blending into
     the sea line.
   · Sea: bottom ~30%, dark indigo→near-black, with a long soft
     reflection of the sun glow directly below the orb.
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

  /* ---- helpers ---- */
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

  /* ---- geometry ---- */
  const horizonY = () => H * 0.70;          // sea = bottom 30%
  const sunXbase = 0.52;                     // slightly right of center
  const sunYbase = 0.66;                     // just above horizon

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

  /* ============================================================
     RENDER
  ============================================================ */
  function render(now) {
    const t = now * 0.001;
    const hy = horizonY();

    // slow sun breathing (~14s cycle) — size & warmth
    const breathe = 0.5 + 0.5 * Math.sin(t * (Math.PI * 2 / 14));
    const warm     = 0.5 + 0.5 * Math.sin(t * 0.18);   // 0..1 slow warmth throb
    // tiny horizontal drift ±1.5% on a very slow sine
    const driftX = Math.sin(t * 0.06) * 0.015;

    /* ---- 1. SKY vertical gradient (indigo → amber) ---- */
    const topR = 14, topG = 16, topB = 40;
    const midR = 60 + warm * 14, midG = 38 + warm * 10, midB = 64;
    const horR = 240, horG = 150 + warm * 20, horB = 78;
    const sky = ctx.createLinearGradient(0, 0, 0, hy);
    sky.addColorStop(0.00, `rgb(${topR},${topG},${topB})`);
    sky.addColorStop(0.45, `rgb(${midR|0},${midG|0},${midB|0})`);
    sky.addColorStop(0.82, `rgb(${(midR + horR) * 0.55 | 0},${(midG + horG) * 0.55 | 0},${(midB + horB) * 0.45 | 0})`);
    sky.addColorStop(1.00, `rgb(${horR|0},${horG|0},${horB|0})`);
    ctx.fillStyle = sky;
    ctx.fillRect(0, 0, W, hy);

    /* ---- 2. SUN GLOW ORB (soft radial, additive) ---- */
    const cx = (sunXbase + driftX) * W;
    const cy = sunYbase * H;
    const orbR = Math.min(W, H) * (0.34 + breathe * 0.04);

    ctx.globalCompositeOperation = 'lighter';
    const orb = ctx.createRadialGradient(cx, cy, 0, cx, cy, orbR);
    // core warm white → amber → coral → transparent
    const coreA = 0.55 + breathe * 0.12;
    orb.addColorStop(0.00, `rgba(255,238,200,${coreA.toFixed(3)})`);
    orb.addColorStop(0.18, `rgba(255,206,130,${(coreA * 0.85).toFixed(3)})`);
    orb.addColorStop(0.42, `rgba(240,150,80,${(coreA * 0.45).toFixed(3)})`);
    orb.addColorStop(0.72, `rgba(200,90,70,${(coreA * 0.16).toFixed(3)})`);
    orb.addColorStop(1.00, 'rgba(150,60,60,0)');
    ctx.fillStyle = orb;
    ctx.fillRect(cx - orbR, cy - orbR, orbR * 2, orbR * 2);
    ctx.globalCompositeOperation = 'source-over';

    /* ---- 3. HORIZON HAZE BAND (thin warm glow on the horizon line) ---- */
    const haze = ctx.createLinearGradient(0, hy - H * 0.05, 0, hy + H * 0.02);
    haze.addColorStop(0,   'rgba(255,180,110,0)');
    haze.addColorStop(0.7, `rgba(255,170,100,${(0.22 + breathe * 0.06).toFixed(3)})`);
    haze.addColorStop(1,   `rgba(255,150,90,${(0.28 + breathe * 0.06).toFixed(3)})`);
    ctx.fillStyle = haze;
    ctx.fillRect(0, hy - H * 0.05, W, H * 0.07);

    /* ---- 4. SEA (dark, indigo → near-black) ---- */
    const sea = ctx.createLinearGradient(0, hy, 0, H);
    sea.addColorStop(0,   'rgba(40,30,50,0.92)');
    sea.addColorStop(0.4, 'rgba(12,14,28,0.97)');
    sea.addColorStop(1,   'rgba(2,4,10,1)');
    ctx.fillStyle = sea;
    ctx.fillRect(0, hy, W, H - hy);

    /* ---- 5. SUN REFLECTION on the sea (long soft vertical glow) ---- */
    ctx.globalCompositeOperation = 'lighter';
    const reflW = Math.min(W * 0.42, orbR * 1.4);
    const refl = ctx.createLinearGradient(0, hy, 0, H);
    const reflA = 0.18 + breathe * 0.05;
    refl.addColorStop(0,   `rgba(255,180,110,${reflA.toFixed(3)})`);
    refl.addColorStop(0.3, `rgba(220,130,90,${(reflA * 0.45).toFixed(3)})`);
    refl.addColorStop(1,   'rgba(160,70,60,0)');
    ctx.fillStyle = refl;
    ctx.fillRect(cx - reflW * 0.5, hy, reflW, H - hy);
    ctx.globalCompositeOperation = 'source-over';

    /* ---- 6. gentle vignette to seat the overlay copy ---- */
    const vg = ctx.createRadialGradient(W * 0.5, H * 0.5, Math.min(W, H) * 0.32,
                                        W * 0.5, H * 0.5, Math.max(W, H) * 0.78);
    vg.addColorStop(0, 'rgba(0,0,0,0)');
    vg.addColorStop(1, 'rgba(6,4,10,0.34)');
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
