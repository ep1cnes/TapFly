<?php
declare(strict_types=1);
// Returns a new PDO connection: Neon Postgres when DATABASE_URL is set (Render), otherwise local MariaDB.
// Throws PDOException when the database is unavailable.
return (static function (): PDO {
    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_TIMEOUT => 5,
    ];
    $address = getenv('DATABASE_URL');
    if (!$address) {
        return new PDO('mysql:host=127.0.0.1;port=3306;dbname=tapfly;charset=utf8mb4', 'root', '', $options + [PDO::ATTR_EMULATE_PREPARES => false]);
    }
    $u = parse_url($address);
    if (!isset($u['host'], $u['path'])) { throw new PDOException('DATABASE_URL is not a valid address'); }
    $dsn = sprintf("pgsql:host=%s;port=%d;dbname=%s;sslmode=require;options='endpoint=%s'",
        $u['host'], $u['port'] ?? 5432, rawurldecode(ltrim($u['path'], '/')), explode('.', $u['host'])[0]);
    // Values are still bound separately; only named server-side statements are off, because of the connection pooler
    return new PDO($dsn, rawurldecode($u['user'] ?? ''), rawurldecode($u['pass'] ?? ''), $options + [PDO::PGSQL_ATTR_DISABLE_PREPARES => true]);
})();
