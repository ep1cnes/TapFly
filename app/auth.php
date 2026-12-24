<?php
declare(strict_types=1);
// Accounts: sign in with a password, a link sent by email, or Google. Nothing opens until the address is confirmed.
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
    $q = db()->prepare($by === 'google_sub' ? 'SELECT id, email, google_sub, password_hash, verified_at FROM users WHERE google_sub = ?' : 'SELECT id, email, google_sub, password_hash, verified_at FROM users WHERE email = ?');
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

/** Changes with the password, so a new password ends every other session of the account. */
function password_mark(?string $hash): string { return hash('sha256', 'password|' . $hash); }

function start_user(int $id, ?string $hash): void {
    session_regenerate_id(true);
    unset($_SESSION['proven']);
    $_SESSION['user'] = $id;
    $_SESSION['mark'] = password_mark($hash);
    $_SESSION['token'] = bin2hex(random_bytes(32));
}

/**
 * Signs in the owner of a proven address and unlocks the account. $sub links their Google account to it.
 * Anyone can create an account with somebody else's address, so a password from before the proof is kept only
 * when this browser is signed in with it. Otherwise it is replaced with $hash, or removed.
 */
function sign_in(string $email, ?string $sub = null, string $name = '', ?string $hash = null): void {
    $email = mb_strtolower($email);
    $name = mb_substr($name, 0, 120);
    $db = db();
    $user = find_user('email', $email);
    if (!$user) {
        try {
            $db->prepare('INSERT INTO users (email, google_sub, name, created_at, last_login_at, verified_at) VALUES (?, ?, ?, ?, ?, ?)')->execute([$email, $sub, $name, utc(), utc(), utc()]);
        } catch (PDOException $x) {
            if (!str_starts_with((string) $x->getCode(), '23')) { throw $x; } // two sign-ins at once: the other one created it
        }
        $user = find_user('email', $email);
    }
    if (!$user['verified_at']) {
        if ((session_user()['id'] ?? null) !== $user['id']) { $user['password_hash'] = $hash; }
        $db->prepare('UPDATE users SET verified_at = ?, password_hash = ? WHERE id = ?')->execute([utc(), $user['password_hash'], $user['id']]);
    }
    $db->prepare("UPDATE users SET last_login_at = ?, google_sub = COALESCE(?, google_sub), name = CASE WHEN name = '' THEN ? ELSE name END WHERE id = ?")->execute([utc(), $sub, $name, $user['id']]);
    start_user((int) $user['id'], $user['password_hash']);
    $_SESSION['proven'] = time(); // may set a new password without the old one, for a while
}

/** Signed-in person, also when the address is not confirmed yet. Use current_user() for anything beyond the "confirm your email" page. */
function session_user(): ?array {
    if (empty($_SESSION['user'])) { return null; }
    $q = db()->prepare('SELECT id, email, name, password_hash, verified_at FROM users WHERE id = ?');
    $q->execute([$_SESSION['user']]);
    $u = $q->fetch() ?: null;
    if (!$u || !hash_equals(password_mark($u['password_hash']), $_SESSION['mark'] ?? '')) { return null; }
    $u['admin'] = $u['verified_at'] !== null && in_array($u['email'], admin_emails(), true);
    return $u;
}

/** Signed-in person with a confirmed address, or null. */
function current_user(): ?array {
    $u = session_user();
    return $u && $u['verified_at'] !== null ? $u : null;
}

/** 8 characters at least; bcrypt reads at most 72 bytes. */
function password_ok(string $p): bool { return mb_strlen($p) >= 8 && strlen($p) <= 72 && !str_contains($p, "\0"); }

/**
 * Counts an attempt with a password and says whether it may go on: 10 in 15 minutes from one connection, 20 for one address.
 * A refused attempt is not counted, so waiting always helps. Signing in with an emailed link is not affected.
 */
function password_try(string $email): bool {
    $db = db();
    $who = keyed_hash($email);
    $db->prepare('DELETE FROM login_tries WHERE created_at < ?')->execute([utc(-86400)]);
    $db->prepare('INSERT INTO login_tries (ip_hash, email_hash, created_at) VALUES (?, ?, ?)')->execute([ip_hash(), $who, utc()]);
    $id = $db->lastInsertId();
    $q = $db->prepare('SELECT SUM(CASE WHEN ip_hash = ? THEN 1 ELSE 0 END), SUM(CASE WHEN email_hash = ? THEN 1 ELSE 0 END) FROM login_tries WHERE created_at > ?');
    $q->execute([ip_hash(), $who, utc(-900)]);
    [$byIp, $byEmail] = $q->fetch(PDO::FETCH_NUM);
    if ($byIp <= 10 && $byEmail <= 20) { return true; }
    $db->prepare('DELETE FROM login_tries WHERE id = ?')->execute([$id]);
    return false;
}

function password_clear(string $email): void {
    db()->prepare('DELETE FROM login_tries WHERE ip_hash = ? AND email_hash = ?')->execute([ip_hash(), keyed_hash($email)]);
}

/** Emails a sign-in link. Returns null when it was sent, otherwise the note to show. */
function send_link(string $email): ?string {
    global $lang;
    if (!mail_ready()) { return 'mail-off'; }
    if (!link_allowed($email, false)) { return 'limit'; }
    $link = make_link($email, LINK_LOGIN);
    $title = $lang === 'sl' ? 'Potrditev e-pošte za TapFly' : 'Confirm your email for TapFly';
    $sent = send_mail($email, $title, mail_body($title,
        '<p>' . t('Povezava potrdi vaš naslov in vas prijavi. Velja 30 minut in deluje enkrat. Če je niste zahtevali, to sporočilo prezrite.', 'The link confirms your address and signs you in. It is valid for 30 minutes and works once. If you did not ask for it, ignore this email.') . '</p>',
        $lang === 'sl' ? 'Potrdi e-pošto in me prijavi' : 'Confirm my email and sign me in', $link), 'login/' . substr(hash('sha256', $link), 0, 40));
    if (!$sent) { return 'mail-failed'; }
    $_SESSION['sent_to'] = $email;
    return null;
}

/** Leaves a one-time message for the account page and goes there. */
function to_account(?string $note = null): never {
    if ($note) { $_SESSION['note'] = $note; }
    header('Location: ' . url('account'), true, 303);
    exit;
}

/** After signing in: back to the page the person came from, otherwise to the account page. */
function after_sign_in(?string $note = null): never {
    $back = $_SESSION['back'] ?? null;
    unset($_SESSION['back']);
    if (!$back || time() - $back['at'] > 1800) { to_account($note); }
    header('Location: ' . ($back['page'] === 'admin' ? url('admin') : url('contact') . '?izdelek=' . $back['topic']), true, 303);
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

/** The link belongs to a new account whose password this browser has not proven: the person must choose their own. */
function link_asks_password(string $email): bool {
    $u = find_user('email', $email);
    return $u && !$u['verified_at'] && (session_user()['id'] ?? null) !== $u['id'];
}

/**
 * Runs the account page. Returns user, locked (address not confirmed yet), list, note, link (token to confirm), email,
 * inquiry (the request it confirms), choose (link needs a new password), new (sign-up form), old (current password needed), token.
 */
function account_handle(): array {
    open_session();
    header('Cache-Control: no-store');
    $r = ['user' => null, 'locked' => false, 'list' => [], 'note' => $_SESSION['note'] ?? null, 'link' => null, 'email' => '', 'inquiry' => null, 'choose' => false, 'new' => isset($_GET['nov']), 'old' => false];
    unset($_SESSION['note']);
    $back = $_GET['nazaj'] ?? null; // came from the contact form, with this topic chosen
    if (is_string($back) && preg_match('/^[a-z]{1,20}$/', $back)) { $_SESSION['back'] = ['page' => 'contact', 'topic' => $back, 'at' => time()]; }
    try {
        $link = $_GET['link'] ?? null;
        if ($_SERVER['REQUEST_METHOD'] === 'POST') { $link = account_post($r); }
        if (is_string($link)) {
            $found = link_find($link);
            if ($found) {
                $r = ['link' => $link, 'email' => $found['email'], 'inquiry' => $found['inquiry_id'] ? $found : null, 'choose' => link_asks_password($found['email'])] + $r;
            } else {
                $r['note'] = 'link-used';
            }
        }
        $r['user'] = session_user();
        $r['locked'] = $r['user'] && $r['user']['verified_at'] === null;
        if ($r['user'] && !$r['locked'] && !$r['link']) {
            $r['old'] = asks_old_password($r['user']);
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
        $r = ['user' => null, 'locked' => false, 'link' => null, 'note' => 'down'] + $r;
    }
    $r['token'] = $_SESSION['token'];
    return $r;
}

/** The current password is needed for a change, except shortly after signing in with a link or Google (forgotten password). */
function asks_old_password(array $user): bool {
    return $user['password_hash'] !== null && time() - ($_SESSION['proven'] ?? 0) > 1800;
}

/** Handles a sent form. Redirects when it worked; otherwise sets the note and returns the link that is still being confirmed, if any. */
function account_post(array &$r): ?string {
    $raw = static fn (string $k): string => is_string($_POST[$k] ?? null) ? $_POST[$k] : '';
    $post = static fn (string $k): string => trim($raw($k));
    $fail = static function (string $note, int $status = 422) use (&$r): null {
        http_response_code($status);
        $r['note'] = $note;
        return null;
    };
    if (!hash_equals($_SESSION['token'], $post('token'))) { return $fail('expired', 403); }
    $do = $post('do');
    if ($do === 'out') {
        $_SESSION = [];
        session_regenerate_id(true);
        to_account('out');
    }
    if ($do === 'confirm') {
        $found = link_find($post('link'));
        if (!$found) { to_account('link-used'); }
        $hash = null;
        if (link_asks_password($found['email'])) {
            if (!password_ok($raw('password'))) {
                $fail('password');
                return $post('link');
            }
            $hash = password_hash($raw('password'), PASSWORD_DEFAULT);
        }
        $q = db()->prepare('UPDATE email_links SET used_at = ? WHERE token_hash = ? AND used_at IS NULL AND expires_at > ?');
        $q->execute([utc(), hash('sha256', $post('link')), utc()]);
        if ($q->rowCount() !== 1) { to_account('link-used'); }
        if ($found['inquiry_id']) {
            db()->prepare('UPDATE inquiries SET contact_verified_at = ? WHERE id = ? AND contact_verified_at IS NULL')->execute([utc(), $found['inquiry_id']]);
        }
        $g = $_SESSION['link_google'] ?? null;
        unset($_SESSION['link_google']);
        $link = $g && $g['email'] === $found['email'] && time() - $g['at'] < 1800 && !find_user('google_sub', $g['sub']);
        sign_in($found['email'], $link ? $g['sub'] : null, $link ? $g['name'] : '', $hash);
        after_sign_in('in');
    }
    if ($do === 'resend' || $do === 'password') {
        $u = session_user();
        if (!$u) { to_account('expired'); }
        if ($do === 'resend') { to_account($u['verified_at'] ? null : (send_link($u['email']) ?? 'mail-sent')); }
        if (!$u['verified_at']) { to_account(); }
        if (asks_old_password($u)) {
            if (!password_try($u['email'])) { return $fail('tries', 429); }
            if (!password_verify($raw('old'), $u['password_hash'])) { return $fail('old'); }
            password_clear($u['email']);
        }
        if (!password_ok($raw('password'))) { return $fail('password'); }
        $hash = password_hash($raw('password'), PASSWORD_DEFAULT);
        db()->prepare('UPDATE users SET password_hash = ? WHERE id = ?')->execute([$hash, $u['id']]);
        start_user((int) $u['id'], $hash);
        to_account('password-saved');
    }

    $r['new'] = $do === 'new';
    $r['email'] = mb_substr($post('email'), 0, 160);
    $email = mb_strtolower($r['email']);
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) { return $fail('email'); }
    if ($do === 'mail') {
        $note = send_link($email);
        if ($note) { return $fail($note, ['mail-off' => 503, 'limit' => 429, 'mail-failed' => 502][$note]); }
        to_account('mail-sent');
    }
    if ($do !== 'login' && $do !== 'new') { to_account(); }
    if (!password_try($email)) { return $fail('tries', 429); }
    $user = find_user('email', $email);
    $right = password_verify($raw('password'), $user['password_hash'] ?? '');
    if ($do === 'login' && !$right) { return $fail('wrong'); }
    if (!$right) {
        if (!password_ok($raw('password'))) { return $fail('password'); }
        // Accounts nobody confirmed for a week are removed, so an address is not blocked by a stranger or a typo
        db()->prepare('DELETE FROM users WHERE verified_at IS NULL AND created_at < ?')->execute([utc(-604800)]);
        $hash = password_hash($raw('password'), PASSWORD_DEFAULT);
        try {
            db()->prepare('INSERT INTO users (email, name, password_hash, created_at, last_login_at) VALUES (?, ?, ?, ?, ?)')->execute([$email, '', $hash, utc(), utc()]);
        } catch (PDOException $x) {
            if (!str_starts_with((string) $x->getCode(), '23')) { throw $x; }
            return $fail('taken');
        }
        $user = find_user('email', $email);
        start_user((int) $user['id'], $hash);
        to_account(send_link($email) ?? 'mail-sent');
    }
    password_clear($email);
    db()->prepare('UPDATE users SET last_login_at = ? WHERE id = ?')->execute([utc(), $user['id']]);
    start_user((int) $user['id'], $user['password_hash']);
    if (!$user['verified_at']) { to_account(); }
    after_sign_in();
}
