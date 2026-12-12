<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Corporate & MICE page (UX-36)
 *  A dedicated B2B funnel for corporate travel on the
 *  India ⇄ Philippines corridor. Capability highlights,
 *  RFP form (stores to enquiries with trip_type='CORPORATE')
 *  and a downloadable capability deck placeholder.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'corporate.php';
$pageTitle   = 'Corporate & MICE Travel on the India ⇄ Philippines Corridor — ' . brand();
$pageDesc    = 'A dedicated B2B desk for corporate offsites, incentive trips, conferences and MICE travel between India and the Philippines. INR / PHP invoicing, group eTravel & visa handling, named account manager.';
require_once ROOT_PATH . '/includes/head.php';

$miceCaps   = mice_capabilities();
$emailAddr  = setting('contact_email', 'hello@archipelagoandco.com');
$waRfp      = wa_link('Hi! We need corporate/MICE travel support on the India ⇄ Philippines corridor. Can you share a capability deck and propose an RFP process?');

/* RFP form option lists */
$headcountBands = [
    ''        => '— Select headcount —',
    '10_25'   => '10 – 25 travellers',
    '25_50'   => '25 – 50 travellers',
    '50_100'  => '50 – 100 travellers',
    '100_250' => '100 – 250 travellers',
    '250_plus'=> '250+ travellers',
];
$budgetBands = [
    ''              => '— Select budget band —',
    'under_50l'     => 'Under ₹50,00,000 total',
    '50l_1cr'       => '₹50,00,000 – ₹1 crore total',
    '1cr_2cr'       => '₹1 crore – ₹2 crore total',
    'above_2cr'     => 'Above ₹2 crore total',
    'not_sure'      => 'Not sure yet — please advise',
];
$destinations = [
    ''              => '— Select primary destination —',
    'manila_clark'  => 'Manila / Clark',
    'cebu'          => 'Cebu',
    'boracay'       => 'Boracay',
    'palawan'       => 'Palawan (El Nido / Coron)',
    'siargao'       => 'Siargao',
    'india_kerala'  => 'India — Kerala',
    'india_gt'      => 'India — Golden Triangle',
    'india_rishikesh'=> 'India — Rishikesh / Spiritual',
    'multi'         => 'Multi-destination / unsure',
];
?>

<div class="page-shell flex min-h-screen flex-col overflow-x-clip pb-[calc(72px+env(safe-area-inset-bottom))] md:pb-0">

  <!-- HERO (dark B2B band) -->
  <div class="relative overflow-clip bg-deep pb-16 pt-32 text-deep-foreground sm:pb-20 sm:pt-36">
    <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
    <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
      <div class="travora header-scope">
        <?php require ROOT_PATH . '/includes/hero-header.php'; ?>
      </div>
      <div class="mt-10 max-w-3xl">
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">
          <span aria-hidden class="h-px w-8 bg-white/25"></span>
          B2B / Corporate &amp; MICE
        </p>
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">
          Corporate &amp; MICE travel on the <span class="text-gradient-sun italic">India ⇄ Philippines corridor.</span>
        </h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base">
          A separate B2B funnel for Indian IT/ITES/BPO companies with Manila–Clark operations — and Philippine companies with reciprocal Indian ties. Different CTA, different desk, same corridor expertise. INR or PHP invoicing, group eTravel &amp; visa handling, named account manager.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
          <a href="#rfp" class="inline-flex min-h-12 items-center gap-2 rounded-full bg-butter px-5 text-[14px] font-bold text-ink transition-transform hover:-translate-y-0.5 active:scale-[0.98]">
            <?php echo icon('send', 'h-4 w-4'); ?>
            Submit an RFP
          </a>
          <a href="#capabilities" class="inline-flex min-h-12 items-center gap-2 rounded-full border border-white/20 bg-white/[0.06] px-5 text-[14px] font-semibold text-white transition-colors hover:bg-white/[0.12] active:scale-[0.98]">
            <?php echo icon('badge', 'h-4 w-4'); ?>
            See capabilities
          </a>
        </div>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">

    <!-- CAPABILITIES -->
    <section id="capabilities" class="relative scroll-mt-24 overflow-clip py-20 sm:py-24 lg:py-28">
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="max-w-2xl">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
            <span aria-hidden class="h-px w-8 bg-foreground/25"></span>
            What we handle
          </p>
          <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-foreground">
            <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform">Capability <span class="text-gradient-sea italic">highlights.</span></span></span>
          </h2>
          <p class="mt-4 text-[15px] leading-relaxed text-muted-foreground sm:text-base">
            Built for IT/ITES offsites, incentive trips and conference travel — not packaged group tourism. Same desk, same corridor depth, with a B2B SLA wrapper.
          </p>
        </div>

        <div class="mt-12 grid gap-4 sm:grid-cols-2">
          <?php foreach ($miceCaps as $cap): ?>
          <div class="flex items-start gap-3.5 rounded-2xl border border-foreground/8 bg-card px-5 py-4 text-[14px] leading-relaxed text-foreground/85 shadow-soft">
            <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-butter/20 text-terracotta"><?php echo icon('check', 'h-3.5 w-3.5'); ?></span>
            <?php echo e($cap); ?>
          </div>
          <?php endforeach; ?>
        </div>

        <!-- venues strip -->
        <div class="mt-10 rounded-2xl border border-foreground/10 bg-sand/60 p-5 text-[13px] leading-relaxed text-muted-foreground">
          <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/50">Venues we work with</p>
          <p class="mt-2">Manila &middot; Clark &middot; Cebu &middot; Boracay &middot; Palawan &middot; Siargao &middot; Kerala &middot; Goa &middot; Rishikesh</p>
        </div>
      </div>
    </section>

    <?php /* scene seam */ ?>
    <div aria-hidden class="relative z-[1] h-20 w-full bg-gradient-to-b from-background to-deep sm:h-24"></div>

    <!-- RFP form (dark B2B) -->
    <section id="rfp" class="relative scroll-mt-24 overflow-clip bg-deep py-20 text-deep-foreground sm:py-24 lg:py-28">
      <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
      <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
      <div class="relative mx-auto max-w-5xl px-4 sm:px-6">
        <div class="max-w-2xl">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">
            <span aria-hidden class="h-px w-8 bg-white/25"></span>
            Request for proposal
          </p>
          <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">
            <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform">Tell us about <span class="text-gradient-sun italic">your offsite.</span></span></span>
          </h2>
          <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base">
            Share the basics — headcount, dates, destination and budget band — and a named account manager will respond within one working day with the next steps. No call centres, no scripts.
          </p>
        </div>

        <div class="mt-10 rounded-[1.75rem] border border-white/10 bg-white/[0.04] p-6 shadow-lift sm:p-8">
          <form id="corporateRfpForm" class="flex flex-col gap-5" action="<?php echo e(url('api/enquiries.php')); ?>" novalidate>
            <div class="grid gap-4 sm:grid-cols-2">
              <div class="flex flex-col gap-1.5">
                <label for="rfp-company" class="text-[12px] font-semibold text-white/80">Company name <span aria-hidden class="text-butter">*</span></label>
                <input id="rfp-company" name="name" autocomplete="organization" placeholder="e.g. Acme IT Services Pvt Ltd" class="rfp-input h-11 rounded-xl border border-white/15 bg-white/[0.06] px-3 text-[14px] text-white outline-none transition-colors placeholder:text-white/40 focus:border-butter">
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="name"></p>
              </div>
              <div class="flex flex-col gap-1.5">
                <label for="rfp-contact" class="text-[12px] font-semibold text-white/80">Contact person <span aria-hidden class="text-butter">*</span></label>
                <input id="rfp-contact" name="originCity" autocomplete="name" placeholder="Full name of the trip owner / HR / EA" class="rfp-input h-11 rounded-xl border border-white/15 bg-white/[0.06] px-3 text-[14px] text-white outline-none transition-colors placeholder:text-white/40 focus:border-butter">
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="originCity"></p>
              </div>
              <div class="flex flex-col gap-1.5">
                <label for="rfp-email" class="text-[12px] font-semibold text-white/80">Work email <span aria-hidden class="text-butter">*</span></label>
                <input id="rfp-email" name="email" type="email" autocomplete="email" placeholder="you@company.com" class="rfp-input h-11 rounded-xl border border-white/15 bg-white/[0.06] px-3 text-[14px] text-white outline-none transition-colors placeholder:text-white/40 focus:border-butter">
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="email"></p>
              </div>
              <div class="flex flex-col gap-1.5">
                <label for="rfp-phone" class="text-[12px] font-semibold text-white/80">WhatsApp / phone <span aria-hidden class="text-butter">*</span></label>
                <input id="rfp-phone" name="phone" type="tel" autocomplete="tel" placeholder="+91 98765 43210" class="rfp-input h-11 rounded-xl border border-white/15 bg-white/[0.06] px-3 text-[14px] text-white outline-none transition-colors placeholder:text-white/40 focus:border-butter">
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="phone"></p>
              </div>
              <div class="flex flex-col gap-1.5">
                <label for="rfp-headcount" class="text-[12px] font-semibold text-white/80">Headcount</label>
                <select id="rfp-headcount" name="budgetBand" class="rfp-input h-11 rounded-xl border border-white/15 bg-white/[0.06] px-3 text-[14px] text-white outline-none transition-colors focus:border-butter">
                  <?php foreach ($headcountBands as $val => $label): ?>
                  <option value="<?php echo e($val); ?>"<?php echo $val === '' ? ' disabled' : ''; ?>><?php echo e($label); ?></option>
                  <?php endforeach; ?>
                </select>
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="budgetBand"></p>
              </div>
              <div class="flex flex-col gap-1.5">
                <label for="rfp-travel-month" class="text-[12px] font-semibold text-white/80">Travel dates / window</label>
                <input id="rfp-travel-month" name="travelMonth" maxlength="60" placeholder="e.g. Late Jan 2027, 4 nights" class="rfp-input h-11 rounded-xl border border-white/15 bg-white/[0.06] px-3 text-[14px] text-white outline-none transition-colors placeholder:text-white/40 focus:border-butter">
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="travelMonth"></p>
              </div>
              <div class="flex flex-col gap-1.5">
                <label for="rfp-destination" class="text-[12px] font-semibold text-white/80">Primary destination</label>
                <select id="rfp-destination" name="destination" class="rfp-input h-11 rounded-xl border border-white/15 bg-white/[0.06] px-3 text-[14px] text-white outline-none transition-colors focus:border-butter">
                  <?php foreach ($destinations as $val => $label): ?>
                  <option value="<?php echo e($val); ?>"<?php echo $val === '' ? ' disabled selected' : ''; ?>><?php echo e($label); ?></option>
                  <?php endforeach; ?>
                </select>
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="destination"></p>
              </div>
              <div class="flex flex-col gap-1.5">
                <label for="rfp-budget" class="text-[12px] font-semibold text-white/80">Budget band (total)</label>
                <select id="rfp-budget" name="travelers" class="rfp-input h-11 rounded-xl border border-white/15 bg-white/[0.06] px-3 text-[14px] text-white outline-none transition-colors focus:border-butter">
                  <?php foreach ($budgetBands as $val => $label): ?>
                  <option value="0"<?php echo $val === '' ? ' selected' : ''; ?>><?php echo e($label); ?></option>
                  <?php endforeach; ?>
                </select>
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="travelers"></p>
              </div>
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="rfp-requirements" class="text-[12px] font-semibold text-white/80">Requirements &amp; objectives</label>
              <textarea id="rfp-requirements" name="message" rows="5" maxlength="3000" placeholder="Offsite objective, team mix (engineers / leadership / spouses), must-have venues, dietary needs (veg / Jain / halal), conference / A/V setup, team-building activities, billing entity (India / Philippines), GST / VAT invoicing needs…" class="rfp-input rounded-xl border border-white/15 bg-white/[0.06] px-3 py-2 text-[14px] text-white outline-none transition-colors placeholder:text-white/40 focus:border-butter"></textarea>
              <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="message"></p>
            </div>

            <input type="hidden" name="tripType" value="CORPORATE">
            <input type="hidden" name="phoneCountryCode" value="+">
            <input type="hidden" name="flexibleDates" value="0">
            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

            <label class="flex items-start gap-2.5 rounded-xl border border-white/10 bg-white/[0.04] px-3 py-2.5 text-[12.5px] leading-relaxed text-white/70">
              <input type="checkbox" name="consent" value="1" required class="mt-0.5 h-4 w-4 shrink-0 rounded border-white/30 accent-butter">
              <span>I am authorised to share this RFP on behalf of the company and agree to be contacted by <?php echo e(brand()); ?> about this enquiry. I have read the <a href="<?php echo e(url('privacy.php')); ?>" class="text-butter underline hover:text-butter/80">Privacy Policy</a>.</span>
            </label>

            <button type="submit" id="rfpSubmit" class="flex min-h-[52px] w-full items-center justify-center gap-2.5 rounded-2xl bg-butter text-[15px] font-bold text-ink shadow-lift transition-all duration-300 hover:-translate-y-0.5 hover:brightness-110 active:scale-[0.98] disabled:opacity-60">
              <?php echo icon('send', 'h-4 w-4'); ?>
              Submit RFP
            </button>
            <p class="text-center text-[11px] text-white/45">Typical response: within one working day, from a named account manager — not a call centre.</p>
          </form>
        </div>

        <?php /* Downloadable capability deck placeholder */ ?>
        <div class="mt-10 rounded-2xl border border-white/10 bg-white/[0.04] p-5">
          <div class="flex flex-col items-start gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
              <p class="font-display text-[15px] font-semibold text-white">Capability deck</p>
              <p class="mt-1 text-[12px] leading-relaxed text-white/65">A 6-page PDF overview of our B2B desk — venues, SLAs, invoicing options and a sample itinerary. Anonymised / placeholder — the full deck is shared after the first call.</p>
            </div>
            <a href="<?php echo e(url('assets/downloads/sample-ops-sheet.pdf')); ?>" download class="inline-flex min-h-11 shrink-0 items-center gap-2 rounded-full border border-white/20 bg-white/[0.06] px-4 text-[13px] font-semibold text-white transition-colors hover:bg-white/[0.12] active:scale-[0.98]">
              <?php echo icon('file-check', 'h-4 w-4 text-butter'); ?>
              Download deck (PDF)
            </a>
          </div>
        </div>

        <div class="mt-8 flex flex-col items-start gap-3 sm:flex-row sm:items-center sm:justify-between rounded-2xl border border-white/10 bg-white/[0.04] p-5">
          <div>
            <p class="text-[12px] text-white/65">Prefer a quick call first?</p>
            <p class="mt-1 text-[13.5px] font-semibold text-white">Email <a href="mailto:<?php echo e($emailAddr); ?>?subject=Corporate%20MICE%20RFP" class="text-butter underline hover:text-butter/80"><?php echo e($emailAddr); ?></a> or WhatsApp the B2B desk directly.</p>
          </div>
          <a href="<?php echo e($waRfp); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 shrink-0 items-center gap-2 rounded-full bg-whatsapp px-5 text-[13px] font-bold text-whatsapp-foreground transition-transform hover:-translate-y-0.5 active:scale-[0.98]">
            <?php echo icon('message-circle', 'h-4 w-4'); ?>
            WhatsApp the B2B desk
          </a>
        </div>
      </div>
    </section>

  </main>
</div>

<script>
/* UX-36: lightweight RFP form handler — same contract as the enquiry form,
   but fields are remapped server-side via the api/enquiries.php endpoint.
   Reuses the main.js toast helper. */
(function () {
  'use strict';
  var form = document.getElementById('corporateRfpForm');
  if (!form) return;
  var submitBtn = document.getElementById('rfpSubmit');
  var EMAIL_RE = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

  function setErrors(errors) {
    form.querySelectorAll('.field-error').forEach(function (p) {
      p.classList.add('hidden'); p.textContent = '';
    });
    Object.keys(errors || {}).forEach(function (key) {
      var p = form.querySelector('[data-error-for="' + key + '"]');
      if (p) { p.textContent = errors[key]; p.classList.remove('hidden'); }
    });
  }

  form.addEventListener('submit', function (e) {
    e.preventDefault();
    var data = {
      name: form.name.value.trim(),
      email: form.email.value.trim(),
      phone: form.phone.value.trim(),
      phoneCountryCode: '+',
      budgetBand: form.budgetBand ? form.budgetBand.value : '',
      flexibleDates: 0,
      originCity: form.originCity.value.trim(),
      destination: form.destination ? form.destination.value : '',
      travelMonth: form.travelMonth.value.trim(),
      travelers: 0,
      tripType: 'CORPORATE',
      message: form.message.value.trim(),
      csrf_token: form.csrf_token.value
    };
    var errors = {};
    if (data.name.length < 2) errors.name = 'Please share your company name';
    if (!EMAIL_RE.test(data.email)) errors.email = 'Please enter a valid work email';
    if (data.phone.length < 6) errors.phone = 'Please share a WhatsApp / phone number';
    if (data.originCity.length < 2) errors.originCity = 'Please share the contact person name';
    setErrors(errors);
    if (Object.keys(errors).length > 0) return;

    var orig = submitBtn.innerHTML;
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" class="h-4 w-4 animate-spin" aria-hidden="true"><path d="M21 12a9 9 0 1 1-6.219-8.56"/></svg> Sending…';
    fetch(form.getAttribute('action'), {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    }).then(function (res) { return res.json().catch(function () { return null; }); })
      .then(function (out) {
        if (out && out.ok) {
          form.reset();
          setErrors({});
          if (window.acoToast) {
            window.acoToast('RFP received', 'A named account manager will respond within one working day.', 'success');
          }
          try { document.dispatchEvent(new CustomEvent('aco:enquiry:success')); } catch (e) {}
        } else {
          setErrors(out && out.fieldErrors ? out.fieldErrors : {});
          if (window.acoToast) {
            window.acoToast('Please check the form', (out && out.error) ? out.error : 'A couple of fields need a second look.', 'error');
          }
        }
      }).catch(function () {
        if (window.acoToast) {
          window.acoToast('Something went wrong', 'Please try WhatsApp instead — we reply fastest there.', 'error');
        }
      }).finally(function () {
        submitBtn.disabled = false;
        submitBtn.innerHTML = orig;
      });
  });
})();
</script>

<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
