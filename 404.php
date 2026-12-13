<?php
if (!defined('ROOT_PATH')) { require_once __DIR__ . '/config.php'; }
require_once ROOT_PATH . '/includes/functions.php';
http_response_code(404);
$navMode     = 'pages';
$currentPage = '404.php';
$pageTitle   = '404 — Page not found — ' . brand();
$pageDesc    = 'The page you are looking for has drifted off-route. Head back to the corridor — signature itineraries, destinations and travel help.';
require_once ROOT_PATH . '/includes/head.php';
?>
<div class="page-shell flex min-h-screen flex-col overflow-x-clip pb-[calc(72px+env(safe-area-inset-bottom))] md:pb-0">

  <!-- dark band: backdrop behind the fixed pill header -->
  <div class="relative overflow-clip bg-deep pb-16 pt-32 text-deep-foreground sm:pb-20 sm:pt-36">
    <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
    <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
    <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
      <div class="travora header-scope"><?php require ROOT_PATH . '/includes/hero-header.php'; ?></div>
    </div>
  </div>

  <!-- centered 404 content -->
  <main class="relative flex flex-1 items-center justify-center overflow-clip bg-deep text-deep-foreground">
    <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
    <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
    <div class="relative z-10 mx-auto flex max-w-7xl flex-col items-center px-4 py-16 text-center sm:px-6 sm:py-20">

      <!-- plane path decoration -->
      <div aria-hidden class="pointer-events-none relative flex h-16 w-64 max-w-full items-end justify-center">
        <svg viewBox="0 0 256 64" fill="none" class="absolute inset-0 h-full w-full text-white/20">
          <path d="M8 56C64 8 192 8 248 56" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-dasharray="2 8"/>
        </svg>
        <span class="absolute left-1/2 top-0 -translate-x-1/2 text-butter/70"><?php echo icon('plane', 'h-4 w-4'); ?></span>
      </div>

      <p class="font-display text-[clamp(4rem,14vw,9rem)] font-bold leading-none text-white/10">404</p>
      <h1 class="mt-2 font-display text-[clamp(1.6rem,4vw,2.6rem)] font-medium leading-[1.12] text-white">This page drifted <span class="text-gradient-sea italic">off-route.</span></h1>
      <p class="mt-4 max-w-md text-[15px] leading-relaxed text-white/60">The page you're looking for isn't here. Let's get you back on the corridor.</p>

      <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
        <a href="<?php echo e(url('index.php')); ?>" class="inline-flex min-h-12 items-center gap-2 rounded-full bg-butter px-7 text-[14px] font-bold text-ink transition hover:brightness-110 active:scale-[0.98]">
          <?php echo icon('compass', 'h-4 w-4'); ?>
          Back to home
        </a>
        <a href="<?php echo e(wa_link('Hi ' . brand() . '! I landed on a 404 page — can you help?')); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center gap-2 rounded-full bg-whatsapp px-7 text-[14px] font-bold text-whatsapp-foreground transition hover:brightness-110 active:scale-[0.98]">
          <?php echo icon('message-circle', 'h-4 w-4'); ?>
          Chat on WhatsApp
        </a>
      </div>

      <nav class="mt-10 flex flex-wrap items-center justify-center gap-2.5" aria-label="Quick links">
        <a href="<?php echo e(url('tours.php')); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-5 text-[13px] font-semibold text-white/80 transition hover:border-white/30 hover:text-white">Tours</a>
        <a href="<?php echo e(url('destinations.php')); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-5 text-[13px] font-semibold text-white/80 transition hover:border-white/30 hover:text-white">Destinations</a>
        <a href="<?php echo e(url('faqs.php')); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-5 text-[13px] font-semibold text-white/80 transition hover:border-white/30 hover:text-white">FAQs</a>
        <a href="<?php echo e(url('contact.php')); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-full border border-white/15 bg-white/[0.04] px-5 text-[13px] font-semibold text-white/80 transition hover:border-white/30 hover:text-white">Contact</a>
      </nav>

    </div>
  </main>
</div>
<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
