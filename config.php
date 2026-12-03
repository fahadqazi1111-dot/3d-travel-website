<?php
/**
 * ============================================================
 *  TRAVORA - Travel Agency Website
 *  Configuration File
 * ============================================================
 *  Hostinger par deploy karte waqt sirf neeche DATABASE
 *  section apne hosting details ke sath update karein.
 * ============================================================
 */

/* ---------- DEFAULTS ---------- */
$cfg = [
    /* DATABASE SETTINGS (Hostinger) */
    // Hostinger hPanel > Databases > MySQL Databases mein se values lein
    'driver' => 'mysql',                      // 'mysql' rakhein (Hostinger ke liye). 'sqlite' sirf local testing ke liye.
    'db_host' => 'localhost',                 // Hostinger par 'localhost' hi hota hai
    'db_name' => 'u123456789_travora',        // apna database name (e.g. u876543210_travora)
    'db_user' => 'u123456789_admin',          // apna database user
    'db_pass' => 'CHANGE_THIS_PASSWORD',      // apna database password

    /* SITE SETTINGS */
    'base_url' => '',                         // Site root par hai to khali chhorein. Subfolder mein ho to '/travora' likhein.

    /* DEBUG (Hostinger par production ke liye 'false') */
    'debug' => true,
];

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
    error_reporting(0);
}

date_default_timezone_set('Asia/Karachi');
