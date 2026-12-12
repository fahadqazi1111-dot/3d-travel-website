<?php
/**
 * Shared <head> + body open.
 * Vars (optional, set before include):
 *   $pageTitle, $pageDesc, $preloadHero (bool), $navMode ('home'|'pages'),
 *   $canonicalPath (string, optional — overrides auto detection for canonical),
 *   $schemaJsonLd (string, optional — extra JSON-LD blocks to emit),
 *   $hreflangPath (string, optional — page path without query, for hreflang)
 */
if (!defined('ROOT_PATH')) {
    require_once dirname(__DIR__) . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';
require_once ROOT_PATH . '/includes/content.php';
require_once ROOT_PATH . '/includes/verification-log.php';

/* Dynamic HTML ko kabhi cache mat karo (browser + LiteSpeed/CDN).
   Iske bina language switch (?lang=en/hi/tl) par purana cached page
   dikh sakta hai aur purani tooti hui asset response bhi chipakti hai. */
if (!headers_sent()) {
    header('Cache-Control: no-cache, must-revalidate, max-age=0');
    header('X-LiteSpeed-Cache-Control: no-cache');
    header('Vary: Cookie');
}

$navMode   = $navMode ?? 'home';
$pageTitle = $pageTitle ?? (brand() . ' — ' . setting('brand_tagline', 'India ⇄ Philippines Travel Specialist'));
$pageDesc  = $pageDesc ?? 'The specialist travel brand for the India–Philippines corridor in both directions: visa-free Philippines packages from India (14-day visa-free entry, non-stop Delhi–Manila since Oct 2025), Kerala Ayurveda wellness retreats for Filipino travelers, honeymoons, island-hopping and corporate MICE. INR pricing, vegetarian/Jain meals, WhatsApp-first support.';
$preloadHero = $preloadHero ?? false;

/* UX-44 / UX-47: canonical URL — clean URL form when available.
   $canonicalPath lets a page explicitly choose (e.g. tour.php passes
   'tours/manila-boracay'). Otherwise we compute from the script + query. */
$scriptName = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
$hreflangPath = $hreflangPath ?? '';
if ($hreflangPath === '') {
    /* Auto-detect a sensible canonical path from the script + slug. */
    $slug = isset($_GET['slug']) ? trim((string) $_GET['slug']) : '';
    if ($scriptName === 'tour.php' && $slug !== '') {
        $hreflangPath = 'tours/' . $slug;
    } elseif ($scriptName === 'destination.php' && $slug !== '') {
        $hreflangPath = 'destinations/' . $slug;
    } elseif (preg_match('/^guide-(.+)\.php$/', $scriptName, $m)) {
        $hreflangPath = 'guides/' . $m[1];
    } else {
        /* Strip query string, keep just the script basename (clean URLs
           handled at the router level; canonical reflects the actual page). */
        $hreflangPath = preg_replace('/\.php$/', '', $scriptName);
        if ($hreflangPath === 'index' || $hreflangPath === '') {
            $hreflangPath = '';
        }
    }
}
/* Full canonical URL. */
$canonicalUrl = rtrim(BASE_URL, '/') . '/' . ltrim($hreflangPath, '/');
if ($hreflangPath === '') {
    $canonicalUrl = rtrim(BASE_URL, '/') . '/';
}

/* UX-53: hreflang — alternate URLs for each locale.
   Path-based: /hi/… /tl/… — router rewrites these to set the cookie. */
$hostScheme = (isset($_SERVER['HTTPS']) ? 'https' : 'http') . '://' . ($_SERVER['HTTP_HOST'] ?? 'localhost');
$cleanPath  = $hreflangPath;
$altEn = rtrim(BASE_URL, '/') . '/' . ltrim($cleanPath, '/');
if ($cleanPath === '') { $altEn = rtrim(BASE_URL, '/') . '/'; }
$altHi = rtrim(BASE_URL, '/') . '/hi/' . ltrim($cleanPath, '/');
$altTl = rtrim(BASE_URL, '/') . '/tl/' . ltrim($cleanPath, '/');

/* UX-50: performance budget — Core Web Vitals targets. */
$perfBudget = 'LCP<=2.5s; INP<=200ms; CLS<=0.1; JS<=180kb-gzipped-css-critical; LCP-target=hero-poster-or-flight-sprite';

/* UX-35: last verified date string (for meta + schema). */
$verifiedDate = verification_last_date();
?>
<!DOCTYPE html>
<html lang="<?php echo e(current_lang()); ?>">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#0E2F3A">
<title><?php echo e($pageTitle); ?></title>
<meta name="description" content="<?php echo e($pageDesc); ?>">
<meta property="og:title" content="<?php echo e($pageTitle); ?>">
<meta property="og:description" content="<?php echo e($pageDesc); ?>">
<meta property="og:type" content="website">
<meta property="og:image" content="<?php echo e((isset($_SERVER['HTTPS'])?'https://':'http://').$_SERVER['HTTP_HOST'].url('assets/img/hero-el-nido.webp')); ?>">
<meta property="og:url" content="<?php echo e($canonicalUrl); ?>">
<meta name="twitter:card" content="summary_large_image">
<?php /* UX-47: canonical — clean URL form */ ?>
<link rel="canonical" href="<?php echo e($canonicalUrl); ?>">
<?php /* UX-53: hreflang alternate URLs (en / hi / fil) */ ?>
<link rel="alternate" hreflang="en" href="<?php echo e($altEn); ?>">
<link rel="alternate" hreflang="hi" href="<?php echo e($altHi); ?>">
<link rel="alternate" hreflang="fil" href="<?php echo e($altTl); ?>">
<link rel="alternate" hreflang="x-default" href="<?php echo e($altEn); ?>">
<?php if ($verifiedDate !== ''): ?>
<meta name="verified-on" content="<?php echo e($verifiedDate); ?>">
<?php endif; ?>
<?php /* UX-50: performance budget — Core Web Vitals targets */ ?>
<meta name="perf-budget" content="<?php echo e($perfBudget); ?>">
<!-- Favicon = site logo (plane on terracotta) — v2 cache-busted -->
<link rel="icon" type="image/svg+xml" href="<?php echo e(url('assets/img/favicon.svg')); ?>?v=2">
<link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(url('assets/img/favicon-32.png')); ?>?v=2">
<link rel="icon" type="image/png" sizes="192x192" href="<?php echo e(url('assets/img/favicon-192.png')); ?>?v=2">
<link rel="shortcut icon" type="image/x-icon" href="<?php echo e(url('favicon.ico')); ?>?v=2">
<link rel="apple-touch-icon" sizes="180x180" href="<?php echo e(url('assets/img/apple-touch-icon.png')); ?>?v=2">
<meta name="apple-mobile-web-app-title" content="<?php echo e(brand()); ?>">
<?php if ($preloadHero): ?>
<?php if (hero_engine_file() !== ''): ?>
<link rel="modulepreload" href="<?php echo e(url('assets/travora/' . hero_engine_file()) . '?v=' . asset_v('assets/travora/' . hero_engine_file())); ?>" fetchpriority="high">
<?php endif; ?>
<?php if (hero_style() === 'cinematic'): ?>
<link rel="preload" as="image" href="<?php echo e(url('assets/hero-pano/flight-poster.jpg')); ?>" fetchpriority="high">
<link rel="preload" as="image" href="<?php echo e(url('assets/hero-pano/flight-sprite.jpg')); ?>" fetchpriority="high">
<?php endif; ?>
<?php if (in_array(hero_style(), ['cinematic', 'original'], true)): ?>
<link rel="preload" as="audio" href="<?php echo e(url('assets/audio/jet-cabin.mp3')); ?>">
<?php endif; ?>
<?php endif; ?>
<link rel="stylesheet" href="<?php echo e(url('assets/css/style.css') . '?v=' . asset_v('assets/css/style.css')); ?>">
<script>document.documentElement.classList.add('js-reveal-on');</script>
<?php
/* UX-47: optional JSON-LD schema blocks (TravelAgency, FAQPage,
   TouristTrip, etc.) passed in by individual pages. */
if (!empty($schemaJsonLd)) {
    echo $schemaJsonLd;
}
?>
<?php
/* UX-47: organization schema on every page (brand + contact).
   Homepage also adds TravelAgency schema in index.php. */
$orgSchema = [
    '@context'   => 'https://schema.org',
    '@type'      => 'TravelAgency',
    'name'       => brand(),
    'description'=> $pageDesc,
    'url'        => rtrim(BASE_URL, '/') . '/',
    'telephone'  => '+' . preg_replace('/\D+/', '', setting('wa_number', '919876543210')),
    'email'      => setting('contact_email', 'hello@archipelagoandco.com'),
    'areaServed' => ['IN', 'PH'],
    'knowsAbout' => ['India-Philippines travel corridor', 'Visa-free Philippines entry for Indians', 'Kerala Ayurveda wellness', 'MICE travel'],
];
if ($verifiedDate !== '') {
    $orgSchema['subjectOf'] = [
        '@type' => 'ClaimReview',
        'claimReviewed' => 'Visa & flight rules verified ' . $verifiedDate,
        'reviewBody' => 'Reverified monthly against official DFA / MEA sources.',
    ];
}
?>
<script type="application/ld+json"><?php echo json_encode($orgSchema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE); ?></script>
</head>
<body class="bg-background font-sans text-foreground antialiased" data-hero-audio="<?php echo e(setting('hero_audio_default', 'on')); ?>" data-audience="in">
<a class="skip-link" href="#main">Skip to content</a>

<!-- UX-26: tiny inline script — read saved audience choice BEFORE the
     note banner renders, to avoid a flash of the wrong audience state.
     The full toggle + handler logic is in assets/js/audience.js. -->
<script>
(function () {
  try {
    var v = localStorage.getItem('aco_audience');
    if (v === 'ph' || v === 'in') {
      document.body.setAttribute('data-audience', v);
    }
  } catch (e) {}
})();
</script>

<!-- UX-26: audience note banner — visible only when data-audience="ph" -->
<div class="audience-note audience-note--ph hidden" data-audience-note="ph" role="status">
  <?php
    /* UX-54: Philippines-audience banner — uses the php_payment_note
       setting (admin-editable). Falls back to the original copy. */
    $phpNote = setting('php_payment_note', 'Prices shown in INR — PHP quotes available on request. GCash and local bank transfer accepted on the Philippine side.');
    echo e($phpNote);
  ?> <a href="<?php echo e(wa_link('Hi! I am travelling from the Philippines. Please share PHP pricing for your packages.')); ?>" target="_blank" rel="noopener noreferrer" class="font-semibold underline underline-offset-2 hover:text-terracotta">Ask for PHP pricing on WhatsApp →</a>
</div>

<?php $flash = flash_get(); if ($flash): ?>
<div class="toast-wrap" role="alert">
  <div class="toast toast-<?php echo e($flash['type']); ?>"><?php echo e($flash['msg']); ?><button class="toast-close" onclick="this.parentElement.remove()" aria-label="Close"><?php echo icon('x', 'h-4 w-4'); ?></button></div>
</div>
<?php endif; ?>
