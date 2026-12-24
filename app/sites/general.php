<?php
// General version: food first, with one example for hair and one for nails. Other versions replace only what differs.
$pizza = ['pizza', t('Picerija', 'Pizzeria'), t('Picerija Vzorec', 'Sample Pizzeria'), t('Po desetih pizzah je ena brezplačna.', 'After ten pizzas, one is free.'), t('Brezplačna pizza', 'Free pizza'), 10, 7, '<circle r="23"/>'];
$cafe = ['cafe', t('Kavarna', 'Café'), t('Kavarna Vzorec', 'Sample Café'), t('Ob vsaki šesti kavi je rogljiček brezplačen.', 'Every sixth coffee comes with a free croissant.'), t('Rogljiček', 'Croissant'), 6, 4, '<path d="M-24-25h48v26a24 24 0 0 1-48 0z"/>'];
return [
    'title' => t('Digitalne kartice zvestobe za lokale | TapFly', 'Digital loyalty cards for small businesses | TapFly'),
    'about' => t('Kartica zvestobe v telefonu stranke za restavracije, kavarne in salone. Postavitev 129 €, nato 35 € na mesec. Odpoved vsak mesec.',
        'A loyalty card in your customer’s phone, for restaurants, cafés and salons in Slovenia. €129 setup, €35 a month, cancel any month.'),
    'h1' => t('Zamenjajte papirnato kartico zvestobe za tako v telefonu.', 'Swap your paper loyalty card for one in the customer’s phone.'),
    'last' => t('Naj ima vaš lokal svojo kartico', 'Give your business its own card'),

    // The made-up business in every drawing
    'name' => t('Picerija Vzorec', 'Sample Pizzeria'),
    'handle' => 'picerijavzorec',
    'reward' => t('Brezplačna pizza', 'Free pizza'),
    'paper' => t('Osmi obisk: pizza', '8th visit: free pizza'),
    'path' => t('Primer izmišljene picerije, kjer osmi obisk prinese brezplačno pizzo.', 'An example from a made-up pizzeria, where the eighth visit earns a free pizza.'),
    'example' => t('Izberete jo vi, na primer brezplačno pizzo ob osmem obisku.', 'You choose it, for example a free pizza on the eighth visit.'),

    'kinds' => ['pizza', 'coffee', 'salon'], // sample card: which examples, the first one is open
    'trades_h' => t('Vsak lokal ima svojo nagrado', 'Every business has its own reward'),
    // key of the photo, trade, business, rule, reward, places, filled, shape
    'trades' => [
        $pizza, $cafe,
        ['hair', t('Frizer', 'Hairdresser'), t('Frizerstvo Vzorec', 'Sample Hair'), t('Ob petem obisku stranka dobi nego las.', 'The fifth visit earns a hair treatment.'), t('Nega las', 'Hair treatment'), 5, 3, '<rect x="-19" y="-52" width="38" height="104" rx="19"/>'],
        ['nails', t('Manikura', 'Nails'), t('Manikura Vzorec', 'Sample Nails'), t('Ob vsakem šestem obisku je popravilo nohta brezplačno.', 'Every sixth visit includes a free nail repair.'), t('Popravilo nohta', 'Nail repair'), 6, 4, '<path d="M-23 30V-8a23 27 0 0 1 46 0v38q-23 10-46 0z"/>'],
    ],
    // trade, visits to the reward, example weeks between visits, reward, rule, reason
    'rules' => [
        [t('Picerija', 'Pizzeria'), 10, 2, t('Brezplačna pizza', 'Free pizza'), t('Po devetih obiskih je deseta pizza brezplačna.', 'After nine visits, the tenth pizza is free.'),
            t('Stalni gostje pridejo pogosto, zato je kartica lahko daljša in nagrada večja.', 'Regulars come often, so the card can be longer and the reward bigger.')],
        [t('Kavarna', 'Café'), 6, 2, t('Rogljiček', 'Croissant'), t('Ob vsakem šestem obisku je rogljiček brezplačen.', 'Every sixth visit comes with a free croissant.'),
            t('Majhen dodatek vas stane malo, stranka pa ga dobi kmalu.', 'A small extra costs you little, and the customer gets it soon.')],
        [t('Frizerski salon', 'Hair salon'), 5, 8, t('Nega las', 'Hair treatment'), t('Ob petem obisku stranka dobi nego las.', 'On the fifth visit the customer gets a hair treatment.'),
            t('Med obiski mineta tudi dva meseca. Pri osmih obiskih bi stranka na nagrado čakala več kot leto.', 'Visits can be two months apart. With eight visits, the customer would wait more than a year.')],
        [t('Manikura', 'Nails'), 6, 4, t('Popravilo nohta', 'Nail repair'), t('Ob vsakem šestem obisku je popravilo nohta brezplačno.', 'Every sixth visit includes a free nail repair.'),
            t('Majhna storitev, zaradi katere vam ni treba podaljšati termina.', 'A small service that does not make the appointment longer.')],
    ],
    'easy' => t('Najlažje podarite nekaj, kar že pripravljate ali prodajate.', 'Something you already make or sell is the easiest to give.'),

    // Alternative texts of the photos that change
    'work_alt' => t('Roki raztegujeta testo za pizzo na pomokanem pultu', 'Two hands stretching pizza dough on a floured worktop'),
    'reward_alt' => t('Roki polagata sveže pečeno pizzo na krožnik', 'Two hands sliding a freshly baked pizza onto a plate'),
    'spot_alt' => t('Prazna plošča v lesenem podstavku na mizi ob oknu', 'A blank panel in a wooden base on a table by the window'),

    // Counter stand page
    'booking' => [t('Rezervacije', 'Booking page'), t('Stranka rezervira mizo ali termin, še preden odide.', 'The customer books the next table or appointment before leaving.'), t('Rezervirajte', 'Book your'), t('naslednji obisk', 'next visit')],
    'prices' => [t('Jedilnik ali cenik', 'Menu or price list'), t('Cene popravite na svoji strani, stojala ni treba tiskati znova.', 'Change prices on your own page. The stand needs no reprint.'), t('Poglejte', 'See our'), t('naš jedilnik', 'menu')],
    'pay' => t('Med plačilom ima stranka telefon pogosto že v roki. Tu ponudite kartico zvestobe.', 'Customers often have their phone out while paying. Offer the loyalty card here.'),
    'items_h' => t('Jedilnik', 'Menu'),
    'items' => [t('Margerita', 'Margherita'), t('Klasična', 'Capricciosa'), t('Zelenjavna', 'Vegetable'), t('Solata', 'Salad'), t('Tiramisu', 'Tiramisu')],
    'spot' => [t('Na mizi', 'On the table'), t('Tu stranka sedi najdlje. Pokažite jedilnik ali svoj profil na Instagramu.', 'This is where customers sit longest. Show your menu or your Instagram profile.')],
    'wait' => t('Ob čakanju', 'Where people wait'),
];
