<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — News (corridor bulletin)
 *  DB-driven policy / connectivity cards, same markup as home.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'news.php';
$pageTitle   = t('p_news.doc_title', 'News') . ' — ' . brand();
$pageDesc    = 'The corridor bulletin — visa rules, flight connectivity and policy updates for the India ⇄ Philippines corridor, reverified against official sources.';
require_once ROOT_PATH . '/includes/head.php';

try {
    $bulletin = qall('SELECT * FROM bulletin WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    apply_content_translations($bulletin, 'news'); // FULL SITE translation (hi/tl)
} catch (Throwable $ex) {
    $bulletin = [];
}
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
      <div class="mt-10 flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div class="max-w-3xl">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter"><?php echo t('sec3.eyebrow', 'Corridor bulletin'); ?></p>
          <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo t('sec3.title', 'The new rules,'); ?> <span class="text-gradient-sea italic"><?php echo t('sec3.title_em', 'verified.'); ?></span></h1>
          <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('sec3.sub', '2025 changed this corridor — mutual visa waivers and the first-ever non-stop flight. Most travelers have not caught up. We track the official sources so you do not have to.'); ?></p>
        </div>
        <div class="shrink-0">
          <p class="inline-flex items-center gap-2 rounded-full glass-dark px-4 py-2 text-[11.5px] font-semibold text-white">
            <?php echo icon('file-check', 'h-3.5 w-3.5 text-butter'); ?>
            <?php echo t('sec3.verified_badge', 'Re-verified against official sources'); ?> &middot; <?php echo e(setting('bulletin_verified', 'November 2026')); ?>
          </p>
        </div>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">

    <!-- connectivity snapshot strip -->
    <section aria-label="Corridor snapshot" class="relative overflow-clip border-b border-foreground/8 bg-card/40">
      <div class="mx-auto grid max-w-7xl grid-cols-2 divide-x divide-foreground/8 px-4 sm:px-6 lg:grid-cols-3">
        <?php
        $nStats = [
            ['icon' => 'badge',          'big' => t('cta.days14', '14 days'),  'label' => t('news.stat1', 'Visa-free PH entry for Indian passports — DFA MC 2025-003')],
            ['icon' => 'plane',          'big' => t('cta.nonstop', 'Non-stop'), 'label' => t('news.stat2', 'Delhi → Manila direct since Oct 2025 (Air India)')],
            ['icon' => 'file-check',     'big' => t('news.monthly', 'Monthly'),  'label' => t('news.stat3', 'Every fact rechecked against official DFA / MEA sources')],
        ];
        foreach ($nStats as $st): ?>
        <div class="flex flex-col items-start gap-2 px-5 py-7">
          <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-sea text-lagoon"><?php echo icon($st['icon'], 'h-4 w-4'); ?></span>
          <p class="font-display text-2xl font-semibold text-ink"><?php echo e($st['big']); ?></p>
          <p class="text-[11.5px] leading-relaxed text-muted-foreground"><?php echo e($st['label']); ?></p>
        </div>
        <?php endforeach; ?>
      </div>
    </section>

    <section id="bulletin" class="relative scroll-mt-24 overflow-clip">
      <div aria-hidden class="absolute inset-x-0 top-0 h-full bg-gradient-to-b from-mint/25 via-background to-background"></div>
      <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:py-28">

        <?php if (!$bulletin): ?>
        <!-- friendly empty state -->
        <div class="flex flex-col items-center gap-4 rounded-[1.75rem] border border-dashed border-foreground/15 bg-card/60 px-6 py-14 text-center">
          <span class="flex h-12 w-12 items-center justify-center rounded-2xl bg-sea text-lagoon"><?php echo icon('file-check', 'h-5 w-5'); ?></span>
          <h2 class="font-display text-xl font-semibold text-ink"><?php echo t('news.empty_title', 'Bulletin is on the wire desk'); ?></h2>
          <p class="max-w-md text-[13.5px] leading-relaxed text-muted-foreground"><?php echo t('news.empty_text', 'Policy updates are being reverified against the official DFA and MEA sources right now. Message us on WhatsApp and we will confirm the live rules for your route.'); ?></p>
          <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" class="mt-2 inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13.5px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
            <?php echo icon('message-circle', 'h-4 w-4'); ?>
            <?php echo t('tours.ask_wa', 'Ask on WhatsApp'); ?>
          </a>
        </div>
        <?php else: ?>

        <div class="stagger grid gap-5 md:grid-cols-3">
          <?php foreach ($bulletin as $u): ?>
          <div class="rv-item">
            <article class="group flex h-full flex-col rounded-[1.75rem] border border-foreground/8 bg-card p-6 shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift sm:p-7">
              <div class="flex items-center justify-between gap-3">
                <p class="text-[10.5px] font-bold uppercase tracking-[0.18em] text-foreground/50"><?php echo e($u['kicker']); ?></p>
                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[10.5px] font-bold uppercase tracking-[0.08em] <?php echo $u['status_tone'] === 'live' ? 'bg-whatsapp/12 text-whatsapp' : 'bg-butter/25 text-foreground/70'; ?>">
                  <span aria-hidden class="h-1.5 w-1.5 rounded-full <?php echo $u['status_tone'] === 'live' ? 'pulse-ring bg-whatsapp' : 'bg-foreground/50'; ?>"></span>
                  <?php echo e($u['status_label'] ?? ''); ?>
                </span>
              </div>

              <h3 class="mt-4 font-display text-[1.35rem] font-semibold leading-snug text-ink"><?php echo e($u['title']); ?></h3>

              <ul class="mt-4 flex flex-col gap-2.5">
                <?php foreach (lines_of($u['facts']) as $fact): ?>
                <li class="flex items-start gap-2.5 text-[13.5px] leading-relaxed text-foreground/75">
                  <?php echo icon('badge', 'mt-0.5 h-4 w-4 shrink-0 text-lagoon'); ?>
                  <?php echo e($fact); ?>
                </li>
                <?php endforeach; ?>
              </ul>

              <div class="mt-auto pt-6">
                <div class="flex items-center gap-2 rounded-xl bg-sand/70 px-3.5 py-2.5">
                  <?php echo icon('info', 'h-3.5 w-3.5 shrink-0 text-foreground/45'); ?>
                  <p class="text-[11.5px] leading-snug text-foreground/55"><?php echo t('bulletin.source', 'Source:'); ?> <?php echo e($u['source']); ?> &middot; <?php echo t('bulletin.verified', 'verified'); ?> <?php echo e($u['verified']); ?></p>
                </div>
                <a href="<?php echo e(go('travel-info')); ?>" class="mt-4 inline-flex items-center gap-1.5 text-[13px] font-semibold text-terracotta transition-colors hover:text-terracotta/80">
                  <?php echo t('bulletin.hub_link', 'Travel info hub'); ?>
                  <?php echo icon('arrow-right', 'h-3.5 w-3.5 transition-transform duration-300 group-hover:translate-x-1'); ?>
                </a>
              </div>
            </article>
          </div>
          <?php endforeach; ?>
        </div>
        <?php endif; ?>
      </div>
    </section>

    <!-- CTA band (shared premium) -->
    <?php
    $ctaEyebrow = t('news.cta_eyebrow', 'Rules change, we recheck');
    $ctaTitle   = t('news.cta_title_p1', 'We confirm the') . ' <span class="text-gradient-sun italic">' . t('news.cta_title_em', 'live rules') . '</span> ' . t('news.cta_title_p2', 'for your dates.');
    $ctaText    = t('news.cta_text', 'Visa waivers, eTravel windows and flight schedules get updated without warning. Message the desk and we will verify your exact route against the official sources — free, before you book anything.');
    $ctaSecondary = [
        'label'   => t('bulletin.hub_link', 'Travel info hub'),
        'href'    => url('services.php'),
        'icon'    => 'book-user',
        'external'=> false,
    ];
    $ctaNote = t('news.cta_note', 'Every answer backed by DFA / MEA sources — verified') . ' ' . setting('bulletin_verified', 'November 2026') . '.';
    require ROOT_PATH . '/includes/cta.php';
    ?>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
