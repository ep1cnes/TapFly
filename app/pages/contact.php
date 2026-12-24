<?php
require dirname(__DIR__) . '/contact.php';
$ask = contact_handle();
$v = $ask['v'];
$errors = $ask['errors'];
$sent = $ask['sent'];

$days = ['pon' => [t('Pon', 'Mon'), t('ponedeljek', 'Monday')], 'tor' => [t('Tor', 'Tue'), t('torek', 'Tuesday')], 'sre' => [t('Sre', 'Wed'), t('sreda', 'Wednesday')], 'cet' => [t('Čet', 'Thu'), t('četrtek', 'Thursday')], 'pet' => [t('Pet', 'Fri'), t('petek', 'Friday')]];
$parts = ['dop' => t('dopoldne', 'morning'), 'pop' => t('popoldne', 'afternoon')];
$topics = ['obisk' => t('Kartica zvestobe', 'Loyalty card'), 'stojalo' => t('Stojalo za pult', 'Counter stand')];
$phone = $config['phone']
    ? '<a href="tel:' . e(preg_replace('/[^+0-9]/', '', $config['phone'])) . '">' . e($config['phone']) . '</a>'
    : need('phone', 'telefonska številka', 'phone number');
$founder = need('founder', 'ime ustanovitelja', 'founder’s name');
$reply = need('reply_time', 'rok, ki ga lahko držite', 'a time you can keep');

$problems = [
    'expired' => t('Povpraševanje ni bilo poslano, ker je obrazec potekel. Vpisani podatki so ostali. Pošljite ga še enkrat.', 'Your request was not sent because the form expired. What you typed is still here. Please send it again.'),
    'check' => t('Povpraševanje ni bilo poslano, ker je bilo videti kot samodejno. Preverite podatke in ga pošljite še enkrat.', 'Your request was not sent because it looked automated. Check the details and send it again.'),
    'limit' => t('Povpraševanje ni bilo shranjeno. S te povezave jih je v zadnji uri prišlo preveč. Poskusite čez eno uro ali pokličite:', 'Your request was not saved. Too many came from this connection in the last hour. Try again in an hour or call:') . ' ' . $phone,
    'down' => t('Povpraševanje ni bilo shranjeno, ker zbirka podatkov trenutno ne deluje. Vpisani podatki so ostali. Poskusite čez nekaj minut ali pokličite:', 'Your request was not saved because our database is not available right now. What you typed is still here. Try again in a few minutes or call:') . ' ' . $phone,
];
if ($errors || $ask['problem']) { $routes['contact'][$lang === 'sl' ? 2 : 3] = $lang === 'sl' ? 'Povpraševanje ni poslano | TAPFLY' : 'Request not sent | TAPFLY'; }
if ($sent) { $routes['contact'][$lang === 'sl' ? 2 : 3] = $lang === 'sl' ? 'Povpraševanje je shranjeno | TAPFLY' : 'Request saved | TAPFLY'; }

/** id, limits, saved value and error link of one field. */
$attrs = static function (string $k) use ($v, $errors): string {
    $a = 'id="f-' . $k . '" name="' . $k . '" maxlength="' . CONTACT_LIMITS[$k] . '"';
    if ($k !== 'message') { $a .= ' value="' . e($v[$k]) . '" required'; }
    return $a . (isset($errors[$k]) ? ' aria-invalid="true" aria-describedby="e-' . $k . '"' : '');
};
$error = static fn (string $k): string => isset($errors[$k]) ? '<p class="err" id="e-' . $k . '">' . $errors[$k] . '</p>' : '';
$heads = [
    'obisk' => t('Kartica zvestobe za vaš salon', 'Get a loyalty card for your salon'),
    'stojalo' => t('Stojalo za vaš pult', 'Get a stand for your counter'),
];
$more = $v['time'] || $v['message'] !== '' || isset($errors['message']);
$steps = [
    [t('Pokličemo vas', 'We call you'), t('Povemo, kako kartica deluje, in odgovorimo na vprašanja. Če ste pustili e-pošto, vam pišemo. Odgovor dobite v roku:', 'We explain how the card works and answer your questions. If you left an email address, we write. Reply time:') . ' ' . $reply . '.'],
    [t('Izberemo nagrado in barve', 'We agree on the reward and colours'), t('Vi določite, kaj dobi stranka, ki se vrača. Mi pripravimo osnutek kartice in stojala v vaših barvah.', 'You decide what a returning client gets. We prepare a proof of the card and stand in your colours.')],
    [t('Postavimo jo v vašem salonu', 'We set it up in your salon'), t('Pridemo k vam, stojalo postavimo na pult in z ekipo vadimo skeniranje, dokler ne gre brez pomoči.', 'We come to you, put the stand on the counter and practise scanning with your team until they can do it without help.')],
];
$faq = [
    [t('Ali s tem kaj naročim?', 'Am I ordering anything?'), t('Ne. Naročite šele po pogovoru, ko poznate ceno in pogoje. Lahko se tudi odločite, da kartice ne potrebujete.', 'No. You order only after we have talked and you know the price and terms. You can also decide that you do not need a card.')],
    [t('Kaj naj pripravim?', 'What should I have ready?'), t('Pomislite, kaj bi radi podarili stranki, ki se vrača. Če imate logotip in povezavo za naročanje, ju imejte pri roki. Kar manjka, uredimo skupaj.', 'Think about what you would like to give a returning client. If you have a logo and a booking link, keep them at hand. We sort out the rest together.')],
    [t('Ali lahko kartico prej preizkusim?', 'Can I try the card first?'), t('Da. Prinesemo stojalo in kartico, ki ju preizkusite na telefonu. Če za vaš salon nista primerna, vam to povemo.', 'Yes. We bring a stand and a card to try on a phone. If they do not suit your salon, we tell you.')],
    [t('Kaj, če potrebujem samo stojalo?', 'What if I only need a stand?'), th('Stojalo s svojo povezavo stane 39&nbsp;€ in deluje brez naročnine. V obrazcu izberite »Stojalo za pult«.', 'A stand with your own link costs €39 and works without a subscription. Choose “Counter stand” in the form.')],
    [t('V katere kraje pridete?', 'Which towns do you come to?'), need('area', 'kraji, kamor res pridete', 'towns you really visit') . '. ' . t('Če vašega kraja ni na seznamu, ga vseeno vpišite in povemo vam, ali lahko pridemo.', 'If your town is not listed, enter it anyway and we will tell you if we can come.')],
];
?>
<section class="get dark">
<?= photo('contact-counter', null, true) ?>
<?php if ($sent): ?>
  <div class="wrap"><div class="saved flow">
    <h1 class="h1" id="sporocilo" tabindex="-1"><?= t('Povpraševanje je shranjeno.', 'Your request is saved.') ?></h1>
    <p class="lede"><?php if ($sent['type'] === 'email'): ?>
      <?= t('Na', 'You will get an email at') ?> <strong><?= e($sent['contact']) ?></strong> <?= t('vam piše', 'from') ?> <?= $founder ?>.
    <?php else: ?>
      <?= t('Na', 'You will get a call on') ?> <strong><?= e($sent['contact']) ?></strong> <?= t('vas pokliče', 'from') ?> <?= $founder ?>.
    <?php endif ?> <?= t('Odgovor dobite v roku:', 'Reply time:') ?> <?= $reply ?>.</p>
    <?php if (!empty($sent['mailed'])): ?><p><strong><?= t('Preverite e-pošto.', 'Check your email.') ?></strong> <?= t('Poslali smo vam povezavo, s katero potrdite svoj naslov.', 'We sent you a link to confirm your address.') ?></p><?php endif ?>
    <dl class="facts">
      <div><dt><?= t('Salon ali podjetje', 'Salon or business') ?></dt><dd><?= e($sent['business']) ?></dd></div>
      <div><dt><?= t('Dosegljivi', 'Easiest to reach') ?></dt><dd><?php
        $list = [];
        foreach ($sent['time'] as $slot) { [$d, $p] = explode('-', $slot); $list[] = $days[$d][1] . ' ' . $parts[$p]; }
        echo $list ? implode(', ', $list) : t('kadar koli', 'any time');
      ?></dd></div>
    </dl>
    <p><?= t('Je v podatkih napaka? Pokličite', 'Is something wrong? Call') ?> <?= $phone ?> <?= t('ali', 'or') ?> <a href="<?= e(url('contact')) ?>"><?= t('pošljite novo povpraševanje', 'send a new request') ?></a>.</p>
  </div></div>
<?php else: ?>
  <div class="wrap get-in">
    <div class="get-text">
      <h1 class="h1"><?= $heads[$v['topic']] ?></h1>
      <p class="lede"><?= t('Pustite telefon ali e-pošto. Oglasimo se vam in se dogovorimo o vsem. S tem še ničesar ne naročite.', 'Leave your phone number or email. We get back to you and talk it through. You are not ordering anything yet.') ?></p>
      <p class="call"><?= t('Raje pokličete?', 'Rather call?') ?> <strong><?= $phone ?></strong></p>
    </div>

    <form class="ask" method="post" action="<?= e(url('contact')) ?>#sporocilo" novalidate>
      <?php if ($errors): ?>
      <div class="note" id="sporocilo" tabindex="-1" role="alert">
        <h2 class="h3"><?= t('Povpraševanje še ni poslano', 'Your request is not sent yet') ?></h2>
        <ul><?php foreach ($errors as $k => $text): ?><li><a href="#f-<?= $k ?>"><?= $text ?></a></li><?php endforeach ?></ul>
      </div>
      <?php elseif ($ask['problem']): ?>
      <div class="note" id="sporocilo" tabindex="-1" role="alert"><p><?= $problems[$ask['problem']] ?></p></div>
      <?php endif ?>
      <input type="hidden" name="token" value="<?= e($ask['token']) ?>">
      <div class="trap" aria-hidden="true"><label><?= t('To polje pustite prazno', 'Leave this field empty') ?> <input name="extra" tabindex="-1" autocomplete="off"></label></div>

      <?php if ($ask['user']): ?>
      <p class="known"><?= t('Prijavljeni ste kot', 'Signed in as') ?> <strong><?= e($ask['user']['email']) ?></strong>. <?= t('Kar že vemo, smo izpolnili. Vse lahko spremenite.', 'We filled in what we already know. You can change anything.') ?></p>
      <?php else: ?>
      <p class="known"><?= t('Že imate račun?', 'Have an account?') ?> <a href="<?= e(url('account')) ?>?nazaj=<?= e($v['topic']) ?>"><?= t('Prijavite se', 'Sign in') ?></a> <?= t('in obrazec izpolnimo za vas.', 'and we fill in the form for you.') ?></p>
      <?php endif ?>
      <div class="pair">
        <div class="field"><label for="f-business"><?= t('Ime salona ali podjetja', 'Salon or business name') ?></label><input type="text" autocomplete="organization" <?= $attrs('business') ?>><?= $error('business') ?></div>
        <div class="field"><label for="f-town"><?= t('Kraj', 'Town') ?></label><input type="text" autocomplete="address-level2" <?= $attrs('town') ?>><?= $error('town') ?></div>
      </div>
      <div class="field"><label for="f-contact"><?= t('Telefon ali e-pošta', 'Phone or email') ?></label><input type="text" autocapitalize="none" spellcheck="false" <?= $attrs('contact') ?>><?= $error('contact') ?></div>

      <fieldset class="topic">
        <legend><?= t('Kaj vas zanima?', 'What are you interested in?') ?></legend>
        <div class="choices"><?php foreach ($topics as $k => $label): ?><label><input type="radio" name="topic" value="<?= $k ?>"<?= $v['topic'] === $k ? ' checked' : '' ?>> <?= $label ?></label><?php endforeach ?></div>
      </fieldset>

      <details class="more"<?= $more ? ' open' : '' ?>>
        <summary><?= t('Dodajte sporočilo ali čas za klic', 'Add a message or a good time to call') ?> <span class="opt"><?= t('Neobvezno', 'Optional') ?></span></summary>
      <div class="field"><label for="f-message"><?= t('Sporočilo', 'Message') ?></label><textarea rows="3" <?= $attrs('message') ?>><?= "\n" . e($v['message']) ?></textarea><?= $error('message') ?></div>
      <fieldset class="week">
        <legend><?= t('Kdaj vas najlažje dobimo?', 'When are you easiest to reach?') ?> <span class="opt"><?= t('Označite lahko več možnosti.', 'You can mark more than one.') ?></span></legend>
        <div class="week-grid">
          <?php foreach ($days as $d => [$short]): ?><span class="day" aria-hidden="true"><?= $short ?></span><?php endforeach ?>

          <?php foreach ($parts as $p => $part): ?>
          <span class="part" aria-hidden="true"><?= $part ?></span>
          <?php foreach ($days as $d => [, $day]): $slot = "$d-$p" ?>
          <label class="slot"><span class="sr"><?= $day . ' ' . $part ?></span><input type="checkbox" name="time[]" value="<?= $slot ?>"<?= in_array($slot, $v['time'], true) ? ' checked' : '' ?>><svg viewBox="0 0 100 100" aria-hidden="true"><use href="#stamp" width="100" height="100"/></svg></label>
          <?php endforeach; endforeach ?>
        </div>
      </fieldset>
      </details>

      <label class="tick"><input type="checkbox" name="news" value="1"<?= $v['news'] ? ' checked' : '' ?>> <span><?= t('Želim prejemati tudi novosti in ponudbe TAPFLY. To ni pogoj za kartico, privolitev lahko kadar koli prekličem.', 'I would also like to receive TAPFLY news and offers. This is not needed to get a card and I can withdraw my consent at any time.') ?></span></label>

      <button class="btn" type="submit" data-sending="<?= t('Pošiljamo …', 'Sending…') ?>"><?= t('Pošljite povpraševanje', 'Send request') ?></button>
      <p class="small muted"><?= t('Shranimo, kar vpišete, čas oddaje in jezik strani. Zaradi zaščite pred zlorabo začasno shranimo tudi zakrito obliko vašega IP-naslova. Rok hrambe:', 'We store what you enter, the time you sent it and the page language. To prevent abuse we also briefly store a masked form of your IP address. Kept for:') ?> <?= need('inquiry_retention', 'še ni določen', 'not decided yet') ?>. <a href="<?= e(url('privacy')) ?>"><?= t('Več o zasebnosti', 'More about privacy') ?></a></p>
    </form>
  </div>
<?php endif ?>
</section>

<section class="next" aria-labelledby="next">
  <figure><img src="<?= e(asset('img/foto/contact-colours.webp')) ?>" width="1100" height="910" loading="lazy" alt="<?= t('Roka na pultu izbira med barvnimi vzorci papirja.', 'A hand on the counter choosing between paper colour samples.') ?>"></figure>
  <div class="next-text">
    <h2 class="h2" id="next"><?= t('Kaj sledi, ko pošljete', 'What happens after you send it') ?></h2>
    <ol>
      <?php foreach ($steps as [$h, $p]): ?><li><h3 class="h3"><?= $h ?></h3><p><?= $p ?></p></li><?php endforeach ?>
    </ol>
    <p class="next-end"><?= t('Odločate vi. Dokler ne naročite, vas nič ne zavezuje.', 'You decide. Nothing is binding until you order.') ?></p>
  </div>
</section>

<?php if (!$sent): ?>
<section class="grey band before" aria-labelledby="before">
  <div class="wrap">
    <h2 class="h2" id="before"><?= t('Koliko stane in kaj je še dobro vedeti', 'What it costs and what else to know') ?></h2>
    <div class="before-in">
      <div>
        <div class="slip">
          <dl>
            <div><dt><?= t('Postavitev, enkrat', 'Setup, once') ?></dt><dd><?= th('129&nbsp;€', '€129') ?></dd></div>
            <div><dt><?= t('Prvi mesec', 'First month') ?></dt><dd><?= th('35&nbsp;€', '€35') ?></dd></div>
            <div class="total"><dt><?= t('Za začetek', 'To start') ?></dt><dd><?= th('164&nbsp;€', '€164') ?></dd></div>
          </dl>
          <p class="small"><?= th('Nato 35&nbsp;€ na mesec. Odpoveste lahko vsak mesec, stojalo ostane vaše.', 'Then €35 a month. You can cancel any month and the stand stays yours.') ?></p>
        </div>
        <p class="before-link"><a href="<?= e(url('pricing')) ?>"><?= t('Celoten cenik', 'Full price list') ?></a></p>
      </div>
      <div class="faq"><?php foreach ($faq as [$q, $a]): ?><details><summary><?= $q ?></summary><p><?= $a ?></p></details><?php endforeach ?></div>
    </div>
  </div>
</section>
<?php endif ?>

<section class="firm" aria-labelledby="firm">
  <div class="wrap firm-in">
    <h2 class="h3" id="firm"><?= t('Podatki o podjetju', 'Company details') ?></h2>
    <dl class="facts">
      <div><dt><?= t('Naziv', 'Name') ?></dt><dd><?= need('company', 'naziv podjetja', 'company name') ?></dd></div>
      <div><dt><?= t('Naslov', 'Address') ?></dt><dd><?= need('address', 'naslov', 'address') ?></dd></div>
      <div><dt><?= t('Davčna številka', 'Tax number') ?></dt><dd><?= need('tax', 'številka', 'number') ?></dd></div>
      <div><dt><?= t('Telefon', 'Phone') ?></dt><dd><?= $phone ?></dd></div>
      <div><dt><?= t('E-pošta', 'Email') ?></dt><dd><?= need('email', 'e-pošta', 'email') ?></dd></div>
    </dl>
  </div>
</section>
