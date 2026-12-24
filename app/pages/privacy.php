<?php
$law = fn(string $sl, string $en) => '<p><mark class="need">' . t('Za pravnika:', 'For the lawyer:') . ' ' . t($sl, $en) . '</mark></p>';
$h1 = t('Zasebnost in piškotki', 'Privacy and cookies');
$intro = t('Tu piše, katere podatke zbira ta spletna stran, zakaj jih potrebujemo in kaj lahko od nas zahtevate.', 'What this website collects, why we need it and what you can ask of us.');
$row = fn(string $a, string $b) => '<div><dt>' . $a . '</dt><dd>' . $b . '</dd></div>';
$parts = [
'upravljavec' => [t('Kdo je odgovoren', 'Who is responsible'), '<p>' . t('Upravljavec podatkov na tej strani je:', 'The controller of data on this website is:') . '</p><dl class="facts">'
    . $row(t('Podjetje', 'Company'), need('company', 'naziv podjetja', 'company name'))
    . $row(t('Naslov', 'Address'), need('address', 'naslov', 'address'))
    . $row(t('E-pošta', 'Email'), need('email', 'e-pošta', 'email'))
    . $row(t('Telefon', 'Phone'), need('phone', 'telefon', 'phone')) . '</dl>'
    . '<p>' . t('Za podatke na karticah zvestobe je odgovoren naročnik, ki je kartico izdal. O tem piše na strani', 'The business that issued a loyalty card is responsible for the data on it. See') . ' <a href="' . e(url('processing')) . '">' . t('Obdelava podatkov', 'Data processing') . '</a>.</p>'],
'obrazec' => [t('Obrazec za stik', 'Contact form'), th(
    '<p>Ko pošljete obrazec, shranimo:</p><ul><li>ime podjetja in kraj,</li><li>telefon ali e-pošto,</li><li>čas, ki vam ustreza, in kaj vas zanima,</li><li>sporočilo, če ga napišete,</li><li>vašo izbiro glede prejemanja novosti,</li><li>čas oddaje in jezik strani.</li></ul><p>Podatke uporabimo za odgovor in dogovor o obisku ali naročilu. Povpraševanje prejmemo tudi po e-pošti. Če ste vpisali e-poštni naslov, vam pošljemo povezavo za njegovo potrditev. V sporočilo ne pišite podatkov o svojih strankah.</p><p>Zaradi zaščite pred množičnim pošiljanjem shranimo tudi zgoščeno vrednost vašega naslova IP, izračunano s ključem. Samega naslova v zbirko povpraševanj ne zapišemo. Vrednost uporabljamo eno uro za štetje povpraševanj, izbrišemo pa jo, ko po tej uri obdelamo naslednje veljavno povpraševanje.</p><p>Novosti vam pošiljamo samo, če to sami označite. Privolitev lahko kadar koli prekličete.</p>',
    '<p>When you send the form, we store:</p><ul><li>the business name and town,</li><li>a phone number or email,</li><li>the time that suits you and what you are interested in,</li><li>your message, if you write one,</li><li>your choice about receiving news,</li><li>the time you sent it and the page language.</li></ul><p>We use this to reply and arrange a visit or an order. We also receive the request by email. If you entered an email address, we send you a link to confirm it. Please do not include details about your own customers in the message.</p><p>To prevent mass sending, we also store a keyed hash of your IP address. We do not write the address itself to the enquiry database. We use the hash for one hour to count requests, and erase it when we process the next valid request after that hour.</p><p>We send you news only if you tick that box yourself. You can withdraw your consent at any time.</p>')
    . $law('potrditi pravno podlago: ukrepi pred sklenitvijo pogodbe ali zakoniti interes za odgovor, privolitev za novosti.', 'confirm the legal basis: steps before a contract or legitimate interest for the reply, consent for news.')],
'racun' => [t('Račun in prijava', 'Account and sign-in'), th(
    '<p>Račun ni obvezen. Prijavite se z geslom, s povezavo, ki jo pošljemo po e-pošti, ali z Googlom. Shranimo vaš e-poštni naslov, čas prve in zadnje prijave ter, če uporabite Google, ime in Googlovo številko vašega računa. Če izberete geslo, shranimo samo njegovo zgoščeno vrednost. Gesla za Google ne dobimo in do vaše pošte ali stikov ne dostopamo. Račun, pri katerem naslov ni potrjen v sedmih dneh, izbrišemo, ko nekdo ustvari naslednjega. Ko ste prijavljeni, v obrazec za stik vnaprej vpišemo vaš naslov ter ime podjetja in kraj iz zadnjega potrjenega povpraševanja s tega naslova.</p><p>Za povezavo po e-pošti shranimo tudi njeno zgoščeno vrednost, vaš naslov in zgoščeno vrednost naslova IP. Zapis izbrišemo po izteku povezave, ko nekdo zahteva novo. Pri prijavi z geslom zaradi omejitve poskusov shranimo zgoščeni vrednosti e-poštnega naslova in naslova IP. Ob uspešni prijavi ju izbrišemo, sicer ob prvem poskusu po enem dnevu. Za izbris računa nam pišite.</p>',
    '<p>An account is optional. You sign in with a password, a link we email you, or Google. We store your email address, the time of your first and latest sign-in and, if you use Google, your name and Google’s number for your account. If you choose a password, we store only its hash. We never receive your Google password and cannot access your mail or contacts. An account whose address is not confirmed within seven days is deleted when the next account is created. While you are signed in, we fill the contact form with your address and with the business name and town from your latest confirmed request sent from it.</p><p>For an emailed link we also store its hash, your address and a hash of your IP address. We delete the record after the link expires, when the next link is requested. When you sign in with a password, we store a hash of the email address and of your IP address to limit attempts. We delete them when you sign in, or otherwise with the first attempt after one day. Write to us to have your account deleted.</p>')],
'piskotki' => [t('Piškotki', 'Cookies'), th(
    '<p>Uporabljamo en nujen sejni piškotek z imenom <strong>tapfly</strong>. Nastavimo ga na strani za stik in ob prijavi v račun. Obrazca varuje pred zlorabo, omogoči prikaz potrditve in ohrani prijavo. Za delovanje je nujen, zato zanj ne prosimo za privolitev. Izbriše se, ko zaprete brskalnik. Podatke za potrditev do izteka seje začasno hrani tudi strežnik.</p><p>Analitike, oglasnih piškotkov in sledilnikov nimamo. Pisave naložimo z našega strežnika.</p>',
    '<p>We use one necessary session cookie, named <strong>tapfly</strong>. We set it on the contact page and when you sign in. It protects the forms from misuse, lets us show the confirmation and keeps you signed in. The site cannot do this without it, so we do not ask for consent. It is deleted when you close your browser. The server also keeps the confirmation details until the session expires.</p><p>We have no analytics, advertising cookies or trackers. Fonts are loaded from our own server.</p>')],
'ponudniki' => [t('Kdo podatke obdeluje za nas', 'Who processes data for us'), '<dl class="facts">'
    . $row('Render', t('Gostovanje spletne strani. Ob obisku tehnično obdela vaš naslov IP, da vam lahko prikaže stran.', 'Website hosting. When you visit, it processes your IP address to deliver the page.') . ' <mark class="need">' . t('regija še ni potrjena', 'region to be confirmed') . '</mark>')
    . $row('Neon', t('Podatkovna baza, v kateri so shranjena povpraševanja.', 'The database that stores enquiries.') . ' <mark class="need">' . t('regija še ni potrjena', 'region to be confirmed') . '</mark>')
    . $row('Resend', t('Pošiljanje e-pošte: obvestilo nam in povezava za potrditev vam.', 'Sending email: the notice to us and the confirmation link to you.') . ' <mark class="need">' . t('pogodba in regija še nista potrjeni', 'agreement and region to be confirmed') . '</mark>')
    . $row('Google', t('Prijava z Googlom, samo če jo izberete.', 'Google sign-in, only if you choose it.')) . '</dl>'
    . th('<p>Podatkov ne prodajamo.</p>', '<p>We do not sell data.</p>')
    . $law('preveriti pogodbi o obdelavi, regijo in podlago za morebiten prenos v ZDA.', 'check both processing agreements, the region and the basis for any transfer to the US.')],
'hramba' => [t('Kako dolgo jih hranimo', 'How long we keep it'), '<p>' . t('Povpraševanje hranimo toliko časa, kot je potrebno za odgovor in dogovor. Če postanete naša stranka, za račune veljajo zakonski roki.', 'We keep an enquiry for as long as we need to reply and make arrangements. If you become a customer, statutory periods apply to invoices.') . '</p><p>' . t('Rok hrambe povpraševanj:', 'Retention period for enquiries:') . ' ' . need('inquiry_retention', 'še ni določen', 'not decided yet') . '.<br>' . t('Rok hrambe dnevnikov strežnika:', 'Retention period for server logs:') . ' <mark class="need">' . t('še ni določen', 'not decided yet') . '</mark>.</p>'],
'pravice' => [t('Vaše pravice', 'Your rights'), th(
    '<p>Od nas lahko zahtevate:</p><ul><li>vpogled v svoje podatke in njihovo kopijo,</li><li>popravek ali izbris,</li><li>omejitev obdelave,</li><li>prenos podatkov, kadar to omogoča zakon.</li></ul><p>Obdelavi lahko ugovarjate in prekličete privolitev. Preklic ne vpliva na obdelavo pred njim.</p>',
    '<p>You can ask us:</p><ul><li>for access to your data and a copy of it,</li><li>to correct or delete it,</li><li>to restrict its processing,</li><li>to transfer it, where the law provides for this.</li></ul><p>You can object to processing and withdraw consent. Withdrawal does not affect processing that took place before it.</p>')
    . '<p>' . t('Zahtevo pošljite na', 'Send your request to') . ' ' . need('email', 'e-pošta', 'email') . '. ' . t('Odgovorimo najpozneje v enem mesecu, razen če zakon dovoljuje podaljšanje.', 'We reply within one month, unless the law allows an extension.') . '</p>'],
'pritozba' => [t('Pritožba', 'Complaints'), th(
    '<p>Če menite, da s podatki ne ravnamo pravilno, se lahko pritožite Informacijskemu pooblaščencu Republike Slovenije: <a href="https://www.ip-rs.si/">ip-rs.si</a>.</p>',
    '<p>If you think we are handling your data incorrectly, you can complain to the Slovenian Information Commissioner: <a href="https://www.ip-rs.si/">ip-rs.si</a>.</p>')],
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
