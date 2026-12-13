<?php
/**
 * ============================================================
 *  ARCHIPELAGO & CO. — Travel Agency Website
 *  Configuration File
 * ============================================================
 *  HOSTINGER SETUP — sirf 2 options:
 *
 *  OPTION A (ZERO-CONFIG — recommended, kuch edit karne ki
 *  zaroorat NAHI): neeche db_pass value ko APNE MySQL password
 *  se replace NAHI karein. Site khud SQLite mode par chalega
 *  (local.sqlite file ke sath, sab content + translations +
 *  admin login pre-loaded). Site turant chal jayegi.
 *
 *  OPTION B (MYSQL): hPanel > Databases > MySQL Databases se
 *  apne database ki 4 details neeche daalein (db_name, db_user,
 *  db_pass). db.php khud-ba-khud zaroori tables + translations
 *  upgrade kar dega (phpMyAdmin import ki zaroorat nahi).
 * ============================================================
 */

/* ---------- DEFAULTS ---------- */
$cfg = [
    /* DATABASE SETTINGS (Hostinger) */
    // Zero-config: agar db_pass ka value abhi bhi placeholder hai
    // (CHANGE_THIS_PASSWORD) to site khud SQLite mode use karega.
    'driver' => 'mysql',                      // 'mysql' ya 'sqlite' (khud auto ho jata hai)
    'db_host' => 'localhost',                 // Hostinger par 'localhost' hi hota hai
    'db_name' => 'u123456789_travora',        // apna database name (e.g. u876543210_travora)
    'db_user' => 'u123456789_admin',          // apna database user
    'db_pass' => 'CHANGE_THIS_PASSWORD',      // apna database password (OPTION B)

    /* SITE SETTINGS */
    'base_url' => '',                         // Site root par hai to khali chhorein. Subfolder mein ho to '/travora' likhein.

    /* DEBUG (Hostinger par production ke liye 'false') */
    'debug' => false,

    /* ASSET RELEASE TAG — har naye deploy par isko badlein (r7 → r8 …).
       CSS/JS ke URL (?v=…-r7) mein jata hai taaki koi bhi purana cached
       copy (browser/LiteSpeed/CDN) naya version load karne par majboor ho. */
    'asset_release' => 'r12',
];

/* Zero-config auto-detect: placeholder password = SQLite mode */
if ($cfg['driver'] === 'mysql' && $cfg['db_pass'] === 'CHANGE_THIS_PASSWORD') {
    $cfg['driver'] = 'sqlite';
}

/* Local testing override (optional): config.local.php mojood ho to uski values use hongi */
if (is_file(__DIR__ . '/config.local.php')) {
    $cfg = array_merge($cfg, require __DIR__ . '/config.local.php');
}

/* ---------- CONSTANTS ---------- */
define('DB_DRIVER', $cfg['driver']);
define('DB_HOST', $cfg['db_host']);
define('DB_NAME', $cfg['db_name']);
define('DB_USER', $cfg['db_user']);
define('DB_PASS', $cfg['db_pass']);
define('BASE_URL', $cfg['base_url']);
define('ASSET_RELEASE', (string) ($cfg['asset_release'] ?? 'r1'));

/* ---------- PATHS ---------- */
define('ROOT_PATH', __DIR__);
define('UPLOAD_DIR', __DIR__ . '/uploads');
define('UPLOAD_URL', 'uploads/');
define('MAX_UPLOAD_SIZE', 5 * 1024 * 1024); // 5 MB

/* ---------- DEBUG MODE ---------- */
define('DEBUG_MODE', (bool) $cfg['debug']);

if (DEBUG_MODE) {
    ini_set('display_errors', '1');
    error_reporting(E_ALL);
} else {
    ini_set('display_errors', '0');
    error_reporting(E_ALL & ~E_DEPRECATED & ~E_NOTICE);
}

date_default_timezone_set('Asia/Karachi');
