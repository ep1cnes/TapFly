<?php
require_once dirname(__DIR__) . '/admin.php';
$a = admin_handle();
$i = $lang === 'sl' ? 0 : 1;
$live = live_site();
$notes = [
    'expired' => t('Stran je bila predolgo odprta. Poskusite še enkrat.', 'The page was open too long. Please try again.'),
    'down' => t('Baza podatkov ni dosegljiva, zato se ni nič spremenilo. Poskusite čez nekaj minut.', 'The database cannot be reached, so nothing has changed. Try again in a few minutes.'),
    'same' => t('Ta različica je že objavljena.', 'That version is already live.'),
    'changed' => t('Stran je spremenjena. Obiskovalci zdaj vidijo:', 'The website has changed. Visitors now see:') . ' ' . e(sites()[$live][$i]) . '.',
];
$bad = in_array($a['note'], ['expired', 'down'], true);
$note = $a['note'] ? '<p class="ad-note' . ($bad ? ' bad' : '') . '" role="' . ($bad ? 'alert' : 'status') . '">' . $notes[$a['note']] . '</p>' : '';
$token = '<input type="hidden" name="token" value="' . e($a['token']) . '">';
$about = [
    'general' => t('Hrana v ospredju, z enim primerom za frizerja in enim za manikuro.', 'Food first, with one example for hair and one for nails.'),
    'restaurants' => t('Samo picerije, restavracije, kavarne in pekarne.', 'Only pizzerias, restaurants, cafés and bakeries.'),
    'hair' => t('Frizerji in brivci, s fotografijami iz salona.', 'Hairdressers and barbers, with photos from a salon.'),
    'nails' => t('Manikura in pedikura, s svojimi fotografijami.', 'Manicure and pedicure, with their own photos.'),
];
$icons = [
    'general' => '<path d="M8 27V56H56V27M4 27 10 9H54L60 27M4 27a7 7 0 0 0 14 0 7 7 0 0 0 14 0 7 7 0 0 0 14 0 7 7 0 0 0 14 0M36 56V38H48V56M15 38H28V48H15Z"/>',
    'restaurants' => '<path d="M6 17C22 7 42 7 58 17L32 59ZM10 24C24 16 40 16 54 24"/><circle cx="27" cy="30" r="3.500"/><circle cx="39" cy="32" r="3.500"/><circle cx="32" cy="43" r="3.500"/>',
    'hair' => '<circle cx="16" cy="48" r="9"/><circle cx="48" cy="48" r="9"/><path d="M21 40 46 6M43 40 18 6"/>',
    'nails' => '<path d="M25 5H39L41 28H23ZM21 28H43V34H21ZM18 34H46C52 38 53 42 53 47V54Q53 59 48 59H16Q11 59 11 54V47C11 42 12 38 18 34ZM11 46H53"/>',
];
?>
<?php if (!$a['in']): ?>
<section class="ad-in dark"><div class="wrap"><div class="ad-box flow">
  <h1 class="h2"><?= t('Upravljanje strani', 'Website admin') ?></h1>
  <?php if ($a['down']): ?>
  <p role="alert"><?= t('Baza podatkov ni dosegljiva. Poskusite čez nekaj minut.', 'The database cannot be reached. Try again in a few minutes.') ?></p>
  <?php else: ?>
  <p><?= t('Ta račun nima dostopa do upravljanja. Prijavite se z naslovom skrbnika.', 'This account has no access to the admin page. Sign in with the admin address.') ?></p>
  <form method="post" action="<?= e(url('account')) ?>"><?= $token ?><input type="hidden" name="do" value="out"><button class="btn" type="submit"><?= t('Odjava', 'Sign out') ?></button></form>
  <?php endif ?>
</div></div></section>

<?php else: ?>
<section class="band ad"><div class="wrap">
  <?= $note ?>
  <div class="ad-top">
    <div><h1 class="h2"><?= t('Katero stran vidijo obiskovalci?', 'Which website do visitors see?') ?></h1>
      <p><?= t('Izberite različico in si jo najprej oglejte. Obiskovalci jo vidijo šele, ko spremembo potrdite.', 'Pick a version and look at it first. Visitors see it only after you confirm the change.') ?></p></div>
    <form method="post" action="<?= e(url('account')) ?>"><?= $token ?><input type="hidden" name="do" value="out"><button class="btn btn-line btn-s" type="submit"><?= t('Odjava', 'Sign out') ?></button></form>
  </div>
  <form method="post" action="<?= e(url('admin')) ?>" data-pick data-live="<?= $live ?>"><?= $token ?>
    <fieldset class="ad-sites"><legend class="vh"><?= t('Različica strani', 'Version of the website') ?></legend>
      <?php foreach (sites() as $k => $site): ?>
      <label class="ad-site"><input type="radio" name="site" value="<?= $k ?>" autocomplete="off"<?= $k === $a['pick'] ? ' checked' : '' ?>>
        <svg viewBox="0 0 64 64" aria-hidden="true"><?= $icons[$k] ?></svg>
        <span class="ad-name h3"><?= e($site[$i]) ?></span>
        <span class="ad-about"><?= $about[$k] ?></span>
        <span class="ad-state"><?= $k === $live ? t('Objavljeno', 'Live now') : t('Ni objavljeno', 'Not live') ?></span></label>
      <?php endforeach ?>
    </fieldset>
    <div class="actions">
      <button class="btn btn-line" type="submit" name="do" value="preview"><?= t('Predogled', 'Preview') ?></button>
      <button class="btn" type="submit" name="do" value="ask" data-ask><?= t('Spremeni stran', 'Change the website') ?></button>
    </div>
  </form>
  <p class="ad-more"><a href="<?= e(url('account')) ?>"><?= t('Povpraševanja strank', 'Customer requests') ?></a></p>

  <dialog class="ad-sure" aria-labelledby="ad-sure"<?= $a['ask'] ? ' open' : '' ?>>
    <form method="post" action="<?= e(url('admin')) ?>" class="flow"><?= $token ?><input type="hidden" name="do" value="change"><input type="hidden" name="site" value="<?= e($a['pick']) ?>">
      <h2 class="h3" id="ad-sure"><?= t('Res želite spremeniti stran?', 'Do you really want to change the website?') ?></h2>
      <p><?= t('Obiskovalci bodo namesto', 'Instead of') ?> <strong><?= e(sites()[$live][$i]) ?></strong> <?= t('takoj videli', 'visitors will right away see') ?> <strong data-new><?= e(sites()[$a['pick']][$i]) ?></strong>.</p>
      <div>
        <label for="ad-phrase"><?= t('Za potrditev vpišite', 'To confirm, type') ?> <b><?= ADMIN_PHRASE ?></b></label>
        <input id="ad-phrase" name="phrase" autocomplete="off" autocapitalize="characters" spellcheck="false" maxlength="40" required<?= $a['wrong'] ? ' aria-invalid="true" aria-describedby="ad-wrong"' : '' ?>>
        <?php if ($a['wrong']): ?><p class="ad-wrong" id="ad-wrong"><?= t('Besedilo se ne ujema. Stran se ni spremenila.', 'The text does not match. The website has not changed.') ?></p><?php endif ?>
      </div>
      <div class="actions"><button class="btn" type="submit"><?= t('Spremeni', 'Change it') ?></button><a class="btn btn-line" href="<?= e(url('admin')) ?>" data-close><?= t('Prekliči', 'Cancel') ?></a></div>
    </form>
  </dialog>
</div></section>
<?php endif ?>
