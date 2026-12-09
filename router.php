<?php
/**
 * PHP built-in server router (mirrors .htaccess security rules).
 * - Blocks sensitive files (config, schema, sql, sqlite db).
 * - Blocks direct access to includes/.
 * - Lets the built-in server serve everything else (static + PHP).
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

/* Media files (video/audio): serve with HTTP byte-range support.
   PHP's built-in server returns 200 for Range requests, which makes
   browsers refuse to seek/scrub media — fatal for the scroll-scrubbed
   hero video. Handle 206 Partial Content here. */
$mediaTypes = [
    'mp4'  => 'video/mp4', 'webm' => 'video/webm', 'ogg' => 'video/ogg',
    'mov'  => 'video/quicktime', 'm4v' => 'video/x-m4v', 'mp3' => 'audio/mpeg',
    'm4a'  => 'audio/mp4', 'wav' => 'audio/wav',
];
$ext = strtolower(pathinfo($uri, PATHINFO_EXTENSION));
if (isset($mediaTypes[$ext])) {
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
        header('Content-Type: ' . $mediaTypes[$ext]);
        header('Accept-Ranges: bytes');
        header('Content-Length: ' . ($end - $start + 1));
        // Stream the requested byte range in chunks.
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

// Let the built-in server handle everything else (static files + PHP pages)
return false;
