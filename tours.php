<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Tours (signature itineraries listing)
 *  DB-driven tour cards; every card links to its own
 *  day-by-day detail page (tour.php?slug=…).
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'tours.php';
$pageTitle   = t('p_tours.doc_title', 'Tours') . ' — ' . brand();
$pageDesc    = 'Signature India ⇄ Philippines itineraries with full day-by-day ops sheets — timings, routes, transports, stays, meals and honest from-pricing.';
require_once ROOT_PATH . '/includes/head.php';

try {
    $tours = qall('SELECT * FROM tours WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    apply_content_translations($tours, 'tour'); // FULL SITE translation (hi/tl)
} catch (Throwable $ex) {
    $tours = [];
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
      <div class="mt-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div class="max-w-3xl">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter"><?php echo t('sec6.eyebrow', 'Signature itineraries'); ?></p>
          <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo t('sec6.title', 'Five journeys, planned'); ?> <span class="text-gradient-sea italic"><?php echo t('sec6.title_em', 'day-by-day.'); ?></span></h1>
          <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('sec6.sub', 'Every package ships with a ground-execution sheet — timings, routes, transports, stays, meals and local ops notes. Honest from-pricing, no forced enquiries.'); ?></p>
        </div>
        <div class="shrink-0">
          <p class="inline-flex items-center gap-2 rounded-full glass-dark px-4 py-2 text-[11.5px] font-semibold text-white">
            <?php echo icon('shield', 'h-3.5 w-3.5 text-butter'); ?>
            <?php echo t('sec6.flights_badge', 'International flights billed at actuals'); ?>
          </p>
        </div>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">

    <!-- stats strip -->
    <section aria-label="Itinerary desk in numbers" class="relative overflow-clip border-b border-foreground/8 bg-card/40">
      <div class="mx-auto grid max-w-7xl grid-cols-2 divide-x divide-foreground/8 px-4 sm:px-6 lg:grid-cols-4">
        <?php
        $tStats = [
            ['icon' => 'calendar-range', 'big' => (string) max(count($tours), 5), 'label' => t('tours.stat1', 'Signature itineraries, each with a full ops sheet')],
            ['icon' => 'map-pin',        'big' => '2',  'label' => t('tours.stat2', 'Countries covered — India ⇄ Philippines, both directions')],
            ['icon' => 'route',          'big' => '40+', 'label' => t('tours.stat3', 'Planned activity days across the corridor journeys')],
            ['icon' => 'rupee',          'big' => 'INR', 'label' => t('tours.stat4', 'Honest from-pricing · no hidden ground-cost surprises')],
        ];
        foreach ($tStats as $si => $st): ?>
        <div class="rv flex flex-col items-start gap-2 px-5 py-7<?php echo $si === 0 ? '' : ' pl-5'; ?>">
          <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sea text-lagoon"><?php echo icon($st['icon'], 'h-4 w-4'); ?></span>
          <p class="font-display text-2xl font-semibold text-ink"><?php echo e($st['big']); ?></p>
          <p class="text-[11.5px] leading-relaxed text-muted-foreground"><?php echo e($st['label']); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="itineraries" class="relative scroll-mt-24 overflow-clip py-20 sm:py-24 lg:py-28">
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">

        <?php /* UX-58: tour filter buttons */ ?>
        <?php if ($tours): ?>
        <div class="mb-8 flex flex-wrap items-center gap-2 rounded-2xl border border-foreground/10 bg-card p-3" role="group" aria-label="Filter itineraries">
          <span class="px-2 text-[11px] font-bold uppercase tracking-[0.14em] text-foreground/45">Filter:</span>
          <button type="button" class="tour-filter-btn active" data-tour-filter="all">All</button>
          <button type="button" class="tour-filter-btn" data-tour-filter="in-ph">India → Philippines</button>
          <button type="button" class="tour-filter-btn" data-tour-filter="ph-in">Philippines → India</button>
          <button type="button" class="tour-filter-btn" data-tour-filter="leisure">Leisure</button>
          <button type="button" class="tour-filter-btn" data-tour-filter="honeymoon">Honeymoon</button>
          <button type="button" class="tour-filter-btn" data-tour-filter="wellness">Wellness</button>
        </div>
        <?php endif; ?>

        <?php if (!$tours): ?>
        <!-- friendly empty state -->
        <div class="flex flex-col items-center gap-4 rounded-[1.75rem] border border-dashed border-foreground/15 bg-card/60 px-6 py-14 text-center">
          <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sea text-lagoon"><?php echo icon('calendar-range', 'h-5 w-5'); ?></span>
          <h2 class="font-display text-xl font-semibold text-ink"><?php echo t('tours.empty_title', 'Itineraries are being re-sheeted'); ?></h2>
          <p class="max-w-md text-[13.5px] leading-relaxed text-muted-foreground"><?php echo t('tours.empty_text', 'Our day-by-day ops sheets are being refreshed right now. Message us on WhatsApp and we will send the current plans for your dates directly in the chat.'); ?></p>
          <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13.5px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
            <?php echo icon('message-circle', 'h-4 w-4'); ?>
            <?php echo t('tours.ask_wa', 'Ask on WhatsApp'); ?>
          </a>
        </div>
        <?php else: ?>

        <div id="tourGrid" class="stagger flex snap-x snap-mandatory gap-5 overflow-x-auto pb-4 no-scrollbar -mx-4 px-4 sm:-mx-6 sm:px-6 lg:mx-0 lg:grid lg:grid-cols-2 lg:overflow-visible lg:px-0 xl:grid-cols-3 lg:pb-0">
          <?php $nTours = count($tours); foreach ($tours as $idx => $t):
            $tourUrl = url('tour.php?slug=' . urlencode($t['slug']));
            /* UX-58: derive filter data attributes from the tour row. */
            $filterCats = ['all'];
            $filterCats[] = ($t['direction'] === 'Philippines → India') ? 'ph-in' : 'in-ph';
            $highlightsLower = strtolower((string) $t['highlights'] . ' ' . $t['segment'] . ' ' . $t['best_for']);
            if (str_contains($highlightsLower, 'honeymoon') || str_contains($highlightsLower, 'romance')) $filterCats[] = 'honeymoon';
            if (str_contains($highlightsLower, 'wellness') || str_contains($highlightsLower, 'ayurveda')) $filterCats[] = 'wellness';
            if (str_contains($highlightsLower, 'leisure') || str_contains($highlightsLower, 'island') || str_contains($highlightsLower, 'beach')) $filterCats[] = 'leisure';
            /* Default: every tour is at least 'leisure' if no other category matches. */
            if (count($filterCats) === 2) $filterCats[] = 'leisure';
            $filterAttrs = implode(' ', array_unique($filterCats));
          ?>
          <div class="rv-item min-w-[86%] snap-center sm:min-w-[380px] lg:min-w-0<?php echo $idx === $nTours - 1 ? ' lg:col-span-2 xl:col-span-1' : ''; ?>" data-tour-card="<?php echo e($filterAttrs); ?>">
            <article class="flex h-full flex-col overflow-hidden rounded-[1.75rem] border border-foreground/8 bg-card shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift">
              <a href="<?php echo e($tourUrl); ?>" aria-label="Open the day-by-day plan for <?php echo e($t['title']); ?>" class="group relative block aspect-[16/10] w-full overflow-hidden">
                <img src="<?php echo e(img_url($t['image'])); ?>" alt="<?php echo e($t['title']); ?> — <?php echo e($t['direction'] === 'Philippines → India' ? 'Philippines to India' : 'India to Philippines'); ?> itinerary cover showing a signature scene from this route" class="absolute inset-0 h-full w-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-[1.06]" loading="lazy">
                <div class="absolute left-3 top-3 flex flex-wrap items-center gap-1.5">
                  <span class="rounded-full glass-dark px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-white"><?php echo e($t['direction'] === 'Philippines → India' ? 'PH → India' : 'India → PH'); ?></span>
                  <span class="rounded-full glass-dark px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-butter"><?php echo e($t['nights']); ?></span>
                </div>
                <div class="absolute bottom-3 left-3 rounded-full glass-light px-3.5 py-1.5 text-[12px] font-bold text-ink" data-price-inr="<?php echo e((int) $t['price_inr']); ?>"><?php echo t('tour.from', 'from'); ?> <?php echo e(inr($t['price_inr'])); ?> <?php echo t('tour.per_person', '/ person · land package'); ?></div>
              </a>

              <div class="flex flex-1 flex-col p-5 sm:p-6">
                <h3 class="font-display text-[1.3rem] font-semibold leading-snug text-ink"><?php echo e($t['title']); ?></h3>
                <p class="mt-2 text-[13.5px] leading-relaxed text-muted-foreground"><?php echo e($t['tagline']); ?></p>
                <div class="mt-4 flex flex-wrap gap-1.5">
                  <?php foreach (list_of($t['highlights']) as $h): ?>
                  <span class="rounded-full bg-sea px-2.5 py-1 text-[10.5px] font-semibold text-foreground/70"><?php echo e($h); ?></span>
                  <?php endforeach; ?>
                </div>
                <p class="mt-4 text-[12.5px] italic leading-relaxed text-foreground/55"><?php echo e($t['best_for']); ?></p>

                <div class="mt-auto pt-5">
                  <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-foreground/40"><?php echo e($t['segment']); ?></p>
                  <a href="<?php echo e($tourUrl); ?>" class="mt-3 flex h-12 w-full items-center justify-center gap-2 rounded-full bg-ink text-[14px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
                    <?php echo icon('calendar-range', 'h-4 w-4'); ?>
                    <?php echo t('tour.view_daybyday', 'View day-by-day'); ?>
                  </a>
                </div>
              </div>
            </article>
          </div>
          <?php endforeach; ?>
        </div>

        <p class="mt-8 text-center text-[12.5px] leading-relaxed text-muted-foreground"><?php echo t('sec6.footnote', 'All ground packages include stays, private transfers, guided days and listed meals &middot; international flights at actuals &middot; the full day-by-day ops sheet is shared before departure.'); ?></p>
        <?php endif; ?>

        <?php /* ============================================================
               UX-59: Cost estimator widget
        ============================================================ */ ?>
        <div class="mt-16 rounded-[1.75rem] border border-foreground/10 bg-card p-6 shadow-soft sm:p-8">
          <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div class="max-w-xl">
              <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45">Cost estimator</p>
              <h2 class="mt-2 font-display text-xl font-semibold text-ink">Get an indicative total <span class="text-terracotta">in 10 seconds.</span></h2>
              <p class="mt-2 text-[13px] leading-relaxed text-muted-foreground">Pick your origin, nights, travellers and hotel tier. The number shown is indicative — your exact quote (with flights, dates and tweaks) comes from a trip designer on WhatsApp.</p>
            </div>
            <div class="rounded-2xl bg-mint/40 px-4 py-3 text-right">
              <p class="text-[10px] font-bold uppercase tracking-[0.14em] text-foreground/55">Indicative total</p>
              <p id="costEstTotal" class="font-display text-2xl font-semibold text-ink" data-price-inr="120000">₹1,20,000</p>
              <p class="text-[10.5px] text-muted-foreground">land package · per group</p>
            </div>
          </div>

          <div class="mt-6 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
            <div class="flex flex-col gap-1.5">
              <label for="ce-origin" class="text-[12px] font-semibold text-foreground/70">Origin city</label>
              <select id="ce-origin" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                <option value="delhi" data-base="12000">Delhi (DEL)</option>
                <option value="mumbai" data-base="13500">Mumbai (BOM)</option>
                <option value="bengaluru" data-base="14000">Bengaluru (BLR)</option>
                <option value="chennai" data-base="11000">Chennai (MAA)</option>
                <option value="hyderabad" data-base="13000">Hyderabad (HYD)</option>
              </select>
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="ce-nights" class="text-[12px] font-semibold text-foreground/70">Nights <span id="ce-nights-val" class="text-muted-foreground">7</span></label>
              <input id="ce-nights" type="range" min="5" max="14" step="1" value="7" class="w-full accent-lagoon">
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="ce-travellers" class="text-[12px] font-semibold text-foreground/70">Travellers <span id="ce-travellers-val" class="text-muted-foreground">2</span></label>
              <input id="ce-travellers" type="range" min="1" max="6" step="1" value="2" class="w-full accent-lagoon">
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="ce-tier" class="text-[12px] font-semibold text-foreground/70">Hotel tier</label>
              <select id="ce-tier" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                <option value="3" data-mult="1.00">3-star</option>
                <option value="4" data-mult="1.45" selected>4-star</option>
                <option value="5" data-mult="2.10">5-star</option>
              </select>
            </div>
          </div>

          <div class="mt-6 flex flex-col items-start gap-4 sm:flex-row sm:items-center sm:justify-between">
            <p class="text-[11.5px] leading-relaxed text-muted-foreground"><strong class="text-foreground/70">How this is calculated:</strong> base per-person-per-night (your origin) × nights × travellers × hotel-tier multiplier. Flights billed at actuals. Indicative only — confirmed at booking.</p>
            <a id="costEstWa" href="<?php echo e(wa_link('Hi! I used the cost estimator on your tours page. Please share an exact quote for my dates.')); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center gap-2 rounded-full bg-whatsapp px-5 text-[14px] font-bold text-whatsapp-foreground transition-transform hover:-translate-y-0.5 active:scale-[0.98]">
              <?php echo icon('message-circle', 'h-4 w-4'); ?>
              Get my exact quote
            </a>
          </div>
        </div>
      </div>
    </section>

    <?php /* scene seam */ ?>
    <div aria-hidden class="relative z-[1] h-20 w-full bg-gradient-to-b from-background to-deep sm:h-24"></div>

    <!-- how a tour becomes a trip (dark process band) -->
    <section aria-label="How a tour becomes a trip" class="relative overflow-clip bg-deep py-20 text-deep-foreground sm:py-24 lg:py-28">
      <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
      <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="max-w-2xl">
          <div class="rv">
            <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">
              <span aria-hidden class="h-px w-8 bg-white/25"></span>
              <?php echo t('tours.proc_eyebrow', 'From sheet to departure'); ?>
            </p>
          </div>
          <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">
            <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('tours.proc_title', 'How a tour becomes'); ?> <span class="text-gradient-sun italic"><?php echo t('tours.proc_title_em', 'your trip.'); ?></span></span></span>
          </h2>
          <div class="rv rv-d2">
            <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('tours.proc_sub', 'The same disciplined pipeline runs behind every itinerary on this page — pick a sheet and we take it from there.'); ?></p>
          </div>
        </div>

        <ol class="mt-12 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
          <?php
          $tSteps = [
              ['n' => '01', 'icon' => 'calendar-range', 'title' => t('tours.step1_title', 'Pick a sheet'),           'text' => t('tours.step1_text', 'Choose the itinerary that matches your dates and pace — or ask us to bend one around your plan.')],
              ['n' => '02', 'icon' => 'message-circle', 'title' => t('tours.step2_title', 'Designer thread'),       'text' => t('tours.step2_text', 'A named trip designer confirms stays, guides and transport on WhatsApp — one thread, no call centres.')],
              ['n' => '03', 'icon' => 'file-check',     'title' => t('tours.step3_title', 'Docs & tickets'),        'text' => t('tours.step3_text', 'eTravel, e-visa checks and flight ticketing are handled against the official rules, in INR or PHP.')],
              ['n' => '04', 'icon' => 'plane',          'title' => t('tours.step4_title', 'Fly & just look out'),   'text' => t('tours.step4_text', 'Ops sheet in hand, 24/7 ground line live — you just look out of the window.')],
          ];
          foreach ($tSteps as $ti => $stp): ?>
          <li class="rv-item">
            <div class="flex h-full flex-col rounded-[1.75rem] border border-white/10 bg-white/[0.05] p-6 transition-all duration-500 hover:-translate-y-1.5 hover:border-butter/30">
              <div class="flex items-center justify-between">
                <span class="font-display text-3xl font-semibold text-white/15"><?php echo e($stp['n']); ?></span>
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-butter/15 text-butter"><?php echo icon($stp['icon'], 'h-4.5 w-4.5'); ?></span>
              </div>
              <h3 class="mt-4 font-display text-[1.15rem] font-semibold text-white"><?php echo e($stp['title']); ?></h3>
              <p class="mt-2 text-[12.5px] leading-relaxed text-white/65"><?php echo e($stp['text']); ?></p>
            </div>
          </li>
          <?php endforeach; ?>
        </ol>
      </div>
    </section>

    <!-- closing CTA (shared premium band) -->
    <?php
    $ctaEyebrow = t('tours.cta_eyebrow', 'Ready when you are');
    $ctaTitle   = t('tours.cta_title', 'Pick a sheet — or let us draft') . ' <span class="text-gradient-sun italic">' . t('tours.cta_title_em', 'your own.') . '</span>';
    $ctaText    = t('tours.cta_text', 'Every custom plan starts from the same disciplined ops sheets on this page. Tell us your dates and we will bend one around them — flights, stays, meals and all.');
    $ctaSecondary = [
        'label'   => t('tours.cta_browse', 'Browse the destinations'),
        'href'    => url('destinations.php'),
        'icon'    => 'map-pin',
        'external'=> false,
    ];
    $ctaNote = t('enq.chat_sub', 'One designer, one thread — replies inside working hours, usually within the hour.');
    require ROOT_PATH . '/includes/cta.php';
    ?>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
