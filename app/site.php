<?php
declare(strict_types=1);
// Versions of the website. One is live; the others wait until the owner switches to them on the admin page.
// Shared copy says "lokal" / "business" and "customer"; words() turns that into the words of the version.
// Texts of a version: app/sites/<key>.php, on top of general.php. Photos: assets/img/foto/<folder>, first folder that has the photo.

/** key => [name sl, name en, photo folders, words]. The key is also the class on <body>. */
function sites(): array {
    $salon = ['lokal' => 'salon', 'Lokal' => 'Salon', 'businesses' => 'salons', 'business' => 'salon', 'Business' => 'Salon', 'customer' => 'client', 'Customer' => 'Client'];
    return [
        'general' => ['Splošno', 'General', [''], []],
        'restaurants' => ['Restavracije', 'Restaurants', [''], ['businesses' => 'restaurants', 'business' => 'restaurant', 'Business' => 'Restaurant', 'customer' => 'guest', 'Customer' => 'Guest']],
        'hair' => ['Frizerji', 'Hair salons', ['hair/', ''], $salon],
        'nails' => ['Manikura', 'Nail salons', ['nails/', 'hair/', ''], $salon],
    ];
}

/** Version that visitors see. Kept in the database, with a short-lived copy in a file so pages do not wait for it. */
function live_site(): string {
    static $key = null;
    if ($key !== null) { return $key; }
    $file = site_cache();
    $kept = is_file($file) ? trim((string) @file_get_contents($file)) : '';
    if (isset(sites()[$kept]) && filemtime($file) > time() - 60) { return $key = $kept; }
    try {
        $q = db()->prepare('SELECT value FROM settings WHERE name = ?');
        $q->execute(['site']);
        $found = (string) $q->fetchColumn();
        $key = isset(sites()[$found]) ? $found : 'general';
        @file_put_contents($file, $key, LOCK_EX);
    } catch (PDOException $x) {
        error_log('site version, database error ' . $x->getCode());
        $key = isset(sites()[$kept]) ? $kept : 'general';
        // Try again in half a minute, not on every page
        if (@file_put_contents($file, $key, LOCK_EX) !== false) { @touch($file, time() - 30); }
    }
    return $key;
}

function site_cache(): string { return sys_get_temp_dir() . '/tapfly-site-' . md5(__DIR__); }

/** Makes a version live. Throws PDOException when it could not be saved. */
function set_live_site(string $key): void {
    $db = db();
    $db->beginTransaction();
    try {
        $db->prepare('DELETE FROM settings WHERE name = ?')->execute(['site']);
        $db->prepare('INSERT INTO settings (name, value, updated_at) VALUES (?, ?, ?)')->execute(['site', $key, utc()]);
        $db->commit();
    } catch (PDOException $x) {
        $db->rollBack();
        throw $x;
    }
    @file_put_contents(site_cache(), $key, LOCK_EX);
}

/** Version the owner is looking at privately, or null. */
function preview_site(): ?string {
    static $key = false;
    if ($key !== false) { return $key; }
    $p = $_SESSION['preview'] ?? null;
    if (!is_string($p) || !isset(sites()[$p])) { return $key = null; }
    require_once __DIR__ . '/auth.php';
    try {
        return $key = (current_user()['admin'] ?? false) ? $p : null;
    } catch (PDOException) {
        return $key = null;
    }
}

function site_key(): string { return preview_site() ?? live_site(); }

/** Puts the words of the current version into shared copy. Legal pages keep the neutral words. */
function words(string $s): string {
    global $page;
    $w = in_array($page, ['terms', 'privacy', 'processing', 'admin'], true) ? [] : sites()[site_key()][3];
    return $w ? strtr($s, $w) : $s;
}

/** Text or list that differs between versions. Texts are already escaped. */
function s(string $name): mixed {
    static $all = null;
    if ($all === null) {
        $all = require __DIR__ . '/sites/general.php';
        $own = __DIR__ . '/sites/' . site_key() . '.php';
        if (site_key() !== 'general') { $all = array_replace($all, require $own); }
    }
    return $all[$name];
}

/** Address of a photo for the current version. */
function foto(string $name): string { return asset('img/foto/' . foto_folder($name) . $name . '.webp'); }

function foto_folder(string $name): string {
    foreach (sites()[site_key()][2] as $folder) {
        if (is_file(dirname(__DIR__) . '/assets/img/foto/' . $folder . $name . '.webp')) { return $folder; }
    }
    return '';
}

/** Smaller type for a long sample name in a drawing, as a style attribute. $room = letters that fit at full size. */
function fit(string $text, float $size, int $room = 12): string {
    $n = mb_strlen(html_entity_decode($text, ENT_QUOTES, 'UTF-8'));
    return $n > $room ? ' style="font-size:' . round($size * $room / $n, 1) . 'px"' : '';
}
