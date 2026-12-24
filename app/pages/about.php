<?php
$tel = $config['phone'] ? 'tel:' . preg_replace('/[^+0-9]/', '', $config['phone']) : null;
$stamp = fn(int $deg) => '<svg class="mark" viewBox="0 0 64 64" aria-hidden="true"><circle class="mark-place" cx="32" cy="32" r="27"/><g transform="translate(32 32) rotate(' . $deg . ')"><use href="#stamp" x="-29" y="-29" width="58" height="58" filter="url(#ink)"/></g></svg>';
$rules = [
    [t('Najprej se pogovorimo', 'We talk first'), t('Vprašamo, kako pogosto se stranke vračajo in kaj jim danes podarite. Če kartica za vaš salon ni primerna, vam to povemo.', 'We ask how often your clients come back and what you give them today. If the card does not suit your salon, we say so.')],
    [t('Osnutek vidite pred izdelavo', 'You see a proof before we make it'), t('Nagrado izberete vi. Kartico in stojalo oblikujemo v vaših barvah in ju izdelamo, ko ju potrdite.', 'You choose the reward. We design the card and stand in your colours and make them once you approve.')],
    [t('Po postavitvi smo dosegljivi', 'We stay reachable afterwards'), t('Vsak mesec dobite poročilo in en predlog za naslednji mesec. Ko kaj ni jasno, pokličete isto osebo.', 'Every month you get a report and one suggestion for the next month. When something is unclear, you call the same person.')],
];
$day = [
    [t('Stojalo dobi mesto', 'The stand gets its place'), t('Skupaj poiščemo prostor na pultu, kjer stranke plačajo in ga s telefonom zlahka dosežejo.', 'Together we find the spot on the counter where clients pay and can easily reach it with a phone.')],
    [t('Prvo kartico dodate vi', 'You add the first card'), t('Shranite jo v svoj telefon. Tako vidite vse, kar bo videla stranka.', 'You save it to your own phone, so you see everything a client will see.')],
    [t('Vsak v ekipi skenira', 'Everyone on the team scans'), t('Vadimo z vsakim posebej, dokler ne gre brez pomoči.', 'We practise with each person until they can do it without help.')],
    [t('Preverimo še starejši telefon', 'We cover older phones too'), t('Če telefon kartice ne podpira, stranka dobi papirnato. Nekaj jih natisnemo za vas.', 'If a phone cannot hold the card, the client gets a paper one. We print a few for you.')],
];
$promises = [
    [t('Stojalo je vaše.', 'The stand is yours.'), t('Ko ga plačate, ga obdržite. Tudi če naročnino odpoveste.', 'Once you have paid for it, you keep it, even if you cancel the subscription.')],
    [t('Povezava deluje tudi po odpovedi.', 'The link works after you cancel.'), t('Stojalo še naprej odpira vašo stran. Enkrat na leto cilj povezave brezplačno zamenjamo.', 'The stand keeps opening your page. Once a year we change where the link leads, free of charge.')],
    [t('Odpoveste lahko vsak mesec.', 'You can cancel any month.'), t('Mesečna naročnina se konča z naslednjim mesecem.', 'A monthly subscription ends with the next month.')],
    [t('Na letno podaljšanje opozorimo 30 dni prej.', 'We give 30 days’ notice of a yearly renewal.'), t('Dovolj časa, da se odločite, ali boste nadaljevali.', 'Enough time to decide whether to continue.')],
    [t('Podatke dobite s seboj.', 'You take your data with you.'), t('Ob odpovedi vam izročimo izvoz kartic in obiskov.', 'When you cancel, we hand over an export of cards and visits.')],
    [t('Oglasi se ista oseba.', 'The same person answers.'), t('Kdor je kartico postavil pri vas, vam pri njej tudi pomaga.', 'Whoever set up your card also helps you with it.')],
];
$no = [
    [t('Ocen ne nagrajujemo in ne izbiramo.', 'We do not reward or filter reviews.'), t('Vse stranke vidijo enako povabilo. Za oceno ne dobijo žiga ali popusta.', 'Every client sees the same invitation. A review never earns a stamp or a discount.')],
    [t('Obvestil ne prodajamo kot oglasov.', 'We do not sell notifications as advertising.'), t('Kartica sporoči nov obisk ali prisluženo nagrado. Apple in Google obvestila omejujeta.', 'The card can show a new visit or an earned reward. Apple and Google limit notifications.')],
    [t('Seznama vaših strank ne prodamo nikomur.', 'We never sell your client list.'), t('Podatki o strankah so namenjeni delovanju vaše kartice.', 'Client data is there to run your card.')],
    [t('Splošnega marketinga ne izvajamo.', 'We do not do general marketing work.'), t('Za oglase, družbena omrežja in spletne strani poiščite nekoga, ki se ukvarja s tem.', 'For adverts, social media and websites, find someone who does that for a living.')],
];
?>
<section class="who dark">
  <?= photo('about-bag', null, true) ?>
  <div class="wrap who-in">
    <div class="who-text">
      <h1 class="h1"><?= t('Pokličete človeka, ki je kartico postavil.', 'You call the person who set it up.') ?></h1>
      <p class="lede"><?= t('TapFly vodi ena oseba:', 'TapFly is run by one person:') ?> <?= need('founder', 'ime in priimek', 'full name') ?>, <?= need('founder_town', 'kraj', 'town') ?>. <?= need('founder_note', 'en resničen stavek: zakaj to delo', 'one true sentence: why this work') ?></p>
      <div class="actions"><?= visit_button() ?><?php if ($tel): ?><a href="<?= e($tel) ?>"><?= t('Pokličite', 'Call') ?> <?= e($config['phone']) ?></a><?php else: ?><span><?= t('ali pokličite', 'or call') ?> <?= need('phone', 'telefon', 'phone') ?></span><?php endif ?></div>
    </div>
  </div>
</section>

<section class="band work" aria-labelledby="work">
  <div class="wrap">
    <h2 class="h2" id="work"><?= t('Kako delamo', 'How we work') ?></h2>
    <ul class="steps">
      <?php foreach ($rules as [$h, $p]): ?><li><h3 class="step-name"><?= $h ?></h3><p><?= $p ?></p></li><?php endforeach ?>
    </ul>
  </div>
</section>

<section class="day dark" aria-labelledby="day">
  <img class="day-photo" src="<?= e(asset('img/foto/scan.webp')) ?>" width="2000" height="1112" loading="lazy" alt="<?= t('Nad pultom ena roka drži telefon, druga ga skenira s svojim.', 'Over a counter, one hand holds out a phone while another scans it.') ?>">
  <div class="wrap day-in">
    <h2 class="h1" id="day"><?= t('Dan, ko kartica pride na pult', 'The day the card reaches your counter') ?></h2>
    <ol>
      <?php foreach ($day as [$h, $p]): ?><li><h3 class="h3"><?= $h ?></h3><p><?= $p ?></p></li><?php endforeach ?>
    </ol>
  </div>
</section>

<section class="stays grey" aria-labelledby="stays">
  <div class="wrap stays-in">
    <div class="stays-art"><?= art('stand') ?><?= art('paper-card', ['on' => 0]) ?></div>
    <div class="stays-text">
      <h2 class="h2" id="stays"><?= t('Kaj ostane pri vas, ko odidemo', 'What stays with you when we leave') ?></h2>
      <ul>
        <li><?= t('stojalo z vašim imenom in povezavo', 'a stand with your name and link') ?></li>
        <li><?= t('kartica v barvah vašega salona', 'a card in your salon’s colours') ?></li>
        <li><?= t('ekipa, ki je skeniranje že preizkusila', 'a team that has already tried scanning') ?></li>
        <li><?= t('nekaj papirnatih kartic za starejše telefone', 'a few paper cards for older phones') ?></li>
        <li><?= t('telefonska številka človeka, ki je vse to postavil', 'the phone number of the person who set it all up') ?></li>
      </ul>
      <p class="small muted"><?= t('Na risbi sta stojalo in kartica izmišljenega Salona Vzorec.', 'The drawing shows the stand and card of a made-up salon, Sample Salon.') ?></p>
    </div>
  </div>
</section>

<section class="band blue vow" aria-labelledby="vow">
  <div class="wrap">
    <div class="sheet">
      <h2 class="h1" id="vow"><?= t('To vam damo pisno.', 'We put this in writing.') ?></h2>
      <ul>
        <?php foreach ($promises as $n => [$h, $p]): ?><li><div><h3><?= $h ?></h3><p><?= $p ?></p></div><?= $stamp([-12, 9, -5, 14, -9, 6][$n]) ?></li><?php endforeach ?>
      </ul>
      <div class="sign"><p><?= t('Kraj in datum', 'Place and date') ?></p><p><?= t('Podpis', 'Signature') ?></p></div>
      <p class="small muted"><?= t('Podpisani pogoji so del naročila. Meje posameznih obljub so opisane v', 'Signed terms are part of the order. The limits of each promise are set out in the') ?> <a href="<?= e(url('terms')) ?>"><?= t('osnutku pogojev', 'draft terms') ?></a>.</p>
    </div>
  </div>
</section>

<section class="band" aria-labelledby="no">
  <div class="wrap split wide-l">
    <div>
      <h2 class="h2" id="no"><?= t('Česa ne delamo', 'What we do not do') ?></h2>
      <dl class="no">
        <?php foreach ($no as [$h, $p]): ?><div><dt class="h3"><?= $h ?></dt><dd><?= $p ?></dd></div><?php endforeach ?>
      </dl>
    </div>
    <div class="unfit flow">
      <h2 class="h3"><?= t('Kartica verjetno ni za vas, če', 'The card is probably not for you if') ?></h2>
      <ul>
        <li><?= t('se stranke vračajo manj kot dvakrat na leto,', 'clients come back less than twice a year,') ?></li>
        <li><?= t('šele začenjate in stalnih strank še nimate,', 'you are just starting and have no regulars yet,') ?></li>
        <li><?= t('ekipa strank ob plačilu ne bi vabila k včlanitvi,', 'your team would not invite clients to join when they pay,') ?></li>
        <li><?= t('ste z digitalno kartico, ki jo že imate, zadovoljni.', 'you are happy with the digital card you already have.') ?></li>
      </ul>
      <p><?= t('Morda potrebujete le stojalo s svojo povezavo. Stane', 'You may only need a stand with your own link. It costs') ?> <?= th('39&nbsp;€', '€39') ?>.<br><a href="<?= e(url('stands')) ?>"><?= t('Poglejte stojala', 'See the stands') ?></a></p>
    </div>
  </div>
</section>

<section class="grey firm" aria-labelledby="firm">
  <div class="wrap firm-in">
    <div class="flow">
      <h2 class="h2" id="firm"><?= t('Podatki o podjetju', 'Company details') ?></h2>
      <p><?= t('Vprašajte, kar vas zanima. Pogovor vas k ničemur ne zavezuje.', 'Ask whatever you like. Talking to us commits you to nothing.') ?></p>
      <p><?= visit_button() ?></p>
    </div>
    <dl>
      <div><dt><?= t('Vodi', 'Run by') ?></dt><dd><?= need('founder', 'ime in priimek', 'full name') ?> <mark class="need"><?= t('manjka prava fotografija', 'real photo missing') ?></mark></dd></div>
      <div><dt><?= t('Naziv', 'Name') ?></dt><dd><?= need('company', 'naziv podjetja', 'company name') ?></dd></div>
      <div><dt><?= t('Naslov', 'Address') ?></dt><dd><?= need('address', 'naslov', 'address') ?></dd></div>
      <div><dt><?= t('Davčna številka', 'Tax number') ?></dt><dd><?= need('tax', 'številka', 'number') ?></dd></div>
      <div><dt><?= t('Telefon', 'Phone') ?></dt><dd><?= need('phone', 'telefon', 'phone') ?></dd></div>
      <div><dt><?= t('E-pošta', 'Email') ?></dt><dd><?= need('email', 'e-pošta', 'email') ?></dd></div>
    </dl>
  </div>
</section>
