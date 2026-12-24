<?php
$setup = 129; $month = 35; $year = 350; $stand = 39; $visit = 12; // $visit: example only
$sl = $lang === 'sl';
$eur = fn(int $n): string => $sl ? $n . "\u{a0}€" : '€' . $n;
$from = DateTime::createFromFormat('!d. m. Y', $config['prices_from']);
$from = !$sl && $from ? $from->format('j F Y') : $config['prices_from'];
$orderStand = url('contact') . '?izdelek=stojalo';

// name, label of the subscription line, subscription in the first year, note
$slips = [
    [t('Plačilo vsak mesec', 'Paid monthly'), t('Naročnina, 12 × 35 €', 'Subscription, 12 × €35'), 12 * $month, t('Odpoveste lahko vsak mesec.', 'You can cancel any month.')],
    [t('Plačilo enkrat na leto', 'Paid yearly'), t('Naročnina za eno leto', 'Subscription for one year'), $year,
        t((12 * $month - $year) . ' € manj kot pri mesečnem plačilu.', '€' . (12 * $month - $year) . ' less than paying monthly.')],
];

$no = '<span class="pr-no">' . t('Ne', 'No') . '</span>';
$yes = t('Da', 'Yes');
$plans = [t('Kartica zvestobe', 'Loyalty card'), t('Samo stojalo', 'Stand only')];
// group => rows of [label, loyalty, stand]
$rows = [
    t('Cena', 'Price') => [
        [t('Plačate enkrat', 'You pay once'), '<b>' . $eur($setup) . '</b>', '<b>' . $eur($stand) . '</b>'],
        [t('Naročnina', 'Subscription'), t('35 € na mesec ali 350 € na leto', '€35 a month or €350 a year'), t('Brez', 'None')],
    ],
    t('Kaj dobite', 'What you get') => [
        [t('Čemu služi', 'What it does'), t('Šteje obiske in nagrade', 'Counts visits and rewards'), t('Odpre eno stran po vaši izbiri', 'Opens one page you choose')],
        [t('Stojalo za pult', 'Counter stand'), $yes, $yes],
        [t('Kartica v telefonu stranke', 'Card in the client’s phone'), $yes, $no],
        [t('Beleženje obiskov', 'Recording visits'), t('Da, s skeniranjem', 'Yes, by scanning'), $no],
        [t('Mesečno poročilo', 'Monthly report'), $yes, $no],
        [t('Spremembe', 'Changes'), t('Povezave kadar koli', 'Links at any time'), t('Povezava enkrat na leto brezplačno', 'The link, free once a year')],
    ],
    t('Če odpoveste', 'If you cancel') => [
        [t('Ostane vam', 'You keep'), t('Stojalo, delujoča povezava in izvoz podatkov', 'The stand, its working link and an export of your data'), t('Stojalo in delujoča povezava', 'The stand and its working link')],
        [t('Se ustavi', 'What stops'), t('Beleženje obiskov, poročilo in pomoč', 'Recording visits, the report and support'), t('Nič, ker ni naročnine', 'Nothing, as there is no subscription')],
    ],
];
$faq = [
    [t('Ali je v ceni DDV?', 'Is VAT included?'),
     t('Cene so končne, ker še nismo v sistemu DDV. Ko bomo, bo cenam dodan DDV.', 'Prices are final because we are not registered for VAT yet. Once we are, VAT will be added to them.')
     . ' <mark class="need">' . t('Besedilo na računu potrdi računovodja.', 'Invoice wording to be confirmed by the accountant.') . '</mark>'],
    [t('Ali me čakajo še kakšni stroški?', 'Are there any other costs?'),
     t('Pri nas plačate postavitev in naročnino. Sami krijete nagrado za stranko in telefon, s katerim skenirate. Vse, kar se zaračuna posebej, je na tej strani zapisano s ceno.', 'You pay us for the setup and the subscription. You cover the client’s reward and the phone you scan with. Anything charged separately is listed on this page with its price.')],
    [t('Kako odpovem?', 'How do I cancel?'),
     t('Pošljete nam pisno sporočilo, razloga ni treba navesti. Mesečna naročnina se konča z naslednjim mesecem. Odpoved nič ne stane.', 'Send us a written message. You do not need to give a reason. A monthly subscription ends with the next month. Cancelling costs nothing.')],
    [t('Ali se letna naročnina podaljša sama?', 'Does the yearly subscription renew by itself?'),
     t('Pred podaljšanjem vas pisno opozorimo vsaj 30 dni prej, zato imate čas za odpoved.', 'We remind you in writing at least 30 days before it renews, so you have time to cancel.')],
    [t('Zakaj se postavitev plača posebej?', 'Why is there a setup fee?'),
     t('To delo opravimo enkrat: oblikujemo kartico, pripravimo stojalo, pridemo k vam in z ekipo preizkusimo skeniranje. Zato ima svojo ceno in ni skrito v mesečni.', 'We do this work once: we design the card, prepare the stand, come to your salon and try the scanning with your team. That is why it has its own price and is not hidden in the monthly one.')],
    [t('Kaj pa, če imam dva salona?', 'What if I have two salons?'),
     t('Za prvega plačate 35 € na mesec, za drugega 20 €, skupaj torej 55 € na mesec. Vsak salon dobi svoje poročilo.', 'You pay €35 a month for the first and €20 for the second, so €55 a month together. Each salon gets its own report.')],
    [t('Zakaj bi plačeval, če obstajajo brezplačna orodja?', 'Why pay when free tools exist?'),
     t('Brezplačno orodje je lahko dovolj, če imate čas, da kartico pripravite sami in z njo seznanite ekipo. Pri nas plačate, da to uredimo namesto vas, vsak mesec pošljemo poročilo in dvignemo telefon, ko se kaj zatakne.', 'A free tool can be enough if you have time to set up the card and train your team yourself. With us you pay for having that done, for a report each month and for someone who picks up the phone when something goes wrong.')],
];
// Wording for page-pricing.js. Slovenian forms: 1, 2, 3 to 4, 5 and more.
$calc = json_encode($sl ? [
    'sl' => true, 'setup' => $setup, 'month' => $month, 'year' => $year,
    'extra' => ['dodaten obisk na mesec', 'dodatna obiska na mesec', 'dodatni obiski na mesec', 'dodatnih obiskov na mesec'],
    'visits' => ['obisk', 'obiska', 'obiski', 'obiskov'],
    'up' => 'zaokroženo navzgor', 'empty' => 'Vpišite znesek, na primer 12 ali 12,50.',
    'zero' => 'Znesek mora biti večji od 0 €.', 'big' => 'Vpišite znesek do 1000 €.', 'bad' => 'Vpišite samo številko z največ dvema decimalkama, na primer 12,50.',
] : [
    'sl' => false, 'setup' => $setup, 'month' => $month, 'year' => $year,
    'extra' => ['extra visit a month', 'extra visits a month', 'extra visits a month', 'extra visits a month'],
    'visits' => ['visit', 'visits', 'visits', 'visits'],
    'up' => 'rounded up to', 'empty' => 'Enter an amount, for example 12 or 12.50.',
    'zero' => 'The amount must be more than €0.', 'big' => 'Enter an amount up to €1000.', 'bad' => 'Enter a number with at most two decimals, for example 12.50.',
], JSON_UNESCAPED_UNICODE);
?>
<section class="pr-hero dark">
  <?= photo('pricing-till', null, true) ?>
  <div class="wrap pr-hero-in">
    <h1 class="h1"><?= t('Kaj ponujamo in koliko stane', 'What we offer and what it costs') ?></h1>
    <ul class="offers">
      <li class="of-stand">
        <div class="of-art"><?= art('stand', ['decor' => true, 'lines' => [t('Ocenite nas', 'Leave us a review'), t('na Googlu', 'on Google')]]) ?></div>
        <h2><?= t('Stojalo za Googlove ocene', 'Google review stand') ?></h2>
        <p class="of-price"><b><?= $eur($stand) ?></b> <?= t('enkrat', 'once') ?></p>
        <p><?= t('Stranka približa telefon in odpre se vaša stran za ocene. Brez naročnine.', 'The client holds their phone close and your review page opens. No subscription.') ?></p>
        <p class="actions"><a href="<?= e($orderStand) ?>"><?= t('Naročite stojalo', 'Order a stand') ?></a></p>
      </li>
      <li class="of-bonus">
        <div class="of-art"><?= art('phone', ['on' => 5, 'decor' => true]) ?></div>
        <h2><?= t('Kartica za bonuse v telefonu', 'Bonus card in the phone') ?></h2>
        <p class="of-price"><b><?= $eur($month) ?></b> <?= t('na mesec', 'a month') ?> <span><?= t('in 129 € za postavitev, enkrat', 'plus €129 for setup, once') ?></span></p>
        <p><?= t('Šteje obiske in stranki pokaže, kdaj dobi nagrado. Stojalo za pult in mesečno poročilo sta v ceni.', 'It counts visits and shows the client when they get a reward. The counter stand and a monthly report are included.') ?></p>
        <p class="actions"><?= visit_button() ?></p>
      </li>
      <li class="of-paper">
        <div class="of-art"><?= art('paper-card', ['on' => 3, 'decor' => true]) ?></div>
        <h2><?= t('Papirnata kartica', 'Paper card') ?></h2>
        <p class="of-price"><b><?= t('V ceni', 'Included') ?></b> <span><?= t('ob kartici za bonuse', 'with the bonus card') ?></span></p>
        <p><?= t('Nekaj jih natisnemo za stranke, ki kartice ne morejo imeti v telefonu. Nagrada je ista.', 'We print a few for clients who cannot keep the card in their phone. The reward is the same.') ?></p>
      </li>
    </ul>
    <p class="small of-note"><?= th('Risbe prikazujejo vzorce. Za oceno stranka ne dobi nagrade, ker Google to prepoveduje. <a href="#cene">Primerjajte vse cene</a>', 'The drawings are samples. A review earns no reward, because Google forbids it. <a href="#cene">Compare all prices</a>') ?></p>
  </div>
</section>

<section class="pr-year grey">
  <div class="wrap pr-year-in">
    <div class="pr-year-text flow">
      <h2 class="h2"><?= t('Koliko plačate v prvem letu', 'What you pay in the first year') ?></h2>
      <p><?= t('Izračun velja za en salon. Od drugega leta plačujete samo še naročnino.', 'This is for one salon. From the second year you pay only the subscription.') ?></p>
    </div>
    <?php foreach ($slips as [$name, $label, $sub, $note]): ?>
    <div class="slip pr-slip">
      <h3 class="h3"><?= $name ?></h3>
      <dl>
        <div><dt><?= t('Postavitev', 'Setup') ?></dt><dd><?= $eur($setup) ?></dd></div>
        <div><dt><?= t('Stojalo za pult', 'Counter stand') ?></dt><dd><?= t('v ceni', 'included') ?></dd></div>
        <div><dt><?= $label ?></dt><dd><?= $eur($sub) ?></dd></div>
        <div class="total"><dt><?= t('Prvo leto', 'First year') ?></dt><dd><?= $eur($setup + $sub) ?></dd></div>
        <div><dt><?= t('Vsako naslednje leto', 'Each year after') ?></dt><dd><?= $eur($sub) ?></dd></div>
      </dl>
      <p class="small"><?= $note ?></p>
    </div>
    <?php endforeach ?>
  </div>
</section>

<section class="pr-calc blue" id="izracun" data-calc="<?= e($calc) ?>">
  <img src="<?= e(asset('img/foto/pricing-coins.webp')) ?>" width="1600" height="888" loading="lazy" alt="<?= t('Roka polaga kovanec v predal blagajne.', 'A hand putting a coin into the drawer of a till.') ?>">
  <div class="pr-calc-in">
    <h2 class="h2"><?= t('Koliko obiskov pokrije naročnino?', 'How many visits cover the subscription?') ?></h2>
    <p data-example><?= t('Primer: obisk vam po stroških pusti 12 €, naročnino plačujete vsak mesec.', 'Example: a visit leaves you €12 after costs and you pay monthly.') ?></p>
    <form hidden novalidate>
      <div class="pr-field">
        <label for="obisk"><?= t('Koliko vam obisk pusti po stroških?', 'What does a visit leave you after costs?') ?></label>
        <div class="pr-amount"><input id="obisk" type="text" inputmode="decimal" autocomplete="off" value="<?= $visit ?>" maxlength="12" aria-describedby="obisk-napaka"><span aria-hidden="true">€</span></div>
      </div>
      <fieldset>
        <legend><?= t('Kako plačujete?', 'How do you pay?') ?></legend>
        <label><input type="radio" name="placilo" value="m" autocomplete="off" checked><span><?= t('Mesečno', 'Monthly') ?></span></label>
        <label><input type="radio" name="placilo" value="y" autocomplete="off"><span><?= t('Letno', 'Yearly') ?></span></label>
      </fieldset>
      <p class="pr-error" id="obisk-napaka" role="alert"></p>
    </form>
    <div class="pr-result">
      <output for="obisk"><b data-n>3</b> <span data-word><?= t('dodatni obiski na mesec', 'extra visits a month') ?></span></output>
      <dl data-work>
        <div data-yearly hidden><dt><?= t('Letna naročnina na mesec', 'Yearly price per month') ?></dt><dd><?= t('350 € : 12 = 29,17 €', '€350 ÷ 12 = €29.17') ?></dd></div>
        <div><dt><?= t('Naročnina, deljena z obiskom', 'Subscription divided by a visit') ?></dt><dd data-div><?= t('35 € : 12 € = 2,92, zaokroženo navzgor 3', '€35 ÷ €12 = 2.92, rounded up to 3') ?></dd></div>
        <div><dt><?= t('Toliko obiskov prinese', 'Those visits bring in') ?></dt><dd data-eq><?= t('3 × 12 € = 36 €', '3 × €12 = €36') ?></dd></div>
        <div><dt><?= t('Postavitev, enkrat', 'Setup, once') ?></dt><dd data-setup><?= t('129 € : 12 € = 10,75, zaokroženo navzgor 11 obiskov', '€129 ÷ €12 = 10.75, rounded up to 11 visits') ?></dd></div>
      </dl>
    </div>
    <p class="small muted"><?= t('To je samo račun. Koliko dodatnih obiskov boste imeli, vam ne moremo obljubiti. Mesečno poročilo vam pokaže, koliko strank se je vrnilo.', 'This is only arithmetic. We cannot promise how many extra visits you will get. The monthly report shows you how many clients came back.') ?></p>
  </div>
</section>

<section class="band pr-in">
  <div class="wrap">
    <h2 class="h2"><?= t('Kaj dobite za ta denar', 'What that money buys') ?></h2>
    <div class="pr-ledger">
      <div>
        <h3><b><?= $eur($setup) ?></b> <?= t('enkrat, ko začnemo', 'once, when we start') ?></h3>
        <ul>
          <li><?= t('Kartica v barvah vašega salona', 'A card in your salon’s colours') ?></li>
          <li><?= t('Stojalo za pult z NFC in kodo QR', 'A counter stand with NFC and a QR code') ?></li>
          <li><?= t('Urejene povezave, tudi ločena povezava za oceno', 'Your links set up, including a separate review link') ?></li>
          <li><?= t('Postavitev v vašem salonu in vaja skeniranja z ekipo', 'Setup at your salon and scanning practice with your team') ?></li>
          <li><?= t('Nekaj papirnatih kartic za stranke s starejšim telefonom', 'A few paper cards for clients with an older phone') ?></li>
        </ul>
      </div>
      <div>
        <h3><b><?= $eur($month) ?></b> <?= t('vsak mesec', 'every month') ?></h3>
        <ul>
          <li><?= t('Kartice strank v Apple in Google Denarnici', 'Your clients’ cards in Apple and Google Wallet') ?></li>
          <li><?= t('Skeniranje obiskov s telefonom', 'Scanning visits with your phone') ?></li>
          <li><?= t('Poročilo: nove kartice, obiski, vrnitve in nagrade', 'A report: new cards, visits, returning clients and rewards') ?></li>
          <li><?= t('Spremembe povezav, kadar jih potrebujete', 'Link changes whenever you need them') ?></li>
          <li><?= t('Pomoč po telefonu in uvajanje novih zaposlenih', 'Help by phone and training for new staff') ?></li>
        </ul>
      </div>
    </div>
  </div>
</section>

<section class="band grey pr-compare" id="cene">
  <div class="wrap">
    <h2 class="h2" id="primerjava"><?= t('Kartica zvestobe ali samo stojalo', 'Loyalty card or just the stand') ?></h2>
    <table class="pr-table" role="table" aria-labelledby="primerjava">
      <thead role="rowgroup">
        <tr class="pr-art" aria-hidden="true">
          <th></th>
          <th><div class="pr-crop"><?= art('phone', ['decor' => true]) ?></div></th>
          <th><?= art('stand', ['decor' => true]) ?></th>
        </tr>
        <tr class="pr-names" role="row"><td role="cell"></td><?php foreach ($plans as $p): ?><th role="columnheader" scope="col"><?= $p ?></th><?php endforeach ?></tr>
      </thead>
      <?php foreach ($rows as $group => $lines): ?>
      <tbody role="rowgroup">
        <tr class="pr-group" role="row"><th role="rowheader" scope="rowgroup" colspan="3"><?= $group ?></th></tr>
        <?php foreach ($lines as [$label, $a, $b]): ?>
        <tr role="row"><th role="rowheader" scope="row"><?= $label ?></th><td role="cell"><?= $a ?></td><td role="cell"><?= $b ?></td></tr>
        <?php endforeach ?>
      </tbody>
      <?php endforeach ?>
    </table>
    <div class="pr-under">
      <p class="small muted"><?= t('Na risbah je izmišljen Salon Vzorec.', 'The drawings show a made-up salon called Sample Salon.') ?> <?= t('Cenik velja od', 'Prices valid from') ?> <?= e($from) ?>.</p>
      <p class="actions"><a href="<?= e($orderStand) ?>"><?= t('Naročite samo stojalo', 'Order only the stand') ?></a></p>
    </div>
  </div>
</section>

<section class="band pr-extra">
  <div class="wrap split wide-r">
    <div class="flow">
      <h2 class="h2"><?= t('Kaj se plača posebej', 'What costs extra') ?></h2>
      <p><?= t('To plačate le, če potrebujete. Za en salon zadostujeta postavitev in naročnina.', 'You pay for these only if you need them. One salon runs on the setup and the subscription alone.') ?></p>
      <div class="pr-credit">
        <h3 class="h3"><?= t('Stojalo ste že kupili?', 'Already bought a stand?') ?></h3>
        <p><?= t('Če kartico zvestobe dodate v 90 dneh, ceno stojala odštejemo od postavitve.', 'Add the loyalty card within 90 days and we take the price of the stand off the setup.') ?></p>
        <p class="pr-minus"><?= $eur($setup) ?> − <?= $eur($stand) ?> = <b><?= $eur($setup - $stand) ?></b></p>
      </div>
    </div>
    <dl class="pr-list">
      <div><dt><?= t('Še en salon', 'Another salon') ?><small><?= t('Svoje stojalo in svoje poročilo. Postavitev:', 'Its own stand and its own report. Setup:') ?> <mark class="need"><?= t('ceno potrdi lastnik', 'price to be confirmed by the owner') ?></mark></small></dt><dd><b><?= $eur(20) ?></b> <?= t('na mesec', 'a month') ?></dd></div>
      <div><dt><?= t('Kartica zvestobe z vodenjem', 'Managed loyalty card') ?><small><?= t('Za do tri lokacije. Vsak mesec pripravimo ponudbo za vaše stranke. Postavitev stane 390 €, letno plačilo 790 €.', 'For up to three locations. Each month we prepare an offer for your clients. Setup costs €390. Paid yearly, it is €790.') ?></small></dt><dd><b><?= $eur(79) ?></b> <?= t('na mesec', 'a month') ?></dd></div>
      <div><dt><?= t('Nagrada za stranko', 'The client’s reward') ?><small><?= t('Izberete jo vi, na primer nego las ob osmem obisku.', 'You choose it, for example a hair treatment on the eighth visit.') ?></small></dt><dd><?= t('krijete vi', 'you cover it') ?></dd></div>
      <div><dt><?= t('Telefon za skeniranje', 'A phone for scanning') ?><small><?= t('Dovolj je telefon, ki ga že imate v salonu.', 'A phone you already have in the salon will do.') ?></small></dt><dd><?= t('uporabite svojega', 'you use your own') ?></dd></div>
    </dl>
  </div>
</section>

<section class="pr-stay blue">
  <div class="wrap pr-stay-in">
    <div class="pr-stand"><?= art('stand') ?></div>
    <div class="flow">
      <h2 class="h1"><?= t('Naročnina se lahko konča. Stojalo ostane vaše.', 'The subscription can end. The stand stays yours.') ?></h2>
      <p class="lede"><?= t('Povezava na njem deluje naprej. Enkrat na leto jo brezplačno preusmerimo drugam.', 'Its link keeps working. Once a year we point it somewhere else for free.') ?></p>
      <p><?= t('Ob odpovedi dobite tudi izvoz kartic in obiskov. Stranke kartico v telefonu še vidijo, novih obiskov pa ne beleži več.', 'When you cancel you also get an export of the cards and visits. Clients still see the card in their phone, but it no longer collects visits.') ?></p>
      <p><a href="<?= e(url('terms')) ?>"><?= t('Preberite pogoje', 'Read the terms') ?></a></p>
    </div>
  </div>
</section>

<section class="band">
  <div class="wrap split wide-r">
    <h2 class="h2"><?= t('Vprašanja o ceni', 'Questions about the price') ?></h2>
    <div class="faq">
      <?php foreach ($faq as $i => [$q, $a]): ?><details<?= $i ? '' : ' open' ?>><summary><?= $q ?></summary><p><?= $a ?></p></details>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="pr-last dark">
  <?= photo('pricing-close') ?>
  <div class="wrap pr-last-in flow">
    <h2 class="h1"><?= t('Kakšna bi bila kartica za vaš salon?', 'What would your salon’s card look like?') ?></h2>
    <p class="lede"><?= t('Povejte nam, kaj bi radi podarili stranki, ki se vrača. Pošiljanje vas k ničemur ne zavezuje.', 'Tell us what you would like to give a client who keeps coming back. Sending the form commits you to nothing.') ?></p>
    <div class="actions"><?= visit_button() ?></div>
  </div>
</section>
