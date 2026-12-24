<?php
declare(strict_types=1);
// Admin page: switching between the versions of the website. Open to signed-in people whose confirmed address is in ADMIN_EMAIL.
require_once __DIR__ . '/auth.php';

const ADMIN_PHRASE = 'CONFIRM CHANGE';

function to_admin(?string $note = null): never {
    if ($note) { $_SESSION['admin_note'] = $note; }
    header('Location: ' . url('admin'), true, 303);
    exit;
}

/** Handles the page. Returns in, down, note, pick (chosen version), ask (confirmation open), wrong (phrase was wrong), token. */
function admin_handle(): array {
    header('Cache-Control: no-store');
    $r = ['in' => false, 'down' => false, 'note' => $_SESSION['admin_note'] ?? null, 'pick' => live_site(), 'ask' => false, 'wrong' => false, 'token' => $_SESSION['token']];
    unset($_SESSION['admin_note']);
    try {
        $user = session_user();
    } catch (PDOException $x) {
        error_log('admin page, database error ' . $x->getCode());
        http_response_code(503);
        return ['down' => true] + $r;
    }
    if (!$user || $user['verified_at'] === null) {
        $_SESSION['back'] = ['page' => 'admin', 'at' => time()];
        to_account();
    }
    if (!$user['admin']) {
        http_response_code(403);
        return $r;
    }
    $r['in'] = true;
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') { return $r; }

    $post = static fn (string $k): string => is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
    if (!hash_equals($_SESSION['token'], $post('token'))) { to_admin('expired'); }
    $do = $post('do');
    $site = $post('site');
    if (!isset(sites()[$site])) { to_admin(); }
    if ($do === 'preview') {
        $_SESSION['preview'] = $site;
        header('Location: ' . url('home'), true, 303);
        exit;
    }
    if ($site === live_site()) { to_admin('same'); }
    $r['pick'] = $site;
    $r['ask'] = true;
    if ($do !== 'change') { return $r; }
    if (mb_strtoupper((string) preg_replace('/\s+/u', ' ', $post('phrase'))) !== ADMIN_PHRASE) {
        http_response_code(422);
        $r['wrong'] = true;
        return $r;
    }
    try {
        set_live_site($site);
    } catch (PDOException $x) {
        error_log('admin switch, database error ' . $x->getCode());
        to_admin('down');
    }
    unset($_SESSION['preview']);
    to_admin('changed');
}
