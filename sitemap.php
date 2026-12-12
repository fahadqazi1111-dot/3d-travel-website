<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — XML sitemap generator (UX-47)
 *  Generates a dynamic sitemap at /sitemap.php (or /sitemap.xml
 *  via .htaccess rewrite). Includes:
 *    - Static pages (home, tours, destinations, contact, etc.)
 *    - Every published tour (tour.php?slug=…)
 *    - Every published destination (destination.php?slug=…)
 *    - Every pillar guide (guide-*.php)
 *    - About, FAQs, Corporate, News, Gallery, Privacy, Terms, Refund
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

header('Content-Type: application/xml; charset=utf-8');
header('Cache-Control: public, max-age=3600');
header('X-Robots-Tag: noindex'); /* sitemap itself shouldn't be indexed */

$base = rtrim(BASE_URL, '/') . '/';
$today = date('Y-m-d');

$urls = [];

/* Static pages — homepage at highest priority, others normal. */
$staticPages = [
    ['loc' => $base,                                  'prio' => '1.0', 'freq' => 'weekly',  'last' => $today],
    ['loc' => $base . 'tours.php',                    'prio' => '0.9', 'freq' => 'weekly',  'last' => $today],
    ['loc' => $base . 'destinations.php',             'prio' => '0.8', 'freq' => 'monthly', 'last' => $today],
    ['loc' => $base . 'services.php',                 'prio' => '0.8', 'freq' => 'monthly', 'last' => $today],
    ['loc' => $base . 'corporate.php',                'prio' => '0.8', 'freq' => 'monthly', 'last' => $today],
    ['loc' => $base . 'about.php',                    'prio' => '0.6', 'freq' => 'monthly', 'last' => $today],
    ['loc' => $base . 'contact.php',                  'prio' => '0.7', 'freq' => 'monthly', 'last' => $today],
    ['loc' => $base . 'faqs.php',                     'prio' => '0.7', 'freq' => 'monthly', 'last' => $today],
    ['loc' => $base . 'gallery.php',                  'prio' => '0.5', 'freq' => 'monthly', 'last' => $today],
    ['loc' => $base . 'news.php',                     'prio' => '0.6', 'freq' => 'weekly',  'last' => $today],
    ['loc' => $base . 'guide-visa.php',               'prio' => '0.8', 'freq' => 'monthly', 'last' => $today],
    ['loc' => $base . 'guide-flights.php',            'prio' => '0.8', 'freq' => 'monthly', 'last' => $today],
    ['loc' => $base . 'guide-costs.php',              'prio' => '0.8', 'freq' => 'monthly', 'last' => $today],
    ['loc' => $base . 'guide-best-time.php',          'prio' => '0.8', 'freq' => 'monthly', 'last' => $today],
    ['loc' => $base . 'privacy.php',                  'prio' => '0.3', 'freq' => 'yearly',  'last' => $today],
    ['loc' => $base . 'terms.php',                    'prio' => '0.3', 'freq' => 'yearly',  'last' => $today],
    ['loc' => $base . 'refund.php',                   'prio' => '0.3', 'freq' => 'yearly',  'last' => $today],
];
foreach ($staticPages as $p) {
    $urls[] = $p;
}

/* Dynamic: tours. */
try {
    $tours = qall('SELECT slug, title FROM tours WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    foreach ($tours as $t) {
        $slug = rawurlencode((string) $t['slug']);
        if ($slug === '') continue;
        $urls[] = [
            'loc'  => $base . 'tour.php?slug=' . $slug,
            'prio' => '0.9',
            'freq' => 'weekly',
            'last' => $today,
        ];
    }
} catch (Throwable $ex) {
    /* DB missing — skip dynamic URLs */
}

/* Dynamic: destinations. */
try {
    $dests = qall('SELECT slug, name FROM destinations WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    foreach ($dests as $d) {
        $slug = rawurlencode((string) $d['slug']);
        if ($slug === '') continue;
        $urls[] = [
            'loc'  => $base . 'destination.php?slug=' . $slug,
            'prio' => '0.8',
            'freq' => 'monthly',
            'last' => $today,
        ];
    }
} catch (Throwable $ex) {
    /* ignore */
}

/* Dynamic: news/bulletin. */
try {
    $news = qall('SELECT id, title FROM bulletin WHERE status = 1 ORDER BY sort_order ASC, id ASC');
    /* News pages aren't individually routed yet — link to the index. */
} catch (Throwable $ex) {
    /* ignore */
}

/* Emit the XML. */
echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
foreach ($urls as $u) {
    echo '  <url>' . "\n";
    echo '    <loc>' . htmlspecialchars($u['loc'], ENT_XML1 | ENT_QUOTES, 'UTF-8') . '</loc>' . "\n";
    if (!empty($u['last'])) {
        echo '    <lastmod>' . e($u['last']) . '</lastmod>' . "\n";
    }
    if (!empty($u['freq'])) {
        echo '    <changefreq>' . e($u['freq']) . '</changefreq>' . "\n";
    }
    if (!empty($u['prio'])) {
        echo '    <priority>' . e($u['prio']) . '</priority>' . "\n";
    }
    echo '  </url>' . "\n";
}
echo '</urlset>' . "\n";
