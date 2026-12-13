/* ============================================================
   ARCHIPELAGO & CO. — main.js (all pages)
   Burger menu, reveal-on-scroll, FAQ accordion, lazy videos,
   day-by-day bottom sheets, enquiry form + toasts.
   ============================================================ */
(function () {
  'use strict';

  var reducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* i18n: footer.php window.ACO_I18N inject karta hai (current language ke
     JS strings). Missing key par English fallback. */
  function t(key, fallback) {
    var d = window.ACO_I18N || {};
    return (d[key] && d[key] !== '') ? d[key] : fallback;
  }

  /* ---------------- burger menu ----------------
     Binds on ALL pages (home included). travora-world.js also toggles
     #hd.open when its 3D world is active — the state-sync below keeps a
     double handler from cancelling itself: if another handler already
     flipped the class this tap, we only sync aria instead of toggling
     again (handler order = script order, travora-world binds first). */
  var hd = document.getElementById('hd');
  var burger = hd ? hd.querySelector('.burger') : null;
  if (hd && burger) {
    var setMenu = function (open) {
      hd.classList.toggle('open', open);
      burger.setAttribute('aria-expanded', open ? 'true' : 'false');
      burger.setAttribute('aria-label', open ? t('js.menu_close', 'Close menu') : t('js.menu_open', 'Open menu'));
      /* lock page scroll while the sheet is open */
      document.body.style.overflow = open ? 'hidden' : '';
    };
    burger.addEventListener('click', function () {
      var isOpen = hd.classList.contains('open');
      var ariaSays = burger.getAttribute('aria-expanded') === 'true';
      setMenu(isOpen === ariaSays ? !isOpen : isOpen);
    });
    /* navigating from the sheet closes it */
    hd.querySelectorAll('nav a[href]').forEach(function (a) {
      a.addEventListener('click', function () { setMenu(false); });
    });
    /* tap outside closes */
    document.addEventListener('click', function (ev) {
      if (hd.classList.contains('open') && !hd.contains(ev.target)) setMenu(false);
    });
    document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape' && hd.classList.contains('open')) setMenu(false);
    });
  }

  /* ---------------- reveal on scroll ---------------- */
  var revealEls = Array.prototype.slice.call(document.querySelectorAll('.rv, .stagger, .hl-mask'));
  if (revealEls.length && 'IntersectionObserver' in window && !reducedMotion) {
    var io = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        if (entry.isIntersecting) {
          entry.target.classList.add('in-view');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '-60px 0px', threshold: 0.05 });
    revealEls.forEach(function (el) { io.observe(el); });
  } else {
    revealEls.forEach(function (el) { el.classList.add('in-view'); });
  }

  /* ---------------- FAQ accordion (single open per column) ---------------- */
  document.querySelectorAll('[data-acc]').forEach(function (acc) {
    var items = acc.querySelectorAll('[data-acc-item]');
    items.forEach(function (item) {
      var trigger = item.querySelector('[data-acc-trigger]');
      var content = item.querySelector('[data-acc-content]');
      if (!trigger || !content) return;
      trigger.addEventListener('click', function () {
        var isOpen = trigger.getAttribute('aria-expanded') === 'true';
        // close all in this column
        items.forEach(function (other) {
          var t = other.querySelector('[data-acc-trigger]');
          var c = other.querySelector('[data-acc-content]');
          if (t && c) {
            t.setAttribute('aria-expanded', 'false');
            c.style.gridTemplateRows = '0fr';
            other.classList.remove('open');
          }
        });
        if (!isOpen) {
          trigger.setAttribute('aria-expanded', 'true');
          content.style.gridTemplateRows = '1fr';
          item.classList.add('open');
        }
      });
    });
  });

  /* ---------------- lazy videos (corridor bands) ---------------- */
  var videos = document.querySelectorAll('video[data-lazy-video]');
  if (videos.length && 'IntersectionObserver' in window && !reducedMotion) {
    var vio = new IntersectionObserver(function (entries) {
      entries.forEach(function (entry) {
        var el = entry.target;
        if (entry.isIntersecting) {
          if (!el.dataset.started) {
            el.dataset.started = '1';
            if (!el.getAttribute('src')) el.src = el.dataset.src || el.getAttribute('data-src') || '';
          }
          el.play().catch(function () {});
        } else if (el.dataset.started) {
          el.pause();
        }
      });
    }, { rootMargin: '240px' });
    videos.forEach(function (v) { vio.observe(v); });
  }

  /* ---------------- toast helper ---------------- */
  function showToast(title, desc, type) {
    var root = document.getElementById('toastRoot');
    if (!root) { alert(title + (desc ? ' — ' + desc : '')); return; }
    var el = document.createElement('div');
    el.className = 'toast pointer-events-auto rounded-2xl border p-4 shadow-lift transition-all duration-300 translate-y-2 opacity-0 ' +
      (type === 'error' ? 'border-destructive/30 bg-destructive/10' : 'border-whatsapp/30 bg-card');
    var h = document.createElement('p');
    h.className = 'text-[14px] font-semibold text-ink';
    h.textContent = title;
    el.appendChild(h);
    if (desc) {
      var d = document.createElement('p');
      d.className = 'mt-0.5 text-[12.5px] text-muted-foreground';
      d.textContent = desc;
      el.appendChild(d);
    }
    root.appendChild(el);
    requestAnimationFrame(function () {
      el.classList.remove('translate-y-2', 'opacity-0');
    });
    setTimeout(function () {
      el.classList.add('opacity-0');
      setTimeout(function () { el.remove(); }, 400);
    }, 5200);
  }
  window.acoToast = showToast;

  /* ---------------- day-by-day bottom sheets ---------------- */
  var lastFocus = null;
  function openSheet(id) {
    var sheet = document.querySelector('[data-sheet="' + id + '"]');
    var backdrop = document.querySelector('[data-sheet-backdrop="' + id + '"]');
    if (!sheet || !backdrop) return;
    lastFocus = document.activeElement;
    sheet.hidden = false;
    backdrop.hidden = false;
    document.body.style.overflow = 'hidden';
    requestAnimationFrame(function () {
      sheet.classList.add('open');
      backdrop.classList.add('open');
    });
    var closeBtn = sheet.querySelector('.sheet-close');
    if (closeBtn) closeBtn.focus();
  }
  function closeSheet(id) {
    var sheet = id ? document.querySelector('[data-sheet="' + id + '"]') : document.querySelector('[data-sheet].open');
    var backdrop = id ? document.querySelector('[data-sheet-backdrop="' + id + '"]') : document.querySelector('[data-sheet-backdrop].open');
    if (!sheet || !backdrop) return;
    sheet.classList.remove('open');
    backdrop.classList.remove('open');
    document.body.style.overflow = '';
    setTimeout(function () {
      sheet.hidden = true;
      backdrop.hidden = true;
    }, 320);
    if (lastFocus && lastFocus.focus) lastFocus.focus();
  }
  document.querySelectorAll('[data-open-sheet]').forEach(function (btn) {
    btn.addEventListener('click', function () { openSheet(btn.getAttribute('data-open-sheet')); });
  });
  document.querySelectorAll('[data-sheet-backdrop]').forEach(function (bd) {
    bd.addEventListener('click', function () { closeSheet(bd.getAttribute('data-sheet-backdrop')); });
  });
  document.querySelectorAll('.sheet-close').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var sheet = btn.closest('[data-sheet]');
      if (sheet) closeSheet(sheet.getAttribute('data-sheet'));
    });
  });
  window.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') closeSheet(null);
  });
  /* touch drag-to-dismiss (mobile) */
  document.querySelectorAll('.sheet').forEach(function (sheet) {
    var startY = null, dy = 0;
    sheet.addEventListener('touchstart', function (e) {
      if (e.touches.length !== 1) return;
      var scroller = sheet.querySelector('.scroll-slim, [class*="overflow-y"]');
      if (scroller && scroller.scrollTop > 0) return;
      startY = e.touches[0].clientY;
    }, { passive: true });
    sheet.addEventListener('touchmove', function (e) {
      if (startY === null) return;
      dy = Math.max(0, e.touches[0].clientY - startY);
      if (dy > 0) sheet.style.transform = 'translateY(' + dy + 'px)';
    }, { passive: true });
    sheet.addEventListener('touchend', function () {
      if (startY === null) return;
      sheet.style.transform = '';
      if (dy > 120) closeSheet(sheet.getAttribute('data-sheet'));
      startY = null; dy = 0;
    });
  });

  /* ---------------- enquiry form ---------------- */
  var form = document.getElementById('enquiryForm');
  if (form) {
    var submitBtn = document.getElementById('enqSubmit');
    var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function setErrors(errors) {
      form.querySelectorAll('.field-error').forEach(function (p) {
        p.classList.add('hidden');
        p.textContent = '';
      });
      form.querySelectorAll('.enq-input').forEach(function (inp) {
        inp.classList.remove('border-destructive');
      });
      Object.keys(errors || {}).forEach(function (key) {
        var p = form.querySelector('[data-error-for="' + key + '"]');
        var input = form.querySelector('[name="' + key + '"]');
        if (p) {
          p.textContent = errors[key];
          p.classList.remove('hidden');
        }
        if (input) input.classList.add('border-destructive');
      });
    }

    form.addEventListener('submit', function (e) {
      e.preventDefault();
      var data = {
        name: form.name.value.trim(),
        email: form.email.value.trim(),
        phone: form.phone.value.trim(),
        phoneCountryCode: form.phoneCountryCode ? form.phoneCountryCode.value : '+',
        budgetBand: form.budgetBand ? form.budgetBand.value : '',
        flexibleDates: form.flexibleDates ? (form.flexibleDates.checked ? 1 : 0) : 0,
        originCity: form.originCity.value.trim(),
        destination: form.destination.value.trim(),
        travelMonth: form.travelMonth.value.trim(),
        travelers: form.travelers.value.trim(),
        tripType: form.tripType.value,
        message: form.message.value.trim(),
        csrf_token: form.csrf_token.value
      };

      var errors = {};
      if (data.name.length < 2) errors.name = t('js.err_name', 'Please share your full name');
      if (!EMAIL_RE.test(data.email)) errors.email = t('js.err_email', 'Please enter a valid email address');
      /* UX-15: phone is now required */
      if (data.phone.length < 6) errors.phone = t('js.err_phone', 'Please share your WhatsApp number so we can reply');
      setErrors(errors);
      if (Object.keys(errors).length > 0) return;

      var origLabel = submitBtn.innerHTML;
      submitBtn.disabled = true;
      submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 animate-spin" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> ' + t('js.sending', 'Sending…');

      fetch(form.getAttribute('action') || 'api/enquiries.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json' },
        body: JSON.stringify(data)
      })
        .then(function (res) { return res.json().catch(function () { return null; }); })
        .then(function (out) {
          if (out && out.ok) {
            form.reset();
            setErrors({});
            showToast(t('js.ok_title', 'Enquiry received'), t('js.ok_text', 'We usually reply within working hours — check WhatsApp for a hello.'));
            /* UX-22: analytics hook — let analytics.js fire form_submit_success. */
            try { document.dispatchEvent(new CustomEvent('aco:enquiry:success')); } catch (e) {}
          } else {
            setErrors(out && out.fieldErrors ? out.fieldErrors : {});
            showToast(t('js.err_title', 'Please check the form'), out && out.error ? out.error : t('js.err_text', 'A couple of fields need a second look.'), 'error');
            try { document.dispatchEvent(new CustomEvent('aco:enquiry:error', { detail: { error: out && out.error ? out.error : '' } })); } catch (e) {}
          }
        })
        .catch(function () {
          showToast(t('js.net_title', 'Something went wrong'), t('js.net_text', 'Please try WhatsApp instead — we reply fastest there.'), 'error');
        })
        .finally(function () {
          submitBtn.disabled = false;
          submitBtn.innerHTML = origLabel;
        });
    });
  }

  /* ---------------- language switcher (header dropdown) ---------------- */
  document.querySelectorAll('.lang').forEach(function (box) {
    var btn = box.querySelector('.lang-btn');
    var menu = box.querySelector('.lang-menu');
    if (!btn || !menu) return;
    var setOpen = function (open) {
      menu.hidden = !open;
      box.classList.toggle('open', open);
      btn.setAttribute('aria-expanded', open ? 'true' : 'false');
    };
    btn.addEventListener('click', function (ev) {
      ev.stopPropagation();
      setOpen(menu.hidden);
    });
    document.addEventListener('click', function (ev) {
      if (!box.contains(ev.target)) setOpen(false);
    });
    document.addEventListener('keydown', function (ev) {
      if (ev.key === 'Escape') setOpen(false);
    });
  });
})();
