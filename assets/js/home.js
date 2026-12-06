/* ============================================================
   ARCHIPELAGO & CO. — home.js
   Faithful vanilla port of the original hero behaviour:
   · 3D world loader (.travora → #cvhost, canvas-on / no3d states)
   · cabin + wind soundscape engine (jet-cabin.mp3 + Web Audio)
   · destinations pinned horizontal reel (desktop scroll-driven)
   The 3D scene itself lives in assets/travora/travora-world.js
   and drives .stage / .dot / #fill / #rp on scroll.
   ============================================================ */
(function () {
  'use strict';

  var root = document.querySelector('.travora');
  if (!root) return;

  /* ============================================================
     1 — 3D WORLD LOADER (canvas ready polling + fallbacks)
     ============================================================ */
  (function loadWorld() {
    var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    var conn = navigator.connection || {};
    if (reducedMotion || conn.saveData) {
      root.classList.add('no3d');
      return;
    }
    if (!document.getElementById('travora-world-script')) {
      var script = document.createElement('script');
      script.id = 'travora-world-script';
      script.type = 'module';
      /* Hero engine is chosen by admin (Site Settings → Hero Section).
         root[data-hero-engine] holds the filename for the selected style. */
      var heroEngine = root.getAttribute('data-hero-engine') || 'hero-scene.js';
      script.src = (document.querySelector('script[src*="home.js"]').src.split('/assets/')[0]) + '/assets/travora/' + heroEngine;
      /* Agar hero scene script load na ho (slow network / blocked),
         poster-sky fallback par switch karo — board kabhi stuck nahi rehta. */
      script.addEventListener('error', function () { root.classList.add('no3d'); });
      document.body.appendChild(script);
    }
    var marked = false;
    var markReady = function () {
      if (marked) return;
      marked = true;
      root.classList.add('canvas-on');
    };
    var poll = window.setInterval(function () {
      var c = root.querySelector('#c');
      if ((c && c.classList.contains('on')) || root.classList.contains('nogl')) {
        markReady();
        window.clearInterval(poll);
      }
    }, 180);
    window.setTimeout(function () { markReady(); window.clearInterval(poll); }, 10000);
  })();

  /* ============================================================
     1b — HERO UI SCROLL DRIVER (always-on, independent of 3D load)
     "Preparing your flight" phase mein bhi page scroll par respond
     kare — stage copy, route fill, dots, plane marker sab live.
     travora-world.js apna rAF driver baad mein take over karta hai.
     ============================================================ */
  (function heroScrollUi() {
    var hero = document.getElementById('hero');
    var stick = root.querySelector('.stick');
    var fill = document.getElementById('fill');
    var rp = document.getElementById('rp');
    var hd = document.getElementById('hd');
    var stages = Array.prototype.slice.call(root.querySelectorAll('.stage'));
    var dots = Array.prototype.slice.call(root.querySelectorAll('.dot'));
    if (!hero || !stick || !fill || !rp || !stages.length) return;
    var lastP = -1;
    var clamp = function (v, a, b) { return Math.min(b, Math.max(a, v)); };
    var prog = function () {
      var r = hero.getBoundingClientRect();
      return clamp(-r.top / Math.max(1, hero.offsetHeight - window.innerHeight), 0, 1);
    };
    var ui = function (p) {
      if (Math.abs(p - lastP) < 0.0005) return;
      lastP = p;
      var i = p < 0.3 ? 0 : p < 0.66 ? 1 : 2;
      stages.forEach(function (s, k) { s.classList.toggle('on', k === i); });
      fill.style.height = (p * 100) + '%';
      rp.style.top = (p * 100) + '%';
      dots.forEach(function (d, k) { d.classList.toggle('on', p >= k / 3 - 0.01); });
      stick.classList.toggle('go', p > 0.02);
      if (hd) hd.classList.toggle('solid', window.scrollY > window.innerHeight * 0.15);
    };
    var onScrollUi = function () { ui(prog()); };
    window.addEventListener('scroll', onScrollUi, { passive: true });
    window.addEventListener('resize', onScrollUi, { passive: true });
    ui(prog());
  })();

  /* ============================================================
     2 — FLIGHT SOUNDSCAPE ENGINE (cabin bed + scroll wind)
     Admin default ON/OFF: <body data-hero-audio="on|off">
     Browser autoplay policy: unmuted audio needs a REAL user
     gesture (tap / click / keypress). Engine strategy:
       · try full-sound autoplay on load — returning / engaged
         visitors hear the plane the moment the page OPENS
       · if blocked, keep the file rolling MUTED (always allowed)
         so the first gesture starts real sound with zero delay
       · the sound button pulses until audio truly starts, and its
         first press STARTS the sound (never mutes it first)
       · WebAudio graph is built ONLY inside a real gesture, so the
         media element is never silently routed into a suspended
         context (the old "sound works after mute→unmute" bug)
     ============================================================ */
  (function audioEngine() {
    var hero = root.querySelector('#hero');
    var audioDefault = (document.body.getAttribute('data-hero-audio') || 'on').toLowerCase();
    var HERO_SOUND_SRC = (document.querySelector('script[src*="home.js"]').src.split('/assets/')[0]) + '/assets/audio/jet-cabin.mp3';

    var audio = new Audio(HERO_SOUND_SRC);
    audio.loop = true;
    audio.preload = 'auto';
    audio.addEventListener('playing', function () {
      root.dataset.planePlaying = '1';
      if (!audio.muted && !muted && (!graphReady || (ctx && ctx.state === 'running'))) markStarted();
    });
    audio.addEventListener('pause', function () { delete root.dataset.planePlaying; });

    var ctx = null, master = null, cabinBus = null, windBus = null, windFilter = null;
    var graphReady = false, heroVisible = true, duckTimer = 0, destroyed = false;
    var windVel = 0, scrollLastT = 0, lastY = window.scrollY, tickLast = 0, windRaf = 0;
    var started = false; /* true once sound is audibly running */

    var no3d = root.classList.contains('no3d');
    var STORE_KEY = 'aco-plane-audio-v2';
    var muted = no3d;
    if (!muted) {
      /* Admin ki setting har fresh visit par WIN karti hai:
         · admin ON  → sound armed (pending first gesture)
         · admin OFF → silent; user can still start it via the button
         User ka in-visit toggle turant kaam karta hai. */
      muted = audioDefault === 'off';
    }

    /* Prestart right away: full-sound autoplay first (page-open sound
       for returning visitors); if the browser blocks it, restart
       MUTED so the file is loaded and rolling for an instant start. */
    function prestartMuted() {
      try {
        audio.muted = true;
        var mp = audio.play();
        if (mp && mp.catch) mp.catch(function () {});
      } catch (e) {}
    }
    if (!muted) {
      try {
        audio.muted = false;
        var preP = audio.play();
        if (preP && preP.then) preP.then(function () { markStarted(); }).catch(function () { prestartMuted(); });
        else if (audio.paused) prestartMuted();
      } catch (e) { prestartMuted(); }
    }

    function markStarted() {
      if (muted || audio.muted) return;
      if (!started) { started = true; applyState(); }
    }

    function applyState() {
      var btn = root.querySelector('.sound-btn');
      var st = muted ? 'off' : (started ? 'started' : 'pending');
      root.dataset.planeAudio = muted ? 'off' : 'on';
      root.dataset.sndState = st;
      if (btn) {
        btn.setAttribute('aria-pressed', String(!muted));
        btn.classList.toggle('awaiting', st === 'pending');
        btn.setAttribute('aria-label',
          muted ? 'Turn on flight and wind ambience'
                : (st === 'pending' ? 'Tap anywhere to start flight ambience' : 'Mute flight and wind ambience'));
      }
    }

    function noiseBuffer(ac) {
      var buf = ac.createBuffer(1, ac.sampleRate * 2, ac.sampleRate);
      var d = buf.getChannelData(0);
      for (var i = 0; i < d.length; i++) d[i] = (Math.random() * 2 - 1) * 0.6;
      return buf;
    }

    function buildGraph() {
      if (graphReady) return;
      var AC = window.AudioContext || window.webkitAudioContext;
      if (!AC) return;
      try {
        ctx = new AC();
        master = ctx.createGain();
        master.gain.value = 0;
        master.connect(ctx.destination);

        cabinBus = ctx.createGain();
        cabinBus.gain.value = 0;
        cabinBus.connect(master);

        var src = ctx.createMediaElementSource(audio);
        var bed = ctx.createGain();
        bed.gain.value = 1;
        src.connect(bed);
        bed.connect(cabinBus);

        var wind = ctx.createBufferSource();
        wind.buffer = noiseBuffer(ctx);
        wind.loop = true;
        windFilter = ctx.createBiquadFilter();
        windFilter.type = 'bandpass';
        windFilter.frequency.value = 320;
        windFilter.Q.value = 0.7;
        var windLP = ctx.createBiquadFilter();
        windLP.type = 'lowpass';
        windLP.frequency.value = 2200;
        windBus = ctx.createGain();
        windBus.gain.value = 0;
        wind.connect(windFilter);
        windFilter.connect(windLP);
        windLP.connect(windBus);
        windBus.connect(master);
        wind.start();

        graphReady = true;
      } catch (e) { /* graph unavailable — HTMLMediaElement fallback */ }
    }

    function ramp(kind, v, tc) {
      if (ctx && graphReady) {
        var node = kind === 'cabin' ? cabinBus : master;
        if (node) node.gain.setTargetAtTime(v, ctx.currentTime, tc);
      } else if (kind === 'cabin') {
        try { audio.volume = v; } catch (e) {}
      }
    }

    function wanted() { return !muted && !document.hidden; }

    function update() {
      if (destroyed) return;
      window.clearTimeout(duckTimer);
      if (wanted()) {
        if (started) buildGraph(); /* graph ONLY after a real gesture */
        if (ctx && ctx.state === 'suspended') ctx.resume().catch(function () {});
        if (heroVisible && audio.paused) audio.play().then(markStarted).catch(function () {});
        ramp('cabin', heroVisible ? 0.75 : 0, 0.55);
        ramp('master', 1, 0.2);
        if (!heroVisible) {
          duckTimer = window.setTimeout(function () {
            if (!heroVisible && !audio.paused) audio.pause();
          }, 2600);
        }
      } else {
        ramp('cabin', 0, 0.38);
        ramp('master', 0, 0.3);
        duckTimer = window.setTimeout(function () {
          if (!wanted()) audio.pause();
        }, 1800);
      }
    }

    function onBtn(ev) {
      return !!(ev.target && ev.target.closest && ev.target.closest('.sound-btn'));
    }

    /* First REAL user activation (tap / click / keypress) lifts everything.
       Button-originated events skip the global unlock so the button handler
       can decide between START and mute-toggle. */
    function unlock() {
      if (destroyed || muted) return;
      buildGraph();
      if (ctx && ctx.state === 'suspended') {
        var rp = ctx.resume();
        if (rp && rp.then) rp.then(function () {
          if (!audio.paused && !audio.muted) markStarted();
        }).catch(function () {});
      }
      audio.muted = false; /* safe: only called inside a user gesture */
      if (heroVisible && audio.paused) {
        audio.play().then(markStarted).catch(function () {});
      } else if (!audio.paused) {
        markStarted();
      }
      update();
    }
    window.addEventListener('pointerdown', function (ev) { if (!onBtn(ev)) unlock(); }, { capture: true, passive: true });
    window.addEventListener('touchstart', function (ev) { if (!onBtn(ev)) unlock(); }, { capture: true, passive: true });
    window.addEventListener('touchend', function (ev) { if (!onBtn(ev)) unlock(); }, { capture: true, passive: true });
    window.addEventListener('click', function (ev) { if (!onBtn(ev)) unlock(); }, { capture: true, passive: true });
    window.addEventListener('keydown', unlock);
    window.addEventListener('wheel', unlock, { passive: true });

    function onScroll() {
      var now = performance.now();
      var dt = Math.max(0.016, (now - scrollLastT) / 1000);
      scrollLastT = now;
      var y = window.scrollY;
      if (dt > 0) windVel = Math.max(windVel, Math.abs(y - lastY) / dt);
      lastY = y;
    }
    scrollLastT = performance.now();
    window.addEventListener('scroll', onScroll, { passive: true });

    function windTick() {
      windRaf = requestAnimationFrame(windTick);
      if (destroyed) return;
      var now = performance.now();
      var dt = Math.min(0.1, Math.max(0.008, now - tickLast) / 1000);
      tickLast = now;
      windVel *= Math.exp(-3.4 * dt);
      if (windVel < 6) windVel = 0;
      root.dataset.windVel = String(Math.round(windVel));
      if (!graphReady || !ctx || !windBus || !windFilter) return;
      var norm = Math.min(1, windVel / 2400);
      var target = wanted() ? norm * (heroVisible ? 0.2 : 0.32) : 0;
      var t = ctx.currentTime;
      windBus.gain.setTargetAtTime(target, t, 0.09);
      windFilter.frequency.setTargetAtTime(240 + 880 * norm, t, 0.12);
      if (target > 0.045) root.dataset.windActive = '1';
      else delete root.dataset.windActive;
    }
    windRaf = requestAnimationFrame(windTick);

    if (hero && 'IntersectionObserver' in window) {
      var io = new IntersectionObserver(function (entries) {
        heroVisible = entries[0].isIntersecting;
        update();
      }, { rootMargin: '60px' });
      io.observe(hero);
    }

    document.addEventListener('visibilitychange', update);

    var soundBtn = root.querySelector('.sound-btn');
    if (soundBtn) {
      soundBtn.addEventListener('click', function () {
        /* Pehli press jab sound abhi start nahi hua: START karo — mute nahi. */
        if (!muted && !started) {
          unlock();
          if (!started && !audio.paused && !audio.muted) markStarted();
          applyState();
          update();
          return;
        }
        muted = !muted;
        try { localStorage.setItem(STORE_KEY, muted ? 'off' : 'on'); } catch (e) {}
        applyState();
        if (!muted) { audio.muted = false; unlock(); }
        update();
      });
    }

    applyState();
    update();
  })();

  /* ============================================================
     3 — DESTINATIONS PINNED REEL (desktop, scroll-driven)
     Vanilla port of the framer-motion useScroll/useSpring track.
     ============================================================ */
  (function destinationsReel() {
    var reel = document.querySelector('[data-reel]');
    var track = document.querySelector('[data-reel-track]');
    var fill = document.querySelector('[data-reel-fill]');
    if (!reel || !track) return;
    if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;

    var shift = 0;
    var current = 0;
    var target = 0;
    var raf = 0;

    function isDesktop() { return window.matchMedia('(min-width: 1024px)').matches; }

    function measure() {
      shift = Math.max(0, track.scrollWidth - window.innerWidth + 64);
    }
    function onScroll() {
      if (!isDesktop()) return;
      var rect = reel.getBoundingClientRect();
      var total = reel.offsetHeight - window.innerHeight;
      var progress = total > 0 ? Math.min(1, Math.max(0, -rect.top / total)) : 0;
      target = progress;
    }
    function tick() {
      raf = requestAnimationFrame(tick);
      // spring smoothing (stiffness 90, damping 26 approximation)
      current += (target - current) * 0.14;
      if (Math.abs(target - current) < 0.0005) current = target;
      var x = -current * shift;
      track.style.transform = 'translate3d(' + x.toFixed(2) + 'px, 0, 0)';
      if (fill) fill.style.width = (current * 100).toFixed(2) + '%';
    }
    measure();
    var t = setTimeout(measure, 400);
    window.addEventListener('resize', function () { measure(); });
    window.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
    tick();
  })();
})();
