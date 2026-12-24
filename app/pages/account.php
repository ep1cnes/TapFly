<?php
require_once dirname(__DIR__) . '/auth.php';
$a = account_handle();
$u = $a['user'];
$error = in_array($a['note'], ['expired', 'email', 'mail-off', 'mail-failed', 'limit', 'tries', 'wrong', 'old', 'password', 'taken', 'down', 'link-used', 'google-off', 'google-email', 'google-expired', 'google-failed'], true);
$notes = [
    'in' => t('Naslov je potrjen in prijavljeni ste.', 'Your address is confirmed and you are signed in.'),
    'wrong' => t('E-pošta ali geslo ni pravilno. Če gesla še nimate ali ste ga pozabili, zahtevajte povezavo po e-pošti.', 'The email or password is not right. If you have no password yet or forgot it, ask for an email link.'),
    'old' => t('Trenutno geslo ni pravilno.', 'The current password is not right.'),
    'password' => t('Geslo naj ima vsaj 8 znakov in največ 72.', 'The password needs at least 8 characters and at most 72.'),
    'password-saved' => t('Geslo je shranjeno.', 'Your password is saved.'),
    'taken' => t('Račun s tem naslovom že obstaja. Prijavite se ali zahtevajte povezavo po e-pošti.', 'There is already an account with this address. Sign in or ask for an email link.'),
    'tries' => t('Preveč poskusov z geslom. Počakajte 15 minut ali zahtevajte povezavo po e-pošti.', 'Too many password attempts. Wait 15 minutes or ask for an email link.'),
    'out' => t('Odjavljeni ste.', 'You are signed out.'),
    'mail-sent' => t('Povezavo smo poslali na', 'We sent the link to') . ' <strong>' . e($_SESSION['sent_to'] ?? '') . '</strong>. ' . t('Velja 30 minut. Če je ni, preverite neželeno pošto.', 'It is valid for 30 minutes. If it is missing, check your spam folder.'),
    'expired' => t('Stran je bila predolgo odprta. Poskusite še enkrat.', 'The page was open too long. Please try again.'),
    'email' => t('E-poštni naslov ni popoln. Primer: ime@podjetje.si', 'The email address is not complete. Example: name@business.si'),
    'mail-off' => t('Pošiljanje e-pošte še ni vklopljeno, zato povezave ne moremo poslati.', 'Email is not switched on yet, so we cannot send the link.'),
    'mail-failed' => t('Povezave ni bilo mogoče poslati. Preverite naslov ali poskusite čez nekaj minut.', 'The link could not be sent. Check the address or try again in a few minutes.'),
    'limit' => t('V zadnji uri je bilo poslanih preveč povezav. Poskusite čez eno uro.', 'Too many links were sent in the last hour. Try again in an hour.'),
    'down' => t('Zbirka podatkov trenutno ne deluje. Poskusite čez nekaj minut.', 'Our database is not available right now. Try again in a few minutes.'),
    'link-used' => t('Povezava je potekla ali je bila že uporabljena. Zahtevajte novo.', 'This link has expired or was already used. Ask for a new one.'),
    'google-off' => t('Prijava z Googlom še ni vklopljena. Uporabite povezavo po e-pošti.', 'Google sign-in is not switched on yet. Use the email link.'),
    'google-email' => t('Zaradi varnosti se tokrat prijavite s povezavo po e-pošti.', 'To keep your account safe, please sign in with an email link this time.'),
    'google-expired' => t('Prijava je trajala predolgo. Poskusite še enkrat.', 'Signing in took too long. Please try again.'),
    'google-cancelled' => t('Prijava z Googlom je bila preklicana.', 'Google sign-in was cancelled.'),
    'google-failed' => t('Google prijave ni potrdil. Poskusite še enkrat ali uporabite e-pošto.', 'Google did not confirm the sign-in. Try again or use email.'),
];
$note = $a['note'] ? '<p class="ac-note' . ($error ? ' bad' : '') . '" role="' . ($error ? 'alert' : 'status') . '">' . $notes[$a['note']] . '</p>' : '';
$hidden = '<input type="hidden" name="token" value="' . e($a['token']) . '">';
$topics = ['obisk' => t('Kartica zvestobe', 'Loyalty card'), 'stojalo' => t('Stojalo za pult', 'Counter stand')];
$days = ['pon' => t('pon', 'Mon'), 'tor' => t('tor', 'Tue'), 'sre' => t('sre', 'Wed'), 'cet' => t('čet', 'Thu'), 'pet' => t('pet', 'Fri')];
$times = static fn (string $s): string => $s === '' ? t('kadar koli', 'any time') : implode(', ', array_map(static function ($x) use ($days) { [$d, $p] = explode('-', $x); return $days[$d] . ' ' . ($p === 'dop' ? t('dopoldne', 'morning') : t('popoldne', 'afternoon')); }, explode(',', $s)));
$when = static fn (string $s): string => (new DateTime($s, new DateTimeZone('UTC')))->setTimezone(new DateTimeZone('Europe/Ljubljana'))->format('j. n. Y, H:i');
?>
<?php if ($a['link']): ?>
<section class="ac dark"><?= photo('tools', null, true) ?><div class="wrap"><div class="ac-box flow">
  <h1 class="h2"><?= t('Potrdite svoj naslov', 'Confirm your address') ?></h1>
  <?= $note ?>
  <p><?= t('S potrditvijo prijavite naslov', 'This signs you in as') ?> <strong><?= e($a['email']) ?></strong>.</p>
  <?php if ($a['inquiry']): ?><p><?= t('Potrdite tudi, da ste vi poslali povpraševanje za', 'You also confirm that you sent the request for') ?> <strong><?= e($a['inquiry']['business']) ?>, <?= e($a['inquiry']['town']) ?></strong>. <?= t('Če ga niste, zaprite to stran.', 'If you did not, close this page.') ?></p><?php endif ?>
  <form class="ac-mail" method="post" action="<?= e(url('account')) ?>"><?= $hidden ?><input type="hidden" name="do" value="confirm"><input type="hidden" name="link" value="<?= e($a['link']) ?>">
    <?php if ($a['choose']): ?>
    <input type="hidden" name="email" autocomplete="username" value="<?= e($a['email']) ?>">
    <label for="ac-pass"><?= t('Geslo za vaš račun', 'Password for your account') ?></label>
    <input id="ac-pass" type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required aria-describedby="ac-hint"<?= $a['note'] === 'password' ? ' aria-invalid="true"' : '' ?>>
    <p class="small muted" id="ac-hint"><?= t('Vsaj 8 znakov. Lahko je isto, kot ste ga izbrali ob ustvarjanju računa.', 'At least 8 characters. It can be the one you chose when you created the account.') ?></p>
    <?php endif ?>
    <button class="btn" type="submit"><?= t('Potrdi in me prijavi', 'Confirm and sign me in') ?></button></form>
</div></div></section>

<?php elseif ($a['locked']): ?>
<section class="ac dark"><?= photo('tools', null, true) ?><div class="wrap"><div class="ac-box flow">
  <h1 class="h2"><?= t('Potrdite svojo e-pošto', 'Confirm your email') ?></h1>
  <?= $note ?>
  <p><?= t('Prijavljeni ste kot', 'You are signed in as') ?> <strong><?= e($u['email']) ?></strong>. <?= t('Račun se odpre, ko kliknete povezavo v našem e-poštnem sporočilu.', 'Your account opens once you click the link in our email.') ?></p>
  <form method="post" action="<?= e(url('account')) ?>"><?= $hidden ?><input type="hidden" name="do" value="resend"><button class="btn" type="submit"><?= t('Pošljite povezavo še enkrat', 'Send the link again') ?></button></form>
  <form method="post" action="<?= e(url('account')) ?>"><?= $hidden ?><input type="hidden" name="do" value="out"><button class="ac-text" type="submit"><?= t('Odjava', 'Sign out') ?></button></form>
</div></div></section>

<?php elseif (!$u): $new = $a['new']; ?>
<section class="ac dark"><?= photo('tools', null, true) ?><div class="wrap"><div class="ac-box flow">
  <h1 class="h1"><?= $new ? t('Nov račun', 'New account') : t('Prijava', 'Sign in') ?></h1>
  <?= $note ?>
  <p><?= $new ? t('Izberite geslo. Nato vam pošljemo povezavo, s katero potrdite e-pošto in odprete račun.', 'Choose a password. We then email you a link that confirms your address and opens the account.') : t('Tu vidite, kar ste nam poslali.', 'See what you sent us.') ?></p>
  <?php if (google_ready()): ?>
  <a class="btn ac-google" href="<?= e($base) ?>/prijava/google?lang=<?= $lang ?>"><svg viewBox="0 0 48 48" width="22" height="22" aria-hidden="true"><path fill="#EA4335" d="M24 9.5c3.5 0 6.700 1.200 9.200 3.600l6.900-6.900C35.900 2.400 30.500 0 24 0 14.600 0 6.500 5.400 2.600 13.200l8 6.200C12.400 13.700 17.700 9.500 24 9.500z"/><path fill="#4285F4" d="M47 24.600c0-1.600-.2-3.100-.4-4.600H24v9h12.900c-.6 3-2.200 5.500-4.800 7.200l7.700 6C44.400 38 47 31.800 47 24.600z"/><path fill="#FBBC05" d="M10.500 28.600c-.5-1.500-.8-3-.8-4.600s.3-3.200.8-4.600l-8-6.200C.9 16.500 0 20.100 0 24s.9 7.500 2.600 10.800z"/><path fill="#34A853" d="M24 48c6.500 0 11.900-2.100 15.900-5.800l-7.700-6c-2.200 1.500-4.900 2.300-8.200 2.300-6.300 0-11.600-4.200-13.500-9.900l-8 6.200C6.500 42.600 14.600 48 24 48z"/></svg><?= t('Nadaljujte z Googlom', 'Continue with Google') ?></a>
  <?php else: ?><p class="small muted"><?= t('Prijava z Googlom še ni vklopljena.', 'Google sign-in is not switched on yet.') ?></p><?php endif ?>
  <form class="ac-mail" method="post" action="<?= e(url('account')) ?>" novalidate><?= $hidden ?>
    <label for="ac-email"><?= t('E-pošta', 'Email') ?></label>
    <input id="ac-email" type="email" name="email" autocomplete="email" spellcheck="false" maxlength="160" required value="<?= e($a['email']) ?>"<?= $a['note'] === 'email' ? ' aria-invalid="true"' : '' ?>>
    <label for="ac-pass"><?= t('Geslo', 'Password') ?></label>
    <input id="ac-pass" type="password" name="password" autocomplete="<?= $new ? 'new' : 'current' ?>-password" maxlength="72" required<?= $a['note'] === 'password' ? ' aria-invalid="true"' : '' ?><?= $new ? ' aria-describedby="ac-hint"' : '' ?>>
    <?php if ($new): ?>
    <p class="small muted" id="ac-hint"><?= t('Vsaj 8 znakov.', 'At least 8 characters.') ?></p>
    <button class="btn" type="submit" name="do" value="new"><?= t('Ustvari račun', 'Create account') ?></button>
    <p><?= t('Že imate račun?', 'Already have an account?') ?> <a href="<?= e(url('account')) ?>"><?= t('Prijavite se', 'Sign in') ?></a></p>
    <?php else: ?>
    <button class="btn" type="submit" name="do" value="login"><?= t('Prijava', 'Sign in') ?></button>
    <button class="ac-text" type="submit" name="do" value="mail"><?= t('Brez gesla: pošljite mi povezavo', 'No password: email me a link') ?></button>
    <p><?= t('Še nimate računa?', 'No account yet?') ?> <a href="<?= e(url('account')) ?>?nov"><?= t('Ustvarite ga', 'Create one') ?></a></p>
    <?php endif ?>
  </form>
  <p class="small muted"><?= t('Shranimo vaš naslov, zgoščeno vrednost gesla in, če uporabite Google, ime.', 'We store your address, a hash of your password and, if you use Google, your name.') ?> <a href="<?= e(url('privacy')) ?>"><?= t('Več o zasebnosti', 'More about privacy') ?></a></p>
</div></div></section>

<?php else: ?>
<section class="band ac-in"><div class="wrap">
  <?= $note ?>
  <div class="ac-top">
    <div><h1 class="h2"><?= $u['admin'] ? t('Povpraševanja', 'Requests') : t('Vaša povpraševanja', 'Your requests') ?></h1><?php if ($u['admin']): ?><p><a class="btn btn-s" href="<?= e(url('admin')) ?>"><?= t('Upravljanje strani', 'Website admin') ?></a></p><?php endif ?><p class="muted"><?= e($u['name'] !== '' ? $u['name'] . ', ' . $u['email'] : $u['email']) ?></p></div>
    <form method="post" action="<?= e(url('account')) ?>"><?= $hidden ?><input type="hidden" name="do" value="out"><button class="btn btn-line btn-s" type="submit"><?= t('Odjava', 'Sign out') ?></button></form>
  </div>
  <?php if (!$a['list']): ?>
  <div class="ac-empty">
    <div class="flow">
    <?php if ($u['admin']): ?>
      <h2 class="h3"><?= t('Povpraševanj še ni', 'No requests yet') ?></h2>
      <p><?= t('Ko kdo pošlje obrazec, se njegovo povpraševanje pokaže tukaj.', 'When someone sends the form, their request appears here.') ?></p>
    <?php else: ?>
      <h2 class="h3"><?= t('Tu še ni ničesar', 'Nothing here yet') ?></h2>
      <p><?= t('Pokažemo povpraševanja, poslana z naslova', 'We show requests sent from') ?> <strong><?= e($u['email']) ?></strong>. <?= t('Če ste v obrazec vpisali telefon ali drug naslov, povpraševanja tu ne vidite, čeprav je shranjeno.', 'If you entered a phone number or another address in the form, the request is saved but does not show here.') ?></p>
      <p><?= visit_button() ?></p>
    <?php endif ?>
    </div>
    <figure class="ac-card"><?= art('paper-card', ['on' => 0, 'decor' => true]) ?><figcaption class="small muted"><?= t('Vzorčna kartica izmišljenega lokala', 'Sample card of a made-up business') ?></figcaption></figure>
  </div>
  <?php else: ?>
  <ul class="ac-list">
    <?php foreach ($a['list'] as $q): ?>
    <li>
      <div><h2 class="h3"><?= e($q['business']) ?></h2><p><?= e($q['town']) ?></p><p class="small muted"><?= $when($q['created_at']) ?></p></div>
      <dl>
        <div><dt><?= t('Zanimanje', 'Interest') ?></dt><dd><?= $topics[$q['topic']] ?? e($q['topic']) ?></dd></div>
        <div><dt><?= t('Dosegljivi', 'Best time') ?></dt><dd><?= $times($q['best_time']) ?></dd></div>
        <div><dt><?= t('Stik', 'Contact') ?></dt><dd><a href="<?= $q['contact_type'] === 'email' ? 'mailto:' . e($q['contact']) : 'tel:' . e(preg_replace('/[^+0-9]/', '', $q['contact'])) ?>"><?= e($q['contact']) ?></a><?php if ($q['contact_type'] === 'email'): ?> <span class="small muted"><?= $q['contact_verified_at'] ? t('(potrjen naslov)', '(confirmed address)') : t('(naslov še ni potrjen)', '(address not confirmed yet)') ?></span><?php endif ?></dd></div>
        <?php if ($q['message'] !== ''): ?><div><dt><?= t('Sporočilo', 'Message') ?></dt><dd><?= nl2br(e($q['message'])) ?></dd></div><?php endif ?>
        <?php if ($u['admin'] && !$q['notified_at']): ?><div><dt><?= t('Obvestilo', 'Notice') ?></dt><dd><?= t('E-pošta o tem povpraševanju ni bila poslana.', 'No email was sent about this request.') ?></dd></div><?php endif ?>
      </dl>
    </li>
    <?php endforeach ?>
  </ul>
  <?php endif ?>
  <form class="ac-mail ac-pass" method="post" action="<?= e(url('account')) ?>"><?= $hidden ?><input type="hidden" name="do" value="password">
    <h2 class="h3"><?= $u['password_hash'] === null ? t('Nastavite geslo', 'Set a password') : t('Spremenite geslo', 'Change your password') ?></h2>
    <input type="hidden" name="email" autocomplete="username" value="<?= e($u['email']) ?>">
    <?php if ($a['old']): ?>
    <label for="ac-old"><?= t('Trenutno geslo', 'Current password') ?></label>
    <input id="ac-old" type="password" name="old" autocomplete="current-password" maxlength="72" required<?= $a['note'] === 'old' ? ' aria-invalid="true"' : '' ?>>
    <?php endif ?>
    <label for="ac-pass"><?= t('Novo geslo', 'New password') ?></label>
    <input id="ac-pass" type="password" name="password" autocomplete="new-password" minlength="8" maxlength="72" required aria-describedby="ac-hint"<?= $a['note'] === 'password' ? ' aria-invalid="true"' : '' ?>>
    <p class="small muted" id="ac-hint"><?= t('Vsaj 8 znakov. Druge naprave bodo odjavljene.', 'At least 8 characters. Other devices will be signed out.') ?></p>
    <button class="btn btn-line" type="submit"><?= t('Shrani geslo', 'Save password') ?></button>
  </form>
</div></section>
<?php endif ?>
