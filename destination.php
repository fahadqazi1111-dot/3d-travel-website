<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Destination detail (?slug=manila)
 *  UX-25: dedicated dynamic destination page.
 *
 *  Shows:
 *    • destination name + hero image (from destinations DB)
 *    • best time to visit (DB blurb + curated month window)
 *    • sample cost (rule-of-thumb for the destination)
 *    • available itineraries (tours whose text mentions this
 *      destination — title / tagline / highlights / days JSON)
 *    • "Custom plan available" fallback when no itinerary matches
 *    • CTA buttons (WhatsApp + enquiry form)
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'destinations.php'; /* keep Destinations highlighted in the nav */

/* ---------- fetch destination by slug ---------- */
$slug = trim((string) ($_GET['slug'] ?? ''));
$d = null;
if ($slug !== '') {
    try {
        $d = qrow('SELECT * FROM destinations WHERE slug = ? AND status = 1', [$slug]);
    } catch (Throwable $ex) {
        $d = null;
    }
}

/* ---------- 404 fallback: still a real page ---------- */
if (!$d) {
    http_response_code(404);
    $pageTitle = t('dest.404_doc_title', 'Destination not found') . ' — ' . brand();
    $pageDesc  = 'The destination you are looking for is not on the current reel. Browse the corridor reel instead.';
    require_once ROOT_PATH . '/includes/head.php';
    ?>
<div class="page-shell flex min-h-screen flex-col overflow-x-clip pb-[calc(72px+env(safe-area-inset-bottom))] md:pb-0">
  <div class="relative overflow-clip bg-deep pb-16 pt-32 text-deep-foreground sm:pb-20 sm:pt-36">
    <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
    <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
      <div class="travora header-scope"><?php require ROOT_PATH . '/includes/hero-header.php'; ?></div>
      <div class="mt-10 max-w-3xl">
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter"><?php echo t('sec4.eyebrow', 'Destinations — the reel'); ?></p>
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo t('dest.404_title', 'Destination'); ?> <span class="text-gradient-sun italic"><?php echo t('dest.404_title_em', 'not found.'); ?></span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo $slug !== '' ? 'This stop is not on the current corridor reel. Browse the nine signature destinations — or message us and we will build a custom plan around ' . e($slug) . '.' : 'This stop is not on the current corridor reel. Browse the nine signature destinations — or message us and we will build a custom plan around it.'; ?></p>
      </div>
    </div>
  </div>
  <main id="main" class="flex-1">
    <section class="relative overflow-clip py-20 sm:py-24 lg:py-28">
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="flex flex-col items-center gap-4 rounded-[1.75rem] border border-dashed border-foreground/15 bg-card/60 px-6 py-14 text-center">
          <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sea text-lagoon"><?php echo icon('map-pin', 'h-5 w-5'); ?></span>
          <h2 class="font-display text-xl font-semibold text-ink"><?php echo t('dest.404_card_title', 'This stop has moved'); ?></h2>
          <p class="max-w-md text-[13.5px] leading-relaxed text-muted-foreground">Slug "<?php echo e($slug ?: '—'); ?>" does not match a published destination. The nine signature stops are listed on the destinations reel.</p>
          <div class="mt-2 flex flex-wrap items-center justify-center gap-3">
            <a href="<?php echo e(url('destinations.php')); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13.5px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
              <?php echo icon('map-pin', 'h-4 w-4'); ?>
              Browse destinations
            </a>
            <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-foreground/15 bg-card px-5 text-[13.5px] font-semibold text-ink shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:border-foreground/30 active:scale-[0.98]">
              <?php echo icon('message-circle', 'h-4 w-4 text-whatsapp'); ?>
              Ask on WhatsApp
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

/* ---------- live destination ---------- */
$dRows = [$d];
apply_content_translations($dRows, 'dest');
$d = $dRows[0];

/* FULL SITE translation already applied — pull fields */
$destName  = (string) $d['name'];
$destSlug  = (string) $d['slug'];
$destCtry  = (string) $d['country'];
$destImage = (string) $d['image'];
$destBlurb = (string) $d['blurb'];
$destTags  = list_of($d['tags']);

$countryLabel = ($destCtry === 'PH' || strtolower($destCtry) === 'ph') ? 'Philippines' : 'India';
$countryDot   = ($destCtry === 'PH' || strtolower($destCtry) === 'ph') ? 'bg-terracotta' : 'bg-lagoon';

/* ---------- curated "best time" + "sample cost" maps ----------
   These are editorial rules of thumb keyed by slug. Falls back to a
   sensible corridor-wide default. */
$bestTimeMap = [
    'manila'                  => 'Year-round gateway. Best Dec–Apr for dry, cool evenings; avoid Jun–Sep typhoon season. Manila city touring works in any weather.',
    'boracay'                 => 'Peak dry season Dec–Apr. The Amihan (NE monsoon) brings the calm-water side to White Beach. Jun–Sep is wet season — hotels are quieter but boat tours can be cancelled.',
    'palawan-el-nido-coron'   => 'Best Nov–May. El Nido → Coron boat legs get rough from Nov–Feb mornings — we switch to the flight option that window. Kayangan Lake climb is steep in any season.',
    'cebu-bohol'              => 'Dry season Dec–May for the cleanest whale-shark and canyoneering conditions. Sinulog festival (third Sunday of January) is peak — book 6 months ahead.',
    'siargao'                 => 'Surf season (peak swell) is Sep–Nov, with Cloud 9 international surf competition in late September. Off-season Mar–May is calmer and best for island-hopping.',
    'kerala-wellness'         => 'Sep–Mar is the Ayurveda and backwater season — cool, dry, physician-friendly weather. Avoid Jun–Aug (heavy monsoon) for the hill-station leg to Munnar.',
    'golden-triangle'         => 'Oct–Mar for the classic Delhi–Agra–Jaipur loop. Taj Mahal sunrise is best in the cool months. Avoid May–Jun when daytime temperatures cross 45°C.',
    'rishikesh'               => 'Sep–Apr for yoga and the Ganga aarti. The International Yoga Festival is early March. Avoid Jul–Aug (monsoon — fast river currents, ashrams quieter).',
    'faith-circuits'          => 'Velankanni feast days (8–9 Sep) are peak pilgrimage. Year-round visits work — South India is dry Oct–Mar. Monsoon Jun–Sep brings humidity but not disruption.',
];
$sampleCostMap = [
    'manila'                  => '5N / 6D city + beach packages from ₹78,000 per person (twin sharing). Manila-only city stays from ₹35,000 per person for 2 nights.',
    'boracay'                 => 'Boracay add-on from ₹28,000 per person for 3 nights (beachfront category). Combined Manila + Boracay 5N / 6D packages from ₹78,000 per person.',
    'palawan-el-nido-coron'   => '6N / 7D El Nido + Coron ground packages from ₹95,000 per person. Premium honeymoon circuits from ₹1.35 lakh per person.',
    'cebu-bohol'              => '6N / 7D Cebu + Bohol ground packages from ₹82,000 per person. Kawasan canyoneering day trip included as standard.',
    'siargao'                 => '4N / 5D slow-travel Siargao add-on from ₹45,000 per person. Best as an extension to a longer Philippines itinerary.',
    'kerala-wellness'         => '6N / 7D Ayurveda + backwaters + Munnar from ₹65,000 per person. Physician-led plan and Ayurvedic diet included.',
    'golden-triangle'         => '5N / 6D Golden Triangle from ₹55,000 per person (heritage category). Extended Varanasi leg adds ~₹18,000 per person.',
    'rishikesh'               => '3N / 4D Rishikesh yoga + ashram circuit from ₹32,000 per person. Add a Himalayan foothill leg from ₹15,000.',
    'faith-circuits'          => '4N / 5D Velankanni + St. Thomas circuit from ₹42,000 per person. Group pilgrimage pricing on request.',
];
$bestTimeTxt    = $bestTimeMap[$destSlug] ?? 'Best Dec–Apr across the corridor (dry season). Monsoon Jun–Sep brings rough seas on Philippine island legs and heavy rains on Indian hill-station circuits — we reconfirm sequencing on every booking.';
$sampleCostTxt  = $sampleCostMap[$destSlug] ?? 'Ground packages from ₹65,000–₹95,000 per person on twin sharing for 6–7 day circuits. International flights quoted separately at actuals. Premium and honeymoon categories from ₹1.35 lakh per person.';

/* ---------- available itineraries: tours that mention this destination ----------
   Tours don't have a destination_id column — we search title /
   tagline / highlights / best_for / days JSON for the destination
   name. That catches "Manila + Boracay" for slug "manila" etc. */
$matchedTours = [];
try {
    $allTours = qall('SELECT * FROM tours WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    apply_content_translations($allTours, 'tour');
    $nameNeedle = mb_strtolower($destName);
    /* Take the first word of the name as a softer match too
       ("Palawan" matches "Palawan — El Nido + Coron"). */
    $shortNeedle = mb_strtolower(explode(' ', $destName)[0] ?? $destName);
    foreach ($allTours as $t) {
        $haystack = mb_strtolower(
            (string) ($t['title'] ?? '') . "\n" .
            (string) ($t['tagline'] ?? '') . "\n" .
            (string) ($t['highlights'] ?? '') . "\n" .
            (string) ($t['best_for'] ?? '') . "\n" .
            (string) ($t['days'] ?? '')
        );
        if (mb_strpos($haystack, $nameNeedle) !== false || mb_strpos($haystack, $shortNeedle) !== false) {
            $matchedTours[] = $t;
        }
    }
} catch (Throwable $ex) {
    $matchedTours = [];
}

/* Prefilled enquiry link — falls back to general WhatsApp. */
$destWaHref = wa_link('Hi ' . brand() . '! I am interested in travelling to ' . $destName . ' on the India ⇄ Philippines corridor. Please share options and pricing.');
$destEnqHref = url('contact.php') . '?destination=' . rawurlencode($destName);

$pageTitle = $destName . ' — ' . brand();
$pageDesc  = $destName . ' on the India ⇄ Philippines corridor — best time to visit, sample cost, available itineraries and a custom-plan option. ' . $destBlurb;
require_once ROOT_PATH . '/includes/head.php';
?>
<div class="page-shell flex min-h-screen flex-col overflow-x-clip pb-[calc(72px+env(safe-area-inset-bottom))] md:pb-0">

  <!-- page band: dark backdrop behind the fixed pill header -->
  <div class="relative overflow-clip bg-deep pb-16 pt-32 text-deep-foreground sm:pb-20 sm:pt-36">
    <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
    <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
      <div class="travora header-scope"><?php require ROOT_PATH . '/includes/hero-header.php'; ?></div>
      <div class="mt-10 max-w-3xl">
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">
          <a href="<?php echo e(url('destinations.php')); ?>" class="inline-flex items-center gap-1.5 rounded-full glass-dark px-3 py-1 text-[10px] tracking-[0.12em] text-white transition-colors hover:text-butter">
            <?php echo t('dest.all', 'All destinations'); ?>
            <?php echo icon('arrow-right', 'h-3 w-3'); ?>
          </a>
        </p>
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo e($destName); ?></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo e($destBlurb); ?></p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">

    <!-- hero image band -->
    <section aria-label="<?php echo e($destName); ?> cover" class="relative">
      <div class="relative h-64 w-full overflow-hidden sm:h-80">
        <img src="<?php echo e(img_url($destImage)); ?>" alt="<?php echo e($destName); ?>, <?php echo e($countryLabel); ?> — destination cover" class="absolute inset-0 h-full w-full object-cover" loading="eager">
        <div aria-hidden class="absolute inset-0 bg-gradient-to-t from-deep/85 via-deep/20 to-transparent"></div>
        <div aria-hidden class="grain absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
        <div class="absolute inset-x-0 bottom-0 mx-auto w-full max-w-7xl px-4 pb-5 sm:px-6 sm:pb-7">
          <div class="flex flex-wrap items-center gap-2">
            <span class="inline-flex items-center gap-2 rounded-full glass-dark px-3 py-1.5 text-[10.5px] font-bold uppercase tracking-[0.14em] text-white">
              <span aria-hidden class="h-1.5 w-1.5 rounded-full <?php echo $countryDot; ?>"></span>
              <?php echo e($countryLabel); ?>
            </span>
            <?php foreach ($destTags as $tg): ?>
            <span class="rounded-full glass-dark px-3 py-1.5 text-[10.5px] font-medium text-white/90"><?php echo e($tg); ?></span>
            <?php endforeach; ?>
          </div>
        </div>
      </div>
    </section>

    <!-- best time + sample cost (two-card band) -->
    <section aria-label="Best time and sample cost" class="relative overflow-clip py-14 sm:py-16 lg:py-20">
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="grid gap-6 md:grid-cols-2">
          <div class="rv rounded-[1.75rem] border border-foreground/8 bg-card p-6 shadow-soft sm:p-8">
            <div class="flex items-center gap-3">
              <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-sea text-lagoon"><?php echo icon('calendar-days', 'h-5 w-5'); ?></span>
              <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45">Best time to visit</p>
            </div>
            <p class="mt-4 text-[14px] leading-relaxed text-foreground/80"><?php echo e($bestTimeTxt); ?></p>
            <p class="mt-4 text-[11.5px] leading-relaxed text-muted-foreground">We reverify tide, weather and festival windows against official sources before every booking — and reroute around typhoon season where needed.</p>
          </div>

          <div class="rv rv-d2 rounded-[1.75rem] border border-foreground/8 bg-card p-6 shadow-soft sm:p-8">
            <div class="flex items-center gap-3">
              <span class="flex h-11 w-11 items-center justify-center rounded-2xl bg-butter/45 text-terracotta"><?php echo icon('rupee', 'h-5 w-5'); ?></span>
              <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45">Sample cost</p>
            </div>
            <p class="mt-4 text-[14px] leading-relaxed text-foreground/80"><?php echo e($sampleCostTxt); ?></p>
            <p class="mt-4 text-[11.5px] leading-relaxed text-muted-foreground">All starting prices are per person on twin-sharing and cover stays, private transfers, guided days and listed meals. International flights quoted at actuals. INR settlement for India-side; PHP quotes available for Philippine travellers.</p>
          </div>
        </div>
      </div>
    </section>

    <!-- available itineraries -->
    <section aria-label="Available itineraries" class="relative scroll-mt-24 overflow-clip py-16 sm:py-20 lg:py-24">
      <div aria-hidden class="absolute inset-0 bg-gradient-to-b from-sand/50 via-background to-background"></div>
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="flex items-center gap-3">
          <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45">Itineraries including <?php echo e($destName); ?></p>
          <span aria-hidden class="h-px flex-1 bg-foreground/12"></span>
        </div>

        <?php if ($matchedTours): ?>
        <div class="stagger mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
          <?php foreach ($matchedTours as $t): ?>
          <article class="rv-item flex h-full flex-col overflow-hidden rounded-[1.75rem] border border-foreground/8 bg-card shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift">
            <div class="relative aspect-[16/10] w-full overflow-hidden">
              <img src="<?php echo e(img_url($t['image'])); ?>" alt="<?php echo e($t['title']); ?> — itinerary cover" class="absolute inset-0 h-full w-full object-cover" loading="lazy">
              <div class="absolute left-3 top-3 flex flex-wrap items-center gap-1.5">
                <span class="rounded-full glass-dark px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-white"><?php echo e($t['direction'] === 'Philippines → India' ? 'PH → India' : 'India → PH'); ?></span>
                <span class="rounded-full glass-dark px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-butter"><?php echo e($t['nights']); ?></span>
              </div>
              <div class="absolute bottom-3 left-3 rounded-full glass-light px-3.5 py-1.5 text-[12px] font-bold text-ink">from <?php echo e(inr($t['price_inr'])); ?> / person</div>
            </div>
            <div class="flex flex-1 flex-col p-5 sm:p-6">
              <h3 class="font-display text-[1.3rem] font-semibold leading-snug text-ink"><?php echo e($t['title']); ?></h3>
              <p class="mt-2 text-[13.5px] leading-relaxed text-muted-foreground"><?php echo e($t['tagline']); ?></p>
              <div class="mt-auto pt-5">
                <a href="<?php echo e(url('tour.php') . '?slug=' . rawurlencode($t['slug'])); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13.5px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
                  <?php echo icon('calendar-range', 'h-4 w-4'); ?>
                  View day-by-day
                </a>
              </div>
            </div>
          </article>
          <?php endforeach; ?>
        </div>
        <?php else: ?>
        <!-- no matching itinerary — custom plan fallback -->
        <div class="mt-8 rounded-[1.75rem] border border-dashed border-foreground/15 bg-card/60 px-6 py-12 text-center">
          <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sea text-lagoon"><?php echo icon('route', 'h-5 w-5'); ?></span>
          <h2 class="mt-4 font-display text-xl font-semibold text-ink">Custom plan available</h2>
          <p class="mt-2 max-w-md mx-auto text-[13.5px] leading-relaxed text-muted-foreground">No published itinerary on the reel includes <?php echo e($destName); ?> directly. Our desk builds a custom ground plan around your dates — same corridor expertise, same WhatsApp thread.</p>
          <div class="mt-5 flex flex-wrap items-center justify-center gap-3">
            <a href="<?php echo e($destWaHref); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-whatsapp px-5 text-[13.5px] font-semibold text-whatsapp-foreground transition-all duration-300 active:scale-[0.98]">
              <?php echo icon('message-circle', 'h-4 w-4'); ?>
              Build my custom plan
            </a>
            <a href="<?php echo e($destEnqHref); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-foreground/15 bg-card px-5 text-[13.5px] font-semibold text-ink shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:border-foreground/30 active:scale-[0.98]">
              <?php echo icon('send', 'h-4 w-4'); ?>
              Send an enquiry
            </a>
          </div>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- closing CTA (shared premium band) -->
    <?php
    $ctaEyebrow = 'Plan ' . $destName;
    $ctaTitle   = 'A ' . e($destName) . ' trip starts with <span class="text-gradient-sun italic">one message.</span>';
    $ctaText    = 'Tell us your dates, trip style and travel party — the same desk that wrote this destination reel builds your day-by-day plan in one WhatsApp thread.';
    $ctaSecondary = [
        'label'   => 'See all itineraries',
        'href'    => url('tours.php'),
        'icon'    => 'calendar-range',
        'external'=> false,
    ];
    $ctaNote = 'One designer, one thread — from first idea to your flight home.';
    require ROOT_PATH . '/includes/cta.php';
    ?>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
