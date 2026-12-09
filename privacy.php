<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Privacy Policy
 *  P0 legal page (UX-07): required before collecting personal data.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'privacy.php';
$pageTitle   = 'Privacy Policy — ' . brand();
$pageDesc    = 'How ' . brand() . ' collects, uses and protects your personal data when you enquire about or book travel on the India–Philippines corridor.';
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
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">Privacy <span class="text-gradient-sea italic">Policy</span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base">Last updated: <?php echo e(date('j F Y')); ?>. This policy explains what data we collect, why, and the rights you have over it.</p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">
    <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
      <div class="prose-legal space-y-10 text-[15px] leading-relaxed text-foreground/85">

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">1. Who we are</h2>
          <p class="mt-3"><?php echo e(brand()); ?> ("we", "us") is a travel specialist operating on the India–Philippines corridor. We provide itinerary planning, booking assistance and travel information. You can contact us at <?php echo e($emailAddr); ?>.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">2. Data we collect</h2>
          <p class="mt-3">When you submit an enquiry, booking request or contact us, we collect:</p>
          <ul class="mt-3 list-disc space-y-1 pl-5">
            <li>Name, email address and phone number.</li>
            <li>Travel preferences you share — origin city, destination, travel month, number of travellers, trip type and any message.</li>
            <li>Communications you send us via WhatsApp, email or our forms.</li>
          </ul>
          <p class="mt-3">We do <strong>not</strong> process payments on this website, and we do not request sensitive data such as passport numbers or card details through these forms. Such details, when needed for a booking, are collected securely by our partners.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">3. How we use your data</h2>
          <ul class="mt-3 list-disc space-y-1 pl-5">
            <li>To respond to your enquiry and prepare an itinerary or quote.</li>
            <li>To fulfil a booking you confirm and coordinate with our ticketing and ground partners.</li>
            <li>To send you relevant travel information you have asked for.</li>
          </ul>
          <p class="mt-3">We do not sell your data to third parties. We only share the minimum information required with verified suppliers (airlines, hotels, ground operators) to deliver the services you have booked.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">4. Legal basis</h2>
          <p class="mt-3">We process your personal data on the basis of your consent (you submitted the enquiry) and to take steps to enter into a booking agreement with you at your request.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">5. Retention</h2>
          <p class="mt-3">We keep enquiry data for as long as is reasonably needed to respond and follow up, and booking data for the duration of the booking plus the period required by applicable tax and consumer-protection law.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">6. Your rights</h2>
          <p class="mt-3">You have the right to access the data we hold about you, request correction or deletion, and withdraw consent at any time. To exercise any of these rights, email us at <?php echo e($emailAddr); ?>.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">7. Security</h2>
          <p class="mt-3">We take reasonable technical and organisational measures to protect your data. However, no method of transmission over the internet is fully secure, and we cannot guarantee absolute security.</p>
        </section>

        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">8. Changes to this policy</h2>
          <p class="mt-3">We may update this policy from time to time. The "last updated" date above reflects the most recent revision.</p>
        </section>

      </div>
    </div>
  </main>

<?php require ROOT_PATH . '/includes/footer.php'; ?>
