/* ============================================================
   ARCHIPELAGO & CO. — hero-scene.js  (Scroll-Scrubbed Sprite Flight)
   ============================================================
   Scrubs the flight via a PRE-GENERATED SPRITE SHEET:
     · assets/hero-pano/flight-sprite.jpg  (64 frames, 8×8 grid, 1280×720)

   Why a sprite sheet (not the <video> element):
   · NO re-extraction on every page reload — the sprite is a static image
     the browser HTTP-caches, so scrubbing is available the moment it loads.
   · NO <video>.play()/requestVideoFrameCallback dependency → can't get
     stuck if autoplay is blocked or rvfc doesn't fire.
   · Scrubbing = drawImage(sprite, srcX, srcY, ...) → instant, buttery.

   The canvas renders at the live viewport resolution (× dpr) so the
   1280×720 frames are drawn cover-fit with high-quality smoothing —
   crispest possible for a 720p source (no CSS upscale blur).

   A premium "Preparing Your Flight" loader shows until the sprite is
   fully loaded, then fades out. A tiny 94KB poster paints instantly
   behind it so the background is never blank.
   ============================================================ */
(() => {
  'use strict';

  const root = document.querySelector('.travora');
  const host = document.getElementById('cvhost');
  if (!root || !host) return;

  /* Asset URLs come from cache-busted data attributes (set by index.php with
     ?v=asset_v) so a stale browser cache can never serve an old sprite/JS —
     the bug that tiled the sprite sheet on Hostinger. */
  const SPRITE_SRC = root.getAttribute('data-sprite-url') || new URL('../hero-pano/flight-sprite.jpg', import.meta.url).href;
  const POSTER_SRC = root.getAttribute('data-poster-url') || new URL('../hero-pano/flight-poster.jpg', import.meta.url).href;
  const COLS = 8, ROWS = 6;               /* sprite grid → 48 frames */
  const FRAME_W = 1280, FRAME_H = 720;    /* per-frame size (native HD) */
  const TOTAL = COLS * ROWS;
  const MIN_VISIBLE = 0.85;               /* mobile: min frame-width visible (wings in frame) */

  /* ---- canvas (loader contract) ---- */
  const canvas = document.createElement('canvas');
  canvas.id = 'c';
  host.appendChild(canvas);
  const ctx = canvas.getContext('2d', { alpha: false });
  ctx.imageSmoothingEnabled = true;
  ctx.imageSmoothingQuality = 'high';

  let portraitMode = false;
  function resize() {
    const r = host.getBoundingClientRect();
    const hostAspect = r.width / Math.max(1, r.height);
    portraitMode = hostAspect < (FRAME_W / FRAME_H);
    const dpr = Math.min(2, window.devicePixelRatio || 1);
    /* Canvas at live viewport resolution → drawImage cover-fits the frame
       with high-quality smoothing (no separate CSS upscale = crisper). */
    canvas.width  = Math.max(1, Math.round(r.width * dpr));
    canvas.height = Math.max(1, Math.round(r.height * dpr));
    canvas.style.width = '100%';
    canvas.style.height = '100%';
    canvas.style.objectFit = 'fill';
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';
    paintCurrent();
  }
  window.addEventListener('resize', resize, { passive: true });
  window.addEventListener('orientationchange', resize, { passive: true });

  /* ---- premium "Preparing Your Flight" loader (until sprite fully loads) ---- */
  const styleTag = document.createElement('style');
  styleTag.textContent =
    '@keyframes hfl-fly{0%{transform:translateX(-22px);opacity:0}15%{opacity:1}85%{opacity:1}100%{transform:translateX(182px);opacity:0}}' +
    '@keyframes hfl-pulse{0%,100%{opacity:.55}50%{opacity:1}}' +
    '@keyframes hfl-glow{0%,100%{filter:drop-shadow(0 0 4px rgba(255,180,90,.45))}50%{filter:drop-shadow(0 0 11px rgba(255,180,90,.9))}}';
  document.head.appendChild(styleTag);

  const loader = document.createElement('div');
  loader.innerHTML =
    '<div class="hfl-track"></div>' +
    '<svg class="hfl-plane" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2l2.2 7.5L22 14v2l-7.8-2.2L13 20l2 1.5V23l-3-1-3 1v-1.5L11 20l-1.2-6.2L2 16v-2l7.8-4.5z"/></svg>' +
    '<span class="hfl-label">Preparing Your Flight</span>';
  loader.style.cssText =
    'position:absolute;left:50%;bottom:24%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:14px;z-index:6;pointer-events:none;transition:opacity .6s ease';
  const track = loader.querySelector('.hfl-track');
  track.style.cssText = 'position:relative;width:180px;height:2px;border-radius:2px;background:linear-gradient(90deg,rgba(255,255,255,0) 0%,rgba(255,255,255,.45) 50%,rgba(255,255,255,0) 100%);box-shadow:0 0 12px rgba(255,200,140,.25)';
  const planeEl = loader.querySelector('.hfl-plane');
  planeEl.style.cssText = 'position:absolute;top:-12px;left:0;width:22px;height:22px;color:#ffd394;animation:hfl-fly 2.1s cubic-bezier(.4,0,.6,1) infinite,hfl-glow 2.1s ease-in-out infinite';
  const labelEl = loader.querySelector('.hfl-label');
  labelEl.style.cssText = 'font-size:.7rem;font-weight:600;letter-spacing:.32em;text-transform:uppercase;color:rgba(255,255,255,.92);text-shadow:0 2px 12px rgba(0,0,0,.7);animation:hfl-pulse 2.4s ease-in-out infinite';
  host.appendChild(loader);

  const loaderStart = performance.now();
  let loaderHidden = false;
  function hideLoader() {
    if (loaderHidden) return;
    const elapsed = performance.now() - loaderStart;
    /* brief floor so the loader never flashes as a glitch on cached loads */
    if (elapsed < 450) { window.setTimeout(hideLoader, 450 - elapsed); return; }
    loaderHidden = true;
    loader.style.opacity = '0';
    window.setTimeout(() => { try { loader.remove(); styleTag.remove(); } catch (e) {} }, 650);
  }

  /* ---- helpers ---- */
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

  /* ---- poster (instant bg) + sprite sheet ---- */
  let posterImg = null;
  let sprite = null;
  let revealed = false;
  let displayFrame = 0;
  let lastDrawnIdx = -1;

  const poster = new Image();
  poster.onload = () => { posterImg = poster; reveal(); };
  poster.src = POSTER_SRC;

  const spriteImg = new Image();
  spriteImg.onload = () => { sprite = spriteImg; reveal(); hideLoader(); };
  spriteImg.onerror = hideLoader;
  spriteImg.src = SPRITE_SRC;
  window.setTimeout(hideLoader, 10000);   /* safety: never trap the loader */

  function reveal() {
    if (revealed) return;
    revealed = true;
    canvas.classList.add('on');
    root.classList.add('canvas-on');
    paintCurrent();
  }

  /* cover-fit draw of any source image/bitmap into the viewport-sized canvas */
  function drawCover(img) {
    const cw = canvas.width, ch = canvas.height;
    if (!portraitMode) {
      const s = Math.max(cw / img.width, ch / img.height);
      const dw = img.width * s, dh = img.height * s;
      ctx.drawImage(img, (cw - dw) / 2, (ch - dh) / 2, dw, dh);
    } else {
      ctx.fillStyle = '#0a0f1a';
      ctx.fillRect(0, 0, cw, ch);
      const coverScale = Math.max(cw / img.width, ch / img.height);
      let s = coverScale;
      if (cw / (s * img.width) < MIN_VISIBLE) s = cw / (MIN_VISIBLE * img.width);
      const dw = img.width * s, dh = img.height * s;
      ctx.drawImage(img, (cw - dw) / 2, (ch - dh) / 2, dw, dh);
    }
  }

  function drawFrame(idx) {
    if (!sprite) { if (posterImg) drawCover(posterImg); return; }
    const col = idx % COLS;
    const row = Math.floor(idx / COLS);
    const sx = col * FRAME_W;
    const sy = row * FRAME_H;
    const cw = canvas.width, ch = canvas.height;
    if (!portraitMode) {
      const s = Math.max(cw / FRAME_W, ch / FRAME_H);
      const dw = FRAME_W * s, dh = FRAME_H * s;
      ctx.drawImage(sprite, sx, sy, FRAME_W, FRAME_H, (cw - dw) / 2, (ch - dh) / 2, dw, dh);
    } else {
      ctx.fillStyle = '#0a0f1a';
      ctx.fillRect(0, 0, cw, ch);
      const coverScale = Math.max(cw / FRAME_W, ch / FRAME_H);
      let s = coverScale;
      if (cw / (s * FRAME_W) < MIN_VISIBLE) s = cw / (MIN_VISIBLE * FRAME_W);
      const dw = FRAME_W * s, dh = FRAME_H * s;
      ctx.drawImage(sprite, sx, sy, FRAME_W, FRAME_H, (cw - dw) / 2, (ch - dh) / 2, dw, dh);
    }
  }

  function paintCurrent() {
    if (sprite) {
      drawFrame(clamp(Math.round(displayFrame), 0, TOTAL - 1));
    } else if (posterImg) {
      drawCover(posterImg);
    }
  }

  /* ---- state ---- */
  let scrollProg = 0;
  let visible = true;
  let tabVisible = true;
  let last = performance.now();

  const hero = document.getElementById('hero');
  function updateScroll() {
    if (!hero) return;
    const r = hero.getBoundingClientRect();
    scrollProg = clamp(-r.top / Math.max(1, hero.offsetHeight - window.innerHeight), 0, 1);
  }
  window.addEventListener('scroll', updateScroll, { passive: true });
  updateScroll();

  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((es) => { visible = es[0].isIntersecting; }, { rootMargin: '120px' });
    io.observe(host);
  }
  document.addEventListener('visibilitychange', () => { tabVisible = !document.hidden; });

  /* ---- scrub loop ---- */
  function step(now) {
    requestAnimationFrame(step);
    if (!visible || !tabVisible) { last = now; return; }
    const dt = Math.min(0.05, (now - last) / 1000);
    last = now;
    updateScroll();
    if (!sprite) return;
    const target = scrollProg * (TOTAL - 1);
    const ease = 1 - Math.exp(-dt * 10);
    displayFrame += (target - displayFrame) * ease;
    const idx = clamp(Math.round(displayFrame), 0, TOTAL - 1);
    if (idx !== lastDrawnIdx) {
      drawFrame(idx);
      lastDrawnIdx = idx;
    }
  }

  resize();
  requestAnimationFrame(step);
})();
