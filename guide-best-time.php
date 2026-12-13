<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Best Time to Visit the Philippines
 *  UX-28 pillar page (800+ words). Linked from the Travel Info Hub.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'guide-best-time.php';
$pageTitle   = 'Best Time to Visit the Philippines from India — ' . brand();
$pageDesc    = 'A month-by-month guide to the best time to visit the Philippines from India — dry season windows, monsoon risks, typhoon season, festival dates and per-destination seasonality (Boracay, Palawan, Cebu, Siargao). Last verified November 2026.';
require_once ROOT_PATH . '/includes/head.php';

$waBook = wa_link('Hi ' . brand() . '! I am planning a Philippines trip from India — which month is best for my route and interests?');
$verified = 'November 2026';
?>
<div class="page-shell flex min-h-screen flex-col overflow-x-clip pb-[calc(72px+env(safe-area-inset-bottom))] md:pb-0">

  <div class="relative overflow-clip bg-deep pb-16 pt-32 text-deep-foreground sm:pb-20 sm:pt-36">
    <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
    <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
      <div class="travora header-scope"><?php require ROOT_PATH . '/includes/hero-header.php'; ?></div>
      <div class="mt-10 max-w-3xl">
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">
          <a href="<?php echo e(url('services.php#travel-info')); ?>" class="inline-flex items-center gap-1.5 rounded-full glass-dark px-3 py-1 text-[10px] tracking-[0.12em] text-white transition-colors hover:text-butter">Travel Info Hub<?php echo icon('arrow-right', 'h-3 w-3'); ?></a>
        </p>
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">Best Time to Visit the <span class="text-gradient-sea italic">Philippines</span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base">A month-by-month guide to dry season, monsoon, typhoon risk and festival dates — plus per-destination seasonality that actually changes itineraries, not just weather icons on a forecast.</p>
        <p class="mt-5 inline-flex items-center gap-2 rounded-full glass-dark px-4 py-2 text-[11.5px] font-semibold text-white">
          <?php echo icon('file-check', 'h-3.5 w-3.5 text-butter'); ?>
          Last verified <?php echo e($verified); ?> · reverified against PAGASA and historical weather data
        </p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">
    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-16">

      <nav aria-label="On-page" class="rv mb-10 rounded-2xl border border-foreground/10 bg-card p-5 text-[13px]">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45">On this page</p>
        <ol class="mt-3 grid gap-1.5 sm:grid-cols-2">
          <li><a href="#seasons" class="text-lagoon hover:underline">1. The two-season framework</a></li>
          <li><a href="#month-by-month" class="text-lagoon hover:underline">2. Month-by-month</a></li>
          <li><a href="#per-destination" class="text-lagoon hover:underline">3. Per-destination seasonality</a></li>
          <li><a href="#typhoon" class="text-lagoon hover:underline">4. Typhoon season handling</a></li>
          <li><a href="#seasonal-risk-table" class="text-lagoon hover:underline">5. Seasonal risk traffic-light table</a></li>
          <li><a href="#faq" class="text-lagoon hover:underline">6. Frequently asked questions</a></li>
        </ol>
      </nav>

      <div class="grid gap-8 text-[15px] leading-relaxed text-foreground/85">

        <section id="seasons" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">1</span>The two-season framework</h2>
          <p class="mt-3">The Philippines has two broad seasons, driven by the monsoon system rather than temperature (it is tropical year-round, with daytime temperatures 28–34°C and humidity always high):</p>
          <div class="mt-5 grid gap-4 sm:grid-cols-2">
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('calendar', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Dry season (December–April)</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">the Amihan (NE monsoon) brings cooler, drier air from the north. This is peak travel season — calm seas on the western side of the islands (Boracay’s White Beach, Palawan’s lagoons), sunny skies, comfortable evenings.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('alert', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Wet season (June–October)</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">the Habagat (SW monsoon) brings rain, higher humidity and rougher seas on the western side. This overlaps with typhoon season (peak Aug–Oct) which can disrupt flights and boat transfers.</p>
            </div>
          </div>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-whatsapp/30 bg-mint/25 p-4">
            <?php echo icon('info', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Desk tip.</strong> May and November are shoulder months — variable weather, lower prices, fewer crowds. Some of the best value windows on the corridor fall in these months.</p>
          </div>
        </section>

        <section id="month-by-month" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">2</span>Month-by-month</h2>

          <div class="mt-3 grid gap-3 sm:grid-cols-2">
            <div class="rounded-xl border border-whatsapp/30 bg-mint/25 p-4 text-[13px]">
              <p class="font-bold text-ink">December–February</p>
              <p class="mt-1 text-muted-foreground">Peak dry season. Cool evenings, calm western seas, festival weeks (Sinulog third Sunday of January, Ati-Atihan mid-January). Highest hotel rates — book 4–6 months ahead.</p>
            </div>
            <div class="rounded-xl border border-whatsapp/30 bg-mint/25 p-4 text-[13px]">
              <p class="font-bold text-ink">March–April</p>
              <p class="mt-1 text-muted-foreground">Late dry season. Hotter days (32–35°C), still calm seas. Holy Week (March or April) is local peak — Boracay gets very busy. Best for beach-focused trips.</p>
            </div>
            <div class="rounded-xl border border-butter/60 bg-butter/15 p-4 text-[13px]">
              <p class="font-bold text-ink">May</p>
              <p class="mt-1 text-muted-foreground">Shoulder. Hot and humid, occasional late-month thunderstorms. Lower rates — good value window before wet season kicks in.</p>
            </div>
            <div class="rounded-xl border border-foreground/20 bg-peach/75 p-4 text-[13px]">
              <p class="font-bold text-ink">June–August</p>
              <p class="mt-1 text-muted-foreground">Wet season begins. Frequent afternoon showers, rough western seas, typhoon risk rises. East-coast destinations (Siargao) start their surf season.</p>
            </div>
            <div class="rounded-xl border border-foreground/20 bg-peach/75 p-4 text-[13px]">
              <p class="font-bold text-ink">September–October</p>
              <p class="mt-1 text-muted-foreground">Peak typhoon season. Highest flight and boat disruption risk. Travel insurance mandatory. Lowest rates — but plan flexibly.</p>
            </div>
            <div class="rounded-xl border border-butter/60 bg-butter/15 p-4 text-[13px]">
              <p class="font-bold text-ink">November</p>
              <p class="mt-1 text-muted-foreground">Shoulder returning to dry. Weather stabilises through the month. Good value, lighter crowds, decent seas on most routes.</p>
            </div>
          </div>
        </section>

        <section id="per-destination" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">3</span>Per-destination seasonality</h2>
          <p class="mt-3">The two-season framework is a starting point — but each destination has its own micro-season that changes the itinerary:</p>
          <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('map-pin', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Boracay</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">year-round viable. Dec–Apr is the calm-side White Beach season. Jun–Sep brings rougher seas — the windward side opens up for kite-surfing. Weathers out reasonably well.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('route', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Palawan — El Nido + Coron</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">best Nov–May. The El Nido → Coron inter-island boat gets rough Nov–Feb mornings — we switch to the flight option that window. Kayangan Lake climb is steep in any season.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('bus', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Cebu + Bohol</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">dry Dec–May for the cleanest whale-shark and canyoneering conditions. Bohol’s Chocolate Hills are browner in dry season (more photogenic) and greener in wet.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('plane', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Siargao</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">surf season peaks Sep–Nov (Cloud 9 swell). The International Surfing Cup is late September. Off-season Mar–May is calmer — best for island-hopping and non-surf travellers.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('badge', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Manila</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">year-round gateway. City touring works in any weather; avoid Jul–Sep typhoon-week risk for your international flight connection.</p>
            </div>
          </div>
        </section>

        <section id="typhoon" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">4</span>Typhoon season — how we handle it</h2>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-foreground/20 bg-peach/75 p-4">
            <?php echo icon('alert', 'mt-0.5 h-5 w-5 shrink-0 text-terracotta'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Watch out.</strong> Typhoons are real and they disrupt travel — but they are also forecastable. PAGASA (the Philippine weather service) issues 3–5 day track forecasts that are accurate enough to reroute around.</p>
          </div>
          <p class="mt-3">Our desk:</p>
          <ul class="mt-5 grid gap-2.5 sm:grid-cols-2">
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Monitors PAGASA and JTWC (Joint Typhoon Warning Center) bulletins 7 days before each departure.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Holds buffer capacity on alternate domestic flights and a backup hotel night in Manila.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Reroutes island-hopping around typhoon tracks — switching a Palawan day to a Cebu day, for example.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Requires comprehensive travel insurance covering disruption and cancellation on every Jun–Oct booking.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Builds an extra buffer day before international departure so a one-day delay does not miss the flight home.</span></li>
          </ul>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-whatsapp/30 bg-mint/25 p-4">
            <?php echo icon('info', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Desk tip.</strong> For most travellers, the simplest answer is: travel Dec–Apr if you can. If you must travel Jun–Oct, we can — but plan for some flexibility, carry insurance, and trust the desk to reroute around weather.</p>
          </div>
        </section>

        <?php /* ============================================================
               UX-34: Seasonal risk traffic-light table
        ============================================================ */ ?>
        <section id="seasonal-risk-table" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">5</span>Seasonal risk — month-by-month traffic-light table</h2>
          <p class="mt-3">A quick scan of which months are safe to plan against, which need buffer days, and which we book only with contingency. Use this as the "go / no-go" filter before picking your dates.</p>

          <div class="mt-5 overflow-x-auto rounded-2xl border border-foreground/10 bg-card">
            <table class="w-full min-w-[640px] text-[13px] leading-relaxed text-left">
              <thead class="bg-sea/60 text-[11px] font-bold uppercase tracking-[0.12em] text-foreground/70">
                <tr>
                  <th class="px-4 py-3">Month</th>
                  <th class="px-4 py-3 w-[80px]">Risk</th>
                  <th class="px-4 py-3">Conditions</th>
                  <th class="px-4 py-3">Recommendation</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-foreground/8">
                <?php
                $riskRows = [
                    ['months' => 'December', 'light' => 'green', 'cond' => 'Amihan (NE monsoon). Cool, dry, calm western seas. Peak festival weeks (Sinulog, Ati-Atihan).', 'rec' => 'Book 4–6 months ahead — peak season rates apply.'],
                    ['months' => 'January',  'light' => 'green', 'cond' => 'Peak dry season. Festival weeks (Sinulog third Sunday, Ati-Atihan mid-Jan).', 'rec' => 'Book 4–6 months ahead. Highest hotel rates of the year.'],
                    ['months' => 'February', 'light' => 'green', 'cond' => 'Cool dry evenings, calm seas on the western side.', 'rec' => 'Best overall month — sweet spot between weather and crowd density.'],
                    ['months' => 'March',    'light' => 'green', 'cond' => 'Late dry. Hotter (32–35°C). Holy Week sometimes falls here — local peak.', 'rec' => 'Great for beach-focused trips. Avoid Holy Week if possible.'],
                    ['months' => 'April',    'light' => 'green', 'cond' => 'Hottest month. Holy Week local peak — Boracay gets very busy.', 'rec' => 'Last safe dry-month window before shoulder season.'],
                    ['months' => 'May',      'light' => 'yellow','cond' => 'Shoulder. Hot and humid, late-month thunderstorms. Lower rates.', 'rec' => 'Good value window — confirm 48 hrs ahead for any island transfers.'],
                    ['months' => 'June',    'light' => 'red',   'cond' => 'Wet season begins. Habagat (SW monsoon) brings rain, rougher western seas. Typhoon risk rises.', 'rec' => 'Comprehensive insurance required. Buffer day before international departure.'],
                    ['months' => 'July',    'light' => 'red',   'cond' => 'Wet season. Frequent afternoon showers. East coast (Siargao) surf season starts.', 'rec' => 'Comprehensive insurance required. PAGASA monitored 7 days ahead.'],
                    ['months' => 'August',  'light' => 'red',   'cond' => 'Peak typhoon season. Flight + boat disruption risk at maximum.', 'rec' => 'Avoid unless dates are inflexible. If you must, plan 2 buffer days.'],
                    ['months' => 'September','light' => 'red',  'cond' => 'Peak typhoon season. Siargao Cloud 9 surf competition (late Sep).', 'rec' => 'Siargao-only trips OK; multi-destination trips need flex plan.'],
                    ['months' => 'October', 'light' => 'red',   'cond' => 'Tail of typhoon season. Weather stabilises late month.', 'rec' => 'Late Oct can be safe — confirm 7 days ahead. Insurance still required.'],
                    ['months' => 'November','light' => 'yellow','cond' => 'Shoulder returning to dry. Weather stabilises through the month.', 'rec' => 'Good value, lighter crowds, decent seas on most routes.'],
                ];
                $lightMap = [
                    'green'  => ['label' => 'Safe',   'cls' => 'bg-whatsapp/15 text-whatsapp', 'dot' => 'bg-whatsapp'],
                    'yellow' => ['label' => 'Caution','cls' => 'bg-butter/25 text-foreground/80', 'dot' => 'bg-butter'],
                    'red'    => ['label' => 'Risk',   'cls' => 'bg-terracotta/15 text-terracotta', 'dot' => 'bg-terracotta'],
                ];
                foreach ($riskRows as $r):
                  $l = $lightMap[$r['light']];
                ?>
                <tr class="align-top">
                  <td class="px-4 py-3 font-semibold text-ink"><?php echo e($r['months']); ?></td>
                  <td class="px-4 py-3">
                    <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[10.5px] font-bold uppercase tracking-[0.1em] <?php echo e($l['cls']); ?>">
                      <span aria-hidden class="h-1.5 w-1.5 rounded-full <?php echo e($l['dot']); ?>"></span>
                      <?php echo e($l['label']); ?>
                    </span>
                  </td>
                  <td class="px-4 py-3 text-muted-foreground"><?php echo e($r['cond']); ?></td>
                  <td class="px-4 py-3 text-foreground/80"><?php echo e($r['rec']); ?></td>
                </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>

          <div class="mt-5 grid gap-3 sm:grid-cols-3">
            <div class="rounded-xl border border-whatsapp/30 bg-mint/25 p-4 text-[12.5px] leading-relaxed">
              <p class="flex items-center gap-2 text-[10.5px] font-bold uppercase tracking-[0.1em] text-whatsapp"><span aria-hidden class="h-1.5 w-1.5 rounded-full bg-whatsapp"></span> Green — Dec to Apr</p>
              <p class="mt-2 text-muted-foreground">Dry season. Plan freely. Peak rates in Dec–Feb; value windows in March–April.</p>
            </div>
            <div class="rounded-xl border border-butter/60 bg-butter/15 p-4 text-[12.5px] leading-relaxed">
              <p class="flex items-center gap-2 text-[10.5px] font-bold uppercase tracking-[0.1em] text-foreground/70"><span aria-hidden class="h-1.5 w-1.5 rounded-full bg-butter"></span> Yellow — May &amp; Nov</p>
              <p class="mt-2 text-muted-foreground">Shoulder months. Variable weather, lower rates, fewer crowds. Confirm island transfers 48 hrs ahead.</p>
            </div>
            <div class="rounded-xl border border-foreground/20 bg-peach/75 p-4 text-[12.5px] leading-relaxed">
              <p class="flex items-center gap-2 text-[10.5px] font-bold uppercase tracking-[0.1em] text-terracotta"><span aria-hidden class="h-1.5 w-1.5 rounded-full bg-terracotta"></span> Red — Jun to Oct</p>
              <p class="mt-2 text-muted-foreground">Wet / typhoon season. Comprehensive insurance mandatory. Buffer days + flex plan required.</p>
            </div>
          </div>

          <?php /* Contingency plan + rebooking terms + insurance recommendation */ ?>
          <div class="mt-6 rounded-2xl border border-foreground/10 bg-sand/60 p-5">
            <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/50">Contingency plan &amp; rebooking terms</p>
            <ul class="mt-5 grid gap-2.5 sm:grid-cols-2">
              <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>7-day monitoring:</strong> PAGASA + JTWC bulletins tracked weekly before each Jun–Oct departure; reroutes proposed 5–7 days ahead.</span></li>
              <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>Alternate routing:</strong> island-hopping days are swapped to destinations outside the typhoon track (e.g. Palawan → Cebu or Bohol).</span></li>
              <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>Buffer capacity:</strong> a backup hotel night in Manila and seats on alternate domestic flights are held for the departure week.</span></li>
              <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>Rebooking terms:</strong> if the desk initiates a reroute due to a PAGASA storm warning, rebooking fees are waived — only supplier-passed costs (hotel cancellation windows, non-refundable domestic airfare) are charged at actuals.</span></li>
              <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>Force-majeure cancellation:</strong> if a typhoon forces a full cancellation initiated by us, the deposit is held as credit for a future departure within 12 months (no penalty); supplier costs already paid at the time of cancellation are non-refundable from suppliers and pass through at actuals.</span></li>
            </ul>
            <p class="mt-4 text-[12px] leading-relaxed text-muted-foreground">
              <strong class="text-foreground/70">Insurance recommendation:</strong> comprehensive travel insurance covering trip disruption, cancellation, missed connection and medical is <em>mandatory</em> on every Jun–Oct booking. We recommend a policy with ≥ ₹5,00,000 medical cover and explicit "storm / natural disaster" cover — standard Indian travel insurance usually covers this, but check the policy wording. We can suggest providers on request.
            </p>
          </div>
        </section>

        <section id="faq" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">6</span>Frequently asked questions</h2>

          <div class="faq-acc mt-5 w-full" data-acc>
            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>When is the cheapest time to visit the Philippines?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">June–October (wet / typhoon season) is cheapest — accommodation rates drop 25–40%, flights are ₹15k–₹25k cheaper, and crowds are lighter. May and November shoulder months offer the best value-to-weather ratio.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>Is December really the best time?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">For most travellers, yes — December to February is the safest dry-season window. Cool evenings, calm western seas, festival energy. The trade-offs are peak rates and the busiest crowds of the year. If you want better value with similar weather, mid-January to late-February is a sweet spot.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>When is Siargao surf season?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">Peak swell is September–November, with the Cloud 9 International Surfing Cup held in late September. Off-season March–May is calmer — better for non-surf travellers and island-hopping to Naked, Guyam and Daku.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>What if a typhoon hits during my trip?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">We monitor PAGASA forecasts 7 days ahead, reroute island-hopping around the typhoon track, hold buffer capacity on alternate flights, and require travel insurance with disruption cover. In practice, most typhoon-season trips still go ahead — with one or two rerouted days rather than a cancellation.</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="rounded-2xl border border-foreground/10 bg-sand/60 p-5 text-[13px] leading-relaxed text-muted-foreground">
          <p><strong class="text-foreground/70">Sources:</strong> PAGASA (Philippine Atmospheric, Geophysical and Astronomical Services Administration) seasonal bulletins; Joint Typhoon Warning Center (JTWC) historical tracks; Philippine DOT tourism statistics; Sinulog Festival Foundation official dates; Air Siargao and Cloud 9 surf competition schedules.</p>
          <p class="mt-2"><em>Seasonality is general guidance and is reverified monthly. Weather patterns shift year to year — we reconfirm sequencing and buffer days for every booking against the live PAGASA forecast.</em></p>
        </section>

        <section class="border-t border-foreground/10 pt-8">
          <div class="flex flex-wrap gap-3">
            <a href="<?php echo e($waBook); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-whatsapp px-6 py-3 text-[14px] font-bold text-whatsapp-foreground hover:brightness-110">
              <?php echo icon('message-circle', 'h-4 w-4'); ?>
              Pick the right month for my trip
            </a>
            <a href="<?php echo e(url('tours.php')); ?>" class="inline-flex items-center gap-2 rounded-full bg-ink px-6 py-3 text-[14px] font-bold text-white hover:bg-terracotta">
              <?php echo icon('calendar-range', 'h-4 w-4'); ?>
              See itineraries
            </a>
          </div>
        </section>

      </div>
    </article>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
