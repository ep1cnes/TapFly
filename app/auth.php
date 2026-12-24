<?php
declare(strict_types=1);
// Accounts: sign in with Google or with a link sent by email. There are no passwords.
require_once __DIR__ . '/session.php';
require_once __DIR__ . '/mail.php';

const LINK_LOGIN = 1800;      // sign-in link: 30 minutes
const LINK_INQUIRY = 604800;  // confirmation link after a request: 7 days

function google_ready(): bool { return env('GOOGLE_CLIENT_ID') && env('GOOGLE_CLIENT_SECRET'); }
function mail_ready(): bool { return (bool) env('RESEND_API_KEY'); }
function google_redirect(): string { return site_url() . '/prijava/google'; }

/** Owner's addresses: they receive requests and see all of them. */
function admin_emails(): array {
    return array_values(array_filter(array_map(fn ($a) => mb_strtolower(trim($a)), explode(',', env('ADMIN_EMAIL') ?? '')), fn ($a) => filter_var($a, FILTER_VALIDATE_EMAIL)));
}

/**
 * May another email go to this address? Counts sign-in links and confirmations of requests separately,
 * so nobody can lock a person out of signing in by sending the contact form with their address.
 */
function link_allowed(string $email, bool $inquiry): bool {
    $kind = $inquiry ? 'inquiry_id IS NOT NULL' : 'inquiry_id IS NULL';
    $q = db()->prepare("SELECT SUM(CASE WHEN ip_hash = ? THEN 1 ELSE 0 END), SUM(CASE WHEN email = ? THEN 1 ELSE 0 END) FROM email_links WHERE created_at > ? AND $kind");
    $q->execute([ip_hash(), mb_strtolower($email), utc(-3600)]);
    [$byIp, $byEmail] = $q->fetch(PDO::FETCH_NUM);
    return $byIp < 8 && $byEmail < ($inquiry ? 2 : 4);
}

/** Creates a one-time link that proves the address, and the request it was sent for. Only its hash is stored. */
function make_link(string $email, int $seconds, ?int $inquiry = null): string {
    $token = bin2hex(random_bytes(32));
    db()->prepare('DELETE FROM email_links WHERE expires_at < ?')->execute([utc(-3600)]);
    db()->prepare('INSERT INTO email_links (token_hash, email, inquiry_id, ip_hash, created_at, expires_at) VALUES (?, ?, ?, ?, ?, ?)')
        ->execute([hash('sha256', $token), mb_strtolower($email), $inquiry, ip_hash(), utc(), utc($seconds)]);
    return full_url('account') . '?link=' . $token;
}

/** A valid unused link: email, inquiry_id and, when it confirms a request, its business and town. Null when not valid. */
function link_find(string $token): ?array {
    $q = db()->prepare('SELECT l.email, l.inquiry_id, i.business, i.town FROM email_links l LEFT JOIN inquiries i ON i.id = l.inquiry_id WHERE l.token_hash = ? AND l.used_at IS NULL AND l.expires_at > ?');
    $q->execute([hash('sha256', $token), utc()]);
    return $q->fetch() ?: null;
}

function find_user(string $by, string $value): ?array {
    $q = db()->prepare($by === 'google_sub' ? 'SELECT id, email, google_sub FROM users WHERE google_sub = ?' : 'SELECT id, email, google_sub FROM users WHERE email = ?');
    $q->execute([$value]);
    return $q->fetch() ?: null;
}

/**
 * Is Google's word enough for this address? Only when Google runs the mailbox (gmail.com or a Workspace domain)
 * and nothing contradicts what we already know. Otherwise the person proves the address with an emailed link.
 */
function google_trusted(array $claims): bool {
    $email = mb_strtolower($claims['email']);
    $domain = substr(strrchr($email, '@'), 1);
    $known = find_user('google_sub', $claims['sub']);
    if ($known) { return $known['email'] === $email; }
    $same = find_user('email', $email);
    if ($same && $same['google_sub'] !== null) { return false; } // the address already belongs to another Google account
    return $domain === 'gmail.com' || is_string($claims['hd'] ?? null) && mb_strtolower($claims['hd']) === $domain;
}

/** Signs in the owner of a proven address. $sub links their Google account to it. */
function sign_in(string $email, ?string $sub = null, string $name = ''): void {
    $email = mb_strtolower($email);
    $name = mb_substr($name, 0, 120);
    $db = db();
    $user = find_user('email', $email);
    if (!$user) {
        try {
            $db->prepare('INSERT INTO users (email, google_sub, name, created_at, last_login_at) VALUES (?, ?, ?, ?, ?)')->execute([$email, $sub, $name, utc(), utc()]);
        } catch (PDOException $x) {
            if (!str_starts_with((string) $x->getCode(), '23')) { throw $x; } // two sign-ins at once: the other one created it
        }
        $user = find_user('email', $email);
    } else {
        $db->prepare("UPDATE users SET last_login_at = ?, google_sub = COALESCE(?, google_sub), name = CASE WHEN name = '' THEN ? ELSE name END WHERE id = ?")->execute([utc(), $sub, $name, $user['id']]);
    }
    session_regenerate_id(true);
    $_SESSION['user'] = (int) $user['id'];
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

function current_user(): ?array {
    if (empty($_SESSION['user'])) { return null; }
    $q = db()->prepare('SELECT id, email, name FROM users WHERE id = ?');
    $q->execute([$_SESSION['user']]);
    $u = $q->fetch() ?: null;
    if ($u) { $u['admin'] = in_array($u['email'], admin_emails(), true); }
    return $u;
}

/** Leaves a one-time message for the account page and goes there. */
function to_account(?string $note = null): never {
    if ($note) { $_SESSION['note'] = $note; }
    header('Location: ' . url('account'), true, 303);
    exit;
}

/** After signing in: back to the form if the person came from it, otherwise to the account page. */
function after_sign_in(?string $note = null): never {
    $back = $_SESSION['back'] ?? null;
    unset($_SESSION['back']);
    if (!$back || time() - $back['at'] > 1800) { to_account($note); }
    header('Location: ' . url('contact') . '?izdelek=' . $back['topic'], true, 303);
    exit;
}

/** /prijava/google: first visit sends the person to Google, second one comes back with a code. */
function google_flow(): never {
    global $lang;
    open_session();
    if (!isset($_GET['code']) && !isset($_GET['error'])) {
        $lang = ($_GET['lang'] ?? '') === 'sl' ? 'sl' : 'en';
        if (!google_ready()) { to_account('google-off'); }
        $verifier = rtrim(strtr(base64_encode(random_bytes(48)), '+/', '-_'), '=');
        $_SESSION['google'] = ['state' => bin2hex(random_bytes(24)), 'nonce' => bin2hex(random_bytes(24)), 'verifier' => $verifier, 'lang' => $lang, 'at' => time()];
        header('Location: https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
            'client_id' => env('GOOGLE_CLIENT_ID'), 'redirect_uri' => google_redirect(), 'response_type' => 'code', 'scope' => 'openid email profile',
            'state' => $_SESSION['google']['state'], 'nonce' => $_SESSION['google']['nonce'], 'prompt' => 'select_account', 'hl' => $lang,
            'code_challenge' => rtrim(strtr(base64_encode(hash('sha256', $verifier, true)), '+/', '-_'), '='), 'code_challenge_method' => 'S256',
        ]), true, 302);
        exit;
    }
    $g = $_SESSION['google'] ?? null;
    unset($_SESSION['google']);
    $lang = $g['lang'] ?? 'en';
    $state = $_GET['state'] ?? '';
    if (!$g || !is_string($state) || !hash_equals($g['state'], $state) || time() - $g['at'] > 900) { to_account('google-expired'); }
    if (isset($_GET['error']) || !is_string($_GET['code'] ?? null)) { to_account('google-cancelled'); }

    $claims = google_claims($_GET['code'], $g);
    if (!$claims) { to_account('google-failed'); }
    try {
        $name = is_string($claims['name'] ?? null) ? $claims['name'] : '';
        if (!google_trusted($claims)) {
            // Linked once the same browser confirms the address with an emailed link
            $_SESSION['link_google'] = ['email' => mb_strtolower($claims['email']), 'sub' => $claims['sub'], 'name' => $name, 'at' => time()];
            to_account('google-email');
        }
        sign_in($claims['email'], $claims['sub'], $name);
    } catch (PDOException $x) {
        error_log('sign-in not saved, database error ' . $x->getCode());
        to_account('down');
    }
    after_sign_in();
}

/** Swaps the code for the person's details. The answer comes straight from Google over TLS, so its signature needs no separate check. */
function google_claims(string $code, array $g): ?array {
    $c = curl_init('https://oauth2.googleapis.com/token');
    curl_setopt_array($c, [
        CURLOPT_POST => true, CURLOPT_RETURNTRANSFER => true, CURLOPT_CONNECTTIMEOUT => 4, CURLOPT_TIMEOUT => 8,
        CURLOPT_POSTFIELDS => http_build_query(['code' => $code, 'client_id' => env('GOOGLE_CLIENT_ID'), 'client_secret' => env('GOOGLE_CLIENT_SECRET'),
            'redirect_uri' => google_redirect(), 'grant_type' => 'authorization_code', 'code_verifier' => $g['verifier']]),
    ]);
    $answer = curl_exec($c);
    if (curl_getinfo($c, CURLINFO_RESPONSE_CODE) !== 200) { error_log('Google sign-in failed, status ' . curl_getinfo($c, CURLINFO_RESPONSE_CODE)); return null; }
    $jwt = json_decode((string) $answer, true)['id_token'] ?? '';
    return google_check(is_string($jwt) ? $jwt : '', $g['nonce'], (string) env('GOOGLE_CLIENT_ID'));
}

/** Reads the id_token and accepts it only when it is for this site, this sign-in and a verified address. */
function google_check(string $jwt, string $nonce, string $client): ?array {
    $p = json_decode((string) base64_decode(strtr(explode('.', $jwt)[1] ?? '', '-_', '+/')), true);
    $ok = is_array($p)
        && in_array($p['iss'] ?? '', ['https://accounts.google.com', 'accounts.google.com'], true)
        && $client !== '' && ($p['aud'] ?? '') === $client
        && (int) ($p['exp'] ?? 0) > time()
        && hash_equals($nonce, (string) ($p['nonce'] ?? ''))
        && ($p['email_verified'] ?? false) === true
        && is_string($p['sub'] ?? null) && $p['sub'] !== '' && filter_var($p['email'] ?? '', FILTER_VALIDATE_EMAIL);
    return $ok ? $p : null;
}

/** Runs the account page. Returns user, list, note, link (token to confirm), email, inquiry (the request it confirms), token. */
function account_handle(): array {
    open_session();
    header('Cache-Control: no-store');
    $r = ['user' => null, 'list' => [], 'note' => $_SESSION['note'] ?? null, 'link' => null, 'email' => '', 'inquiry' => null];
    unset($_SESSION['note']);
    $back = $_GET['nazaj'] ?? null; // came from the contact form, with this topic chosen
    if (is_string($back) && preg_match('/^[a-z]{1,20}$/', $back)) { $_SESSION['back'] = ['topic' => $back, 'at' => time()]; }
    try {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { account_post($r); }
        $link = $_GET['link'] ?? null;
        if (is_string($link) && $r['note'] === null) {
            $found = link_find($link);
            if ($found) { $r['link'] = $link; $r['email'] = $found['email']; $r['inquiry'] = $found['inquiry_id'] ? $found : null; } else { $r['note'] = 'link-used'; }
        }
        $r['user'] = current_user();
        if ($r['user'] && !$r['link']) {
            $cols = 'SELECT id, created_at, topic, business, town, contact, contact_type, best_time, message, contact_verified_at, notified_at FROM inquiries';
            if ($r['user']['admin']) {
                $q = db()->query("$cols ORDER BY id DESC LIMIT 100");
            } else {
                $q = db()->prepare("$cols WHERE contact_type = 'email' AND LOWER(contact) = ? ORDER BY id DESC LIMIT 100");
                $q->execute([$r['user']['email']]);
            }
            $r['list'] = $q->fetchAll();
        }
    } catch (PDOException $x) {
        error_log('account page, database error ' . $x->getCode());
        http_response_code(503);
        $r['note'] = 'down';
    }
    $r['token'] = $_SESSION['token'];
    return $r;
}

function account_post(array &$r): void {
    $post = static fn (string $k): string => is_string($_POST[$k] ?? null) ? trim($_POST[$k]) : '';
    if (!hash_equals($_SESSION['token'], $post('token'))) {
        http_response_code(403);
        $r['note'] = 'expired';
        return;
    }
    if ($post('do') === 'out') {
        $_SESSION = [];
        session_regenerate_id(true);
        to_account('out');
    }
    if ($post('do') === 'confirm') {
        $found = link_find($post('link'));
        $q = db()->prepare('UPDATE email_links SET used_at = ? WHERE token_hash = ? AND used_at IS NULL AND expires_at > ?');
        $q->execute([utc(), hash('sha256', $post('link')), utc()]);
        if (!$found || $q->rowCount() !== 1) { to_account('link-used'); }
        if ($found['inquiry_id']) {
            db()->prepare('UPDATE inquiries SET contact_verified_at = ? WHERE id = ? AND contact_verified_at IS NULL')->execute([utc(), $found['inquiry_id']]);
        }
        $g = $_SESSION['link_google'] ?? null;
        unset($_SESSION['link_google']);
        $link = $g && $g['email'] === $found['email'] && time() - $g['at'] < 1800 && !find_user('google_sub', $g['sub']);
        sign_in($found['email'], $link ? $g['sub'] : null, $link ? $g['name'] : '');
        after_sign_in('in');
    }
    $r['email'] = mb_substr($post('email'), 0, 160);
    if (!filter_var($r['email'], FILTER_VALIDATE_EMAIL)) {
        http_response_code(422);
        $r['note'] = 'email';
        return;
    }
    if (!mail_ready()) {
        http_response_code(503);
        $r['note'] = 'mail-off';
        return;
    }
    if (!link_allowed($r['email'], false)) {
        http_response_code(429);
        $r['note'] = 'limit';
        return;
    }
    $link = make_link($r['email'], LINK_LOGIN);
    $sent = send_mail($r['email'], $GLOBALS['lang'] === 'sl' ? 'Prijava v TapFly' : 'Sign in to TapFly', mail_body(
        $GLOBALS['lang'] === 'sl' ? 'Prijava v TapFly' : 'Sign in to TapFly',
        '<p>' . t('Povezava velja 30 minut in deluje enkrat. Če prijave niste zahtevali, to sporočilo prezrite.', 'The link is valid for 30 minutes and works once. If you did not ask to sign in, ignore this email.') . '</p>',
        $GLOBALS['lang'] === 'sl' ? 'Potrdi e-pošto in me prijavi' : 'Confirm my email and sign me in', $link), 'login/' . substr(hash('sha256', $link), 0, 40));
    if (!$sent) {
        http_response_code(502);
        $r['note'] = 'mail-failed';
        return;
    }
    $_SESSION['sent_to'] = $r['email'];
    to_account('mail-sent');
}
