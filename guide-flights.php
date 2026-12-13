<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — India to Philippines Flights Guide
 *  UX-28 pillar page (800+ words). Linked from the Travel Info Hub.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'guide-flights.php';
$pageTitle   = 'India to Philippines Flights Guide — ' . brand();
$pageDesc    = 'How the India–Philippines corridor actually flies — the non-stop Delhi–Manila service, one-stop routings into Cebu, and the domestic hops to Boracay, El Nido, Coron and Siargao. Last verified November 2026.';
require_once ROOT_PATH . '/includes/head.php';

$waBook = wa_link('Hi ' . brand() . '! I am planning a flight from India to the Philippines — please sequence the best routing for my dates.');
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
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">India to Philippines <span class="text-gradient-sea italic">Flights Guide</span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base">How the corridor actually flies — the non-stop Delhi–Manila flagship, one-stop routings into Cebu, and the domestic hops that take you to Boracay, El Nido, Coron and Siargao.</p>
        <p class="mt-5 inline-flex items-center gap-2 rounded-full glass-dark px-4 py-2 text-[11.5px] font-semibold text-white">
          <?php echo icon('file-check', 'h-3.5 w-3.5 text-butter'); ?>
          Last verified <?php echo e($verified); ?> · reverified against airline route announcements
        </p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">
    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-16">

      <nav aria-label="On-page" class="rv mb-10 rounded-2xl border border-foreground/10 bg-card p-5 text-[13px]">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45">On this page</p>
        <ol class="mt-3 grid gap-1.5 sm:grid-cols-2">
          <li><a href="#nonstop" class="text-lagoon hover:underline">1. The non-stop Delhi–Manila flight</a></li>
          <li><a href="#onestop" class="text-lagoon hover:underline">2. One-stop routings into Cebu</a></li>
          <li><a href="#domestic" class="text-lagoon hover:underline">3. Domestic island hops</a></li>
          <li><a href="#timing" class="text-lagoon hover:underline">4. Sequencing + timing buffers</a></li>
          <li><a href="#faq" class="text-lagoon hover:underline">5. Frequently asked questions</a></li>
        </ol>
      </nav>

      <div class="grid gap-8 text-[15px] leading-relaxed text-foreground/85">

        <section id="nonstop" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">1</span>The non-stop Delhi–Manila flight</h2>
          <p class="mt-3">Air India launched the first-ever non-stop India–Philippines service in October 2025, flying Delhi (DEL) to Manila (MNL) directly. The flight removes the usual Singapore / Bangkok / Kuala Lumpur hub stop that every previous India–Philippines routing required, cutting travel time to roughly <strong>7 hours</strong> from gate to gate.</p>
          <p class="mt-3">The non-stop runs daily and is the routing we use for most India-side packages where Delhi or a northern origin is the departure city.</p>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-whatsapp/30 bg-mint/25 p-4">
            <?php echo icon('info', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Desk tip.</strong> Fares vary seasonally — Dec–Feb peak (dry season in the Philippines and Indian holiday window) commands a premium; the shoulder months of March and late October tend to be cheapest.</p>
          </div>
          <p class="mt-3">From Mumbai, Chennai, Bengaluru and other southern Indian cities, the non-stop requires a connection through Delhi. For these travellers, a one-stop routing into Cebu (see below) often makes more sense — it skips the backtrack north and lands you closer to the island circuits.</p>
        </section>

        <section id="onestop" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">2</span>One-stop routings into Cebu (CEB)</h2>
          <p class="mt-3">Cebu–Mactan International Airport (CEB) is the Philippines’ second international gateway and the smart entry point for travellers heading straight to the Visayas — Cebu, Bohol, Boracay (via Caticlan) or the southern islands. One-stop routings into CEB connect through Singapore (SIN), Kuala Lumpur (KUL) or Bangkok (BKK), with carriers including Singapore Airlines, Malaysia Airlines and Thai Airways.</p>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-whatsapp/30 bg-mint/25 p-4">
            <?php echo icon('info', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Desk tip.</strong> For Mumbai and southern Indian departures, the SIN / KUL one-stop typically beats a back-track through Delhi. Cebu entry also lets you avoid a same-day domestic flight out of Manila, which is the main delay risk on the corridor (Manila domestic ops are notoriously congestion-prone).</p>
          </div>
          <p class="mt-3">If you are flying non-stop Delhi–Manila, you can still get to Cebu via a domestic flight (PR / 5J / DG) from MNL to CEB — about 90 minutes, with hourly frequency across multiple carriers. We book the earliest reasonable slot and build a 3-hour buffer for domestic connections.</p>
        </section>

        <section id="domestic" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">3</span>Domestic island hops</h2>
          <p class="mt-3">The islands you came to see are mostly one short domestic flight from Manila or Cebu. The routings we use most often:</p>
          <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('plane', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Manila → Boracay</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">fly into Caticlan (MPH) — 1h10m — then a 15–20 minute boat transfer to the island. Kalibo (KLO) is the longer alternate (1h15m flight + 90 minute van + boat), used when Caticlan is weathered out.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('plane', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Manila → El Nido</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">Air Swift flies direct into El Nido’s Lio airport (ENI), 1h15m. The Puerto Princesa (PPS) alternate is a 5-hour van ride and is not recommended for short stays.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('plane', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Manila → Coron</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">fly into Busuanga / Francisco B. Reyes (USU), 1h, then a 30 minute van to Coron town. Limited daily frequency — book well ahead.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('route', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Cebu → Bohol</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">a 2-hour fastcraft ferry (OceanJet) is the standard routing — no flight needed.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('plane', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Cebu → Siargao</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">direct flight into Sayak (IAO), about 1h, on Cebu Pacific or Philippine Airlines.</p>
            </div>
          </div>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-foreground/20 bg-peach/75 p-4">
            <?php echo icon('alert', 'mt-0.5 h-5 w-5 shrink-0 text-terracotta'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Watch out.</strong> Domestic flight frequencies are highest in the morning and drop sharply after 4 PM — island weather closes airports earlier than mainland hubs. We never book the last departure of the day, and we always carry an extra change of clothes in cabin baggage in case a checked bag is delayed on the inter-island leg.</p>
          </div>
        </section>

        <section id="timing" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">4</span>Sequencing and timing buffers</h2>
          <p class="mt-3">A few rules our desk writes into every booking sheet:</p>
          <ul class="mt-5 grid gap-2.5 sm:grid-cols-2">
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>3 hours minimum between international arrival and domestic departure</strong> — Manila immigration and baggage reclaim can take 60–90 minutes during peak arrivals, plus terminal transfer.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>Same-day Boracay boat connection</strong> requires landing in Caticlan before 4 PM — after that, boats run on reduced frequency and rough-sea risk rises.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>El Nido ↔ Coron inter-island boat</strong> takes 4–5 hours and is weather-dependent Nov–Feb — switch to the flight option that window.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>3 hours before international check-in</strong> on the return — Manila’s international terminal processes passengers slowly.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Always carry printed eTravel QR, hotel voucher and return ticket — airlines verify at check-in on the India-bound leg too.</span></li>
          </ul>
        </section>

        <section id="faq" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">5</span>Frequently asked questions</h2>

          <div class="faq-acc mt-5 w-full" data-acc>
            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>Is the Delhi–Manila non-stop daily?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">Yes — Air India operates the non-stop Delhi–Manila service daily, with a flight time of approximately 7 hours. Schedule can shift seasonally; we reconfirm exact departure times before every booking.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>Which is better — flying into Manila or Cebu?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">For Delhi and northern Indian departures, Manila is the cleaner entry via the non-stop. For Mumbai and southern Indian departures, Cebu (via Singapore, Kuala Lumpur or Bangkok) usually saves time and lands you closer to the Visayas and Boracay. We sequence the right entry based on your origin city and the islands on your itinerary.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>Can I book the flights myself and just take your ground package?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">Yes — international flights are billed at actuals and can be ticketed by you or by our IATA-accredited ticketing partners. The domestic island hops are best booked by us so the timing buffers are honoured across the whole itinerary.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>What happens if my domestic island flight is cancelled?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">We hold buffer capacity on the next available flight, and our ground desk at the airport handles rebooking in real time. Travel insurance with disruption cover is mandatory for this reason — we can suggest providers.</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="rounded-2xl border border-foreground/10 bg-sand/60 p-5 text-[13px] leading-relaxed text-muted-foreground">
          <p><strong class="text-foreground/70">Sources:</strong> Air India route announcements (October 2025); Cebu–Mactan International Airport authority; Mactan-Cebu International Airport (CEB) carrier schedule; Philippine Airlines, Cebu Pacific and Air Swift domestic timetables; Philippine Bureau of Immigration arrival processing.</p>
          <p class="mt-2"><em>This guide is general information and is reverified monthly. Airline schedules and frequencies change seasonally — always reconfirm exact timings before booking non-refundable tickets.</em></p>
        </section>

        <section class="border-t border-foreground/10 pt-8">
          <div class="flex flex-wrap gap-3">
            <a href="<?php echo e($waBook); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-whatsapp px-6 py-3 text-[14px] font-bold text-whatsapp-foreground hover:brightness-110">
              <?php echo icon('message-circle', 'h-4 w-4'); ?>
              Sequence my flights on WhatsApp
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
