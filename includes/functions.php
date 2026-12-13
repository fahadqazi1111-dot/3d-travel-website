<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Travel Specialist Website (PHP + MySQL)
 *  Helper functions - settings, security, formatting
 * ============================================================
 */
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/icons.php';

/* Session har page par sab se pehle start */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

/* ================= i18n / LANGUAGES ================= */

/**
 * Site languages: English (default) + Hindi + Filipino.
 * Chooses lang from ?lang=xx (sets a 90-day cookie) or cookie, else 'en'.
 */
function site_langs(): array
{
    return ['en' => 'English', 'hi' => 'हिन्दी', 'tl' => 'Filipino'];
}

function current_lang(): string
{
    static $lang = null;
    if ($lang !== null) {
        return $lang;
    }
    $allowed = array_keys(site_langs());
    $req = isset($_GET['lang']) ? strtolower(trim((string) $_GET['lang'])) : '';
    if ($req !== '' && in_array($req, $allowed, true)) {
        $lang = $req;
        if (!headers_sent()) {
            setcookie('aco_lang', $lang, [
                'expires' => time() + 60 * 60 * 24 * 90,
                'path'    => '/',
                'samesite' => 'Lax',
            ]);
        }
    } else {
        $ck = $_COOKIE['aco_lang'] ?? 'en';
        $lang = in_array($ck, $allowed, true) ? $ck : 'en';
    }
    return $lang;
}

/**
 * Translate a static template string.
 * Falls back: current-lang dictionary -> inline English default.
 * Keys live in includes/lang/{hi,tl}.php ('key' => 'text').
 */
function t(string $key, string $default = ''): string
{
    static $dict = null, $loaded = '';
    $lang = current_lang();
    if ($lang === 'en') {
        return $default;
    }
    if ($loaded !== $lang) {
        $file = ROOT_PATH . '/includes/lang/' . $lang . '.php';
        $dict = is_file($file) ? require $file : [];
        $loaded = $lang;
    }
    return (isset($dict[$key]) && $dict[$key] !== '') ? (string) $dict[$key] : $default;
}

/** Current page URL with the lang param swapped (for the language switcher). */
function lang_url(string $code): string
{
    /* SCRIPT_NAME = current page (index.php, tour.php, …) — works under the
       /site sandbox prefix AND at domain root on Hostinger. */
    $script = basename($_SERVER['SCRIPT_NAME'] ?? 'index.php');
    $qs = $_GET;
    /* HAMESHA ?lang=xx carry karo — 'en' ke liye bhi. Warna switch-back par
       purani language ka cookie bana rehta hai aur page translate nahi hota. */
    $qs['lang'] = $code;
    $query = http_build_query($qs);
    return url($script) . ($query !== '' ? '?' . $query : '');
}

/**
 * DB-content translation overlay (FULL SITE translation).
 * Skeys: tour.{id}.title / tour.{id}.day.3.activity / dest.2.blurb /
 *        faq.4.answer / svc.1.pt.2 / news.1.title / setting.footer_about …
 * English fallback: agar translation missing ho ya DB table na ho, English
 * original dikhta hai (kabhi blank nahi). Admin jo naya content add kare
 * wo English mein dikhega jab tak is table mein translation bake na ho.
 */
function tr_text(string $skey, string $fallback): string
{
    static $map = null;
    $lang = current_lang();
    if ($lang === 'en') {
        return $fallback;
    }
    if ($map === null) {
        $map = ['hi' => [], 'tl' => []];
        try {
            foreach (qall('SELECT skey, lang, value FROM content_translations') as $r) {
                $map[$r['lang']][$r['skey']] = (string) $r['value'];
            }
        } catch (Throwable $e) {
            /* table missing (purana import) — English fallback chalega */
        }
    }
    return (isset($map[$lang][$skey]) && $map[$lang][$skey] !== '') ? $map[$lang][$skey] : $fallback;
}

/** Multi-line field (highlights/points/facts) ko tr_text ke sath lines mein todna. */
function tr_lines(string $skeyPrefix, ?string $raw): array
{
    $out = [];
    $i = 0;
    foreach (lines_of($raw) as $line) {
        $out[] = tr_text($skeyPrefix . '.' . $i, $line);
        $i++;
    }
    return $out;
}

/** tr_lines ka string version — multi-line text ko translate karke \n join kare. */
function tr_lines_text(string $skeyPrefix, ?string $raw): string
{
    return implode("\n", tr_lines($skeyPrefix, $raw));
}

/** Comma-separated list (highlights/tags) ko tr_text overlay ke sath todna. */
function tr_list(string $skeyPrefix, ?string $raw): array
{
    $out = [];
    $i = 0;
    foreach (list_of($raw) as $item) {
        $out[] = tr_text($skeyPrefix . '.' . $i, $item);
        $i++;
    }
    return $out;
}

/** Tours ka days JSON — har field tr_text overlay ke sath (activity, route…). */
function tour_days_tr($json, string $tourId): array
{
    $days = tour_days($json);
    $fields = ['timing', 'activity', 'route', 'transport', 'stay', 'meals'];
    foreach ($days as $i => $d) {
        if (!is_array($d)) {
            continue;
        }
        foreach ($fields as $f) {
            if (isset($d[$f]) && is_string($d[$f]) && $d[$f] !== '') {
                $days[$i][$f] = tr_text('tour.' . $tourId . '.day.' . $i . '.' . $f, $d[$f]);
            }
        }
    }
    return $days;
}

/**
 * FULL SITE translation — ek DB rows array par in-place overlay.
 * Entity: 'tour' | 'dest' | 'svc' | 'faq' | 'news'.
 * Text fields translate hote hain; images/slugs/codes skip. Comma-list
 * (tags/highlights) aur newline-list (points/facts/ops_notes) item-by-item
 * translate ho kar SAME delimiter se wapis join hote hain — template ka
 * list_of()/lines_of() splitting waise ka waisa chalta rahega.
 */
function apply_content_translations(array &$rows, string $entity): void
{
    if (current_lang() === 'en') {
        return;
    }
    /* ye fields kabhi translate nahi hote */
    $skip = ['image', 'slug', 'created_at', 'updated_at', 'country', 'icon', 'status_tone', 'direction', 'nights', 'price_inr', 'status', 'sort_order', 'id', 'days', 'password', 'email', 'image_url'];
    foreach ($rows as $i => $r) {
        if (!is_array($r) || !isset($r['id'])) {
            continue;
        }
        $id = (string) $r['id'];
        foreach ($r as $field => $val) {
            if (!is_string($val) || $val === '' || in_array($field, $skip, true)) {
                continue;
            }
            /* multi-line fields → per-line skeys */
            if (in_array($field, ['ops_notes', 'points', 'facts'], true)) {
                $rows[$i][$field] = tr_lines_text($entity . '.' . $id . '.' . $field, $val);
                continue;
            }
            /* comma-list fields → per-item skeys (items mein comma nahi) */
            if (in_array($field, ['tags', 'highlights'], true)) {
                $rows[$i][$field] = implode(', ', tr_list($entity . '.' . $id . '.' . $field, $val));
                continue;
            }
            $rows[$i][$field] = tr_text($entity . '.' . $id . '.' . $field, $val);
        }
    }
}

/* Resolve the language NOW (before any HTML output) so the ?lang=xx
   cookie Set-Cookie header can actually be sent. */
current_lang();

/* ================= SETTINGS ================= */

function settings(bool $refresh = false): array
{
    static $cache = null;
    if ($cache !== null && !$refresh) {
        return $cache;
    }
    try {
        $rows = qall('SELECT skey, svalue FROM settings');
        $cache = [];
        foreach ($rows as $r) {
            $cache[$r['skey']] = $r['svalue'];
        }
    } catch (Throwable $e) {
        $cache = [];
    }
    return $cache;
}

function setting(string $key, string $default = ''): string
{
    $all = settings();
    return (isset($all[$key]) && $all[$key] !== '') ? $all[$key] : $default;
}

/** Convert plain text with newlines into <p> paragraphs (escapes first). */
function nl2p(string $text): string
{
    $parts = preg_split('/\n{2,}/', trim($text)) ?: [];
    $html = '';
    foreach ($parts as $part) {
        $part = trim($part);
        if ($part === '') continue;
        // Single newlines inside a block become <br>
        $html .= '<p>' . nl2br(e($part)) . '</p>';
    }
    return $html;
}

/** Save (insert or update) a setting */
function save_setting(string $key, string $value): void
{
    $exists = qval('SELECT svalue FROM settings WHERE skey = ?', [$key]);
    if ($exists === null) {
        qinsert('settings', ['skey' => $key, 'svalue' => $value]);
    } else {
        qupdate('settings', ['svalue' => $value], 'skey = ?', [$key]);
    }
    settings(true); // refresh cache
}

/* ================= HERO STYLE SWITCHER =================
   Prebuilt hero sections — admin Site Settings se choose karte hain.
   Har style ka apna engine file hai (assets/travora/*.js). */
function hero_styles(): array
{
    return [
        'cinematic'  => ['label' => 'Cinematic Flight (scroll-scrub video)', 'engine' => 'hero-scene.js',     'type' => 'pro'],
        'split'      => ['label' => 'Split — Content + Photo',     'engine' => '', 'type' => 'layout'],
        'grid'       => ['label' => 'Image Grid — Magazine',       'engine' => '', 'type' => 'layout'],
        'photo'      => ['label' => 'Full-bleed Destination Photo','engine' => '', 'type' => 'layout'],
        'editorial'  => ['label' => 'Asymmetric Editorial',        'engine' => '', 'type' => 'layout'],
        'glass'      => ['label' => 'Glass Card Overlay',          'engine' => '', 'type' => 'layout'],
        'original'   => ['label' => '3D Flight World (legacy)',    'engine' => 'travora-world.js',  'type' => 'pro'],
    ];
}
function hero_style(): string
{
    /* Admin live-preview override (?hero_preview=style) — visual only,
       nothing is saved. Lets the admin see a hero section before applying. */
    $preview = isset($_GET['hero_preview']) ? (string) $_GET['hero_preview'] : '';
    if ($preview !== '' && array_key_exists($preview, hero_styles())) {
        return $preview;
    }
    $s = setting('hero_style', 'cinematic');
    return array_key_exists($s, hero_styles()) ? $s : 'cinematic';
}
function hero_engine_file(): string
{
    $all = hero_styles();
    return $all[hero_style()]['engine'] ?? 'hero-scene.js';
}

/* ================= OUTPUT / SECURITY ================= */

function e($str): string
{
    return htmlspecialchars((string) $str, ENT_QUOTES, 'UTF-8');
}

function url(string $path = ''): string
{
    if ($path === '' || $path === '#') {
        return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
    }
    return rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
}

/**
 * Asset cache-buster: file-mtime version + release salt (?v=<mtime>-rN).
 * Har deploy par ASSET_RELEASE badalte hi URLs change ho jate hain — koi
 * bhi purana cached copy (browser/LiteSpeed/CDN jo 404 ya toota response
 * cache kar chuka ho) naya asset zaroor fetch karta hai.
 */
function asset_v(string $relPath): string
{
    $file = ROOT_PATH . '/' . ltrim($relPath, '/');
    $mtime = is_file($file) ? (string) filemtime($file) : '1';
    return $mtime . '-' . (defined('ASSET_RELEASE') ? ASSET_RELEASE : 'r1');
}

/**
 * Image URL helper:
 *  - external http(s) links passthrough
 *  - uploads/ aur assets/ dono paths support karta hai
 */
function img_url(string $path, string $fallback = 'assets/img/hero-el-nido.webp'): string
{
    $path = trim($path);
    if ($path === '') {
        $path = $fallback;
    }
    if (preg_match('~^https?://~i', $path)) {
        return $path;
    }
    return url($path);
}

/* ================= BRAND / CONTACT HELPERS (DB driven) ================= */

function brand(): string
{
    return setting('brand_name', 'Archipelago & Co.');
}

function wa_link(?string $message = null): string
{
    $number = preg_replace('/\D+/', '', setting('wa_number', '919876543210'));
    $text = $message ?? ('Hi ' . brand() . '! I\'m planning a trip on the India ⇄ Philippines corridor and would like an itinerary.');
    return 'https://wa.me/' . $number . '?text=' . rawurlencode($text);
}

/** ₹ Indian-rupee price formatter (en-IN grouping) */
function inr($amount): string
{
    if ($amount === null || $amount === '') {
        return '';
    }
    return '₹' . number_format((float) $amount);
}

/* ================= CSRF ================= */

function csrf_token(): string
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="csrf_token" value="' . e(csrf_token()) . '">';
}

function csrf_verify(): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $sent = $_POST['csrf_token'] ?? '';
    return is_string($sent) && !empty($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $sent);
}

/* ================= FLASH MESSAGES ================= */

function flash_set(string $type, string $msg): void
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    $_SESSION['flash'] = ['type' => $type, 'msg' => $msg];
}

function flash_get(): ?array
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    if (!empty($_SESSION['flash'])) {
        $f = $_SESSION['flash'];
        unset($_SESSION['flash']);
        return $f;
    }
    return null;
}

/* ================= ADMIN AUTH ================= */

function admin_logged_in(): bool
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
    return !empty($_SESSION['admin_id']);
}

function require_admin(): void
{
    if (!admin_logged_in()) {
        header('Location: ' . url('admin/login.php'));
        exit;
    }
}

function current_admin(): ?array
{
    if (!admin_logged_in()) {
        return null;
    }
    static $admin = null;
    if ($admin === null) {
        $admin = qrow('SELECT id, username, name FROM admin_users WHERE id = ?', [$_SESSION['admin_id']]);
    }
    return $admin;
}

/* ================= MISC HELPERS ================= */

function slugify(string $text): string
{
    $text = strtolower(trim($text));
    $text = preg_replace('/[^a-z0-9]+/', '-', $text);
    $text = trim($text, '-');
    return $text !== '' ? $text : 'item-' . time();
}

function excerpt(string $text, int $len = 120): string
{
    $text = trim(strip_tags($text));
    if (mb_strlen($text) <= $len) {
        return $text;
    }
    return mb_substr($text, 0, $len) . '…';
}

/** New (unread) enquiries count — dashboard badge ke liye */
function new_enquiries_count(): int
{
    try {
        return (int) qval("SELECT COUNT(*) FROM enquiries WHERE status = 'new'");
    } catch (Throwable $e) {
        return 0;
    }
}

/** Optional email notify (Hostinger par mail() kaam karta hai) */
function notify_email(string $subject, string $body): void
{
    $to = setting('notify_email', setting('contact_email', ''));
    if ($to === '') {
        return;
    }
    $headers = 'From: ' . brand() . ' <noreply@' . (parse_url(url(), PHP_URL_HOST) ?: 'localhost') . ">\r\nContent-Type: text/plain; charset=UTF-8";
    @mail($to, $subject, $body, $headers);
}

/* ================= IMAGE UPLOAD ================= */

/**
 * Secure image upload. Returns saved path (uploads/xxx.jpg) ya null.
 */
function handle_image_upload(string $field, string $prefix = 'img'): ?string
{
    if (empty($_FILES[$field]) || !isset($_FILES[$field]['error']) || $_FILES[$field]['error'] === UPLOAD_ERR_NO_FILE) {
        return null;
    }
    $file = $_FILES[$field];
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return null;
    }
    if ($file['size'] > MAX_UPLOAD_SIZE) {
        return null;
    }
    $allowed = [
        'image/jpeg' => 'jpg',
        'image/png'  => 'png',
        'image/webp' => 'webp',
        'image/gif'  => 'gif',
    ];
    $mime = '';
    if (function_exists('mime_content_type')) {
        $mime = mime_content_type($file['tmp_name']);
    }
    if (!isset($allowed[$mime])) {
        $info = @getimagesize($file['tmp_name']);
        $mime = $info['mime'] ?? '';
        if (!isset($allowed[$mime])) {
            return null;
        }
    }
    if (!is_dir(UPLOAD_DIR)) {
        @mkdir(UPLOAD_DIR, 0755, true);
    }
    $name = $prefix . '-' . date('YmdHis') . '-' . bin2hex(random_bytes(4)) . '.' . $allowed[$mime];
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . '/' . $name)) {
        return null;
    }
    return 'uploads/' . $name;
}

/** Delete an uploaded file (sirf uploads folder ke andar wali) */
function delete_upload(?string $path): void
{
    if (!$path || !preg_match('~^uploads/~', $path)) {
        return;
    }
    $full = ROOT_PATH . '/' . $path;
    if (is_file($full)) {
        @unlink($full);
    }
}

/* ================= TOURS (itineraries) HELPERS ================= */

/**
 * Decode a tour's day-by-day JSON into an array of day rows.
 * Expected JSON: [{"day":1,"timing":"...","activity":"...","route":"...","transport":"...","stay":"...","meals":"..."}]
 */
function tour_days($json): array
{
    if (is_array($json)) {
        return $json;
    }
    $arr = json_decode((string) $json, true);
    return is_array($arr) ? $arr : [];
}

/** Ops-sheet meta rows are dropped when marked empty (— / N/A…) */
function usable_field(?string $value): bool
{
    $v = trim((string) $value);
    return $v !== '' && $v !== '—' && !str_starts_with($v, 'N/A');
}

/**
 * Page link helper — HAR link ab real alag page par jata hai
 * (header pages kabhi home ke anchors par link nahi hote).
 */
function go(string $anchor): string
{
    $map = [
        'top'          => 'index.php',
        'itineraries'  => 'tours.php',
        'destinations' => 'destinations.php',
        'travel-info'  => 'services.php',
        'corridor'     => 'gallery.php',
        'bulletin'     => 'news.php',
        'enquire'      => 'contact.php',
        'faq'          => 'faqs.php',
    ];
    return url($map[$anchor] ?? 'index.php');
}

/** Lines helper: textarea lines → array (highlights, facts, points…) */
function lines_of(?string $text): array
{
    $parts = preg_split('/\r\n|\r|\n/', (string) $text);
    $out = [];
    foreach ($parts as $p) {
        $p = trim($p);
        if ($p !== '') {
            $out[] = $p;
        }
    }
    return $out;
}

/** Comma helper: "a, b, c" → ['a','b','c'] (tags, highlights) */
function list_of(?string $text): array
{
    $parts = explode(',', (string) $text);
    $out = [];
    foreach ($parts as $p) {
        $p = trim($p);
        if ($p !== '') {
            $out[] = $p;
        }
    }
    return $out;
}
