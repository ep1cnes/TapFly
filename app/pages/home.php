<?php
// What the sample card can count. Per kind: business, reward, how many, colour, and the words the script needs.
// left: text for 1 to 10 still missing, "of" and "after" follow a number.
$left = static function (array $sl, string $one, string $many) use ($lang): array {
    $out = [];
    for ($i = 1; $i <= 10; $i++) {
        $out[] = $lang === 'sl'
            ? ['Do nagrade manjka še ena ', 'Do nagrade manjkata še dve ', 'Do nagrade manjkajo še tri ', 'Do nagrade manjkajo še štiri '][$i - 1] ?? "Do nagrade manjka še $i "
            : ($i === 1 ? 'One ' : ['Two ', 'Three ', 'Four ', 'Five ', 'Six ', 'Seven ', 'Eight ', 'Nine ', 'Ten '][$i - 2]);
        $out[$i - 1] .= $lang === 'sl' ? $sl[min($i, 5) - 1] . '.' : ($i === 1 ? $one : $many) . ' to go until the reward.';
    }
    return $out;
};
$visits = $left(['', '', '', '', 'obiskov'], 'visit', 'visits');
if ($lang === 'sl') { array_splice($visits, 0, 4, ['Do nagrade manjka še en obisk.', 'Do nagrade manjkata še dva obiska.', 'Do nagrade manjkajo še trije obiski.', 'Do nagrade manjkajo še štirje obiski.']); }
$pick = static fn (string $sl, string $en): string => $lang === 'sl' ? $sl : $en; // plain text, escaped once with the JSON
$kinds = [
    'salon' => ['label' => $pick('Salon', 'Salon'), 'name' => $pick('Salon Vzorec', 'Sample Salon'), 'reward' => $pick('Nega las', 'Hair treatment'), 'max' => 8, 'colour' => 'opecna',
        'left' => $visits, 'head' => $pick('OBISKI', 'VISITS'), 'of' => $pick('obiskov', 'visits'), 'after' => $pick('obiskih', 'visits'), 'add' => $pick('Dodaj obisk', 'Add a visit')],
    'pizza' => ['label' => $pick('Picerija', 'Pizzeria'), 'name' => $pick('Picerija Vzorec', 'Sample Pizzeria'), 'reward' => $pick('Brezplačna pizza', 'Free pizza'), 'max' => 10, 'colour' => 'zelena',
        'left' => $left(['pizza', 'pizzi', 'pizze', 'pizze', 'pizz'], 'pizza', 'pizzas'), 'head' => $pick('PIZZE', 'PIZZAS'), 'of' => $pick('pizz', 'pizzas'), 'after' => $pick('pizzah', 'pizzas'), 'add' => $pick('Dodaj pizzo', 'Add a pizza')],
    'coffee' => ['label' => $pick('Kavarna', 'Café'), 'name' => $pick('Kavarna Vzorec', 'Sample Café'), 'reward' => $pick('Brezplačna kava', 'Free coffee'), 'max' => 6, 'colour' => 'svetla',
        'left' => $left(['kava', 'kavi', 'kave', 'kave', 'kav'], 'coffee', 'coffees'), 'head' => $pick('KAVE', 'COFFEES'), 'of' => $pick('kav', 'coffees'), 'after' => $pick('kavah', 'coffees'), 'add' => $pick('Dodaj kavo', 'Add a coffee')],
];
// Sample cards per trade. Each has its own rule, colours and shape for the visits: [key, trade, salon, rule, reward, visits, earned, shape].
$trades = [
    ['barber', t('Brivec', 'Barber'), t('Brivnica Vzorec', 'Sample Barbers'), t('Vsako osmo striženje vključuje brezplačno urejanje brade.', 'Every eighth haircut includes a free beard trim.'), t('Urejanje brade', 'Beard trim'), 8, 6, '<rect x="-25" y="-25" width="50" height="50" rx="7"/>'],
    ['hair', t('Frizer', 'Hairdresser'), t('Frizerstvo Vzorec', 'Sample Hair'), t('Ob petem obisku stranka dobi nego las. Kartica vodi tudi do vaše strani za naročanje.', 'The fifth visit earns a hair treatment. The card also links to your booking page.'), t('Nega las', 'Hair treatment'), 5, 3, '<rect x="-19" y="-52" width="38" height="104" rx="19"/>'],
    ['nails', t('Manikura', 'Nails'), t('Manikura Vzorec', 'Sample Nails'), t('Ob vsakem šestem obisku je popravilo nohta brezplačno.', 'Every sixth visit includes a free nail repair.'), t('Popravilo nohta', 'Nail repair'), 6, 4, '<path d="M-23 30V-8a23 27 0 0 1 46 0v38q-23 10-46 0z"/>'],
    ['beauty', t('Kozmetika', 'Beauty'), t('Kozmetika Vzorec', 'Sample Beauty'), t('Vsaka četrta nega obraza vključuje brezplačno masko.', 'Every fourth facial includes a free mask.'), t('Maska za obraz', 'Face mask'), 4, 1, '<path d="M0-46C16-22 29-7 29 14a29 29 0 0 1-58 0C-29-7-16-22 0-46z"/>'],
];
$faq = [
    [t('Ali stranka potrebuje aplikacijo?', 'Does the client need an app?'),
     t('Ne. Kartica se shrani v denarnico, ki je že na večini telefonov iPhone in Android.', 'No. The card goes into the wallet that comes with most iPhones and Android phones.')],
    [t('Kaj pa stranke s starejšim telefonom?', 'What about clients with an older phone?'),
     t('Če telefon ne odpre kode ali ne podpira kartice, zanje ostane papirnata. Nekaj jih natisnemo za vas.', 'If the phone cannot open the code or hold the card, that client keeps a paper one. We print a few for you.')],
    [t('Ali lahko stranka obisk zabeleži z dotikom stojala?', 'Can the client tap the stand to collect a visit?'),
     t('Ne. Stojalo odpre stran. Obisk zabeležite vi s skeniranjem kode, zato si ga nihče ne more pripisati od doma.', 'No. The stand opens a page. You record the visit by scanning the client’s code, so nobody can add visits from home.')],
    [t('Katere podatke zbirate?', 'What data do you collect?'),
     t('Privzeto naključno številko kartice in obiske. Imena ali telefonske številke za delovanje ne potrebujemo.', 'By default, a random card number and its visits. We do not need a name or phone number to run the card.')],
    [t('Ali lahko strankam pošiljam ponudbe?', 'Can I send offers to clients?'),
     t('Kartica lahko prikaže spremembe, na primer nov obisk ali prisluženo nagrado. Apple in Google obvestila omejujeta, zato kartice ne prodajamo kot oglasni kanal.', 'The card can show changes such as a new visit or an earned reward. Apple and Google limit notifications, so we do not sell it as an advertising channel.')],
    [t('Ali lahko stojalo vodi tudi do Googlovih ocen?', 'Can the stand also lead to Google reviews?'),
     th('Da, prek ločene povezave, ki je enaka za vse stranke. Za oceno ni žiga ali popusta, ker <a href="https://support.google.com/contributionpolicy/answer/7400114?hl=sl">Google nagrajevanje ocen prepoveduje</a>.', 'Yes, through a separate link that is the same for every client. A review never earns a stamp or a discount, because <a href="https://support.google.com/contributionpolicy/answer/7400114?hl=en">Google forbids rewards for reviews</a>.')],
    [t('Kaj, če preneham?', 'What if I stop?'),
     t('Naročnino odpoveste za naslednji mesec in dobite izvoz podatkov. Kartice ne beležijo več obiskov, povezava na stojalu pa deluje naprej.', 'You cancel for the next month and receive an export of your data. Cards stop collecting visits. The stand link keeps working.')],
];
$weeks = [[6, 17], [5, 18], [5, 19], [2, 14]]; // new cards, visits: 18 and 68
?>
<section class="hero dark" data-film>
  <?= photo('counter', 'counter-m', true) ?>
  <div class="wrap hero-in">
    <div class="hero-text">
      <h1 class="h1"><?= t('Zamenjajte papirnato kartico zvestobe za tako v telefonu.', 'Swap your paper loyalty card for one in the client’s phone.') ?></h1>
      <p class="lede"><?= t('Postavimo jo pri vas na pultu in ekipi pokažemo, kako jo skenira. Vsak mesec dobite poročilo: koliko strank se je včlanilo in koliko se jih je vrnilo.', 'We set it up at your counter and show your team how to scan it. Every month you get a report on how many clients joined and how many came back.') ?></p>
      <div class="actions"><?= visit_button() ?><a href="#vzorec"><?= t('Preizkusite vzorec', 'Try the sample') ?></a></div>
    </div>
    <div class="hero-art" data-of="<?= t('od', 'of') ?>"><?= art('paper-card') ?><?= art('phone') ?></div>
  </div>
</section>

<section class="lost dark">
  <?= photo('wallet') ?>
  <div class="wrap lost-in">
    <div class="lost-text flow">
      <h2 class="h2"><?= t('Papirnata kartica je doma, v drugi denarnici.', 'The paper card is at home in the other wallet.') ?></h2>
      <p class="lede"><?= t('Stranka zato dobi novo, ali pa ji žig pripišete po spominu.', 'So the client gets a new one, or you add the stamp from memory.') ?></p>
      <p><?= t('Koliko strank se ne vrača več, vam papir ne pove.', 'And paper never tells you how many clients stopped coming back.') ?></p>
    </div>
  </div>
</section>

<section class="till">
  <div class="wrap till-head"><h2 class="h2"><?= t('En dotik za včlanitev, en sken na obisk', 'One tap to join, one scan per visit') ?></h2></div>
  <div class="scene">
    <ol class="wrap">
      <li>
        <div class="scene-art s-join" aria-hidden="true"><?= art('stand', ['decor' => true]) ?><?= art('phone', ['on' => 0, 'decor' => true]) ?></div>
        <div class="scene-text">
          <h3 class="h3"><?= t('Prvič stranka doda kartico', 'The first time, the client adds the card') ?></h3>
          <p><?= t('Telefon približa stojalu ali skenira kodo. Kartica se shrani v Apple ali Google Denarnico, brez nameščanja aplikacije.', 'They tap the stand or scan the code. The card goes into Apple Wallet or Google Wallet, with no app to install.') ?></p>
        </div>
      </li>
      <li>
        <div class="scene-art s-scan" aria-hidden="true"><?= art('phone', ['on' => 2, 'decor' => true]) ?>
          <svg class="camera" viewBox="0 0 360 740"><rect class="ph-body" width="360" height="740" rx="52"/><rect x="12" y="12" width="336" height="716" rx="42" fill="#3A414B"/><rect class="ph-body" x="130" y="26" width="100" height="26" rx="13"/><rect x="80" y="250" width="200" height="200" rx="8" fill="#fff"/><use href="#qr" x="96" y="266" width="168" height="168" color="#14171C"/><path d="M52 272v-50h50M258 222h50v50M308 428v50h-50M102 478H52v-50" fill="none" stroke="#fff" stroke-width="7"/><circle cx="180" cy="640" r="34" fill="none" stroke="#fff" stroke-width="6"/><circle cx="180" cy="640" r="24" fill="#fff"/></svg>
        </div>
        <div class="scene-text">
          <h3 class="h3"><?= t('Ob vsakem obisku jo skenirate vi', 'At every visit, you scan it') ?></h3>
          <p><?= t('Dovolj je vaš telefon. Na kartici se izpiše nov obisk ali prislužena nagrada.', 'Your own phone is enough. The card then shows the new visit or the reward earned.') ?> <a href="<?= e(url('loyalty')) ?>"><?= t('Poglejte celoten postopek', 'See the whole process') ?></a></p>
        </div>
      </li>
    </ol>
  </div>
</section>

<section class="sample dark" id="vzorec" data-sample data-kinds="<?= e(json_encode($kinds, JSON_UNESCAPED_UNICODE)) ?>"
  data-of="<?= t('od', 'of') ?>" data-after="<?= t('NAGRADA PO', 'REWARD AFTER') ?>" data-earned="<?= t('Prisluženo:', 'Earned:') ?>" data-done="<?= t('Stranka si je prislužila:', 'The client has earned:') ?>"
  data-label="<?= t('Vzorec kartice v telefonu:', 'Sample card in a phone:') ?>"
  data-reset="<?= t('Začni znova', 'Start again') ?>" data-cleared="<?= t('Kartica je spet prazna.', 'The card is empty again.') ?>">
  <div class="wrap sample-in">
    <h2 class="h1"><?= t('Poglejte, kakšna bi bila vaša kartica', 'See what your card could look like') ?></h2>
    <div class="sample-make">
      <div class="sample-fields" data-fields hidden>
        <p><?= t('Štejete lahko karkoli: po desetih pizzah je na primer ena brezplačna.', 'You can count anything: after ten pizzas, for example, one is free.') ?></p>
        <fieldset class="kinds">
          <legend><?= t('Začnite s primerom', 'Start from an example') ?></legend>
          <div><?php foreach ($kinds as $k => $kind): ?><label><input type="radio" name="primer" value="<?= $k ?>" autocomplete="off"<?= $k === 'salon' ? ' checked' : '' ?>><span><?= e($kind['label']) ?></span></label><?php endforeach ?></div>
        </fieldset>
        <div class="sample-name">
          <label for="ime-salona"><?= t('Ime vašega podjetja', 'Your business name') ?></label>
          <input id="ime-salona" type="text" maxlength="28" placeholder="<?= e($kinds['salon']['name']) ?>" autocomplete="off" spellcheck="false" data-name>
        </div>
        <div class="sample-rule">
          <div class="sample-name">
            <label for="nagrada"><?= t('Kaj stranka dobi', 'What the client gets') ?></label>
            <input id="nagrada" type="text" maxlength="28" placeholder="<?= e($kinds['salon']['reward']) ?>" autocomplete="off" data-gift>
          </div>
          <div class="sample-name">
            <label for="koliko"><?= t('Po koliko', 'After how many') ?></label>
            <select id="koliko" autocomplete="off" data-max><?php for ($i = 4; $i <= 10; $i++): ?><option<?= $i === 8 ? ' selected' : '' ?>><?= $i ?></option><?php endfor ?></select>
          </div>
        </div>
      </div>
      <fieldset>
        <legend><?= t('Barva kartice', 'Card colour') ?></legend>
        <div class="swatches">
          <?php foreach (['opecna' => t('Opečna', 'Brick'), 'zelena' => t('Zelena', 'Green'), 'vijolicna' => t('Vijolična', 'Purple'), 'modra' => t('Modra', 'Blue'), 'svetla' => t('Svetla', 'Light')] as $k => $label): ?>
          <label><input type="radio" name="barva" value="<?= $k ?>" autocomplete="off"<?= $k === 'opecna' ? ' checked' : '' ?>><span><?= $label ?></span></label>
          <?php endforeach ?>
        </div>
      </fieldset>
    </div>
    <div class="sample-phone"><?= art('phone') ?></div>
    <div class="sample-count" aria-hidden="true"><b data-now>5</b> <span data-total><?= t('od 8 obiskov', 'of 8 visits') ?></span><svg class="sample-seal" viewBox="0 0 100 100" aria-hidden="true"><circle cx="50" cy="50" r="49"/><use href="#stamp" width="100" height="100"/></svg></div>
    <div class="sample-press">
      <p data-line><?= e($kinds['salon']['left'][2]) ?></p>
      <button class="btn" type="button" data-visit hidden><?= t('Dodaj obisk', 'Add a visit') ?></button>
      <p class="vh" aria-live="polite" data-live></p>
    </div>
    <p class="small sample-note"><?= t('To je vzorec, ki deluje samo na tej strani. V telefon ne doda kartice, vpisanega pa ne pošljemo nikamor.', 'This is a sample that works on this page only. It adds nothing to your phone, and what you type is not sent anywhere.') ?></p>
  </div>
</section>

<section class="uses">
  <div class="wrap uses-head">
    <h2 class="h2"><?= t('Vsak salon ima svojo nagrado', 'Every trade has its own reward') ?></h2>
    <p><?= t('Izberite svojo dejavnost. Kartice so vzorci, pravilo določite vi.', 'Pick your trade. These cards are samples and you set the rule.') ?></p>
  </div>
  <fieldset class="trades">
    <legend class="vh"><?= t('Vzorec kartice po dejavnosti', 'Sample card by trade') ?></legend>
    <?php foreach ($trades as $i => [$key, $trade, $salon, $rule, $reward, $n, $on, $shape]): $cols = $n === 8 ? 4 : ($n === 6 ? 3 : $n); $rows = $n / $cols; ?>
    <div class="trade tr-<?= $key ?>">
      <img src="<?= e(asset("img/foto/card-$key.webp")) ?>" width="900" height="506" loading="lazy" alt="">
      <label><input type="radio" name="dejavnost" value="<?= $key ?>" autocomplete="off"<?= $i ? '' : ' checked' ?>><span class="trade-name"><?= $trade ?></span></label>
      <div class="trade-open">
        <p class="lede"><?= $rule ?></p>
        <svg class="pass" viewBox="0 0 320 430" role="img" aria-label="<?= t('Vzorec kartice', 'Sample card') ?>: <?= $salon ?>, <?= $on ?> <?= t('od', 'of') ?> <?= $n ?>, <?= $reward ?>">
          <rect class="pass-bg" width="320" height="430" rx="16"/>
          <text class="pass-name" x="22" y="43"><?= $salon ?></text>
          <text class="pass-count" x="298" y="43" text-anchor="end"><?= $on ?> <?= t('od', 'of') ?> <?= $n ?></text>
          <?php for ($k = 0; $k < $n; $k++): $x = 22 + 276 / $cols * ($k % $cols + .5); $y = $rows > 1 ? 102 + 82 * intdiv($k, $cols) : 142; ?>
          <g class="pass-mark<?= $k < $on ? ' on' : '' ?>" transform="translate(<?= $x ?> <?= $y ?>)"><?= $shape ?><?php if ($k < $on): ?><path class="tick" d="M-10 1l7 7 13-15"/><?php endif ?></g>
          <?php endfor ?>
          <text class="pass-small" x="22" y="252"><?= t('Nagrada', 'Reward') ?></text>
          <text class="pass-value" x="22" y="278"><?= $reward ?></text>
          <rect x="22" y="302" width="106" height="106" rx="6" fill="#fff"/>
          <use href="#qr" x="31" y="311" width="88" height="88" color="#14171C"/>
          <text class="pass-small" x="298" y="406" text-anchor="end"><?= t('Vzorec', 'Sample') ?></text>
        </svg>
      </div>
    </div>
    <?php endforeach ?>
  </fieldset>
</section>

<section class="report grey band">
  <div class="wrap">
    <div class="report-head">
      <h2 class="h2"><?= t('Vsak mesec veste, koliko strank se je vrnilo', 'Every month you know how many clients came back') ?></h2>
      <p class="lede"><?= t('Poročilo je ena stran. Na njej so številke in en predlog, kaj poskusiti naslednji mesec.', 'The report is one page: the numbers, and one thing to try next month.') ?></p>
    </div>
    <figure>
      <div class="sheet">
        <p class="sheet-top"><strong><?= t('Salon Vzorec', 'Sample Salon') ?></strong><span><?= t('Poročilo za november', 'Report for November') ?></span></p>
        <div class="sheet-main">
          <p class="sheet-big"><?= th('<b>39</b> od&nbsp;64 strank se je vrnilo', '<b>39</b> of&nbsp;64 clients came back') ?></p>
          <div>
            <div class="heads" aria-hidden="true"><?php for ($k = 0; $k < 64; $k++): ?><svg viewBox="0 0 100 100"><?= $k < 39 ? '<use href="#stamp" width="100" height="100"/>' : '<circle cx="50" cy="50" r="44"/>' ?></svg><?php endfor ?></div>
            <p class="small"><?= t('Vsak krog je stranka, ki je kartico dobila pred novembrom. 25 jih novembra ni bilo.', 'Each circle is a client who got their card before November. 25 did not visit in November.') ?></p>
          </div>
        </div>
        <div class="sheet-foot">
          <table>
            <thead><tr><th scope="col"><?= t('Teden', 'Week') ?></th><th scope="col"><?= t('Nove kartice', 'New cards') ?></th><th scope="col"><?= t('Obiski', 'Visits') ?></th></tr></thead>
            <tbody><?php foreach ($weeks as $n => [$new, $visits]): ?><tr><th scope="row"><?= $n + 1 ?>.</th><td><?= $new ?></td><td><?= $visits ?></td></tr><?php endforeach ?></tbody>
            <tfoot><tr><th scope="row"><?= t('Skupaj', 'Total') ?></th><td><?= array_sum(array_column($weeks, 0)) ?></td><td><?= array_sum(array_column($weeks, 1)) ?></td></tr></tfoot>
          </table>
          <div class="sheet-tip">
            <h3 class="h3"><?= t('Predlog za december', 'To try in December') ?></h3>
            <p><?= t('V četrtem tednu sta bili novi le dve kartici. Stojalo premaknite bliže blagajni in ga omenite ob plačilu.', 'Only two cards were new in week four. Move the stand closer to the till and mention it when clients pay.') ?></p>
            <p class="sheet-row"><span><?= t('Izkoriščene nagrade', 'Rewards used') ?></span><b>5</b></p>
          </div>
        </div>
      </div>
      <figcaption class="small"><?= t('Vzorčno poročilo z izmišljenimi številkami.', 'Sample report with made-up numbers.') ?></figcaption>
    </figure>
  </div>
</section>

<section class="who">
  <img src="<?= e(asset('img/foto/home-work.webp')) ?>" width="1200" height="1600" loading="lazy" alt="<?= t('Roki med striženjem dolgih temnih las', 'Two hands cutting long dark hair') ?>">
  <div class="who-text">
    <h2 class="h2"><?= t('Vi delate svoje. Za kartico poskrbimo mi.', 'You do your work. We look after the card.') ?></h2>
    <ul>
      <li><?= t('Kartico oblikujemo v vaših barvah.', 'We design the card in your colours.') ?></li>
      <li><?= t('Pridemo k vam in postavimo stojalo.', 'We come to your salon and set up the stand.') ?></li>
      <li><?= t('Z ekipo preizkusimo skeniranje.', 'We try the scan with your team.') ?></li>
      <li><?= t('Dvignemo telefon, ko kaj ni jasno.', 'We answer the phone when something is unclear.') ?></li>
    </ul>
    <p><?= t('Vi izberete nagrado, stranke povabite k včlanitvi in ob obisku skenirate kartico.', 'You choose the reward, invite clients to join and scan the card when they visit.') ?></p>
  </div>
</section>

<section class="price grey band">
  <div class="wrap">
    <h2 class="h2"><?= t('129 € za postavitev, nato 35 € na mesec', '€129 to set up, then €35 a month') ?></h2>
    <div class="price-in">
      <div class="slip">
        <dl>
          <div><dt><?= t('Postavitev, enkrat', 'Setup, once') ?></dt><dd><?= t('129 €', '€129') ?></dd></div>
          <div><dt><?= t('Prvi mesec', 'First month') ?></dt><dd><?= t('35 €', '€35') ?></dd></div>
          <div class="total"><dt><?= t('Za začetek', 'To start') ?></dt><dd><?= t('164 €', '€164') ?></dd></div>
        </dl>
        <p class="small"><?= t('Vključuje stojalo, kartico v vaših barvah, skeniranje za ekipo, mesečno poročilo in pomoč po telefonu. Ob letnem plačilu je naročnina 350 €.', 'Includes the stand, the card in your colours, scanning for your team, the monthly report and support by phone. Paid yearly, the subscription is €350.') ?></p>
      </div>
      <div class="sum flow">
        <p class="sum-line"><?= t('3 × 12 € = 36 €', '3 × €12 = €36') ?></p>
        <p class="lede"><?= t('Če vam obisk po stroških prinese 12 €, naročnino pokrijejo trije dodatni obiski na mesec.', 'If a visit leaves you €12 after costs, three extra visits a month cover the subscription.') ?></p>
        <p><?= t('Odpoveste lahko vsak mesec. Stojalo ostane vaše in povezava na njem deluje naprej.', 'You can cancel any month. The stand stays yours and its link keeps working.') ?></p>
        <p class="actions"><a href="<?= e(url('pricing')) ?>"><?= t('Celoten cenik', 'Full price list') ?></a><a href="<?= e(url('stands')) ?>"><?= t('Želim samo stojalo (39 €)', 'I only want a stand (€39)') ?></a></p>
      </div>
    </div>
  </div>
</section>

<section class="ask band">
  <div class="wrap split wide-r">
    <h2 class="h2"><?= t('Vprašanja in odgovori', 'Questions and answers') ?></h2>
    <div class="faq"><?php foreach ($faq as [$q, $a]): ?><details><summary><?= $q ?></summary><p><?= $a ?></p></details><?php endforeach ?></div>
  </div>
</section>

<section class="last dark">
  <?= photo('street') ?>
  <div class="wrap last-in">
    <div class="last-text">
      <h2 class="h1"><?= t('Naj ima vaš salon svojo kartico', 'Give your salon its own card') ?></h2>
      <p class="lede"><?= t('Pošljite nam ime salona in kraj. O nagradi in barvah se dogovorimo skupaj, nato pridemo k vam in vse postavimo.', 'Send us your salon’s name and town. We agree on the reward and colours together, then come to you and set it all up.') ?></p>
      <div class="actions"><?= visit_button() ?><span><?= t('ali pokličite', 'or call') ?> <?= need('phone', 'telefon', 'phone') ?></span></div>
    </div>
  </div>
</section>
