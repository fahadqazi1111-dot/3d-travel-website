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

/* UX-40: related itineraries (exclude current). Compute early so it
   doesn't depend on head.php being rendered. */
$relatedTours = [];
try {
    $relatedTours = qall(
        'SELECT id, title, slug, nights, image, direction, tagline, price_inr FROM tours WHERE status = 1 AND id != ? ORDER BY sort_order ASC, id ASC LIMIT 3',
        [$t['id']]
    );
    apply_content_translations($relatedTours, 'tour');
} catch (Throwable $ex) {
    $relatedTours = [];
}

/* UX-40: itinerary-specific FAQs (3-4 generic, server-rendered). */
$tourFaqs = [
    [
        'q' => 'Is this itinerary flexible? Can I tweak the pacing or destinations?',
        'a' => 'Yes. Every itinerary on this site is a starting sheet — pick dates, ask for tweaks, and the same desk that wrote it bends it around your plan. Common tweaks: extra beach days, a quieter hotel, an added day-trip, or shifting the route order to match a festival date.',
    ],
    [
        'q' => 'Are international flights included in the price shown?',
        'a' => 'No. The price shown is a land-only ground package (stays, private transfers, guided days, listed meals). International flights are billed separately at actuals — we ticket through IATA-accredited partners and quote live fares at the time of booking.',
    ],
    [
        'q' => 'What happens if a typhoon or weather event disrupts this itinerary?',
        'a' => 'Our desk monitors PAGASA and JTWC bulletins 7 days before each departure. If a typhoon track threatens the route, we reroute island-hopping around it (e.g. switch a Palawan day to a Cebu day), hold buffer capacity on alternate domestic flights, and require travel insurance with disruption cover. Most typhoon-season trips still go ahead — with one or two rerouted days rather than a cancellation.',
    ],
    [
        'q' => 'Can vegetarian / Jain meals be arranged on this route?',
        'a' => 'Yes — by default. Veg and Jain meal flags are written into every ops sheet and reconfirmed with hotels and ground handlers 24 hours before each leg. Indian-style veg preparations are explicitly requested where the local cuisine leans meat-heavy.',
    ],
];

/* UX-47: TouristTrip + FAQPage schema. Built BEFORE head.php is required
   so head.php can emit it via $schemaJsonLd. */
$daysForSchema = tour_days_tr($t['days'], $tid);
$touristTripSchema = [
    '@context'        => 'https://schema.org',
    '@type'           => 'TouristTrip',
    'name'            => $t['title'],
    'description'     => $t['tagline'],
    'touristType'     => $t['best_for'] !== '' ? $t['best_for'] : 'Leisure traveller',
    'offers'          => [
        '@type'         => 'Offer',
        'price'         => (float) $t['price_inr'],
        'priceCurrency' => 'INR',
        'availability'  => 'https://schema.org/InStock',
        'url'           => rtrim(BASE_URL, '/') . '/tours/' . $t['slug'],
    ],
    'itinerary'       => [],
    'provider'        => [
        '@type' => 'TravelAgency',
        'name'  => brand(),
        'url'   => rtrim(BASE_URL, '/') . '/',
    ],
];
foreach ($daysForSchema as $di => $d) {
    $touristTripSchema['itinerary'][] = [
        '@type'           => 'ItemList',
        'name'            => 'Day ' . ($di + 1) . ' — ' . trim((string) ($d['timing'] ?? '')),
        'description'     => trim((string) ($d['activity'] ?? '')),
        'numberOfItems'   => 1,
    ];
}
$tourFaqSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(function ($f) {
        return [
            '@type'          => 'Question',
            'name'           => $f['q'],
            'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['a']],
        ];
    }, $tourFaqs),
];
$schemaJsonLd  = '<script type="application/ld+json">'
    . json_encode($touristTripSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    . '</script>'
    . '<script type="application/ld+json">'
    . json_encode($tourFaqSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)
    . '</script>';

/* UX-37 / UX-38: build a clean enquiry-link URL with prefilled params. */
$enquiryHref = url('contact.php') . '?destination=' . rawurlencode($t['title'])
    . '&trip_type=' . rawurlencode($t['direction'] === 'Philippines → India' ? 'LEISURE' : 'LEISURE')
    . '&origin=' . rawurlencode($t['direction'] === 'Philippines → India' ? 'Manila' : 'Delhi');

/* UX-37: WhatsApp share URL — wa.me with the tour title + clean link prefilled. */
$tourShareUrl = rtrim(BASE_URL, '/') . '/tours/' . $t['slug'];
$tourShareText = 'Check out the "' . $t['title'] . '" itinerary from ' . brand() . ' — ' . $tourShareUrl;
$tourShareWaHref = 'https://wa.me/?text=' . rawurlencode($tourShareText);

require_once ROOT_PATH . '/includes/head.php';

$days = $daysForSchema;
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
        <img src="<?php echo e(img_url($t['image'])); ?>" alt="<?php echo e($t['title']); ?>, <?php echo e($directionChip); ?> — itinerary cover" class="absolute inset-0 h-full w-full object-cover" fetchpriority="high" decoding="async">
        <div aria-hidden class="absolute inset-0 bg-gradient-to-t from-deep/85 via-deep/25 to-transparent"></div>
        <div aria-hidden class="grain absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
        <div class="absolute inset-x-0 bottom-0 mx-auto w-full max-w-7xl px-4 pb-5 sm:px-6 sm:pb-7">
          <h1 class="max-w-3xl text-balance font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo e($t['title']); ?></h1>
          <div class="mt-3 flex flex-wrap items-center gap-1.5">
            <span class="rounded-full glass-dark px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-white"><?php echo e($directionChip); ?></span>
            <span class="rounded-full glass-dark px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-butter"><?php echo e($t['nights']); ?></span>
            <span class="rounded-full glass-light px-3.5 py-1.5 text-[12px] font-bold text-ink" data-price-inr="<?php echo e((int) $t['price_inr']); ?>"><?php echo t('tour.from', 'from'); ?> <?php echo e(inr($t['price_inr'])); ?> <?php echo t('tour.per_person', '/ person · land package'); ?></span>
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
              <p class="mt-3 inline-flex flex-wrap items-baseline gap-2 rounded-full bg-mint/50 px-4 py-2" data-price-inr="<?php echo e((int) $t['price_inr']); ?>">
                <span class="text-[11px] font-semibold uppercase tracking-[0.08em] text-foreground/55"><?php echo t('tour.from', 'from'); ?></span>
                <span class="font-display text-2xl font-semibold text-ink"><?php echo e(inr($t['price_inr'])); ?></span>
                <span class="text-[11.5px] text-foreground/55"><?php echo t('tour.per_person_twin', '/ person · twin sharing'); ?></span>
              </p>

              <a href="<?php echo e($tourWaHref); ?>" target="_blank" rel="noopener noreferrer" class="mt-5 flex h-[52px] w-full items-center justify-center gap-2.5 rounded-2xl bg-whatsapp text-[15px] font-semibold text-whatsapp-foreground shadow-lift transition-transform duration-300 active:scale-[0.98]" style="min-height:52px">
                <?php echo icon('message-circle', 'h-5 w-5'); ?>
                <?php echo t('tour.enquire_short', 'Enquire on WhatsApp'); ?>
              </a>
              <a href="<?php echo e($enquiryHref); ?>" class="mt-3 flex min-h-12 w-full items-center justify-center gap-2 rounded-2xl border border-foreground/15 bg-background text-[14px] font-semibold text-ink transition-colors hover:bg-sand/60 active:scale-[0.98]">
                <?php echo icon('send', 'h-4 w-4'); ?>
                <?php echo t('tour.send_detailed', 'Send a detailed enquiry'); ?>
              </a>

              <?php /* UX-56: removed duplicate entry requirement box from this
                       sticky card — the full entry requirement text is shown
                       once, in the overview card to the left. */ ?>
              <div class="mt-5 flex items-start gap-3 rounded-2xl bg-sand/80 p-4 text-[12px] leading-relaxed text-foreground/70">
                <?php echo icon('info', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-foreground/45'); ?>
                <p><strong class="font-semibold text-ink"><?php echo t('tour.includes_short', 'Included:'); ?></strong> <?php echo e(t('tour.includes_short_text', 'stays, private transfers, guided days, listed meals · flights at actuals · full ops sheet shared before departure.')); ?></p>
              </div>
              <p class="mt-4 text-center text-[11px] leading-relaxed text-muted-foreground"><?php echo t('tour.actuals_line', 'International flights billed at actuals &middot; the full day-by-day ops sheet is shared before departure.'); ?></p>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- day-by-day timeline (UX-39: collapsible details cards) -->
    <section aria-label="Day-by-day plan" class="relative overflow-clip py-16 sm:py-20 lg:py-24">
      <div aria-hidden class="absolute inset-0 bg-gradient-to-b from-sand/50 via-background to-background"></div>
      <div class="relative mx-auto max-w-3xl px-4 sm:px-6">
        <div class="flex items-center gap-3">
          <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45"><?php echo t('tour.daybyday', 'Day-by-day'); ?></p>
          <span aria-hidden class="h-px flex-1 bg-foreground/12"></span>
        </div>

        <?php /* UX-39: B / L / D glossary legend at the top */ ?>
        <div class="mt-4 flex flex-wrap items-center gap-2 rounded-2xl border border-foreground/10 bg-card p-3 text-[11.5px] text-muted-foreground">
          <span class="font-bold uppercase tracking-[0.12em] text-foreground/50">Legend:</span>
          <span class="inline-flex items-center gap-1 rounded-full bg-sea px-2.5 py-0.5 text-[10.5px] font-semibold text-foreground/70"><?php echo icon('utensils', 'h-3 w-3 text-lagoon'); ?> B = Breakfast</span>
          <span class="inline-flex items-center gap-1 rounded-full bg-sea px-2.5 py-0.5 text-[10.5px] font-semibold text-foreground/70"><?php echo icon('utensils', 'h-3 w-3 text-lagoon'); ?> L = Lunch</span>
          <span class="inline-flex items-center gap-1 rounded-full bg-sea px-2.5 py-0.5 text-[10.5px] font-semibold text-foreground/70"><?php echo icon('utensils', 'h-3 w-3 text-lagoon'); ?> D = Dinner</span>
          <span class="inline-flex items-center gap-1 rounded-full bg-butter/30 px-2.5 py-0.5 text-[10.5px] font-semibold text-foreground/70">Tap a day to expand</span>
        </div>

        <?php if ($days): ?>
        <div class="mt-5 flex flex-col gap-3">
          <?php foreach ($days as $di => $d): ?>
          <details class="day-card group rounded-2xl border border-foreground/10 bg-card shadow-soft open:border-lagoon/30 open:bg-card" <?php echo $di === 0 ? 'open' : ''; ?>>
            <summary class="flex cursor-pointer list-none items-center gap-3 p-4 sm:p-5">
              <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-ink text-[13px] font-bold text-white" aria-hidden="true"><?php echo e($d['day']); ?></span>
              <span class="min-w-0 flex-1">
                <span class="block text-[10.5px] font-bold uppercase tracking-[0.1em] text-terracotta"><?php echo e($d['timing']); ?></span>
                <span class="mt-0.5 block truncate text-[14px] font-semibold text-ink"><?php echo e(excerpt((string) $d['activity'], 80)); ?></span>
              </span>
              <span class="flex items-center gap-1.5 shrink-0">
                <?php /* meal / transfer icons preview */ ?>
                <?php if (usable_field($d['meals'] ?? '')): ?>
                <span class="hidden rounded-full bg-sea px-2 py-0.5 text-[9.5px] font-bold uppercase tracking-[0.08em] text-foreground/60 sm:inline"><?php echo e($d['meals']); ?></span>
                <?php endif; ?>
                <?php if (usable_field($d['transport'] ?? '')): ?>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-sea text-lagoon" aria-label="Includes transfer"><?php echo icon('bus', 'h-3.5 w-3.5'); ?></span>
                <?php endif; ?>
                <?php if (usable_field($d['stay'] ?? '')): ?>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-sea text-lagoon" aria-label="Includes overnight stay"><?php echo icon('bed-double', 'h-3.5 w-3.5'); ?></span>
                <?php endif; ?>
                <?php if (usable_field($d['meals'] ?? '')): ?>
                <span class="flex h-7 w-7 items-center justify-center rounded-lg bg-sea text-lagoon" aria-label="Meals included"><?php echo icon('utensils', 'h-3.5 w-3.5'); ?></span>
                <?php endif; ?>
                <span class="acc-chevron flex h-6 w-6 items-center justify-center text-muted-foreground transition-transform duration-300 group-open:rotate-180" aria-hidden="true"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </span>
            </summary>
            <div class="border-t border-foreground/8 px-4 pb-4 pt-3 sm:px-5 sm:pb-5">
              <p class="text-[13.5px] leading-relaxed text-foreground/80"><?php echo e($d['activity']); ?></p>
              <div class="mt-3 grid grid-cols-1 gap-1.5 sm:grid-cols-2">
                <?php if (usable_field($d['route'] ?? '')): ?>
                <p class="flex items-center gap-2 text-[11.5px] text-muted-foreground"><?php echo icon('route', 'h-3.5 w-3.5 shrink-0 text-lagoon'); ?><span class="min-w-0"><strong class="font-semibold text-foreground/60">Route:</strong> <?php echo e($d['route']); ?></span></p>
                <?php endif; ?>
                <?php if (usable_field($d['transport'] ?? '')): ?>
                <p class="flex items-center gap-2 text-[11.5px] text-muted-foreground"><?php echo icon('bus', 'h-3.5 w-3.5 shrink-0 text-lagoon'); ?><span class="min-w-0"><strong class="font-semibold text-foreground/60">Transfer:</strong> <?php echo e($d['transport']); ?></span></p>
                <?php endif; ?>
                <?php if (usable_field($d['stay'] ?? '')): ?>
                <?php
                  /* UX-27: handle generic / "or similar" hotel placeholders — show a
                     4-star category guarantee with a placeholder hotel icon. */
                  $stayRaw = (string) $d['stay'];
                  if (preg_match('/\bor similar\b/i', $stayRaw)) {
                      $stayLabel = 'Hotel confirmed at booking — 4-star category guaranteed';
                  } else {
                      $stayLabel = $stayRaw;
                  }
                ?>
                <p class="flex items-center gap-2 text-[11.5px] text-muted-foreground"><?php echo icon('bed-double', 'h-3.5 w-3.5 shrink-0 text-lagoon'); ?><span class="min-w-0"><strong class="font-semibold text-foreground/60"><?php echo t('tour.stay', 'Stay:'); ?></strong> <?php echo e($stayLabel); ?></span></p>
                <?php endif; ?>
                <?php if (usable_field($d['meals'] ?? '')): ?>
                <p class="flex items-center gap-2 text-[11.5px] text-muted-foreground"><?php echo icon('utensils', 'h-3.5 w-3.5 shrink-0 text-lagoon'); ?><span class="min-w-0"><strong class="font-semibold text-foreground/60"><?php echo t('tour.meals', 'Meals:'); ?></strong> <?php echo e($d['meals']); ?></span></p>
                <?php endif; ?>
              </div>

              <?php /* UX-39: "Good to know" panel per day — shown when the day has
                       a per-day ops_notes field (forward-compatible) OR when the
                       activity text contains a flag word (tide / weather / typhoon /
                       early / late / walking / steep / long drive). */ ?>
              <?php
                $dayNotes = trim((string) ($d['ops_notes'] ?? ''));
                $activityLower = strtolower((string) $d['activity']);
                $heuristics = ['tide', 'weather', 'typhoon', 'early morning', 'early start', 'late evening', 'walking', 'steep', 'long drive', 'rough', 'wet', 'buffer'];
                $heurHit = '';
                foreach ($heuristics as $kw) {
                    if (str_contains($activityLower, $kw)) { $heurHit = $kw; break; }
                }
                if ($dayNotes !== '' || $heurHit !== ''):
              ?>
              <div class="mt-3 rounded-xl bg-butter/15 px-3 py-2.5 text-[11.5px] leading-relaxed text-foreground/75">
                <p class="flex items-center gap-1.5"><strong class="font-bold text-foreground/60 uppercase tracking-[0.1em] text-[10px]"><?php echo icon('info', 'h-3 w-3 text-terracotta'); ?> Good to know</strong></p>
                <p class="mt-1"><?php echo e($dayNotes !== '' ? $dayNotes : 'This day includes a ' . $heurHit . ' — pacing and contingency are built into the ops sheet.'); ?></p>
              </div>
              <?php endif; ?>
            </div>
          </details>
          <?php endforeach; ?>
        </div>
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

        <?php /* UX-27: hotel name + photo disclosure note */ ?>
        <div class="mt-5 rounded-2xl border border-foreground/10 bg-background/60 p-4 text-[12px] leading-relaxed text-muted-foreground">
          <?php echo icon('info', 'mr-1.5 inline h-3.5 w-3.5 -translate-y-px text-lagoon'); ?>
          Named properties and hotel photos are shared at booking confirmation. The day-by-day stay categories shown above are guaranteed minimums — upgrades and specific named properties are confirmed once dates are locked.
        </div>

        <?php /* UX-37: Share on WhatsApp */ ?>
        <div class="mt-8 flex flex-wrap items-center gap-3">
          <a href="<?php echo e($tourShareWaHref); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-10 items-center gap-2 rounded-full bg-whatsapp px-5 text-[13px] font-semibold text-whatsapp-foreground transition-all hover:-translate-y-0.5 active:scale-[0.98]">
            <?php echo icon('message-circle', 'h-4 w-4'); ?>
            Share on WhatsApp
          </a>
          <?php /* Proper print sheet — opens a beautifully typeset A4
                   document (print-tour.php) ready to print or save as PDF. */ ?>
          <a href="<?php echo e(url('print-tour.php') . '?slug=' . rawurlencode($slug)); ?>" target="_blank" rel="noopener" class="inline-flex min-h-10 items-center gap-2 rounded-full border border-foreground/15 bg-background px-4 text-[12.5px] font-semibold text-ink transition-colors hover:bg-sand/60 active:scale-[0.98]">
            <?php echo icon('file-check-2', 'h-4 w-4 text-lagoon'); ?>
            <?php echo t('tour.save_pdf', 'Save as PDF'); ?>
          </a>
          <?php /* Web Share API for mobile / native share sheet */ ?>
          <button type="button" data-share-native="<?php echo e($tourShareUrl); ?>" data-share-title="<?php echo e($t['title']); ?>" data-share-text="<?php echo e($tourShareText); ?>" class="inline-flex min-h-10 items-center gap-2 rounded-full border border-foreground/15 bg-background px-4 text-[12.5px] font-semibold text-ink transition-colors hover:bg-sand/60 active:scale-[0.98]">
            <?php echo icon('send', 'h-4 w-4 text-lagoon'); ?>
            Share via…
          </button>
        </div>

        <?php /* UX-19: Inclusions / Exclusions / Payment schedule / Cancellation */ ?>
        <?php
          $depositPct = (int) setting('payment_deposit_pct', '25');
          if ($depositPct < 1 || $depositPct > 100) { $depositPct = 25; }
          $balancePct = 100 - $depositPct;
          $paymentMethods = setting('payment_methods', '');
          $paymentNote    = setting('payment_note', '');
        ?>
        <div class="mt-10 grid gap-4 sm:grid-cols-2">
          <!-- Inclusions -->
          <div class="rounded-2xl border border-lagoon/30 bg-mint/40 p-5">
            <div class="flex items-center gap-2">
              <?php echo icon('check', 'h-4 w-4 text-whatsapp'); ?>
              <p class="text-[12px] font-bold uppercase tracking-[0.16em] text-foreground/70">What&rsquo;s included</p>
            </div>
            <ul class="mt-3 flex flex-col gap-2 text-[12.5px] leading-relaxed text-foreground/80">
              <li class="flex items-start gap-2"><?php echo icon('check', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-whatsapp'); ?><span>Accommodation at the stay categories listed per night, on twin-sharing basis</span></li>
              <li class="flex items-start gap-2"><?php echo icon('check', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-whatsapp'); ?><span>Private transfers between airports, hotels and activity pick-up points</span></li>
              <li class="flex items-start gap-2"><?php echo icon('check', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-whatsapp'); ?><span>Guided tours and sightseeing with English-speaking local guides</span></li>
              <li class="flex items-start gap-2"><?php echo icon('check', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-whatsapp'); ?><span>Meals as listed in each day&rsquo;s plan (B / L / D)</span></li>
              <li class="flex items-start gap-2"><?php echo icon('check', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-whatsapp'); ?><span>eTravel registration assistance and ground ops reconfirmation 48 hours before each leg</span></li>
              <li class="flex items-start gap-2"><?php echo icon('check', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-whatsapp'); ?><span>On-trip WhatsApp ground line — live 24/7 while travelling</span></li>
            </ul>
          </div>

          <!-- Exclusions -->
          <div class="rounded-2xl border border-terracotta/30 bg-peach/25 p-5">
            <div class="flex items-center gap-2">
              <?php echo icon('x', 'h-4 w-4 text-terracotta'); ?>
              <p class="text-[12px] font-bold uppercase tracking-[0.16em] text-foreground/70">What&rsquo;s not included</p>
            </div>
            <ul class="mt-3 flex flex-col gap-2 text-[12.5px] leading-relaxed text-foreground/80">
              <li class="flex items-start gap-2"><?php echo icon('x', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-terracotta'); ?><span>International flights (quoted separately at actuals)</span></li>
              <li class="flex items-start gap-2"><?php echo icon('x', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-terracotta'); ?><span>Visa fees, e-visa processing charges and any embassy fees</span></li>
              <li class="flex items-start gap-2"><?php echo icon('x', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-terracotta'); ?><span>Travel insurance (mandatory — we can suggest providers)</span></li>
              <li class="flex items-start gap-2"><?php echo icon('x', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-terracotta'); ?><span>Personal expenses: laundry, tips, mini-bar, phone calls</span></li>
              <li class="flex items-start gap-2"><?php echo icon('x', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-terracotta'); ?><span>Optional activities and add-ons marked as &ldquo;extra cost&rdquo; in the day plan</span></li>
              <li class="flex items-start gap-2"><?php echo icon('x', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-terracotta'); ?><span>Peak-season / festival surcharges and any GST on optional activities</span></li>
            </ul>
          </div>
        </div>

        <!-- Payment schedule -->
        <div class="mt-4 rounded-2xl border border-foreground/10 bg-card p-5 sm:p-6">
          <div class="flex items-center gap-2">
            <?php echo icon('rupee', 'h-4 w-4 text-terracotta'); ?>
            <p class="text-[12px] font-bold uppercase tracking-[0.16em] text-foreground/70">Payment schedule</p>
          </div>
          <div class="mt-4 grid gap-3 sm:grid-cols-[1fr_1fr]">
            <div class="rounded-xl bg-mint/40 px-4 py-3">
              <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-foreground/55">Deposit to confirm</p>
              <p class="mt-1 font-display text-xl font-semibold text-ink"><?php echo e($depositPct); ?>%</p>
              <p class="mt-0.5 text-[11.5px] leading-snug text-muted-foreground">Due at booking confirmation to lock dates and the hotel block.</p>
            </div>
            <div class="rounded-xl bg-sea/60 px-4 py-3">
              <p class="text-[11px] font-bold uppercase tracking-[0.12em] text-foreground/55">Balance before departure</p>
              <p class="mt-1 font-display text-xl font-semibold text-ink"><?php echo e($balancePct); ?>%</p>
              <p class="mt-0.5 text-[11.5px] leading-snug text-muted-foreground">Due 14 days before departure — supplier cutoffs vary by destination.</p>
            </div>
          </div>
          <?php if ($paymentMethods !== ''): ?>
          <p class="mt-4 text-[12px] leading-relaxed text-muted-foreground">
            <?php echo icon('wallet', 'mr-1 inline h-3.5 w-3.5 -translate-y-px text-lagoon'); ?>
            <strong class="font-semibold text-foreground/70">Accepted methods:</strong> <?php echo e($paymentMethods); ?>
          </p>
          <?php else: ?>
          <p class="mt-4 text-[12px] leading-relaxed text-muted-foreground">
            <?php echo icon('wallet', 'mr-1 inline h-3.5 w-3.5 -translate-y-px text-lagoon'); ?>
            <strong class="font-semibold text-foreground/70">Accepted methods:</strong> UPI, bank transfer and cards (India-side); GCash or local bank transfer for Philippine travellers. GST invoices provided.
          </p>
          <?php endif; ?>
          <?php if ($paymentNote !== ''): ?>
          <p class="mt-2 rounded-lg bg-sand/70 px-3 py-2 text-[12px] leading-relaxed text-foreground/70">
            <?php echo e($paymentNote); ?>
          </p>
          <?php endif; ?>
          <p class="mt-3 text-[11px] leading-relaxed text-muted-foreground/80">
            This website does not process card payments directly — all settlements happen via the methods above, with proper invoices.
          </p>
        </div>

        <!-- Cancellation summary -->
        <div class="mt-4 rounded-2xl border border-foreground/10 bg-sand/60 p-5 sm:p-6">
          <div class="flex items-center gap-2">
            <?php echo icon('shield', 'h-4 w-4 text-lagoon'); ?>
            <p class="text-[12px] font-bold uppercase tracking-[0.16em] text-foreground/70">Cancellation summary</p>
          </div>
          <ul class="mt-3 flex flex-col gap-2 text-[12.5px] leading-relaxed text-foreground/80">
            <li class="flex items-start gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-whatsapp" aria-hidden="true"></span><span><strong class="font-semibold">45+ days before departure:</strong> high recovery — most supplier costs refundable</span></li>
            <li class="flex items-start gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-butter" aria-hidden="true"></span><span><strong class="font-semibold">15–45 days:</strong> partial recovery — depends on hotel and flight cancellation windows</span></li>
            <li class="flex items-start gap-2"><span class="mt-1 h-1.5 w-1.5 shrink-0 rounded-full bg-terracotta" aria-hidden="true"></span><span><strong class="font-semibold">Under 15 days:</strong> minimal recovery — supplier cutoffs have passed</span></li>
          </ul>
          <p class="mt-3 text-[12px] leading-relaxed text-muted-foreground">
            A planning &amp; facilitation fee is non-refundable once work begins. See the full slab schedule on our
            <a href="<?php echo e(url('refund.php')); ?>" class="font-semibold text-terracotta underline decoration-terracotta/40 underline-offset-4 hover:text-terracotta/80">Cancellation &amp; Refund Policy</a> page.
          </p>
        </div>

        <div class="mt-10 flex flex-col items-center gap-3">
          <a href="<?php echo e($tourWaHref); ?>" target="_blank" rel="noopener noreferrer" class="flex h-[52px] w-full max-w-md items-center justify-center gap-2.5 rounded-2xl bg-whatsapp text-[15px] font-semibold text-whatsapp-foreground shadow-lift transition-transform duration-300 active:scale-[0.98]" style="min-height:52px">
            <?php echo icon('message-circle', 'h-5 w-5'); ?>
            <?php echo t('tour.enquire_wa', 'Enquire about this itinerary on WhatsApp'); ?>
          </a>
          <p class="text-center text-[11.5px] text-muted-foreground"><?php echo t('tour.same_thread', 'Same thread from first idea to your flight home.'); ?></p>
        </div>
      </div>
    </section>

    <?php /* ============================================================
           UX-40: Questions about this trip (itinerary-specific FAQs)
    ============================================================ */ ?>
    <section aria-label="Questions about this trip" class="relative overflow-clip py-16 sm:py-20 bg-sand/30">
      <div class="relative mx-auto max-w-3xl px-4 sm:px-6">
        <div class="flex items-center gap-3">
          <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45">Questions about this trip</p>
          <span aria-hidden class="h-px flex-1 bg-foreground/12"></span>
        </div>
        <div class="faq-acc mt-5 w-full" data-acc>
          <?php foreach ($tourFaqs as $faq): ?>
          <div class="acc-item border-b border-foreground/8" data-acc-item>
            <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink transition-colors hover:text-terracotta" aria-expanded="false" data-acc-trigger>
              <span><?php echo e($faq['q']); ?></span>
              <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
            </button>
            <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
              <div class="overflow-hidden">
                <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground"><?php echo e($faq['a']); ?></p>
              </div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>

        <?php /* UX-47: FAQPage schema for these itinerary-specific FAQs is
                 already emitted in the <head> via $schemaJsonLd (built before
                 head.php was required) so it parses correctly. */ ?>

        <div class="mt-8 rounded-2xl border border-foreground/10 bg-card p-5 text-[13px] leading-relaxed text-muted-foreground">
          <p>Have a different question? <a href="<?php echo e($tourWaHref); ?>" target="_blank" rel="noopener noreferrer" class="font-semibold text-whatsapp underline decoration-whatsapp/40 underline-offset-4 hover:decoration-whatsapp">Ask the trip designer on WhatsApp</a> — replies within working hours, same thread throughout.</p>
        </div>
      </div>
    </section>

    <?php /* ============================================================
           UX-40: You might also like (related itineraries)
    ============================================================ */ ?>
    <?php if ($relatedTours): ?>
    <section aria-label="You might also like" class="relative overflow-clip py-16 sm:py-20">
      <div aria-hidden class="absolute inset-0 bg-gradient-to-b from-background via-sand/30 to-background"></div>
      <div class="relative mx-auto max-w-5xl px-4 sm:px-6">
        <div class="flex items-center gap-3">
          <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45">You might also like</p>
          <span aria-hidden class="h-px flex-1 bg-foreground/12"></span>
        </div>
        <div class="mt-6 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          <?php foreach ($relatedTours as $rt):
            $rtUrl = url('tour.php?slug=' . urlencode($rt['slug']));
            $rtChip = $rt['direction'] === 'Philippines → India' ? 'PH → India' : 'India → PH';
          ?>
          <a href="<?php echo e($rtUrl); ?>" class="group flex h-full flex-col overflow-hidden rounded-[1.5rem] border border-foreground/8 bg-card shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift">
            <div class="relative aspect-[16/10] w-full overflow-hidden">
              <img src="<?php echo e(img_url($rt['image'])); ?>" alt="<?php echo e($rt['title']); ?> — <?php echo e($rtChip); ?> itinerary cover" class="absolute inset-0 h-full w-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-[1.06]" loading="lazy">
              <div class="absolute left-2.5 top-2.5 flex flex-wrap items-center gap-1">
                <span class="rounded-full glass-dark px-2.5 py-1 text-[9.5px] font-bold uppercase tracking-[0.12em] text-white"><?php echo e($rtChip); ?></span>
                <span class="rounded-full glass-dark px-2.5 py-1 text-[9.5px] font-bold tracking-[0.12em] text-butter"><?php echo e($rt['nights']); ?></span>
              </div>
            </div>
            <div class="flex flex-1 flex-col p-4">
              <h3 class="font-display text-[1.05rem] font-semibold leading-snug text-ink"><?php echo e($rt['title']); ?></h3>
              <p class="mt-1.5 text-[12px] leading-relaxed text-muted-foreground line-clamp-2"><?php echo e($rt['tagline']); ?></p>
              <p class="mt-3 inline-flex items-baseline gap-1 text-[11px] text-foreground/55">
                <span class="font-semibold uppercase tracking-[0.08em]">from</span>
                <span class="font-display text-[15px] font-semibold text-ink" data-price-inr="<?php echo e((int) $rt['price_inr']); ?>"><?php echo e(inr($rt['price_inr'])); ?></span>
              </p>
              <span class="mt-auto pt-3 inline-flex items-center gap-1 text-[12px] font-semibold text-terracotta transition-colors group-hover:text-terracotta/80">View itinerary <?php echo icon('arrow-right', 'h-3.5 w-3.5 transition-transform duration-300 group-hover:translate-x-1'); ?></span>
            </div>
          </a>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
    <?php endif; ?>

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

<?php /* UX-37: Web Share API hook + UX-39: details toggle polish */ ?>
<script>
(function () {
  'use strict';
  /* Native share button — uses navigator.share on supported browsers,
     falls back to copying the URL to the clipboard. */
  document.querySelectorAll('[data-share-native]').forEach(function (b) {
    b.addEventListener('click', function () {
      var url   = b.getAttribute('data-share-native') || window.location.href;
      var title = b.getAttribute('data-share-title') || document.title;
      var text  = b.getAttribute('data-share-text') || '';
      if (navigator.share) {
        navigator.share({ title: title, text: text, url: url }).catch(function () {});
      } else if (navigator.clipboard) {
        navigator.clipboard.writeText(url).then(function () {
          var toast = document.getElementById('toastRoot');
          if (toast && window.acoToast) {
            window.acoToast('Link copied', 'Paste it into WhatsApp or email.', 'success');
          } else {
            alert('Link copied: ' + url);
          }
        }, function () { alert(url); });
      } else {
        alert(url);
      }
    });
  });
})();
</script>

<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
