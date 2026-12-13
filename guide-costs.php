<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Philippines Trip Cost from India
 *  UX-28 pillar page (800+ words). Linked from the Travel Info Hub.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'guide-costs.php';
$pageTitle   = 'Philippines Trip Cost from India — ' . brand();
$pageDesc    = 'Honest, sourced numbers for a Philippines trip from India — ground packages from ₹78k per person, premium honeymoon circuits at ₹1.35 lakh, plus flights, visa, insurance and on-the-ground spend. Last verified November 2026.';
require_once ROOT_PATH . '/includes/head.php';

$waBook = wa_link('Hi ' . brand() . '! Please share a transparent cost breakdown for a Philippines trip from India for my dates.');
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
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">Philippines Trip Cost <span class="text-gradient-sea italic">from India</span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base">Honest, sourced numbers — ground packages, international flights, visa, insurance and on-the-ground spend. No marketing speak, no hidden charges.</p>
        <p class="mt-5 inline-flex items-center gap-2 rounded-full glass-dark px-4 py-2 text-[11.5px] font-semibold text-white">
          <?php echo icon('file-check', 'h-3.5 w-3.5 text-butter'); ?>
          Last verified <?php echo e($verified); ?> · starting-from pricing on every package
        </p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">
    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-16">

      <nav aria-label="On-page" class="rv mb-10 rounded-2xl border border-foreground/10 bg-card p-5 text-[13px]">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45">On this page</p>
        <ol class="mt-3 grid gap-1.5 sm:grid-cols-2">
          <li><a href="#ground" class="text-lagoon hover:underline">1. Ground package pricing</a></li>
          <li><a href="#flights" class="text-lagoon hover:underline">2. International flights</a></li>
          <li><a href="#visa-insurance" class="text-lagoon hover:underline">3. Visa, insurance, eTravel</a></li>
          <li><a href="#spend" class="text-lagoon hover:underline">4. On-the-ground spend</a></li>
          <li><a href="#payment" class="text-lagoon hover:underline">5. Payment schedule + currencies</a></li>
          <li><a href="#faq" class="text-lagoon hover:underline">6. Frequently asked questions</a></li>
        </ol>
      </nav>

      <div class="grid gap-8 text-[15px] leading-relaxed text-foreground/85">

        <section id="ground" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">1</span>Ground package pricing</h2>
          <p class="mt-3">Our published ground packages cover accommodation, private transfers, guided sightseeing, listed meals and on-trip support — everything except international flights. Pricing is per person on twin-sharing, in Indian rupees, with honest starting-from ranges rather than artificial lows.</p>
          <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('bed-double', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">5N / 6D Manila + Boracay</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">from ₹78,000 per person (twin sharing, 4-star city hotel + beachfront resort).</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('route', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">6N / 7D Cebu + Bohol</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">from ₹82,000 per person (Cebu City + Bohol resort, Kawasan canyoneering included).</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('map-pin', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">6N / 7D Palawan — El Nido + Coron</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">from ₹95,000 per person (lagoon tours, island hopping, transfers).</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('badge', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">7N / 8D Manila + Palawan Honeymoon</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">from ₹1,35,000 per person (premium category, private charters, candlelit dinner).</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('plane', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">4N / 5D Siargao slow-travel add-on</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">from ₹45,000 per person (best as an extension).</p>
            </div>
          </div>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-foreground/20 bg-peach/75 p-4">
            <?php echo icon('alert', 'mt-0.5 h-5 w-5 shrink-0 text-terracotta'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Watch out.</strong> Peak season (Dec–Feb) carries a 15–20% surcharge on accommodations; Sinulog festival week (third Sunday of January) and Christmas / New Year weeks carry higher surcharges. We publish the all-in figure per date window — no per-component surprises.</p>
          </div>
        </section>

        <section id="flights" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">2</span>International flights</h2>
          <p class="mt-3">International flights are <strong>billed separately at actuals</strong> — we do not bundle them into the ground package price. This keeps the ground number honest (it is the same regardless of which airline you fly) and lets us ticket the cheapest available fare on your dates.</p>
          <p class="mt-3">Typical round-trip India ⇄ Philippines fares (Delhi ⇄ Manila, economy, per person):</p>
          <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('plane', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Low season (Mar–May, Sep–Oct)</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">₹38,000–₹52,000 round-trip.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('calendar', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Shoulder (Nov, late Feb)</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">₹48,000–₹65,000 round-trip.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('indian-rupee', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Peak (Dec–Feb, festival weeks)</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">₹65,000–₹95,000 round-trip.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('badge', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Premium economy / business</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">add ₹25,000–₹80,000 depending on carrier.</p>
            </div>
          </div>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-whatsapp/30 bg-mint/25 p-4">
            <?php echo icon('info', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Desk tip.</strong> One-stop routings into Cebu (via Singapore, Kuala Lumpur, Bangkok) from Mumbai or southern India are typically ₹5,000–₹10,000 more than the Delhi non-stop, but save a same-day domestic flight — often a net win.</p>
          </div>
        </section>

        <section id="visa-insurance" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">3</span>Visa, insurance and eTravel</h2>
          <p class="mt-3">These are small line items but they add up:</p>
          <div class="mt-5 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('file-check', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">eTravel registration</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">free (done on the official etravel.gov.ph portal within 72 hours before arrival).</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('passport', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Philippines e-Visa (if required)</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">~₹3,000–₹4,500 in processing and consular fees, plus our facilitation fee if you want us to handle paperwork.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('stamp', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Visa-free route (DFA MC 2025-003)</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">no visa fee — the qualifying US / UK / Schengen / etc. visa you already hold is the entry key.</p>
            </div>
            <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
              <?php echo icon('shield', 'h-5 w-5 text-terracotta'); ?>
              <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Travel insurance</p>
              <p class="mt-2 text-[14px] leading-relaxed text-foreground/85">₹1,200–₹3,500 per person for a 6–8 day trip, depending on cover level. We can suggest providers — this is mandatory on our packages.</p>
            </div>
          </div>
        </section>

        <section id="spend" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">4</span>On-the-ground spend</h2>
          <p class="mt-3">Most meals, transfers and activities are included in the ground package. What is <em>not</em> included — and you should budget for:</p>
          <ul class="mt-5 grid gap-2.5 sm:grid-cols-2">
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>Optional activities:</strong> parasailing, helmet diving, scuba introductions, special dinners — typically ₹2,000–₹6,000 per activity.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>Drinks and mini-bar:</strong> Philippine beer is inexpensive (₹150–₹300 per bottle at resorts); imported wine and spirits are taxed higher.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>Tips:</strong> ~₹500–₹1,000 per guide per day, ~₹200–₹400 per driver per transfer — at your discretion.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>Laundry and personal items:</strong> resorts charge premium laundry rates; carry enough clothes for the trip length if you want to skip this.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85"><strong>Souvenirs and shopping:</strong> Greenbelt / SM Mall of Asia in Manila, Boracay’s D’Mall, Palawan’s El Nido shops — budget at your discretion.</span></li>
          </ul>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-whatsapp/30 bg-mint/25 p-4">
            <?php echo icon('info', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Desk tip.</strong> A reasonable on-the-ground spend budget is <strong>₹8,000–₹15,000 per person</strong> for a 6N / 7D trip, excluding optional activities and shopping.</p>
          </div>
        </section>

        <section id="payment" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">5</span>Payment schedule and currencies</h2>
          <p class="mt-3">A deposit of <strong>25%</strong> confirms the booking and locks the hotel block and flight seats. The balance is due <strong>14 days before departure</strong> — supplier cutoffs vary by destination. We accept UPI, bank transfer and cards (India-side) and GCash or local bank transfer for Philippine travellers. GST invoices are provided. This website does not process card payments directly.</p>
          <p class="mt-3">All published prices are in Indian rupees. Philippine travellers can request PHP quotes — we dual-quote on request so there are no FX surprises mid-trip.</p>
          <p class="mt-4">
            <a href="<?php echo e(url('refund.php')); ?>" class="inline-flex items-center gap-2 text-lagoon underline underline-offset-4 hover:text-lagoon/80">
              <?php echo icon('shield', 'h-4 w-4'); ?>
              See the cancellation &amp; refund slabs
            </a>
          </p>
        </section>

        <section id="faq" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">6</span>Frequently asked questions</h2>

          <div class="faq-acc mt-5 w-full" data-acc>
            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>Why are international flights billed separately?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">Airline fares change daily, and we ticket at actuals — so bundling a fixed flight cost into the ground package would mean either overcharging (when fares drop) or underquoting (when fares rise). The ground number stays the same regardless of which airline or routing you fly.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>Is the starting-from price real or a teaser?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">Real. It reflects the lowest practical 4-star category, twin-sharing, off-peak dates. Peak season (Dec–Feb) and festival weeks carry published surcharges. We quote the all-in figure for your specific dates before any deposit is paid.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>Can I pay in PHP or USD instead of INR?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">Yes — Philippine travellers can settle in PHP via GCash or local bank transfer. USD invoicing is available for corporate / MICE bookings. We dual-quote on request so you see the INR and PHP figures side by side.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>How much should I budget for a 7-day honeymoon?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">For the premium 7N / 8D Manila + Palawan honeymoon circuit: ground package from ₹1.35 lakh per person, flights ₹55k–₹85k per person (peak season), plus ~₹15k–₹25k on-the-ground spend per person. Total budget approximately ₹2.1–₹2.5 lakh per person, all-in, for peak season.</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="rounded-2xl border border-foreground/10 bg-sand/60 p-5 text-[13px] leading-relaxed text-muted-foreground">
          <p><strong class="text-foreground/70">Sources:</strong> Internal pricing across 2025–2026 bookings; published airline fare ranges (Air India, Singapore Airlines, Malaysia Airlines, Thai Airways, Cebu Pacific, Philippine Airlines, Air Swift); Philippine DOT accommodation rate bands; DFA eTravel portal; insurance provider rate cards.</p>
          <p class="mt-2"><em>Prices are indicative starting-from ranges in INR, per person on twin sharing, and are reverified monthly. Your final quote depends on dates, hotel category and flight class.</em></p>
        </section>

        <section class="border-t border-foreground/10 pt-8">
          <div class="flex flex-wrap gap-3">
            <a href="<?php echo e($waBook); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-whatsapp px-6 py-3 text-[14px] font-bold text-whatsapp-foreground hover:brightness-110">
              <?php echo icon('message-circle', 'h-4 w-4'); ?>
              Get a transparent cost breakdown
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
