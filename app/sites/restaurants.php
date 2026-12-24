<?php
// Restaurants, pizzerias, cafés and bakeries only.
$g = $all; // general.php, loaded just before
return [
    'title' => t('Digitalne kartice zvestobe za restavracije | TapFly', 'Digital loyalty cards for restaurants | TapFly'),
    'about' => t('Kartica zvestobe v telefonu gosta za picerije, restavracije in kavarne. Postavitev 129 €, nato 35 € na mesec. Odpoved vsak mesec.',
        'A loyalty card in your guest’s phone, for pizzerias, restaurants and cafés in Slovenia. €129 setup, €35 a month, cancel any month.'),
    'h1' => t('Stalni gost dobi pizzo. Obiske šteje kartica v telefonu.', 'Regulars earn a free pizza. The card in their phone keeps count.'),
    'last' => t('Naj ima vaša restavracija svojo kartico', 'Give your restaurant its own card'),
    'kinds' => ['pizza', 'coffee'],
    'trades_h' => t('Vsaka kuhinja ima svojo nagrado', 'Every kitchen has its own reward'),
    'trades' => [
        $g['trades'][0], $g['trades'][1],
        ['bakery', t('Pekarna', 'Bakery'), t('Pekarna Vzorec', 'Sample Bakery'), t('Vsak osmi hlebec je brezplačen.', 'Every eighth loaf is free.'), t('Hlebec kruha', 'Loaf of bread'), 8, 5, '<rect x="-26" y="-19" width="52" height="38" rx="19"/>'],
        ['icecream', t('Slaščičarna', 'Ice cream'), t('Sladoled Vzorec', 'Sample Gelato'), t('Po petih sladoledih je šesti brezplačen.', 'After five ice creams, the sixth is free.'), t('Sladoled', 'Ice cream'), 6, 2, '<path d="M-24-6a24 24 0 0 1 48 0L0 38z"/>'],
    ],
    'rules' => [
        $g['rules'][0], $g['rules'][1],
        [t('Restavracija', 'Restaurant'), 6, 4, t('Sladica', 'Dessert'), t('Ob vsakem šestem obisku je sladica brezplačna.', 'Every sixth visit includes a free dessert.'),
            t('Sladico že imate v kuhinji, miza pa ob njej ostane malo dlje.', 'You already have dessert in the kitchen, and the table stays a little longer.')],
        [t('Pekarna', 'Bakery'), 8, 2, t('Hlebec kruha', 'Loaf of bread'), t('Vsak osmi hlebec je brezplačen.', 'Every eighth loaf is free.'),
            t('Kruh kupujejo pogosto, zato nagrada kljub osmim obiskom ni daleč.', 'People buy bread often, so eight visits are not a long wait.')],
    ],
    'booking' => [t('Rezervacija mize', 'Table booking'), t('Stranka rezervira naslednjo mizo, še preden odide.', 'The guest books the next table before leaving.'), t('Rezervirajte', 'Book your'), t('naslednjo mizo', 'next table')],
    'prices' => [t('Jedilnik', 'Menu'), t('Cene popravite na svoji strani, stojala ni treba tiskati znova.', 'Change prices on your own page. The stand needs no reprint.'), t('Poglejte', 'See our'), t('naš jedilnik', 'menu')],
];
