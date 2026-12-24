<?php
declare(strict_types=1);
// Settings, session and helpers shared by the visit form and the account page.

/** Setting from the server, or on a local computer from .env.dev (never from .env.local, which is live). */
function env(string $key): ?string {
    static $file = null;
    $v = getenv($key);
    if ($v !== false && $v !== '') { return $v; }
    if ($file === null) {
        $path = dirname(__DIR__) . '/.env.dev';
        $file = !getenv('RENDER') && is_file($path) ? (parse_ini_file($path, false, INI_SCANNER_RAW) ?: []) : [];
    }
    $v = trim((string) ($file[$key] ?? ''));
    return $v === '' ? null : $v;
}

/** Fixed public address for links in emails and for Google. Never taken from the request: the visitor controls that. */
function site_url(): string {
    global $base;
    return rtrim(env('APP_URL') ?? env('RENDER_EXTERNAL_URL') ?? 'http://localhost' . $base, '/');
}

/** Full address of a page, for emails. */
function full_url(string $key): string {
    global $base;
    return site_url() . substr(url($key), strlen($base));
}

function open_session(): void {
    global $base;
    if (session_status() === PHP_SESSION_ACTIVE) { return; }
    session_name('tapfly');
    session_set_cookie_params([
        'path' => $base . '/', 'httponly' => true, 'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS']) || ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https',
    ]);
    session_start(['use_strict_mode' => 1, 'gc_maxlifetime' => 28800]);
    $_SESSION['token'] ??= bin2hex(random_bytes(32));
}

/** Keyed hash of the visitor's address. The address itself is never stored. */
function ip_hash(): string {
    $ip = $_SERVER['REMOTE_ADDR'] ?? '';
    // On Render every request comes through its proxy, which passes the visitor's address on
    if (getenv('RENDER')) {
        $ip = $_SERVER['HTTP_CF_CONNECTING_IP'] ?? trim(explode(',', $_SERVER['HTTP_X_FORWARDED_FOR'] ?? $ip)[0]);
    }
    return keyed_hash($ip);
}

function keyed_hash(string $s): string { return hash_hmac('sha256', $s, 'inquiry-rate|' . (getenv('DATABASE_URL') ?: __FILE__)); }

function db(): PDO {
    static $db = null;
    return $db ??= require __DIR__ . '/db.php';
}

function utc(int $offset = 0): string { return gmdate('Y-m-d H:i:s', time() + $offset); }
