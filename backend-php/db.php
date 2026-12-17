<?php
require_once __DIR__ . '/config.php';

function db(): PDO {
    static $pdo = null;
    if ($pdo) return $pdo;
    $pdo = new PDO(
        'mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';dbname=' . DB_NAME . ';charset=utf8mb4',
        DB_USER, DB_PASS,
        [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC, PDO::ATTR_EMULATE_PREPARES => false]
    );
    $pdo->exec("SET time_zone = '+00:00'");
    return $pdo;
}

function uuid(): string {
    $b = random_bytes(16);
    $b[6] = chr((ord($b[6]) & 0x0f) | 0x40);
    $b[8] = chr((ord($b[8]) & 0x3f) | 0x80);
    return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($b), 4));
}

function q(string $sql, array $args = []): PDOStatement {
    $st = db()->prepare($sql);
    $st->execute($args);
    return $st;
}

function one(string $sql, array $args = []): ?array {
    $row = q($sql, $args)->fetch();
    return $row === false ? null : $row;
}

function all(string $sql, array $args = []): array {
    return q($sql, $args)->fetchAll();
}

// MySQL DECIMAL/TINYINT -> JSON numbers/booleans, DATETIME -> ISO 8601 (UTC)
function out(?array $row): ?array {
    if (!$row) return $row;
    foreach ($row as $k => $v) {
        if ($v === null) continue;
        if (in_array($k, ['cost', 'price', 'stock', 'low_stock', 'balance', 'qty', 'total', 'cost_total', 'delivered_qty', 'amount', 'monthly_price', 'annual_price'], true)) $row[$k] = (float) $v;
        elseif (in_array($k, ['branches_limit', 'warehouses_limit', 'employee_seat_limit'], true)) $row[$k] = (int) $v;
        elseif ($k === 'is_platform_admin') $row[$k] = (bool) $v;
        elseif (preg_match('/_(at)$/', $k) && preg_match('/^\d{4}-\d\d-\d\d \d\d:\d\d:\d\d$/', $v)) $row[$k] = str_replace(' ', 'T', $v) . 'Z';
    }
    if (array_key_exists('low_stock', $row)) $row['low'] = $row['low_stock'];
    if (array_key_exists('cost_total', $row)) $row['costTotal'] = $row['cost_total'];
    return $row;
}
