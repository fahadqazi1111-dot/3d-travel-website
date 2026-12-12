/* ============================================================
 *  ARCHIPELAGO & CO. — audience.js (UX-26)
 *  Travelling from: India | Philippines toggle.
 *
 *  Stores the choice in localStorage and sets a body
 *  data-audience attribute so CSS can adapt emphasis.
 *
 *  When "Philippines" is selected, an inline note banner
 *  appears explaining prices are shown in INR — PHP quotes
 *  available on request.
 * ============================================================ */
(function () {
  'use strict';

  var STORAGE_KEY = 'aco_audience';
  var DEFAULT = 'in';
  var body = document.body;
  if (!body) return;

  function apply(choice) {
    if (choice !== 'in' && choice !== 'ph') choice = DEFAULT;
    body.setAttribute('data-audience', choice);
    /* Update every toggle button's aria-pressed + active styling. */
    var buttons = document.querySelectorAll('[data-audience-set]');
    for (var i = 0; i < buttons.length; i++) {
      var b = buttons[i];
      var mine = b.getAttribute('data-audience-set');
      var on = (mine === choice);
      b.setAttribute('aria-pressed', on ? 'true' : 'false');
      b.classList.toggle('active', on);
    }
    /* Show / hide the audience note banner. */
    var notes = document.querySelectorAll('[data-audience-note]');
    for (var j = 0; j < notes.length; j++) {
      var n = notes[j];
      var visibleFor = n.getAttribute('data-audience-note'); /* 'ph' | 'in' */
      n.classList.toggle('hidden', visibleFor !== choice);
      n.classList.toggle('audience-note-visible', visibleFor === choice);
    }
  }

  function read() {
    try {
      var v = localStorage.getItem(STORAGE_KEY);
      return (v === 'in' || v === 'ph') ? v : DEFAULT;
    } catch (e) {
      return DEFAULT;
    }
  }

  function write(choice) {
    try { localStorage.setItem(STORAGE_KEY, choice); } catch (e) {}
  }

  /* Apply saved choice early so the page doesn't flash. */
  apply(read());

  /* Wire up the toggle buttons (delegated so dynamically-added
     buttons work too). */
  document.addEventListener('click', function (e) {
    var btn = e.target.closest ? e.target.closest('[data-audience-set]') : null;
    if (!btn) return;
    e.preventDefault();
    var choice = btn.getAttribute('data-audience-set');
    if (choice !== 'in' && choice !== 'ph') return;
    write(choice);
    apply(choice);
  });

  /* Expose for testing / external code. */
  window.ACOAudience = {
    get: read,
    set: function (c) { write(c); apply(c); }
  };
})();
