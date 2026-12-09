/* ============================================================
   ARCHIPELAGO & CO. — waves-scene.js
   "Calm Waves" — lightweight, procedural, no image assets.

   Calm, premium "sea at dusk". The top half is a soft dark
   gradient sky; the bottom half is five layered sine-wave bands
   in graduated deep-teal → navy tones, each undulating slowly
   with its own frequency / speed / amplitude / phase. Slow and
   smooth — no plane, no fast motion.

   · Sky: vertical gradient deep dusk indigo → soft warm-teal
     near the horizon (~50% down), with a faint horizon haze.
   · Horizon line: a thin soft glow where sky meets sea.
   · Waves: 5 layers, back (lightest, highest) → front (darkest,
     lowest). Each is a filled region from its sine top edge to
     the canvas bottom, with a subtle vertical gradient body and
     a thin crest highlight. Different freq/spd/amp/phase per
     layer for organic, non-mechanical motion.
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

  /* ---- geometry ---- */
  const horizonY = () => H * 0.50;          // sea = bottom half

  /* ---- wave layers (back → front) ----
     baseY is a fraction of the SEA height (below horizon).
     amp in px-proportional-to-H; freq in rad/px; spd in rad/s;
     crestA = crest highlight alpha. col = body top colour,
     colDeep = body bottom colour (darker). */
  const waves = [
    { y: 0.04, amp: 0.010, freq: 0.0042, spd: 0.30, ph: 0.0,
      col: [22,  70,  82],  deep: [10, 24, 36],  crestA: 0.16 },
    { y: 0.20, amp: 0.014, freq: 0.0050, spd: 0.36, ph: 1.1,
      col: [20,  60,  78],  deep: [8,  20, 32],  crestA: 0.18 },
    { y: 0.40, amp: 0.018, freq: 0.0058, spd: 0.42, ph: 2.3,
      col: [18,  52,  72],  deep: [6,  16, 28],  crestA: 0.20 },
    { y: 0.62, amp: 0.022, freq: 0.0068, spd: 0.50, ph: 3.4,
      col: [16,  44,  66],  deep: [5,  12, 24],  crestA: 0.22 },
    { y: 0.84, amp: 0.028, freq: 0.0080, spd: 0.58, ph: 4.5,
      col: [12,  34,  54],  deep: [3,   8, 18],  crestA: 0.24 },
  ];
  const STEP = 8;                            // polygon resolution (px)

  /* ============================================================
     RENDER
  ============================================================ */
  function render(now) {
    const t = now * 0.001;
    const hy = horizonY();
    const seaH = H - hy;

    /* ---- 1. SKY (soft dark dusk gradient) ---- */
    const sky = ctx.createLinearGradient(0, 0, 0, hy);
    sky.addColorStop(0,   'rgb(10,14,26)');          // deep dusk indigo
    sky.addColorStop(0.6, 'rgb(16,22,40)');
    sky.addColorStop(1,   'rgb(28,40,54)');          // faint warm-teal lift at horizon
    ctx.fillStyle = sky;
    ctx.fillRect(0, 0, W, hy);

    /* ---- 2. HORIZON haze + thin glow line ---- */
    const haze = ctx.createLinearGradient(0, hy - H * 0.06, 0, hy + H * 0.01);
    haze.addColorStop(0, 'rgba(180,160,120,0)');
    haze.addColorStop(1, 'rgba(180,160,120,0.14)');
    ctx.fillStyle = haze;
    ctx.fillRect(0, hy - H * 0.06, W, H * 0.07);

    const lineGlow = 0.18 + 0.06 * Math.sin(t * 0.8);
    const lg = ctx.createLinearGradient(0, hy - 1.5, 0, hy + 1.5);
    lg.addColorStop(0,   'rgba(200,180,140,0)');
    lg.addColorStop(0.5, `rgba(200,180,140,${lineGlow.toFixed(3)})`);
    lg.addColorStop(1,   'rgba(200,180,140,0)');
    ctx.fillStyle = lg;
    ctx.fillRect(0, hy - 1.5, W, 3);

    /* ---- 3. base sea fill (so bands never show gaps below) ---- */
    ctx.fillStyle = 'rgb(3,8,18)';
    ctx.fillRect(0, hy, W, seaH);

    /* ---- 4. WAVE layers (back → front) ---- */
    for (let i = 0; i < waves.length; i++) {
      const w = waves[i];
      const baseYpx = hy + seaH * w.y;
      const ampPx   = w.amp * H;
      // two-harmonic sine for organic undulation
      const cy = (x) => baseYpx
        + Math.sin(x * w.freq + t * w.spd + w.ph) * ampPx
        + Math.sin(x * w.freq * 2.2 + t * w.spd * 1.5 + w.ph) * ampPx * 0.35;

      // body fill: sine top edge down to canvas bottom
      ctx.beginPath();
      ctx.moveTo(-STEP, cy(-STEP));
      for (let x = -STEP; x <= W + STEP; x += STEP) {
        ctx.lineTo(x, cy(x));
      }
      ctx.lineTo(W + STEP, H + STEP);
      ctx.lineTo(-STEP,     H + STEP);
      ctx.closePath();

      const body = ctx.createLinearGradient(0, baseYpx - ampPx, 0, H);
      body.addColorStop(0, `rgb(${w.col[0]},${w.col[1]},${w.col[2]})`);
      body.addColorStop(1, `rgb(${w.deep[0]},${w.deep[1]},${w.deep[2]})`);
      ctx.fillStyle = body;
      ctx.fill();

      // thin crest highlight along the sine top edge
      ctx.beginPath();
      ctx.moveTo(-STEP, cy(-STEP));
      for (let x = -STEP; x <= W + STEP; x += STEP) {
        ctx.lineTo(x, cy(x));
      }
      ctx.strokeStyle = `rgba(180,210,210,${w.crestA.toFixed(3)})`;
      ctx.lineWidth = 1;
      ctx.stroke();
    }

    /* ---- 5. vignette to seat the overlay copy ---- */
    const vg = ctx.createRadialGradient(W * 0.5, H * 0.5, Math.min(W, H) * 0.34,
                                        W * 0.5, H * 0.5, Math.max(W, H) * 0.80);
    vg.addColorStop(0, 'rgba(0,0,0,0)');
    vg.addColorStop(1, 'rgba(2,4,10,0.40)');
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
