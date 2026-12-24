<?php
declare(strict_types=1);

$config = require __DIR__ . '/config.php';
$routes = require __DIR__ . '/routes.php';
require __DIR__ . '/session.php';
require __DIR__ . '/site.php';
$base = rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'])), '/');
$lang = 'en';
$page = '404';

function e(?string $s): string { return htmlspecialchars((string) $s, ENT_QUOTES, 'UTF-8'); }

/** Escaped text in the current language. */
function t(string $sl, string $en): string { global $lang; return e(words($lang === 'sl' ? $sl : $en)); }

/** Same, for trusted copy that contains HTML. Never pass user input. */
function th(string $sl, string $en): string { global $lang; return words($lang === 'sl' ? $sl : $en); }

/** Address of a page, e.g. url('pricing'), url('contact', 'en'), url('contact') . '?izdelek=stojalo'. */
function url(string $key, ?string $l = null): string {
    global $base, $routes, $lang;
    $l ??= $lang;
    return $base . '/' . $l . '/' . $routes[$key][$l === 'sl' ? 0 : 1];
}

function asset(string $path): string {
    global $base;
    $file = dirname(__DIR__) . '/assets/' . $path;
    return $base . '/assets/' . $path . '?v=' . (is_file($file) ? filemtime($file) : 0);
}

/** Owner fact from config, or a visible marker when it is still missing. Returns HTML. */
function need(string $key, string $sl, string $en): string {
    global $config, $lang;
    $v = $config[$key] ?? null;
    if (is_array($v)) { $v = $v[$lang] ?? null; }
    return $v ? e($v) : '<mark class="need">' . t($sl, $en) . '</mark>';
}

/** Draws a file from app/art with its own variables. Returns HTML. */
function art(string $name, array $vars = []): string {
    extract($vars, EXTR_SKIP);
    ob_start();
    require __DIR__ . '/art/' . $name . '.php';
    return (string) ob_get_clean();
}

/** Primary button to the contact form. */
function visit_button(string $class = ''): string {
    return '<a class="btn btn-get ' . e($class) . '" href="' . e(url('contact')) . '">' . t('Želim kartico', 'Get your card') . '</a>';
}


/** Background photo of the current version (site.php). $small is used below 40rem. */
function photo(string $name, ?string $small = null, bool $first = false): string {
    $small ??= $name . '-s';
    $folder = foto_folder($name);
    return '<picture><source media="(max-width:39.99rem)" srcset="' . e(asset("img/foto/$folder$small.webp")) . '"><img class="photo ph-' . e($name) . '" src="' . e(asset("img/foto/$folder$name.webp")) . '" alt="" ' . ($first ? 'fetchpriority="high"' : 'loading="lazy"') . '></picture>';
}
