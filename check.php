<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — DEPLOY SELF-CHECK  (check.php)
 * ============================================================
 *  Deploy ke baad agar site khali / unstyled dikhe to browser
 *  mein kholo:  https://apka-domain/check.php
 *
 *  Ye page batata hai:
 *   - PHP version + required extensions (sqlite included)
 *   - DB mode (SQLite zero-config ya MySQL) + data + translations
 *   - har zaroori file (CSS, JS, fonts, audio) server par mojood hai ya nahi
 *   - LIVE PROBE: server khud apna CSS/JS URL fetch karke dikhata hai
 *     ki response 200 CSS hai ya 404/HTML (asli "unstyled page" ka sabab)
 *   - STRAY FILE SCANNER: purane deploys ke .htaccess / nested folders
 *     jo static files ko 404 karwa rahe hon
 *
 *  SECURITY: DB password kabhi nahi dikhaya jata — sirf OK/FAIL.
 *  Problem solve hone ke baad isse server se DELETE kar dein.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-cache, no-store, max-age=0');
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Deploy self-check — <?php echo e(brand()); ?></title>
<meta name="robots" content="noindex, nofollow">
<style>
  :root { --ok:#17a94f; --bad:#e03e2f; --warn:#c07f00; --ink:#10202e; }
  body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', sans-serif; background:#f6f3ee; color:var(--ink); margin:0; padding:24px; }
  .wrap { max-width: 860px; margin: 0 auto; }
  h1 { font-size: 22px; margin: 0 0 4px; }
  .sub { color:#5b6b7a; font-size: 13px; margin-bottom: 20px; }
  .card { background:#fff; border:1px solid #e3ddd2; border-radius: 14px; padding: 16px 18px; margin-bottom: 16px; box-shadow: 0 2px 10px rgba(20,30,40,.05); }
  h2 { font-size: 15px; margin: 0 0 10px; text-transform: uppercase; letter-spacing: .08em; color:#43536b; }
  table { width: 100%; border-collapse: collapse; font-size: 13px; }
  td { padding: 6px 8px; border-top: 1px solid #f0ebe2; vertical-align: top; }
  td:first-child { width: 56%; word-break: break-all; }
  .ok  { color: var(--ok); font-weight: 700; }
  .bad { color: var(--bad); font-weight: 700; }
  .warn{ color: var(--warn); font-weight: 700; }
  code { background:#f1ede5; border-radius: 6px; padding: 2px 6px; font-size: 12px; }
  pre { background:#10202e; color:#d8e6f2; border-radius: 10px; padding: 12px 14px; font-size: 12px; overflow-x: auto; margin: 8px 0; line-height: 1.5; }
  .advice { background:#fff8e8; border:1px solid #ecd9a8; border-radius: 10px; padding: 12px 14px; font-size: 13px; line-height: 1.6; }
  .del { background:#fdeceb; border:1px solid #f3c3bd; }
  a { color: #b85428; }
</style>
</head>
<body>
<div class="wrap">
  <h1>Deploy self-check — <?php echo e(brand()); ?></h1>
  <p class="sub">Har section dekhein: sab <span class="ok">OK</span> hona chahiye. Jo bhi <span class="bad">FAIL</span> hai, uske neeche likha fix apply karein. (Problem solve hone ke baad is file ko delete kar dein.)</p>

<?php
$failures = [];

/* ---------- 1. PHP version + extensions ---------- */
echo '<div class="card"><h2>1 · PHP</h2><table>';
$ver = PHP_VERSION;
if (version_compare($ver, '7.4.0', '>=')) {
    echo '<tr><td>PHP version</td><td class="ok">OK — ' . e($ver) . '</td></tr>';
} else {
    $failures[] = 'PHP 7.4+ chahiye (Hostinger hPanel > PHP Configuration se version badhein).';
    echo '<tr><td>PHP version</td><td class="bad">FAIL — ' . e($ver) . ' (7.4+ chahiye)</td></tr>';
}
foreach (['pdo' => 'PDO', 'pdo_mysql' => 'pdo_mysql (MySQL)', 'pdo_sqlite' => 'pdo_sqlite (SQLite zero-config fallback)', 'json' => 'json', 'mbstring' => 'mbstring'] as $ext => $label) {
    if (extension_loaded($ext)) {
        echo '<tr><td>' . e($label) . '</td><td class="ok">OK</td></tr>';
    } else {
        if ($ext === 'pdo_mysql') {
            echo '<tr><td>' . e($label) . '</td><td class="warn">missing (sirf MySQL mode chahiye — SQLite mode chalega)</td></tr>';
        } else {
            $failures[] = 'PHP extension missing: ' . $label . ' (Hostinger hPanel > PHP Configuration > Extensions mein on karein).';
            echo '<tr><td>' . e($label) . '</td><td class="bad">MISSING</td></tr>';
        }
    }
}
echo '<tr><td>Server software</td><td>' . e($_SERVER['SERVER_SOFTWARE'] ?? 'unknown') . '</td></tr>';
echo '</table></div>';

/* ---------- 2. Database mode + data ---------- */
echo '<div class="card"><h2>2 · Database</h2><table>';
$drv = DB_DRIVER;
echo '<tr><td>Driver (config.php)</td><td>' . e($drv) . ($drv === 'sqlite' ? ' <span class="ok">(zero-config mode — sab content pre-loaded hai)</span>' : '') . '</td></tr>';
try {
    $tours = (int) qval('SELECT COUNT(*) FROM tours');
    $settings = (int) qval('SELECT COUNT(*) FROM settings');
    $admins = (int) qval('SELECT COUNT(*) FROM admin_users');
    $ct = 0;
    try { $ct = (int) qval('SELECT COUNT(*) FROM content_translations'); } catch (Throwable $e2) { $ct = -1; }
    echo '<tr><td>Connection</td><td class="ok">OK</td></tr>';
    echo '<tr><td>Data</td><td class="ok">' . $tours . ' tours · ' . $settings . ' settings · ' . $admins . ' admin user</td></tr>';
    if ($ct === -1) {
        $failures[] = 'content_translations table missing — translations ke liye zaroori (naya ZIP upload karke config.php overwrite hone do; db.php auto-banayega).';
        echo '<tr><td>Hindi/Filipino translations</td><td class="bad">TABLE MISSING — purana DB hai. Naya ZIP extract karein (config.php bhi overwrite karein) to auto-ban jayegi.</td></tr>';
    } elseif ($ct < 700) {
        echo '<tr><td>Hindi/Filipino translations</td><td class="warn">sirf ' . $ct . ' rows (expect ~716)</td></tr>';
    } else {
        echo '<tr><td>Hindi/Filipino translations</td><td class="ok">OK (' . $ct . ' rows)</td></tr>';
    }
    if ($tours === 0) {
        echo '<tr><td>Tours data</td><td class="warn">KHALI — admin panel se tours add karein ya SQLite mode use karein.</td></tr>';
    }
} catch (Throwable $ex) {
    $failures[] = 'DB connect FAIL: ' . $ex->getMessage();
    echo '<tr><td>Connection</td><td class="bad">FAIL — ' . e($ex->getMessage()) . '</td></tr>';
}
echo '</table></div>';

/* ---------- 3. Critical files ---------- */
echo '<div class="card"><h2>3 · Files (ye sab server par honi chahiye)</h2><table>';
$files = [
    'assets/css/style.css'                 => 'Main stylesheet (isse ke bina page bilkul unstyled)',
    'assets/.htaccess'                     => 'Assets self-heal guard (404 fix)',
    'assets/js/main.js'                    => 'Menu + form JS',
    'assets/js/home.js'                    => 'Home hero + sound engine',
    'assets/travora/travora-world.js'      => '3D world engine',
    'assets/audio/jet-cabin.mp3'           => 'Flight ambience sound',
    'assets/fonts/files/bricolage-grotesque-latin-800-normal.woff2' => 'Heading font (Bricolage)',
    'assets/img/favicon.svg'               => 'Favicon (logo)',
    'assets/img/hero-el-nido.webp'         => 'Hero image',
    'includes/lang/hi.php'                 => 'Hindi dictionary',
    'includes/lang/tl.php'                 => 'Filipino dictionary',
    'includes/content-translations-seed.php' => 'MySQL auto-upgrade translations seed',
    'local.sqlite'                         => 'SQLite DB (zero-config mode)',
    'uploads/'                             => 'Uploads folder (writable)',
];
foreach ($files as $f => $why) {
    $path = ROOT_PATH . '/' . $f;
    if (substr($f, -1) === '/') {
        $is = is_dir($path);
        $wr = is_writable($path);
        if ($is && $wr) {
            echo '<tr><td>' . e($f) . '</td><td class="ok">OK (writable)</td></tr>';
        } elseif ($is) {
            $failures[] = 'uploads/ writable nahi hai — File Manager mein permissions 755 par set karein.';
            echo '<tr><td>' . e($f) . '</td><td class="warn">EXIST lekin WRITABLE NAHI</td></tr>';
        } else {
            $failures[] = 'uploads/ folder missing — bana dein (permission 755).';
            echo '<tr><td>' . e($f) . '</td><td class="bad">MISSING</td></tr>';
        }
        continue;
    }
    $optional = ($f === 'local.sqlite' && DB_DRIVER !== 'sqlite') || strpos($why, 'MySQL auto-upgrade') !== false;
    if (is_file($path)) {
        echo '<tr><td>' . e($f) . '</td><td class="ok">OK (' . number_format((float) filesize($path)) . ' bytes)</td></tr>';
    } else {
        echo '<tr><td>' . e($f) . '</td><td class="' . ($optional ? 'warn' : 'bad') . '">' . ($optional ? 'optional (is mode mein nahi chahiye)' : 'MISSING') . '</td></tr>';
        if (!$optional) {
            $failures[] = 'File missing on server: ' . $f . ' — ' . $why . '. Naya deploy ZIP upload karke File Manager mein Extract karein (overwrite ON).';
        }
    }
}
echo '</table></div>';

/* ---------- 4. Stray file scanner (purane deploys ka malba) ---------- */
echo '<div class="card"><h2>4 · Stray-file scanner (purane deploys ke .htaccess / nested folders)</h2><table>';
$strays = [];
$it = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator(ROOT_PATH, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::LEAVES_ONLY
);
$depthLimit = 3;
foreach ($it as $info) {
    $rel = str_replace('\\', '/', substr($info->getPathname(), strlen(ROOT_PATH) + 1));
    $depth = substr_count($rel, '/');
    if ($depth > $depthLimit) { continue; }
    if (strpos($rel, 'vendor/') === 0) { continue; }
    $base = strtolower($info->getBasename());
    /* koi bhi .htaccess jo root/assets/uploads ke ilawa ho */
    if ($base === '.htaccess' && $rel !== '.htaccess' && strpos($rel, 'assets/') !== 0 && strpos($rel, 'uploads/') !== 0) {
        $strays[] = 'Stray .htaccess: ' . $rel . ' — ye static files ko 404/block kar sakta hai. File Manager se DELETE karein (ya iski jagah khali file rakhein).';
    }
    /* double-extract: nested public_html / travora-deploy folder */
    if ($info->isDir() && preg_match('~^(public_html|travora[^/]*|deploy[^/]*)$~i', $info->getBasename())) {
        $strays[] = 'Nested folder (double-extract): ' . $rel . '/ — ZIP folder ke andar extract ho gaya tha. Is folder ke andar ki files public_html ke ROOT mein honi chahiye.';
    }
    /* purana static index.html jo index.php ko override kar de */
    if ($rel === 'index.html') {
        $strays[] = 'index.html root par mojood hai — ye index.php ko override kar sakta hai. DELETE karein (agar aap ne khud nahi banaya).';
    }
}
if ($strays) {
    foreach ($strays as $s) {
        $failures[] = $s;
        echo '<tr><td>Scanner</td><td class="bad">' . e($s) . '</td></tr>';
    }
} else {
    echo '<tr><td>Scanner</td><td class="ok">OK — koi stray .htaccess / nested folder / index.html nahi mila</td></tr>';
}
echo '</table></div>';

/* ---------- 5. LIVE PROBE — server apne URLs khud fetch karta hai ---------- */
echo '<div class="card"><h2>5 · Live probe (server khud apna CSS/JS fetch karke dikhata hai)</h2>';
$cssHref = url('assets/css/style.css') . '?v=' . asset_v('assets/css/style.css');
echo '<p style="font-size:13px;margin:4px 0">Browser CSS link: <a href="' . e($cssHref) . '" target="_blank">' . e($cssHref) . '</a> — is par click karke raw CSS text dikhna chahiye.</p>';

$probeHost = $_SERVER['HTTP_HOST'] ?? '';
$realTargets = [];
$loopTargets = [];
if ($probeHost !== '') {
    /* REAL URLS pehle — yahi authoritative hai (browser wahi URL mangta hai) */
    $realTargets['https://' . $probeHost] = 'https://' . $probeHost . $cssHref;
    $realTargets['http://' . $probeHost]  = 'http://' . $probeHost . $cssHref;
    /* loopback = sirf extra info (dev/quasi setups mein prefix quirk ho sakta hai) */
    $loopTargets['loopback 127.0.0.1:80'] = 'http://127.0.0.1' . $cssHref;
    $loopTargets['loopback localhost:80'] = 'http://localhost' . $cssHref;
}

function aco_probe(string $url, string $hostHeader): array
{
    $ctx = stream_context_create([
        'http' => [
            'timeout' => 6,
            'ignore_errors' => true,
            'follow_location' => 0,
            'header' => 'Host: ' . $hostHeader . "\r\nUser-Agent: ACO-selfcheck\r\n",
        ],
        'ssl' => ['verify_peer' => false, 'verify_peer_name' => false, 'SNI_enabled' => true],
    ]);
    $body = @file_get_contents($url, false, $ctx);
    $headers = $http_response_header ?? [];
    $status = '';
    $clean = [];
    foreach ($headers as $h) {
        if (preg_match('~^HTTP/\S+\s+(\d+)~i', $h, $m)) { $status = $m[1]; }
        if (preg_match('~^(Content-Type|X-LiteSpeed-Cache|Cache-Control|X-Served-By|Server|X-Powered-By|Location):~i', $h)) { $clean[] = $h; }
    }
    return ['status' => $status, 'headers' => $clean, 'body' => $body, 'len' => $body === false ? 0 : strlen($body)];
}

function aco_probe_verdict(array $r): array
{
    if ($r['status'] === '' && $r['body'] === false) {
        return ['skip', 'self-request skip/unreachable (koi masla nahi — neeche doosre targets dekhein)'];
    }
    $isHtml = (stripos((string) $r['body'], '<!DOCTYPE') !== false || stripos((string) $r['body'], '<html') !== false);
    if ($r['status'] === '200' && !$isHtml && $r['len'] > 1000) {
        return ['ok', 'OK — asli CSS aa rahi hai (' . number_format((float) $r['len']) . ' bytes)'];
    }
    if ($r['status'] === '404') {
        return ['bad', '404! File disk par mojood hai lekin server is URL par CSS nahi de raha'];
    }
    if ($isHtml) {
        return ['bad', 'FAIL — CSS URL par HTML mil raha hai (CSS nahi)! Koi rewrite/index-redirect hai'];
    }
    return ['warn', 'HTTP ' . ($r['status'] ?: '?') . ' · ' . number_format((float) $r['len']) . ' bytes'];
}

echo '<table>';
$realResults = [];
foreach ($realTargets as $label => $turl) {
    $r = aco_probe($turl, $probeHost);
    $realResults[] = [$label, $r];
    [$cls, $msg] = aco_probe_verdict($r);
    if ($cls === 'skip') { $cls = 'warn'; }
    if ($cls === 'bad') {
        $failures[] = 'LIVE PROBE 404 (' . $label . '): /assets/... URL par CSS nahi mil rahi. Fix: naya ZIP extract (overwrite ON) — isme assets/.htaccess self-heal guard hai jo aisa 404 rokta hai. Agar phir bhi 404 aaye to Hostinger support ko batayein ki server static files par 404 de raha hai.';
    }
    echo '<tr><td><strong>Probe ' . e($label) . '</strong></td><td class="' . e($cls) . '">' . e($msg) . '</td></tr>';
    echo '<tr><td colspan="2"><pre>HTTP ' . e($r['status'] ?: '?') . "\n" . e(implode("\n", $r['headers'])) . "\n---- body first 100 bytes ----\n" . e(substr((string) $r['body'], 0, 100)) . '</pre></td></tr>';
}
if (!$realResults) {
    echo '<tr><td>Probe</td><td class="warn">Host header nahi mila — probe skip hua (file-check upar kaafi hai)</td></tr>';
}
foreach ($loopTargets as $label => $turl) {
    $r = aco_probe($turl, $probeHost);
    [$cls, $msg] = aco_probe_verdict($r);
    /* loopback fail = informational (dev setups mein path-prefix quirk normal hai) */
    if ($cls === 'bad' || $cls === 'warn') { $cls = 'warn'; $msg .= ' (loopback info — sirf tab masla jab REAL URL bhi 404 de)'; }
    echo '<tr><td><strong>Probe ' . e($label) . '</strong></td><td class="' . e($cls) . '">' . e($msg) . '</td></tr>';
}
echo '</table>';
echo '<p style="font-size:12px;color:#5b6b7a">NOTE: agar loopback (127.0.0.1) par OK hai lekin real URL par 404 hai — to masla hosting ke cache/edge layer mein hai: browser hard-refresh (Cmd+Shift+R) karein, 10 minute wait karein, ya hosting ke caching/purge option use karein.</p>';
echo '</div>';

/* ---------- 6. Language test links ---------- */
echo '<div class="card"><h2>6 · Language tests</h2><table>';
foreach (['en' => 'English', 'hi' => 'Hindi', 'tl' => 'Filipino'] as $lc => $ln) {
    $u = url('index.php') . '?lang=' . $lc;
    echo '<tr><td>' . e($ln) . '</td><td><a href="' . e($u) . '" target="_blank">' . e($u) . '</a></td></tr>';
}
echo '<tr><td>Admin login</td><td><a href="' . e(url('admin/login.php')) . '" target="_blank">' . e(url('admin/login.php')) . '</a></td></tr>';
echo '</table></div>';

/* ---------- 7. Result ---------- */
echo '<div class="card"><h2>7 · Result</h2>';
if ($failures) {
    echo '<div class="advice"><strong>' . count($failures) . ' problem(s) mili:</strong><br>';
    foreach ($failures as $i => $msg) {
        echo ($i + 1) . '. ' . e($msg) . '<br>';
    }
    echo '<br>Fix karne ke baad is page ko refresh karein (hard-refresh: Cmd+Shift+R).</div>';
} else {
    echo '<div class="advice" style="background:#eafaf0;border-color:#bfe9cd"><strong>Sab OK!</strong> Deployment sahi hai. Ab is file ko DELETE kar dein.</div>';
}
echo '<div class="advice del" style="margin-top:12px"><strong>Yaad rakhein:</strong> diagnosis ke baad <code>check.php</code> ko File Manager se delete kar dein (public info page hai).</div>';
echo '</div>';
?>
</div>
</body>
</html>
