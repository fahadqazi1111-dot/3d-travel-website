<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — FAQs (dedicated premium page)
 *  DB-driven answers (admin-managed) in the home accordion style,
 *  quick-answer cards + real-page CTAs.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'faqs.php';
$pageTitle   = t('p_faqs.doc_title', 'FAQs') . ' — ' . brand();
$pageDesc    = 'Straight answers on visas, flights, costs, meals and support for the India ⇄ Philippines corridor — reverified against official DFA and MEA sources.';

try {
    $faqs = qall('SELECT * FROM faqs WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    apply_content_translations($faqs, 'faq'); // FULL SITE translation (hi/tl)
} catch (Throwable $ex) {
    $faqs = [];
}

/* split into two balanced columns (like the home sheet) */
$half  = (int) ceil(count($faqs) / 2);
$columns = $faqs ? [$half > 0 ? array_slice($faqs, 0, $half) : [], array_slice($faqs, $half)] : [];

/* UX-47: FAQPage JSON-LD schema for rich results in search.
   Built BEFORE head.php is required so head.php can emit it. */
if ($faqs) {
    $faqSchema = [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => array_map(function ($f) {
            return [
                '@type'          => 'Question',
                'name'           => $f['question'],
                'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']],
            ];
        }, $faqs),
    ];
    $schemaJsonLd = '<script type="application/ld+json">'
        . json_encode($faqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
        . '</script>';
}

require_once ROOT_PATH . '/includes/head.php';

/* quick-answer cards */
$quick = [
    ['icon' => 'badge',     'kicker' => t('faq.q1_kicker', 'Visa'),     'big' => t('faq.q1_big', '14 days visa-free'),  'sub' => t('faq.q1_sub', 'Indian passports enter the Philippines visa-free (DFA MC 2025-003) with eTravel registration.')],
    ['icon' => 'plane',     'kicker' => t('faq.q2_kicker', 'Flights'),  'big' => t('faq.q2_big', 'Non-stop since Oct 2025'), 'sub' => t('faq.q2_sub', 'Air India flies Delhi → Manila direct — first time in history. One-stops still serve Cebu entries.')],
    ['icon' => 'rupee',     'kicker' => t('faq.q3_kicker', 'Pricing'),  'big' => t('faq.q3_big', 'INR, from ₹78k'),     'sub' => t('faq.q3_sub', 'Ground packages from ₹78,000 / person with honest from-pricing; flights at actuals.')],
    ['icon' => 'utensils',  'kicker' => t('faq.q4_kicker', 'Meals'),    'big' => t('faq.q4_big', 'Veg & Jain by default'), 'sub' => t('faq.q4_sub', 'Meal flags are written into every ops sheet and reconfirmed 24 hours ahead with hotels.')],
];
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
      <div class="mt-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div class="max-w-3xl">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter"><?php echo t('p_faqs.eyebrow', 'Questions, answered straight'); ?></p>
          <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo t('p_faqs.title', 'Everything travelers'); ?> <span class="text-gradient-sea italic"><?php echo t('p_faqs.title_em', 'ask us first.'); ?></span></h1>
          <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('p_faqs.sub', 'Visas, flights, costs, meals and support — answered plainly and reverified against official DFA and MEA sources before every booking.'); ?></p>
        </div>
        <div class="shrink-0">
          <p class="inline-flex items-center gap-2 rounded-full glass-dark px-4 py-2 text-[11.5px] font-semibold text-white">
            <?php echo icon('file-check', 'h-3.5 w-3.5 text-butter'); ?>
            <?php echo t('faq.badge', 'Rules reverified monthly'); ?>
          </p>
        </div>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">

    <!-- quick-answer cards -->
    <section aria-label="Quick answers" class="relative overflow-clip py-14 sm:py-16">
      <div aria-hidden class="aurora-light pointer-events-none absolute inset-0"></div>
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="stagger grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
          <?php foreach ($quick as $qi => $qk): ?>
          <div class="rv-item h-full">
            <div class="flex h-full flex-col rounded-[1.75rem] border border-foreground/8 bg-card p-6 shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift">
              <div class="flex items-center justify-between">
                <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-sea text-lagoon"><?php echo icon($qk['icon'], 'h-5 w-5'); ?></span>
                <span class="text-[10px] font-bold uppercase tracking-[0.18em] text-foreground/40"><?php echo e($qk['kicker']); ?></span>
              </div>
              <h2 class="mt-4 font-display text-[1.25rem] font-semibold text-ink"><?php echo e($qk['big']); ?></h2>
              <p class="mt-2 text-[12.5px] leading-relaxed text-muted-foreground"><?php echo e($qk['sub']); ?></p>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    <!-- the full FAQ sheet -->
    <section id="faq" class="relative scroll-mt-24 overflow-clip pb-20 sm:pb-24 lg:pb-28">
      <div aria-hidden class="absolute inset-0 bg-gradient-to-b from-background via-sand/40 to-background"></div>
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="flex items-center gap-3">
          <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45"><?php echo t('faq.full_sheet', 'The full sheet'); ?></p>
          <span aria-hidden class="h-px flex-1 bg-foreground/12"></span>
        </div>

        <?php if (!$faqs): ?>
        <div class="mt-8 flex flex-col items-center gap-4 rounded-[1.75rem] border border-dashed border-foreground/15 bg-card/60 px-6 py-14 text-center">
          <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sea text-lagoon"><?php echo icon('message-circle', 'h-5 w-5'); ?></span>
          <h2 class="font-display text-xl font-semibold text-ink"><?php echo t('faq.empty_title', 'FAQs are being reverified'); ?></h2>
          <p class="max-w-md text-[13.5px] leading-relaxed text-muted-foreground"><?php echo t('faq.empty_text', 'We are rechecking every answer against the official sources right now. Message us on WhatsApp — we reply with the live rules directly.'); ?></p>
          <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13.5px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
            <?php echo icon('message-circle', 'h-4 w-4'); ?>
            <?php echo t('tours.ask_wa', 'Ask on WhatsApp'); ?>
          </a>
        </div>
        <?php else: ?>
        <div class="mt-8 grid gap-x-10 md:grid-cols-2">
          <?php foreach ($columns as $column): ?>
          <div class="faq-acc w-full" data-acc>
            <?php foreach ($column as $f): ?>
            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink transition-colors hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span><?php echo e($f['question']); ?></span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground transition-transform duration-300"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground"><?php echo e($f['answer']); ?></p>
                </div>
              </div>
            </div>
            <?php endforeach; ?>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- CTA band (shared premium) -->
    <?php
    $ctaEyebrow = t('faq.cta_eyebrow', 'Still stuck?');
    $ctaTitle   = t('faq.cta_title', 'One WhatsApp message beats') . ' <span class="text-gradient-sun italic">' . t('faq.cta_title_em', 'ten tabs of research.') . '</span>';
    $ctaText    = t('faq.cta_text', 'Ask anything — routes, dates, costs, visa fine print. A real trip designer replies in the same thread, and the answer is backed by the official sources.');
    $ctaSecondary = [
        'label'   => t('dest.cta_tours', 'Browse the itineraries'),
        'href'    => url('tours.php'),
        'icon'    => 'calendar-range',
        'external'=> false,
    ];
    $ctaNote = t('faq.cta_note', 'No call centres, no scripts — the person who replies plans your trip.');
    require ROOT_PATH . '/includes/cta.php';
    ?>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
