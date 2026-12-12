<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Gallery
 *  Two looping cinematic video bands + masonry photo grid
 *  with a dependency-free vanilla JS lightbox.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

$navMode     = 'pages';
$currentPage = 'gallery.php';
$pageTitle   = t('p_gallery.doc_title', 'Gallery') . ' — ' . brand();
$pageDesc    = 'Postcards from both ends of the corridor — lagoons, beaches, tea hills and heritage streets from our journeys.';
require_once ROOT_PATH . '/includes/head.php';

$panels = corridor_panels();

/* every non-thumb webp in assets/img — path => alt text + caption + itinerary/destination link (UX-57) */
$shots = [
    'assets/img/hero-el-nido.webp' => [
        'alt' => 'El Nido bay at sunset — limestone karsts silhouetted against an orange sky, the signature corridor view',
        'cap' => 'El Nido bay at golden hour — Palawan, Philippines',
        'href' => 'tour.php?slug=palawan-el-nido-coron',
    ],
    'assets/img/dest-manila.webp' => [
        'alt' => 'Intramuros stone walls lit by warm golden-hour light in Manila, Philippines',
        'cap' => 'Intramuros walls — Manila, Philippines',
        'href' => 'destination.php?slug=manila',
    ],
    'assets/img/dest-boracay.webp' => [
        'alt' => 'White Beach arc curving along the western shore of Boracay, Philippines',
        'cap' => 'White Beach arc — Boracay, Philippines',
        'href' => 'destination.php?slug=boracay',
    ],
    'assets/img/dest-palawan.webp' => [
        'alt' => 'Big Lagoon limestone karsts rising from emerald water in El Nido, Palawan',
        'cap' => 'Big Lagoon — El Nido, Palawan',
        'href' => 'destination.php?slug=palawan',
    ],
    'assets/img/dest-cebu-bohol.webp' => [
        'alt' => 'Kawasan Falls canyoneering rapids — turquoise water cascading through a jungle canyon in Cebu',
        'cap' => 'Kawasan Falls canyoneering — Cebu, Philippines',
        'href' => 'destination.php?slug=cebu-bohol',
    ],
    'assets/img/dest-siargao.webp' => [
        'alt' => 'Cloud 9 surf break viewed from the boardwalk at sunrise on Siargao island',
        'cap' => 'Cloud 9 surf break — Siargao island',
        'href' => 'destination.php?slug=siargao',
    ],
    'assets/img/dest-kerala.webp' => [
        'alt' => 'Kerala houseboat gliding through palm-lined backwaters at dawn, India',
        'cap' => 'Kerala houseboat on the backwaters — India',
        'href' => 'destination.php?slug=kerala',
    ],
    'assets/img/dest-golden-triangle.webp' => [
        'alt' => 'Amber Fort ramparts rising above Maota Lake on the Golden Triangle circuit, Jaipur, India',
        'cap' => 'Amber Fort — Golden Triangle, India',
        'href' => 'destination.php?slug=golden-triangle',
    ],
    'assets/img/dest-rishikesh.webp' => [
        'alt' => 'Evening aarti ceremony with floating lamps on the Ganga ghats in Rishikesh, India',
        'cap' => 'Ganga aarti — Rishikesh, India',
        'href' => 'destination.php?slug=rishikesh',
    ],
    'assets/img/dest-faith.webp' => [
        'alt' => 'Velankanni basilica façade glowing under soft evening light on the faith circuit, India',
        'cap' => 'Velankanni basilica — faith circuit, India',
        'href' => 'destination.php?slug=faith-circuits',
    ],
    'assets/img/itin-manila-boracay.webp' => [
        'alt' => 'Manila skyline at night — the eve before the island-hop to Boracay',
        'cap' => 'Manila skyline — eve of the Boracay island hop',
        'href' => 'tour.php?slug=manila-boracay',
    ],
    'assets/img/itin-cebu-bohol.webp' => [
        'alt' => 'Chocolate Hills viewpoint — rolling symmetrical mounds turning brown in dry season, Bohol',
        'cap' => 'Chocolate Hills — Bohol, Philippines',
        'href' => 'tour.php?slug=cebu-bohol',
    ],
    'assets/img/itin-palawan.webp' => [
        'alt' => 'Coron lagoon entry — a banca boat nose aimed at limestone cliffs across turquoise water',
        'cap' => 'Coron lagoon entry by banca boat — Palawan',
        'href' => 'tour.php?slug=palawan-el-nido-coron',
    ],
    'assets/img/itin-honeymoon.webp' => [
        'alt' => 'Candlelit beach dinner setup — woven lanterns, woven placemats and palm fronds on a Palawan honeymoon',
        'cap' => 'Candlelit beach dinner — Palawan honeymoon',
        'href' => 'tour.php?slug=honeymoon-palawan',
    ],
    'assets/img/itin-kerala.webp' => [
        'alt' => 'Morning mist drifting over Munnar tea hills — terraced green rows catching the first light',
        'cap' => 'Morning mist over Munnar tea hills — Kerala',
        'href' => 'tour.php?slug=kerala-wellness',
    ],
    'assets/img/mice-corporate.webp' => [
        'alt' => 'Corporate offsite strategy session in a Manila boardroom — attendees around a long table with slides on screen',
        'cap' => 'Corporate offsite strategy session — Manila',
        'href' => 'corporate.php',
    ],
];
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
        <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter"><?php echo t('p_gallery.eyebrow', 'Gallery — the corridor in frames'); ?></p>
        <h1 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white"><?php echo t('p_gallery.title', 'Island light,'); ?> <span class="text-gradient-sea italic"><?php echo t('p_gallery.title_em', 'backwater calm.'); ?></span></h1>
        <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('p_gallery.sub', 'Postcards from both ends of the corridor — lagoons, beaches, tea hills and heritage streets from our journeys.'); ?></p>
      </div>
    </div>
  </div>

  <main id="main" class="flex-1">
    <section class="relative overflow-clip py-20 sm:py-24 lg:py-28" aria-label="Corridor gallery">
      <div class="relative mx-auto max-w-7xl px-4 sm:px-6">

        <?php /* ---------- looping cinematic video bands ---------- */ ?>
        <div class="flex flex-col gap-8">
          <?php foreach ($panels as $panel): ?>
          <figure>
            <figcaption class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
              <span aria-hidden class="h-px w-8 bg-foreground/25"></span>
              <?php echo e($panel['title']); ?> — <?php echo e($panel['sub']); ?>
            </figcaption>
            <div class="mt-4 relative aspect-video w-full overflow-hidden rounded-[1.75rem] border border-foreground/10 bg-card shadow-soft">
              <video src="<?php echo e(img_url($panel['video'])); ?>" poster="<?php echo e(img_url($panel['image'])); ?>" autoplay muted loop playsinline preload="metadata" class="h-full w-full object-cover" aria-label="<?php echo e($panel['videoTag']); ?>"></video>
              <div aria-hidden class="absolute inset-0 bg-gradient-to-t from-deep/45 via-transparent to-transparent"></div>
              <span class="absolute bottom-3 left-3 flex items-center gap-2 font-mono text-[9.5px] tracking-[0.24em] text-white/80">
                <span aria-hidden class="pulse-ring pulse-gold h-1.5 w-1.5 rounded-full bg-butter"></span>
                <?php echo e($panel['videoTag']); ?>
              </span>
            </div>
          </figure>
          <?php endforeach; ?>
        </div>

        <?php /* ---------- masonry postcards grid ---------- */ ?>
        <div class="mt-14 flex items-center gap-3">
          <p class="text-[11px] font-bold uppercase tracking-[0.18em] text-foreground/45"><?php echo t('gal.postcards', 'Postcards'); ?></p>
          <span aria-hidden class="h-px flex-1 bg-foreground/12"></span>
        </div>
        <div class="mt-8 columns-2 gap-4 lg:columns-3">
          <?php foreach ($shots as $src => $meta): ?>
          <a href="<?php echo e(url($meta['href'])); ?>" class="group mb-4 block w-full break-inside-avoid overflow-hidden rounded-[1.35rem] border border-foreground/10 bg-card shadow-soft transition-all duration-500 hover:-translate-y-1 hover:shadow-lift" aria-label="<?php echo e($meta['cap']); ?> — open the related itinerary">
            <figure class="relative">
              <img src="<?php echo e(img_url($src)); ?>" alt="<?php echo e($meta['alt']); ?>" loading="lazy" class="w-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-[1.05]">
              <figcaption class="absolute inset-x-0 bottom-0 bg-gradient-to-t from-ink/85 via-ink/35 to-transparent px-3 py-2 text-[11.5px] font-semibold text-white">
                <?php echo e($meta['cap']); ?>
                <span class="mt-0.5 block text-[10px] font-medium text-white/65">View related itinerary →</span>
              </figcaption>
            </figure>
          </a>
          <?php endforeach; ?>
        </div>

        <div class="rv rv-d2 mt-12 flex flex-col items-center gap-4 rounded-[1.75rem] border border-dashed border-foreground/15 bg-card/60 px-6 py-10 text-center">
          <p class="font-display text-xl font-medium italic text-foreground/70"><?php echo t('gal.endline', 'Your frame goes here next.'); ?></p>
          <a href="<?php echo e(go('enquire')); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13.5px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
            <?php echo t('sec4.cta', 'Start planning'); ?>
            <?php echo icon('arrow-up-right', 'h-4 w-4'); ?>
          </a>
        </div>
      </div>
    </section>

    <!-- closing CTA (shared premium band) -->
    <?php
    $ctaEyebrow = t('gal.cta_eyebrow', 'From the corridor, with love');
    $ctaTitle   = t('gal.cta_title', 'The next frame could be') . ' <span class="text-gradient-sun italic">' . t('gal.cta_title_em', 'yours.') . '</span>';
    $ctaText    = t('gal.cta_text', 'Every photo on this page started as one WhatsApp message — “we are thinking of the islands”. Tell us your dates and we will turn the reel into your itinerary.');
    $ctaSecondary = [
        'label'   => t('tours.cta_browse', 'Browse the destinations'),
        'href'    => url('destinations.php'),
        'icon'    => 'map-pin',
        'external'=> false,
    ];
    $ctaNote = t('gal.cta_note', 'Shot on real journeys we planned — no stock libraries, no borrowed lenses.');
    require ROOT_PATH . '/includes/cta.php';
    ?>
  </main>
</div>

<!-- lightbox overlay (vanilla JS below) -->
<div id="lightbox" role="dialog" aria-modal="true" aria-label="Image viewer" class="fixed inset-0 z-[90] hidden items-center justify-center bg-ink/80 p-4 backdrop-blur-sm">
  <img id="lightboxImg" src="" alt="" class="max-h-[85vh] max-w-full rounded-[1.35rem] border border-white/15 object-contain shadow-deep">
  <button type="button" id="lightboxClose" aria-label="Close image viewer" class="absolute right-4 top-4 flex h-11 w-11 items-center justify-center rounded-full glass-dark text-white transition-transform duration-200 active:scale-95">
    <?php echo icon('x', 'h-5 w-5'); ?>
  </button>
</div>

<script>
(function () {
  'use strict';
  var lb = document.getElementById('lightbox');
  if (!lb) return;
  var img = document.getElementById('lightboxImg');
  var closeBtn = document.getElementById('lightboxClose');

  function openLb(href, alt) {
    img.src = href;
    img.alt = alt || '';
    lb.classList.remove('hidden');
    lb.classList.add('flex');
    document.body.style.overflow = 'hidden';
  }
  function closeLb() {
    lb.classList.add('hidden');
    lb.classList.remove('flex');
    img.src = '';
    document.body.style.overflow = '';
  }

  Array.prototype.forEach.call(document.querySelectorAll('[data-lightbox]'), function (a) {
    a.addEventListener('click', function (e) {
      e.preventDefault();
      var inner = a.querySelector('img');
      openLb(a.getAttribute('href'), inner ? inner.getAttribute('alt') : '');
    });
  });

  lb.addEventListener('click', function (e) {
    if (e.target === lb || e.target === img || e.target === closeBtn || closeBtn.contains(e.target)) closeLb();
  });
  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape' && !lb.classList.contains('hidden')) closeLb();
  });
})();
</script>

<?php $navMode = 'pages'; require ROOT_PATH . '/includes/footer.php'; ?>
