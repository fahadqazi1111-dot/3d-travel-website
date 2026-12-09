/* ============================================================
   ARCHIPELAGO & CO. — poster-scene.js
   "Poster Parallax" — clean, premium, image-based hero.

   One cover-fit hero image (hero-el-nido.webp, with hero.jpg as
   onerror fallback) with very slow Ken Burns zoom + pan, mouse
   parallax, scroll-driven forward push (zoom + slight downward pan
   + slight darken), and a soft radial vignette for depth and text
   contrast.

   No plane, no water animation. Minimal, elegant. Complements the
   existing .shade overlay above the canvas.

   · Fills canvas with a dark gradient immediately on first paint
     so it is never blank, then reveals the image once loaded (a
     short fade-in).
   · Ken Burns: scale oscillates 1.05 → 1.12 → 1.05 over ~30s with
     a tiny horizontal drift.
   · Mouse parallax: image shifts ±14px H, ±8px V (smoothed).
   · Scroll 0→1: +0.06 zoom, slight downward pan, darken overlay up
     to 0.18 alpha.
   · Vignette: soft radial, transparent centre → ~0.3 at corners.
   · Pauses when offscreen / tab hidden. DPR capped at 2.
   ============================================================ */
(() => {
  'use strict';

  const root = document.querySelector('.travora');
  const host = document.getElementById('cvhost');
  if (!root || !host) return;

  /* ---- asset URLs (resolve relative to this module) ---- */
  const IMG_PRIMARY  = new URL('../img/hero-el-nido.webp', import.meta.url).href;
  const IMG_FALLBACK = new URL('../img/hero.jpg',          import.meta.url).href;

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

  /* ---- image loading with onerror fallback swap ---- */
  const img = new Image();
  let imgOK = false;
  let triedFallback = false;
  let imgRevealT0 = 0;                 // performance.now() when image loaded
  const IMG_FADE = 0.8;                // seconds to fade the image in once loaded

  img.onload = () => {
    if (!img.naturalWidth) return;
    imgOK = true;
    imgRevealT0 = performance.now();
  };
  img.onerror = () => {
    if (!triedFallback) {
      triedFallback = true;
      img.src = IMG_FALLBACK;          // retry once with the jpg fallback
    } else {
      imgOK = false;                   // both failed: keep dark gradient
    }
  };
  img.src = IMG_PRIMARY;

  /* ---- cover-fit draw rect (returns dx/dy/dw/dh for given scale + offset) ---- */
  function coverRect(iw, ih, scale, ox, oy) {
    const ir = iw / ih;
    const cr = W / H;
    let dw, dh;
    if (ir > cr) { dh = H * scale; dw = dh * ir; }
    else         { dw = W * scale; dh = dw / ir; }
    const dx = (W - dw) / 2 + ox;
    const dy = (H - dh) / 2 + oy;
    return { dx, dy, dw, dh };
  }

  /* ---- state ---- */
  let mouse = { x: 0.5, y: 0.5, tx: 0.5, ty: 0.5 };
  let scrollProg = 0;
  let visible = true;
  let tabVisible = true;
  let last = performance.now();
  let firstFrame = true;

  /* ---- input: mouse parallax (±14px H, ±8px V, smoothed in loop) ---- */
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
    /* ---- 1. DARK GRADIENT BASE (never blank, even before image loads) ---- */
    const base = ctx.createLinearGradient(0, 0, 0, H);
    base.addColorStop(0,   '#0a1220');
    base.addColorStop(0.5, '#0c1424');
    base.addColorStop(1,   '#070d18');
    ctx.fillStyle = base;
    ctx.fillRect(0, 0, W, H);

    // image not ready yet: dark gradient is showing — nothing more to do
    if (!imgOK || !img.naturalWidth) return;

    const t = now * 0.001;

    /* ---- 2. KEN BURNS + SCROLL transform ---- */
    // Ken Burns: scale oscillates 1.05 → 1.12 → 1.05 over ~30s
    const kbCycle  = 30;
    const kbPhase  = (t % kbCycle) / kbCycle;                    // 0..1
    const kbOsc    = (1 - Math.cos(kbPhase * Math.PI * 2)) / 2;  // 0..1..0
    const kbScale  = 1.05 + 0.07 * kbOsc;                        // 1.05..1.12..1.05
    const kbDriftX = Math.sin(kbPhase * Math.PI * 2) * 6;        // tiny horizontal drift

    // scroll: +0.06 zoom over full scroll + slight downward pan
    const scrollScale = 1 + scrollProg * 0.06;
    const scrollPanY  = scrollProg * 10;

    // mouse parallax: ±14px H, ±8px V (mouse.x/y already smoothed in loop)
    const mx = (mouse.x - 0.5) * 28;   // ±14
    const my = (mouse.y - 0.5) * 16;   // ±8

    const scale = kbScale * scrollScale;
    const ox = kbDriftX + mx;
    const oy = scrollPanY + my;

    const r = coverRect(img.naturalWidth, img.naturalHeight, scale, ox, oy);

    // fade the image in over IMG_FADE seconds once loaded
    const sinceLoad = (now - imgRevealT0) / 1000;
    const alpha = clamp(sinceLoad / IMG_FADE, 0, 1);

    ctx.globalAlpha = alpha;
    ctx.drawImage(img, r.dx, r.dy, r.dw, r.dh);
    ctx.globalAlpha = 1;

    /* ---- 3. SCROLL DARKEN OVERLAY (up to 0.18 alpha) ---- */
    if (scrollProg > 0.001) {
      ctx.fillStyle = `rgba(4,8,16,${(scrollProg * 0.18).toFixed(3)})`;
      ctx.fillRect(0, 0, W, H);
    }

    /* ---- 4. VIGNETTE (soft radial, ~0.3 at corners) ---- */
    const vg = ctx.createRadialGradient(W * 0.5, H * 0.5, Math.min(W, H) * 0.30,
                                        W * 0.5, H * 0.5, Math.max(W, H) * 0.72);
    vg.addColorStop(0,   'rgba(0,0,0,0)');
    vg.addColorStop(0.7, 'rgba(0,0,0,0.10)');
    vg.addColorStop(1,   'rgba(0,0,0,0.30)');
    ctx.fillStyle = vg;
    ctx.fillRect(0, 0, W, H);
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
    mouse.x += (mouse.tx - mouse.x) * Math.min(1, dt * 5);
    mouse.y += (mouse.ty - mouse.y) * Math.min(1, dt * 5);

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
