<?php
$law = fn(string $sl, string $en) => '<p><mark class="need">' . t('Za pravnika:', 'For the lawyer:') . ' ' . t($sl, $en) . '</mark></p>';
$h1 = t('Pogoji', 'Terms');
$intro = t('Kaj dobite, koliko stane, kako odpoveste in kaj ostane vaše.', 'What you get, what it costs, how you cancel and what stays yours.');
$firm = need('company', 'naziv podjetja', 'company name') . ', ' . need('address', 'naslov', 'address') . ', ' . t('davčna številka', 'tax number') . ' ' . need('tax', 'številka', 'number');
$parts = [
'pogodba' => [t('Za koga veljajo', 'Who these terms are for'), th(
    '<p>Storitev izvaja ' . $firm . ' (v&nbsp;nadaljevanju TapFly).</p><p>Prodajamo samo podjetjem in samostojnim podjetnikom, ki naročajo za svojo dejavnost. Ob naročilu zato potrebujemo naziv in davčno številko. Potrošnikom ne prodajamo.</p>',
    '<p>The service is provided by ' . $firm . ' (TapFly below).</p><p>We sell only to companies and sole traders ordering for their business. We therefore ask for a business name and tax number with each order. We do not sell to consumers.</p>')],
'dobava' => [t('Kaj dobite', 'What you get'), th(
    '<p>Paket kartice zvestobe obsega:</p><ul><li>stojalo za pult z NFC in QR kodo,</li><li>kartico v vaših barvah za Apple in Google Denarnico,</li><li>skeniranje obiskov s telefonom in uvajanje ekipe,</li><li>mesečno poročilo,</li><li>pomoč po telefonu.</li></ul><p>Stojalo lahko naročite tudi samostojno. Izdelek naredimo, ko potrdite osnutek. Rok dobave se dogovorimo ob naročilu.</p>',
    '<p>The loyalty card package includes:</p><ul><li>a counter stand with NFC and a QR code,</li><li>a card in your colours for Apple and Google Wallet,</li><li>visit scanning by phone and training for your team,</li><li>a monthly report,</li><li>support by phone.</li></ul><p>You can also order a stand on its own. We produce it once you approve the proof. The delivery date is agreed when you order.</p>')],
'cene' => [t('Cene in plačilo', 'Prices and payment'), th(
    '<p>Postavitev stane 129&nbsp;€. Naročnina je 35&nbsp;€ na mesec ali 350&nbsp;€ na leto. Dodatna lokacija stane 20&nbsp;€ na mesec. Samostojno stojalo stane 39&nbsp;€.</p><p>Vse cene so na strani <a href="' . e(url('pricing')) . '">Cenik</a>. So končne, dokler TapFly ni zavezanec za DDV. Po vpisu v register se jim prišteje DDV.</p><p>Postavitev plačate ob naročilu. O spremembi cene vas obvestimo pisno, preden začne veljati.</p>',
    '<p>Setup costs €129. The subscription is €35 a month or €350 a year. An extra location costs €20 a month. A stand on its own costs €39.</p><p>All prices are on the <a href="' . e(url('pricing')) . '">Pricing</a> page. They are final while TapFly is not registered for VAT. After registration, VAT is added.</p><p>You pay for setup when you order. We tell you about a price change in writing before it takes effect.</p>')
    . $law('določiti plačilni rok, posledice zamude in rok za obvestilo o spremembi cene.', 'set the payment term, the consequences of late payment and the notice period for price changes.')],
'odpoved' => [t('Odpoved in podaljšanje', 'Cancellation and renewal'), th(
    '<p>Mesečno naročnino lahko odpoveste vsak mesec, z učinkom za naslednji mesec. Pošljite nam pisno sporočilo, razloga ni treba navesti.</p><p>Pred podaljšanjem letne naročnine vas pisno opozorimo vsaj 30 dni prej.</p><p>Po odpovedi kartice ne beležijo več obiskov, vi pa dobite izvoz podatkov.</p>',
    '<p>You can cancel a monthly subscription in any month, with effect from the next month. Send us a written message; you do not need to give a reason.</p><p>We remind you in writing at least 30 days before a yearly subscription renews.</p><p>After cancellation, cards stop recording visits and you receive an export of your data.</p>')
    . $law('določiti način odpovedi letne naročnine med letom in morebitno vračilo.', 'set how a yearly subscription can be cancelled mid-year and whether anything is refunded.')],
'lastnistvo' => [t('Stojalo in kartice so vaši', 'The stand and cards are yours'), th(
    '<p>Ko je izdelek plačan, je vaš. Ob odpovedi ga ne vračate.</p><p>NFC čip je po vpisu zaklenjen, da ga nihče ne more prepisati. Cilj povezave zato zamenjamo mi, čipa pa ne prepisujemo.</p>',
    '<p>Once paid for, the product is yours. You do not return it when you cancel.</p><p>The NFC chip is locked after we write to it, so nobody can overwrite it. We change where the link leads on our side and leave the chip as it is.</p>')],
'povezava' => [t('Povezava po odpovedi', 'The link after cancellation'), th(
    '<p>Povezava na kupljenem stojalu deluje naprej brez naročnine. Enkrat na leto vam brezplačno zamenjamo njen cilj. Z naročnino je zamenjav lahko več.</p><p>Obljuba velja za našo preusmeritev. Ne moremo zagotoviti, da bo delovala stran, na katero povezava vodi, na primer vaša spletna stran ali stran za naročanje. Tudi kratke prekinitve zaradi vzdrževanja ali izpada so mogoče.</p>',
    '<p>The link on a stand you bought keeps working without a subscription. Once a year we change where it leads, free of charge. With a subscription you can have more changes.</p><p>The promise covers our redirect. We cannot guarantee the page it leads to, such as your website or booking page. Short interruptions for maintenance or outages are also possible.</p>')
    . $law('določiti, kaj se s povezavami zgodi, če TapFly preneha poslovati, in kdaj smemo ustaviti zlorabljeno povezavo.', 'set what happens to links if TapFly closes, and when we may stop a misused link.')],
'narocnik' => [t('Kaj uredi naročnik', 'What the business does'), th(
    '<ul><li>Določi nagrado in njene pogoje ter jo stranki tudi da.</li><li>Pošlje pravilne podatke, logotip in povezave, za katere ima pravico uporabe.</li><li>Pred izdelavo pregleda in potrdi osnutek.</li><li>Ob obisku skenira kartico in poskrbi, da skenirajo samo pooblaščeni v ekipi.</li><li>Stranke obvesti, kako uporablja njihove podatke.</li></ul>',
    '<ul><li>Sets the reward and its conditions, and honours it.</li><li>Sends correct details, a logo and links it has the right to use.</li><li>Checks and approves the proof before production.</li><li>Scans the card at each visit and makes sure only authorised team members scan.</li><li>Tells customers how it uses their data.</li></ul>')],
'ocene' => [t('Pravila za ocene', 'Rules for reviews'), th(
    '<p>Povezava za oceno je ločena od kartice zvestobe. Vse stranke morajo videti enako povabilo.</p><p>Za oceno ne smete ponuditi žiga, popusta ali druge koristi. K ocenjevanju tudi ne smete vabiti samo zadovoljnih strank. Takšne nastavitve ne pripravimo.</p>',
    '<p>The review link is separate from the loyalty card. Every customer must see the same invitation.</p><p>You may not offer a stamp, discount or other benefit for a review, or invite only satisfied customers to leave one. We do not set up anything of that kind.</p>')],
'denarnici' => [t('Apple in Google', 'Apple and Google'), th(
    '<p>Kartica deluje v aplikacijah Apple Wallet in Google Denarnica. Njuna pravila, videz in obvestila določata Apple in Google in jih lahko spremenita. TapFly z njima ni povezan.</p><p>Če telefon kartice ne podpira, za to stranko uporabite papirnato. Če sprememba pri Applu ali Googlu vpliva na vašo kartico, vas obvestimo.</p>',
    '<p>The card works in Apple Wallet and Google Wallet. Apple and Google set the rules, appearance and notifications, and may change them. TapFly is not affiliated with either.</p><p>If a phone does not support the card, use a paper one for that customer. If a change at Apple or Google affects your card, we tell you.</p>')
    . $law('določiti pravice strank, če Apple ali Google storitev trajno onemogoči.', 'set each side’s rights if Apple or Google permanently blocks the service.')],
'podatki' => [t('Podatki in izvoz', 'Data and export'), th(
    '<p>Za podatke strank na karticah je odgovoren naročnik, TapFly pa jih obdeluje po njegovih navodilih. Podrobnosti so na strani <a href="' . e(url('processing')) . '">Obdelava podatkov</a>.</p><p>Ob odpovedi vam izročimo izvoz kartic in obiskov. Že izdanih kartic v telefonih morda ne bo mogoče prenesti k drugemu ponudniku.</p>',
    '<p>The business is responsible for customer data on the cards. TapFly processes it on its instructions. See <a href="' . e(url('processing')) . '">Data processing</a> for details.</p><p>When you cancel, we hand over an export of cards and visits. It may not be possible to move cards already saved on phones to another provider.</p>')],
'odgovornost' => [t('Napake in odgovornost', 'Faults and liability'), th(
    '<p>Če stojalo, kartica ali povezava ne deluje, nam to sporočite. Ne obljubljamo večjega števila obiskov, strank ali ocen.</p>',
    '<p>If a stand, card or link does not work, tell us. We do not promise more visits, customers or reviews.</p>')
    . $law('določiti odpravo napak na izdelkih, omejitev odgovornosti in višjo silo.', 'set the remedy for faulty products, the limit of liability and force majeure.')],
'pravo' => [t('Pravo in spori', 'Law and disputes'), $law('potrditi uporabo slovenskega prava, pristojno sodišče in postopek za spremembo pogojev.', 'confirm that Slovenian law applies, the competent court and how these terms can be changed.')],
'vprasanja' => [t('Vprašanja', 'Questions'), '<p>' . t('Pišite nam na', 'Write to') . ' ' . need('email', 'e-pošta', 'email') . ' ' . t('ali uporabite', 'or use the') . ' <a href="' . e(url('contact')) . '">' . t('stran za stik', 'contact page') . '</a>.</p>'],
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
