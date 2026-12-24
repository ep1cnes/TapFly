<?php
declare(strict_types=1);
require __DIR__ . '/app/bootstrap.php';

$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
$path = substr($path, strlen($base));

if ($path === '' || $path === '/' || $path === '/index.php') {
    header('Location: ' . $base . '/en/', true, 302);
    exit;
}

if ($path === '/prijava/google') {
    require __DIR__ . '/app/auth.php';
    google_flow();
}

$parts = explode('/', trim($path, '/'));
$lang = $parts[0] === 'sl' ? 'sl' : 'en';
$slug = count($parts) === 1 ? '' : (count($parts) === 2 ? $parts[1] : null);
if (in_array($parts[0], ['sl', 'en'], true) && $slug !== null) {
    foreach ($routes as $key => $r) {
        if ($r[$lang === 'sl' ? 0 : 1] === $slug) { $page = $key; }
    }
}
// One address per page: /sl becomes /sl/, /sl/cenik/ becomes /sl/cenik
if ($page !== '404' && $base . $path !== url($page)) {
    header('Location: ' . url($page), true, 301);
    exit;
}
if ($page === '404') { http_response_code(404); }

header("Content-Security-Policy: default-src 'self'; img-src 'self' data:; style-src 'self' 'unsafe-inline'; frame-ancestors 'none'; base-uri 'self'; form-action 'self'");
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

// Only somebody who already has our cookie can be an owner looking at a preview
if ($page === 'admin' || isset($_COOKIE['tapfly'])) { open_session(); }

ob_start();
require __DIR__ . '/app/pages/' . $page . '.php';
$content = ob_get_clean();
require __DIR__ . '/app/layout.php';
