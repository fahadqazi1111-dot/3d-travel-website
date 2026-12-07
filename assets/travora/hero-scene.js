/* ============================================================
   ARCHIPELAGO & CO. — hero-scene.js  (Scroll-Scrubbed Sprite Flight)
   ============================================================
   Scrubs the flight via a PRE-GENERATED SPRITE SHEET:
     · assets/hero-pano/flight-sprite.jpg  (96 frames, 12×8 grid, 960×540)

   Why a sprite sheet (not the <video> element):
   · NO re-extraction on every page reload — the sprite is a static image
     the browser HTTP-caches, so scrubbing is available the moment it loads.
   · NO <video>.play()/requestVideoFrameCallback dependency → can't get
     stuck if autoplay is blocked or rvfc doesn't fire.
   · Scrubbing = drawImage(sprite, srcX, srcY, ...) → instant, GPU-backed,
     buttery smooth (the eased frame index glides; no seeking at all).

   A tiny poster (flight-poster.jpg, 94KB) is painted instantly while the
   sprite loads, so the background is never blank.
   ============================================================ */
(() => {
  'use strict';

  const root = document.querySelector('.travora');
  const host = document.getElementById('cvhost');
  if (!root || !host) return;

  const SPRITE_SRC = new URL('../hero-pano/flight-sprite.jpg', import.meta.url).href;
  const POSTER_SRC = new URL('../hero-pano/flight-poster.jpg', import.meta.url).href;
  const COLS = 12, ROWS = 8;              /* sprite grid → 96 frames */
  const FRAME_W = 1280, FRAME_H = 720;    /* per-frame size in the sprite (native HD) */
  const TOTAL = COLS * ROWS;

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
    portraitMode = hostAspect < (FRAME_W / FRAME_H);   /* portrait = mobile */
    canvas.style.width = '100%';
    canvas.style.height = '100%';
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';
    if (portraitMode) {
      /* mobile: hero-sized canvas; drawFrame letterboxes manually */
      const dpr = Math.min(1.5, window.devicePixelRatio || 1);
      canvas.width  = Math.max(1, Math.round(r.width * dpr));
      canvas.height = Math.max(1, Math.round(r.height * dpr));
      canvas.style.objectFit = 'fill';
    } else {
      /* desktop: canvas = frame native → 1:1 drawImage (crisp) */
      canvas.width  = FRAME_W;
      canvas.height = FRAME_H;
      canvas.style.objectFit = 'cover';
    }
    paintCurrent();
  }
  window.addEventListener('resize', resize, { passive: true });
  window.addEventListener('orientationchange', resize, { passive: true });

  /* ---- "Preparing Your Flight" loader (shows until the sprite is ready) ----
     A tasteful, responsive little animation: a plane flies along a dashed
     flight path above the label. Fades out the moment scrubbing goes live. */
  const loader = document.createElement('div');
  loader.className = 'hero-flight-loader';
  loader.innerHTML =
    '<div class="hero-flight-track"><svg class="hero-flight-plane" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 2l2.2 7.5L22 14v2l-7.8-2.2L13 20l2 1.5V23l-3-1-3 1v-1.5L11 20l-1.2-6.2L2 16v-2l7.8-4.5z"/></svg></div>' +
    '<span class="hero-flight-label">Preparing Your Flight</span>';
  loader.style.cssText = 'position:absolute;left:50%;bottom:18%;transform:translateX(-50%);display:flex;flex-direction:column;align-items:center;gap:10px;z-index:6;pointer-events:none;transition:opacity .6s ease;color:rgba(255,255,255,.92);text-shadow:0 2px 12px rgba(0,0,0,.6)';
  const track = loader.querySelector('.hero-flight-track');
  const plane = loader.querySelector('.hero-flight-plane');
  const label = loader.querySelector('.hero-flight-label');
  track.style.cssText = 'position:relative;width:140px;height:18px;border-top:2px dashed rgba(255,255,255,.4)';
  plane.style.cssText = 'position:absolute;top:-10px;left:0;width:20px;height:20px;color:#ffd394;filter:drop-shadow(0 0 6px rgba(255,180,90,.7))';
  label.style.cssText = 'font-size:.72rem;font-weight:700;letter-spacing:.28em;text-transform:uppercase;opacity:.9';
  host.appendChild(loader);
  /* fly the plane along the dashed path, looping */
  plane.animate(
    [{ transform: 'translateX(0)' }, { transform: 'translateX(124px)' }],
    { duration: 1800, iterations: Infinity, easing: 'cubic-bezier(.4,0,.6,1)' }
  );
  const loaderStart = performance.now();
  let loaderHidden = false;
  function hideLoader() {
    if (loaderHidden) return;
    /* Keep the animation on screen for a brief, consistent intro moment so
       the "Preparing Your Flight" beat always reads — even when the sprite
       is already cached and scrubbing is live underneath. */
    const elapsed = performance.now() - loaderStart;
    if (elapsed < 800) { window.setTimeout(hideLoader, 800 - elapsed); return; }
    loaderHidden = true;
    loader.style.opacity = '0';
    window.setTimeout(() => { try { loader.remove(); } catch (e) {} }, 650);
  }

  /* ---- helpers ---- */
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));
  const MIN_VISIBLE = 0.85;   /* min fraction of frame width visible on mobile (wings in frame) */

  /* ---- poster (instant bg while sprite loads) + sprite sheet ---- */
  let posterImg = null;
  let sprite = null;
  let revealed = false;
  let displayFrame = 0;
  let lastDrawnIdx = -1;

  const poster = new Image();
  poster.onload = () => { posterImg = poster; reveal(); };
  poster.src = POSTER_SRC;

  const spriteImg = new Image();
  spriteImg.onload = () => {
    sprite = spriteImg;
    reveal();
    hideLoader();           /* sprite ready → scrubbing live → fade out the loader */
  };
  spriteImg.onerror = hideLoader;   /* if the sprite fails, don't leave the loader up */
  spriteImg.src = SPRITE_SRC;
  /* safety: never let the loader stay more than 8s (e.g. slow connection) */
  window.setTimeout(hideLoader, 8000);

  function reveal() {
    if (revealed) return;
    revealed = true;
    canvas.classList.add('on');
    root.classList.add('canvas-on');
    paintCurrent();
  }

  /* draw an arbitrary image cover-fit (used for the poster fallback) */
  function drawCover(img) {
    const cw = canvas.width, ch = canvas.height;
    if (!portraitMode) {
      ctx.drawImage(img, 0, 0, cw, ch);
    } else {
      ctx.fillStyle = '#0a0f1a';
      ctx.fillRect(0, 0, cw, ch);
      const coverScale = Math.max(cw / img.width, ch / img.height);
      let scale = coverScale;
      if (cw / (scale * img.width) < MIN_VISIBLE) scale = cw / (MIN_VISIBLE * img.width);
      const dw = img.width * scale, dh = img.height * scale;
      ctx.drawImage(img, (cw - dw) / 2, (ch - dh) / 2, dw, dh);
    }
  }

  /* draw frame `idx` from the sprite sheet */
  function drawFrame(idx) {
    if (!sprite) { if (posterImg) drawCover(posterImg); return; }
    const col = idx % COLS;
    const row = Math.floor(idx / COLS);
    const sx = col * FRAME_W;
    const sy = row * FRAME_H;
    if (!portraitMode) {
      /* desktop: 1:1 (canvas is frame-native) */
      ctx.drawImage(sprite, sx, sy, FRAME_W, FRAME_H, 0, 0, canvas.width, canvas.height);
    } else {
      /* mobile: clamped cover (wings in frame, dark letterbox) */
      const cw = canvas.width, ch = canvas.height;
      ctx.fillStyle = '#0a0f1a';
      ctx.fillRect(0, 0, cw, ch);
      const coverScale = Math.max(cw / FRAME_W, ch / FRAME_H);
      let scale = coverScale;
      if (cw / (scale * FRAME_W) < MIN_VISIBLE) scale = cw / (MIN_VISIBLE * FRAME_W);
      const dw = FRAME_W * scale, dh = FRAME_H * scale;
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

  /* ---- scrub loop: ease the frame index, draw the nearest frame ---- */
  function step(now) {
    requestAnimationFrame(step);
    if (!visible || !tabVisible) { last = now; return; }
    const dt = Math.min(0.05, (now - last) / 1000);
    last = now;
    updateScroll();
    if (!sprite) return;                 /* still loading — poster holds */
    const target = scrollProg * (TOTAL - 1);
    const ease = 1 - Math.exp(-dt * 10); /* frame-rate-independent glide */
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
