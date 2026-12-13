<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Home (landing page)
 *  Original "Travel web 3d" landing page ka faithful PHP replica:
 *  3D flight hero + trust strip + bulletin + destinations reel +
 *  corridor + itineraries + travel info + why-us + MICE + FAQ +
 *  enquiry section. Sab content DB se (admin manageable).
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';
$navMode     = 'home';
$isHome      = true;
$preloadHero = true;
$pageTitle   = setting('meta_title', 'India ⇄ Philippines Travel Specialist — Visa-Free Trips, Direct Delhi–Manila Flights');
require_once ROOT_PATH . '/includes/head.php';

/* ---------- DB content (graceful fallbacks) ---------- */
try {
    $tours        = qall('SELECT * FROM tours WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    $destinations = qall('SELECT * FROM destinations WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    $bulletin     = qall('SELECT * FROM bulletin WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    $services     = qall('SELECT * FROM services WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    $faqs         = qall('SELECT * FROM faqs WHERE status = 1 ORDER BY sort_order ASC, id ASC');
} catch (Throwable $ex) {
    $tours = $destinations = $bulletin = $services = $faqs = [];
}

/* FULL SITE translation: DB content overlay for hi/tl (ek jagah, sab render spots) */
apply_content_translations($tours, 'tour');
apply_content_translations($destinations, 'dest');
apply_content_translations($bulletin, 'news');
apply_content_translations($services, 'svc');
apply_content_translations($faqs, 'faq');

$waNumber  = preg_replace('/\D+/', '', setting('wa_number', '919876543210'));
$phoneDisp = setting('phone_display', '+91 98765 43210');
$emailAddr = setting('contact_email', 'hello@archipelagoandco.com');
$citiesTxt = setting('cities', 'New Delhi · Manila');
$desksLine = setting('desks_line', 'Mon–Sat, 9:30–21:00 IST · We reply within 4 working hours · 24/7 support for travellers on an active trip');
/* settings line bhi translate (hi/tl) — admin English likhta hai */
$desksLine = tr_text('setting.desks_line', $desksLine);

$stages     = hero_stages();
$panels     = corridor_panels();
$creds      = trust_credentials();
$compRows   = comparison_rows();
$testis     = testimonials();
$miceCaps   = mice_capabilities();
$tripTypes  = trip_type_options();

$credIconMap = ['badge' => 'badge', 'shield' => 'shield', 'rupee' => 'rupee', 'utensils' => 'utensils', 'chat' => 'message-circle'];
$svcIconMap  = ['passport' => 'book-user', 'plane' => 'plane', 'wallet' => 'wallet', 'calendar' => 'calendar-days'];

$countryLabel = function ($country) {
    return ($country === 'PH' || strtolower((string) $country) === 'ph') ? t('country.PH', 'Philippines') : t('country.IN', 'India');
};
$countryDot = function ($country) {
    return ($country === 'PH' || strtolower((string) $country) === 'ph') ? 'bg-terracotta' : 'bg-lagoon';
};

$faqColumns = [
    array_slice($faqs, 0, 4),
    array_slice($faqs, 4),
];
?>
<div class="flex min-h-screen flex-col overflow-x-clip pb-[calc(72px+env(safe-area-inset-bottom))] md:pb-0">

<?php /* ================= JSON-LD (TravelAgency + FAQPage) ================= */ ?>
<script type="application/ld+json">
<?php
$offers = [];
foreach ($tours as $t) {
    $offers[] = [
        '@type'       => 'Offer',
        'name'        => $t['title'],
        'description' => $t['nights'] . ' ' . $t['segment'] . ' itinerary — ' . $t['tagline'],
        'price'       => (float) $t['price_inr'],
        'priceCurrency' => 'INR',
        'itemOffered' => [
            '@type'       => 'TouristTrip',
            'name'        => $t['title'],
            'touristType' => $t['best_for'],
        ],
    ];
}
$travelAgency = [
    '@context'    => 'https://schema.org',
    '@type'       => 'TravelAgency',
    'name'        => brand(),
    'description' => 'Boutique travel specialist for the India ⇄ Philippines corridor in both directions — curated leisure, honeymoon, wellness and corporate journeys.',
    'areaServed'  => ['India', 'Philippines'],
    'telephone'   => '+' . $waNumber,
    'email'       => $emailAddr,
    'knowsLanguage' => ['en', 'hi', 'tl'],
    'makesOffer'  => $offers,
];
echo json_encode($travelAgency, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
</script>
<script type="application/ld+json">
<?php
$faqJson = [
    '@context'   => 'https://schema.org',
    '@type'      => 'FAQPage',
    'mainEntity' => array_map(function ($f) {
        return ['@type' => 'Question', 'name' => $f['question'], 'acceptedAnswer' => ['@type' => 'Answer', 'text' => $f['answer']]];
    }, $faqs),
];
echo json_encode($faqJson, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
?>
</script>

<?php /* ============================================================
       HERO — canvas styles (cinematic / 3D legacy) render the scroll
       hero below. Every OTHER hero style renders its own unique static
       template (includes/hero-templates/<style>.php) — genuinely
       different layout, typography, buttons & imagery. No scroll/sound/plane.
============================================================ */
if (!in_array(hero_style(), ['cinematic', 'original'], true)):
  require ROOT_PATH . '/includes/hero-templates/' . hero_style() . '.php';
else:
  $_heroEngineFile = hero_engine_file();
  $_heroEngineRel  = 'assets/travora/' . $_heroEngineFile; ?>
<div class="travora" id="top"
  data-hero-engine="<?php echo e($_heroEngineFile . '?v=' . asset_v($_heroEngineRel)); ?>"
  data-sprite-url="<?php echo e(url('assets/hero-pano/flight-sprite.jpg') . '?v=' . asset_v('assets/hero-pano/flight-sprite.jpg')); ?>"
  data-poster-url="<?php echo e(url('assets/hero-pano/flight-poster.jpg') . '?v=' . asset_v('assets/hero-pano/flight-poster.jpg')); ?>">
  <?php require ROOT_PATH . '/includes/hero-header.php'; ?>

  <div>
    <section id="hero" aria-label="<?php echo e(brand()); ?> flight over the India Philippines corridor">
      <div class="stick">
        <!-- CSS poster sky — instant paint before/independent of the 3D canvas -->
        <div class="poster-sky" aria-hidden="true">
          <i class="ps-sun"></i>
          <i class="ps-cloud c1"></i>
          <i class="ps-cloud c2"></i>
          <i class="ps-cloud c3"></i>
          <i class="ps-cloud c4"></i>
          <i class="ps-isle i1"></i>
          <i class="ps-isle i2"></i>
          <i class="ps-boat"></i>
        </div>
        <div id="cvhost"></div>
        <div class="shade"></div>
        <div class="copy">
          <?php foreach ($stages as $si => $stage): ?>
          <div class="stage<?php echo $si === 0 ? ' on' : ''; ?>">
            <span class="eb"><?php echo e($stage['eb']); ?></span>
            <?php if ($si === 0): ?>
            <h1><?php echo $stage['title']; /* static trusted copy */ ?></h1>
            <?php else: ?>
            <h2><?php echo $stage['title']; ?></h2>
            <?php endif; ?>
            <p><?php echo e($stage['text']); ?></p>
            <?php if (!empty($stage['buttons'])): ?>
            <div class="row">
              <?php foreach ($stage['buttons'] as $b): ?>
              <a class="<?php echo e($b['class']); ?>" href="<?php echo e(url($b['href'])); ?>">
                <?php if ($b['class'] === 'btn' && $b['label'] === 'Explore tours'): ?>
                <svg class="arr" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15M13 6l6 6-6 6"/></svg>
                <?php endif; ?>
                <?php if (str_contains($b['class'], 'wa')): ?>
                <svg class="wa-ic" viewBox="0 0 24 24" aria-hidden="true"><path d="M7.9 20A9 9 0 1 0 4 16.1L2 22Z"/></svg>
                <?php endif; ?>
                <?php echo e($b['label']); ?>
              </a>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
            <?php if (!empty($stage['chips'])): ?>
            <div class="row">
              <?php foreach ($stage['chips'] as $chip): ?>
              <a class="chip" href="<?php echo e(url('destinations.php')); ?>"><?php echo e($chip); ?></a>
              <?php endforeach; ?>
            </div>
            <?php endif; ?>
          </div>
          <?php endforeach; ?>
        </div>

        <div class="route" aria-hidden="true">
          <div id="fill"></div>
          <div class="dot" style="top:0"><span><?php echo t('route.takeoff', 'Take-off'); ?></span></div>
          <div class="dot" style="top:33.3%"><span><?php echo t('route.sunset', 'Sunset'); ?></span></div>
          <div class="dot" style="top:66.6%"><span><?php echo t('route.night', 'Night flight'); ?></span></div>
          <div class="dot" style="top:100%"><span><?php echo t('route.landing', 'Landing'); ?></span></div>
          <svg id="rp" viewBox="0 0 24 24"><path fill="currentColor" d="M12 2l2.2 7.5L22 14v2l-7.8-2.2L13 20l2 1.5V23l-3-1-3 1v-1.5L11 20l-1.2-6.2L2 16v-2l7.8-4.5z"/></svg>
        </div>
        <div class="hint"><?php echo t('hero.hint', 'Scroll to take off'); ?></div>
        <button class="sound-btn" type="button" aria-pressed="false" aria-label="<?php echo e(t('hero.sound.aria', 'Mute flight and wind ambience')); ?>">
          <svg class="snd-ic snd-on" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M11 5 6 9H3v6h3l5 4z"/>
            <path class="snd-w1" d="M15.5 8.5a5 5 0 0 1 0 7"/>
            <path class="snd-w2" d="M18.4 5.6a9 9 0 0 1 0 12.8"/>
          </svg>
          <svg class="snd-ic snd-off" viewBox="0 0 24 24" aria-hidden="true">
            <path d="M11 5 6 9H3v6h3l5 4z"/>
            <path d="m16.2 9.2 5.6 5.6M21.8 9.2l-5.6 5.6"/>
          </svg>
        </button>
      </div>
    </section>
  </div>
</div>
<?php endif; ?>

<main id="main" class="flex-1">

<?php /* ============================================================
       01 — TRUST STRIP (boarding-pass credential deck)
============================================================ */ ?>
<div class="cv-auto">
<section aria-label="Credentials and guarantees" class="relative overflow-clip py-14 sm:py-16">
  <div aria-hidden class="aurora-light pointer-events-none absolute inset-0"></div>

  <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div class="max-w-2xl">
        <div class="rv">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
            <span class="font-display text-sm font-semibold tracking-normal text-foreground/45">01</span>
            <span aria-hidden class="h-px w-8 bg-foreground/25"></span>
            <?php echo t('sec1.eyebrow', 'Booked properly'); ?>
          </p>
        </div>
        <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-foreground">
          <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('sec1.title', 'Small desk, serious'); ?> <span class="text-gradient-sea italic"><?php echo t('sec1.title_em', 'credentials.'); ?></span></span></span>
        </h2>
        <div class="rv rv-d2">
          <p class="mt-4 text-[15px] leading-relaxed text-muted-foreground sm:text-base"><?php echo t('sec1.sub', 'The boring-but-important things every corridor trip is built on — and the reason our phones stay quiet in the best way.'); ?></p>
        </div>
      </div>
      <div class="rv rv-d3 shrink-0">
        <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex items-center gap-2.5 rounded-full bg-whatsapp px-5.5 py-3.5 text-[14px] font-bold text-whatsapp-foreground shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:shadow-lift active:scale-[0.98]">
          <?php echo icon('message-circle', 'h-4.5 w-4.5'); ?>
          <?php echo t('sec1.cta', 'Chat on WhatsApp'); ?>
        </a>
      </div>
    </div>

    <div class="stagger mt-10 grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-5">
      <?php foreach ($creds as $cred): ?>
      <div class="rv-item h-full">
        <?php if (!empty($cred['wa'])): ?>
        <a href="<?php echo e(wa_link('Hi ' . brand() . '! I\u2019m planning a trip — quick question.')); ?>" target="_blank" rel="noopener noreferrer" aria-label="Chat with us on WhatsApp — we reply 24/7 while you travel" class="group flex h-full items-stretch overflow-hidden rounded-[1.35rem] border border-whatsapp/60 bg-whatsapp shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift active:scale-[0.99]">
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
      <!-- UX-24: downloadable placeholder PDFs -->
      <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-2 text-[12px]">
        <a href="<?php echo e(url('assets/downloads/sample-ops-sheet.pdf')); ?>" download class="inline-flex items-center gap-1.5 rounded-full border border-foreground/15 bg-card px-3 py-1.5 font-semibold text-ink shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:border-foreground/30">
          <?php echo icon('file-check', 'h-3.5 w-3.5 text-lagoon'); ?>
          Sample ops sheet (PDF)
        </a>
        <a href="<?php echo e(url('assets/downloads/philippines-visa-checklist.pdf')); ?>" download class="inline-flex items-center gap-1.5 rounded-full border border-foreground/15 bg-card px-3 py-1.5 font-semibold text-ink shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:border-foreground/30">
          <?php echo icon('passport', 'h-3.5 w-3.5 text-lagoon'); ?>
          Philippines visa checklist (PDF)
        </a>
      </div>
    </div>
  </div>
</section>
</div>

<?php /* ============================================================
       03 — CORRIDOR BULLETIN (News / policy updates)
============================================================ */ ?>
<div class="cv-auto">
<section id="bulletin" class="relative scroll-mt-24 overflow-clip">
  <div aria-hidden class="absolute inset-x-0 top-0 h-full bg-gradient-to-b from-mint/25 via-background to-background"></div>
  <div class="relative mx-auto max-w-7xl px-4 py-20 sm:px-6 lg:py-28">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div class="max-w-2xl">
        <div class="rv">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
            <span class="font-display text-sm font-semibold tracking-normal text-foreground/45">02</span>
            <span aria-hidden class="h-px w-8 bg-foreground/25"></span>
            <?php echo t('sec3.eyebrow', 'Corridor bulletin'); ?>
          </p>
        </div>
        <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-foreground">
          <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('sec3.title', 'The new rules,'); ?> <span class="text-gradient-sea italic"><?php echo t('sec3.title_em', 'verified.'); ?></span></span></span>
        </h2>
        <div class="rv rv-d2">
          <p class="mt-4 text-[15px] leading-relaxed text-muted-foreground sm:text-base"><?php echo t('sec3.sub', '2025 changed this corridor — mutual visa waivers and the first-ever non-stop flight. Most travelers have not caught up. We track the official sources so you do not have to.'); ?></p>
        </div>
      </div>
      <div class="rv rv-d3 shrink-0">
        <p class="inline-flex items-center gap-2 rounded-full border border-foreground/12 bg-card px-4 py-2 text-[11.5px] font-semibold text-foreground/60 shadow-soft">
          <?php echo icon('file-check', 'h-3.5 w-3.5 text-lagoon'); ?>
          <?php echo t('sec3.verified_badge', 'Re-verified against official sources'); ?> &middot; <?php echo t('month.nov', 'November'); ?> 2026
        </p>
      </div>
    </div>

      <?php
      /* UX-41: link each bulletin card's "Travel info hub" button to the
         specific pillar guide page based on the card's kicker / title. */
      $bulletinGuideMap = [
          'visa'      => 'guide-visa.php',
          'evisa'     => 'guide-visa.php',
          'flight'    => 'guide-flights.php',
          'air india' => 'guide-flights.php',
          'non-stop'  => 'guide-flights.php',
          'cost'      => 'guide-costs.php',
          'price'     => 'guide-costs.php',
          'pricing'   => 'guide-costs.php',
          'weather'   => 'guide-best-time.php',
          'season'    => 'guide-best-time.php',
          'typhoon'   => 'guide-best-time.php',
          'month'     => 'guide-best-time.php',
      ];
      ?>
    <div class="stagger mt-12 grid gap-5 md:grid-cols-3">
      <?php foreach ($bulletin as $u):
        /* Decide which guide page this bulletin card links to. */
        $bulletinGuide = '';
        $haystack = strtolower((string) $u['kicker'] . ' ' . $u['title']);
        foreach ($bulletinGuideMap as $needle => $page) {
            if (str_contains($haystack, $needle)) { $bulletinGuide = $page; break; }
        }
        $bulletinHubHref = $bulletinGuide ? url($bulletinGuide) : go('travel-info');
        $bulletinHubLabel = $bulletinGuide ? t('bulletin.hub_link_guide', 'Read the full guide') : t('bulletin.hub_link', 'Travel info hub');
      ?>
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
            <a href="<?php echo e($bulletinHubHref); ?>" class="mt-4 inline-flex items-center gap-1.5 text-[13px] font-semibold text-terracotta transition-colors hover:text-terracotta/80">
              <?php echo $bulletinHubLabel; ?>
              <?php echo icon('arrow-right', 'h-3.5 w-3.5 transition-transform duration-300 group-hover:translate-x-1'); ?>
            </a>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
</div>

<?php /* ============================================================
       04 — DESTINATIONS (pinned reel on desktop, snap carousel on mobile)
============================================================ */ ?>
<div class="cv-auto">
<section id="destinations" class="relative scroll-mt-24 overflow-clip bg-background" aria-label="Destinations across the corridor">

  <?php /* ---------- desktop: pinned horizontal film reel (JS-driven) ---------- */ ?>
  <div class="dest-reel hidden lg:block" data-reel data-scene-height="<?php echo (int) (180 + max(count($destinations), 1) * 20); ?>" style="height:<?php echo (int) (180 + max(count($destinations), 1) * 20); ?>vh">
    <div class="sticky top-0 flex h-svh flex-col overflow-hidden">
      <div aria-hidden class="pointer-events-none absolute inset-x-0 top-0 h-40 bg-gradient-to-b from-background via-background/70 to-transparent"></div>
      <div aria-hidden class="pointer-events-none absolute inset-x-0 bottom-0 h-32 bg-gradient-to-t from-background to-transparent"></div>

      <div class="relative z-20 mx-auto w-full max-w-7xl shrink-0 px-4 pt-20 sm:px-6 sm:pt-24">
        <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
          <div class="max-w-2xl">
            <div class="rv">
              <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
                <span class="font-display text-sm font-semibold tracking-normal text-foreground/45">03</span>
                <span aria-hidden class="h-px w-8 bg-foreground/25"></span>
                <?php echo t('sec4.eyebrow', 'Destinations — the reel'); ?>
              </p>
            </div>
            <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-foreground">
              <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('sec4.title', 'Nine stops,'); ?> <span class="text-gradient-sea italic"><?php echo t('sec4.title_em_desktop', 'one tracking shot.'); ?></span></span></span>
            </h2>
            <div class="rv rv-d2">
              <p class="mt-4 text-[15px] leading-relaxed text-muted-foreground sm:text-base"><?php echo t('sec4.sub_desktop', 'Keep scrolling — the corridor pans past you: five island escapes in the Philippines, four heritage, wellness and faith circuits in India.'); ?></p>
            </div>
          </div>
        </div>
      </div>

      <div class="relative flex flex-1 items-center">
        <div class="reel-track flex w-max items-stretch gap-5 px-6 will-change-transform sm:gap-6 sm:px-8" data-reel-track>
          <?php foreach ($destinations as $i => $d): ?>
          <a href="<?php echo e(url('destination.php') . '?slug=' . rawurlencode($d['slug'])); ?>" aria-label="See itineraries including <?php echo e($d['name']); ?>" class="group relative block h-[48svh] min-h-[340px] w-[400px] shrink-0 overflow-hidden rounded-[1.75rem] shadow-lift transition-transform duration-500 hover:-translate-y-1.5">
            <img src="<?php echo e(img_url($d['image'])); ?>" alt="<?php echo e($d['name']); ?>, <?php echo e($countryLabel($d['country'])); ?> — signature destination" class="absolute inset-0 h-full w-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-[1.06]" loading="lazy">
            <div aria-hidden class="absolute inset-0 bg-gradient-to-t from-deep/85 via-deep/20 to-transparent"></div>
            <div aria-hidden class="grain absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
            <span aria-hidden class="absolute right-5 top-3 font-display text-6xl font-semibold text-white/15 transition-colors duration-500 group-hover:text-white/25"><?php echo e(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)); ?></span>
            <span class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full glass-dark px-3 py-1.5 text-[10.5px] font-bold uppercase tracking-[0.14em] text-white">
              <span aria-hidden class="h-1.5 w-1.5 rounded-full <?php echo $countryDot($d['country']); ?>"></span>
              <?php echo e($countryLabel($d['country'])); ?>
            </span>
            <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6">
              <h3 class="text-balance font-display text-[1.6rem] font-semibold leading-tight text-white"><?php echo e($d['name']); ?></h3>
              <div class="mt-2.5 flex flex-wrap gap-1.5">
                <?php foreach (list_of($d['tags']) as $t): ?>
                <span class="rounded-full bg-white/12 px-2.5 py-1 text-[10.5px] font-medium text-white/90 backdrop-blur-sm"><?php echo e($t); ?></span>
                <?php endforeach; ?>
              </div>
              <p class="mt-2 line-clamp-2 text-[13px] leading-relaxed text-white/70"><?php echo e($d['blurb']); ?></p>
            </div>
            <span aria-hidden class="absolute bottom-5 right-5 flex h-11 w-11 translate-y-2 items-center justify-center rounded-full bg-butter text-ink opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">
              <?php echo icon('arrow-up-right', 'h-5 w-5'); ?>
            </span>
          </a>
          <?php endforeach; ?>
          <!-- end plate -->
          <div class="flex h-[48svh] min-h-[320px] w-[300px] shrink-0 flex-col items-center justify-center gap-4 rounded-[1.75rem] border border-dashed border-foreground/15 bg-card/60 px-8 text-center">
            <p class="font-display text-xl font-medium italic text-foreground/70"><?php echo t('sec4.endline', '…and the next scene is yours.'); ?></p>
            <a href="<?php echo e(url('contact.php')); ?>" class="inline-flex min-h-11 items-center gap-2 rounded-full bg-ink px-5 text-[13.5px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
              <?php echo t('sec4.cta', 'Start planning'); ?>
              <?php echo icon('arrow-up-right', 'h-4 w-4'); ?>
            </a>
          </div>
        </div>
      </div>

      <!-- reel progress -->
      <div class="relative z-20 pb-8 pt-4">
        <div class="mx-auto flex items-center justify-center gap-3">
          <span class="font-mono text-[9.5px] tracking-[0.24em] text-foreground/45">REEL</span>
          <span class="relative h-px w-56 overflow-hidden bg-foreground/15">
            <span class="reel-fill absolute inset-y-0 left-0 bg-terracotta" data-reel-fill style="width:0%"></span>
          </span>
        </div>
      </div>
    </div>
  </div>

  <?php /* ---------- mobile / reduced motion: snap carousel ---------- */ ?>
  <div class="py-20 sm:py-24 lg:hidden">
    <div class="mx-auto max-w-7xl px-4 sm:px-6">
      <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
        <div class="max-w-2xl">
          <div class="rv">
            <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
              <span class="font-display text-sm font-semibold tracking-normal text-foreground/45">04</span>
              <span aria-hidden class="h-px w-8 bg-foreground/25"></span>
              <?php echo t('sec4.eyebrow', 'Destinations — the reel'); ?>
            </p>
          </div>
          <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-foreground">
            <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('sec4.title', 'Nine stops,'); ?> <span class="text-gradient-sea italic"><?php echo t('sec4.title_em_mobile', 'one corridor.'); ?></span></span></span>
          </h2>
          <div class="rv rv-d2">
            <p class="mt-4 text-[15px] leading-relaxed text-muted-foreground sm:text-base"><?php echo t('sec4.sub_mobile', 'Five island escapes in the Philippines for Indian travelers — and four heritage, wellness and faith circuits in India built for Filipino travelers. Swipe through the reel.'); ?></p>
          </div>
        </div>
      </div>
    </div>
    <div class="mt-10 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-6 no-scrollbar -mx-4 px-4 sm:-mx-6 sm:px-6">
      <?php foreach ($destinations as $i => $d): ?>
      <a href="<?php echo e(url('destination.php') . '?slug=' . rawurlencode($d['slug'])); ?>" aria-label="See itineraries including <?php echo e($d['name']); ?>" class="group relative block h-[52svh] min-h-[340px] w-[84vw] max-w-[480px] shrink-0 overflow-hidden rounded-[1.75rem] shadow-lift transition-transform duration-500 hover:-translate-y-1.5 sm:w-[440px] snap-center">
        <img src="<?php echo e(img_url($d['image'])); ?>" alt="<?php echo e($d['name']); ?>, <?php echo e($countryLabel($d['country'])); ?> — signature destination" class="absolute inset-0 h-full w-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-[1.06]" loading="lazy">
        <div aria-hidden class="absolute inset-0 bg-gradient-to-t from-deep/85 via-deep/20 to-transparent"></div>
        <div aria-hidden class="grain absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>
        <span aria-hidden class="absolute right-5 top-3 font-display text-6xl font-semibold text-white/15 transition-colors duration-500 group-hover:text-white/25"><?php echo e(str_pad((string) ($i + 1), 2, '0', STR_PAD_LEFT)); ?></span>
        <span class="absolute left-4 top-4 inline-flex items-center gap-2 rounded-full glass-dark px-3 py-1.5 text-[10.5px] font-bold uppercase tracking-[0.14em] text-white">
          <span aria-hidden class="h-1.5 w-1.5 rounded-full <?php echo $countryDot($d['country']); ?>"></span>
          <?php echo e($countryLabel($d['country'])); ?>
        </span>
        <div class="absolute inset-x-0 bottom-0 p-5 sm:p-6">
          <h3 class="text-balance font-display text-[1.6rem] font-semibold leading-tight text-white"><?php echo e($d['name']); ?></h3>
          <div class="mt-2.5 flex flex-wrap gap-1.5">
            <?php foreach (list_of($d['tags']) as $t): ?>
            <span class="rounded-full bg-white/12 px-2.5 py-1 text-[10.5px] font-medium text-white/90 backdrop-blur-sm"><?php echo e($t); ?></span>
            <?php endforeach; ?>
          </div>
          <p class="mt-2 line-clamp-2 text-[13px] leading-relaxed text-white/70"><?php echo e($d['blurb']); ?></p>
        </div>
        <span aria-hidden class="absolute bottom-5 right-5 flex h-11 w-11 translate-y-2 items-center justify-center rounded-full bg-butter text-ink opacity-0 transition-all duration-500 group-hover:translate-y-0 group-hover:opacity-100">
          <?php echo icon('arrow-up-right', 'h-5 w-5'); ?>
        </span>
      </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>
</div>

<?php /* scene seam */ ?>
<div aria-hidden class="relative z-[1] h-20 w-full bg-gradient-to-b from-background to-deep sm:h-24"></div>

<?php /* ============================================================
       05 — CORRIDOR (dark signature section)
============================================================ */ ?>
<div class="cv-auto">
<section id="corridor" class="relative scroll-mt-24 overflow-clip bg-deep py-20 text-deep-foreground sm:py-24 lg:py-28">
  <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
  <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>

  <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div class="max-w-2xl">
        <div class="rv">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">
            <span class="font-display text-sm font-semibold tracking-normal text-white/70">05</span>
            <span aria-hidden class="h-px w-8 bg-white/25"></span>
            <?php echo t('sec5.eyebrow', 'One desk, both directions'); ?>
          </p>
        </div>
        <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-white">
          <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('sec5.title', 'The corridor runs'); ?> <span class="text-gradient-sun italic"><?php echo t('sec5.title_em', 'both ways.'); ?></span></span></span>
        </h2>
        <div class="rv rv-d2">
          <p class="mt-4 text-[15px] leading-relaxed text-white/70 sm:text-base"><?php echo t('sec5.sub', 'Generalist platforms serve this route one card at a time. We are built around it — the visa rules, the flight sequencing, the meals, the money and the WhatsApp thread, in both directions.'); ?></p>
        </div>
      </div>
    </div>

    <div class="stagger relative mt-14 grid gap-5 md:grid-cols-2 md:gap-8">
      <?php foreach ($panels as $pi => $panel): ?>
      <?php if ($pi === 1): ?>
      <!-- center badge -->
      <div aria-hidden class="relative z-10 flex flex-col items-center md:absolute md:left-1/2 md:top-1/2 md:-translate-x-1/2 md:-translate-y-1/2">
        <span class="flex h-16 w-16 items-center justify-center rounded-full bg-butter text-ink shadow-deep ring-4 ring-deep">
          <?php echo icon('arrow-left-right', 'h-6 w-6'); ?>
        </span>
        <span class="mt-3 hidden whitespace-nowrap rounded-full glass-dark px-3 py-1 text-[10px] font-bold uppercase tracking-[0.16em] text-white md:block"><?php echo t('sec5.badge', 'One specialist desk'); ?></span>
      </div>
      <?php endif; ?>
      <div class="rv-item h-full">
        <div class="group relative flex h-full flex-col overflow-hidden rounded-[1.75rem] border border-white/10 bg-white/[0.05] p-6 transition-colors duration-500 hover:border-white/20 sm:p-8">
          <!-- video band -->
          <div class="relative mb-6 h-28 overflow-hidden rounded-2xl border border-white/10 sm:h-32">
            <video data-lazy-video src="<?php echo e(img_url($panel['video'])); ?>" poster="<?php echo e(img_url($panel['image'])); ?>" muted loop playsinline preload="none" aria-hidden="true" class="h-full w-full object-cover"></video>
            <div aria-hidden class="absolute inset-0 bg-gradient-to-t from-deep/60 via-transparent to-transparent"></div>
            <span class="absolute bottom-3 left-3 flex items-center gap-2 font-mono text-[9.5px] tracking-[0.24em] text-white/80">
              <span aria-hidden class="pulse-ring pulse-gold h-1.5 w-1.5 rounded-full bg-butter"></span>
              <?php echo e($panel['videoTag']); ?>
            </span>
          </div>

          <div class="flex items-center gap-4">
            <span class="relative h-14 w-14 shrink-0 overflow-hidden rounded-full border-2 border-butter/60">
              <img src="<?php echo e(img_url($panel['thumb'] ?? $panel['image'])); ?>" alt="<?php echo e($panel['title'] . ' ' . $panel['sub']); ?>" class="h-full w-full object-cover" loading="lazy">
            </span>
            <div>
              <h3 class="font-display text-xl font-semibold text-white"><?php echo e($panel['title']); ?></h3>
              <p class="mt-0.5 text-[12px] uppercase tracking-[0.14em] text-butter"><?php echo e($panel['sub']); ?></p>
            </div>
          </div>

          <ul class="mt-6 flex flex-col gap-3">
            <?php foreach ($panel['bullets'] as $b): ?>
            <li class="flex items-start gap-3 text-[14px] leading-relaxed text-white/80">
              <?php echo icon('check', 'mt-0.5 h-4 w-4 shrink-0 text-butter'); ?>
              <span><?php echo e($b); ?></span>
            </li>
            <?php endforeach; ?>
          </ul>

          <div class="mt-auto pt-6">
            <a href="<?php echo e(url($panel['href'])); ?>" class="inline-flex min-h-11 items-center gap-2 text-[13.5px] font-semibold text-butter transition-colors hover:text-butter/85">
              <?php echo e($panel['linkLabel']); ?>
              <?php echo icon('arrow-down', 'h-4 w-4 transition-transform duration-300 group-hover:translate-y-0.5'); ?>
            </a>
          </div>
        </div>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="rv rv-d2 mt-14">
      <div class="rounded-[1.75rem] border border-white/10 bg-white/[0.04] px-6 py-5 sm:px-8">
        <svg viewBox="0 0 800 80" role="img" aria-label="Route line linking Delhi (DEL) and Manila (MNL)" class="h-auto w-full">
          <path d="M60 40 C 220 14, 580 66, 740 40" fill="none" stroke="currentColor" stroke-width="1.5" stroke-dasharray="4 8" stroke-linecap="round" class="dash-flow text-butter/70"></path>
          <circle cx="60" cy="40" r="4" fill="currentColor" class="text-butter"></circle>
          <circle cx="740" cy="40" r="4" fill="currentColor" class="text-butter"></circle>
          <text x="60" y="64" text-anchor="middle" font-size="11" font-weight="700" letter-spacing="3" fill="currentColor" class="text-butter/80">DEL</text>
          <text x="740" y="64" text-anchor="middle" font-size="11" font-weight="700" letter-spacing="3" fill="currentColor" class="text-butter/80">MNL</text>
        </svg>
        <ul class="mt-4 flex flex-wrap items-center justify-center gap-x-8 gap-y-2 text-[12px] text-white/55">
          <li><?php echo t('sec5.route1', 'Non-stop Delhi ⇄ Manila since Oct 2025'); ?></li>
          <li><?php echo t('sec5.route2', 'One-stop southern routings via CEB'); ?></li>
          <li><?php echo t('sec5.route3', 'Domestic island hops sequenced for you'); ?></li>
        </ul>
      </div>
    </div>
  </div>
</section>
</div>

<?php /* scene seam */ ?>
<div aria-hidden class="relative z-[1] h-20 w-full bg-gradient-to-b from-deep to-background sm:h-24"></div>

<?php /* ============================================================
       06 — SIGNATURE ITINERARIES (tours) + day-by-day bottom sheets
============================================================ */ ?>
<div class="cv-auto">
<section id="itineraries" class="relative scroll-mt-24 overflow-clip py-20 sm:py-24 lg:py-28">
  <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div class="max-w-2xl">
        <div class="rv">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
            <span class="font-display text-sm font-semibold tracking-normal text-foreground/45">05</span>
            <span aria-hidden class="h-px w-8 bg-foreground/25"></span>
            <?php echo t('sec6.eyebrow', 'Signature itineraries'); ?>
          </p>
        </div>
        <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-foreground">
          <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('sec6.title', 'Five journeys, planned'); ?> <span class="text-gradient-sea italic"><?php echo t('sec6.title_em', 'day-by-day.'); ?></span></span></span>
        </h2>
        <div class="rv rv-d2">
          <p class="mt-4 text-[15px] leading-relaxed text-muted-foreground sm:text-base"><?php echo t('sec6.sub', 'Every package ships with a ground-execution sheet — timings, routes, transports, stays, meals and local ops notes. Honest from-pricing, no forced enquiries.'); ?></p>
        </div>
      </div>
      <div class="rv rv-d3 shrink-0">
        <p class="inline-flex items-center gap-2 rounded-full border border-foreground/12 bg-card px-4 py-2 text-[11.5px] font-semibold text-foreground/60 shadow-soft">
          <?php echo icon('shield', 'h-3.5 w-3.5 text-lagoon'); ?>
          <?php echo t('sec6.flights_badge', 'International flights billed at actuals'); ?>
        </p>
      </div>
    </div>

    <div class="stagger mt-12 flex snap-x snap-mandatory gap-5 overflow-x-auto pb-4 no-scrollbar -mx-4 px-4 sm:-mx-6 sm:px-6 lg:mx-0 lg:grid lg:grid-cols-2 lg:overflow-visible lg:px-0 xl:grid-cols-3 lg:pb-0">
      <?php $nTours = count($tours); foreach ($tours as $idx => $t):
        $tourUrl = url('tour.php?slug=' . urlencode($t['slug']));
        $tourDays = tour_days($t['days']);
        /* UX-49: show only the first 2-3 day summaries on the card, not the
           full itinerary. The full day-by-day ops sheet lives on tour.php. */
        $summaryDays = array_slice($tourDays, 0, 3);
      ?>
      <div class="rv-item min-w-[86%] snap-center sm:min-w-[380px] lg:min-w-0<?php echo $idx === $nTours - 1 ? ' lg:col-span-2 xl:col-span-1' : ''; ?>">
        <article class="flex h-full flex-col overflow-hidden rounded-[1.75rem] border border-foreground/8 bg-card shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift">
          <a href="<?php echo e($tourUrl); ?>" aria-label="Open the full day-by-day plan for <?php echo e($t['title']); ?>" class="group relative block aspect-[16/10] w-full overflow-hidden">
            <img src="<?php echo e(img_url($t['image'])); ?>" alt="<?php echo e($t['title']); ?> — <?php echo e($t['direction'] === 'Philippines → India' ? 'Philippines to India' : 'India to Philippines'); ?> itinerary cover image showing a signature scene from this route" class="absolute inset-0 h-full w-full object-cover transition-transform duration-[1200ms] ease-out group-hover:scale-[1.06]" loading="lazy">
            <div class="absolute left-3 top-3 flex flex-wrap items-center gap-1.5">
              <span class="rounded-full glass-dark px-3 py-1.5 text-[10px] font-bold uppercase tracking-[0.12em] text-white"><?php echo e($t['direction'] === 'Philippines → India' ? 'PH → India' : 'India → PH'); ?></span>
              <span class="rounded-full glass-dark px-3 py-1.5 text-[10px] font-bold tracking-[0.12em] text-butter"><?php echo e($t['nights']); ?></span>
            </div>
            <div class="absolute bottom-3 left-3 rounded-full glass-light px-3.5 py-1.5 text-[12px] font-bold text-ink" data-price-inr="<?php echo e((int) $t['price_inr']); ?>"><?php echo t('tour.from', 'from'); ?> <?php echo e(inr($t['price_inr'])); ?> <?php echo t('tour.per_person', '/ person · land package'); ?></div>
          </a>

          <div class="flex flex-1 flex-col p-5 sm:p-6">
            <h3 class="font-display text-[1.3rem] font-semibold leading-snug text-ink"><?php echo e($t['title']); ?></h3>
            <p class="mt-2 text-[13.5px] leading-relaxed text-muted-foreground"><?php echo e($t['tagline']); ?></p>
            <div class="mt-4 flex flex-wrap gap-1.5">
              <?php foreach (array_slice(list_of($t['highlights']), 0, 4) as $h): ?>
              <span class="rounded-full bg-sea px-2.5 py-1 text-[10.5px] font-semibold text-foreground/70"><?php echo e($h); ?></span>
              <?php endforeach; ?>
            </div>

            <?php /* UX-49: 2-3 key day summary (no full itinerary on the homepage) */ ?>
            <?php if ($summaryDays): ?>
            <ul class="mt-4 flex flex-col gap-1 text-[12px] leading-relaxed text-foreground/70">
              <?php foreach ($summaryDays as $sd): ?>
              <li class="flex items-start gap-2">
                <span class="mt-0.5 flex h-5 w-5 shrink-0 items-center justify-center rounded-md bg-ink text-[10px] font-bold text-white"><?php echo e($sd['day'] ?? '·'); ?></span>
                <span class="min-w-0"><?php echo e(excerpt((string) ($sd['activity'] ?? ''), 90)); ?></span>
              </li>
              <?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <div class="mt-auto pt-5">
              <p class="text-[10px] font-bold uppercase tracking-[0.16em] text-foreground/40"><?php echo e($t['segment']); ?></p>
              <a href="<?php echo e($tourUrl); ?>" class="mt-3 flex h-12 w-full items-center justify-center gap-2 rounded-full bg-ink text-[14px] font-semibold text-white transition-all duration-300 hover:bg-terracotta active:scale-[0.98]">
                <?php echo icon('calendar-range', 'h-4 w-4'); ?>
                <?php echo t('tour.view_full_itin', 'View full itinerary'); ?>
              </a>
            </div>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="rv rv-d2">
      <p class="mt-8 text-center text-[12.5px] leading-relaxed text-muted-foreground"><?php echo t('sec6.footnote', 'All ground packages include stays, private transfers, guided days and listed meals · international flights at actuals · the full day-by-day ops sheet is shared before departure.'); ?></p>
    </div>
  </div>
</section>
</div>

<?php /* ============================================================
       07 — TRAVEL INFO HUB (services)
============================================================ */ ?>
<div class="cv-auto">
<section id="travel-info" class="relative scroll-mt-24 overflow-clip py-20 sm:py-24 lg:py-28">
  <div aria-hidden class="absolute inset-0 bg-gradient-to-b from-sand/50 via-background to-background"></div>

  <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div class="max-w-2xl">
        <div class="rv">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
            <span class="font-display text-sm font-semibold tracking-normal text-foreground/45">06</span>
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
    </div>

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
              <?php echo t('sec7.ask_wa', 'Ask on WhatsApp'); ?>
              <?php echo icon('arrow-up-right', 'h-3.5 w-3.5'); ?>
            </a>
          </div>
        </article>
      </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
</div>

<?php /* ============================================================
       08 — WHY A SPECIALIST (comparison + testimonials)
============================================================ */ ?>
<div class="cv-auto">
<section id="why-us" class="relative scroll-mt-24 overflow-clip py-20 sm:py-24 lg:py-28">
  <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div class="max-w-2xl">
        <div class="rv">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
            <span class="font-display text-sm font-semibold tracking-normal text-foreground/45">07</span>
            <span aria-hidden class="h-px w-8 bg-foreground/25"></span>
            <?php echo t('sec8.eyebrow', 'Why a specialist'); ?>
          </p>
        </div>
        <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-foreground">
          <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('sec8.title', 'Built for one corridor,'); ?> <span class="text-gradient-sea italic"><?php echo t('sec8.title_em', 'not a hundred.'); ?></span></span></span>
        </h2>
        <div class="rv rv-d2">
          <p class="mt-4 text-[15px] leading-relaxed text-muted-foreground sm:text-base"><?php echo t('sec8.sub', 'The honest difference between booking the corridor through a generalist platform and booking it through the desk that only does this route.'); ?></p>
        </div>
      </div>
    </div>

    <div class="rv rv-d2 mt-12">
      <div class="overflow-hidden rounded-[1.75rem] border border-foreground/8 bg-card shadow-soft">
        <div class="hidden md:grid md:grid-cols-[0.5fr_1fr_1fr]">
          <p class="flex items-center px-6 py-4 text-[12px] font-bold uppercase tracking-[0.14em] text-foreground/45"><?php echo t('sec8.col_matters', 'What matters'); ?></p>
          <p class="flex items-center gap-2 px-6 py-4 text-[12px] font-bold uppercase tracking-[0.14em] text-foreground/45"><?php echo t('sec8.col_ota', 'Generic OTA platforms'); ?></p>
          <p class="flex items-center gap-2 bg-mint/35 px-6 py-4 text-[12px] font-bold uppercase tracking-[0.14em] text-ink">
            <span class="flex h-6 w-6 items-center justify-center rounded-md bg-ink text-butter"><?php echo icon('plane', 'h-3.5 w-3.5'); ?></span>
            <?php echo e(brand()); ?>
          </p>
        </div>

        <?php foreach ($compRows as $row): ?>
        <div class="border-t border-foreground/8">
          <div class="px-5 py-4 md:hidden">
            <p class="text-[11px] font-bold uppercase tracking-[0.14em] text-foreground/45"><?php echo e($row['dimension']); ?></p>
            <div class="mt-2 flex items-start gap-2.5 rounded-xl bg-sand/60 p-3.5 text-[13px] leading-relaxed text-muted-foreground">
              <?php echo icon('x', 'mt-0.5 h-4 w-4 shrink-0 text-foreground/35'); ?>
              <span><?php echo e($row['ota']); ?></span>
            </div>
            <div class="mt-2 flex items-start gap-2.5 rounded-xl bg-mint/50 p-3.5 text-[13px] font-medium leading-relaxed text-foreground">
              <?php echo icon('badge', 'mt-0.5 h-4 w-4 shrink-0 text-whatsapp'); ?>
              <span><?php echo e($row['us']); ?></span>
            </div>
          </div>
          <div class="hidden md:grid md:grid-cols-[0.5fr_1fr_1fr] md:divide-x md:divide-foreground/8">
            <p class="px-6 py-4 text-[13px] font-semibold text-ink"><?php echo e($row['dimension']); ?></p>
            <div class="flex items-start gap-2.5 px-6 py-4 text-[13px] leading-relaxed text-muted-foreground">
              <?php echo icon('x', 'mt-0.5 h-4 w-4 shrink-0 text-foreground/35'); ?>
              <span><?php echo e($row['ota']); ?></span>
            </div>
            <div class="flex items-start gap-2.5 bg-mint/25 px-6 py-4 text-[13px] font-medium leading-relaxed text-foreground">
              <?php echo icon('badge', 'mt-0.5 h-4 w-4 shrink-0 text-whatsapp'); ?>
              <span><?php echo e($row['us']); ?></span>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
    </div>

    <div class="rv rv-d2 mt-14">
      <p class="text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta"><?php echo t('sec8.from_corridor', 'From the corridor'); ?></p>
      <div class="stagger mt-6 grid gap-5 md:grid-cols-3">
        <?php foreach ($testis as $tst): ?>
        <div class="rv-item h-full">
          <article class="flex h-full flex-col rounded-[1.75rem] border border-foreground/8 bg-sand/70 p-6 shadow-soft transition-all duration-500 hover:-translate-y-1.5 hover:shadow-lift">
            <?php echo icon('quote', 'h-5 w-5 text-terracotta/60'); ?>
            <blockquote class="mt-3 font-display text-[15.5px] italic leading-relaxed text-foreground/85"><?php echo e($tst['quote']); ?></blockquote>
            <footer class="mt-auto pt-5">
              <p class="text-[13.5px] font-semibold text-ink"><?php echo e($tst['name']); ?></p>
              <p class="text-[11.5px] text-muted-foreground"><?php echo e($tst['meta']); ?></p>
            </footer>
          </article>
        </div>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</section>
</div>

<?php /* scene seam */ ?>
<div aria-hidden class="relative z-[1] h-20 w-full bg-gradient-to-b from-background to-deep sm:h-24"></div>

<?php /* ============================================================
       09 — CORPORATE & MICE (dark B2B)
============================================================ */ ?>
<div class="cv-auto">
<section id="corporate" class="relative scroll-mt-24 overflow-clip bg-deep py-20 text-deep-foreground sm:py-24 lg:py-28">
  <div aria-hidden class="aurora-dark pointer-events-none absolute inset-0"></div>
  <div aria-hidden class="grain pointer-events-none absolute inset-0 opacity-[0.06] mix-blend-overlay"></div>

  <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div class="max-w-2xl">
        <div class="rv">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-butter">
            <span class="font-display text-sm font-semibold tracking-normal text-white/70">09</span>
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
</div>

<?php /* scene seam */ ?>
<div aria-hidden class="relative z-[1] h-20 w-full bg-gradient-to-b from-deep to-background sm:h-24"></div>

<?php /* ============================================================
       10 — FAQs (two-column accordion)
============================================================ */ ?>
<div class="cv-auto">
<section id="faq" class="relative scroll-mt-24 overflow-clip py-20 sm:py-24 lg:py-28">
  <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div class="max-w-2xl">
        <div class="rv">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
            <span class="font-display text-sm font-semibold tracking-normal text-foreground/45">08</span>
            <span aria-hidden class="h-px w-8 bg-foreground/25"></span>
            <?php echo t('sec10.eyebrow', 'FAQs'); ?>
          </p>
        </div>
        <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-foreground">
          <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('sec10.title', 'Straight answers,'); ?> <span class="text-gradient-sea italic"><?php echo t('sec10.title_em', 'no fine print.'); ?></span></span></span>
        </h2>
        <div class="rv rv-d2">
          <p class="mt-4 text-[15px] leading-relaxed text-muted-foreground sm:text-base"><?php echo t('sec10.sub', 'The questions Indian and Filipino travelers actually ask us — visa rules, costs, meals and how support works.'); ?></p>
        </div>
      </div>
    </div>

    <div class="mt-12 grid gap-x-8 gap-y-2 lg:grid-cols-2">
      <?php foreach ($faqColumns as $colIndex => $column): ?>
      <div class="faq-acc w-full" data-acc>
        <?php foreach ($column as $fi => $f): ?>
        <div class="acc-item border-b border-foreground/8" data-acc-item>
          <button type="button" class="acc-trigger flex w-full items-center justify-between gap-4 py-4 text-left text-[15px] font-semibold text-ink transition-colors hover:text-terracotta" aria-expanded="false" data-acc-trigger>
            <span><?php echo e($f['question']); ?></span>
            <span class="acc-chevron flex h-5 w-5 shrink-0 items-center justify-center text-muted-foreground transition-transform duration-300"><?php echo icon('chevron-down', 'h-4 w-4'); ?></span>
          </button>
          <div class="acc-content grid transition-[grid-template-rows] duration-300" data-acc-content style="grid-template-rows:0fr">
            <div class="overflow-hidden">
              <p class="pb-4 text-[14px] leading-relaxed text-muted-foreground"><?php echo e($f['answer']); ?></p>
            </div>
          </div>
        </div>
        <?php endforeach; ?>
      </div>
      <?php endforeach; ?>
    </div>

    <div class="rv rv-d2 mt-10 flex justify-center">
      <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" class="inline-flex min-h-12 items-center gap-2.5 rounded-full border border-foreground/15 bg-card px-6 text-[14px] font-semibold text-ink shadow-soft transition-all duration-300 hover:-translate-y-0.5 hover:border-foreground/30 active:scale-[0.98]">
        <?php echo icon('message-circle', 'h-4.5 w-4.5 text-whatsapp'); ?>
        <?php echo t('sec10.still_curious', 'Still curious? Ask us on WhatsApp'); ?>
      </a>
    </div>
  </div>
</section>
</div>

<?php /* ============================================================
       11 — ENQUIRY SECTION (contact panel + form → DB)
============================================================ */ ?>
<div class="cv-auto">
<section id="enquire" class="relative scroll-mt-24 overflow-clip py-20 sm:py-24 lg:py-28">
  <div aria-hidden class="absolute inset-0 bg-gradient-to-b from-peach/35 via-background to-background"></div>

  <div class="relative mx-auto max-w-7xl px-4 sm:px-6">
    <div class="flex flex-col gap-6 md:flex-row md:items-end md:justify-between">
      <div class="max-w-2xl">
        <div class="rv">
          <p class="flex items-center gap-3 text-[11px] font-bold uppercase tracking-[0.22em] text-terracotta">
            <span class="font-display text-sm font-semibold tracking-normal text-foreground/45">09</span>
            <span aria-hidden class="h-px w-8 bg-foreground/25"></span>
            <?php echo t('sec11.eyebrow', 'Start planning'); ?>
          </p>
        </div>
        <h2 class="mt-4 font-display text-[clamp(1.9rem,4.4vw,3.15rem)] font-medium leading-[1.08] text-foreground">
          <span class="hl-mask block overflow-hidden pb-[0.08em]"><span class="hl-slide block will-change-transform"><?php echo t('sec11.title', 'Tell us where you&rsquo;re'); ?> <span class="text-gradient-sea italic"><?php echo t('sec11.title_em', 'dreaming of.'); ?></span></span></span>
        </h2>
        <div class="rv rv-d2">
          <p class="mt-4 text-[15px] leading-relaxed text-muted-foreground sm:text-base"><?php echo t('sec11.sub', 'One short form — or one WhatsApp message. You get a real trip designer in the same thread, from first idea to your flight home.'); ?></p>
        </div>
      </div>
    </div>

    <div class="mt-12 grid gap-8 lg:grid-cols-[0.9fr_1.1fr] lg:gap-12">
      <!-- LEFT — contact panel -->
      <div class="rv flex flex-col gap-4">
        <a href="<?php echo e(wa_link()); ?>" target="_blank" rel="noopener noreferrer" class="flex min-h-[76px] items-center gap-4 rounded-[1.75rem] bg-whatsapp p-5 text-whatsapp-foreground shadow-lift transition-all duration-300 hover:-translate-y-1 active:scale-[0.98]">
          <span class="flex h-12 w-12 shrink-0 items-center justify-center rounded-2xl bg-white/20"><?php echo icon('message-circle', 'h-6 w-6'); ?></span>
          <span class="flex flex-col">
            <span class="text-[15.5px] font-bold"><?php echo t('enq.chat_designer', 'Chat on WhatsApp'); ?></span>
            <span class="text-[12.5px] text-whatsapp-foreground/85"><?php echo t('enq.chat_sub', 'Typical reply within working hours, same thread throughout'); ?></span>
          </span>
        </a>

        <div class="flex min-h-[64px] items-center gap-4 rounded-2xl border border-foreground/10 bg-card p-4 shadow-soft">
          <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sea text-lagoon"><?php echo icon('phone', 'h-4.5 w-4.5'); ?></span>
          <div class="flex flex-col">
            <a href="tel:+<?php echo e($waNumber); ?>" class="w-fit text-[14px] font-semibold text-ink transition-colors hover:text-terracotta"><?php echo e($phoneDisp); ?></a>
            <span class="text-[11px] text-muted-foreground"><?php echo t('enq.call_line', 'Call / WhatsApp — 24/7 line while travelling'); ?></span>
          </div>
        </div>

        <div class="flex min-h-[64px] items-center gap-4 rounded-2xl border border-foreground/10 bg-card p-4 shadow-soft">
          <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-sea text-lagoon"><?php echo icon('mail', 'h-4.5 w-4.5'); ?></span>
          <div class="flex flex-col">
            <a href="mailto:<?php echo e($emailAddr); ?>" class="w-fit text-[14px] font-semibold text-ink transition-colors hover:text-terracotta"><?php echo e($emailAddr); ?></a>
            <span class="text-[11px] text-muted-foreground"><?php echo t('enq.mail_line', 'For itineraries, invoices and RFPs'); ?></span>
          </div>
        </div>

        <div class="rounded-2xl border border-foreground/8 bg-sand/70 p-4">
          <p class="text-[12.5px] leading-relaxed text-foreground/70">
            <?php echo icon('map-pin', 'mr-1.5 inline h-3.5 w-3.5 -translate-y-px text-lagoon'); ?>
            <?php echo e($desksLine); ?>
          </p>
        </div>
      </div>

      <!-- RIGHT — the form -->
      <div class="rv rv-d2">
        <div class="rounded-[1.75rem] border border-foreground/10 bg-card p-6 shadow-lift sm:p-8">
          <h3 class="font-display text-lg font-semibold text-ink"><?php echo t('enq.form_title', 'Get a custom itinerary'); ?></h3>
          <p class="mt-1 text-[12.5px] text-muted-foreground"><?php echo t('enq.required_note', 'Fields marked * are required.'); ?></p>

          <form novalidate id="enquiryForm" class="mt-6 flex flex-col">
            <div class="grid gap-4 sm:grid-cols-2">
              <div class="flex flex-col gap-1.5">
                <label for="enq-name" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.name', 'Full name'); ?> <span aria-hidden class="text-terracotta">*</span></label>
                <input id="enq-name" name="name" autocomplete="name" placeholder="e.g. Meera Krishnan" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="name"></p>
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="enq-email" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.email', 'Email'); ?> <span aria-hidden class="text-terracotta">*</span></label>
                <input id="enq-email" name="email" type="email" autocomplete="email" placeholder="you@example.com" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="email"></p>
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="enq-phone" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.phone', 'WhatsApp number'); ?> <span aria-hidden class="text-terracotta">*</span></label>
                <div class="flex gap-2">
                  <select id="enq-country-code" name="phoneCountryCode" autocomplete="tel-country-code" class="enq-input h-11 enq-cc-select rounded-xl border border-foreground/15 bg-background px-2 text-[13.5px] outline-none transition-colors focus:border-lagoon">
                    <option value="+91" selected>India (+91)</option>
                    <option value="+63">Philippines (+63)</option>
                    <option value="+">Other</option>
                  </select>
                  <input id="enq-phone" name="phone" type="tel" autocomplete="tel" required placeholder="98765 43210" class="enq-input h-11 w-full flex-1 min-w-0 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                </div>
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="phone"></p>
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="enq-budget" class="text-[12px] font-semibold text-foreground/70">Budget band <span aria-hidden class="text-foreground/40">(per person)</span></label>
                <select id="enq-budget" name="budgetBand" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                  <option value="" selected>— Select budget band —</option>
                  <option value="under_1l">Under ₹1,00,000 per person</option>
                  <option value="1l_2l">₹1,00,000 – ₹2,00,000 per person</option>
                  <option value="2l_3l">₹2,00,000 – ₹3,00,000 per person</option>
                  <option value="above_3l">Above ₹3,00,000 per person</option>
                  <option value="not_sure">Not sure yet — please advise</option>
                </select>
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="budgetBand"></p>
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="enq-origin" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.origin', 'Origin city'); ?></label>
                <input id="enq-origin" name="originCity" autocomplete="address-level2" placeholder="Delhi, Mumbai, Manila …" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="originCity"></p>
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="enq-destination" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.destination', 'Destination'); ?></label>
                <input id="enq-destination" name="destination" placeholder="Palawan, Kerala …" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="destination"></p>
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="enq-month" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.month', 'Travel month'); ?></label>
                <input id="enq-month" name="travelMonth" maxlength="20" placeholder="e.g. March 2027" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="travelMonth"></p>
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="enq-travelers" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.travelers', 'Travelers'); ?></label>
                <input id="enq-travelers" name="travelers" type="number" min="1" max="200" step="1" inputmode="numeric" placeholder="2" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="travelers"></p>
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="enq-trip-type" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.trip_type', 'Trip type'); ?></label>
                <select id="enq-trip-type" name="tripType" class="enq-input h-11 rounded-xl border border-foreground/15 bg-background px-3 text-[14px] outline-none transition-colors focus:border-lagoon">
                  <?php foreach ($tripTypes as $val => $label): ?>
                  <option value="<?php echo e($val); ?>"<?php echo $val === 'LEISURE' ? ' selected' : ''; ?>><?php echo e($label); ?></option>
                  <?php endforeach; ?>
                </select>
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="tripType"></p>
              </div>

              <div class="flex flex-col gap-1.5 sm:col-span-2">
                <label for="enq-message" class="text-[12px] font-semibold text-foreground/70"><?php echo t('enq.message', 'Message'); ?></label>
                <textarea id="enq-message" name="message" rows="4" maxlength="2000" placeholder="Rough dates, trip style, anything we should know — veg/Jain meals, kids, celebrations …" class="enq-input rounded-xl border border-foreground/15 bg-background px-3 py-2 text-[14px] outline-none transition-colors focus:border-lagoon"></textarea>
                <p class="field-error mt-1 hidden text-[11.5px] font-medium text-destructive" data-error-for="message"></p>
              </div>
            </div>

            <input type="hidden" name="csrf_token" value="<?php echo e(csrf_token()); ?>">

            <!-- UX-15: flexible dates checkbox -->
            <label class="mt-2 flex items-start gap-2.5 rounded-xl border border-foreground/10 bg-background/50 px-3 py-2.5 text-[12.5px] leading-relaxed text-muted-foreground">
              <input type="checkbox" name="flexibleDates" value="1" class="mt-0.5 h-4 w-4 shrink-0 rounded border-foreground/30 accent-lagoon">
              <span>My travel dates are flexible — I am open to alternative windows if pricing or weather is better.</span>
            </label>

            <!-- UX-07: consent checkbox (DPDP Act aligned) -->
            <label class="mt-2 flex items-start gap-2.5 rounded-xl border border-foreground/10 bg-background/50 px-3 py-2.5 text-[12.5px] leading-relaxed text-muted-foreground">
              <input type="checkbox" name="consent" value="1" required class="mt-0.5 h-4 w-4 shrink-0 rounded border-foreground/30 accent-lagoon">
              <span>I agree to be contacted about my enquiry and have read the <a href="<?php echo e(url('privacy.php')); ?>" class="text-lagoon underline hover:text-lagoon/80">Privacy Policy</a>. My data is used only to plan my trip.</span>
            </label>

            <button type="submit" id="enqSubmit" class="mt-2 flex min-h-[52px] w-full items-center justify-center gap-2.5 rounded-2xl bg-ink text-[15px] font-semibold text-white shadow-lift transition-all duration-300 hover:-translate-y-0.5 hover:bg-terracotta active:scale-[0.98] disabled:opacity-60">
              <?php echo icon('send', 'h-4 w-4'); ?>
              <?php echo t('enq.submit', 'Send my enquiry'); ?>
            </button>

            <p class="mt-2 text-center text-[11px] text-muted-foreground"><?php echo t('enq.no_spam', 'No spam, no forced calls — one designer replies in one thread.'); ?></p>
          </form>
        </div>
      </div>
    </div>
  </div>
</section>
</div>

</main>

  <?php /* UX-49: full day-by-day bottom sheets removed from the homepage.
           The cards now link to tour.php?slug=… where the complete ops sheet
           lives — reducing homepage page weight and removing ~500 lines of
           duplicate DOM that was hidden until a button was clicked. */ ?>

<?php require ROOT_PATH . '/includes/footer.php'; ?>
