<?php
declare(strict_types=1);
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('SMARTBITESESSID');
    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');
    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);
    session_start();
}
define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'smartbite');
define('DB_USER', 'root');
define('DB_PASS', ''); // Change if your MySQL root account has a password.
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        $pdo = new PDO('mysql:host='.DB_HOST.';dbname='.DB_NAME.';charset=utf8mb4', DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false
        ]);
    }
    return $pdo;
}
function json_out(array $data, int $status=200): never {
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');
    echo json_encode($data, JSON_UNESCAPED_UNICODE|JSON_UNESCAPED_SLASHES);
    exit;
}
function input_data(): array {
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);
    return is_array($json) ? $json : $_POST;
}
function current_user(): ?array {
    return isset($_SESSION['user']) && is_array($_SESSION['user']) ? $_SESSION['user'] : null;
}
function require_user(): array {
    $u = current_user();
    if (!$u) json_out(['ok'=>false,'message'=>'Please sign in first.'], 401);
    return $u;
}
function require_admin(): array {
    $u = require_user();
    if (($u['role'] ?? '') !== 'admin') json_out(['ok'=>false,'message'=>'Administrator access required.'], 403);
    return $u;
}
function clean_text($value, int $max=5000): string {
    $s = trim((string)($value ?? ''));
    return mb_substr($s, 0, $max);
}
function recipe_public(array $r): array {
    if (isset($r['ingredients']) && is_string($r['ingredients'])) {
        $decoded = json_decode($r['ingredients'], true);
        if (is_array($decoded)) $r['ingredients'] = $decoded;
        else $r['ingredients'] = array_values(array_filter(array_map('trim', explode(',', $r['ingredients']))));
    }
    return $r;
}
