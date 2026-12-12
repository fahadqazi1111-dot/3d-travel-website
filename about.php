<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — About / Team page (UX-08)
 *  Admin-editable via Site Settings → Business & Legal Info.
 * ============================================================
 */
if (!defined('ROOT_PATH')) { require_once __DIR__ . '/config.php'; }
require_once ROOT_PATH . '/includes/functions.php';
require_once ROOT_PATH . '/includes/verification-log.php';

$navMode     = 'pages';
$currentPage = 'about.php';
$pageTitle   = 'About — ' . brand();
$pageDesc    = 'Who runs ' . brand() . ' — the travel desk behind the India⇄Philippines corridor.';
require_once ROOT_PATH . '/includes/head.php';

$aboutStory   = setting('about_story', '');
$f1Name       = setting('founder_1_name', '');
$f1Role       = setting('founder_1_role', '');
$f1Bio        = setting('founder_1_bio', '');
$f2Name       = setting('founder_2_name', '');
$f2Role       = setting('founder_2_role', '');
$f2Bio        = setting('founder_2_bio', '');
$regEntity    = setting('registered_entity', '');
$gstin        = setting('gstin', '');
$addrIn       = setting('office_address_in', '');
$addrPh       = setting('office_address_ph', '');
$iata         = setting('accreditation_iata', '');
$dot          = setting('accreditation_dot', '');
$waBook       = wa_link('Hi ' . brand() . '! I want to plan a trip on the India ⇄ Philippines corridor.');
?>
<div class="page-shell flex min-h-screen flex-col overflow-x-clip pb-[calc(72px+env(safe-area-inset-bottom))] md:pb-0">

  <div class="relative overflow-clip bg-deep pb-16 pt-32 text-deep-foreground sm:pb-20 sm:pt-36">
    <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
    <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
      <div class="travora header-scope"><?php require ROOT_PATH . '/includes/hero-header.php'; ?></div>
      <div class="mt-10 max-w-3xl">
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">About us</p>
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">The desk behind <span class="text-gradient-sea italic">the corridor</span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base">Who runs <?php echo e(brand()); ?> and why we only do the India⇄Philippines route.</p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">
    <div class="mx-auto max-w-3xl px-4 py-14 sm:px-6">
      <div class="space-y-12 text-[15px] leading-relaxed text-foreground/85">

        <!-- Our Story -->
        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">Our story</h2>
          <?php if ($aboutStory): ?>
            <div class="mt-4 whitespace-pre-line text-muted-foreground"><?php echo e($aboutStory); ?></div>
          <?php else: ?>
            <p class="mt-4 text-muted-foreground"><?php echo e(brand()); ?> is a new specialist travel brand focused exclusively on the India⇄Philippines corridor. We believe one route done deeply is better than a hundred done shallowly — so we only plan trips between these two island worlds.</p>
            <p class="mt-3 text-muted-foreground">Our team has spent years travelling, living and building connections on both sides of the corridor. We handle the details that generalist platforms miss: visa-free entry rules, non-stop flight sequencing, veg/Jain meal flags written into ops sheets, and weather buffers built into island transfers.</p>
            <p class="mt-3 text-muted-foreground text-[13px]"><em>This is placeholder text — the admin can replace it via Site Settings → Business & Legal Info → About Page Brand Story.</em></p>
          <?php endif; ?>
        </section>

        <!-- Founders -->
        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">The team</h2>
          <div class="mt-6 grid gap-6 sm:grid-cols-2">
            <?php for ($i = 1; $i <= 2; $i++):
              $fName = $i === 1 ? $f1Name : $f2Name;
              $fRole = $i === 1 ? $f1Role : $f2Role;
              $fBio  = $i === 1 ? $f1Bio : $f2Bio;
              if (!$fName && !$fRole && !$fBio) continue;
              $initials = '';
              if ($fName) { $parts = explode(' ', $fName); $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : '')); }
            ?>
            <div class="rounded-2xl border border-foreground/10 bg-card p-6 shadow-soft">
              <div class="flex items-center gap-4">
                <div class="flex h-14 w-14 shrink-0 items-center justify-center rounded-full bg-ink text-lg font-bold text-butter"><?php echo e($initials ?: '?'); ?></div>
                <div>
                  <p class="font-display text-[17px] font-semibold text-foreground"><?php echo e($fName ?: 'Founder Name'); ?></p>
                  <p class="text-[13px] text-muted-foreground"><?php echo e($fRole ?: 'Role'); ?></p>
                </div>
              </div>
              <?php if ($fBio): ?>
                <p class="mt-4 text-[14px] leading-relaxed text-muted-foreground"><?php echo e($fBio); ?></p>
              <?php else: ?>
                <p class="mt-4 text-[13px] italic text-muted-foreground/60">Bio placeholder — admin can fill via Site Settings.</p>
              <?php endif; ?>
            </div>
            <?php endfor; ?>
            <?php if (!$f1Name && !$f2Name): ?>
              <div class="col-span-full rounded-2xl border border-dashed border-foreground/15 p-8 text-center">
                <p class="text-[14px] text-muted-foreground">Founder profiles will appear here once added.</p>
                <p class="mt-1 text-[12px] text-muted-foreground/60">Admin → Site Settings → Business & Legal Info → Founder fields.</p>
              </div>
            <?php endif; ?>
          </div>
        </section>

        <!-- Registered Details -->
        <section>
          <h2 class="font-display text-xl font-semibold text-foreground">Registered details</h2>
          <div class="mt-4 grid gap-4 sm:grid-cols-2">
            <?php if ($regEntity): ?>
              <div class="rounded-xl border border-foreground/10 bg-background/50 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wide text-muted-foreground">Entity</p>
                <p class="mt-1 text-[14px] font-semibold"><?php echo e($regEntity); ?></p>
              </div>
            <?php endif; ?>
            <?php if ($gstin): ?>
              <div class="rounded-xl border border-foreground/10 bg-background/50 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wide text-muted-foreground">GSTIN / CIN</p>
                <p class="mt-1 text-[14px] font-semibold"><?php echo e($gstin); ?></p>
              </div>
            <?php endif; ?>
            <?php if ($addrIn): ?>
              <div class="rounded-xl border border-foreground/10 bg-background/50 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wide text-muted-foreground">India Office</p>
                <p class="mt-1 text-[14px] whitespace-pre-line"><?php echo e($addrIn); ?></p>
              </div>
            <?php endif; ?>
            <?php if ($addrPh): ?>
              <div class="rounded-xl border border-foreground/10 bg-background/50 p-4">
                <p class="text-[11px] font-bold uppercase tracking-wide text-muted-foreground">Manila Office</p>
                <p class="mt-1 text-[14px] whitespace-pre-line"><?php echo e($addrPh); ?></p>
              </div>
            <?php endif; ?>
          </div>
          <?php if ($iata || $dot): ?>
            <div class="mt-4 rounded-xl border border-foreground/10 bg-background/50 p-4">
              <p class="text-[11px] font-bold uppercase tracking-wide text-muted-foreground">Accreditations</p>
              <p class="mt-1 text-[14px]"><?php if ($iata) echo 'IATA #' . e($iata); if ($iata && $dot) echo ' · '; if ($dot) echo 'DOT #' . e($dot); ?></p>
            </div>
          <?php else: ?>
            <p class="mt-4 text-[13px] text-muted-foreground/70">IATA and DOT accreditation details will be published here once granted. We do not display accreditation claims without verifiable numbers.</p>
          <?php endif; ?>
          <?php if (!$regEntity && !$gstin && !$addrIn && !$addrPh): ?>
            <p class="mt-3 text-[13px] italic text-muted-foreground/60">Company registration details, addresses and tax IDs will appear here once the admin fills them via Site Settings → Business & Legal Info.</p>
          <?php endif; ?>

          <!-- UX-24: downloadable placeholder PDFs -->
          <div class="mt-6 rounded-xl border border-foreground/10 bg-background/50 p-4">
            <p class="text-[11px] font-bold uppercase tracking-wide text-muted-foreground">Sample documents</p>
            <div class="mt-3 flex flex-wrap gap-2">
              <a href="<?php echo e(url('assets/downloads/sample-ops-sheet.pdf')); ?>" download class="inline-flex items-center gap-1.5 rounded-full border border-foreground/15 bg-card px-3.5 py-2 text-[12.5px] font-semibold text-ink hover:border-foreground/30">
                <?php echo icon('file-check', 'h-4 w-4 text-lagoon'); ?>
                Sample ops sheet (PDF)
              </a>
              <a href="<?php echo e(url('assets/downloads/philippines-visa-checklist.pdf')); ?>" download class="inline-flex items-center gap-1.5 rounded-full border border-foreground/15 bg-card px-3.5 py-2 text-[12.5px] font-semibold text-ink hover:border-foreground/30">
                <?php echo icon('passport', 'h-4 w-4 text-lagoon'); ?>
                Philippines visa checklist (PDF)
              </a>
            </div>
            <p class="mt-2 text-[11px] leading-snug text-muted-foreground/70">Both are anonymised / placeholder documents — the real sheets are shared with confirmed clients.</p>
          </div>
        </section>

        <?php /* ============================================================
               UX-35: Verification log — "Last verified" table
        ============================================================ */ ?>
        <section id="verification-log">
          <h2 class="font-display text-xl font-semibold text-foreground">Last verified — facts on this site</h2>
          <p class="mt-3 text-[13.5px] leading-relaxed text-muted-foreground">Every fact on this site that we check against an official source — visa rules, flight schedules, festival dates, typhoon handling, payment methods — with the date we last reverified it. Reviewed monthly by the desk.</p>
          <div class="mt-5"><?php echo verification_log_render_table(); ?></div>
          <p class="mt-3 text-[11.5px] leading-relaxed text-muted-foreground/70">Source code for this table lives in <code>includes/verification-log.php</code>. Want a fact checked that isn't listed? <a href="<?php echo e($waBook); ?>" target="_blank" rel="noopener noreferrer" class="text-lagoon underline hover:text-lagoon/80">Ask on WhatsApp</a> — we will verify it and add it here.</p>
        </section>

        <!-- CTA -->
        <section class="border-t border-foreground/10 pt-8">
          <div class="flex flex-wrap gap-3">
            <a href="<?php echo e(url('tours.php')); ?>" class="inline-flex items-center gap-2 rounded-full bg-butter px-6 py-3 text-[14px] font-bold text-ink hover:brightness-110">Explore tours</a>
            <a href="<?php echo e($waBook); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-whatsapp px-6 py-3 text-[14px] font-bold text-whatsapp-foreground hover:brightness-110">Chat on WhatsApp</a>
          </div>
        </section>

      </div>
    </div>
  </main>

<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
