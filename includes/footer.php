<?php
/**
 * Site footer (deep-ocean editorial close) + mobile CTA bar + scripts.
 * Original SiteFooter + MobileCtaBar ka PHP replica — DB-driven contact.
 */
$navMode = $navMode ?? 'home';
$year    = date('Y');

/* FULL SITE translation: footer destination links DB se (translated names) */
$footerDestLinks = ['PH' => [], 'IN' => []];
try {
    foreach (qall('SELECT id, name, country FROM destinations WHERE status = 1 ORDER BY sort_order ASC, id ASC') as $fd) {
        $fc = (strtoupper((string) $fd['country']) === 'IN') ? 'IN' : 'PH';
        $footerDestLinks[$fc][] = tr_text('dest.' . $fd['id'] . '.name', (string) $fd['name']);
    }
} catch (Throwable $ex) {
    /* DB na ho to original static lists */
}
if (!$footerDestLinks['PH']) {
    $footerDestLinks['PH'] = ['Manila', 'Boracay', 'Palawan — El Nido & Coron', 'Cebu & Bohol', 'Siargao'];
}
if (!$footerDestLinks['IN']) {
    $footerDestLinks['IN'] = ['Kerala Wellness & Ayurveda', 'Golden Triangle', 'Rishikesh & Spiritual Circuits', 'Faith Circuits'];
}
$PH_LINKS  = $footerDestLinks['PH'];
$IN_LINKS  = $footerDestLinks['IN'];
$PLAN_LINKS = [
    ['label' => t('footer.plan_itineraries', 'Signature itineraries'), 'href' => go('itineraries')],
    ['label' => t('footer.plan_travelinfo', 'Travel Info Hub'),       'href' => go('travel-info')],
    ['label' => t('footer.plan_bulletin', 'Corridor bulletin'),     'href' => go('bulletin')],
    ['label' => t('footer.plan_faq', 'FAQs'),                  'href' => go('faq')],
    ['label' => t('footer.plan_mice', 'Corporate & MICE'),      'href' => url('corporate.php')],
];
$waNumber   = preg_replace('/\D+/', '', setting('wa_number', '919876543210'));
$phoneDisp  = setting('phone_display', '+91 98765 43210');
/* UX-54: Manila contact + PHP pricing (audience = Philippines) */
$manilaPhone       = preg_replace('/\D+/', '', setting('manila_phone', '639178005599'));
$manilaPhoneDisp   = setting('manila_phone_display', '+63 917 800 5599');
$phpPaymentNote    = setting('php_payment_note', '');
$emailAddr  = setting('contact_email', 'hello@archipelagoandco.com');
$citiesTxt  = setting('cities', 'New Delhi · Manila');
/* FULL SITE translation: settings-driven footer text (hi/tl) */
$citiesTxt     = tr_text('setting.cities', $citiesTxt);
$footerAbout   = tr_text('setting.footer_about', setting('footer_about', 'The boutique travel specialist for the India ⇄ Philippines corridor — leisure, honeymoon, wellness and corporate journeys, both directions.'));
$footerCredit  = tr_text('setting.footer_credit', setting('footer_credit', 'Visa & entry rules reverified monthly against official DFA / MEA sources. Ticketing partners and ground handlers verified for every departure.'));
/* If admin filled real entity/accreditation info, show it instead of the generic line */
$_entityLine = '';
$_regEntity = setting('registered_entity', '');
$_gstin = setting('gstin', '');
$_iata = setting('accreditation_iata', '');
$_dot = setting('accreditation_dot', '');
if ($_regEntity) { $_entityLine .= $_regEntity; }
if ($_gstin) { $_entityLine .= ($_entityLine ? ' · ' : '') . 'GSTIN: ' . $_gstin; }
if ($_iata) { $_entityLine .= ($_entityLine ? ' · ' : '') . 'IATA #' . $_iata; }
if ($_dot) { $_entityLine .= ($_entityLine ? ' · ' : '') . 'DOT #' . $_dot; }
if ($_entityLine) { $footerCredit = $_entityLine; }
$footerTagline = tr_text('setting.brand_tagline', setting('brand_tagline', 'India ⇄ Philippines Travel Specialist'));
?>
<footer class="relative mt-auto overflow-hidden bg-deep text-deep-foreground">
  <div aria-hidden class="pointer-events-none absolute inset-0 aurora-dark opacity-60"></div>
  <div aria-hidden class="pointer-events-none absolute inset-0 grain opacity-[0.05]"></div>

  <div class="relative mx-auto max-w-7xl px-4 pb-10 pt-16 sm:px-6">
    <div class="grid gap-10 md:grid-cols-[1.3fr_1fr_1fr_1fr_1.2fr]">
      <!-- Brand -->
      <div>
        <div class="flex items-center gap-3">
          <span class="flex h-10 w-10 items-center justify-center rounded-2xl bg-butter text-ink">
            <?php echo icon('plane', 'h-4.5 w-4.5 -rotate-45'); ?>
          </span>
          <p class="font-display text-lg font-semibold"><?php echo e(brand()); ?></p>
        </div>
        <p class="mt-2 text-[13px] leading-relaxed text-white/60">
          <?php echo e($footerAbout); ?>
        </p>
        <p class="mt-4 inline-flex items-center gap-2 rounded-full border border-white/15 px-3.5 py-1.5 text-[11px] font-semibold text-white/70">
          <?php echo icon('map-pin', 'h-3 w-3 text-butter'); ?>
          <?php echo e($citiesTxt); ?>
        </p>
      </div>

      <!-- Philippines -->
      <nav aria-label="Philippines destinations">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-butter/90"><?php echo t('footer.philippines', 'Philippines'); ?></p>
        <div class="mt-3">
          <?php foreach ($PH_LINKS as $label): ?>
          <a href="<?php echo e(go('destinations')); ?>" class="block py-1.5 text-[13.5px] text-white/65 transition-colors hover:text-white"><?php echo e($label); ?></a>
          <?php endforeach; ?>
        </div>
      </nav>

      <!-- India -->
      <nav aria-label="India destinations">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-butter/90"><?php echo t('footer.india', 'India'); ?></p>
        <div class="mt-3">
          <?php foreach ($IN_LINKS as $label): ?>
          <a href="<?php echo e(go('destinations')); ?>" class="block py-1.5 text-[13.5px] text-white/65 transition-colors hover:text-white"><?php echo e($label); ?></a>
          <?php endforeach; ?>
        </div>
      </nav>

      <!-- Plan -->
      <nav aria-label="Plan your trip">
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-butter/90"><?php echo t('footer.plan', 'Plan'); ?></p>
        <div class="mt-3">
          <?php foreach ($PLAN_LINKS as $link): ?>
          <a href="<?php echo e($link['href']); ?>" class="block py-1.5 text-[13.5px] text-white/65 transition-colors hover:text-white"><?php echo e($link['label']); ?></a>
          <?php endforeach; ?>
        </div>
      </nav>

      <!-- Talk to us -->
      <div>
        <p class="text-[11px] font-bold uppercase tracking-[0.2em] text-butter/90"><?php echo t('footer.talk', 'Talk to us'); ?></p>
        <div class="mt-3 flex flex-col">
          <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" class="flex items-center gap-2.5 py-1.5 text-[13.5px] text-white/65 transition-colors hover:text-white">
            <?php echo icon('message-circle', 'h-4 w-4 shrink-0 text-whatsapp'); ?>
            <?php echo t('footer.wa_fastest', 'WhatsApp — fastest reply'); ?>
          </a>
          <a href="tel:+<?php echo e($waNumber); ?>" class="audience-in-phone flex items-center gap-2.5 py-1.5 text-[13.5px] text-white/65 transition-colors hover:text-white">
            <?php echo icon('phone', 'h-4 w-4 shrink-0 text-lagoon'); ?>
            <?php echo e($phoneDisp); ?>
          </a>
          <?php /* UX-54: Manila phone shown only when audience=Philippines (CSS) */ ?>
          <a href="tel:+<?php echo e($manilaPhone); ?>" class="audience-ph-phone flex items-center gap-2.5 py-1.5 text-[13.5px] text-white/65 transition-colors hover:text-white">
            <?php echo icon('phone', 'h-4 w-4 shrink-0 text-lagoon'); ?>
            <?php echo e($manilaPhoneDisp); ?> <span class="text-[10.5px] uppercase tracking-[0.12em] text-butter/80">Manila</span>
          </a>
          <a href="mailto:<?php echo e($emailAddr); ?>" class="flex items-center gap-2.5 py-1.5 text-[13.5px] text-white/65 transition-colors hover:text-white">
            <?php echo icon('mail', 'h-4 w-4 shrink-0 text-lagoon'); ?>
            <?php echo e($emailAddr); ?>
          </a>
          <a href="<?php echo e(go('enquire')); ?>" class="flex items-center gap-2.5 py-1.5 text-[13.5px] text-white/65 transition-colors hover:text-white">
            <?php echo t('footer.enquiry_form', 'Enquiry form'); ?>
          </a>
          <a href="<?php echo e(url('corporate.php')); ?>" class="flex items-center gap-2.5 py-1.5 text-[13.5px] text-white/65 transition-colors hover:text-white">
            <?php echo t('footer.plan_mice', 'Corporate & MICE'); ?>
          </a>
        </div>
      </div>
    </div>

    <!-- Bottom bar -->
    <div class="mt-12 flex flex-col gap-4 border-t border-white/10 pt-6 sm:flex-row sm:items-center sm:justify-between">
      <p class="text-[12px] text-white/45">
        © <?php echo e($year); ?> <?php echo e(brand()); ?> — <?php echo t('footer.made_for', 'made for the India ⇄ Philippines corridor.'); ?>
      </p>
      <nav class="flex flex-wrap items-center gap-x-5 gap-y-2 text-[12px] font-medium" aria-label="Legal" style="display:flex;flex-wrap:wrap;align-items:center;column-gap:1.25rem;row-gap:0.5rem">
        <a class="text-white/55 transition-colors hover:text-white hover:underline underline-offset-2" href="<?php echo e(url('privacy.php')); ?>">Privacy Policy</a>
        <span aria-hidden="true" style="color:rgba(255,255,255,0.2)">·</span>
        <a class="text-white/55 transition-colors hover:text-white hover:underline underline-offset-2" href="<?php echo e(url('terms.php')); ?>">Terms of Service</a>
        <span aria-hidden="true" style="color:rgba(255,255,255,0.2)">·</span>
        <a class="text-white/55 transition-colors hover:text-white hover:underline underline-offset-2" href="<?php echo e(url('refund.php')); ?>">Cancellation &amp; Refund</a>
      </nav>
      <p class="text-[11px] text-white/35">
        <?php echo e($footerCredit); ?>
      </p>
    </div>
  </div>
</footer>

<!-- Mobile conversion bar -->
<div class="fixed inset-x-0 bottom-0 z-50 md:hidden" role="navigation" aria-label="Quick actions">
  <div class="mx-3 mb-[calc(10px+env(safe-area-inset-bottom))] flex gap-2.5 rounded-2xl border border-foreground/10 bg-card/92 p-2 shadow-lift backdrop-blur-lg">
    <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with a trip designer on WhatsApp" class="flex h-12 flex-1 items-center justify-center gap-2 rounded-xl bg-whatsapp text-[14px] font-bold text-whatsapp-foreground active:scale-[0.98]">
      <?php echo icon('message-circle', 'h-4.5 w-4.5'); ?>
      <?php echo t('footer.bar_whatsapp', 'WhatsApp'); ?>
    </a>
    <a href="tel:+<?php echo e($waNumber); ?>" aria-label="Call <?php echo e($phoneDisp); ?>" class="audience-in-phone flex h-12 flex-1 items-center justify-center gap-2 rounded-xl border border-foreground/15 bg-card text-[14px] font-bold text-ink active:scale-[0.98]">
      <?php echo icon('phone', 'h-4.5 w-4.5'); ?>
      <?php echo t('footer.bar_call', 'Call'); ?>
    </a>
    <?php /* UX-54: Manila call button (audience = Philippines) */ ?>
    <a href="tel:+<?php echo e($manilaPhone); ?>" aria-label="Call <?php echo e($manilaPhoneDisp); ?> Manila" class="audience-ph-phone flex h-12 flex-1 items-center justify-center gap-2 rounded-xl border border-foreground/15 bg-card text-[14px] font-bold text-ink active:scale-[0.98]">
      <?php echo icon('phone', 'h-4.5 w-4.5'); ?>
      <?php echo t('footer.bar_call', 'Call'); ?>
    </a>
  </div>
</div>

<!-- Toast container (JS enquiries) -->
<div id="toastRoot" class="pointer-events-none fixed right-4 top-4 z-[95] flex w-[384px] max-w-[calc(100vw-2rem)] flex-col gap-2"></div>

<script>
/* JS strings current language mein — main.js window.ACO_I18N parhta hai */
window.ACO_I18N = {
  menu_open:  <?php echo json_encode(t('js.menu_open', 'Open menu')); ?>,
  menu_close: <?php echo json_encode(t('js.menu_close', 'Close menu')); ?>,
  err_name:   <?php echo json_encode(t('js.err_name', 'Please share your full name')); ?>,
  err_email:  <?php echo json_encode(t('js.err_email', 'Please enter a valid email address')); ?>,
  sending:    <?php echo json_encode(t('js.sending', 'Sending…')); ?>,
  ok_title:   <?php echo json_encode(t('js.ok_title', 'Enquiry received')); ?>,
  ok_text:    <?php echo json_encode(t('js.ok_text', 'We usually reply within working hours — check WhatsApp for a hello.')); ?>,
  err_title:  <?php echo json_encode(t('js.err_title', 'Please check the form')); ?>,
  err_text:   <?php echo json_encode(t('js.err_text', 'A couple of fields need a second look.')); ?>,
  net_title:  <?php echo json_encode(t('js.net_title', 'Something went wrong')); ?>,
  net_text:   <?php echo json_encode(t('js.net_text', 'Please try WhatsApp instead — we reply fastest there.')); ?>
};
</script>
<script src="<?php echo e(url('assets/js/main.js') . '?v=' . asset_v('assets/js/main.js')); ?>" defer></script>
<script src="<?php echo e(url('assets/js/analytics.js') . '?v=' . asset_v('assets/js/analytics.js')); ?>" defer></script>
<script src="<?php echo e(url('assets/js/audience.js') . '?v=' . asset_v('assets/js/audience.js')); ?>"></script>
<script src="<?php echo e(url('assets/js/cookie-consent.js') . '?v=' . asset_v('assets/js/cookie-consent.js')); ?>" defer></script>
<script src="<?php echo e(url('assets/js/seo-tools.js') . '?v=' . asset_v('assets/js/seo-tools.js')); ?>" defer></script>
<?php /* UX-33: inject Search Console + Clarity config from settings (loaded only after consent = 'all') */ ?>
<script>window.ACO_SEO_TOOLS = {
  searchConsoleVerification: <?php echo json_encode(setting('search_console_verification', '')); ?>,
  clarityProjectId: <?php echo json_encode(setting('clarity_project_id', '')); ?>
};</script>
<?php /* UX-46: currency toggle — every page, low cost */ ?>
<script src="<?php echo e(url('assets/js/currency-toggle.js') . '?v=' . asset_v('assets/js/currency-toggle.js')); ?>" defer></script>
<?php /* UX-58: tour filter buttons (only on tours.php) */ ?>
<?php if (($currentPage ?? '') === 'tours.php'): ?>
<script src="<?php echo e(url('assets/js/tour-filters.js') . '?v=' . asset_v('assets/js/tour-filters.js')); ?>" defer></script>
<?php endif; ?>
<?php /* UX-59: cost estimator (only on tours.php) */ ?>
<?php if (($currentPage ?? '') === 'tours.php'): ?>
<script src="<?php echo e(url('assets/js/cost-estimator.js') . '?v=' . asset_v('assets/js/cost-estimator.js')); ?>" defer></script>
<?php endif; ?>
<?php if (!empty($isHome)): ?>
<script src="<?php echo e(url('assets/js/home.js') . '?v=' . asset_v('assets/js/home.js')); ?>" defer></script>
<?php endif; ?>
</body>
</html>
