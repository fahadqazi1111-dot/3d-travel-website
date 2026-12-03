<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — DEPLOY SELF-CHECK  (check.php)
 * ============================================================
 *  Deploy ke baad agar site khali / unstyled dikhe to browser
 *  mein kholo:  https://apka-domain/check.php
 *
 *  Ye page batata hai:
 *   - PHP version + required extensions
 *   - config.php DB connection + tables + data
 *   - har zaroori file (CSS, JS, images, audio) server par mojood hai ya nahi
 *   - BASE_URL sahi hai ya nahi
 *   - uploads/ writable hai ya nahi
 *
 *  SECURITY: ye file sirf diagnosis ke liye hai — problem solve hone ke
 *  baad isse server se DELETE kar dein. Publicly DB password kabhi nahi
 *  dikhata; sirf OK/FAIL status dikhaya jata hai.
 * ============================================================
 */
if (!defined('ROOT_PATH')) {
    require_once __DIR__ . '/config.php';
}
require_once ROOT_PATH . '/includes/functions.php';

header('Content-Type: text/html; charset=UTF-8');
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
  .wrap { max-width: 780px; margin: 0 auto; }
  h1 { font-size: 22px; margin: 0 0 4px; }
  .sub { color:#5b6b7a; font-size: 13px; margin-bottom: 20px; }
  .card { background:#fff; border:1px solid #e3ddd2; border-radius: 14px; padding: 16px 18px; margin-bottom: 16px; box-shadow: 0 2px 10px rgba(20,30,40,.05); }
  h2 { font-size: 15px; margin: 0 0 10px; text-transform: uppercase; letter-spacing: .08em; color:#43536b; }
  table { width: 100%; border-collapse: collapse; font-size: 13px; }
  td { padding: 6px 8px; border-top: 1px solid #f0ebe2; vertical-align: top; }
  td:first-child { width: 58%; word-break: break-all; }
  .ok  { color: var(--ok); font-weight: 700; }
  .bad { color: var(--bad); font-weight: 700; }
  .warn{ color: var(--warn); font-weight: 700; }
  code { background:#f1ede5; border-radius: 6px; padding: 2px 6px; font-size: 12px; }
  .advice { background:#fff8e8; border:1px solid #ecd9a8; border-radius: 10px; padding: 12px 14px; font-size: 13px; line-height: 1.6; }
  .del { background:#fdeceb; border:1px solid #f3c3bd; }
  a { color: #b85428; }
</style>
</head>
<body>
<div class="wrap">
  <h1>Deploy self-check — <?php echo e(brand()); ?></h1>
  <p class="sub">Har section dekhein: sab <span class="ok">OK</span> hona chahiye. Jo bhi <span class="bad">FAIL</span> hai, uske neeche likha fix apply karein.</p>

<?php
$failures = [];

/* ---------- 1. PHP version + extensions ---------- */
echo '<div class="card"><h2>1 · PHP</h2><table>';
$ver = PHP_VERSION;
if (version_compare($ver, '8.0.0', '>=')) {
    echo '<tr><td>PHP version</td><td class="ok">OK — ' . e($ver) . '</td></tr>';
} else {
    $failures[] = 'PHP 8.0+ chahiye (Hostinger hPanel > PHP Configuration se version badhein).';
    echo '<tr><td>PHP version</td><td class="bad">FAIL — ' . e($ver) . ' (8.0+ chahiye)</td></tr>';
}
foreach (['pdo' => 'PDO', 'pdo_mysql' => 'pdo_mysql (MySQL)', 'json' => 'json', 'mbstring' => 'mbstring', 'fileinfo' => 'fileinfo (uploads)'] as $ext => $label) {
    if (extension_loaded($ext)) {
        echo '<tr><td>' . e($label) . '</td><td class="ok">OK</td></tr>';
    } else {
        $failures[] = 'PHP extension missing: ' . $label . ' (Hostinger hPanel > PHP Configuration > Extensions mein on karein).';
        echo '<tr><td>' . e($label) . '</td><td class="bad">MISSING</td></tr>';
    }
}
echo '</table></div>';

/* ---------- 2. Database ---------- */
echo '<div class="card"><h2>2 · Database (config.php)</h2><table>';
$drv = DB_DRIVER;
echo '<tr><td>Driver</td><td>' . e($drv) . ($drv === 'sqlite' ? ' <span class="warn">(local testing mode — Hostinger par \'mysql\' hona chahiye)</span>' : '') . '</td></tr>';
if ($drv === 'sqlite') {
    /* local test mode: DB check skip — FAIL na ginein */
    echo '<tr><td>Connection</td><td class="warn">Skipped (sqlite local mode — Hostinger par yahan OK dikhna chahiye)</td></tr>';
} else {
try {
    $tables = qall('SHOW TABLES');
    if ($drv !== 'mysql') { throw new RuntimeException('skip'); }
    $names = [];
    foreach ($tables as $r) { $names[] = array_values($r)[0]; }
    $need = ['settings', 'tours', 'destinations', 'bulletin', 'services', 'faqs', 'enquiries', 'admin_users'];
    $missing = array_diff($need, $names);
    if ($missing) {
        $failures[] = 'Database tables missing: ' . implode(', ', $missing) . ' — database.sql import nahi hua. phpMyAdmin mein import karein.';
        echo '<tr><td>Connection</td><td class="ok">OK</td></tr>';
        echo '<tr><td>Tables</td><td class="bad">MISSING: ' . e(implode(', ', $missing)) . '</td></tr>';
    } else {
        $tours = (int) qval('SELECT COUNT(*) FROM tours');
        $settings = (int) qval('SELECT COUNT(*) FROM settings');
        echo '<tr><td>Connection</td><td class="ok">OK</td></tr>';
        echo '<tr><td>Sab tables mojood</td><td class="ok">OK (' . count($names) . ' tables, ' . $tours . ' tours, ' . $settings . ' settings)</td></tr>';
        if ($tours === 0) {
            echo '<tr><td>Tours data</td><td class="warn">KHALI — database.sql import hua tha? Ya admin tours add karein.</td></tr>';
        }
    }
} catch (Throwable $ex) {
    $failures[] = 'DB connect FAIL: config.php ke db_host/db_name/db_user/db_pass apne hosting ke MySQL details se match karein (hPanel > Databases > MySQL Databases). Phir database.sql import karein.';
    echo '<tr><td>Connection</td><td class="bad">FAIL — details ghalat hain ya DB import nahi hua (password yahan nahi dikhaya jata)</td></tr>';
}
}
echo '</table></div>';

/* ---------- 3. Critical files ---------- */
echo '<div class="card"><h2>3 · Files (ye sab server par honi chahiye)</h2><table>';
$files = [
    'assets/css/style.css'                  => 'Main stylesheet (isse ke bina page bilkul unstyled dikhta hai)',
    'assets/js/main.js'                     => 'Menu + form JS',
    'assets/js/home.js'                     => 'Home hero + sound engine',
    'assets/travora/travora-world.js'       => '3D world engine',
    'assets/audio/jet-cabin.mp3'            => 'Flight ambience sound',
    'assets/img/favicon.svg'                => 'Favicon (logo)',
    'assets/img/hero-el-nido.webp'          => 'OG/hero image',
    'assets/img/dest-manila.webp'           => 'Destination image sample',
    'includes/lang/en.php'                  => '(optional) English dict — file ka hona zaroori nahi',
    'includes/lang/hi.php'                  => 'Hindi dictionary',
    'includes/lang/tl.php'                  => 'Filipino dictionary',
    'database.sql'                          => 'DB import file (sirf import ke liye)',
    '.htaccess'                             => 'Apache config',
    'uploads/'                              => 'Uploads folder (writable hona chahiye)',
];
foreach ($files as $f => $why) {
    $path = ROOT_PATH . '/' . $f;
    if (substr($f, -1) === '/') {
        $is = is_dir($path);
        $wr = is_writable($path);
        if ($is && $wr) {
            echo '<tr><td>' . e($f) . '</td><td class="ok">OK (writable)</td></tr>';
        } elseif ($is) {
            $failures[] = 'uploads/ writable nahi hai — File Manager mein permissions 755 (folder) par set karein.';
            echo '<tr><td>' . e($f) . '</td><td class="warn">EXIST lekin WRITABLE NAHI</td></tr>';
        } else {
            $failures[] = 'uploads/ folder missing — bana dein (File Manager > New Folder > uploads, permission 755).';
            echo '<tr><td>' . e($f) . '</td><td class="bad">MISSING</td></tr>';
        }
        continue;
    }
    $optional = strpos($why, 'optional') !== false || $f === 'database.sql';
    if (is_file($path)) {
        echo '<tr><td>' . e($f) . '</td><td class="ok">OK' . ($optional ? '' : '') . '</td></tr>';
    } else {
        echo '<tr><td>' . e($f) . '</td><td class="' . ($optional ? 'warn' : 'bad') . '">' . ($optional ? 'optional — nahi hai' : 'MISSING') . '</td></tr>';
        if (!$optional) {
            $failures[] = 'File missing on server: ' . $f . ' — ' . $why . '. Naya deploy ZIP upload karke File Manager mein Extract karein (overwrite).';
        }
    }
}
echo '</table></div>';

/* ---------- 4. BASE_URL + asset links ---------- */
echo '<div class="card"><h2>4 · URL / paths</h2><table>';
echo '<tr><td>BASE_URL (config.php)</td><td>' . (BASE_URL === '' ? '<span class="ok">OK — domain root par khali sahi hai</span>' : '<span class="warn">' . e(BASE_URL) . ' — agar site domain ke ROOT par hai to ye khali hona chahiye</span>') . '</td></tr>';
$cssHref = url('assets/css/style.css') . '?v=' . asset_v('assets/css/style.css');
echo '<tr><td>Browser mein CSS link</td><td><a href="' . e($cssHref) . '" target="_blank">' . e($cssHref) . '</a> — is link par click karke dekhein: CSS text dikhna chahiye (404 = file missing)</td></tr>';

/* ---------- LIVE CSS RESPONSE PROBE ----------
   Asli "unstyled page" ka sabab yahi hota hai: server CSS ke URL par CSS
   ki jagah HTML bhej raha hota hai (file missing, ya 404 par index.php
   serve hota hai). Browser me X-Content-Type-Options ki wajah se stylesheet
   chupchap reject ho jati hai — page white/unstyled dikhta hai.
   Ye probe server khud apna CSS URL fetch karke confirm karta hai. */
$cssProbe = '';
$probeHost = $_SERVER['HTTP_HOST'] ?? '';
if ($probeHost !== '') {
    $ctx = stream_context_create(['http' => ['timeout' => 6, 'ignore_errors' => true, 'header' => 'Host: ' . $probeHost . "\r\n"]]);
    $body = @file_get_contents('http://127.0.0.1' . $cssHref, false, $ctx);
    if ($body === false) {
        $cssProbe = '<span class="warn">Self-request skip hua (koi masla nahi — upar file-check kaafi hai)</span>';
    } elseif (stripos($body, '<!DOCTYPE') !== false || stripos($body, '<html') !== false) {
        $cssProbe = '<span class="bad">FAIL — CSS URL par HTML mil raha hai, CSS nahi!</span> assets/ folder server par missing ya partial hai. Naya ZIP upload karke File Manager mein Extract (overwrite ON) karein.';
        $failures[] = 'CSS URL par CSS nahi, HTML return ho raha hai — assets/ folder public_html ke andar poora extract nahi hua. ZIP dobara extract karein (overwrite ON), phir public_html/assets/css/style.css hone chahiye.';
    } elseif (strlen($body) > 1000) {
        $cssProbe = '<span class="ok">OK — CSS URL par asli CSS text aa raha hai (' . number_format(strlen($body)) . ' bytes)</span>';
    } else {
        $cssProbe = '<span class="warn">' . number_format(strlen($body)) . ' bytes mile — CSS link khud khol ke dekhein</span>';
    }
}
echo '<tr><td>Live CSS response test</td><td>' . $cssProbe . '</td></tr>';
echo '<tr><td>Language test</td><td><a href="' . e(url('index.php') . '?lang=hi') . '">Home in Hindi</a> · <a href="' . e(url('index.php') . '?lang=tl') . '">Home in Filipino</a> · <a href="' . e(url('index.php') . '?lang=en') . '">Home in English</a></td></tr>';
echo '</table></div>';

/* ---------- 5. Advice + delete reminder ---------- */
echo '<div class="card"><h2>5 · Result</h2>';
if ($failures) {
    echo '<div class="advice"><strong>' . count($failures) . ' problem(s) mili:</strong><br>';
    foreach ($failures as $i => $msg) {
        echo ($i + 1) . '. ' . e($msg) . '<br>';
    }
    echo '<br>Fix karne ke baad is page ko refresh karein.</div>';
} else {
    echo '<div class="advice" style="background:#eafaf0;border-color:#bfe9cd"><strong>Sab OK!</strong> Deployment sahi hai. Ab is file ko DELETE kar dein.</div>';
}
echo '<div class="advice del" style="margin-top:12px"><strong>Yaad rakhein:</strong> diagnosis ke baad <code>check.php</code> ko File Manager se delete kar dein (public info page hai).</div>';
echo '</div>';
?>
</div>
</body>
</html>
