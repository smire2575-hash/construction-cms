<?php
// CMS PHP backend — dejinta. Ku beddel .env (backend-php/.env) ama environment variables.

$envFile = __DIR__ . '/.env';
if (is_file($envFile)) {
    foreach (file($envFile, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) as $line) {
        if ($line[0] === '#' || strpos($line, '=') === false) continue;
        [$k, $v] = explode('=', $line, 2);
        if (getenv(trim($k)) === false) putenv(trim($k) . '=' . trim($v));
    }
}

function env(string $key, string $default = ''): string {
    $v = getenv($key);
    return $v === false || $v === '' ? $default : $v;
}

define('DB_HOST', env('DB_HOST', '127.0.0.1'));
define('DB_PORT', env('DB_PORT', '3306'));
define('DB_NAME', env('DB_NAME', 'construction_cms'));
define('DB_USER', env('DB_USER', 'root'));
define('DB_PASS', env('DB_PASS', ''));
define('TOKEN_DAYS', (int) env('TOKEN_DAYS', '7'));
define('TRIAL_DAYS', 14);
