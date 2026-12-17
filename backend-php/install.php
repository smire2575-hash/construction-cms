<?php
// Samee database-ka iyo jadwalada:            php backend-php/install.php
// Samee (ama dallacsii) Super Admin:          php backend-php/install.php admin email@example.com "Password123" "Magaca"
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('CLI only'); }
require_once __DIR__ . '/config.php';

$root = new PDO('mysql:host=' . DB_HOST . ';port=' . DB_PORT . ';charset=utf8mb4', DB_USER, DB_PASS, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
$root->exec('CREATE DATABASE IF NOT EXISTS `' . str_replace('`', '', DB_NAME) . '` CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci');
echo "Database: " . DB_NAME . " OK\n";

require_once __DIR__ . '/db.php';
$sql = file_get_contents(__DIR__ . '/schema.sql');
$sql = preg_replace('/^--.*$/m', '', $sql);
foreach (array_filter(array_map('trim', explode(';', $sql))) as $stmt) db()->exec($stmt);
echo "Jadwalada: OK\n";

if (($argv[1] ?? '') === 'admin') {
    [$email, $pass, $name] = [strtolower(trim($argv[2] ?? '')), $argv[3] ?? '', $argv[4] ?? 'Super Admin'];
    if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) exit("Isticmaal: php install.php admin email password(>=8) \"Magaca\"\n");
    $u = one('SELECT id FROM users WHERE email = ?', [$email]);
    if ($u) {
        q('UPDATE users SET is_platform_admin = 1, password_hash = ? WHERE id = ?', [password_hash($pass, PASSWORD_DEFAULT), $u['id']]);
    } else {
        q('INSERT INTO users (id, email, password_hash, full_name, is_platform_admin) VALUES (?,?,?,?,1)', [uuid(), $email, password_hash($pass, PASSWORD_DEFAULT), $name]);
    }
    echo "Super Admin: $email OK\n";
}
