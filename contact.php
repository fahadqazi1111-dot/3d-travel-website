<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Contact / Start planning
 *  Contact panel + enquiry form (JS → api/enquiries.php → DB).
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'contact.php';
$pageTitle   = t('p_contact.doc_title', 'Contact') . ' — ' . brand();
$pageDesc    = 'One short form — or one WhatsApp message. Get a real trip designer in the same thread, from first idea to your flight home.';
require_once ROOT_PATH . '/includes/head.php';

$waNumber  = preg_replace('/\D+/', '', setting('wa_number', '919876543210'));
$phoneDisp = setting('phone_display', '+91 98765 43210');
$emailAddr = setting('contact_email', 'hello@archipelagoandco.com');
$citiesTxt = setting('cities', 'New Delhi · Manila');
$desksLine = setting('desks_line', 'Desks in ' . $citiesTxt . ' · Mon–Sat, 9:30–19:00 IST · WhatsApp replies until 21:00 IST');
$desksLine = tr_text('setting.desks_line', $desksLine); // FULL SITE translation (hi/tl)
$citiesTxt = tr_text('setting.cities', $citiesTxt);
$tripTypes = trip_type_options();

/* UX-15: new contact-form option lists — country code + budget band */
$countryCodes = [
    '+91'  => 'India (+91)',
    '+63'  => 'Philippines (+63)',
    '+'    => 'Other (include country code)',
];
$budgetBands = [
    ''              => '— Select budget band —',
    'under_1l'      => 'Under ₹1,00,000 per person',
    '1l_2l'         => '₹1,00,000 – ₹2,00,000 per person',
    '2l_3l'         => '₹2,00,000 – ₹3,00,000 per person',
    'above_3l'      => 'Above ₹3,00,000 per person',
    'not_sure'      => 'Not sure yet — please advise',
];

/* UX-38: prefill the form from URL params — tour.php / cost estimator
   can deep-link with ?destination=X&trip_type=Y&origin=Z. */
$prefDestination = trim((string) ($_GET['destination'] ?? ''));
$prefTripType    = strtoupper(trim((string) ($_GET['trip_type'] ?? '')));
$prefOrigin      = trim((string) ($_GET['origin'] ?? ''));
$prefNights      = trim((string) ($_GET['nights'] ?? ''));
$prefTravelers   = trim((string) ($_GET['travelers'] ?? ''));
$prefBudgetBand  = trim((string) ($_GET['budget_band'] ?? ''));
/* Validate trip_type against the published list. */
if (!array_key_exists($prefTripType, $tripTypes)) {
    $prefTripType = 'LEISURE';
}
if (!array_key_exists($prefBudgetBand, $budgetBands)) {
    $prefBudgetBand = '';
}
/* If a tour title was passed as destination, also seed the message. */
$prefilledMessage = '';
if ($prefDestination !== '') {
    $prefilledMessage = 'I am interested in: ' . $prefDestination . '.';
    if ($prefNights !== '') {
        $prefilledMessage .= ' Approx. ' . $prefNights . ' nights.';
    }
    if ($prefTravelers !== '') {
        $prefilledMessage .= ' ' . $prefTravelers . ' traveller(s).';
    }
    $prefilledMessage .= ' Please share the day-by-day ops sheet and from-pricing for my dates.';
}
?>
<div class="page-shell flex min-h-screen flex-col overflow-x-clip pb-[calc(72px+env(safe-area-inset-bottom))] md:pb-0">

  <!-- page band: dark backdrop behind the fixed pill header -->
  <div class="relative overflow-clip bg-deep pb-16 pt-32 text-deep-foreground sm:pb-20 sm:pt-36">
    <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
    <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
      <div class="travora header-scope">
        <?php require ROOT_PATH . '/includes/hero-header.php'; ?>
      </div>
      <div class="mt-10 max-w-3xl">
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter"><?php echo t('sec11.eyebrow', 'Start planning'); ?></p>
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo t('sec11.title', 'Tell us where you&rsquo;re'); ?> <span class="text-gradient-sea italic"><?php echo t('sec11.title_em', 'dreaming of.'); ?></span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('sec11.sub', 'One short form — or one WhatsApp message. You get a real trip designer in the same thread, from first idea to your flight home.'); ?></p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">

    <!-- promise strip -->
    <section aria-label="Our enquiry promises" class="relative overflow-clip border-b border-foreground/8 bg-card/40">
      <div class="mx-auto grid max-w-7xl grid-cols-1 divide-y divide-foreground/8 px-4 sm:grid-cols-3 sm:divide-x sm:divide-y-0 sm:px-6">
        <?php
        $cPromises = [
            ['icon' => 'message-circle', 'big' => t('contact.p1_big', 'One designer, one thread'), 'label' => t('contact.p1_label', 'No call centres, no handoffs — the person who replies plans your trip.')],
            ['icon' => 'file-check',     'big' => t('contact.p2_big', 'Answers, not pushy sales'), 'label' => t('contact.p2_label', 'Honest from-pricing and real availability — no forced enquiries, ever.')],
            ['icon' => 'shield',         'big' => t('contact.p3_big', 'Official-source verified'), 'label' => t('contact.p3_label', 'Visa and flight rules rechecked against DFA / MEA before you commit.')],
        ];
        foreach ($cPromises as $pr): ?>
        <div class="flex flex-col items-start gap-2 px-5 py-7">
          <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sea text-lagoon"><?php echo icon($pr['icon'], 'h-4 w-4'); ?></span>
          <p class="text-[15px] font-bold text-ink"><?php echo e($pr['big']); ?></p>
          <p class="text-[11.5px] leading-relaxed text-muted-foreground"><?php echo e($pr['label']); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="enquire" class="relative scroll-mt-24 overflow-clip py-20 sm:py-24 lg:py-28">
      <div aria-hidden class="absolute inset-0 bg-gradient-to-b from-peach/35 via-background to-background"></div>

      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="mt-2 grid gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:gap-12">
          <!-- LEFT — contact panel -->
          <div class="rv flex flex-col gap-4">
            <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" class="flex min-h-[76px] items-center gap-4 rounded-[1.75rem] bg-whatsapp p-5 text-whatsapp-foreground shadow-lift transition-all duration-300 hover:-translate-y-1 active:scale-[0.98]">
              <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/20"><?php echo icon('message-circle', 'h-6 w-6'); ?></span>
              <span class="flex flex-col">
                <span class="text-[15.5px] font-bold"><?php echo t('enq.chat_designer', 'Chat on WhatsApp'); ?></span>
                <span class="text-[12.5px] text-whatsapp-foreground/85"><?php echo t('enq.chat_sub', 'Typical reply within working hours, same thread throughout'); ?></span>
              </span>
            </a>

            <div class="flex min-h-[64px] items-center gap-4 rounded-2xl border border-foreground/10 bg-card p-4 shadow-soft">
              <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sea text-lagoon"><?php echo icon('phone', 'h-4.5 w-4.5'); ?></span>
              <div class="flex flex-col">
                <a href="tel:+<?php echo e($waNumber); ?>" class="w-fit text-[14px] font-semibold text-ink transition-colors hover:text-terracotta"><?php echo e($phoneDisp); ?></a>
                <span class="text-[11px] text-muted-foreground"><?php echo t('enq.call_line', 'Call / WhatsApp — 24/7 line while travelling'); ?></span>
              </div>
            </div>

            <div class="flex min-h-[64px] items-center gap-4 rounded-2xl border border-foreground/10 bg-card p-4 shadow-soft">
              <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sea text-lagoon"><?php echo icon('mail', 'h-4.5 w-4.5'); ?></span>
              <div class="flex flex-col">
                <a href="mailto:<?php echo e($emailAddr); ?>" class="w-fit text-[14px] font-semibold text-ink transition-colors hover:text-terracotta"><?php echo e($emailAddr); ?></a>
                <span class="text-[11px] text-muted-foreground"><?php echo t('enq.mail_line', 'For itineraries, invoices and RFPs'); ?></span>
              </div>
            </div>

            <div class="rounded-2xl border border-foreground/8 bg-sand/70 p-4">
              <p class="text-[12.5px] leading-relaxed text-foreground/70">
                <?php echo icon('map-pin', 'mr-1.5 inline h-3.5 w-3.5 -translate-y-px text-lagoon'); ?>
                <?php echo e($desksLine); ?>
              </p>
            </div>
          </div>

          <!-- RIGHT — the form -->
          <div class="rv rv-d2">
            <div class="rounded-[1.75rem] border border-foreground/10 bg-card p-6 shadow-lift sm:p-8">
              <h3 class="font-display text-lg font-semibold text-ink"><?php echo t('enq.form_title', 'Get a custom itinerary'); ?></h3>
              <p class="mt-1 text-[12.5px] text-muted-foreground"><?php echo t('enq.required_note', 'Fields marked * are required.'); ?></p>

              <form novalidate id="enquiryForm" class="mt-6 flex flex-col" action="<?php echo e(url('api/enquiries.php')); ?>">
                <div class="grid gap-4 sm:grid-cols-2">
                  <div class="flex flex-col gap-1.5">
                    <label for="enq-name" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.name', 'Full name'); ?> <span aria-hidden class="text-terracotta">*</span></label>
                    <input id="enq-name" name="name" autocomplete="name" placeholder="e.g. Meera Krishnan" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                    <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="name"></p>
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label for="enq-email" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.email', 'Email'); ?> <span aria-hidden class="text-terracotta">*</span></label>
                    <input id="enq-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                    <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="email"></p>
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label for="enq-phone" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.phone', 'WhatsApp number'); ?> <span aria-hidden class="text-terracotta">*</span></label>
                    <div class="flex gap-2">
                      <select id="enq-country-code" name="phoneCountryCode" autocomplete="tel-country-code" class="enq-input h-11 enq-cc-select rounded-xl border border-foreground/15 bg-background px-2 text-[13.5px] outline-none transition-colors focus:border-lagoon">
                        <?php foreach ($countryCodes as $code => $label): ?>
                        <option value="<?php echo e($code); ?>"<?php echo $code === '+91' ? ' selected' : ''; ?>><?php echo e($label); ?></option>
                        <?php endforeach; ?>
                      </select>
                      <input id="enq-phone" name="phone" type="tel" autocomplete="tel" required placeholder="98765 43210" class="enq-input h-11 w-full flex-1 min-w-0 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                    </div>
                    <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="phone"></p>
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label for="enq-budget" class="text-[12px] font-semibold text-foreground/70">Budget band <span aria-hidden class="text-foreground/40">(per person)</span></label>
                    <select id="enq-budget" name="budgetBand" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                      <?php foreach ($budgetBands as $val => $label): ?>
                      <option value="<?php echo e($val); ?>"<?php echo $val === '' ? ' selected' : ''; ?>><?php echo e($label); ?></option>
                      <?php endforeach; ?>
                    </select>
                    <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="budgetBand"></p>
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label for="enq-origin" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.origin', 'Origin city'); ?></label>
                    <input id="enq-origin" name="originCity" autocomplete="address-level2" placeholder="Delhi, Mumbai, Manila …" value="<?php echo e($prefOrigin); ?>" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                    <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="originCity"></p>
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label for="enq-destination" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.destination', 'Destination'); ?></label>
                    <input id="enq-destination" name="destination" placeholder="Palawan, Kerala …" value="<?php echo e($prefDestination); ?>" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                    <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="destination"></p>
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label for="enq-month" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.month', 'Travel month'); ?></label>
                    <input id="enq-month" name="travelMonth" maxlength="20" placeholder="e.g. March 2027" value="<?php echo e($prefNights); ?>" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                    <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="travelMonth"></p>
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label for="enq-travelers" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.travelers', 'Travelers'); ?></label>
                    <input id="enq-travelers" name="travelers" type="number" min="1" max="200" step="1" inputmode="numeric" placeholder="2" value="<?php echo e($prefTravelers); ?>" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                    <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="travelers"></p>
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label for="enq-trip-type" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.trip_type', 'Trip type'); ?></label>
                    <select id="enq-trip-type" name="tripType" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                      <?php foreach ($tripTypes as $val => $label):
                        /* UX-36: skip CORPORATE on the consumer contact form — it
                           has its own page (corporate.php). */
                        if ($val === 'CORPORATE') continue;
                      ?>
                      <option value="<?php echo e($val); ?>"<?php echo $val === $prefTripType ? ' selected' : ''; ?>><?php echo e($label); ?></option>
                      <?php endforeach; ?>
                    </select>
                    <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="tripType"></p>
                  </div>

                  <div class="flex flex-col gap-1.5">
                    <label for="enq-budget" class="text-[12px] font-semibold text-foreground/70">Budget band <span aria-hidden class="text-foreground/40">(per person)</span></label>
                    <select id="enq-budget" name="budgetBand" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                      <?php foreach ($budgetBands as $val => $label): ?>
                      <option value="<?php echo e($val); ?>"<?php echo $val === $prefBudgetBand ? ' selected' : ''; ?><?php echo $val === '' ? ' disabled' : ''; ?>><?php echo e($label); ?></option>
                      <?php endforeach; ?>
                    </select>
                    <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="budgetBand"></p>
                  </div>

                  <div class="flex flex-col gap-1.5 sm:col-span-2">
                    <label for="enq-message" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.message', 'Message'); ?></label>
                    <textarea id="enq-message" name="message" rows="4" maxlength="2000" placeholder="Rough dates, trip style, anything we should know — veg/Jain meals, kids, celebrations …" class="enq-input rounded-xl border border-foreground/15 bg-background px-3 py-2 text-[14px] outline-none transition-colors focus:border-lagoon"><?php echo e($prefilledMessage); ?></textarea>
                    <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="message"></p>
                  </div>
                </div>

                <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

                <!-- UX-15: flexible dates checkbox (toggle beside the consent row) -->
                <label class="mt-2 flex items-start gap-2.5 rounded-xl border border-foreground/10 bg-background/50 px-3 py-2.5 text-[12.5px] leading-relaxed text-muted-foreground">
                  <input type="checkbox" name="flexibleDates" value="1" class="mt-0.5 h-4 w-4 shrink-0 rounded border-foreground/30 accent-lagoon">
                  <span>My travel dates are flexible — I am open to alternative windows if pricing or weather is better.</span>
                </label>

                <!-- UX-07: consent checkbox (DPDP Act aligned) -->
                <label class="mt-2 flex items-start gap-2.5 rounded-xl border border-foreground/10 bg-background/50 px-3 py-2.5 text-[12.5px] leading-relaxed text-muted-foreground">
                  <input type="checkbox" name="consent" value="1" required class="mt-0.5 h-4 w-4 shrink-0 rounded border-foreground/30 accent-lagoon">
                  <span>I agree to be contacted about my enquiry and have read the <a href="<?php echo e(url('privacy.php')); ?>" class="text-lagoon underline hover:text-lagoon/80">Privacy Policy</a>. My data is used only to plan my trip.</span>
                </label>

                <button type="submit" id="enqSubmit" class="mt-2 flex min-h-[52px] w-full items-center justify-center gap-2.5 rounded-2xl bg-ink text-[15px] font-semibold text-white shadow-lift transition-all duration-300 hover:-translate-y-0.5 hover:bg-terracotta active:scale-[0.98] disabled:opacity-60">
                  <?php echo icon('send', 'h-4 w-4'); ?>
                  <?php echo t('enq.submit', 'Send my enquiry'); ?>
                </button>

                <p class="mt-2 text-center text-[11px] text-muted-foreground"><?php echo t('enq.no_spam', 'No spam, no forced calls — one designer replies in one thread.'); ?></p>
              </form>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- FAQ teaser → shared premium CTA -->
    <?php
    $ctaEyebrow = t('contact.cta_eyebrow', 'Before you write');
    $ctaTitle   = t('contact.cta_title', 'Most answers are already on the <span class="text-gradient-sun italic">FAQ page.</span>');
    $ctaText    = t('contact.cta_text', 'Visa windows, the non-stop flight, honest costs, veg & Jain meals and how support works — plainly answered and reverified monthly against the official sources.');
    $ctaSecondary = [
        'label'   => t('contact.cta_read_faq', 'Read the FAQs'),
        'href'    => url('faqs.php'),
        'icon'    => 'badge',
        'external'=> false,
    ];
    $ctaNote = t('contact.cta_note', 'Prefer to skim first? The tours and destinations pages are one tap away.');
    require ROOT_PATH . '/includes/cta.php';
    ?>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
