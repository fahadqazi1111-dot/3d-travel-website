<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Terms of Service
 *  P0 legal page (UX-07): defines the agreement with visitors/clients.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'terms.php';
$pageTitle   = 'Terms of Service — ' . brand();
$pageDesc    = 'The terms on which ' . brand() . ' provides travel planning and booking services on the India–Philippines corridor.';
require_once ROOT_PATH . '/includes/head.php';

$emailAddr = setting('contact_email', 'hello@archipelagoandco.com');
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
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">Legal</p>
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">Terms of <span class="text-gradient-sea italic">Service</span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base">Last updated: <?php echo e(date('j F Y')); ?>. By using this website and our services you agree to these terms.</p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">
    <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
      <div class="prose-legal space-y-10 text-[15px] leading-relaxed text-foreground/85">

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">1. About these terms</h2>
          <p class="mt-3">These terms govern your use of the <?php echo e(brand()); ?> website and the travel planning and booking assistance we provide. By submitting an enquiry or confirming a booking you accept these terms.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">2. Our role</h2>
          <p class="mt-3">We act as a travel planner and facilitator. We design itineraries and coordinate bookings with verified third-party suppliers — airlines, hotels, ground operators and activity providers. The supply of travel services is ultimately provided by those suppliers under their own terms. We do not own or operate airlines, hotels or transport.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">3. Itineraries &amp; pricing</h2>
          <p class="mt-3">All itinerary descriptions, prices and availability shown on this website are indicative and provided in good faith. Prices are quoted in Indian Rupees (INR) as "from" pricing unless stated otherwise. Final pricing is confirmed in writing before any payment is collected. International airfares are billed at actuals and are subject to airline availability and fare rules at the time of ticketing.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">4. Your responsibilities</h2>
          <ul class="mt-3 list-disc space-y-1 pl-5">
            <li>You must hold valid travel documents (passport, visas, eTravel registration) for your destination. We advise on requirements but the responsibility to obtain them is yours.</li>
            <li>You must provide accurate information when enquiring or booking.</li>
            <li>You must comply with the laws and entry rules of the countries you visit.</li>
          </ul>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">5. Visas &amp; entry rules</h2>
          <p class="mt-3">Visa-free entry rules, visa categories and entry requirements change. While we reverify rules against official sources before advising, we cannot guarantee entry — the final decision rests with immigration authorities. Always confirm current requirements with official DFA / MEA / embassy sources before travel.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">6. Payments</h2>
          <p class="mt-3">Payment terms, schedule and methods for a confirmed booking are communicated in writing before collection. This website does not process card payments directly.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">7. Cancellations &amp; refunds</h2>
          <p class="mt-3">Cancellations and refunds are governed by our <a class="text-butter underline-offset-2 hover:underline" href="<?php echo e(url('refund.php')); ?>">Cancellation &amp; Refund Policy</a> and the terms of the underlying suppliers. Please read both before confirming a booking.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">8. Limitation of liability</h2>
          <p class="mt-3">To the extent permitted by law, our liability for any booking is limited to the planning and facilitation fees we have received. We are not liable for the acts or omissions of third-party suppliers, or for events beyond our reasonable control (including weather, political disruption, pandemic measures, or airline cancellations).</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">9. Website use</h2>
          <p class="mt-3">You agree not to misuse this website — including not attempting to disrupt it, scrape content, or submit malicious forms. Content and branding on this site are owned by <?php echo e(brand()); ?> and may not be reproduced without permission.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">10. Contact</h2>
          <p class="mt-3">Questions about these terms? Email us at <?php echo e($emailAddr); ?>.</p>
        </section>

      </div>
    </div>
  </main>

<?php require ROOT_PATH . '/includes/footer.php'; ?>
