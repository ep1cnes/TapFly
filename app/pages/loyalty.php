<?php
$trades = s('rules');
$first = $trades[0];

// One year, drawn to scale: a ring for each visit, the stamp for the reward. Week 0 is the first visit.
$year = function (int $of, int $weeks): string {
    $s = '<svg class="lo-year" viewBox="0 0 640 56" aria-hidden="true"><path d="M18 4v48M168.8 4v48M319.6 4v48M470.4 4v48M621.2 4v48"/><path class="base" d="M18 28h603"/><g>';
    for ($n = 0; $n < $of; $n++) {
        $x = 18 + $n * $weeks * 11.6;
        if ($x > 622) { break; }
        $s .= $n === $of - 1 ? '<use href="#stamp" x="' . ($x - 24) . '" y="4" width="48" height="48"/>' : '<circle cx="' . $x . '" cy="28" r="9"/>';
    }
    return $s . '</g></svg>';
};
$axis = '<div class="lo-axis" aria-hidden="true"><span>0</span><span>3</span><span>6</span><span>9</span><span>12</span></div>';

$words = $lang === 'sl' ? [
    'visit' => '#. obisk', 'gap' => ['teden', 'tedna', 'tedne', 'tednov'],
    'wait' => 'Prva nagrada pride približno # po prvem obisku.', 'cost' => 'Nagrado podelite ob vsakem #. obisku.',
    'long' => 'To je več kot leto dni. Predlagamo krajšo kartico.',
    'slow' => 'Stranka bo čakala precej dolgo. Razmislite o kakšnem obisku manj.',
    'good' => 'Stranka pride do nagrade v manj kot devetih mesecih.',
    'fast' => 'Nagrada pride hitro. Preverite, ali jo lahko podeljujete tako pogosto.',
    'row' => 'NAGRADA: #. OBISK',
] : [
    'visit' => 'visit #', 'gap' => ['week', 'weeks', 'weeks', 'weeks'],
    'wait' => 'The first reward comes about # after the first visit.', 'cost' => 'You give one reward for every # visits.',
    'long' => 'That is more than a year. We would suggest a shorter card.',
    'slow' => 'That is a long wait. Consider a visit or two fewer.',
    'good' => 'The customer gets to the reward in under nine months.',
    'fast' => 'The reward comes quickly. Check that you can afford to give it this often.',
    'row' => 'REWARD ON VISIT #',
];
$sheet = [
    [t('Nove kartice', 'New cards'), 18, 23, t('Koliko strank se je včlanilo. Če jih je manj, ekipa ob plačilu verjetno pozablja na povabilo.', 'How many customers joined. If it drops, the team is probably forgetting to invite people at payment.')],
    [t('Zabeleženi obiski', 'Visits recorded'), 68, 61, t('Vsa skeniranja v mesecu. Primerjajte jih s številom računov in videli boste, ali ekipa skenira redno.', 'All scans in the month. Compare them with the number of receipts to see whether the team scans every time.')],
    [t('Stranke, ki so se vrnile', 'Customers who came back'), 39, 32, t('Koliko strank s kartico je znova prišlo. To številko spremljajte najprej.', 'How many customers with a card came in again. Watch this number first.')],
    [t('Izkoriščene nagrade', 'Rewards used'), 5, 1, t('Koliko nagrad ste podelili. Toliko dodatkov ste ta mesec podarili.', 'How many rewards you gave. That is the number of free extras you gave this month.')],
];
$faq = [
    [t('Ali potrebujem tablico ali poseben čitalnik?', 'Do I need a tablet or a scanner?'),
        t('Ne. Dovolj je telefon s kamero in povezavo z internetom.', 'No. A phone with a camera and an internet connection is enough.')],
    [t('Ali lahko skenira več zaposlenih?', 'Can several people on the team scan?'),
        t('Da, vsak s svojim telefonom. Ob postavitvi skeniranje preizkusimo z vsemi, ki so takrat v službi.', 'Yes, each with their own phone. At setup we try the scan with everyone who is at work that day.')],
    [t('Kaj naredimo s papirnatimi karticami, ki so že napol polne?', 'What about paper cards that are already half full?'),
        t('Pravilo določite vi. Najpreprosteje je, da stranka staro kartico napolni do konca, novo pa začne v telefonu.', 'You set the rule. The simplest is to let customers finish the old card and start the next one on the phone.')],
    [t('Ali lahko nagrado pozneje spremenim?', 'Can I change the reward later?'),
        t('Da, spremembe so vključene v naročnino. Prej se dogovorimo, kaj velja za stranke, ki obiske že zbirajo.', 'Yes, changes are part of the subscription. We first agree what applies to customers who are already collecting visits.')],
    [t('Ali lahko prodajam pakete obiskov vnaprej?', 'Can I sell visits in advance?'),
        t('Da. Stranka na primer kupi deset obiskov, kartica pa šteje, koliko jih je izkoristila. Plačilo in račun uredite na svoji blagajni. Denarja ali dobroimetja na kartici ni nikoli.', 'Yes. A customer buys ten visits, for example, and the card counts how many are used. Payment and the receipt stay at your till. The card never holds money or credit.')],
];
?>
<section class="lo-hero blue">
  <div class="wrap lo-hero-in">
    <div class="lo-hero-text">
      <h1 class="h1"><?= t('Kartica zvestobe, ki je pri roki, ko stranka plača.', 'A loyalty card that is there when the customer pays.') ?></h1>
      <p class="lede"><?= t('Shranjena je v Apple ali Google Denarnici. Stranka jo odpre, vi skenirate kodo in obisk je zabeležen.', 'It sits in Apple Wallet or Google Wallet. The customer opens it, you scan the code, and the visit is recorded.') ?></p>
      <div class="actions"><?= visit_button() ?><a href="#nagrada"><?= t('Izračunajte svojo nagrado', 'Work out your reward') ?></a></div>
    </div>
    <div class="lo-big">
      <?= art('phone') ?>
      <svg class="lo-lines" viewBox="0 0 360 636" aria-hidden="true"><path d="M320 126H400M322 236H400M222 356H400M268 474H400"/><g><circle cx="320" cy="126" r="4"/><circle cx="322" cy="236" r="4"/><circle cx="222" cy="356" r="4"/><circle cx="268" cy="474" r="4"/></g></svg>
    </div>
    <ul class="lo-notes">
      <li class="n1"><b><?= t('Število obiskov', 'Visit count') ?></b> <?= t('Stranka vidi, koliko ji še manjka.', 'The customer sees how many are left.') ?></li>
      <li class="n2"><b><?= t('Vaše ime in barva', 'Your name and colour') ?></b> <?= t('Kartico oblikujemo po vašem lokalu.', 'We design the card to match your business.') ?></li>
      <li class="n3"><b><?= t('Nagrada', 'Reward') ?></b> <?= t('Piše, kaj stranka dobi in kdaj.', 'It says what the customer gets and when.') ?></li>
      <li class="n4"><b><?= t('Koda za skeniranje', 'Code to scan') ?></b> <?= t('V njej je samo naključna številka kartice.', 'It holds only a random card number.') ?></li>
    </ul>
  </div>
</section>

<section class="lo-path">
  <div class="wrap lo-path-head">
    <h2 class="h2"><?= t('Od prvega dotika do prislužene nagrade', 'From the first tap to the earned reward') ?></h2>
    <p><?= s('path') ?></p>
  </div>
  <ol>
    <li class="p-tap">
      <img src="<?= e(foto('loyalty-tap')) ?>" width="1100" height="1456" loading="lazy" alt="<?= t('Roka približa telefon praznemu stojalu na lesenem pultu', 'A hand holds a phone to a blank stand on a wooden counter') ?>">
      <div><h3 class="h3"><?= t('Približa telefon', 'Taps the stand') ?></h3><p><?= t('Ob prvem plačilu stranka telefon približa stojalu ali skenira kodo na njem. Odpre se stran vašega lokala.', 'At the first payment, the customer holds the phone to the stand or scans its code. Your business’s page opens.') ?></p></div>
    </li>
    <li class="p-add">
      <div class="lo-cell"><?= art('phone', ['on' => 1]) ?></div>
      <div><h3 class="h3"><?= t('Doda kartico', 'Adds the card') ?></h3><p><?= t('Kartica gre v denarnico telefona, brez nove aplikacije. Prvi obisk že šteje.', 'It goes into the phone’s wallet, with no new app. The first visit already counts.') ?></p></div>
    </li>
    <li class="p-scan">
      <img src="<?= e(foto('scan')) ?>" width="1100" height="1456" loading="lazy" alt="<?= t('Roki nad pultom: ena drži telefon, druga ga skenira s svojim', 'Hands over a counter: one holds a phone, the other scans it with a second phone') ?>">
      <div><h3 class="h3"><?= t('Pokaže kodo', 'Shows the code') ?></h3><p><?= t('Ob vsakem naslednjem obisku kartico odpre, vi pa kodo skenirate. Nov obisk se izpiše na kartici.', 'At every later visit the customer opens the card and you scan it. The new visit appears on the card.') ?></p></div>
    </li>
    <li class="p-win">
      <div class="lo-cell"><img src="<?= e(foto('loyalty-reward')) ?>" width="1000" height="1058" loading="lazy" alt="<?= s('reward_alt') ?>"><?= art('phone', ['on' => 8]) ?></div>
      <div><h3 class="h3"><?= t('Dobi nagrado', 'Gets the reward') ?></h3><p><?= t('Kartica je polna in to tudi piše na njej. Nagrado podelite in zabeležite, da se ne ponovi.', 'The card is full and says so. You give the reward and record it, so it is not given twice.') ?></p></div>
    </li>
  </ol>
</section>

<section class="blue band lo-team">
  <div class="wrap">
    <div class="lo-say">
      <h2 class="h3"><?= t('Kaj ekipa reče ob plačilu', 'What your team says at payment') ?></h2>
      <blockquote class="h1"><?= t('»Želite imeti kartico zvestobe v telefonu? Današnji obisk že šteje.«', '“Would you like our loyalty card on your phone? Today’s visit already counts.”') ?></blockquote>
      <p><?= t('Ob postavitvi vsak trikrat poskusi skenirati, na pultu pa pustimo ta list.', 'At setup everyone practises the scan three times, and we leave this sheet at the counter.') ?></p>
    </div>
    <div class="lo-guide">
      <h3 class="h3"><?= t('Navodila za ekipo', 'Staff guide') ?></h3>
      <dl>
        <div><dt><?= t('Nova stranka', 'New customer') ?></dt><dd><?= t('Povabite jo h kartici in pokažite na stojalo.', 'Offer the card and point to the stand.') ?></dd></div>
        <div><dt><?= t('Stranka s kartico', 'Customer with a card') ?></dt><dd><?= t('Najprej račun, nato s kamero telefona skenirajte kodo. En obisk, eno skeniranje.', 'Receipt first, then scan the code with your phone camera. One visit, one scan.') ?></dd></div>
        <div><dt><?= t('Polna kartica', 'Full card') ?></dt><dd><?= t('Podelite nagrado in jo zabeležite kot izkoriščeno.', 'Give the reward and record it as used.') ?></dd></div>
        <div><dt><?= t('Star telefon', 'Old phone') ?></dt><dd><?= t('Stranka dobi papirnato kartico z istimi pravili in isto nagrado.', 'The customer gets a paper card with the same rules and the same reward.') ?></dd></div>
        <div><dt><?= t('Pozabljeno skeniranje', 'Forgotten scan') ?></dt><dd><?= t('Obisk se ne zabeleži sam. Skenirajte, dokler je stranka še pri pultu.', 'The visit is not recorded by itself. Scan while the customer is still at the counter.') ?></dd></div>
      </dl>
      <p class="small muted"><?= t('Vzorec', 'Sample') ?></p>
    </div>
  </div>
</section>

<section class="band lo-choose">
  <div class="wrap">
    <div class="lo-top">
      <h2 class="h2"><?= t('Koliko obiskov do nagrade?', 'How many visits should a reward take?') ?></h2>
      <p><?= t('Odvisno je od tega, kako pogosto stranka prihaja. Predlagamo, da nagrada pride prej kot v enem letu, da se stranki ne zdi predaleč.', 'It depends on how often customers come. We suggest keeping the reward within a year, so it does not feel out of reach.') ?> <?= s('easy') ?></p>
    </div>
    <div class="lo-trades">
      <div class="lo-scale"><p class="small"><?= t('Meseci od prvega obiska. Razmiki med obiski so primeri, ne statistika.', 'Months since the first visit. The gaps between visits are examples, not statistics.') ?></p><?= $axis ?></div>
      <?php foreach ($trades as [$who, $of, $gap, , $rule, $why]): ?>
      <div class="lo-trade">
        <div><h3 class="h3"><?= $who ?></h3><p class="lo-rule"><?= $rule ?></p><p><?= $why ?></p></div>
        <div><?= $year($of, $gap) ?><p class="small muted"><?= $lang === 'sl' ? "$of obiskov, razmik " . ($gap < 3 ? "$gap tedna" : ($gap < 5 ? "$gap tedne" : "$gap tednov")) . ', nagrada po ' . ($of - 1) * $gap . ' tednih' : "$of visits, $gap weeks apart, reward after " . ($of - 1) * $gap . ' weeks' ?></p></div>
      </div>
      <?php endforeach ?>
    </div>
  </div>
</section>

<section class="grey band lo-tool" id="nagrada" data-tool data-words="<?= e(words(json_encode($words, JSON_UNESCAPED_UNICODE))) ?>">
  <div class="wrap">
    <h2 class="h2"><?= t('Poskusite s svojim lokalom', 'Try it for your own business') ?></h2>
    <div class="lo-tool-in">
      <svg class="lo-pass" viewBox="0 0 560 372" role="img" aria-label="<?= t('Vzorec kartice z izbranim številom obiskov:', 'Sample card with the chosen number of visits:') ?> <?= s('name') ?>">
        <rect width="560" height="372" rx="18" fill="var(--pass)"/>
        <text class="lp-name" x="34" y="62"><?= s('name') ?></text>
        <text class="lp-small" x="526" y="58" text-anchor="end"><?= t('Vzorec', 'Sample') ?></text>
        <?php for ($n = 0; $n < 10; $n++): $x = 76 + $n % 4 * 102; $y = 138 + intdiv($n, 4) * 92; ?>
        <g class="lp-place<?= $n === 0 ? ' in' : ($n === $first[1] - 1 ? ' win' : '') ?>" transform="translate(<?= $x ?> <?= $y ?>)"<?= $n >= $first[1] ? ' display="none"' : '' ?>><circle r="37"/><?php if ($n): ?><text y="9" text-anchor="middle"><?= $n + 1 ?></text><?php else: ?><path d="M-14 1l10 10 18-21"/><?php endif ?></g>
        <?php endfor ?>
        <text class="lp-small" x="34" y="312" data-row><?= str_replace('#', (string) $first[1], $words['row']) ?></text>
        <text class="lp-value" x="34" y="344" data-reward><?= $first[3] ?></text>
      </svg>
      <div class="lo-set">
        <form data-controls hidden>
          <fieldset><legend><?= t('Začnite s primerom', 'Start from an example') ?></legend>
            <div class="lo-pick"><?php foreach ($trades as $k => [$who, $of, $gap, $what]): ?><label><input type="radio" name="trade" autocomplete="off" data-of="<?= $of ?>" data-gap="<?= $gap ?>" data-what="<?= $what ?>"<?= $k ? '' : ' checked' ?>><span><?= $who ?></span></label><?php endforeach ?></div>
          </fieldset>
          <div class="lo-slide"><label for="lo-of"><?= t('Kdaj pride nagrada', 'Reward on') ?></label><output for="lo-of" data-of-out></output><input id="lo-of" type="range" min="3" max="10" value="<?= $first[1] ?>" autocomplete="off"></div>
          <div class="lo-slide"><label for="lo-gap"><?= t('Stranka pride na', 'Customers come every') ?></label><output for="lo-gap" data-gap-out></output><input id="lo-gap" type="range" min="2" max="12" value="<?= $first[2] ?>" autocomplete="off"></div>
        </form>
        <noscript><p><?= t('Za izbiranje je potreben JavaScript. Prikazan je prvi primer.', 'Choosing your own numbers needs JavaScript. This is the first example.') ?></p></noscript>
        <div class="lo-answer" aria-live="polite">
          <p class="h3" data-wait><?= t('Prva nagrada pride približno', 'The first reward comes about') . ' ' . ($first[1] - 1) * $first[2] . ' ' . t('tednov po prvem obisku.', 'weeks after the first visit.') ?></p>
          <p><span data-cost><?= str_replace('#', (string) $first[1], $words['cost']) ?></span> <span data-tip><?= words($words['good']) ?></span></p>
        </div>
      </div>
      <div class="lo-tool-year"><?= $axis ?><?= $year($first[1], $first[2]) ?><p class="small"><?= t('Meseci od prvega obiska', 'Months since the first visit') ?></p></div>
    </div>
  </div>
</section>

<section class="dark lo-report">
  <?= photo('loyalty-report') ?>
  <div class="wrap">
    <h2 class="h2"><?= t('Štiri številke, ob kavi', 'Four numbers, over a coffee') ?></h2>
    <p class="lede"><?= t('Vsak mesec dobite eno stran. Zraven pripišemo, kaj bi spremenili naslednji mesec.', 'Every month you get one page. We add what we would change next month.') ?></p>
    <div class="lo-sheet">
      <table>
        <caption><span class="h3"><?= s('name') . t(', november', ', November') ?></span> <span class="small"><?= t('Vzorec z izmišljenimi številkami', 'Sample with made-up numbers') ?></span></caption>
        <thead class="vh"><tr><th scope="col"><?= t('Kaj štejemo', 'What we count') ?></th><th scope="col"><?= t('Ta mesec in prejšnji', 'This month and last') ?></th></tr></thead>
        <tbody>
        <?php foreach ($sheet as [$what, $now, $was, $how]): ?>
        <tr><th scope="row"><b><?= $what ?></b><span><?= $how ?></span></th><td><b><?= $now ?></b><span><?= t('prej', 'was') ?> <?= $was ?></span></td></tr>
        <?php endforeach ?>
        </tbody>
      </table>
      <p><b><?= t('Predlog za december:', 'To try in December:') ?></b> <?= t('novih kartic je bilo manj. Stojalo premaknite bliže blagajni in ga omenite ob plačilu.', 'there were fewer new cards. Move the stand closer to the till and mention it when customers pay.') ?></p>
    </div>
    <p class="lo-only"><?= t('Poročilo šteje samo stranke s kartico. Drugih obiskov ne pozna.', 'The report covers only customers with a card. It does not know about other visits.') ?></p>
  </div>
</section>

<section class="band lo-data">
  <div class="wrap">
    <h2 class="h2"><?= t('To je vse, kar kartica ve o stranki', 'This is all the card knows about a customer') ?></h2>
    <div class="lo-data-in">
      <div class="slip">
        <dl>
          <div><dt><?= t('Številka kartice', 'Card number') ?></dt><dd>4Q7 M2K 9TX</dd></div>
          <div><dt><?= t('Obisk', 'Visit') ?></dt><dd><?= t('3. oktober', '3 October') ?></dd></div>
          <div><dt><?= t('Obisk', 'Visit') ?></dt><dd><?= t('31. oktober', '31 October') ?></dd></div>
          <div><dt><?= t('Obisk', 'Visit') ?></dt><dd><?= t('28. november', '28 November') ?></dd></div>
          <div><dt><?= t('Izkoriščene nagrade', 'Rewards used') ?></dt><dd>0</dd></div>
        </dl>
        <p class="small muted"><?= t('Izmišljen primer. Številka je naključna.', 'Made-up example. The number is random.') ?></p>
      </div>
      <div class="lo-never">
        <h3 class="h3"><?= t('Privzeto ne zbiramo', 'Not collected by default') ?></h3>
        <ul class="h2">
          <li><?= t('Ime in priimek', 'Name') ?></li>
          <li><?= t('Telefonska številka', 'Phone number') ?></li>
          <li><?= t('E-pošta', 'Email') ?></li>
          <li><?= t('Plačila in zneski', 'Payments and amounts') ?></li>
          <li><?= t('Opombe o zdravju', 'Health notes') ?></li>
        </ul>
      </div>
    </div>
    <div class="lo-data-foot">
      <p><?= t('Ločeno štejemo tudi, kolikokrat se odpre povezava na stojalu, da opazimo, če neha delovati. Predlagana hramba je 90 dni.', 'Separately, we count how often the stand link is opened, so we notice if it stops working. Proposed retention is 90 days.') ?></p>
      <p><?= th('Za podatke odgovarja vaš lokal, mi jih obdelujemo po vaših navodilih. Pogodba je na strani <a href="' . e(url('processing')) . '">Obdelava podatkov</a>.', 'Your business is responsible for the data and we process it on your instructions. The agreement is on the <a href="' . e(url('processing')) . '">Data processing</a> page.') ?></p>
    </div>
  </div>
</section>

<section class="grey lo-cancel">
  <div class="wrap">
    <div class="lo-cancel-art"><?= art('stand', ['decor' => true]) ?></div>
    <div class="lo-cancel-text">
      <h2 class="h2"><?= t('Če odpoveste, stojalo ostane na pultu', 'If you cancel, the stand stays on the counter') ?></h2>
      <div class="lo-after">
        <div>
          <h3 class="h3"><?= t('Ostane vam', 'You keep') ?></h3>
          <ul>
            <li><?= t('stojalo, ki je vaše', 'the stand, which is yours') ?></li>
            <li><?= t('povezava na stojalu, ki deluje naprej', 'the stand link, which goes on working') ?></li>
            <li><?= t('ena brezplačna sprememba povezave na leto', 'one free change of that link a year') ?></li>
            <li><?= t('izvoz vaših podatkov', 'an export of your data') ?></li>
          </ul>
        </div>
        <div>
          <h3 class="h3"><?= t('Preneha', 'What stops') ?></h3>
          <ul>
            <li><?= t('beleženje obiskov na karticah', 'recording visits on the cards') ?></li>
            <li><?= t('mesečno poročilo', 'the monthly report') ?></li>
            <li><?= t('spremembe kartice in pomoč', 'card changes and support') ?></li>
          </ul>
        </div>
      </div>
      <p><?= t('Mesečno naročnino odpoveste za naslednji mesec. Pri letni vas na podaljšanje pisno opozorimo 30 dni prej. Strankam odpoved povejte pravočasno, da nagrade še izkoristijo.', 'A monthly subscription can be cancelled for the next month. With a yearly one, we write to you 30 days before renewal. Tell customers in time, so they can still use their rewards.') ?></p>
    </div>
  </div>
</section>

<section class="band">
  <div class="wrap split">
    <div>
      <h2 class="h2"><?= t('Česa kartica ne dela', 'What the card does not do') ?></h2>
      <dl class="lo-limits">
        <div><dt><?= t('Ne pošilja oglasov.', 'It does not send adverts.') ?></dt><dd><?= t('Pokaže nov obisk ali nagrado. Obvestila omejujeta Apple in Google.', 'It shows a new visit or a reward. Apple and Google limit notifications.') ?></dd></div>
        <div><dt><?= t('Ne beleži obiskov z dotikom stojala.', 'It does not count a tap on the stand as a visit.') ?></dt><dd><?= t('Obisk zabeleži samo vaša ekipa, zato si ga nihče ne more dodati od doma.', 'Only your team records visits, so nobody can add one from home.') ?></dd></div>
        <div><dt><?= t('Ni povezana z blagajno ali koledarjem.', 'It is not linked to your till or calendar.') ?></dt><dd><?= t('Račun izdate kot doslej, kartico skenirate posebej.', 'You issue the receipt as before and scan the card separately.') ?></dd></div>
        <div><dt><?= t('Ne nagrajuje ocen.', 'It does not reward reviews.') ?></dt><dd><?= t('Povezava za Googlovo oceno je ločena in enaka za vse. Google nagrade za ocene prepoveduje.', 'The Google review link is separate and the same for everyone. Google forbids rewards for reviews.') ?></dd></div>
      </dl>
    </div>
    <div>
      <h2 class="h2"><?= t('Praktična vprašanja', 'Practical questions') ?></h2>
      <div class="faq">
        <?php foreach ($faq as [$q, $a]): ?><details><summary><?= $q ?></summary><p><?= $a ?></p></details><?php endforeach ?>
      </div>
    </div>
  </div>
</section>

<section class="dark lo-end">
  <?= photo('loyalty-door') ?>
  <div class="wrap">
    <div>
      <h2 class="h1"><?= t('Kakšna bo nagrada pri vas?', 'What will your reward be?') ?></h2>
      <p class="lede"><?= t('Vi jo izberete, mi oblikujemo kartico, prinesemo stojalo in z ekipo vadimo skeniranje. Postavitev stane 129 €, nato 35 € na mesec.', 'You choose it. We design the card, bring the stand and practise the scan with your team. Setup is €129, then €35 a month.') ?></p>
      <div class="actions"><?= visit_button() ?><a href="<?= e(url('pricing')) ?>"><?= t('Kaj je vključeno v ceno', 'What the price includes') ?></a></div>
    </div>
  </div>
</section>
