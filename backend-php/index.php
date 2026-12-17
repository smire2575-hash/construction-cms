<?php
// CMS PHP API. Shid:  php -S 127.0.0.1:8000 backend-php/index.php
require_once __DIR__ . '/db.php';

header('Content-Type: application/json; charset=utf-8');
header('X-Content-Type-Options: nosniff');

class ApiError extends Exception {
    public int $status;
    public function __construct(string $msg, int $status = 400) { parent::__construct($msg); $this->status = $status; }
}
function fail(string $msg, int $status = 400) { throw new ApiError($msg, $status); }
function send($data, int $status = 200) { http_response_code($status); echo json_encode($data, JSON_UNESCAPED_UNICODE); exit; }
function body(): array { $b = json_decode(file_get_contents('php://input') ?: '{}', true); return is_array($b) ? $b : []; }
function str($v, int $max = 255): ?string { $v = trim((string) ($v ?? '')); return $v === '' ? null : mb_substr($v, 0, $max); }

// ---------- Auth ----------
function bearer(): string {
    $h = $_SERVER['HTTP_AUTHORIZATION'] ?? $_SERVER['REDIRECT_HTTP_AUTHORIZATION'] ?? '';
    return preg_match('/^Bearer\s+([a-f0-9]{64})$/i', $h, $m) ? strtolower($m[1]) : '';
}
function issueToken(string $userId): string {
    $token = bin2hex(random_bytes(32));
    q('INSERT INTO auth_tokens (token_hash, user_id, expires_at) VALUES (?,?, UTC_TIMESTAMP() + INTERVAL ? DAY)', [hash('sha256', $token), $userId, TOKEN_DAYS]);
    q('DELETE FROM auth_tokens WHERE expires_at < UTC_TIMESTAMP()');
    return $token;
}
function currentUser(): array {
    $t = bearer();
    if (!$t) fail('Sign in to continue.', 401);
    $u = one('SELECT u.id, u.email, u.full_name, u.is_platform_admin FROM auth_tokens t JOIN users u ON u.id = t.user_id
              WHERE t.token_hash = ? AND t.expires_at > UTC_TIMESTAMP()', [hash('sha256', $t)]);
    if (!$u) fail('Session-kaagu wuu dhacay. Mar kale gal.', 401);
    return $u;
}
function publicUser(array $u): array {
    return ['id' => $u['id'], 'email' => $u['email'], 'user_metadata' => ['full_name' => $u['full_name']]];
}

// ---------- Company access ----------
function companyContext(array $user): array {
    $profile = ['id' => $user['id'], 'full_name' => $user['full_name'], 'is_platform_admin' => (bool) $user['is_platform_admin']];
    if ($user['is_platform_admin']) return ['userId' => $user['id'], 'profile' => $profile, 'isPlatformAdmin' => true, 'role' => 'platform_admin', 'modules' => []];
    $ms = all('SELECT company_id, role, status FROM company_memberships WHERE user_id = ? ORDER BY created_at', [$user['id']]);
    $m = null;
    foreach ($ms as $x) if ($x['status'] === 'active') { $m = $x; break; }
    $m = $m ?: ($ms[0] ?? null);
    if (!$m) return ['userId' => $user['id'], 'profile' => $profile, 'isPlatformAdmin' => false, 'companyId' => null, 'role' => null, 'membershipStatus' => null, 'modules' => []];
    $c = one('SELECT * FROM companies WHERE id = ?', [$m['company_id']]);
    if (!$c) fail('Your company could not be found. Contact your administrator.', 404);
    $mods = array_column(all("SELECT module_name FROM company_modules WHERE company_id = ?
        AND (status = 'active' OR (status = 'trial' AND trial_ends_at > UTC_TIMESTAMP()))", [$c['id']]), 'module_name');
    $c = out($c);
    return [
        'userId' => $user['id'], 'profile' => $profile, 'companyId' => $c['id'], 'companyName' => $c['name'],
        'companyStatus' => $c['status'], 'trialEndsAt' => $c['trial_ends_at'], 'role' => $m['role'],
        'membershipStatus' => $m['status'], 'isPlatformAdmin' => false, 'modules' => $mods,
        'limits' => ['branches' => $c['branches_limit'], 'warehouses' => $c['warehouses_limit'], 'employees' => $c['employee_seat_limit']],
    ];
}
function requireAdmin(array $user) { if (!$user['is_platform_admin']) fail('Platform administrator access is required.', 403); }
// Returns [companyId, role] for an active membership in a usable company.
function membership(array $user, ?string $requested): array {
    $rows = all("SELECT m.company_id, m.role, c.status, c.trial_ends_at FROM company_memberships m JOIN companies c ON c.id = m.company_id
                 WHERE m.user_id = ? AND m.status = 'active' ORDER BY m.created_at", [$user['id']]);
    $m = null;
    foreach ($rows as $r) if (!$requested || $r['company_id'] === $requested) { $m = $r; break; }
    if (!$m) fail('An active company membership is required.', 403);
    if (in_array($m['status'], ['suspended', 'expired'], true)) fail('Shirkaddan waa la hakiyay ama waqtigeedu wuu dhacay.', 403);
    return [$m['company_id'], $m['role']];
}
function hasModule(string $companyId, string $module): bool {
    return (bool) one("SELECT 1 FROM company_modules WHERE company_id = ? AND module_name = ?
        AND (status = 'active' OR (status = 'trial' AND trial_ends_at > UTC_TIMESTAMP()))", [$companyId, $module]);
}
function audit(string $companyId, string $userId, string $action) {
    q('INSERT INTO audit_logs (id, company_id, user_id, action) VALUES (?,?,?,?)', [uuid(), $companyId, $userId, mb_substr($action, 0, 255)]);
}
function grantModules(string $companyId, int $days) {
    q("INSERT INTO company_modules (id, company_id, module_name, status, trial_ends_at)
       SELECT UUID(), ?, module_name, 'trial', UTC_TIMESTAMP() + INTERVAL ? DAY FROM module_catalog", [$companyId, $days]);
}
function ref(string $prefix): string { return $prefix . '-' . strtoupper(substr(bin2hex(random_bytes(5)), 0, 10)); }

// ---------- Resources ----------
const RESOURCES = [
    // table => [module needed, writable fields]
    'products'  => ['Inventory', ['name', 'sku', 'category', 'unit', 'cost', 'price', 'stock', 'low_stock']],
    'contacts'  => ['Contacts',  ['name', 'kind', 'email', 'phone', 'whatsapp', 'company_name', 'address', 'tax_id', 'notes', 'balance']],
    'sales'     => ['Sales',     []],
    'purchases' => ['Purchase',  ['supplier', 'product', 'qty', 'total', 'status']],
    'expenses'  => ['Expenses',  ['name', 'category', 'amount', 'date', 'status']],
    'tasks'     => ['To-do',     ['title', 'owner', 'due', 'status']],
    'employees' => ['Employees', ['name', 'role', 'branch', 'status']],
    'branches'  => [null,        ['name', 'address']],
];
const NUMERIC = ['cost', 'price', 'stock', 'low_stock', 'balance', 'qty', 'total', 'amount'];
const WRITE_ROLES = ['primary_owner', 'owner', 'manager', 'accountant', 'storekeeper'];

function insertRow(string $table, array $in, string $companyId): array {
    [, $fields] = RESOURCES[$table];
    if ($table === 'products') $in['low_stock'] = $in['low'] ?? $in['low_stock'] ?? 0;
    $row = ['id' => uuid(), 'company_id' => $companyId];
    foreach ($fields as $f) {
        if (!array_key_exists($f, $in)) continue;
        if (in_array($f, NUMERIC, true)) {
            if (!is_numeric($in[$f] ?? 0)) fail("$f waa inuu noqdaa tiro.");
            $row[$f] = (float) ($in[$f] ?? 0);
            if ($row[$f] < 0 && $f !== 'balance') fail("$f ma noqon karo tiro taban.");
        } else {
            $row[$f] = str($in[$f], $f === 'notes' ? 5000 : 255);
        }
    }
    $defaults = ['tasks' => ['status' => 'Pending', 'due' => gmdate('Y-m-d'), 'owner' => ''], 'employees' => ['status' => 'Active', 'branch' => ''],
                 'expenses' => ['status' => 'Pending', 'date' => gmdate('Y-m-d')], 'purchases' => ['status' => 'Pending'], 'contacts' => ['kind' => 'Customer'],
                 'products' => ['category' => '', 'unit' => '']];
    foreach ($defaults[$table] ?? [] as $k => $v) if (!isset($row[$k])) $row[$k] = $v;
    if ($table === 'purchases') $row['reference'] = ref('PO');
    $required = ['products' => ['name', 'sku'], 'contacts' => ['name'], 'purchases' => ['supplier', 'product'], 'expenses' => ['name', 'category'],
                 'tasks' => ['title'], 'employees' => ['name', 'role'], 'branches' => ['name']][$table];
    foreach ($required as $r) if (empty($row[$r])) fail("Buuxi: $r");
    $cols = array_keys($row);
    try {
        q('INSERT INTO ' . $table . ' (' . implode(',', $cols) . ') VALUES (' . implode(',', array_fill(0, count($cols), '?')) . ')', array_values($row));
    } catch (PDOException $e) {
        if ($e->getCode() === '23000') fail($table === 'products' ? 'SKU-gan horay ayuu u jiray.' : 'Xogtan horay ayay u jirtay.', 409);
        throw $e;
    }
    return out(one("SELECT * FROM $table WHERE id = ?", [$row['id']]));
}

function recordSale(array $user, string $companyId, string $role, array $b): array {
    if (!hasModule($companyId, 'Sales') || !hasModule($companyId, 'Inventory')) fail('Sales and Inventory modules must both be enabled.', 403);
    if (!in_array($role, ['primary_owner', 'owner', 'manager', 'cashier', 'salesperson'], true)) fail('Your role cannot record sales.', 403);
    $qty = (float) ($b['quantity'] ?? 0);
    $pay = $b['payment_type'] ?? '';
    if ($qty <= 0) fail('Quantity must be greater than zero.');
    if (!in_array($pay, ['Cash', 'Credit', 'Installment'], true)) fail('Unsupported payment type.');
    $pdo = db();
    $pdo->beginTransaction();
    try {
        $p = one('SELECT * FROM products WHERE id = ? AND company_id = ? AND stock >= ? FOR UPDATE', [(string) ($b['product_id'] ?? ''), $companyId, $qty]);
        if (!$p) fail('Product not found or stock is insufficient.');
        q('UPDATE products SET stock = stock - ? WHERE id = ?', [$qty, $p['id']]);
        $id = uuid();
        $status = ['Cash' => 'Paid', 'Installment' => 'Partial', 'Credit' => 'Due'][$pay];
        $sref = ref('INV');
        q('INSERT INTO sales (id, company_id, product_id, reference, product, qty, total, cost_total, payment, status, date, delivered_qty)
           VALUES (?,?,?,?,?,?,?,?,?,?,UTC_DATE(),?)',
          [$id, $companyId, $p['id'], $sref, $p['name'], $qty, round($p['price'] * $qty, 2), round($p['cost'] * $qty, 2), $pay, $status, $qty]);
        audit($companyId, $user['id'], 'Sale recorded: ' . $sref);
        $pdo->commit();
    } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
    return out(one('SELECT * FROM sales WHERE id = ?', [$id]));
}

// ---------- Router ----------
try {
    $method = $_SERVER['REQUEST_METHOD'];
    $path = trim(preg_replace('#^/api#', '', parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)), '/');
    $companyId = $_SERVER['HTTP_X_COMPANY_ID'] ?? null;
    $b = in_array($method, ['POST', 'PUT'], true) ? body() : [];

    if ($path === 'health') send(['ok' => true]);

    if ($path === 'auth/register' && $method === 'POST') {
        $email = strtolower(trim($b['email'] ?? ''));
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) fail('Geli email sax ah.');
        if (strlen($b['password'] ?? '') < 8) fail('Password-ku waa inuu ahaadaa ugu yaraan 8 xaraf.');
        if (one('SELECT 1 FROM users WHERE email = ?', [$email])) fail('Email-kan horay ayaa loo diiwaangeliyay.', 409);
        $id = uuid();
        q('INSERT INTO users (id, email, password_hash, full_name) VALUES (?,?,?,?)', [$id, $email, password_hash($b['password'], PASSWORD_DEFAULT), str($b['full_name'] ?? '', 190) ?? '']);
        $u = one('SELECT id, email, full_name, is_platform_admin FROM users WHERE id = ?', [$id]);
        send(['token' => issueToken($id), 'user' => publicUser($u)], 201);
    }
    if ($path === 'auth/login' && $method === 'POST') {
        $u = one('SELECT * FROM users WHERE email = ?', [strtolower(trim($b['email'] ?? ''))]);
        if (!$u || !password_verify($b['password'] ?? '', $u['password_hash'])) fail('Email ama password khalad ah.', 401);
        send(['token' => issueToken($u['id']), 'user' => publicUser($u)]);
    }
    if ($path === 'auth/logout' && $method === 'POST') {
        if ($t = bearer()) q('DELETE FROM auth_tokens WHERE token_hash = ?', [hash('sha256', $t)]);
        send(['ok' => true]);
    }

    $user = currentUser();

    if ($path === 'auth/user' && $method === 'GET') send(['user' => publicUser($user)]);
    if ($path === 'session' && $method === 'GET') send(companyContext($user));

    if ($path === 'companies' && $method === 'POST') {
        $name = str($b['name'] ?? '', 190);
        if (!$name) fail('Company name is required.');
        if (one('SELECT 1 FROM company_memberships WHERE user_id = ?', [$user['id']])) fail('This account already has a company membership.', 409);
        $pdo = db(); $pdo->beginTransaction();
        try {
            $id = uuid();
            q('INSERT INTO companies (id, name, trial_ends_at) VALUES (?,?, UTC_TIMESTAMP() + INTERVAL ? DAY)', [$id, $name, TRIAL_DAYS]);
            q("INSERT INTO company_memberships (id, company_id, user_id, role, status) VALUES (?,?,?,'primary_owner','active')", [uuid(), $id, $user['id']]);
            q("INSERT INTO branches (id, company_id, name) VALUES (?,?,'Main Branch')", [uuid(), $id]);
            grantModules($id, TRIAL_DAYS);
            $pdo->commit();
        } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
        send(['data' => ['id' => $id]], 201);
    }

    if ($path === 'platform/companies') {
        requireAdmin($user);
        if ($method === 'GET') {
            $label = ['active' => 'Active', 'trial' => 'Trial', 'expired' => 'Expired', 'suspended' => 'Suspended'];
            $rows = all("SELECT c.id, c.name, c.email, c.status, c.trial_ends_at, c.created_at,
                (SELECT COUNT(*) FROM company_memberships m WHERE m.company_id = c.id) AS users,
                (SELECT u.email FROM company_memberships m JOIN users u ON u.id = m.user_id WHERE m.company_id = c.id AND m.role = 'primary_owner' LIMIT 1) AS owner,
                (SELECT COUNT(*) FROM company_modules cm WHERE cm.company_id = c.id AND cm.status IN ('active','trial')) AS modules
                FROM companies c ORDER BY c.created_at DESC");
            send(['data' => array_map(fn($r) => array_merge(out($r), [
                'status' => $label[$r['status']], 'owner' => $r['owner'] ?? '', 'users' => (int) $r['users'], 'modules' => (int) $r['modules'],
                'expiry' => substr($r['trial_ends_at'], 0, 10), 'plan' => 'Module-based', 'amount' => 0]), $rows)]);
        }
        if ($method === 'POST') {
            $name = str($b['name'] ?? '', 190);
            if (!$name) fail('Company name is required.');
            $days = max(1, min((int) ($b['trial_days'] ?? 14) ?: 14, 365));
            $seats = (int) ($b['employee_seats'] ?? 5) ?: 5;
            if ($seats < 1) fail('Employee seat limit must be at least one.');
            $pdo = db(); $pdo->beginTransaction();
            try {
                $id = uuid();
                q("INSERT INTO companies (id, name, email, phone, whatsapp, address, employee_seat_limit, status, trial_ends_at)
                   VALUES (?,?,?,?,?,?,?,'trial', UTC_TIMESTAMP() + INTERVAL ? DAY)",
                  [$id, $name, str($b['email'] ?? ''), str($b['phone'] ?? '', 60), str($b['whatsapp'] ?? '', 60), str($b['address'] ?? ''), $seats, $days]);
                q("INSERT INTO branches (id, company_id, name) VALUES (?,?,'Main Branch')", [uuid(), $id]);
                grantModules($id, $days);
                $pdo->commit();
            } catch (Throwable $e) { $pdo->rollBack(); throw $e; }
            send(['data' => ['id' => $id]], 201);
        }
    }

    $contactFields = ['email', 'phone', 'whatsapp', 'website', 'address', 'city', 'country', 'tax_id'];
    if ($path === 'platform/settings') {
        requireAdmin($user);
        if ($method === 'PUT') {
            $set = []; $args = [];
            foreach (array_merge(['display_name'], $contactFields) as $f) if (array_key_exists($f, $b)) { $set[] = "$f = ?"; $args[] = $f === 'display_name' ? (str($b[$f], 190) ?? 'Construction Management System') : str($b[$f]); }
            if ($set) q('UPDATE platform_settings SET ' . implode(',', $set) . ' WHERE id = 1', $args);
        }
        if (in_array($method, ['GET', 'PUT'], true)) send(['data' => out(one('SELECT * FROM platform_settings WHERE id = 1'))]);
    }

    if ($path === 'company/profile') {
        [$cid, $role] = membership($user, $companyId);
        if ($method === 'PUT') {
            if (!in_array($role, ['primary_owner', 'owner'], true)) fail('Milkiilaha shirkadda oo keliya ayaa beddeli kara profile-ka.', 403);
            $set = []; $args = [];
            foreach (array_merge(['name'], $contactFields) as $f) if (array_key_exists($f, $b)) { $set[] = "$f = ?"; $args[] = str($b[$f]); }
            if (array_key_exists('name', $b) && !str($b['name'])) fail('Company name is required.');
            if ($set) { $args[] = $cid; q('UPDATE companies SET ' . implode(',', $set) . ' WHERE id = ?', $args); }
        }
        if (in_array($method, ['GET', 'PUT'], true)) send(['data' => out(one('SELECT * FROM companies WHERE id = ?', [$cid]))]);
    }

    if (preg_match('#^module-records/(.+)$#', $path, $m)) {
        [$cid] = membership($user, $companyId);
        $module = urldecode($m[1]);
        if (!one('SELECT 1 FROM module_catalog WHERE module_name = ?', [$module])) fail('Module lama yaqaan.', 404);
        if (!hasModule($cid, $module)) fail('Module-kan shirkaddaada looma furin.', 403);
        if ($method === 'GET') send(['data' => array_map('out', all('SELECT * FROM module_records WHERE company_id = ? AND module_name = ? ORDER BY created_at DESC', [$cid, $module]))]);
        if ($method === 'POST') {
            $id = uuid();
            q('INSERT INTO module_records (id, company_id, module_name, name, description, status) VALUES (?,?,?,?,?,?)',
              [$id, $cid, $module, str($b['name'] ?? '', 190) ?? 'Record', str($b['description'] ?? '', 5000) ?? '', str($b['status'] ?? '', 30) ?? 'Active']);
            send(['data' => out(one('SELECT * FROM module_records WHERE id = ?', [$id]))], 201);
        }
    }

    if (isset(RESOURCES[$path])) {
        [$cid, $role] = membership($user, $companyId);
        $module = RESOURCES[$path][0];
        if ($module && !hasModule($cid, $module)) fail("Module-ka $module shirkaddaada looma furin.", 403);
        if ($method === 'GET') send(['data' => array_map('out', all("SELECT * FROM $path WHERE company_id = ? ORDER BY created_at DESC", [$cid]))]);
        if ($method === 'POST' && $path === 'sales') send(['data' => recordSale($user, $cid, $role, $b), 'message' => 'Iibka waa la diiwaangeliyey.'], 201);
        if ($method === 'POST') {
            if (!in_array($role, WRITE_ROLES, true) && !($path === 'tasks')) fail('Doorkaagu ma samayn karo diiwaankan.', 403);
            send(['data' => insertRow($path, $b, $cid)], 201);
        }
    }

    fail("Lama taageero: $method /$path", 404);
} catch (ApiError $e) {
    send(['error' => $e->getMessage()], $e->status);
} catch (Throwable $e) {
    error_log((string) $e);
    send(['error' => 'Server error. Eeg log-ga server-ka.'], 500);
}
