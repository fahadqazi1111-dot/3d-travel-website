/* ============================================================
 *  ARCHIPELAGO & CO. — seo-tools.js (UX-33)
 *  Loads Microsoft Clarity + Search Console verification AFTER the
 *  visitor accepts cookie consent ('all'). No third-party JS runs
 *  before consent — DPDP / GDPR aligned.
 *
 *  Reads window.ACO_SEO_TOOLS = {
 *    searchConsoleVerification: '<meta content string>',
 *    clarityProjectId: '<project id>'
 *  }
 *  (injected by footer.php from DB settings).
 * ============================================================ */
(function () {
  'use strict';

  /* Microsoft Clarity — placeholder project id from settings. */
  function loadClarity(projectId) {
    if (!projectId || projectId === '' || projectId === 'YOUR_CLARITY_PROJECT_ID') return;
    if (window.clarity) return; // already loaded
    window.clarity = window.clarity || function () {
      (window.clarity.q = window.clarity.q || []).push(arguments);
    };
    var s = document.createElement('script');
    s.src = 'https://www.clarity.ms/tag/' + encodeURIComponent(projectId);
    s.async = true;
    s.defer = true;
    document.head.appendChild(s);
    clarity('consent');
  }

  /* Google Search Console verification meta tag — only injected here,
     after consent, so it isn't shipped to essential-only visitors. */
  function injectSearchConsoleVerification(content) {
    if (!content || content === '') return;
    if (document.querySelector('meta[name="google-site-verification"]')) return;
    var m = document.createElement('meta');
    m.name = 'google-site-verification';
    m.content = content;
    document.head.appendChild(m);
  }

  /* Only fire after the visitor has accepted 'all' cookies. */
  function consentIsAll() {
    try {
      return localStorage.getItem('aco-cookie-consent') === 'all';
    } catch (e) {
      return false;
    }
  }

  function boot() {
    var cfg = window.ACO_SEO_TOOLS || {};
    if (!consentIsAll()) return;
    injectSearchConsoleVerification(cfg.searchConsoleVerification || '');
    loadClarity(cfg.clarityProjectId || '');
  }

  /* Consent may be granted AFTER this script runs (cookie banner).
     Listen for the custom event the cookie banner dispatches, plus
     a storage event from other tabs. */
  document.addEventListener('aco:cookie-consent:all', boot, { once: false });
  window.addEventListener('storage', function (e) {
    if (e.key === 'aco-cookie-consent' && e.newValue === 'all') boot();
  });

  /* Also try once on DOMContentLoaded in case consent already exists. */
  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
