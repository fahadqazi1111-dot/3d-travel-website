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
        }
    } catch (PDOException $e) {
        if (DEBUG_MODE) {
            die('Database connection failed: ' . htmlspecialchars($e->getMessage()));
        }
        http_response_code(500);
        die('Database connection failed. Please check config.php settings.');
    }

    return $pdo;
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
