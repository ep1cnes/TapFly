<?php
$law = fn(string $sl, string $en) => '<p><mark class="need">' . t('Za pravnika:', 'For the lawyer:') . ' ' . t($sl, $en) . '</mark></p>';
$h1 = t('Obdelava podatkov', 'Data processing');
$intro = t('Kako TapFly ravna s podatki strank, ki uporabljajo kartico zvestobe vašega naročnika.', 'How TapFly handles the data of customers who use your business’s loyalty card.');
$row = fn(string $a, string $b) => '<div><dt>' . $a . '</dt><dd>' . $b . '</dd></div>';
$parts = [
'vlogi' => [t('Kdo je kdo', 'Who is who'), th(
    '<p>Naročnik odloča, zakaj in kako uporablja podatke svojih strank, zato je upravljavec. TapFly jih obdeluje v njegovem imenu, zato je obdelovalec.</p><p>To besedilo je osnova za pogodbo o obdelavi podatkov, ki jo skleneta naročnik in ',
    '<p>The business decides why and how its customers’ data is used, so it is the controller. TapFly processes that data on its behalf, so it is the processor.</p><p>This text is the basis for a data processing agreement between the business and ') . need('company', 'naziv podjetja', 'company name') . '.</p>'],
'navodila' => [t('Navodila naročnika', 'The business’s instructions'), th(
    '<p>Podatke obdelujemo samo po dokumentiranih navodilih naročnika: za izdajo kartice, beleženje obiskov, prikaz nagrade, pripravo poročila in pomoč.</p><p>Podatkov različnih naročnikov ne združujemo. Ne prodajamo jih in jih ne uporabljamo za lastno oglaševanje. Če menimo, da navodilo krši predpise, naročnik na to opozorimo.</p>',
    '<p>We process data only on the business’s documented instructions: to issue the card, record visits, show the reward, prepare the report and give support.</p><p>We do not combine data from different businesses. We do not sell it or use it for our own advertising. If we believe an instruction breaks the law, we tell the business.</p>')],
'podatki' => [t('Kateri podatki', 'Which data'), '<dl class="facts">'
    . $row(t('Privzeto', 'By default'), t('Naključna številka kartice in njeni obiski.', 'A random card number and its visits.'))
    . $row(t('Ni potrebno', 'Not needed'), t('Ime, telefonska številka in e-pošta stranke.', 'The customer’s name, phone number and email.'))
    . $row(t('Ne sodi na kartico', 'Does not belong on the card'), t('Podatki o zdravju, alergijah, negah ali plačilih.', 'Data about health, allergies, treatments or payments.')) . '</dl>'
    . th('<p>Tudi naključna številka je lahko osebni podatek, zato jo tako tudi varujemo. Če bi naročnik želel zbirati kontaktne podatke, se o tem dogovorimo posebej, stranke pa mora obvestiti pred zbiranjem.</p>',
        '<p>A random number can still be personal data, and we protect it as such. If the business wants to collect contact details, we agree on that separately, and it must inform customers first.</p>')],
'narocnik' => [t('Kaj uredi naročnik', 'What the business does'), th(
    '<p>Naročnik poskrbi za pravno podlago, strankam pove, kako uporablja podatke, in odgovarja na njihove zahteve. Dostop do skeniranja da samo ljudem, ki ga potrebujejo.</p>',
    '<p>The business makes sure it has a legal basis, tells customers how it uses their data and answers their requests. It gives scanning access only to people who need it.</p>')],
'podobdelovalci' => [t('Podobdelovalci', 'Sub-processors'), '<dl class="facts">'
    . $row(t('Gostovanje', 'Hosting'), 'Render <mark class="need">' . t('potrditi uporabo in regijo', 'confirm use and region') . '</mark>')
    . $row(t('Podatkovna baza', 'Database'), 'Neon <mark class="need">' . t('potrditi uporabo in regijo', 'confirm use and region') . '</mark>')
    . $row(t('Izdaja kartic', 'Card issuing'), '<mark class="need">' . t('potrditi ponudnika', 'confirm the provider') . '</mark>') . '</dl>'
    . '<p>' . t('Stranka kartico sama shrani v Apple ali Google Denarnico, kjer veljajo tudi pogoji družbe Apple ali Google. O novem podobdelovalcu naročnik obvestimo vnaprej, da lahko ugovarja.', 'Customers save the card to Apple or Google Wallet themselves, where Apple’s or Google’s terms also apply. We tell the business about a new sub-processor in advance, so it can object.') . '</p>'
    . $law('preveriti vlogo družb Apple in Google, prenose zunaj EU in rok za ugovor.', 'check the role of Apple and Google, transfers outside the EU and the objection period.')],
'varnost' => [t('Varnost', 'Security'), th(
    '<p>Zbiramo čim manj podatkov. Prenos je šifriran, dostop imajo samo ljudje, ki ga potrebujejo za delo, in zavezani so k zaupnosti.</p>',
    '<p>We collect as little as possible. Data is encrypted in transit, and only people who need it for their work have access. They are bound to confidentiality.</p>')
    . '<p><mark class="need">' . t('Pred objavo potrditi: ukrepi pri izbranem ponudniku kartic in varnostne kopije', 'Confirm before publication: measures at the chosen card provider, and backups') . '</mark></p>'],
'krsitev' => [t('Če pride do kršitve', 'If there is a breach'), th(
    '<p>Naročnik obvestimo brez nepotrebnega odlašanja, ko izvemo za kršitev varnosti njegovih podatkov. Sporočimo, kaj se je zgodilo, katere podatke zadeva in kaj smo ukrenili.</p><p>Naročnik presodi, ali mora obvestiti Informacijskega pooblaščenca. Kadar je obvestilo potrebno, ima za to praviloma 72 ur, potem ko izve za kršitev.</p>',
    '<p>We notify the business without undue delay once we learn of a breach affecting its data. We say what happened, which data is affected and what we have done.</p><p>The business decides whether it must notify the Information Commissioner. Where notice is required, it generally has 72 hours after learning of the breach.</p>')
    . $law('potrditi predlagani rok 24 ur za obvestilo naročniku.', 'confirm the proposed 24-hour deadline for notifying the business.')],
'pomoc' => [t('Pomoč in preverjanje', 'Assistance and checks'), th(
    '<p>Naročniku pomagamo, ko stranka zahteva vpogled, popravek ali izbris. Stranka naj pokaže svojo kartico, saj je brez njene številke morda ne moremo najti.</p><p>Na zahtevo damo informacije, s katerimi naročnik preveri, ali spoštujemo dogovor.</p>',
    '<p>We help the business when a customer asks for access, correction or deletion. The customer should show their card, because we may not be able to find it without its number.</p><p>On request, we provide the information the business needs to check that we keep to the agreement.</p>')],
'konec' => [t('Izvoz in izbris', 'Export and deletion'), th(
    '<p>Ob koncu naročnine naročnik dobi izvoz kartic in obiskov. Nato podatke izbrišemo, razen če jih moramo hraniti po zakonu.</p>',
    '<p>When the subscription ends, the business receives an export of cards and visits. We then delete the data, unless the law requires us to keep it.</p>')
    . $law('potrditi rok izbrisa po odpovedi ter predlagana roka 24 mesecev za neaktivne kartice in 90 dni za dnevnike odprtih povezav.', 'confirm the deletion period after cancellation, and the proposed periods of 24 months for inactive cards and 90 days for link logs.')],
'vprasanja' => [t('Vprašanja', 'Questions'), '<p>' . t('Pišite nam na', 'Write to') . ' ' . need('email', 'e-pošta', 'email') . ' ' . t('ali uporabite', 'or use the') . ' <a href="' . e(url('contact')) . '">' . t('stran za stik', 'contact page') . '</a>. ' . t('Podatke, ki jih zbira ta spletna stran, opisuje', 'Data collected by this website is described under') . ' <a href="' . e(url('privacy')) . '">' . t('Zasebnost in piškotki', 'Privacy and cookies') . '</a>.</p>'],
];
?>
<article class="legal"><div class="wrap">
  <header class="legal-top">
    <h1 class="h1"><?= $h1 ?></h1>
    <p class="draft"><?= t('Osnutek. Pred objavo ga mora pregledati pravnik.', 'Draft. A lawyer must review it before publication.') ?></p>
    <p class="lede"><?= $intro ?></p>
    <p class="small muted"><?= t('Različica osnutka: 24. 12. 2026', 'Draft version: 24 December 2026') ?></p>
  </header>
  <div class="legal-in">
    <nav class="toc" aria-labelledby="toc"><h2 id="toc"><?= t('Vsebina', 'Contents') ?></h2><ul>
      <?php foreach ($parts as $id => [$h]): ?><li><a href="#<?= $id ?>"><?= $h ?></a></li><?php endforeach ?>
    </ul></nav>
    <div class="legal-body">
      <?php foreach ($parts as $id => [$h, $html]): ?><section id="<?= $id ?>"><h2 class="h3"><?= $h ?></h2><?= $html ?></section><?php endforeach ?>
    </div>
  </div>
</div></article>
