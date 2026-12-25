
<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_name('SMARTBITESESSID');

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'secure' => !empty($_SERVER['HTTPS']) &&
                    $_SERVER['HTTPS'] !== 'off',
        'httponly' => true,
        'samesite' => 'Lax'
    ]);

    session_start();
}

define('DB_HOST', '127.0.0.1');
define('DB_NAME', 'smartbite');
define('DB_USER', 'root');
define('DB_PASS', '');

function db(): PDO
{
    static $pdo = null;

    if ($pdo === null) {
        $pdo = new PDO(
            'mysql:host=' . DB_HOST .
            ';dbname=' . DB_NAME .
            ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES => false
            ]
        );
    }

    return $pdo;
}

function json_out(array $data, int $status = 200): never
{
    http_response_code($status);
    header('Content-Type: application/json; charset=utf-8');
    header('Cache-Control: no-store');

    echo json_encode(
        $data,
        JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES
    );

    exit;
}

function input_data(): array
{
    $raw = file_get_contents('php://input');
    $json = json_decode($raw, true);

    return is_array($json) ? $json : $_POST;
}

function current_user(): ?array
{
    return isset($_SESSION['user']) && is_array($_SESSION['user'])
        ? $_SESSION['user']
        : null;
}

function require_user(): array
{
    $user = current_user();

    if (!$user) {
        json_out([
            'ok' => false,
            'message' => 'Please sign in first.'
        ], 401);
    }

    return $user;
}

function require_admin(): array
{
    $user = require_user();

    if (($user['role'] ?? '') !== 'admin') {
        json_out([
            'ok' => false,
            'message' => 'Administrator access required.'
        ], 403);
    }

    return $user;
}

function clean_text($value, int $max = 5000): string
{
    $text = trim((string)($value ?? ''));

    return function_exists('mb_substr')
        ? mb_substr($text, 0, $max)
        : substr($text, 0, $max);
}

function recipe_public(array $recipe): array
{
    if (isset($recipe['ingredients']) &&
        is_string($recipe['ingredients'])) {

        $decoded = json_decode($recipe['ingredients'], true);

        if (is_array($decoded)) {
            $recipe['ingredients'] = $decoded;
        } else {
            $recipe['ingredients'] = array_values(
                array_filter(
                    array_map(
                        'trim',
                        explode(',', $recipe['ingredients'])
                    )
                )
            );
        }
    }

    return $recipe;
}
