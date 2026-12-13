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
$hasFounders  = ($f1Name || $f1Role || $f1Bio || $f2Name || $f2Role || $f2Bio);
$hasRegistry  = ($regEntity || $gstin || $addrIn || $addrPh || $iata || $dot);
?>
<div class="page-shell flex min-h-screen flex-col overflow-x-clip pb-[calc(72px+env(safe-area-inset-bottom))] md:pb-0">

  <!-- ============ HERO BAND ============ -->
  <div class="relative overflow-clip bg-deep pb-16 pt-32 text-deep-foreground sm:pb-20 sm:pt-36">
    <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
    <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
      <div class="travora header-scope"><?php require ROOT_PATH . '/includes/hero-header.php'; ?></div>
      <div class="mt-10 grid items-end gap-10 lg:grid-cols-[1.15fr_0.85fr]">
        <div class="max-w-2xl">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">
            <span aria-hidden class="h-px w-8 bg-butter/60"></span>About us
          </p>
          <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">The desk behind <span class="text-gradient-sea italic">the corridor.</span></h1>
          <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base">Who runs <?php echo e(brand()); ?> — and why we plan only the India ⇄ Philippines route, deeply, instead of a hundred routes shallowly.</p>
        </div>
        <div class="grid grid-cols-3 gap-3">
          <div class="rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-5 text-center backdrop-blur-sm">
            <p class="font-display text-2xl font-semibold text-butter sm:text-3xl">1</p>
            <p class="mt-1 text-[10.5px] font-bold uppercase tracking-[0.14em] text-white/60">Corridor, only</p>
          </div>
          <div class="rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-5 text-center backdrop-blur-sm">
            <p class="font-display text-2xl font-semibold text-butter sm:text-3xl">2</p>
            <p class="mt-1 text-[10.5px] font-bold uppercase tracking-[0.14em] text-white/60">Desks · DEL &amp; MNL</p>
          </div>
          <div class="rounded-2xl border border-white/10 bg-white/[0.04] px-4 py-5 text-center backdrop-blur-sm">
            <p class="font-display text-2xl font-semibold text-butter sm:text-3xl">30d</p>
            <p class="mt-1 text-[10.5px] font-bold uppercase tracking-[0.14em] text-white/60">Fact reverify cycle</p>
          </div>
        </div>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">

    <!-- ============ OUR STORY ============ -->
    <section class="relative overflow-clip py-16 sm:py-20">
      <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="grid items-center gap-10 lg:grid-cols-2 lg:gap-14">
          <div class="relative">
            <div class="overflow-hidden rounded-[1.75rem] border border-foreground/10 shadow-soft">
              <img src="<?php echo e(url('assets/img/hero-el-nido.webp')); ?>" alt="Limestone cliffs and lagoons of El Nido, Palawan" loading="lazy" class="aspect-[4/3] w-full object-cover" />
            </div>
            <div class="absolute -bottom-5 -right-3 hidden w-44 overflow-hidden rounded-2xl border-4 border-background shadow-soft sm:block lg:-right-6">
              <img src="<?php echo e(url('assets/img/gallery-1.jpg')); ?>" alt="Houseboat on the Kerala backwaters" loading="lazy" class="aspect-[4/3] w-full object-cover" />
            </div>
          </div>
          <div>
            <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
              <span aria-hidden class="h-px w-8 bg-terracotta/50"></span>Our story
            </p>
            <?php if ($aboutStory): ?>
              <div class="mt-4 space-y-4 text-[15px] leading-relaxed text-muted-foreground"><?php echo nl2p(e($aboutStory)); ?></div>
            <?php else: ?>
              <h2 class="mt-4 font-display text-[clamp(1.6rem,3vw,2.3rem)] font-medium leading-[1.12] text-foreground">One route, done <span class="text-gradient-sea italic">properly.</span></h2>
              <div class="mt-5 space-y-4 text-[15px] leading-relaxed text-muted-foreground">
                <p><?php echo e(brand()); ?> is a specialist travel desk focused exclusively on the India ⇄ Philippines corridor. We believe one route done deeply beats a hundred done shallowly — so every itinerary we sell is one we have walked, priced and problem-tested ourselves.</p>
                <p>Years of travelling, living and building ground connections on both sides of the corridor taught us what generalist platforms miss: visa-free entry nuances, non-stop flight sequencing that protects same-day connections, veg and Jain meal flags written into every ops sheet, and weather buffers built into island transfers during typhoon season.</p>
              </div>
            <?php endif; ?>
            <div class="mt-6 flex flex-wrap gap-2">
              <span class="inline-flex items-center gap-1.5 rounded-full border border-foreground/10 bg-card px-3.5 py-1.5 text-[12px] font-semibold text-foreground/80">Visa-free entry specialists</span>
              <span class="inline-flex items-center gap-1.5 rounded-full border border-foreground/10 bg-card px-3.5 py-1.5 text-[12px] font-semibold text-foreground/80">Non-stop DEL ⇄ MNL sequencing</span>
              <span class="inline-flex items-center gap-1.5 rounded-full border border-foreground/10 bg-card px-3.5 py-1.5 text-[12px] font-semibold text-foreground/80">Veg / Jain ops flags</span>
              <span class="inline-flex items-center gap-1.5 rounded-full border border-foreground/10 bg-card px-3.5 py-1.5 text-[12px] font-semibold text-foreground/80">Typhoon-season buffers</span>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- ============ THE TEAM ============ -->
    <section class="relative overflow-clip bg-card/40 py-16 sm:py-20">
      <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="max-w-2xl">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
            <span aria-hidden class="h-px w-8 bg-terracotta/50"></span>The team
          </p>
          <h2 class="mt-4 font-display text-[clamp(1.6rem,3vw,2.3rem)] font-medium leading-[1.12] text-foreground">Small desk, <span class="text-gradient-sea italic">senior hands.</span></h2>
          <p class="mt-3 text-[15px] leading-relaxed text-muted-foreground">You deal directly with the people who plan your trip — no call centres, no scripts, no hand-offs.</p>
        </div>

        <div class="mt-10 grid gap-6 sm:grid-cols-2">
          <?php for ($i = 1; $i <= 2; $i++):
            $fName = $i === 1 ? $f1Name : $f2Name;
            $fRole = $i === 1 ? $f1Role : $f2Role;
            $fBio  = $i === 1 ? $f1Bio : $f2Bio;
            if (!$fName && !$fRole && !$fBio) continue;
            $initials = '';
            if ($fName) { $parts = explode(' ', trim($fName)); $initials = strtoupper(substr($parts[0], 0, 1) . (isset($parts[1]) ? substr($parts[1], 0, 1) : '')); }
          ?>
          <article class="group relative overflow-hidden rounded-[1.75rem] border border-foreground/10 bg-background p-6 shadow-soft transition-all duration-300 hover:-translate-y-1 hover:shadow-lg sm:p-7">
            <div aria-hidden class="absolute -right-16 -top-16 h-44 w-44 rounded-full bg-gradient-to-br from-butter/25 to-lagoon/10 blur-2xl transition-opacity duration-300 group-hover:opacity-80"></div>
            <div class="relative flex items-center gap-4">
              <div class="flex h-16 w-16 shrink-0 items-center justify-center rounded-2xl bg-gradient-to-br from-ink to-ink/80 font-display text-xl font-bold text-butter shadow-soft ring-1 ring-white/10"><?php echo e($initials ?: '?'); ?></div>
              <div>
                <h3 class="font-display text-[18px] font-semibold text-foreground"><?php echo e($fName ?: 'Founder Name'); ?></h3>
                <p class="mt-0.5 inline-flex rounded-full bg-butter/25 px-2.5 py-0.5 text-[11px] font-bold uppercase tracking-[0.08em] text-foreground/75"><?php echo e($fRole ?: 'Role'); ?></p>
              </div>
            </div>
            <?php if ($fBio): ?>
              <p class="relative mt-5 text-[14px] leading-relaxed text-muted-foreground"><?php echo e($fBio); ?></p>
            <?php else: ?>
              <p class="relative mt-5 text-[13.5px] italic leading-relaxed text-muted-foreground/60">Profile coming soon — being written by the desk itself.</p>
            <?php endif; ?>
          </article>
          <?php endfor; ?>
          <?php if (!$hasFounders): ?>
            <div class="col-span-full rounded-[1.75rem] border border-dashed border-foreground/15 bg-background/60 px-8 py-12 text-center">
              <?php echo icon('users', 'mx-auto h-8 w-8 text-terracotta/70'); ?>
              <h3 class="mt-4 font-display text-lg font-semibold text-foreground">Founder profiles are on their way</h3>
              <p class="mx-auto mt-2 max-w-md text-[13.5px] leading-relaxed text-muted-foreground">The team prefers to publish verified profiles with photos and roles — not placeholders. They will appear here shortly.</p>
            </div>
          <?php endif; ?>
        </div>
      </div>
    </section>

    <!-- ============ REGISTERED DETAILS ============ -->
    <section class="relative overflow-clip py-16 sm:py-20">
      <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="max-w-2xl">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
            <span aria-hidden class="h-px w-8 bg-terracotta/50"></span>Registered &amp; verified
          </p>
          <h2 class="mt-4 font-display text-[clamp(1.6rem,3vw,2.3rem)] font-medium leading-[1.12] text-foreground">The fine print, <span class="text-gradient-sea italic">in plain sight.</span></h2>
        </div>

        <?php if ($hasRegistry): ?>
          <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <?php if ($regEntity): ?>
              <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
                <?php echo icon('building-2', 'h-5 w-5 text-terracotta'); ?>
                <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Registered entity</p>
                <p class="mt-1.5 text-[14.5px] font-semibold leading-snug text-foreground"><?php echo e($regEntity); ?></p>
              </div>
            <?php endif; ?>
            <?php if ($gstin): ?>
              <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
                <?php echo icon('file-badge', 'h-5 w-5 text-terracotta'); ?>
                <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">GSTIN / CIN</p>
                <p class="mt-1.5 text-[14.5px] font-semibold leading-snug text-foreground"><?php echo e($gstin); ?></p>
              </div>
            <?php endif; ?>
            <?php if ($iata || $dot): ?>
              <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
                <?php echo icon('shield-check', 'h-5 w-5 text-terracotta'); ?>
                <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Accreditations</p>
                <p class="mt-1.5 text-[14.5px] font-semibold leading-snug text-foreground"><?php if ($iata) echo 'IATA ' . e($iata); if ($iata && $dot) echo ' · '; if ($dot) echo 'DOT ' . e($dot); ?></p>
              </div>
            <?php endif; ?>
            <?php if ($addrIn): ?>
              <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
                <?php echo icon('map-pin', 'h-5 w-5 text-lagoon'); ?>
                <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">India office</p>
                <p class="mt-1.5 whitespace-pre-line text-[14px] leading-relaxed text-foreground/85"><?php echo e($addrIn); ?></p>
              </div>
            <?php endif; ?>
            <?php if ($addrPh): ?>
              <div class="rounded-2xl border border-foreground/10 bg-card p-5 shadow-soft">
                <?php echo icon('map-pin', 'h-5 w-5 text-lagoon'); ?>
                <p class="mt-3 text-[11px] font-bold uppercase tracking-[0.14em] text-muted-foreground">Manila office</p>
                <p class="mt-1.5 whitespace-pre-line text-[14px] leading-relaxed text-foreground/85"><?php echo e($addrPh); ?></p>
              </div>
            <?php endif; ?>
          </div>
        <?php else: ?>
          <div class="mt-10 rounded-[1.75rem] border border-foreground/10 bg-card p-6 shadow-soft sm:p-8">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center">
              <?php echo icon('shield-check', 'h-9 w-9 shrink-0 text-terracotta'); ?>
              <div>
                <h3 class="font-display text-[17px] font-semibold text-foreground">Registration details publish here</h3>
                <p class="mt-1.5 text-[14px] leading-relaxed text-muted-foreground">Entity name, GSTIN, office addresses and accreditation numbers appear in this space once finalized. We do not display accreditation claims without verifiable numbers — nothing is claimed until it can be checked.</p>
              </div>
            </div>
          </div>
        <?php endif; ?>

        <!-- Sample documents -->
        <div class="mt-6 overflow-hidden rounded-[1.75rem] border border-foreground/10 bg-gradient-to-br from-card to-background shadow-soft">
          <div class="flex flex-col gap-5 p-6 sm:flex-row sm:items-center sm:justify-between sm:p-7">
            <div class="flex items-start gap-4">
              <?php echo icon('folder-down', 'h-8 w-8 shrink-0 text-lagoon'); ?>
              <div>
                <h3 class="font-display text-[16.5px] font-semibold text-foreground">Sample documents</h3>
                <p class="mt-1 text-[13px] leading-relaxed text-muted-foreground">Anonymised samples of what confirmed clients receive — the real sheets go out with bookings.</p>
              </div>
            </div>
            <div class="flex flex-wrap gap-2.5">
              <a href="<?php echo e(url('assets/downloads/sample-ops-sheet.pdf')); ?>" download class="inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
                <?php echo icon('file-check', 'h-4 w-4'); ?>Sample ops sheet
              </a>
              <a href="<?php echo e(url('assets/downloads/philippines-visa-checklist.pdf')); ?>" download class="inline-flex min-h-11 items-center gap-2 rounded-full border border-foreground/20 bg-card px-5 text-[13px] font-semibold text-ink transition-all duration-300 hover:border-foreground/40 active:scale-[0.98]">
                <?php echo icon('passport', 'h-4 w-4 text-lagoon'); ?>Visa checklist
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <?php /* ============ UX-35: VERIFICATION LOG ============ */ ?>
    <section id="verification-log" class="relative scroll-mt-24 overflow-clip bg-card/40 py-16 sm:py-20">
      <div class="mx-auto max-w-7xl px-4 sm:px-6">
        <div class="max-w-2xl">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
            <span aria-hidden class="h-px w-8 bg-terracotta/50"></span>Last verified
          </p>
          <h2 class="mt-4 font-display text-[clamp(1.6rem,3vw,2.3rem)] font-medium leading-[1.12] text-foreground">Facts on this site, <span class="text-gradient-sea italic">dated.</span></h2>
          <p class="mt-3 text-[15px] leading-relaxed text-muted-foreground">Every fact we check against an official source — visa rules, flight schedules, festival dates, typhoon handling, payment methods — with the date we last reverified it. Reviewed monthly by the desk.</p>
        </div>
        <div class="mt-8"><?php echo verification_log_render_table(); ?></div>
        <p class="mt-4 text-[12px] leading-relaxed text-muted-foreground/70">Want a fact checked that isn't listed? <a href="<?php echo e($waBook); ?>" target="_blank" rel="noopener noreferrer" class="font-semibold text-lagoon underline decoration-lagoon/40 underline-offset-2 hover:text-lagoon/80">Ask on WhatsApp</a> — we will verify it and add it here.</p>
      </div>
    </section>

    <!-- ============ CTA BAND ============ -->
    <section class="relative overflow-clip bg-deep py-16 text-deep-foreground sm:py-20">
      <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
      <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
      <div class="relative mx-auto max-w-4xl px-4 text-center sm:px-6">
        <h2 class="font-display text-[clamp(1.7rem,3.4vw,2.6rem)] font-medium leading-[1.1] text-white">Plan your corridor trip with <span class="text-gradient-sea italic">the desk itself.</span></h2>
        <p class="mx-auto mt-3 max-w-xl text-[15px] leading-relaxed text-white/65">Message us on WhatsApp — the fastest way to reach a human who plans these trips every week.</p>
        <div class="mt-7 flex flex-wrap items-center justify-center gap-3">
          <a href="<?php echo e(url('tours.php')); ?>" class="inline-flex min-h-12 items-center gap-2 rounded-full bg-butter px-7 text-[14px] font-bold text-ink transition hover:brightness-110 active:scale-[0.98]">Explore tours</a>
          <a href="<?php echo e($waBook); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center gap-2 rounded-full bg-whatsapp px-7 text-[14px] font-bold text-whatsapp-foreground transition hover:brightness-110 active:scale-[0.98]">Chat on WhatsApp</a>
        </div>
      </div>
    </section>
  </main>

<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
