<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Shared premium closing CTA ("Final call")
 *  Deep-ocean band + dotted flight-path art + boarding-pass mini
 *  card + trust chip row. Har page ka signature closing block.
 *
 *  Configure before include (all optional):
 *    $ctaEyebrow   string  — uppercase kicker (default 'Final call')
 *    $ctaTitle     string  — HTML allowed (gradient italic spans)
 *    $ctaText      string  — supporting line
 *    $ctaPrimary   array   — ['label','href','icon','external']
 *    $ctaSecondary array   — same shape
 *    $ctaNote      string  — microcopy under the buttons
 * ============================================================
 */
$ctaEyebrow = $ctaEyebrow ?? t('cta.eyebrow', 'Final call');
$ctaTitle   = $ctaTitle ?? t('cta.title', 'Your window seat is <span class="text-gradient-sun italic">still open.</span>');
$ctaText    = $ctaText ?? t('cta.text', 'Tell us your dates — a named trip designer replies in the same thread from first idea to your flight home.');
$ctaNote    = $ctaNote ?? t('cta.note', 'No call centres. No forced enquiries. Just one designer and one honest plan.');

$ctaPrimary = $ctaPrimary ?? [
    'label'   => t('cta.primary_wa', 'WhatsApp the desk'),
    'href'    => wa_link(),
    'icon'    => 'message-circle',
    'external'=> true,
];
if (!isset($ctaSecondary)) {
    $ctaSecondary = [
        'label'   => t('cta.secondary_enquiry', 'Send an enquiry'),
        'href'    => url('contact.php'),
        'icon'    => 'send',
        'external'=> false,
    ];
}

$ctaChips = [
    ['icon' => 'shield',      'label' => t('cta.chip_iata', 'IATA-accredited ticketing')],
    ['icon' => 'stamp',       'label' => t('cta.chip_dot', 'DOT-accredited ground handlers')],
    ['icon' => 'badge',       'label' => t('cta.chip_visa', '14-day visa-free entry')],
    ['icon' => 'plane',       'label' => t('cta.chip_flight', 'Non-stop Delhi → Manila')],
    ['icon' => 'phone',       'label' => t('cta.chip_line', '24/7 line while travelling')],
];

$phoneDisp = setting('phone_display', '+91 98765 43210');
?>
<section aria-label="Start planning with <?php echo e(brand()); ?>" class="relative z-[1] overflow-clip bg-deep py-20 text-deep-foreground sm:py-24 lg:py-28">
  <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
  <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>

  <!-- dotted flight-path art (desktop only) -->
  <svg aria-hidden="true" class="pointer-events-none absolute -right-24 top-8 hidden h-[420px] w-[720px] text-white/25 lg:block" viewBox="0 0 720 420" fill="none">
    <path d="M-40 360 C 140 300, 220 140, 400 120 S 660 200, 760 60" stroke="currentColor" stroke-width="1.5" stroke-dasharray="2 10" stroke-linecap="round" opacity="0.7"/>
    <circle cx="120" cy="318" r="4" fill="currentColor" opacity="0.5"/>
    <circle cx="400" cy="120" r="5" fill="#F2B84B" opacity="0.9"/>
    <circle cx="620" cy="128" r="4" fill="currentColor" opacity="0.5"/>
    <g transform="translate(540 96) rotate(-18)" opacity="0.85">
      <path d="M17.8 19.2 16 11l3.5-3.5C21 6 21.5 4 21 3c-1-.5-3 0-4.5 1.5L13 8 4.8 6.2c-.5-.1-.9.1-1.1.5l-.3.5c-.2.5-.1 1 .3 1.3L9 12l-2 3H4l-1 1 3 2 2 3 1-1v-3l3-2 3.5 5.3c.3.4.8.5 1.3.3l.5-.2c.4-.3.6-.7.5-1.2z" fill="#F2B84B" stroke="none"/>
    </g>
    <g opacity="0.35" font-family="ui-monospace, monospace" font-size="10" letter-spacing="0.25em" fill="currentColor">
      <text x="86" y="345">DEL</text>
      <text x="596" y="153">MNL</text>
    </g>
  </svg>

  <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
    <div class="grid items-center gap-10 lg:grid-cols-[1.15fr_0.85fr] lg:gap-14">

      <!-- left: copy + actions -->
      <div>
        <div class="rv">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">
            <span aria-hidden class="h-px w-8 bg-white/25"></span>
            <?php echo e($ctaEyebrow); ?>
          </p>
        </div>
        <h2 class="mt-4 font-display text-[clamp(2rem,4.6vw,3.4rem)] font-medium leading-[1.06] text-white">
          <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo $ctaTitle; /* static trusted copy */ ?></span></span>
        </h2>
        <div class="rv rv-d2">
          <p class="mt-5 max-w-xl text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo e($ctaText); ?></p>
        </div>

        <div class="rv rv-d3 mt-8 flex flex-wrap items-center gap-3">
          <a href="<?php echo e($ctaPrimary['href']); ?>"<?php echo !empty($ctaPrimary['external']) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> class="group flex min-h-[52px] items-center gap-2.5 rounded-full bg-whatsapp px-7 text-[15px] font-bold text-whatsapp-foreground shadow-lift transition-all duration-300 hover:-translate-y-0.5 hover:shadow-deep active:scale-[0.98]">
            <?php echo icon($ctaPrimary['icon'] ?? 'message-circle', 'h-5 w-5'); ?>
            <?php echo e($ctaPrimary['label']); ?>
            <?php echo icon('arrow-up-right', 'h-4 w-4 opacity-0 transition-all duration-300 group-hover:opacity-80'); ?>
          </a>
          <?php if (!empty($ctaSecondary)): ?>
          <a href="<?php echo e($ctaSecondary['href']); ?>"<?php echo !empty($ctaSecondary['external']) ? ' target="_blank" rel="noopener noreferrer"' : ''; ?> class="flex min-h-[52px] items-center gap-2.5 rounded-full border border-white/20 bg-white/[0.06] px-7 text-[14.5px] font-semibold text-white backdrop-blur-sm transition-all duration-300 hover:-translate-y-0.5 hover:bg-white/[0.12] active:scale-[0.98]">
            <?php echo icon($ctaSecondary['icon'] ?? 'send', 'h-4.5 w-4.5'); ?>
            <?php echo e($ctaSecondary['label']); ?>
          </a>
          <?php endif; ?>
        </div>

        <div class="rv rv-d4 mt-5">
          <p class="flex items-center gap-2.5 text-[12.5px] text-white/55">
            <span aria-hidden class="flex -space-x-2">
              <span class="flex h-6 w-6 items-center justify-center rounded-full bg-butter text-[9px] font-bold text-ink ring-2 ring-deep">A</span>
              <span class="flex h-6 w-6 items-center justify-center rounded-full bg-lagoon text-[9px] font-bold text-white ring-2 ring-deep">R</span>
              <span class="flex h-6 w-6 items-center justify-center rounded-full bg-terracotta text-[9px] font-bold text-white ring-2 ring-deep">K</span>
            </span>
            <?php echo e($ctaNote); ?>
          </p>
        </div>
      </div>

      <!-- right: boarding-pass mini card -->
      <div class="rv rv-d3 relative">
        <div aria-hidden class="absolute -inset-3 -z-10 rounded-[2.25rem] bg-butter/10 blur-2xl"></div>
        <div class="glass-dark relative overflow-hidden rounded-[1.75rem] p-6 shadow-deep sm:p-7">
          <div class="flex items-center justify-between">
            <p class="font-mono text-[10px] tracking-[0.3em] text-white/60"><?php echo t('cta.boarding_pass', 'BOARDING PASS'); ?></p>
            <span class="inline-flex items-center gap-1.5 rounded-full bg-whatsapp/15 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.08em] text-whatsapp">
              <span aria-hidden class="pulse-ring h-1.5 w-1.5 rounded-full bg-whatsapp"></span>
              <?php echo t('cta.desk_live', 'Desk live'); ?>
            </span>
          </div>

          <div class="mt-5 flex items-center justify-between gap-4">
            <div>
              <p class="font-display text-[1.7rem] font-semibold leading-none text-white">DEL</p>
              <p class="mt-1 text-[10.5px] uppercase tracking-[0.18em] text-white/50">New Delhi</p>
            </div>
            <div class="flex flex-1 flex-col items-center" aria-hidden="true">
              <span class="font-mono text-[9px] tracking-[0.24em] text-butter"><?php echo t('cta.nonstop', 'NON-STOP'); ?></span>
              <span class="my-1.5 flex w-full items-center gap-1.5">
                <span class="h-px flex-1 border-t border-dashed border-white/30"></span>
                <?php echo icon('plane', 'h-3.5 w-3.5 -rotate-0 text-butter'); ?>
                <span class="h-px flex-1 border-t border-dashed border-white/30"></span>
              </span>
              <span class="font-mono text-[9px] tracking-[0.14em] text-white/45"><?php echo t('cta.direct', '≈ 7h direct · since Oct 2025'); ?></span>
            </div>
            <div class="text-right">
              <p class="font-display text-[1.7rem] font-semibold leading-none text-white">MNL</p>
              <p class="mt-1 text-[10.5px] uppercase tracking-[0.18em] text-white/50">Manila</p>
            </div>
          </div>

          <div aria-hidden class="relative my-5">
            <span class="border-t border-dashed border-white/20"></span>
            <span class="absolute -left-[31px] top-1/2 h-4 w-4 -translate-y-1/2 rounded-full bg-deep ring-1 ring-white/20"></span>
            <span class="absolute -right-[31px] top-1/2 h-4 w-4 -translate-y-1/2 rounded-full bg-deep ring-1 ring-white/20"></span>
          </div>

          <div class="grid grid-cols-3 gap-3 text-center">
            <div class="rounded-xl bg-white/[0.06] px-2 py-3">
              <p class="font-display text-[15px] font-semibold text-butter"><?php echo t('cta.days14', '14 days'); ?></p>
              <p class="mt-0.5 text-[9.5px] uppercase tracking-[0.12em] text-white/55"><?php echo t('cta.visa_free', 'Visa-free entry'); ?></p>
            </div>
            <div class="rounded-xl bg-white/[0.06] px-2 py-3">
              <p class="font-display text-[15px] font-semibold text-butter"><?php echo t('cta.price78k', '₹78k+'); ?></p>
              <p class="mt-0.5 text-[9.5px] uppercase tracking-[0.12em] text-white/55"><?php echo t('cta.ground_person', 'Ground / person'); ?></p>
            </div>
            <div class="rounded-xl bg-white/[0.06] px-2 py-3">
              <p class="font-display text-[15px] font-semibold text-butter">24/7</p>
              <p class="mt-0.5 text-[9.5px] uppercase tracking-[0.12em] text-white/55"><?php echo t('cta.ground_line', 'Ground line'); ?></p>
            </div>
          </div>

          <p class="mt-5 flex items-center justify-center gap-2 rounded-xl bg-butter/10 px-3 py-2.5 text-[11.5px] font-semibold text-butter">
            <?php echo icon('phone', 'h-3.5 w-3.5'); ?>
            <?php echo t('cta.prefer_talk', 'Prefer to talk?'); ?> <?php echo e($phoneDisp); ?>
          </p>
        </div>
      </div>
    </div>

    <!-- trust chip rail -->
    <div class="rv rv-d2 mt-12 flex flex-wrap items-center justify-center gap-x-2.5 gap-y-2.5 border-t border-white/10 pt-7 lg:justify-between">
      <?php foreach ($ctaChips as $chip): ?>
      <span class="inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/[0.05] px-3.5 py-1.5 text-[11px] font-semibold text-white/70">
        <?php echo icon($chip['icon'], 'h-3.5 w-3.5 text-butter'); ?>
        <?php echo e($chip['label']); ?>
      </span>
      <?php endforeach; ?>
    </div>
  </div>
</section>
