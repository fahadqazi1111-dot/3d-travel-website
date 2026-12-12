<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Tour detail (?slug=)
 *  Full day-by-day ground-execution sheet + sticky booking card.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'tour.php';

/* ---------- fetch the tour ---------- */
$slug = trim((string) ($_GET['slug'] ?? ''));
$t = null;
try {
    if ($slug !== '') {
        $t = qrow('SELECT * FROM tours WHERE slug = ? AND status = 1', [$slug]);
    }
} catch (Throwable $ex) {
    $t = null;
}

$directionChip = ($t && $t['direction'] === 'Philippines → India') ? 'PH → India' : 'India → PH';
$tourWaHref = $t
    ? wa_link('Hi! I\'m interested in the "' . $t['title'] . '" itinerary (' . $t['nights'] . ').')
    : wa_link();

if (!$t) {
    /* ---------------- 404: itinerary not found (still a full page) ---------------- */
    http_response_code(404);
    $pageTitle = t('tour.404_doc_title', 'Itinerary not found') . ' — ' . brand();
    $pageDesc  = 'The itinerary you are looking for may have been renamed, re-sheeted or taken offline. Browse the current signature journeys instead.';
    require_once ROOT_PATH . '/includes/head.php';
    ?>
<div class="page-shell flex min-h-screen flex-col overflow-x-clip pb-[calc(72px+env(safe-area-inset-bottom))] md:pb-0">
  <div class="relative overflow-clip bg-deep pb-16 pt-32 text-deep-foreground sm:pb-20 sm:pt-36">
    <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
    <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
      <div class="travora header-scope">
        <?php require ROOT_PATH . '/includes/hero-header.php'; ?>
      </div>
      <div class="mt-10 max-w-3xl">
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter"><?php echo t('sec6.eyebrow', 'Signature itineraries'); ?></p>
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo t('tour.404_title', 'Itinerary'); ?> <span class="text-gradient-sun italic"><?php echo t('tour.404_title_em', 'not found.'); ?></span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('tour.404_text', 'This itinerary may have been renamed, re-sheeted or taken offline. Browse the current signature journeys — or message us and we will share the latest plan for your dates.'); ?></p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">
    <section class="relative overflow-clip py-20 sm:py-24 lg:py-28">
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="flex flex-col items-center gap-4 rounded-[1.75rem] border border-dashed border-foreground/15 bg-card/60 px-6 py-14 text-center">
          <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sea text-lagoon"><?php echo icon('route', 'h-5 w-5'); ?></span>
          <h2 class="font-display text-xl font-semibold text-ink"><?php echo t('tour.404_card_title', 'This sheet has moved on'); ?></h2>
          <p class="max-w-md text-[13.5px] leading-relaxed text-muted-foreground"><?php echo e(sprintf(t('tour.404_card_text', 'Slug "%s" does not match a live itinerary. The five current journeys are listed with their complete day-by-day plans.'), $slug)); ?></p>
          <div class="mt-2 flex flex-wrap items-center justify-center gap-3">
            <a href="<?php echo e(url('tours.php')); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13.5px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
              <?php echo icon('calendar-range', 'h-4 w-4'); ?>
              <?php echo t('tour.browse_all', 'Browse itineraries'); ?>
            </a>
            <a href="<?php echo e($tourWaHref); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-foreground/15 bg-card px-5 text-[13.5px] font-semibold text-ink shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:border-foreground/30 active:scale-[0.98]">
              <?php echo icon('message-circle', 'h-4 w-4 text-whatsapp'); ?>
              <?php echo t('tours.ask_wa', 'Ask on WhatsApp'); ?>
            </a>
          </div>
        </div>
      </div>
    </section>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php';
    return;
}

/* ---------------- live tour ---------------- */
/* FULL SITE translation: DB content overlay for hi/tl */
$tid = (string) $t['id'];
$tRows = [$t];
apply_content_translations($tRows, 'tour');
$t = $tRows[0];
$waMsgTitle = $t['title'];
$pageTitle = $t['title'] . ' — ' . brand();
$pageDesc  = 'Day-by-day ops sheet for the ' . $t['title'] . ' (' . $t['nights'] . ', ' . $directionChip . ') — ' . $t['tagline'];
require_once ROOT_PATH . '/includes/head.php';

$days = tour_days_tr($t['days'], $tid);
?>
<div class="page-shell flex min-h-screen flex-col overflow-x-clip pb-[calc(72px+env(safe-area-inset-bottom))] md:pb-0">

  <!-- page band: dark backdrop behind the fixed pill header -->
  <div class="relative overflow-clip bg-deep pb-10 pt-32 text-deep-foreground sm:pb-12 sm:pt-36">
    <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
    <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
      <div class="travora header-scope">
        <?php require ROOT_PATH . '/includes/hero-header.php'; ?>
      </div>
      <div class="mt-10 max-w-3xl">
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">
          <?php echo t('sec6.eyebrow', 'Signature itineraries'); ?>
          <a href="<?php echo e(url('tours.php')); ?>" class="inline-flex items-center gap-1.5 rounded-full glass-dark px-3 py-1 text-[10px] tracking-[0.12em] text-white transition-colors hover:text-butter">
            <?php echo t('tour.all', 'All itineraries'); ?>
            <?php echo icon('arrow-right', 'h-3 w-3'); ?>
          </a>
        </p>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('tour.sheet_intro', 'The complete ground-execution sheet for this journey — timings, routes, transports, stays, meals and the local ops notes our desk plans against.'); ?></p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">

    <!-- hero image band: title + chips + from-price -->
    <section aria-label="Itinerary cover" class="relative">
      <div class="relative h-64 w-full overflow-hidden sm:h-80">
        <img src="<?php echo e(img_url($t['image'])); ?>" alt="<?php echo e($t['title']); ?>, <?php echo e($directionChip); ?> — itinerary cover" class="absolute inset-0 h-full w-full object-cover">
        <div aria-hidden class="absolute inset-0 bg-gradient-to-t from-deep/85 via-deep/25 to-transparent"></div>
        <div aria-hidden class="grain absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
        <div class="absolute inset-x-0 bottom-0 mx-auto w-full max-w-7xl px-4 pb-5 sm:px-6 sm:pb-7">
          <h1 class="max-w-3xl text-balance font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo e($t['title']); ?></h1>
          <div class="mt-3 flex flex-wrap items-center gap-1.5">
            <span class="rounded-full glass-dark px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-white"><?php echo e($directionChip); ?></span>
            <span class="rounded-full glass-dark px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-butter"><?php echo e($t['nights']); ?></span>
            <span class="rounded-full glass-light px-3.5 py-1.5 text-[12px] font-bold text-ink"><?php echo t('tour.from', 'from'); ?> <?php echo e(inr($t['price_inr'])); ?> <?php echo t('tour.per_person', '/ person · land package'); ?></span>
          </div>
        </div>
      </div>
    </section>

    <!-- overview + sticky booking card -->
    <section class="relative overflow-clip py-14 sm:py-16 lg:py-20">
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:gap-10">

          <!-- left — overview -->
          <article class="rv flex h-full flex-col rounded-[1.75rem] border border-foreground/8 bg-card p-6 shadow-soft sm:p-8">
            <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-foreground/40"><?php echo e($t['segment']); ?></p>
            <p class="mt-3 text-[15px] leading-relaxed text-foreground/80 sm:text-base"><?php echo e($t['tagline']); ?></p>
            <p class="mt-4 text-[12.5px] italic leading-relaxed text-foreground/55"><?php echo e($t['best_for']); ?></p>

            <div class="mt-7 flex items-center gap-3">
              <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45"><?php echo t('tour.highlights', 'Highlights'); ?></p>
              <span aria-hidden class="h-px flex-1 bg-foreground/12"></span>
            </div>
            <div class="mt-4 flex flex-wrap gap-1.5">
              <?php foreach (list_of($t['highlights']) as $h): ?>
              <span class="rounded-full bg-sea px-2.5 py-1 text-[10.5px] font-semibold text-foreground/70"><?php echo e($h); ?></span>
              <?php endforeach; ?>
            </div>

            <div class="mt-7 flex items-start gap-3 rounded-2xl bg-sea/60 p-4 text-[12.5px] leading-relaxed text-foreground/75">
              <?php echo icon('file-check', 'mt-0.5 h-4 w-4 shrink-0 text-lagoon'); ?>
              <p><strong class="font-semibold text-ink"><?php echo t('tour.entry_req', 'Entry requirement:'); ?></strong> <?php echo e($t['entry_req'] !== '' ? $t['entry_req'] : t('tour.entry_default', 'Confirmed against official DFA / MEA sources before every booking.')); ?></p>
            </div>
          </article>

          <!-- right — sticky booking card -->
          <div class="self-start lg:sticky lg:top-28">
            <div class="rounded-[1.75rem] border border-foreground/8 bg-card p-6 shadow-lift sm:p-8">
              <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45"><?php echo t('tour.ground_package', 'Ground package'); ?></p>
              <p class="mt-3 inline-flex flex-wrap items-baseline gap-2 rounded-full bg-mint/50 px-4 py-2">
                <span class="text-[11px] font-semibold uppercase tracking-[0.08em] text-foreground/55"><?php echo t('tour.from', 'from'); ?></span>
                <span class="font-display text-2xl font-semibold text-ink"><?php echo e(inr($t['price_inr'])); ?></span>
                <span class="text-[11.5px] text-foreground/55"><?php echo t('tour.per_person_twin', '/ person · twin sharing'); ?></span>
              </p>

              <a href="<?php echo e($tourWaHref); ?>" target="_blank" rel="noopener noreferrer" class="mt-5 flex h-[52px] w-full items-center justify-center gap-2.5 rounded-2xl bg-whatsapp text-[15px] font-semibold text-whatsapp-foreground shadow-lift transition-transform duration-300 active:scale-[0.98]" style="min-height:52px">
                <?php echo icon('message-circle', 'h-5 w-5'); ?>
                <?php echo t('tour.enquire_short', 'Enquire on WhatsApp'); ?>
              </a>
              <a href="<?php echo e(url('contact.php')); ?>" class="mt-3 flex min-h-12 w-full items-center justify-center gap-2 rounded-2xl border border-foreground/15 bg-background text-[14px] font-semibold text-ink transition-colors hover:bg-sand/60 active:scale-[0.98]">
                <?php echo icon('send', 'h-4 w-4'); ?>
                <?php echo t('tour.send_detailed', 'Send a detailed enquiry'); ?>
              </a>

              <div class="mt-5 flex items-start gap-3 rounded-2xl bg-sand/80 p-4 text-[12px] leading-relaxed text-foreground/70">
                <?php echo icon('info', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-foreground/45'); ?>
                <p><strong class="font-semibold text-ink"><?php echo t('tour.entry_req', 'Entry requirement:'); ?></strong> <?php echo e(excerpt((string) ($t['entry_req'] !== '' ? $t['entry_req'] : t('tour.entry_default', 'Confirmed against official DFA / MEA sources before every booking.')), 120)); ?></p>
              </div>
              <p class="mt-4 text-center text-[11px] leading-relaxed text-muted-foreground"><?php echo t('tour.actuals_line', 'International flights billed at actuals &middot; the full day-by-day ops sheet is shared before departure.'); ?></p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- day-by-day timeline -->
    <section aria-label="Day-by-day plan" class="relative overflow-clip py-16 sm:py-20 lg:py-24">
      <div aria-hidden class="absolute inset-0 bg-gradient-to-b from-sand/50 via-background to-background"></div>
      <div class="relative mx-auto max-w-3xl px-4 sm:px-6">
        <div class="flex items-center gap-3">
          <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45"><?php echo t('tour.daybyday', 'Day-by-day'); ?></p>
          <span aria-hidden class="h-px flex-1 bg-foreground/12"></span>
        </div>

        <?php if ($days): ?>
        <ol class="mt-5 flex flex-col">
          <?php $nDays = count($days); foreach ($days as $di => $d): $isLast = $di === $nDays - 1; ?>
          <li class="relative flex gap-4 pb-6 last:pb-0">
            <?php if (!$isLast): ?><span aria-hidden class="absolute bottom-0 left-5 top-11 w-px bg-foreground/15"></span><?php endif; ?>
            <span class="flex h-10 w-10 shrink-0 flex-col items-center justify-center rounded-xl bg-ink text-[13px] font-bold text-white"><?php echo e($d['day']); ?></span>
            <div class="min-w-0 flex-1">
              <span class="inline-flex rounded-full bg-butter/35 px-2.5 py-1 text-[10px] font-bold uppercase tracking-[0.1em] text-foreground/70"><?php echo e($d['timing']); ?></span>
              <p class="mt-2 text-[13.5px] leading-relaxed text-foreground/80"><?php echo e($d['activity']); ?></p>
              <div class="mt-3 grid grid-cols-1 gap-1.5 sm:grid-cols-2">
                <?php if (usable_field($d['route'] ?? '')): ?>
                <p class="flex items-center gap-2 text-[11.5px] text-muted-foreground"><?php echo icon('route', 'h-3.5 w-3.5 shrink-0 text-lagoon'); ?><span class="min-w-0"><?php echo e($d['route']); ?></span></p>
                <?php endif; ?>
                <?php if (usable_field($d['transport'] ?? '')): ?>
                <p class="flex items-center gap-2 text-[11.5px] text-muted-foreground"><?php echo icon('bus', 'h-3.5 w-3.5 shrink-0 text-lagoon'); ?><span class="min-w-0"><?php echo e($d['transport']); ?></span></p>
                <?php endif; ?>
                <?php if (usable_field($d['stay'] ?? '')): ?>
                <p class="flex items-center gap-2 text-[11.5px] text-muted-foreground"><?php echo icon('bed-double', 'h-3.5 w-3.5 shrink-0 text-lagoon'); ?><span class="min-w-0"><span class="font-semibold text-foreground/60"><?php echo t('tour.stay', 'Stay:'); ?></span> <?php echo e($d['stay']); ?></span></p>
                <?php endif; ?>
                <?php if (usable_field($d['meals'] ?? '')): ?>
                <p class="flex items-center gap-2 text-[11.5px] text-muted-foreground"><?php echo icon('utensils', 'h-3.5 w-3.5 shrink-0 text-lagoon'); ?><span class="min-w-0"><span class="font-semibold text-foreground/60"><?php echo t('tour.meals', 'Meals:'); ?></span> <?php echo e($d['meals']); ?></span></p>
                <?php endif; ?>
              </div>
            </div>
          </li>
          <?php endforeach; ?>
        </ol>
        <?php endif; ?>

        <?php if (lines_of($t['ops_notes'])): ?>
        <div class="mt-7 rounded-2xl bg-sand/80 p-4 sm:p-5">
          <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/50"><?php echo t('tour.ops_notes', 'Ground ops notes'); ?></p>
          <ul class="mt-3 flex flex-col gap-2">
            <?php foreach (lines_of($t['ops_notes']) as $note): ?>
            <li class="flex items-start gap-2.5 text-[12px] leading-relaxed text-foreground/70">
              <?php echo icon('alert', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-terracotta'); ?>
              <?php echo e($note); ?>
            </li>
            <?php endforeach; ?>
          </ul>
        </div>
        <?php endif; ?>

        <div class="mt-10 flex flex-col items-center gap-3">
          <a href="<?php echo e($tourWaHref); ?>" target="_blank" rel="noopener noreferrer" class="flex h-[52px] w-full max-w-md items-center justify-center gap-2.5 rounded-2xl bg-whatsapp text-[15px] font-semibold text-whatsapp-foreground shadow-lift transition-transform duration-300 active:scale-[0.98]" style="min-height:52px">
            <?php echo icon('message-circle', 'h-5 w-5'); ?>
            <?php echo t('tour.enquire_wa', 'Enquire about this itinerary on WhatsApp'); ?>
          </a>
          <p class="text-center text-[11.5px] text-muted-foreground"><?php echo t('tour.same_thread', 'Same thread from first idea to your flight home.'); ?></p>
        </div>
      </div>
    </section>

    <!-- closing CTA (shared premium band) -->
    <?php
    $ctaEyebrow = t('tour.cta_eyebrow', 'Like this sheet?');
    $ctaTitle   = t('tour.cta_title', 'Every journey here starts with') . ' <span class="text-gradient-sun italic">' . t('tour.cta_title_em', 'one message.') . '</span>';
    $ctaText    = t('tour.cta_text', 'This page is the actual planning depth you get. Pick dates, ask for tweaks — the same desk that wrote this sheet bends it around your trip.');
    $ctaSecondary = [
        'label'   => t('tour.browse_all', 'Browse all itineraries'),
        'href'    => url('tours.php'),
        'icon'    => 'calendar-range',
        'external'=> false,
    ];
    $ctaNote = t('tour.cta_note', 'One designer, one thread — from first idea to your flight home.');
    require ROOT_PATH . '/includes/cta.php';
    ?>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
