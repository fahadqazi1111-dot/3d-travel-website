/* ============================================================
 *  ARCHIPELAGO & CO. — cost-estimator.js (UX-59)
 *  Tied to the #costEstTotal + #costEst* inputs on tours.php.
 *  Formula: base (origin) × nights × travellers × tier-multiplier.
 *  Result is rendered into #costEstTotal and data-price-inr is set
 *  so the UX-46 currency toggle can convert it to PHP if needed.
 *  Also updates the WhatsApp deeplink (#costEstWa) with the inputs
 *  so the trip designer sees the same estimate on the other end.
 * ============================================================ */
(function () {
  'use strict';

  function inrFormat(amount) {
    var n = Math.round(amount);
    var s = n.toString();
    /* Indian grouping: last 3, then groups of 2. */
    var last3 = s.slice(-3);
    var rest = s.slice(0, -3);
    if (rest !== '') {
      rest = rest.replace(/\B(?=(\d{2})+(?!\d))/g, ',');
      return '₹' + rest + ',' + last3;
    }
    return '₹' + last3;
  }

  function selectedOptionData(select, attr) {
    var opt = select.options[select.selectedIndex];
    if (!opt) return '';
    return opt.getAttribute('data-' + attr) || '';
  }

  function calc() {
    var origin = document.getElementById('ce-origin');
    var nights = document.getElementById('ce-nights');
    var trav   = document.getElementById('ce-travellers');
    var tier   = document.getElementById('ce-tier');
    var totalEl = document.getElementById('costEstTotal');
    var waEl    = document.getElementById('costEstWa');
    if (!origin || !nights || !trav || !tier || !totalEl) return;

    var base  = parseFloat(selectedOptionData(origin, 'base')) || 12000;
    var mult  = parseFloat(selectedOptionData(tier, 'mult')) || 1.00;
    var n     = parseInt(nights.value, 10) || 5;
    var t     = parseInt(trav.value, 10) || 1;
    var total = Math.round(base * n * t * mult);

    totalEl.textContent = inrFormat(total);
    totalEl.setAttribute('data-price-inr', String(total));

    /* Live-update the WhatsApp deeplink with the estimate details. */
    if (waEl) {
      var originText = origin.options[origin.selectedIndex] ? origin.options[origin.selectedIndex].textContent : '';
      var tierText   = tier.options[tier.selectedIndex] ? tier.options[tier.selectedIndex].textContent : '';
      var msg = 'Hi! I used the cost estimator on your tours page. '
        + 'Origin: ' + originText + '. '
        + n + ' nights · ' + t + ' travellers · ' + tierText + ' hotels. '
        + 'Indicative total: ' + inrFormat(total) + ' (land package). '
        + 'Please share an exact quote for my dates.';
      waEl.setAttribute('href', 'https://wa.me/?text=' + encodeURIComponent(msg));
    }

    /* Update the inline value labels (Nights / Travellers). */
    var nVal = document.getElementById('ce-nights-val');
    if (nVal) nVal.textContent = String(n);
    var tVal = document.getElementById('ce-travellers-val');
    if (tVal) tVal.textContent = String(t);

    /* Notify the currency toggle so it can re-format if PHP is active. */
    if (window.AcoCurrency && typeof window.AcoCurrency.refresh === 'function') {
      try { window.AcoCurrency.refresh(); } catch (e) {}
    }
  }

  function boot() {
    var inputs = ['ce-origin', 'ce-nights', 'ce-travellers', 'ce-tier'];
    inputs.forEach(function (id) {
      var el = document.getElementById(id);
      if (el) {
        el.addEventListener('input', calc);
        el.addEventListener('change', calc);
      }
    });
    calc();
  }

  if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', boot);
  } else {
    boot();
  }
})();
