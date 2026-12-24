<?php
$order = fn(string $item): string => e(url('contact') . '?izdelek=' . $item);
// key => [name, what opens, first line on the stand, second line on the stand]
$uses = [
    'booking' => [t('Stran za naročanje', 'Booking page'), t('Stranka izbere naslednji termin, še preden odide.', 'The client picks the next appointment before leaving.'), t('Naročite se', 'Book your'), t('na naslednji obisk', 'next visit')],
    'prices' => [t('Cenik', 'Price list'), t('Cene popravite na svoji strani, stojala ni treba tiskati znova.', 'Change prices on your own page. The stand needs no reprint.'), t('Cenik', 'Price list'), t('naših storitev', 'for our services')],
    'loyalty' => [t('Kartica zvestobe', 'Loyalty card'), t('Stranka kartico shrani v telefon. Za to potrebujete naš paket s kartico zvestobe.', 'The client saves the card in their phone. This needs our loyalty package.'), t('Kartica zvestobe', 'Loyalty card'), t('v vašem telefonu', 'in your phone')],
    'review' => [t('Stran za Googlove ocene', 'Google review page'), t('Vse stranke vidijo enako povabilo. Google nagrajevanje ocen prepoveduje.', 'Every client sees the same invitation. Google forbids rewards for reviews.'), t('Napišite nam', 'Tell us'), t('svoje mnenje', 'what you think')],
    'instagram' => [t('Profil na Instagramu', 'Instagram profile'), t('Stranka si ogleda vaše delo in vam lahko začne slediti.', 'The client sees your work and can start following you.'), t('Oglejte si', 'See our work'), t('naše delo', 'on Instagram')],
    'wifi' => [t('Podatki za Wi-Fi', 'Wi-Fi details'), t('Odpre se stran z imenom omrežja in geslom za goste.', 'A page opens with the network name and the guest password.'), t('Wi-Fi', 'Wi-Fi'), t('za goste', 'for guests')],
];
$eur = fn(int $n): string => t($n . ' €', '€' . $n);
// Stands of the closing scene: [class, line 1, line 2]
$plates = [['pl-ink', $uses['prices'][2], $uses['prices'][3]], ['pl-paper', $uses['booking'][2], $uses['booking'][3]], ['pl-blue', $uses['instagram'][2], $uses['instagram'][3]]];
?>
<section class="counter-hero dark">
  <?= photo('counter', 'counter-m', true) ?>
  <div class="wrap ch-in">
    <div class="ch-text">
      <h1 class="h1"><?= t('Stojalo za pult, ki ostane vaše.', 'A counter stand that stays yours.') ?></h1>
      <p class="lede"><?= t('Stranka približa telefon ali skenira kodo in odpre stran, ki ste jo izbrali. Povezava deluje tudi brez naročnine.', 'Clients tap or scan it and the page you chose opens. The link works without a subscription.') ?></p>
      <div class="actions"><a class="btn" href="<?= $order('stojalo') ?>"><?= t('Naročite stojalo', 'Order a stand') ?></a><a href="#odpre"><?= t('Kaj lahko odpre', 'What it can open') ?></a></div>
    </div>
    <div class="ch-stand"><?= art('stand') ?></div>
  </div>
</section>

<section class="pick blue">
  <div class="wrap pick-in">
    <div class="pick-stand">
      <h2 class="pick-price"><?= $eur(39) ?> <span class="h3"><?= t('enkrat, brez naročnine', 'once, no subscription') ?></span></h2>
      <p class="lede"><?= t('Za salon, ki želi, da stranke odprejo eno stran: naročanje, cenik ali kartico zvestobe. Ime, barve in besedilo so vaši.', 'For a salon that wants clients to open one page: booking, prices or a loyalty card. The name, colours and text are yours.') ?></p>
    </div>
  </div>
</section>

<section class="band uses" id="odpre">
  <div class="wrap uses-in">
    <fieldset>
      <legend><h2 class="h2"><?= t('Kaj naj stojalo odpre?', 'What should the stand open?') ?></h2></legend>
      <p class="uses-lead"><?= t('Eno stojalo odpre eno stran, ki jo določite vi. Enkrat na leto jo brezplačno zamenjamo z drugo.', 'One stand opens one page, and you decide which. Once a year we switch it to another page for free.') ?></p>
      <div class="uses-list">
        <?php foreach ($uses as $k => $u): ?>
        <label><input type="radio" name="use" value="<?= $k ?>" aria-describedby="use-<?= $k ?>"<?= $k === 'booking' ? ' checked' : '' ?>><span><?= $u[0] ?></span></label>
        <?php endforeach ?>
      </div>
      <div class="uses-notes">
        <?php foreach ($uses as $k => $u): ?><p id="use-<?= $k ?>" data-use="<?= $k ?>"><?= $u[1] ?></p><?php endforeach ?>
      </div>
    </fieldset>
    <figure>
      <svg class="stand uses-art" viewBox="0 0 640 570" aria-hidden="true">
        <g transform="translate(0 40)">
          <ellipse class="st-shadow" cx="216" cy="492" rx="196" ry="16"/>
          <path class="st-edge" d="M60 12h304a10 10 0 0 1 10 10v428H60z"/>
          <rect class="st-plate" x="46" y="12" width="318" height="438" rx="10"/>
          <text class="st-name" x="205" y="72" text-anchor="middle"><?= t('Salon Vzorec', 'Sample Salon') ?></text>
          <?php foreach ($uses as $k => $u): ?>
          <g data-use="<?= $k ?>"><text class="us-line" x="205" y="120" text-anchor="middle"><?= $u[2] ?></text><text class="us-line" x="205" y="152" text-anchor="middle"><?= $u[3] ?></text></g>
          <?php endforeach ?>
          <use href="#qr" x="115" y="184" width="180" height="180" color="#14171C"/>
          <text class="st-help" x="205" y="398" text-anchor="middle"><?= t('Približajte telefon', 'Hold your phone here') ?></text>
          <text class="st-help" x="205" y="421" text-anchor="middle"><?= t('ali skenirajte kodo', 'or scan the code') ?></text>
          <path class="st-base-top" d="M22 442h376l14 16H8z"/>
          <rect class="st-base" x="8" y="458" width="404" height="32" rx="3"/>
        </g>
        <g class="us-phone" transform="translate(386 20) rotate(4 120 240)">
          <rect class="ph-body" width="238" height="480" rx="36"/>
          <rect x="9" y="9" width="220" height="462" rx="28" fill="#D5D8DA"/>
          <rect class="ph-body" x="86" y="19" width="66" height="17" rx="8.5"/>
          <text class="us-small" x="119" y="448" text-anchor="middle"><?= t('Vzorec', 'Sample') ?></text>
          <g data-use="booking">
            <text class="us-title" x="28" y="86"><?= t('Izberite uro', 'Pick a time') ?></text>
            <?php foreach (['9.00', '10.30', '13.00', '15.30'] as $i => $h): $y = 112 + $i * 62; ?>
            <rect x="28" y="<?= $y ?>" width="182" height="48" rx="3" class="<?= $i === 2 ? 'us-fill' : 'us-box' ?>"/><text class="us-text<?= $i === 2 ? ' us-inv' : '' ?>" x="44" y="<?= $y + 32 ?>"><?= $h ?></text>
            <?php endforeach ?>
          </g>
          <g data-use="prices">
            <text class="us-title" x="28" y="86"><?= t('Cenik', 'Prices') ?></text>
            <?php foreach ([t('Striženje', 'Haircut'), t('Barvanje', 'Colour'), t('Nega las', 'Treatment'), t('Brada', 'Beard'), t('Pričeska', 'Styling')] as $i => $s): $y = 134 + $i * 52; ?>
            <text class="us-text" x="28" y="<?= $y ?>"><?= $s ?></text><text class="us-text" x="210" y="<?= $y ?>" text-anchor="end"><?= t('00 €', '€00') ?></text><path class="us-rule" d="M28 <?= $y + 17 ?>h182"/>
            <?php endforeach ?>
          </g>
          <g data-use="loyalty">
            <rect x="21" y="62" width="196" height="350" rx="12" fill="var(--pass)"/>
            <text class="us-title us-inv" x="38" y="102"><?= t('Salon Vzorec', 'Sample Salon') ?></text>
            <text class="us-small us-inv" x="38" y="130"><?= t('1 od 8 obiskov', '1 of 8 visits') ?></text>
            <?php for ($i = 0; $i < 8; $i++): ?><circle cx="<?= 54 + ($i % 4) * 43 ?>" cy="<?= 172 + intdiv($i, 4) * 44 ?>" r="16" stroke="#fff" stroke-width="1.5" fill="<?= $i ? 'none' : '#fff' ?>"/><?php endfor ?>
            <rect x="59" y="262" width="120" height="120" rx="5" fill="#fff"/><use href="#qr" x="69" y="272" width="100" height="100" color="#14171C"/>
          </g>
          <g data-use="review">
            <text class="us-title" x="28" y="86"><?= t('Vaša ocena', 'Your review') ?></text>
            <?php for ($i = 0; $i < 5; $i++): ?><path class="us-star" transform="translate(<?= 44 + $i * 37 ?> 126)" d="M0-15l4.4 9.6 10.4 1.1-7.8 7 2.2 10.3L0 7.8-9.2 13l2.2-10.3-7.8-7 10.4-1.1z"/><?php endfor ?>
            <rect class="us-box" x="28" y="164" width="182" height="150" rx="3"/><text class="us-small" x="42" y="194"><?= t('Kako je bilo?', 'How was it?') ?></text>
            <rect class="us-fill" x="28" y="330" width="182" height="48" rx="3"/><text class="us-text us-inv" x="119" y="361" text-anchor="middle"><?= t('Objavi', 'Post') ?></text>
          </g>
          <g data-use="instagram">
            <circle cx="52" cy="90" r="24" class="us-tint"/><text class="us-text" x="88" y="97">salonvzorec</text>
            <?php for ($i = 0; $i < 12; $i++): ?><rect class="<?= in_array($i, [1, 5, 6, 11], true) ? 'us-fill' : 'us-tint' ?>" x="<?= 21 + ($i % 3) * 66 ?>" y="<?= 136 + intdiv($i, 3) * 66 ?>" width="64" height="64"/><?php endfor ?>
          </g>
          <g data-use="wifi">
            <text class="us-title" x="28" y="86"><?= t('Wi-Fi za goste', 'Guest Wi-Fi') ?></text>
            <text class="us-small" x="28" y="136"><?= t('Omrežje', 'Network') ?></text><text class="us-text" x="28" y="164"><?= t('Vzorec gostje', 'Sample guests') ?></text><path class="us-rule" d="M28 184h182"/>
            <text class="us-small" x="28" y="218"><?= t('Geslo', 'Password') ?></text><text class="us-text" x="28" y="246"><?= t('vzorec-gesla', 'sample-word') ?></text><path class="us-rule" d="M28 266h182"/>
          </g>
        </g>
      </svg>
      <figcaption class="small muted"><?= t('Vzorec z izmišljenim salonom. Natisnjeno besedilo uskladimo z vami.', 'Sample with a made-up salon. We agree the printed text with you.') ?></figcaption>
    </figure>
  </div>
</section>

<section class="ways grey">
  <div class="wrap"><h2 class="h2"><?= t('Stranka približa telefon ali skenira kodo.', 'Clients hold their phone close or scan the code.') ?></h2></div>
  <div class="ways-scene" aria-hidden="true">
    <div class="wrap ways-in">
      <div class="way way-tap"><?= art('stand', ['decor' => true]) ?>
        <svg class="way-phone" viewBox="0 0 240 490"><rect class="ph-body" width="240" height="490" rx="38"/><rect x="7" y="7" width="226" height="476" rx="31" fill="#2A3140"/><rect x="22" y="22" width="92" height="98" rx="24" fill="#1B202B"/><g fill="#0D0F13" stroke="#59616F" stroke-width="3"><circle cx="48" cy="50" r="15"/><circle cx="48" cy="92" r="15"/><circle cx="88" cy="71" r="15"/></g></svg>
      </div>
      <div class="way way-scan"><?= art('stand', ['decor' => true]) ?>
        <svg class="way-phone" viewBox="0 0 240 490"><rect class="ph-body" width="240" height="490" rx="38"/><rect x="9" y="9" width="222" height="472" rx="30" fill="#3A414B"/><rect class="ph-body" x="87" y="20" width="66" height="18" rx="9"/><rect x="42" y="136" width="156" height="156" rx="5" fill="#F0EFEB"/><use href="#qr" x="54" y="148" width="132" height="132" color="#14171C"/><path class="way-frame" d="M26 154v-34h34M180 120h34v34M214 274v34h-34M60 308H26v-34"/><circle cx="120" cy="414" r="29" fill="none" stroke="#fff" stroke-width="5"/><circle cx="120" cy="414" r="20" fill="#fff"/></svg>
      </div>
    </div>
  </div>
  <div class="wrap ways-text">
    <p><strong><?= t('Z dotikom.', 'With a tap.') ?></strong> <?= t('iPhone se stojala dotakne z zgornjim robom, telefon Android navadno s sredino hrbta. NFC mora biti vklopljen.', 'An iPhone touches the stand with its top edge, an Android phone usually with the middle of its back. NFC has to be switched on.') ?></p>
    <p><strong><?= t('S fotoaparatom.', 'With the camera.') ?></strong> <?= t('Telefoni brez NFC skenirajo kodo QR. Posebne aplikacije ne potrebujejo.', 'Phones without NFC scan the QR code. They need no special app.') ?></p>
    <p class="muted"><?= t('V obeh primerih mora biti telefon povezan z internetom.', 'Either way, the phone needs an internet connection.') ?></p>
  </div>
</section>

<section class="where">
  <div class="where-till dark">
    <?= photo('stands-counter') ?>
    <div class="wrap">
      <div class="where-text">
        <h2 class="h2"><?= t('Postavite ga tja, kjer stranka počaka.', 'Put it where clients pause.') ?></h2>
        <h3 class="h3"><?= t('Ob blagajni', 'At the till') ?></h3>
        <p><?= t('Med plačilom ima stranka telefon pogosto že v roki. Tu ponudite naslednji termin ali kartico zvestobe.', 'Clients often have their phone out while paying. Offer the next appointment or the loyalty card here.') ?></p>
      </div>
    </div>
  </div>
  <div class="wrap where-in">
    <figure class="where-mirror">
      <img src="<?= e(asset('img/foto/stands-mirror.webp')) ?>" width="1000" height="1324" loading="lazy" alt="<?= t('Prazna plošča v lesenem podstavku na polici pod ogledalom', 'A blank panel in a wooden base on the shelf below a mirror') ?>">
      <figcaption><h3 class="h3"><?= t('Pod ogledalom', 'Below the mirror') ?></h3><p><?= t('Tu stranka sedi najdlje. Pokažite cenik ali svoje delo na Instagramu.', 'This is where clients sit longest. Show your price list or your work on Instagram.') ?></p></figcaption>
    </figure>
    <figure class="where-wait">
      <img src="<?= e(asset('img/foto/stands-waiting.webp')) ?>" width="1600" height="888" loading="lazy" alt="<?= t('Prazna plošča v lesenem podstavku na mizici ob naslanjaču', 'A blank panel in a wooden base on a small table beside an armchair') ?>">
      <figcaption><h3 class="h3"><?= t('V čakalnici', 'In the waiting area') ?></h3><p><?= th('Gesla za <span class="nb">Wi-Fi</span> vam ne bo treba več narekovati.', 'You no longer have to spell out the <span class="nb">Wi-Fi</span> password.') ?></p></figcaption>
      <p class="small muted where-note"><?= t('Prazne plošče na fotografijah kažejo samo mesto v salonu, ne našega izdelka. Vsako stojalo odpre svojo stran in stane 39 €.', 'The blank panels in the photos only show the spot in the salon, not our product. Each stand opens its own page and costs €39.') ?></p>
    </figure>
  </div>
</section>

<section class="band compare">
  <div class="wrap compare-in">
    <div class="compare-text flow">
      <h2 class="h2"><?= t('Želite nagraditi stranke, ki se vračajo?', 'Want to reward clients who come back?') ?></h2>
      <p class="lede"><?= t('Potem naročite kartico zvestobe. Stojalo je že vključeno, zato ga ne kupujte posebej.', 'Then order the loyalty card. It already includes the stand, so do not buy one separately.') ?></p>
    </div>
    <table role="table">
      <caption class="vh"><?= t('Primerjava stojala in paketa Kartica zvestobe', 'The stand compared with the loyalty package') ?></caption>
      <thead role="rowgroup"><tr role="row"><td role="cell"></td><th role="columnheader" scope="col" class="h3"><?= t('Samo stojalo', 'Stand only') ?></th><th role="columnheader" scope="col" class="h3"><?= t('Kartica zvestobe', 'Loyalty card') ?></th></tr></thead>
      <tbody role="rowgroup">
      <?php foreach ([
          [t('Cena', 'Price'), t('39 € enkrat', '€39 once'), t('129 € za postavitev, nato 35 € na mesec', '€129 setup, then €35 a month')],
          [t('Primerno, če', 'Right if you'), t('stranke potrebujejo samo povezavo', 'only need clients to open a link'), t('želite beležiti obiske in nagraditi zvestobo', 'want to record visits and reward loyalty')],
          [t('Stojalo v vaši podobi', 'Stand in your design'), t('Da', 'Yes'), t('Da, vključeno', 'Yes, included')],
          [t('Beleženje obiskov', 'Recording visits'), t('Ne', 'No'), t('Ekipa skenira kartico stranke', 'Your team scans the client’s card')],
          [t('Mesečno poročilo', 'Monthly report'), t('Ne', 'No'), t('Da', 'Yes')],
          [t('Zamenjava strani', 'Changing the page'), t('Enkrat na leto brezplačno', 'Free once a year'), t('Kadar koli med naročnino', 'Any time while subscribed')],
          [t('Ko odpoveste', 'When you cancel'), t('Ni česa odpovedati', 'Nothing to cancel'), t('Stojalo in povezava ostaneta', 'The stand and its link stay')],
      ] as $r): ?>
        <tr role="row"><th role="rowheader" scope="row"><?= $r[0] ?></th><td role="cell"><?= $r[1] ?></td><td role="cell"><?= $r[2] ?></td></tr>
      <?php endforeach ?>
      </tbody>
    </table>
    <div class="credit">
      <div class="slip">
        <dl>
          <div><dt><?= t('Postavitev kartice', 'Loyalty card setup') ?></dt><dd><?= $eur(129) ?></dd></div>
          <div><dt><?= t('Stojalo, že plačano', 'Stand, already paid') ?></dt><dd>−<?= $eur(39) ?></dd></div>
          <div class="total"><dt><?= t('Za postavitev plačate', 'You pay for setup') ?></dt><dd><?= $eur(90) ?></dd></div>
        </dl>
        <p class="small"><?= t('Nato 35 € na mesec.', 'Then €35 a month.') ?></p>
      </div>
      <div class="flow">
        <h3 class="h3"><?= t('Še niste prepričani? Začnite s stojalom.', 'Not sure yet? Start with the stand.') ?></h3>
        <p><?= t('Če v 90 dneh naročite kartico zvestobe, ceno stojala odštejemo od postavitve.', 'If you order the loyalty card within 90 days, we take the price of the stand off the setup fee.') ?></p>
        <p class="actions"><?= visit_button() ?><a href="<?= e(url('loyalty')) ?>"><?= t('Kako deluje kartica zvestobe', 'How the loyalty card works') ?></a></p>
      </div>
    </div>
  </div>
</section>

<section class="rules">
  <div class="wrap rules-in">
    <h2 class="h2"><?= t('Če stojalo vabi k oceni na Googlu', 'If your stand asks for a Google review') ?></h2>
    <ul>
      <li><?= t('Povabilo je enako za vse stranke, tudi za nezadovoljne.', 'Every client gets the same invitation, unhappy ones included.') ?></li>
      <li><?= th('Za oceno ni žiga, popusta ali darila. <a href="https://support.google.com/contributionpolicy/answer/7400114?hl=sl">Google to prepoveduje</a>.', 'A review earns no stamp, discount or gift. <a href="https://support.google.com/contributionpolicy/answer/7400114?hl=en">Google forbids it</a>.') ?></li>
      <li><?= t('Googlovega logotipa na stojalo ne natisnemo.', 'We do not print Google’s logo on the stand.') ?></li>
    </ul>
  </div>
</section>

<section class="band grey order">
  <div class="wrap order-in">
    <div class="order-text">
      <h2 class="h2"><?= t('Izdelamo šele, ko potrdite predlog.', 'You approve the proof before we make anything.') ?></h2>
      <ol>
        <li><strong><?= t('Pošljete podatke.', 'You send the details.') ?></strong> <?= t('Povezavo, besedilo in logotip, če ga imate. Za račun potrebujemo še naziv podjetja in davčno številko.', 'The link, the text and your logo if you have one. For the invoice we also need your company name and tax number.') ?></li>
        <li><strong><?= t('Vrnemo predlog in račun.', 'We return a proof and an invoice.') ?></strong> <?= t('Na predlogu vidite točno to, kar bo natisnjeno.', 'The proof shows exactly what will be printed.') ?></li>
        <li><strong><?= t('Potrdite ali popravite.', 'You approve or correct it.') ?></strong> <?= t('Izdelava se začne po vaši pisni potrditvi.', 'Production starts after your written approval.') ?></li>
      </ol>
      <p class="small order-mat"><?= t('Material in mere stojala še izbiramo, zato na tej strani vidite risbe in ne fotografij izdelka.', 'We are still choosing the material and size of the stand, so this page shows drawings, not product photos.') ?> <?= t('Material:', 'Material:') ?> <mark class="need"><?= t('še ni potrjen', 'not confirmed yet') ?></mark> <?= t('Mere:', 'Size:') ?> <mark class="need"><?= t('še niso potrjene', 'not confirmed yet') ?></mark></p>
    </div>
    <svg class="proof" viewBox="0 0 460 560" role="img" aria-label="<?= t('Vzorec predloga stojala s podpisom naročnika', 'Sample stand proof signed by the client') ?>">
      <rect width="460" height="560" fill="#F0EFEB"/>
      <text class="pr-title" x="36" y="62"><?= t('Predlog stojala', 'Stand proof') ?></text>
      <text class="pr-small" x="424" y="62" text-anchor="end"><?= t('Vzorec', 'Sample') ?></text>
      <g transform="translate(118 96)"><rect class="pr-line" width="224" height="310" rx="6"/><text class="pr-name" x="112" y="48" text-anchor="middle"><?= t('Salon Vzorec', 'Sample Salon') ?></text><text class="pr-text" x="112" y="80" text-anchor="middle"><?= $uses['booking'][2] ?></text><text class="pr-text" x="112" y="102" text-anchor="middle"><?= $uses['booking'][3] ?></text><use href="#qr" x="47" y="126" width="130" height="130" color="#14171C"/></g>
      <path class="pr-dim" d="M118 426h224M118 418v16M342 418v16M94 96v310M86 96h16M86 406h16"/>
      <text class="pr-text" x="36" y="518"><?= t('Potrjujem', 'Approved') ?></text><path class="pr-dim" d="M130 520h294"/>
      <path class="pr-sign" d="M160 508c10-32 24-56 32-50 9 7-18 48-13 52 6 4 18-31 26-29 7 2-7 27 1 28 9 1 13-25 22-25 8 0-4 24 4 24 10 0 21-48 33-60 8-8 10 3 2 20-9 20-22 38-15 41 8 3 17-20 27-20 7 0 0 18 8 18 14 0 30-14 76-22"/>
    </svg>
  </div>
</section>

<section class="band">
  <div class="wrap narrow q-in">
    <h2 class="h2"><?= t('Pred naročilom', 'Before you order') ?></h2>
    <div class="faq">
      <details><summary><?= t('Kaj, če se moja povezava spremeni?', 'What if my link changes?') ?></summary><p><?= t('Pošljete nam novo in stojalo odpre drugo stran. Koda in stojalo ostaneta ista. Ena sprememba na leto je brezplačna.', 'Send us the new one and the stand opens a different page. The code and the stand stay the same. One change a year is free.') ?></p></details>
      <details><summary><?= t('Ali lahko stranka obisk zabeleži z dotikom stojala?', 'Can the client tap the stand to collect a visit?') ?></summary><p><?= t('Ne. Stojalo odpre stran. Obiske beleži ekipa s skeniranjem kartice stranke, kar je del paketa Kartica zvestobe.', 'No. The stand opens a page. Your team records visits by scanning the client’s card, which is part of the loyalty package.') ?></p></details>
      <details><summary><?= t('Ali lahko za Googlovo oceno ponudim popust?', 'Can I offer a discount for a Google review?') ?></summary><p><?= t('Ne. Google nagrajevanje ocen prepoveduje, zato takega besedila na stojalo ne natisnemo.', 'No. Google forbids rewards for reviews, so we do not print that kind of text on a stand.') ?></p></details>
      <details><summary><?= t('Kdaj bo stojalo pri meni?', 'When will I get the stand?') ?></summary><p><?= t('Rok vam povemo, ko ga potrdi dobavitelj. Dokler ga nimamo, ga ne obljubljamo.', 'We tell you the date once our supplier confirms it. Until then we do not promise one.') ?></p></details>
      <details><summary><?= t('Ali je na ceno treba prišteti DDV?', 'Is VAT added to the price?') ?></summary><p><?= t('Ne. Nismo zavezanci za DDV, zato so navedene cene končne.', 'No. We are not registered for VAT, so the prices shown are final.') ?></p></details>
    </div>
  </div>
</section>

<section class="blue closing">
  <div class="wrap closing-in">
    <div class="closing-text flow">
      <h2 class="h1"><?= t('Kaj bo pisalo na vašem?', 'What will yours say?') ?></h2>
      <p class="lede"><?= t('Pošljite povezavo in besedilo. Pripravimo predlog, vi pa odločite.', 'Send the link and the text. We prepare a proof and you decide.') ?></p>
      <div class="actions"><a class="btn" href="<?= $order('stojalo') ?>"><?= t('Naročite stojalo', 'Order a stand') ?></a></div>
    </div>
    <div class="plates" role="img" aria-label="<?= t('Vzorci treh stojal v različnih barvah in z različnim besedilom', 'Samples of three stands in different colours with different text') ?>">
      <?php foreach ($plates as [$c, $a, $b]): ?>
      <svg class="<?= $c ?>" viewBox="0 0 320 400" aria-hidden="true"><rect class="pl-bg" width="320" height="420" rx="10"/><text class="pl-name" x="28" y="62"><?= t('Salon Vzorec', 'Sample Salon') ?></text><text class="pl-line" x="28" y="112"><?= $a ?></text><text class="pl-line" x="28" y="146"><?= $b ?></text><rect x="28" y="178" width="194" height="194" rx="4" fill="#fff"/><use href="#qr" x="41" y="191" width="168" height="168" color="#14171C"/></svg>
      <?php endforeach ?>
    </div>
  </div>
</section>
