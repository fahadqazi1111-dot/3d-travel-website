/* ============================================================
 *  ARCHIPELAGO & CO. — tour-filters.js (UX-58)
 *  Simple show/hide filtering on the tours.php listing.
 *  Each card carries data-tour-card="all in-ph leisure honeymoon
 *  wellness" — clicking a filter button shows only the cards whose
 *  data-tour-card contains the active filter value.
 *
 *  CSS class .tour-filter-btn + .active is styled in style.css.
 * ============================================================ */
(function () {
  'use strict';

  function applyFilter(filter) {
    var cards = document.querySelectorAll('[data-tour-card]');
    cards.forEach(function (card) {
      var cats = (card.getAttribute('data-tour-card') || '').split(/\s+/);
      var show = (filter === 'all') || (cats.indexOf(filter) !== -1);
      card.style.display = show ? '' : 'none';
    });

    /* Update button visual state. */
    var btns = document.querySelectorAll('[data-tour-filter]');
    btns.forEach(function (b) {
      var mine = b.getAttribute('data-tour-filter');
      b.setAttribute('aria-pressed', String(mine === filter));
      b.classList.toggle('active', mine === filter);
    });
  }

  function boot() {
    var btns = document.querySelectorAll('[data-tour-filter]');
    if (!btns.length) return;

    btns.forEach(function (b) {
      b.addEventListener('click', function () {
        var f = b.getAttribute('data-tour-filter');
        if (!f) return;
        applyFilter(f);
      });
    });

    /* Optional ?filter= URL param support (deep-linkable). */
    try {
      var q = new URLSearchParams(window.location.search);
      var preFilter = q.get('filter');
      if (preFilter) applyFilter(preFilter);
    } catch (e) {}
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
