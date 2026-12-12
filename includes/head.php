<?php
/**
 * Shared <head> + body open.
 * Vars (optional, set before include):
 *   $pageTitle, $pageDesc, $preloadHero (bool), $navMode ('home'|'pages')
 */
if (!defined('ROOT_PATH')) {
    require_once dirname(__DIR__) . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';
require_once ROOT_PATH . '/includes/content.php';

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
</head>
<body class="bg-background font-sans text-foreground antialiased" data-hero-audio="<?php echo e(setting('hero_audio_default', 'on')); ?>">
<a class="skip-link" href="#main">Skip to content</a>
<?php $flash = flash_get(); if ($flash): ?>
<div class="toast-wrap" role="alert">
  <div class="toast toast-<?php echo e($flash['type']); ?>"><?php echo e($flash['msg']); ?><button class="toast-close" onclick="this.parentElement.remove()" aria-label="Close"><?php echo icon('x', 'h-4 w-4'); ?></button></div>
</div>
<?php endif; ?>
