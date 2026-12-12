/* ============================================================
 *  ARCHIPELAGO & CO. — analytics.js (UX-22)
 *  Lightweight GA4 event tracking — no external SDK loaded by us.
 *  Sends events via window.gtag() if GA4 is loaded by the page,
 *  otherwise queues them into window.dataLayer for later pickup.
 *
 *  Tracks:
 *    • wa_click       — clicks on WhatsApp links (.wa, .btn.wa, [data-wa])
 *    • form_submit    — enquiry form submissions (success + error)
 *    • itinerary_view — only on tour.php?slug=… pages
 *
 *  Also tags WhatsApp prefilled message text with a [from: pagename]
 *  source marker so the trip designer knows which page started the
 *  chat.
 * ============================================================ */
(function () {
  'use strict';

  /* ---------- helpers ---------- */

  /** Push an event through whatever GA4 transport is available. */
  function sendEvent(eventName, params) {
    params = params || {};
    params.event_time = new Date().toISOString();
    if (typeof window.gtag === 'function') {
      try { window.gtag('event', eventName, params); } catch (e) {}
    }
    window.dataLayer = window.dataLayer || [];
    window.dataLayer.push({ event: eventName, ...params });
  }

  /** A short, safe page name from the URL — used as the `from` tag. */
  function pageName() {
    var p = window.location.pathname || '';
    var name = p.split('/').pop() || 'index';
    name = name.replace(/\.php$/i, '');
    if (name === '' || name === 'index') name = 'home';
    return name;
  }

  /** Append ` [from: pagename]` to a wa.me URL's ?text= value, in place. */
  function tagWhatsAppHref(href) {
    if (!href || href.indexOf('wa.me') === -1) return href;
    var page = pageName();
    var tag = ' [from: ' + page + ']';
    /* If the URL already has a text= param, append the tag to it
       (URL-encoded). If no text= param exists, add one. */
    if (/[?&]text=/.test(href)) {
      /* Replace the existing text value with itself + encoded tag. */
      return href.replace(/([?&]text=)([^&]*)/, function (m, prefix, encoded) {
        /* Don't double-tag if [from: already appears in the decoded text. */
        var decoded;
        try { decoded = decodeURIComponent(encoded); } catch (e) { decoded = encoded; }
        if (decoded.indexOf('[from:') !== -1) return m;
        return prefix + encodeURIComponent(decoded + tag);
      });
    }
    return href + (href.indexOf('?') === -1 ? '?' : '&') + 'text=' + encodeURIComponent(tag.trim());
  }

  /* ---------- WhatsApp link tracking ---------- */
  function trackWhatsAppLink(el) {
    var href = el && el.getAttribute && el.getAttribute('href');
    if (!href || href.indexOf('wa.me') === -1) return;
    /* Tag the href so the prefilled message carries the source page. */
    try { el.setAttribute('href', tagWhatsAppHref(href)); } catch (e) {}
    sendEvent('wa_click', {
      page_path: window.location.pathname,
      page_name: pageName(),
      link_text: (el.textContent || '').trim().slice(0, 80)
    });
  }

  /* Delegate clicks on WhatsApp links. Selectors cover the .wa class,
     .btn.wa combos and any anchor pointing at wa.me. */
  document.addEventListener('click', function (e) {
    var el = e.target.closest ? e.target.closest('a.wa, a.btn.wa, a[href*="wa.me"]') : null;
    if (!el) return;
    trackWhatsAppLink(el);
  }, true);

  /* ---------- form submission tracking ---------- */
  var form = document.getElementById('enquiryForm');
  if (form) {
    form.addEventListener('submit', function () {
      sendEvent('form_submit', {
        page_path: window.location.pathname,
        page_name: pageName(),
        form_id: 'enquiryForm'
      });
    }, true);

    /* Listen for our own toast events to detect success vs error. */
    document.addEventListener('aco:enquiry:success', function () {
      sendEvent('form_submit_success', {
        page_path: window.location.pathname,
        page_name: pageName()
      });
    });
    document.addEventListener('aco:enquiry:error', function (e) {
      sendEvent('form_submit_error', {
        page_path: window.location.pathname,
        page_name: pageName(),
        error: (e && e.detail && e.detail.error) ? String(e.detail.error).slice(0, 120) : 'unknown'
      });
    });
  }

  /* ---------- itinerary view tracking (tour.php only) ---------- */
  if (/\/tour\.php/.test(window.location.pathname) && /[?&]slug=/.test(window.location.search)) {
    var slug = '';
    try {
      slug = new URLSearchParams(window.location.search).get('slug') || '';
    } catch (e) {
      var m = window.location.search.match(/[?&]slug=([^&]+)/);
      if (m) slug = decodeURIComponent(m[1]);
    }
    sendEvent('itinerary_view', {
      page_path: window.location.pathname,
      page_name: 'tour',
      slug: slug
    });
  }

  /* ---------- expose for testing / external use ---------- */
  window.ACOAnalytics = {
    sendEvent: sendEvent,
    pageName: pageName,
    tagWhatsAppHref: tagWhatsAppHref
  };
})();
