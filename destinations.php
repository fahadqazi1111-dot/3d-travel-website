<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Destinations (the corridor reel, static)
 *  DB-driven destination cards → itineraries.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'destinations.php';
$pageTitle   = t('p_dest.doc_title', 'Destinations') . ' — ' . brand();
$pageDesc    = 'Nine signature stops on the India ⇄ Philippines corridor — five island escapes in the Philippines and four heritage, wellness and faith circuits in India.';
require_once ROOT_PATH . '/includes/head.php';

try {
    $destinations = qall('SELECT * FROM destinations WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    apply_content_translations($destinations, 'dest'); // FULL SITE translation (hi/tl)
} catch (Throwable $ex) {
    $destinations = [];
}

$countryLabel = function ($country) {
    return ($country === 'PH' || strtolower((string) $country) === 'ph') ? t('country.PH', 'Philippines') : t('country.IN', 'India');
};
$countryDot = function ($country) {
    return ($country === 'PH' || strtolower((string) $country) === 'ph') ? 'bg-terracotta' : 'bg-lagoon';
};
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
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter"><?php echo t('sec4.eyebrow', 'Destinations — the reel'); ?></p>
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo t('sec4.title', 'Nine stops,'); ?> <span class="text-gradient-sea italic"><?php echo t('sec4.title_em_mobile', 'one corridor.'); ?></span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('sec4.sub_mobile', 'Five island escapes in the Philippines for Indian travelers — and four heritage, wellness and faith circuits in India built for Filipino travelers. Swipe through the reel.'); ?></p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">

    <!-- stats strip -->
    <section aria-label="The corridor in numbers" class="relative overflow-clip border-b border-foreground/8 bg-card/40">
      <div class="mx-auto grid max-w-7xl grid-cols-2 divide-x divide-foreground/8 px-4 sm:px-6 lg:grid-cols-4">
        <?php
        $dStats = [
            ['icon' => 'map-pin',       'big' => (string) max(count($destinations), 9), 'label' => t('dest.stat1', 'Signature stops — five island escapes + four heritage circuits')],
            ['icon' => 'plane',         'big' => t('cta.nonstop', 'Non-stop'), 'label' => t('dest.stat2', 'Delhi → Manila since Oct 2025 — the corridor got shorter')],
            ['icon' => 'badge',         'big' => t('cta.days14', '14 days'),  'label' => t('dest.stat3', 'Visa-free Philippine entry for Indian passports (DFA MC 2025-003)')],
            ['icon' => 'message-circle','big' => '24/7',     'label' => t('dest.stat4', 'Ground line live while you travel — both ends of the corridor')],
        ];
        foreach ($dStats as $st): ?>
        <div class="flex flex-col items-start gap-2 px-5 py-7">
          <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sea text-lagoon"><?php echo icon($st['icon'], 'h-4 w-4'); ?></span>
          <p class="font-display text-2xl font-semibold text-ink"><?php echo e($st['big']); ?></p>
          <p class="text-[11.5px] leading-relaxed text-muted-foreground"><?php echo e($st['label']); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="destinations" class="relative scroll-mt-24 overflow-clip bg-background py-20 sm:py-24 lg:py-28" aria-label="Destinations across the corridor">
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">

        <?php if (!$destinations): ?>
        <!-- friendly empty state -->
        <div class="flex flex-col items-center gap-4 rounded-[1.75rem] border border-dashed border-foreground/15 bg-card/60 px-6 py-14 text-center">
          <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sea text-lagoon"><?php echo icon('map-pin', 'h-5 w-5'); ?></span>
          <h2 class="font-display text-xl font-semibold text-ink"><?php echo t('dest.empty_title', 'The reel is being cut'); ?></h2>
          <p class="max-w-md text-[13.5px] leading-relaxed text-muted-foreground"><?php echo t('dest.empty_text', 'Destination boards are being refreshed right now. Message us on WhatsApp and we will map the corridor for your dates directly in the chat.'); ?></p>
          <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13.5px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
            <?php echo icon('message-circle', 'h-4 w-4'); ?>
            <?php echo t('tours.ask_wa', 'Ask on WhatsApp'); ?>
          </a>
        </div>
        <?php else: ?>

        <div class="stagger grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          <?php foreach ($destinations as $i => $d): ?>
          <a href="<?php echo e(url('destination.php') . '?slug=' . rawurlencode($d['slug'])); ?>" aria-label="See itineraries including <?php echo e($d['name']); ?>" class="group relative block h-[48svh] min-h-[340px] w-full overflow-hidden rounded-[1.75rem] shadow-lift transition-transform duration-500 hover:-translate-y-1.5">
            <img src="<?php echo e(img_url($d['image'])); ?>" alt="<?php echo e($d['name']); ?>, <?php echo e($countryLabel($d['country'])); ?> — signature destination" class="absolute inset-0 h-full w-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-[1.06]" loading="lazy">
            <div aria-hidden class="absolute inset-0 bg-gradient-to-t from-deep/85 via-deep/20 to-transparent"></div>
            <div aria-hidden class="grain absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
            <span aria-hidden class="absolute right-5 top-3 font-display text-6xl font-semibold text-white/15 transition-colors duration-500 group-hover:text-white/25"><?php echo e(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)); ?></span>
            <span class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full glass-dark px-3 py-1.5 text-[10.5px] font-bold uppercase tracking-[0.14em] text-white">
              <span aria-hidden class="h-1.5 w-1.5 rounded-full <?php echo $countryDot($d['country']); ?>"></span>
              <?php echo e($countryLabel($d['country'])); ?>
            </span>
            <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6">
              <h3 class="text-balance font-display text-[1.6rem] font-semibold leading-tight text-white"><?php echo e($d['name']); ?></h3>
              <div class="mt-2.5 flex flex-wrap gap-1.5">
                <?php foreach (list_of($d['tags']) as $tg): ?>
                <span class="rounded-full bg-white/12 px-2.5 py-1 text-[10.5px] font-medium text-white/90 backdrop-blur-sm"><?php echo e($tg); ?></span>
                <?php endforeach; ?>
              </div>
              <p class="mt-2 line-clamp-2 text-[13px] leading-relaxed text-white/70"><?php echo e($d['blurb']); ?></p>
            </div>
            <span aria-hidden class="absolute bottom-5 right-5 flex h-11 w-11 translate-y-2 items-center justify-center rounded-full bg-butter text-ink opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">
              <?php echo icon('arrow-up-right', 'h-5 w-5'); ?>
            </span>
          </a>
          <?php endforeach; ?>

          <!-- end plate -->
          <div class="flex h-[48svh] min-h-[340px] w-full flex-col items-center justify-center gap-4 rounded-[1.75rem] border border-dashed border-foreground/15 bg-card/60 px-8 text-center">
            <p class="font-display text-xl font-medium italic text-foreground/70"><?php echo t('sec4.endline', '…and the next scene is yours.'); ?></p>
            <a href="<?php echo e(go('enquire')); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13.5px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
              <?php echo t('sec4.cta', 'Start planning'); ?>
              <?php echo icon('arrow-up-right', 'h-4 w-4'); ?>
            </a>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- closing CTA (shared premium band) -->
    <?php
    $ctaEyebrow = t('dest.cta_eyebrow', 'Mix & match the reel');
    $ctaTitle   = t('dest.cta_title', 'Two stops or nine —') . ' <span class="text-gradient-sun italic">' . t('dest.cta_title_em', 'your cut.') . '</span>';
    $ctaText    = t('dest.cta_text', 'Any combination on this page becomes one seamless journey — visas, flights, inter-island hops and pacing handled by the same desk, in one honest plan.');
    $ctaSecondary = [
        'label'   => t('dest.cta_tours', 'See the itineraries'),
        'href'    => url('tours.php'),
        'icon'    => 'calendar-range',
        'external'=> false,
    ];
    $ctaNote = t('dest.cta_note', 'Tell us which stops made you stop scrolling — we will sequence the rest around them.');
    require ROOT_PATH . '/includes/cta.php';
    ?>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
