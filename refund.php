<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Cancellation & Refund Policy
 *  P0 legal page (UX-07): required before taking bookings/payments.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'refund.php';
$pageTitle   = 'Cancellation & Refund Policy — ' . brand();
$pageDesc    = 'How cancellations and refunds work for bookings made through ' . brand() . ' on the India–Philippines corridor.';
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
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">Cancellation &amp; <span class="text-gradient-sea italic">Refund</span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base">Last updated: <?php echo e(date('j F Y')); ?>. Please read this before confirming a booking.</p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">
    <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
      <div class="prose-legal space-y-10 text-[15px] leading-relaxed text-foreground/85">

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">1. Overview</h2>
          <p class="mt-3"><?php echo e(brand()); ?> acts as a travel planner and facilitator. Most of the services in your booking — flights, hotels, ground transfers, activities — are supplied by third parties whose own cancellation rules apply. The refund you receive is therefore the amount we recover from those suppliers, minus any non-refundable planning and facilitation fee and applicable charges.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">2. Planning &amp; facilitation fee</h2>
          <p class="mt-3">A planning and facilitation fee is part of every confirmed booking. This covers itinerary design, partner coordination and pre-departure support. This fee is <strong>non-refundable</strong> once work has begun on your booking.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">3. How to cancel</h2>
          <p class="mt-3">To cancel, notify us in writing at <?php echo e($emailAddr); ?> or via the WhatsApp number shared with your booking. The cancellation date is the date we receive your written notice.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">4. Indicative cancellation schedule</h2>
          <p class="mt-3">The schedule below is indicative for the ground package portion. Airline tickets follow the fare rules of the issuing carrier, and hotel/activity cancellation windows follow each supplier's policy.</p>
          <div class="mt-4 overflow-hidden rounded-xl border border-foreground/10">
            <table class="w-full text-left text-[14px]">
              <thead class="bg-foreground/5 text-foreground/70">
                <tr>
                  <th class="px-4 py-3 font-semibold">Days before departure</th>
                  <th class="px-4 py-3 font-semibold">Refund of recoverable amount</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-foreground/10">
                <tr><td class="px-4 py-3">45+ days before</td><td class="px-4 py-3">High recovery — supplier windows mostly open</td></tr>
                <tr><td class="px-4 py-3">30–44 days before</td><td class="px-4 py-3">Partial — some supplier penalties apply</td></tr>
                <tr><td class="px-4 py-3">15–29 days before</td><td class="px-4 py-3">Limited — most supplier windows closing</td></tr>
                <tr><td class="px-4 py-3">Less than 15 days</td><td class="px-4 py-3">Minimal to nil — supplier no-show rules apply</td></tr>
              </tbody>
            </table>
          </div>
          <p class="mt-3">These bands are a guide; the actual refund depends on the specific suppliers and the terms in force at the time of cancellation. We will share supplier-level details when you confirm a booking.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">5. Processing time</h2>
          <p class="mt-3">Refunds are processed within <?php echo e(brand()); ?> within 10–15 working days of receiving the recovered amount from the supplier. The time for the refund to reach your account depends on your bank/payment method.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">6. Force majeure</h2>
          <p class="mt-3">Where a cancellation is caused by events beyond reasonable control (natural disaster, pandemic measures, government travel ban, war, major airline cessation), recovery depends entirely on supplier and insurance terms. We will support claims to suppliers and travel insurance wherever possible, but cannot guarantee a refund.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">7. Travel insurance</h2>
          <p class="mt-3">We strongly recommend comprehensive travel insurance covering cancellation, medical and disruption. Insurance can recover costs that are non-refundable under supplier terms.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">8. Contact</h2>
          <p class="mt-3">Questions about cancellations or a refund? Email us at <?php echo e($emailAddr); ?>.</p>
        </section>

      </div>
    </div>
  </main>

<?php require ROOT_PATH . '/includes/footer.php'; ?>
