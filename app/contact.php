<?php
declare(strict_types=1);
// Visit request form: session, checks and storage. Error texts are ready HTML (t() escapes); values are raw.

require_once __DIR__ . '/auth.php';

const CONTACT_LIMITS = ['business' => 120, 'town' => 80, 'contact' => 160, 'message' => 1500];
const CONTACT_TOPICS = ['obisk', 'stojalo'];
const CONTACT_DAYS = ['pon', 'tor', 'sre', 'cet', 'pet'];
const CONTACT_PARTS = ['dop', 'pop'];
const CONTACT_MIN_SECONDS = 3;
const CONTACT_PER_HOUR = 5;

/** One posted text, always valid UTF-8 without control characters. */
function contact_text(string $name, bool $lines = false): string {
    $v = $_POST[$name] ?? '';
    if (!is_string($v) || !mb_check_encoding($v, 'UTF-8')) { return ''; }
    $v = str_replace(["\r\n", "\r"], "\n", $v);
    if (!$lines) { $v = preg_replace('/\s+/u', ' ', $v); }
    return trim(preg_replace('/[\x00-\x08\x0B-\x1F\x7F]/', '', $v));
}

/** 'phone', 'email' or null. */
function contact_type(string $v): ?string {
    if (str_contains($v, '@')) { return filter_var($v, FILTER_VALIDATE_EMAIL) ? 'email' : null; }
    $ok = preg_match('~^\+?[\d\s()./-]+$~', $v) && preg_match('/^\d{8,15}$/', preg_replace('/\D/', '', $v));
    return $ok ? 'phone' : null;
}

/** Stores the request and returns its number. 0 when this address has already sent too many in the last hour. */
function contact_save(array $v, string $type, bool $proven): int {
    global $lang;
    $db = db();
    $hash = ip_hash();
    $hourAgo = utc(-3600);
    $db->prepare('UPDATE inquiries SET ip_hash = NULL WHERE ip_hash IS NOT NULL AND created_at < ?')->execute([$hourAgo]);
    $q = $db->prepare('SELECT COUNT(*) FROM inquiries WHERE ip_hash = ?');
    $q->execute([$hash]);
    if ((int) $q->fetchColumn() >= CONTACT_PER_HOUR) { return 0; }
    $db->prepare('INSERT INTO inquiries (created_at, lang, topic, business, town, contact, contact_type, best_time, message, marketing_consent, ip_hash, contact_verified_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)')
        ->execute([utc(), $lang, $v['topic'], $v['business'], $v['town'], $v['contact'], $type, implode(',', $v['time']), $v['message'], $v['news'] ? 1 : 0, $hash, $proven ? utc() : null]);
    return (int) $db->lastInsertId();
}

/**
 * Tells the owner about a saved request and asks the sender to confirm their address.
 * The request is already stored, so a failed email loses nothing. True when the sender was emailed.
 */
function contact_mail(int $id, array $v, string $type, bool $proven): bool {
    $topics = ['obisk' => 'Kartica zvestobe', 'stojalo' => 'Stojalo za pult'];
    $rows = ['Salon ali podjetje' => $v['business'], 'Kraj' => $v['town'], $type === 'email' ? 'E-pošta' : 'Telefon' => $v['contact'],
        'Zanimanje' => $topics[$v['topic']], 'Ustreza' => $v['time'] ? contact_times($v['time']) : 'kadar koli', 'Sporočilo' => $v['message'] ?: 'brez', 'Želi novosti' => $v['news'] ? 'da' : 'ne'];
    $html = '<table style="border-collapse:collapse;font-size:16px">';
    foreach ($rows as $k => $x) { $html .= '<tr><td style="padding:6px 18px 6px 0;color:#444c56;vertical-align:top">' . e($k) . '</td><td style="padding:6px 0">' . nl2br(e($x)) . '</td></tr>'; }
    $told = false;
    foreach (admin_emails() as $i => $to) {
        $told = send_mail($to, 'Povpraševanje: ' . $v['business'] . ', ' . $v['town'], mail_body('Novo povpraševanje', $html . '</table>', 'Odpri vsa povpraševanja', full_url('account')),
            'inquiry/' . $id . '/' . $i . '/' . substr(hash('sha256', $v['contact'] . utc()), 0, 12), $type === 'email' ? $v['contact'] : null) || $told;
    }
    try {
        if ($told) { db()->prepare('UPDATE inquiries SET notified_at = ? WHERE id = ?')->execute([utc(), $id]); }
        if ($type !== 'email' || $proven || !mail_ready() || !link_allowed($v['contact'], true)) { return false; }
        global $lang;
        $sl = $lang === 'sl';
        // Nothing the sender typed is repeated here, so the form cannot be used to send messages to strangers
        return send_mail($v['contact'], $sl ? 'Potrdite svoj e-poštni naslov' : 'Confirm your email address', mail_body(
            $sl ? 'Vaše povpraševanje je shranjeno' : 'Your request is saved',
            '<p>' . t('Potrdite, da je to vaš naslov. Nato lahko na strani vidite svoja povpraševanja. Povezava velja 7 dni.', 'Confirm that this is your address. You can then see your requests on the site. The link is valid for 7 days.') . '</p><p>'
                . t('Če nam niste pisali vi, sporočilo prezrite.', 'If you did not write to us, ignore this email.') . '</p>',
            $sl ? 'Potrdi moj naslov' : 'Confirm my address', make_link($v['contact'], LINK_INQUIRY, $id)), 'confirm/' . $id . '/' . bin2hex(random_bytes(6)));
    } catch (PDOException $x) {
        error_log('inquiry email step, database error ' . $x->getCode());
        return false;
    }
}

/** "tor-dop" becomes "torek dopoldne". Slovenian, for the owner. */
function contact_times(array $slots): string {
    $d = ['pon' => 'ponedeljek', 'tor' => 'torek', 'sre' => 'sreda', 'cet' => 'četrtek', 'pet' => 'petek'];
    return implode(', ', array_map(static function ($s) use ($d) { [$a, $b] = explode('-', $s); return $d[$a] . ($b === 'dop' ? ' dopoldne' : ' popoldne'); }, $slots));
}

/** What we already know about a signed-in person: their address and the salon from their latest confirmed request. */
function contact_known(array $user): array {
    $q = db()->prepare("SELECT business, town FROM inquiries WHERE contact_type = 'email' AND LOWER(contact) = ? AND contact_verified_at IS NOT NULL ORDER BY id DESC LIMIT 1");
    $q->execute([$user['email']]);
    return ($q->fetch() ?: []) + ['contact' => $user['email']];
}

/**
 * Runs the whole request. After a successful POST it redirects and ends.
 * Returns user (null|array), v (values), errors (field => HTML), problem (null|expired|check|limit|down), sent (null|array), token.
 */
function contact_handle(): array {
    open_session();
    $topic = $_GET['izdelek'] ?? '';
    $r = [
        'v' => ['business' => '', 'town' => '', 'contact' => '', 'message' => '', 'time' => [], 'news' => false,
                'topic' => in_array($topic, CONTACT_TOPICS, true) ? $topic : 'obisk'],
        'errors' => [], 'problem' => null, 'sent' => null, 'user' => null,
    ];
    try {
        $r['user'] = current_user();
        if ($r['user'] && $_SERVER['REQUEST_METHOD'] !== 'POST') { $r['v'] = contact_known($r['user']) + $r['v']; }
    } catch (PDOException $x) {
        error_log('form not prefilled, database error ' . $x->getCode()); // the empty form still works
    }
    if ($_SERVER['REQUEST_METHOD'] === 'POST') {
        contact_post($r);
    } elseif (isset($_GET['poslano'])) {
        $r['sent'] = $_SESSION['sent'] ?? null;
    }
    $_SESSION['opened'] ??= time();
    $r['token'] = $_SESSION['token'];
    return $r;
}

function contact_post(array &$r): void {
    $slots = [];
    foreach (CONTACT_DAYS as $d) { foreach (CONTACT_PARTS as $p) { $slots[] = "$d-$p"; } }
    $time = is_array($_POST['time'] ?? null) ? array_filter($_POST['time'], 'is_string') : [];
    $topic = contact_text('topic');
    $v = $r['v'] = [
        'business' => contact_text('business'), 'town' => contact_text('town'), 'contact' => contact_text('contact'),
        'message' => contact_text('message', true), 'time' => array_values(array_intersect($slots, $time)),
        'news' => contact_text('news') === '1', 'topic' => in_array($topic, CONTACT_TOPICS, true) ? $topic : 'obisk',
    ];
    $done = url('contact') . '?poslano=1';
    $token = contact_text('token');

    // The same form sent twice (double click): the first one is already saved
    if ($token !== '' && isset($_SESSION['sent']) && hash_equals($_SESSION['used'] ?? '', $token)) {
        header('Location: ' . $done, true, 303);
        exit;
    }
    if ($token === '' || !hash_equals($_SESSION['token'] ?? '', $token)) {
        http_response_code(403);
        $r['problem'] = 'expired';
        return;
    }
    if (contact_text('extra') !== '' || !$r['user'] && time() - ($_SESSION['opened'] ?? time()) < CONTACT_MIN_SECONDS) {
        http_response_code(422);
        $r['problem'] = 'check';
        return;
    }

    $e = [];
    if ($v['business'] === '') { $e['business'] = t('Vpišite ime salona ali podjetja.', 'Enter the name of your salon or business.'); }
    if ($v['town'] === '') { $e['town'] = t('Vpišite kraj, kamor naj pridemo.', 'Enter the town we should come to.'); }
    $type = contact_type($v['contact']);
    if ($v['contact'] === '') {
        $e['contact'] = t('Vpišite telefon ali e-pošto, da vas lahko dobimo.', 'Enter a phone number or email so we can reach you.');
    } elseif ($type === null) {
        $e['contact'] = str_contains($v['contact'], '@')
            ? t('E-poštni naslov ni popoln. Primer: ime@salon.si', 'The email address is not complete. Example: name@salon.si')
            : t('Telefonska številka ni pravilna. Primer: 041 123 456', 'The phone number is not valid. Example: 041 123 456');
    }
    foreach (CONTACT_LIMITS as $k => $max) {
        if (mb_strlen($v[$k]) > $max) { $e[$k] = t("Besedilo je predolgo. Največ $max znakov.", "The text is too long. At most $max characters."); }
    }
    if ($e) {
        http_response_code(422);
        $r['errors'] = $e;
        return;
    }

    $proven = $r['user'] && $type === 'email' && mb_strtolower($v['contact']) === $r['user']['email']; // signed in with this address
    try {
        $saved = contact_save($v, $type, $proven);
    } catch (PDOException $x) {
        error_log('inquiry not saved, database error ' . $x->getCode()); // no message: it could contain personal data
        http_response_code(503);
        $r['problem'] = 'down';
        return;
    }
    if (!$saved) {
        http_response_code(429);
        $r['problem'] = 'limit';
        return;
    }
    $mailed = contact_mail($saved, $v, $type, $proven);
    unset($_SESSION['opened']);
    $_SESSION['token'] = bin2hex(random_bytes(32));
    $_SESSION = ['sent' => ['business' => $v['business'], 'contact' => $v['contact'], 'type' => $type, 'time' => $v['time'], 'mailed' => $mailed], 'used' => $token] + $_SESSION;
    header('Location: ' . $done, true, 303);
    exit;
}
