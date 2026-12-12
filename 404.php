<?php
if (!defined('ROOT_PATH')) { require_once __DIR__ . '/config.php'; }
require_once ROOT_PATH . '/includes/functions.php';
$navMode='pages'; $pageTitle='404 — Page not found — '.brand();
require_once ROOT_PATH . '/includes/head.php';
?>
<div class="page-shell flex min-h-screen flex-col items-center justify-center overflow-x-clip bg-deep text-deep-foreground">
<div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
<div class="relative z-10 flex flex-col items-center px-6 text-center">
<p class="font-display text-[clamp(4rem,14vw,9rem)] font-bold leading-none text-white/10">404</p>
<h1 class="mt-2 font-display text-[clamp(1.6rem,4vw,2.6rem)] font-medium text-white">This page drifted <span class="text-gradient-sea italic">off-route.</span></h1>
<p class="mt-4 max-w-md text-[15px] leading-relaxed text-white/60">The page you're looking for isn't here. Let's get you back on the corridor.</p>
<div class="mt-8 flex flex-wrap items-center justify-center gap-3">
<a href="<?php echo e(url('index.php')); ?>" class="inline-flex items-center gap-2 rounded-full bg-butter px-6 py-3 text-[14px] font-bold text-ink transition hover:brightness-110">Back to home</a>
<a href="<?php echo e(wa_link('Hi '.brand().'! I landed on a 404 page — can you help?')); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2 rounded-full bg-whatsapp px-6 py-3 text-[14px] font-bold text-whatsapp-foreground transition hover:brightness-110">Chat on WhatsApp</a>
</div>
<nav class="mt-10 flex flex-wrap items-center justify-center gap-x-5 gap-y-2 text-[13px]" aria-label="Quick links">
<a class="text-white/50 hover:text-white hover:underline" href="<?php echo e(url('tours.php')); ?>">Tours</a>
<span class="text-white/20">·</span>
<a class="text-white/50 hover:text-white hover:underline" href="<?php echo e(url('destinations.php')); ?>">Destinations</a>
<span class="text-white/20">·</span>
<a class="text-white/50 hover:text-white hover:underline" href="<?php echo e(url('faqs.php')); ?>">FAQs</a>
<span class="text-white/20">·</span>
<a class="text-white/50 hover:text-white hover:underline" href="<?php echo e(url('contact.php')); ?>">Contact</a>
</nav>
</div>
</div>
<?php require ROOT_PATH . '/includes/footer.php'; ?>
