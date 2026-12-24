<?php
$i = $lang === 'sl' ? 2 : 3;
$title = $page === '404' ? t('Strani ni | TapFly', 'Page not found | TapFly') : ($page === 'home' ? s('title') : e(words($routes[$page][$i])));
$proto = ($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https' || !empty($_SERVER['HTTPS']) ? 'https' : 'http';
$host = preg_replace('/[^a-z0-9.:-]/i', '', $_SERVER['HTTP_HOST'] ?? 'localhost');
$origin = $proto . '://' . $host;
$css = in_array($page, ['terms', 'privacy', 'processing'], true) ? 'css/legal.css' : 'css/page-' . $page . '.css';
$js = 'js/page-' . $page . '.js';
$logo = '<span class="logo" aria-hidden="true">Tap<span>F</span>ly</span>';
$nav = ['loyalty' => t('Kartica zvestobe', 'Loyalty card'), 'stands' => t('Stojalo za pult', 'Counter stand'), 'pricing' => t('Cenik', 'Pricing'), 'about' => t('O nas', 'About')];
$tel = $config['phone'] ? 'tel:' . preg_replace('/[^+0-9]/', '', $config['phone']) : null;
?>
<!DOCTYPE html>
<html lang="<?= $lang ?>">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= $title ?></title>
<?php if ($page !== '404'): ?>
<meta name="description" content="<?= $page === 'home' ? s('about') : e(words($routes[$page][$i + 2])) ?>">
<link rel="canonical" href="<?= e($origin . url($page)) ?>">
<link rel="alternate" hreflang="sl" href="<?= e($origin . url($page, 'sl')) ?>">
<link rel="alternate" hreflang="en" href="<?= e($origin . url($page, 'en')) ?>">
<link rel="alternate" hreflang="x-default" href="<?= e($origin . url($page, 'en')) ?>">
<?php endif ?>
<?php if (!$config['published'] || in_array($page, ['404', 'account', 'admin'], true)): ?><meta name="robots" content="noindex"><?php endif ?>

<meta name="theme-color" content="#1D3A9E">
<link rel="icon" href="<?= e(asset('img/icon.svg')) ?>" type="image/svg+xml">
<link rel="preload" href="<?= e($base) ?>/assets/fonts/bricolage.woff2" as="font" type="font/woff2" crossorigin>
<link rel="stylesheet" href="<?= e(asset('css/site.css')) ?>">
<?php if (is_file(dirname(__DIR__) . '/assets/' . $css)): ?><link rel="stylesheet" href="<?= e(asset($css)) ?>"><?php endif ?>

<script src="<?= e(asset('js/site.js')) ?>" defer></script>
<?php if (is_file(dirname(__DIR__) . '/assets/' . $js)): ?><script src="<?= e(asset($js)) ?>" defer></script><?php endif ?>

</head>
<body class="p-<?= $page ?> v-<?= site_key() ?>">
<a class="skip" href="#main"><?= t('Na vsebino', 'Skip to content') ?></a>
<?= art('defs') ?>
<?php if ($page !== 'admin' && preview_site()): ?>
<div class="peek"><p><?= t('Predogled samo za vas:', 'Preview, only you see this:') ?> <strong><?= e(sites()[site_key()][$lang === 'sl' ? 0 : 1]) ?></strong></p><a href="<?= e(url('admin')) ?>"><?= t('Nazaj na upravljanje', 'Back to admin') ?></a></div>
<?php endif ?>
<header class="head">
  <div class="wrap head-in">
    <a class="logo-link" href="<?= e(url('home')) ?>" aria-label="TapFly, <?= t('začetna stran', 'home page') ?>"><?= $logo ?></a>
    <div class="head-act">
      <a class="head-account" href="<?= e(url('account')) ?>"<?= $page === 'account' ? ' aria-current="page"' : '' ?>><?= t('Račun', 'Account') ?></a>
      <?= visit_button('btn-s') ?>
      <button class="menu-btn" type="button" aria-expanded="false" aria-controls="menu" aria-label="<?= t('Meni', 'Menu') ?>"><span></span><span></span><span></span></button>
    </div>
    <div class="menu" id="menu">
      <nav aria-label="<?= t('Glavni meni', 'Main menu') ?>"><ul>
        <?php foreach ($nav + ['contact' => t('Kontakt', 'Contact'), 'account' => t('Račun', 'Account')] as $k => $label): ?><li><a href="<?= e(url($k)) ?>"<?= $k === $page ? ' aria-current="page"' : '' ?>><?= $label ?></a></li><?php endforeach ?>
      </ul></nav>
      <ul class="langs" aria-label="<?= t('Jezik', 'Language') ?>">
        <?php foreach (['en' => 'English', 'sl' => 'Slovensko'] as $l => $label): ?><li><a href="<?= e($page === '404' ? url('home', $l) : url($page, $l)) ?>" lang="<?= $l ?>" hreflang="<?= $l ?>"<?= $l === $lang ? ' aria-current="true"' : '' ?>><?= $label ?></a></li><?php endforeach ?>
      </ul>
    </div>
  </div>
</header>
<main id="main" tabindex="-1">
<?= $content ?>
</main>
<footer class="foot">
  <div class="wrap foot-in">
    <div class="foot-brand"><?= $logo ?><p><?= t('Naj se vračajo.', 'Bring them back.') ?></p></div>
    <ul>
      <?php foreach ($nav + ['contact' => t('Kontakt', 'Contact')] as $k => $label): ?><li><a href="<?= e(url($k)) ?>"><?= $label ?></a></li><?php endforeach ?>
    </ul>
    <ul>
      <li><a href="<?= e(url('terms')) ?>"><?= t('Pogoji', 'Terms') ?></a></li>
      <li><a href="<?= e(url('privacy')) ?>"><?= t('Zasebnost in piškotki', 'Privacy and cookies') ?></a></li>
      <li><a href="<?= e(url('processing')) ?>"><?= t('Obdelava podatkov', 'Data processing') ?></a></li>
    </ul>
    <address>
      <?= need('company', 'naziv podjetja', 'company name') ?><br>
      <?= need('address', 'naslov', 'address') ?><br>
      <?= t('Davčna številka', 'Tax number') ?>: <?= need('tax', 'številka', 'number') ?><br>
      <?= need('email', 'e-pošta', 'email') ?><br>
      <?= need('phone', 'telefon', 'phone') ?>
    </address>
    <p class="foot-legal"><?= t('Google Denarnica in Apple Wallet sta znamki svojih lastnikov. TapFly ni povezan z družbama Google in Apple. Fotografije so ustvarjene z umetno inteligenco in ne prikazujejo resničnega lokala.', 'Google Wallet and Apple Wallet are trademarks of their owners. TapFly is not affiliated with Google or Apple. The photos are AI-generated and do not show a real business.') ?></p>
  </div>
</footer>
<?php if (!in_array($page, ['contact', 'account', 'admin'], true)): ?>
<div class="mobile-bar" data-mobile-bar hidden>
  <?php if ($tel): ?><a class="btn btn-line" href="<?= e($tel) ?>"><?= t('Pokličite', 'Call') ?></a><?php endif ?>
  <?= visit_button() ?>
</div>
<?php endif ?>
</body>
</html>
