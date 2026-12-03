<?php
/**
 * Database connection (PDO) - MySQL (Hostinger) / SQLite (local testing)
 */
if (!defined('ROOT_PATH')) { require_once dirname(__DIR__) . '/config.php'; }

function db(): PDO
{
    static $pdo = null;
    if ($pdo !== null) {
        return $pdo;
    }

    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ];

    try {
        if (DB_DRIVER === 'sqlite') {
            $pdo = new PDO('sqlite:' . ROOT_PATH . '/local.sqlite', null, null, $options);
            $pdo->exec('PRAGMA foreign_keys = ON');
            $pdo->exec('PRAGMA busy_timeout = 5000');
            // Local testing: schema auto-create (agar tables missing hain)
            $exists = $pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table' AND name='settings'")->fetchColumn();
            if (!$exists && is_file(ROOT_PATH . '/schema.sqlite.sql')) {
                $pdo->exec(file_get_contents(ROOT_PATH . '/schema.sqlite.sql'));
                require_once ROOT_PATH . '/includes/seed.php';
                seed_demo_data($pdo);
            }
        } else {
            $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
            $pdo = new PDO($dsn, DB_USER, DB_PASS, $options);
            aco_mysql_upgrade($pdo);
        }
    } catch (PDOException $e) {
        /* MySQL connect fail ho aur SQLite fallback possible ho to us par
           chalein — site kabhi white page na de (zero-config guarantee). */
        if (aco_sqlite_fallback_ok()) {
            try {
                $pdo = aco_sqlite_connect();
                aco_sqlite_ensure($pdo);
                return $pdo;
            } catch (Throwable $ignored) {
                /* fallback bhi fail — neeche wala error dikhega */
            }
        }
        if (DEBUG_MODE) {
            die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
        }
        http_response_code(500);
        die('Database connection failed. Please check config.php settings.');
    }

    return $pdo;
}

/**
 * SQLITE HELPERS — zero-config deployment (Hostinger par bina MySQL
 * setup ke bhi site full content ke sath chale).
 */
function aco_sqlite_connect(): PDO
{
    $options = [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ];
    $pdo = new PDO('sqlite:' . ROOT_PATH . '/local.sqlite', null, null, $options);
    $pdo->exec('PRAGMA foreign_keys = ON');
    $pdo->exec('PRAGMA busy_timeout = 5000');
    return $pdo;
}

/** Schema + demo/real seed (jab local.sqlite mojood na ho). */
function aco_sqlite_ensure(PDO $pdo): void
{
    $exists = $pdo->query("SELECT COUNT(*) FROM sqlite_master WHERE type='table' AND name='settings'")->fetchColumn();
    if (!$exists && is_file(ROOT_PATH . '/schema.sqlite.sql')) {
        $pdo->exec(file_get_contents(ROOT_PATH . '/schema.sqlite.sql'));
        require_once ROOT_PATH . '/includes/seed.php';
        seed_demo_data($pdo);
    }
}

/** SQLite fallback possible hai? (driver mysql + file mojood/writable) */
function aco_sqlite_fallback_ok(): bool
{
    if (!in_array('sqlite', PDO::getAvailableDrivers(), true)) {
        return false;
    }
    $file = ROOT_PATH . '/local.sqlite';
    if (is_file($file)) {
        return is_writable($file);
    }
    return is_writable(ROOT_PATH) && is_file(ROOT_PATH . '/schema.sqlite.sql');
}

/**
 * MYSQL AUTO-UPGRADE — purane database.sql se bane DB mein nayi i18n
 * table (content_translations) missing hoti hai; isse poora site Hindi/
 * Filipino mein translate nahi hota. Ye function khud-ba-khud table
 * banata hai aur Hindi + Filipino translations seed karta hai — koi
 * phpMyAdmin import ki zaroorat nahi. Safe: har request par sirf ek
 * chhota EXISTS check hota hai.
 */
function aco_mysql_upgrade(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }
    try {
        $exists = $pdo->query("SHOW TABLES LIKE 'content_translations'")->fetchColumn();
        if ($exists === false || $exists === '') {
            $pdo->exec(
                'CREATE TABLE IF NOT EXISTS content_translations ('
                . '`id` INT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,'
                . '`skey` VARCHAR(191) NOT NULL,'
                . '`lang` VARCHAR(8) NOT NULL,'
                . '`value` TEXT NOT NULL,'
                . '`updated_at` DATETIME NULL DEFAULT NULL,'
                . 'UNIQUE KEY `uq_skey_lang` (`skey`, `lang`)'
                . ') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci'
            );
        }
        $count = (int) $pdo->query('SELECT COUNT(*) FROM content_translations')->fetchColumn();
        if ($count === 0) {
            require_once ROOT_PATH . '/includes/content-translations-seed.php';
            $rows = aco_ct_seed_rows();
            $stmt = $pdo->prepare(
                'INSERT IGNORE INTO content_translations (skey, lang, value, updated_at) VALUES (?, ?, ?, NOW())'
            );
            foreach ($rows as $skey => $langs) {
                foreach ($langs as $lang => $value) {
                    $stmt->execute([$skey, $lang, $value]);
                }
            }
        }
        $done = true;
    } catch (Throwable $e) {
        /* upgrade fail ho (locked permissions etc.) — English fallback
           chalega, site phir bhi chale. Sirf debug mein dikhayein. */
        if (DEBUG_MODE) {
            error_log('aco_mysql_upgrade: ' . $e->getMessage());
        }
    }
}

/** Run a query with params, returns statement */
function q(string $sql, array $params = []): PDOStatement
{
    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt;
}

/** Fetch all rows */
function qall(string $sql, array $params = []): array
{
    return q($sql, $params)->fetchAll();
}

/** Fetch single row */
function qrow(string $sql, array $params = [])
{
    $row = q($sql, $params)->fetch();
    return $row === false ? null : $row;
}

/** Fetch single value */
function qval(string $sql, array $params = [])
{
    $val = q($sql, $params)->fetchColumn();
    return $val === false ? null : $val;
}

/** Insert helper, returns last insert id */
function qinsert(string $table, array $data): int
{
    $cols = array_keys($data);
    $sql  = 'INSERT INTO `' . $table . '` (`' . implode('`,`', $cols) . '`) VALUES ('
          . implode(',', array_fill(0, count($cols), '?')) . ')';
    q($sql, array_values($data));
    return (int) db()->lastInsertId();
}

/** Update helper */
function qupdate(string $table, array $data, string $where, array $whereParams = []): void
{
    $sets = [];
    foreach (array_keys($data) as $c) {
        $sets[] = '`' . $c . '` = ?';
    }
    $params = array_merge(array_values($data), $whereParams);
    q('UPDATE `' . $table . '` SET ' . implode(', ', $sets) . ' WHERE ' . $where, $params);
}

/** Delete helper */
function qdelete(string $table, string $where, array $params = []): void
{
    q('DELETE FROM `' . $table . '` WHERE ' . $where, $params);
}
