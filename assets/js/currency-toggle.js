/* ============================================================
 *  ARCHIPELAGO & CO. — currency-toggle.js (UX-46)
 *  Adds an INR ⇄ PHP toggle next to the language switcher in
 *  the header. Stored in localStorage (aco_currency). When PHP
 *  is selected, every element marked [data-price-inr] is shown
 *  with an indicative PHP conversion (₹1 ≈ ₱0.67) and a note.
 *
 *  Markup contract (server-side):
 *    <span data-price-inr="100000">₹1,00,000</span>
 *  On PHP select, becomes:
 *    ₱67,000  +  small note "Indicative — confirmed at booking"
 *
 *  No DOM is removed — original text + currency is restored on
 *  toggle back to INR. We add a sibling <small> with the note
 *  the first time PHP is shown.
 * ============================================================ */
(function () {
  'use strict';

  var RATE = 0.67;           /* ₹1 ≈ ₱0.67 (placeholder — confirm at booking) */
  var STORAGE_KEY = 'aco_currency';
  var NOTE = 'Indicative — confirmed at booking';

  function phpFormat(amount) {
    /* Philippine peso grouping uses comma, no decimals for big amounts. */
    var n = Math.round(amount);
    var s = n.toString();
    var parts = [];
    while (s.length > 3) {
      parts.unshift(s.slice(-3));
      s = s.slice(0, -3);
    }
    parts.unshift(s);
    return '₱' + parts.join(',');
  }

  function parseInrText(text) {
    /* Pull the first integer out of a price string like "₹1,00,000" or "₹78000" */
    var digits = (text || '').replace(/[^\d]/g, '');
    return digits ? parseInt(digits, 10) : 0;
  }

  function applyCurrency(cur) {
    var nodes = document.querySelectorAll('[data-price-inr]');
    nodes.forEach(function (el) {
      /* Cache original innerHTML (the ₹ string) on first touch. */
      if (!el.dataset.originalInr) {
        el.dataset.originalInr = el.innerHTML.trim();
      }
      if (cur === 'php') {
        var amount = parseInt(el.getAttribute('data-price-inr'), 10);
        if (!amount || isNaN(amount)) {
          amount = parseInrText(el.dataset.originalInr);
        }
        if (!amount) return;
        var php = amount * RATE;
        el.setAttribute('data-cur-php', phpFormat(php));
        el.innerHTML = phpFormat(php);
        /* Append small indicative note once. */
        if (!el.dataset.noteAdded) {
          var note = document.createElement('span');
          note.className = 'currency-note';
          note.textContent = NOTE;
          el.appendChild(note);
          el.dataset.noteAdded = '1';
        }
        el.classList.add('is-php');
      } else {
        el.innerHTML = el.dataset.originalInr;
        el.classList.remove('is-php');
      }
    });

    /* Update toggle button visual state. */
    var btns = document.querySelectorAll('[data-currency-set]');
    btns.forEach(function (b) {
      var want = b.getAttribute('data-currency-set');
      b.setAttribute('aria-pressed', String(want === cur));
      b.classList.toggle('active', want === cur);
    });

    /* Body class — lets CSS adapt other elements (badges, footnotes…). */
    document.body.setAttribute('data-currency', cur);
  }

  function currentCurrency() {
    try {
      var v = localStorage.getItem(STORAGE_KEY);
      return (v === 'php' || v === 'inr') ? v : 'inr';
    } catch (e) { return 'inr'; }
  }

  function boot() {
    var cur = currentCurrency();
    /* Read saved choice BEFORE the toggle renders, to avoid a flash of INR. */
    applyCurrency(cur);

    document.querySelectorAll('[data-currency-set]').forEach(function (b) {
      b.addEventListener('click', function () {
        var want = b.getAttribute('data-currency-set');
        if (want !== 'inr' && want !== 'php') return;
        try { localStorage.setItem(STORAGE_KEY, want); } catch (e) {}
        applyCurrency(want);
      });
    });
  }

  /* Re-apply when new price nodes mount (e.g. dynamic FAQ content). */
  window.AcoCurrency = {
    refresh: function () { applyCurrency(currentCurrency()); }
  };

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
