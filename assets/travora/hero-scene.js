/* ============================================================
   ARCHIPELAGO & CO. — hero-scene.js  (Scroll-Scrubbed Video Flight)
   ============================================================
   Uses the ACTUAL supplied flight video (assets/hero-pano/flight.mp4),
   scrubbed by scroll: scroll DOWN = forward, scroll UP = backward.

   BUTTERY-SMOOTH TECHNIQUE — no live seeking at scrub time:
   On load we PRE-DECODE every frame of the video into an ImageBitmap
   array. Scrubbing then just picks frames[i] and drawImage()s it —
   zero currentTime seeks, zero decoder stalls, zero "jhatka". The
   frame index eases toward the scroll target so it glides like butter,
   and stops cleanly the instant scrolling settles.

   Why this fixes the lag/jerk you saw:
   · Setting <video>.currentTime is an async seek (10–100ms+, keyframe
     dependent) — doing that per scroll frame caused the stutter and the
     jerky stop. We don't seek at scrub time at all anymore.
   · drawImage(ImageBitmap) is ~sub-millisecond, GPU-backed, and never
     blocks → 60fps glide with no dropped frames.
   · Full preload + frame extraction happen once, up front, behind a
     progress bar. After that, scrubbing is free.

   Frames are extracted at the video's native resolution (HD) with
   high-quality smoothing, so the hero stays sharp.

   Painted to a canvas (#c) so the site loader contract still works.
   ============================================================ */
(() => {
  'use strict';

  const root = document.querySelector('.travora');
  const host = document.getElementById('cvhost');
  if (!root || !host) return;

  const VIDEO_SRC = new URL('../hero-pano/flight.mp4', import.meta.url).href;
  const POSTER_SRC = new URL('../hero-pano/flight-poster.jpg', import.meta.url).href;
  const EXTRACT_FPS = 12;                 // frames per second to pre-decode

  /* ---- canvas (loader contract) ---- */
  const canvas = document.createElement('canvas');
  canvas.id = 'c';
  host.appendChild(canvas);
  const ctx = canvas.getContext('2d', { alpha: false });
  ctx.imageSmoothingEnabled = true;
  ctx.imageSmoothingQuality = 'high';

  let W = 1280, H = 720, dpr = 1, portraitMode = false;
  function resize() {
    const vw = video.videoWidth || 1280;
    const vh = video.videoHeight || 720;
    const videoAspect = vw / vh;
    const r = host.getBoundingClientRect();
    const hostAspect = r.width / Math.max(1, r.height);
    portraitMode = hostAspect < videoAspect;     /* portrait/narrow = mobile */

    canvas.style.width = '100%';
    canvas.style.height = '100%';
    ctx.imageSmoothingEnabled = true;
    ctx.imageSmoothingQuality = 'high';

    if (portraitMode) {
      /* PORTRAIT (mobile): hero-sized canvas; drawFrame does a CLAMPED cover
         that keeps ≥58% of the video width visible so the plane's wings stay
         in frame, with dark letterbox top/bottom. Video is downscaled → crisp. */
      dpr = Math.min(1.5, window.devicePixelRatio || 1);
      canvas.width  = Math.max(1, Math.round(r.width * dpr));
      canvas.height = Math.max(1, Math.round(r.height * dpr));
      canvas.style.objectFit = 'fill';            /* we letterbox ourselves */
    } else {
      /* LANDSCAPE (desktop): canvas = video NATIVE → drawImage is 1:1 (crisp),
         CSS object-fit:cover fills the hero with minimal crop. */
      canvas.width  = vw;
      canvas.height = vh;
      canvas.style.objectFit = 'cover';
    }
    W = canvas.width; H = canvas.height;
    paintCurrent();
  }
  window.addEventListener('resize', resize, { passive: true });
  window.addEventListener('orientationchange', resize, { passive: true });

  /* ---- our own loading bar (independent of the site .board) ---- */
  const bar = document.createElement('div');
  bar.style.cssText = 'position:absolute;left:0;bottom:0;height:3px;width:0;background:linear-gradient(90deg,#f7a97c,#fff);z-index:5;transition:width .12s ease;box-shadow:0 0 12px rgba(255,200,140,.7)';
  host.appendChild(bar);

  /* ---- video element (off-DOM; used only to source frames) ---- */
  const video = document.createElement('video');
  video.src = VIDEO_SRC;
  video.muted = true;
  video.playsInline = true;
  video.preload = 'auto';
  video.style.cssText = 'position:fixed;left:-99999px;top:0;width:1280px;height:720px;opacity:0.01;pointer-events:none;';
  document.body.appendChild(video);

  const hasCIB = typeof createImageBitmap === 'function';

  /* ---- helpers ---- */
  const clamp = (v, a, b) => Math.min(b, Math.max(a, v));

  let duration = 0;
  let frames = [];          // ImageBitmap[]
  let revealed = false;
  let displayFrame = 0;
  let lastDrawnIdx = -1;
  let posterImg = null;     // instant first-frame poster (shown before video frames are ready)

  /* INSTANT POSTER: a tiny JPEG of the first frame (94KB) loads in a blink
     and is painted to the canvas the moment it arrives — so the hero
     background appears essentially instantly when the site opens, instead
     of staying blank for the ~5s it takes to download + extract the video. */
  const poster = new Image();
  poster.onload = () => {
    posterImg = poster;
    reveal();              /* show the canvas with the poster immediately */
  };
  poster.src = POSTER_SRC;

  function reveal() {
    if (revealed) return;
    revealed = true;
    canvas.classList.add('on');
    root.classList.add('canvas-on');
    paintCurrent();
  }

  function drawFrame(bmp) {
    if (!bmp) return;
    try {
      if (!portraitMode) {
        /* landscape: 1:1 at video native (crispest) */
        ctx.drawImage(bmp, 0, 0, canvas.width, canvas.height);
      } else {
        /* portrait mobile: clamped cover — guarantee ≥85% of the video width
           stays visible (plane's wings stay in frame), letterbox the rest
           with the dark hero backdrop. */
        const cw = canvas.width, ch = canvas.height;
        const vw = bmp.width, vh = bmp.height;
        ctx.fillStyle = '#0a0f1a';
        ctx.fillRect(0, 0, cw, ch);
        const coverScale = Math.max(cw / vw, ch / vh);
        const MIN_VISIBLE = 0.85;                 /* min fraction of video width visible — wings fully in frame with margin */
        let scale = coverScale;
        if (cw / (scale * vw) < MIN_VISIBLE) {
          scale = cw / (MIN_VISIBLE * vw);        /* zoom out so wings fit */
        }
        const dw = vw * scale, dh = vh * scale;
        const dx = (cw - dw) / 2, dy = (ch - dh) / 2;
        ctx.drawImage(bmp, dx, dy, dw, dh);
      }
    } catch (e) {}
  }
  function paintCurrent() {
    /* Video frames ready → scrub with them. Otherwise show the instant poster
       (if loaded) so the bg is never blank while the video extracts. */
    if (frames.length) {
      drawFrame(frames[clamp(Math.round(displayFrame), 0, frames.length - 1)]);
    } else if (posterImg) {
      drawFrame(posterImg);
    }
  }

  /* ---- PLAY-BASED frame extraction (reliable, no seeking) ----
     We play the video through once (muted, 2× speed) and capture each
     presented frame via requestVideoFrameCallback. This avoids every
     problem with seeking (keyframe snapping, seek/stale-frame races,
     duplicate captures) — the decoder hands us the real frames in order. */
  const hasRVFC = typeof video.requestVideoFrameCallback === 'function';

  function fullyBuffered() {
    try {
      const b = video.buffered;
      if (!b || b.length === 0) return false;
      return b.end(b.length - 1) >= (duration || video.duration) - 0.1;
    } catch (e) { return false; }
  }

  function startExtraction() {
    if (!hasCIB) { reveal(); try { bar.remove(); } catch (e) {} return; }   // fallback: no extraction
    const n = Math.max(2, Math.round(duration * EXTRACT_FPS));
    const interval = duration / n;     // media-time between captures
    frames = new Array(n);
    let nextT = 0;
    let captured = 0;
    let done = false;

    const finish = () => {
      if (done) return; done = true;
      try { video.pause(); } catch (e) {}
      // drop any nulls (failed captures) and compact
      frames = frames.filter(Boolean);
      bar.style.width = '100%';
      reveal();
      window.setTimeout(() => { bar.style.opacity = '0'; }, 400);
      window.setTimeout(() => { try { bar.remove(); } catch (e) {} }, 900);
    };

    const captureAt = (idx) => {
      createImageBitmap(video).then((bmp) => {
        frames[idx] = bmp;
        bar.style.width = ((captured / n) * 100).toFixed(1) + '%';
        if (idx === 0) reveal();                       // show first frame immediately
      }).catch(() => {});
    };

    if (hasRVFC) {
      const onFrame = (now, metadata) => {
        if (done) return;
        video.requestVideoFrameCallback(onFrame);
        const t = metadata.mediaTime;
        while (t >= nextT - 1e-6 && captured < n) {
          captureAt(captured);
          captured++;
          nextT += interval;
        }
        if (metadata.mediaTime >= duration - 0.05 || captured >= n) finish();
      };
      video.requestVideoFrameCallback(onFrame);
    } else {
      // fallback: sample currentTime on rAF
      const tick = () => {
        if (done) return;
        const t = video.currentTime;
        while (t >= nextT - 1e-6 && captured < n) {
          captureAt(captured);
          captured++;
          nextT += interval;
        }
        if (captured >= n || t >= duration - 0.05) { finish(); return; }
        requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    }

    try { video.playbackRate = 4; } catch (e) {}        // 4× → extraction finishes in ~2s
    video.play().catch(() => {});
    window.setTimeout(finish, (duration / 4) * 1000 + 4000);  // safety
  }

  let extractionStarted = false;
  let bufferPoll = 0;
  function ensureStart() {
    if (duration <= 0) {
      duration = video.duration || 0;
      if (duration > 0) resize();
    }
    if (duration <= 0 || extractionStarted) return;
    if (fullyBuffered() || video.readyState >= 4) {
      extractionStarted = true;
      window.clearTimeout(bufferPoll);
      startExtraction();
    } else {
      window.clearTimeout(bufferPoll);
      bufferPoll = window.setTimeout(ensureStart, 200);   // keep waiting for full buffer
    }
  }
  video.addEventListener('loadedmetadata', ensureStart);
  video.addEventListener('durationchange', ensureStart);
  video.addEventListener('progress', ensureStart);
  video.addEventListener('canplaythrough', ensureStart);
  if (video.readyState >= 1) ensureStart();
  /* (No priming play/pause here — it conflicts with extraction's play().
     Extraction plays the video itself, muted, which autoplay allows.) */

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

  /* ---- scrub loop: ease the frame index, draw the nearest frame ----
     No seeking here — just drawImage(frames[idx]). That's the whole
     point: instant, GPU-backed, never blocks, 60fps glide. */
  function step(now) {
    requestAnimationFrame(step);
    if (!visible || !tabVisible) { last = now; return; }
    const dt = Math.min(0.05, (now - last) / 1000);
    last = now;
    updateScroll();
    if (!frames.length) return;

    const target = scrollProg * (frames.length - 1);
    /* frame-rate-independent ease (~9/s). Hard scroll = big gap = fast
       catch-up = teez; gentle scroll = slow glide. Stops cleanly. */
    const ease = 1 - Math.exp(-dt * 9);
    displayFrame += (target - displayFrame) * ease;

    const idx = clamp(Math.round(displayFrame), 0, frames.length - 1);
    if (idx !== lastDrawnIdx) {
      drawFrame(frames[idx]);
      lastDrawnIdx = idx;
    }
  }

  resize();
  requestAnimationFrame(step);
})();
