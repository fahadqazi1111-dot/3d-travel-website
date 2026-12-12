<?php
/**
 * PHP built-in server router (mirrors .htaccess security rules).
 * - UX-44: clean URL rewrites (/tours/{slug} → tour.php?slug={slug} etc.)
 * - UX-53: path-based locales (/hi/… and /tl/…) → set ?lang=xx and pass through.
 * - Blocks sensitive files (config, schema, sql, sqlite db).
 * - Blocks direct access to includes/.
 * - Serves ALL static assets through PHP with long-cache headers + byte-range
 *   support (so the browser caches the sprite/JS/CSS and never re-downloads
 *   on refresh — fixes the "extreme slow / reload every refresh" issue).
 */
$uri  = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$base = basename($uri);

// Deny config / schema / sql / sqlite db files
if (preg_match('#^/(config\.php|config\.local\.php|schema\.sqlite\.sql|database\.sql)$#i', $uri)
    || preg_match('/\.(sqlite|sqlite3|db|sql)$/i', $base)
) {
    http_response_code(403);
    header('Content-Type: text/plain');
    echo '403 Forbidden';
    return true;
}

// Deny direct access to includes/
if (preg_match('#^/includes(/|$)#i', $uri)) {
    http_response_code(403);
    header('Content-Type: text/plain');
    echo '403 Forbidden';
    return true;
}

/* ============================================================
 *  UX-44: Clean URL rewrites.
 *  Pattern                           → Target
 *  /tours/{slug}                     → tour.php?slug={slug}
 *  /destinations/{slug}              → destination.php?slug={slug}
 *  /guides/{key}                     → guide-{key}.php
 *  /guides/{key}/{slug}              → guide-{key}.php?slug={slug}
 *  /corporate                        → corporate.php
 *  /about                            → about.php
 *  /tours                            → tours.php
 *  /destinations                     → destinations.php
 *  /contact                          → contact.php
 *  /faqs                             → faqs.php
 *  /gallery                          → gallery.php
 *  /news                             → news.php
 *  /services                         → services.php
 *  /privacy                          → privacy.php
 *  /terms                            → terms.php
 *  /refund                           → refund.php
 *  /sitemap.xml                      → sitemap.php
 *  /sitemap                          → sitemap.php
 * ============================================================ */
$cleanMap = [
    '/corporate'      => '/corporate.php',
    '/about'          => '/about.php',
    '/tours'          => '/tours.php',
    '/destinations'   => '/destinations.php',
    '/contact'        => '/contact.php',
    '/faqs'           => '/faqs.php',
    '/gallery'        => '/gallery.php',
    '/news'           => '/news.php',
    '/services'       => '/services.php',
    '/privacy'        => '/privacy.php',
    '/terms'          => '/terms.php',
    '/refund'         => '/refund.php',
    '/sitemap'        => '/sitemap.php',
    '/sitemap.xml'    => '/sitemap.php',
];

/* UX-53: path-based locale prefix — /hi/… and /tl/… (fil).
   Strip the prefix, set ?lang=xx and let the normal pipeline run. */
$localePrefix = '';
$localeLang = '';
if (preg_match('#^/(hi|tl)/(.*)$#', $uri, $lm)) {
    $localeLang = $lm[1];
    $localePrefix = '/' . $lm[1];
    $uri = '/' . $lm[2];
    $_GET['lang'] = $localeLang;
    $_REQUEST['lang'] = $localeLang;
}

/* /tours/{slug} → tour.php?slug={slug} */
if (preg_match('#^/tours/([^/]+)/?$#', $uri, $m)) {
    $_GET['slug'] = urldecode($m[1]);
    $_REQUEST['slug'] = urldecode($m[1]);
    $uri = '/tour.php';
} elseif (preg_match('#^/destinations/([^/]+)/?$#', $uri, $m)) {
    $_GET['slug'] = urldecode($m[1]);
    $_REQUEST['slug'] = urldecode($m[1]);
    $uri = '/destination.php';
} elseif (preg_match('#^/guides/([a-z0-9_-]+)(?:/([^/]+))?/?$#i', $uri, $m)) {
    /* /guides/visa or /guides/visa/manila — guide-{key}.php (optional slug) */
    $guideKey = preg_replace('/[^a-z0-9_-]/', '', strtolower($m[1]));
    $guideFile = '/guide-' . $guideKey . '.php';
    if (is_file(__DIR__ . $guideFile)) {
        if (isset($m[2]) && $m[2] !== '') {
            $_GET['slug'] = urldecode($m[2]);
            $_REQUEST['slug'] = urldecode($m[2]);
        }
        $uri = $guideFile;
    } else {
        /* Unknown guide — fall back to the travel-info hub. */
        $uri = '/services.php';
    }
} elseif (isset($cleanMap[$uri])) {
    $uri = $cleanMap[$uri];
}

/* ---- Serve static assets through PHP with cache headers + byte-range ----
   All static assets are cache-busted with ?v=asset_v (mtime-release), so they
   are immutable per release → safe to cache for a year. Byte-range support is
   included so video/audio can seek/scrub. Serving through PHP (instead of
   returning false) guarantees the Cache-Control header is actually sent — the
   built-in server ignores router-set headers when it serves files itself. */
$mimeTypes = [
    'js'   => 'application/javascript', 'mjs' => 'application/javascript',
    'css'  => 'text/css',
    'jpg'  => 'image/jpeg', 'jpeg' => 'image/jpeg', 'png' => 'image/png',
    'webp' => 'image/webp', 'gif' => 'image/gif', 'svg' => 'image/svg+xml',
    'ico'  => 'image/x-icon',
    'woff' => 'font/woff', 'woff2' => 'font/woff2', 'ttf' => 'font/ttf', 'otf' => 'font/otf',
    'mp4'  => 'video/mp4', 'webm' => 'video/webm', 'ogg' => 'video/ogg',
    'mov'  => 'video/quicktime', 'm4v' => 'video/x-m4v',
    'mp3'  => 'audio/mpeg', 'm4a' => 'audio/mp4', 'wav' => 'audio/wav',
    'pdf'  => 'application/pdf',
    'webmanifest' => 'application/manifest+json',
];
$ext = strtolower(pathinfo($uri, PATHINFO_EXTENSION));
if (isset($mimeTypes[$ext])) {
    $file = __DIR__ . urldecode($uri);
    if (is_file($file)) {
        $size = (int) filesize($file);
        $start = 0;
        $end = $size - 1;
        $isRange = false;
        $range = $_SERVER['HTTP_RANGE'] ?? '';
        if ($range && preg_match('/bytes=(\d*)-(\d*)/i', $range, $m)) {
            $start = ($m[1] !== '') ? (int) $m[1] : 0;
            $end   = ($m[2] !== '') ? (int) $m[2] : $size - 1;
            if ($start > $end || $start >= $size) {
                http_response_code(416);
                header('Content-Range: bytes */' . $size);
                return true;
            }
            if ($end >= $size) { $end = $size - 1; }
            $isRange = true;
        }
        if ($isRange) {
            http_response_code(206);
            header('Content-Range: bytes ' . $start . '-' . $end . '/' . $size);
        } else {
            http_response_code(200);
        }
        header('Content-Type: ' . $mimeTypes[$ext]);
        header('Accept-Ranges: bytes');
        header('Content-Length: ' . ($end - $start + 1));
        /* Long-cache: assets are cache-busted via ?v=, so a year is safe and
           means the browser reuses the cached sprite/JS on every refresh. */
        header('Cache-Control: public, max-age=31536000, immutable');
        $fp = fopen($file, 'rb');
        fseek($fp, $start);
        $remaining = $end - $start + 1;
        $chunk = 256 * 1024;
        while ($remaining > 0 && !feof($fp)) {
            $read = min($chunk, $remaining);
            echo fread($fp, $read);
            flush();
            $remaining -= $read;
        }
        fclose($fp);
        return true;
    }
}

/* If the URI maps to an existing PHP file, let the built-in server handle it
   (with the $_GET we just set for clean URLs / locale prefixes). */
$phpFile = __DIR__ . $uri;
if ($uri !== '/' && preg_match('/\.php$/', $uri) && is_file($phpFile)) {
    /* Tell the built-in server which file to execute (so /tours/manila-boracay
       actually runs tour.php). The built-in server uses SCRIPT_FILENAME. */
    $_SERVER['SCRIPT_NAME'] = $uri;
    $_SERVER['SCRIPT_FILENAME'] = $phpFile;
    $_SERVER['PHP_SELF'] = $uri;
    /* Reset REQUEST_URI so PHP_SELF detection in our code matches. */
    $_SERVER['REQUEST_URI'] = $uri . ($_SERVER['QUERY_STRING'] ?? '' ? '?' . $_SERVER['QUERY_STRING'] : '');
    return false; /* let the built-in server run the .php file */
}

// Let the built-in server handle everything else (PHP pages, etc.)
return false;

