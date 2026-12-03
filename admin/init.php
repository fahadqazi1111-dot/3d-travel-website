<?php
/**
 * Admin panel - common config/auth bootstrap
 */
require_once dirname(__DIR__) . '/includes/functions.php';

/* Admin pages dynamic hain — browser/LiteSpeed cache par kabhi mat do
   (warna settings save karne par purana page dikhta hai). */
if (!headers_sent()) {
    header('Cache-Control: no-cache, must-revalidate, max-age=0');
    header('X-LiteSpeed-Cache-Control: no-cache');
    header('Vary: Cookie');
}

if (!defined('ADMIN_AREA')) { define('ADMIN_AREA', true); }

// Admin login ho to header("Location") fresh rakhne ke liye
function admin_url(string $path = ''): string
{
    return url('admin/' . ltrim($path, '/'));
}

/**
 * Slug uniqueness: agar wahi slug kisi doosri row par mojood ho
 * to -2, -3... laga kar unique banao.
 */
function unique_slug(string $slug, string $table, int $ignoreId = 0): string
{
    $base = $slug !== '' ? $slug : 'item-' . time();
    $candidate = $base;
    $n = 1;
    try {
        while (qval("SELECT id FROM `{$table}` WHERE slug = ? AND id != ?", [$candidate, $ignoreId])) {
            $n++;
            $candidate = $base . '-' . $n;
        }
    } catch (Throwable $e) {
        return $base;
    }
    return $candidate;
}

/** Service icon key → human label */
function icon_label(string $icon): string
{
    $map = [
        'passport' => 'Passport & Visa',
        'plane'    => 'Flights',
        'wallet'   => 'Wallet & Costs',
        'calendar' => 'Calendar & Season',
    ];
    return $map[$icon] ?? $icon;
}

/** Enquiry status → colored badge pill (table lists ka liye) */
function enquiry_pill(string $status): string
{
    $map = [
        'new'     => ['badge-amber', 'New'],
        'read'    => ['badge-teal', 'Read'],
        'replied' => ['badge-green', 'Replied'],
        'closed'  => ['badge-gray', 'Closed'],
    ];
    [$cls, $lbl] = $map[$status] ?? ['badge-gray', $status];
    return '<span class="badge ' . $cls . '">' . e($lbl) . '</span>';
}

/* ================= BULLETIN SCHEMA COMPAT =================
   Repo ke schema files (schema.sqlite.sql / database.sql / gen-sql.php)
   mein bulletin table mein `status` column do dafa hai — ek dafa pill
   label VARCHAR ke liye, ek dafa published TINYINT ke liye. SQL mein
   duplicate column allowed nahi hai, is liye admin panel runtime par
   actual columns detect kar ke dono features ko sahi column par map
   karta hai (schema fix hote hi khud-ba-khud sahi jagah likhega). */
function bulletin_columns(): array
{
    static $cols = null;
    if ($cols !== null) {
        return $cols;
    }
    try {
        $rows = DB_DRIVER === 'sqlite'
            ? qall("PRAGMA table_info('bulletin')")
            : qall('SHOW COLUMNS FROM `bulletin`');
        $names = [];
        foreach ($rows as $r) {
            $names[] = strtolower((string) ($r['name'] ?? $r['Field'] ?? ''));
        }
        $cols = $names;
    } catch (Throwable $e) {
        $cols = [];
    }
    return $cols;
}

/** Bulletin pill label text kis column mein save hoga */
function bulletin_label_col(): string
{
    $cols = bulletin_columns();
    if (empty($cols)) {
        return 'status';
    }
    return in_array('status_label', $cols, true) ? 'status_label' : 'status';
}

/** Bulletin published flag kis column mein save hoga ('' = alag column nahi) */
function bulletin_published_col(): string
{
    $cols = bulletin_columns();
    if (in_array('status_label', $cols, true)) {
        return 'status';
    }
    foreach (['published', 'is_published', 'is_live'] as $c) {
        if (in_array($c, $cols, true)) {
            return $c;
        }
    }
    return '';
}
