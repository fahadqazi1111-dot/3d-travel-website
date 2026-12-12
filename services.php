<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Services
 *  Credentials deck + Travel Info Hub (DB) + Corporate & MICE.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'services.php';
$pageTitle   = t('p_services.doc_title', 'Services') . ' — ' . brand();
$pageDesc    = 'Flight and hotel booking, custom packages, visa guidance, day-by-day ops planning and corporate MICE — the specialist desk for the India ⇄ Philippines corridor.';
require_once ROOT_PATH . '/includes/head.php';

try {
    $services = qall('SELECT * FROM services WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    apply_content_translations($services, 'svc'); // FULL SITE translation (hi/tl)
} catch (Throwable $ex) {
    $services = [];
}

$creds       = trust_credentials();
$miceCaps    = mice_capabilities();
$credIconMap = ['badge' => 'badge', 'shield' => 'shield', 'rupee' => 'rupee', 'utensils' => 'utensils', 'chat' => 'message-circle'];
$svcIconMap  = ['passport' => 'book-user', 'plane' => 'plane', 'wallet' => 'wallet', 'calendar' => 'calendar-days'];
$emailAddr   = setting('contact_email', 'hello@archipelagoandco.com');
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
      <div class="mt-10 max-w-3xl">
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter"><?php echo t('p_services.eyebrow', 'Services — what we handle'); ?></p>
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo t('p_services.title', 'Flights to follow-through,'); ?> <span class="text-gradient-sea italic"><?php echo t('p_services.title_em', 'handled.'); ?></span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('p_services.sub', 'Flight and hotel booking, custom packages, visa guidance, day-by-day ops planning and corporate MICE — the specialist desk for the India ⇄ Philippines corridor.'); ?></p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">

    <!-- credentials deck (boarding-pass cards + footnote) -->
    <section aria-label="Credentials and guarantees" class="relative overflow-clip py-14 sm:py-16">
      <div aria-hidden class="aurora-light pointer-events-none absolute inset-0"></div>

      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="stagger grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
          <?php foreach ($creds as $cred): ?>
          <div class="rv-item h-full">
            <?php if (!empty($cred['wa'])): ?>
            <a href="<?php echo e(wa_link('Hi ' . brand() . '! I\'m planning a trip — quick question.')); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp — we reply 24/7 while you travel" class="group relative flex h-full items-stretch overflow-hidden rounded-[1.35rem] border border-whatsapp/60 bg-whatsapp shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift active:scale-[0.99]">
            <?php else: ?>
            <div class="flex h-full items-stretch overflow-hidden rounded-[1.35rem] border border-foreground/8 bg-card shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift">
            <?php endif; ?>
              <span class="flex w-[72px] shrink-0 items-center justify-center sm:w-[78px] <?php echo e($cred['stub']); ?>">
                <?php echo icon($credIconMap[$cred['icon']] ?? 'badge', 'h-[26px] w-[26px] sm:h-7 sm:w-7 ' . $cred['glyph']); ?>
              </span>
              <div aria-hidden class="relative w-px shrink-0">
                <span class="absolute bottom-2 left-0 top-2 border-l border-dashed border-foreground/20"></span>
                <span class="absolute -top-[5px] left-1/2 h-[10px] w-[14px] -translate-x-1/2 rounded-b-full bg-background"></span>
                <span class="absolute -bottom-[5px] left-1/2 h-[10px] w-[14px] -translate-x-1/2 rounded-t-full bg-background"></span>
              </div>
              <span class="flex min-w-0 flex-1 flex-col justify-center gap-1 p-4 pr-3.5">
                <span class="text-[9.5px] font-bold uppercase tracking-[0.16em] <?php echo !empty($cred['wa']) ? 'text-whatsapp-foreground/80' : 'text-foreground/45'; ?>"><?php echo e($cred['chip']); ?></span>
                <span class="text-[14.5px] font-bold leading-snug tracking-tight <?php echo !empty($cred['wa']) ? 'text-white' : 'text-ink'; ?>"><?php echo e($cred['title']); ?></span>
                <span class="text-[11.5px] leading-relaxed <?php echo !empty($cred['wa']) ? 'text-whatsapp-foreground/90' : 'text-muted-foreground'; ?>"><?php echo e($cred['caption']); ?></span>
              </span>
            <?php if (!empty($cred['wa'])): ?>
              <span aria-hidden class="absolute right-3.5 top-3.5 text-whatsapp-foreground/0 transition-all duration-300 group-hover:text-whatsapp-foreground"><?php echo icon('arrow-up-right', 'h-4 w-4'); ?></span>
            </a>
            <?php else: ?>
            </div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="rv rv-d2 mt-6">
          <p class="flex flex-wrap items-center gap-x-2 gap-y-1 text-[12px] text-muted-foreground">
            <?php echo icon('stamp', 'h-3.5 w-3.5 text-terracotta/70'); ?>
            <?php echo t('sec1.stamp_a', 'Accreditation numbers, sample sheets and references —'); ?>
            <a href="<?php echo e(wa_link('Hi! Please share your accreditation details and a sample booking sheet.')); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-0.5 font-semibold text-whatsapp underline decoration-whatsapp/40 underline-offset-4 transition-colors hover:decoration-whatsapp">
              <?php echo t('sec1.stamp_link', 'ask on WhatsApp'); ?>
              <?php echo icon('arrow-up-right', 'h-3 w-3'); ?>
            </a>
            <?php echo t('sec1.stamp_b', '— we share everything before you pay a rupee.'); ?>
          </p>
        </div>
      </div>
    </section>

    <!-- travel info hub (living pillar guides) -->
    <section id="travel-info" class="relative scroll-mt-24 overflow-clip py-20 sm:py-24 lg:py-28">
      <div aria-hidden class="absolute inset-0 bg-gradient-to-b from-sand/50 via-background to-background"></div>

      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="max-w-2xl">
          <div class="rv">
            <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
              <span aria-hidden class="h-px w-8 bg-foreground/25"></span>
              <?php echo t('sec7.eyebrow', 'Travel Info Hub'); ?>
            </p>
          </div>
          <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-foreground">
            <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('sec7.title', 'Know before'); ?> <span class="text-gradient-sea italic"><?php echo t('sec7.title_em', 'you go.'); ?></span></span></span>
          </h2>
          <div class="rv rv-d2">
            <p class="mt-4 text-[15px] leading-relaxed text-muted-foreground sm:text-base"><?php echo t('sec7.sub', 'Living pillar guides, not forgotten blog posts — visa rules, flight sequencing, honest costs and seasonality, reverified monthly against official DFA and MEA sources.'); ?></p>
          </div>
        </div>

        <?php if (!$services): ?>
        <div class="mt-12 flex flex-col items-center gap-4 rounded-[1.75rem] border border-dashed border-foreground/15 bg-card/60 px-6 py-14 text-center">
          <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sea text-lagoon"><?php echo icon('book-user', 'h-5 w-5'); ?></span>
          <h3 class="font-display text-xl font-semibold text-ink"><?php echo t('svc.empty_title', 'Guides are being reverified'); ?></h3>
          <p class="max-w-md text-[13.5px] leading-relaxed text-muted-foreground"><?php echo t('svc.empty_text', 'The pillar guides are offline for their monthly recheck. Ask us on WhatsApp — we will send the current rules for your route directly.'); ?></p>
          <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13.5px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
            <?php echo icon('message-circle', 'h-4 w-4'); ?>
            <?php echo t('tours.ask_wa', 'Ask on WhatsApp'); ?>
          </a>
        </div>
        <?php else: ?>
        <div class="stagger mt-12 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
          <?php
          /* UX-28: link each Travel Info Hub card to its long-form pillar guide. */
          $guideMap = [
              'passport' => 'guide-visa.php',
              'plane'    => 'guide-flights.php',
              'wallet'   => 'guide-costs.php',
              'calendar' => 'guide-best-time.php',
          ];
          foreach ($services as $c): ?>
          <div class="rv-item h-full">
            <article class="flex h-full flex-col rounded-[1.75rem] border border-foreground/8 bg-card p-6 shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift">
              <div class="flex h-11 w-11 items-center justify-center rounded-2xl bg-sea text-lagoon">
                <?php echo icon($svcIconMap[$c['icon']] ?? 'book-user', 'h-5 w-5'); ?>
              </div>
              <h3 class="mt-4 font-display text-[1.15rem] font-semibold text-ink"><?php echo e($c['title']); ?></h3>
              <p class="mt-2 text-[13px] leading-relaxed text-muted-foreground"><?php echo e($c['body']); ?></p>
              <ul class="mt-4 flex flex-col gap-2">
                <?php foreach (lines_of($c['points']) as $point): ?>
                <li class="flex items-start gap-2 text-[12.5px] leading-relaxed text-foreground/70">
                  <?php echo icon('check', 'mt-0.5 h-3.5 w-3.5 shrink-0 text-lagoon'); ?>
                  <?php echo e($point); ?>
                </li>
                <?php endforeach; ?>
              </ul>
              <div class="mt-auto pt-5 flex flex-col gap-2">
                <?php if (isset($guideMap[$c['icon']])): ?>
                <a href="<?php echo e(url($guideMap[$c['icon']])); ?>" class="inline-flex min-h-11 items-center gap-1.5 rounded-full bg-ink px-4 text-[13px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
                  <?php echo icon('book-user', 'h-3.5 w-3.5'); ?>
                  Read the full guide
                  <?php echo icon('arrow-right', 'h-3.5 w-3.5'); ?>
                </a>
                <?php endif; ?>
                <a href="<?php echo e(wa_link('Hi! I have a question about: ' . $c['title'] . '.')); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-11 items-center gap-1.5 text-[13px] font-semibold text-terracotta transition-colors hover:text-terracotta/80 active:scale-[0.98]">
                  <?php echo t('tours.ask_wa', 'Ask on WhatsApp'); ?>
                  <?php echo icon('arrow-up-right', 'h-3.5 w-3.5'); ?>
                </a>
              </div>
            </article>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <?php /* scene seam */ ?>
    <div aria-hidden class="relative z-[1] h-20 w-full bg-gradient-to-b from-background to-deep sm:h-24"></div>

    <!-- corporate & MICE (dark B2B) -->
    <section id="corporate" class="relative scroll-mt-24 overflow-clip bg-deep py-20 text-deep-foreground sm:py-24 lg:py-28">
      <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
      <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>

      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
          <div class="max-w-2xl">
            <div class="rv">
              <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">
                <span aria-hidden class="h-px w-8 bg-white/25"></span>
                <?php echo t('sec9.eyebrow', 'Corporate & MICE'); ?>
              </p>
            </div>
            <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">
              <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('sec9.title', 'Offsites and incentives,'); ?> <span class="text-gradient-sun italic"><?php echo t('sec9.title_em', 'handled.'); ?></span></span></span>
            </h2>
            <div class="rv rv-d2">
              <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('sec9.sub', 'A separate B2B funnel for Indian IT/ITES/BPO companies with Manila–Clark operations — and Philippine companies with reciprocal Indian ties. Different CTA, different desk, same corridor expertise.'); ?></p>
            </div>
          </div>
        </div>

        <div class="mt-12 grid gap-6 lg:grid-cols-[1.1fr_0.9fr] lg:gap-10">
          <div class="stagger flex flex-col gap-3">
            <?php foreach ($miceCaps as $cap): ?>
            <div class="rv-item">
              <div class="flex items-start gap-3.5 rounded-2xl border border-white/10 bg-white/[0.05] px-5 py-4 text-[14px] leading-relaxed text-white/85">
                <span class="mt-0.5 flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-butter/20 text-butter"><?php echo icon('check', 'h-3.5 w-3.5'); ?></span>
                <?php echo e($cap); ?>
              </div>
            </div>
            <?php endforeach; ?>
          </div>

          <div class="rv rv-d2 h-full">
            <div class="glass-dark flex h-full flex-col rounded-[1.75rem] p-6 shadow-deep sm:p-8">
              <h3 class="font-display text-xl font-semibold text-white"><?php echo t('sec9.card_title', 'A named account manager, from RFP to touchdown.'); ?></h3>
              <p class="mt-2 text-[13.5px] leading-relaxed text-white/65"><?php echo t('sec9.card_sub', 'Agreed response SLAs, group eTravel and visa documentation handling, and invoicing in INR or PHP.'); ?></p>
              <p class="mt-4 text-[11px] font-bold uppercase tracking-[0.18em] text-butter/80">Manila &middot; Clark &middot; Cebu &middot; Boracay</p>

              <div class="mt-auto pt-6">
                <a href="<?php echo e(wa_link('Hi! We need corporate/MICE travel support (Manila–Clark operations). Can you send a proposal?')); ?>" target="_blank" rel="noopener noreferrer" class="flex min-h-[52px] w-full items-center justify-center gap-2.5 rounded-2xl bg-whatsapp text-[15px] font-semibold text-whatsapp-foreground shadow-lift transition-all duration-300 hover:-translate-y-0.5 active:scale-[0.98]">
                  <?php echo icon('message-circle', 'h-5 w-5'); ?>
                  <?php echo t('sec9.cta_wa', 'Request a corporate proposal'); ?>
                </a>
                <a href="mailto:<?php echo e($emailAddr); ?>?subject=Corporate%20MICE%20RFP" class="mt-3 flex min-h-12 w-full items-center justify-center gap-2 rounded-2xl border border-white/20 bg-white/[0.06] text-[14px] font-semibold text-white transition-colors hover:bg-white/[0.12] active:scale-[0.98]">
                  <?php echo t('sec9.cta_email', 'Email an RFP instead'); ?>
                </a>
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- closing CTA (shared premium band) -->
    <?php
    $ctaEyebrow = t('svc.cta_eyebrow', 'One desk, every leg');
    $ctaTitle   = t('svc.cta_title', 'From first question to') . ' <span class="text-gradient-sun italic">' . t('svc.cta_title_em', 'final boarding call.') . '</span>';
    $ctaText    = t('svc.cta_text', 'Booking, visas, day-by-day planning, on-trip support — the same desk that writes the ops sheets answers the phone at 2 AM. Tell us what you are planning and we will show you how it runs.');
    $ctaSecondary = [
        'label'   => t('dest.cta_tours', 'Browse the itineraries'),
        'href'    => url('tours.php'),
        'icon'    => 'calendar-range',
        'external'=> false,
    ];
    $ctaNote = t('svc.cta_note', 'Replies inside working hours — and a 24/7 ground line once you are travelling.');
    require ROOT_PATH . '/includes/cta.php';
    ?>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
