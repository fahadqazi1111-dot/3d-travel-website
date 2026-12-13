<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Philippines Visa Guide for Indian Travellers
 *  UX-28 pillar page (800+ words). Linked from the Travel Info Hub.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'guide-visa.php';
$pageTitle   = 'Philippines Visa Guide for Indian Travellers — ' . brand();
$pageDesc    = 'A living guide to Philippines visa rules for Indian passport holders — visa-free entry under DFA MC 2025-003, the e-Visa route, eTravel registration and the documents you actually need. Last verified November 2026.';
require_once ROOT_PATH . '/includes/head.php';

$waBook = wa_link('Hi ' . brand() . '! I am an Indian traveller planning a Philippines trip — please confirm the latest visa rules for my route.');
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
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">Philippines Visa Guide for <span class="text-gradient-sea italic">Indian Travellers</span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base">The complete rulebook — visa-free entry under DFA MC 2025-003, the e-Visa route, eTravel registration and the documents immigration actually asks for at the counter.</p>
        <p class="mt-5 inline-flex items-center gap-2 rounded-full glass-dark px-4 py-2 text-[11.5px] font-semibold text-white">
          <?php echo icon('file-check', 'h-3.5 w-3.5 text-butter'); ?>
          Last verified <?php echo e($verified); ?> · reverified monthly against DFA sources
        </p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">
    <article class="mx-auto max-w-3xl px-4 py-14 sm:px-6 sm:py-16">

      <!-- TOC -->
      <nav aria-label="On-page" class="rv mb-10 rounded-2xl border border-foreground/10 bg-card p-5 text-[13px]">
        <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45">On this page</p>
        <ol class="mt-3 grid gap-1.5 sm:grid-cols-2">
          <li><a href="#visa-free" class="text-lagoon hover:underline">1. Visa-free entry (DFA MC 2025-003)</a></li>
          <li><a href="#evisa" class="text-lagoon hover:underline">2. The e-Visa route</a></li>
          <li><a href="#etravel" class="text-lagoon hover:underline">3. eTravel registration</a></li>
          <li><a href="#documents" class="text-lagoon hover:underline">4. Documents checklist</a></li>
          <li><a href="#faq" class="text-lagoon hover:underline">5. Frequently asked questions</a></li>
        </ol>
      </nav>

      <!-- Body -->
      <div class="grid gap-8 text-[15px] leading-relaxed text-foreground/85">

        <section id="visa-free" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">1</span>Visa-free entry under DFA MC 2025-003</h2>
          <p class="mt-3">Indian passport holders who hold a <strong>valid visa or residence permit</strong> for the United States, the United Kingdom, Canada, Australia, Japan, any Schengen state or Singapore can enter the Philippines visa-free for up to <strong>14 days</strong>, under Philippine Department of Foreign Affairs Memorandum Circular 2025-003. The 14-day window is counted from arrival date and is non-extendable in-country — longer stays must use the e-Visa route.</p>
          <p class="mt-3">The qualifying visa does not have to be a single-entry tourist visa — valid multiple-entry visas and residence permits for the listed countries work too.</p>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-whatsapp/30 bg-mint/25 p-4">
            <?php echo icon('info', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Desk tip.</strong> The DFA may verify validity at the counter, so carry the original (or a clear photocopy) in your cabin baggage, separate from the passport itself.</p>
          </div>
          <p class="mt-3">A few practical notes the official circular does not spell out:</p>
          <ul class="mt-5 grid gap-2.5 sm:grid-cols-2">
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Your passport must be valid for at least 6 months beyond your return date.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">You must hold a confirmed return or onward ticket within 14 days of arrival. Airlines verify this at check-in.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Hotel vouchers or a letter of invitation are required — immigration may ask for proof of accommodation.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">The 14-day visa-free stay cannot be extended from inside the Philippines. If you need 15+ days, apply for the e-Visa before you fly.</span></li>
          </ul>
        </section>

        <section id="evisa" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">2</span>The Philippines e-Visa route</h2>
          <p class="mt-3">Indian travellers who do <strong>not</strong> hold one of the qualifying visas above use the Philippines e-Visa process. The e-Visa is issued by the Philippine Department of Foreign Affairs through its online portal and supports tourism and short business visits.</p>
          <p class="mt-3">Allow at least three weeks of processing time before your departure date. The application requires a scanned passport bio page, a recent photograph, confirmed flight itinerary, hotel bookings and proof of funds. The visa is single or multiple entry depending on category, with stays typically granted up to 30 days.</p>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-whatsapp/30 bg-mint/25 p-4">
            <?php echo icon('info', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Desk tip.</strong> Our desk handles e-Visa paperwork on request — we sequence the application window around your international flight booking so there is no risk of buying a non-refundable ticket before the visa is granted.</p>
          </div>
        </section>

        <section id="etravel" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">3</span>eTravel registration (mandatory, both routes)</h2>
          <p class="mt-3">Regardless of whether you enter visa-free or on an e-Visa, every arriving passenger must register on the Philippine eTravel portal (<a href="https://etravel.gov.ph" target="_blank" rel="noopener noreferrer" class="text-lagoon underline">etravel.gov.ph</a>) within <strong>72 hours before arrival</strong>. The system generates a QR code that you present at immigration — carry a printed copy and a screenshot on your phone.</p>
          <p class="mt-3">eTravel replaces the old paper arrival card. The form is straightforward: personal details, flight information, accommodation address and a health declaration.</p>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-foreground/20 bg-peach/75 p-4">
            <?php echo icon('alert', 'mt-0.5 h-5 w-5 shrink-0 text-terracotta'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Watch out.</strong> Registration is free — beware of unofficial sites that charge for it. The official URL ends in <code>gov.ph</code>.</p>
          </div>
          <div class="mt-5 flex gap-3.5 rounded-2xl border border-whatsapp/30 bg-mint/25 p-4">
            <?php echo icon('info', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?>
            <p class="text-[13.5px] leading-relaxed text-foreground/85"><strong class="text-foreground">Desk tip.</strong> An internet connection is required to complete the form. Hotel Wi-Fi at Manila Ninoy Aquino International Airport (MNL) is patchy at immigration — we recommend completing registration before you land, or activating roaming / airport Wi-Fi immediately on arrival.</p>
          </div>
        </section>

        <section id="documents" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">4</span>Documents checklist (printable)</h2>
          <p class="mt-3">Carry the following in a single document wallet in your cabin baggage, separate from your checked luggage:</p>
          <ul class="mt-5 grid gap-2.5 sm:grid-cols-2">
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Passport valid 6+ months beyond return date, with 2+ blank pages.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Printed eTravel QR (registered ≤72 hours before arrival).</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Confirmed return / onward flight ticket within 14 days (visa-free) or as per e-Visa grant.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Hotel vouchers for every night of the stay, or a letter of invitation.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">For the visa-free route: original + photocopy of the qualifying US / UK / Canada / Australia / Japan / Schengen / Singapore visa.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">For the e-Visa route: printed e-Visa grant notice + reference number.</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Travel insurance certificate covering medical, cancellation and disruption (strongly recommended).</span></li>
            <li class="flex items-start gap-3 rounded-2xl border border-foreground/10 bg-card px-4 py-3.5 shadow-soft"><?php echo icon('check', 'mt-0.5 h-5 w-5 shrink-0 text-lagoon'); ?><span class="text-[13.5px] leading-relaxed text-foreground/85">Proof of funds — international card and PHP cash for islands where cards are not accepted.</span></li>
          </ul>
          <p class="mt-4">
            <a href="<?php echo e(url('assets/downloads/philippines-visa-checklist.pdf')); ?>" download class="inline-flex items-center gap-2 rounded-full bg-butter px-5 py-3 text-[13.5px] font-bold text-ink hover:brightness-110">
              <?php echo icon('file-check', 'h-4 w-4'); ?>
              Download the printable PDF checklist
            </a>
          </p>
        </section>

        <section id="faq" class="scroll-mt-24">
          <h2 class="flex items-center gap-3 font-display text-2xl font-semibold text-ink"><span class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-ink text-[13px] font-bold text-butter">5</span>Frequently asked questions</h2>

          <div class="faq-acc mt-5 w-full" data-acc>
            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>Can I extend my 14-day visa-free stay once I am in the Philippines?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">No. The 14-day visa-free entry is non-extendable in-country under DFA MC 2025-003. If you need a longer stay, apply for the e-Visa before you fly. Overstaying incurs fines and complicates future entries.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>Does a valid US B1/B2 visa qualify me for visa-free entry?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">Yes — a valid US visa (any category, single or multiple entry) qualifies you for the 14-day visa-free entry. The visa must be valid beyond your return date. The DFA may verify this at the immigration counter.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>Is eTravel registration required if I already have an e-Visa?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">Yes. eTravel is a separate health-and-arrival declaration that every passenger must complete, regardless of visa category. Complete it on etravel.gov.ph within 72 hours before your flight lands.</p>
                </div>
              </div>
            </div>

            <div class="acc-item border-b border-foreground/8" data-acc-item>
              <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink hover:text-terracotta" aria-expanded="false" data-acc-trigger>
                <span>Do Filipino nationals need a visa for India?</span>
                <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
              </button>
              <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
                <div class="overflow-hidden">
                  <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground">A free 30-day double-entry e-Tourist visa pilot ran from August 2025 to July 2026 but has closed. Standard Indian e-Visa processing currently applies. We confirm the live rule with official MEA sources before every booking.</p>
                </div>
              </div>
            </div>
          </div>
        </section>

        <section class="rounded-2xl border border-foreground/10 bg-sand/60 p-5 text-[13px] leading-relaxed text-muted-foreground">
          <p><strong class="text-foreground/70">Sources:</strong> Philippine Department of Foreign Affairs (DFA Memorandum Circular 2025-003); Philippine Bureau of Immigration; eTravel portal (<a href="https://etravel.gov.ph" target="_blank" rel="noopener noreferrer" class="text-lagoon underline">etravel.gov.ph</a>); Embassy of the Republic of the Philippines, New Delhi; Indian MEA e-Visa program.</p>
          <p class="mt-2"><em>This guide is general information and is reverified monthly against the official DFA and MEA sources. Always confirm current requirements with the Embassy of the Philippines in New Delhi or your nearest Philippine consulate before booking non-refundable flights.</em></p>
        </section>

        <section class="border-t border-foreground/10 pt-8">
          <div class="flex flex-wrap gap-3">
            <a href="<?php echo e($waBook); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-whatsapp px-6 py-3 text-[14px] font-bold text-whatsapp-foreground hover:brightness-110">
              <?php echo icon('message-circle', 'h-4 w-4'); ?>
              Confirm my visa route on WhatsApp
            </a>
            <a href="<?php echo e(url('tours.php')); ?>" class="inline-flex items-center gap-2 rounded-full bg-ink px-6 py-3 text-[14px] font-bold text-white hover:bg-terracotta">
              <?php echo icon('calendar-range', 'h-4 w-4'); ?>
              See Philippines itineraries
            </a>
          </div>
        </section>

      </div>
    </article>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
