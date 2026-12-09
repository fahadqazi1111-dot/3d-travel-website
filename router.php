<?php
/**
 * PHP built-in server router (mirrors .htaccess security rules).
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

// Let the built-in server handle everything else (PHP pages, etc.)
return false;
