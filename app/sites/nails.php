<?php
// Nail salons. Shares the salon texts and puts nails first.
$hair = require __DIR__ . '/hair.php';
[$h, $b, $n, $c] = $hair['trades'];
return array_replace($hair, [
    'title' => t('Digitalne kartice zvestobe za manikuro | TapFly', 'Digital loyalty cards for nail salons | TapFly'),
    'h1' => t('Kartica zvestobe za manikuro, ki je stranka ne izgubi.', 'A loyalty card for your nail salon that clients do not lose.'),
    'name' => t('Manikura Vzorec', 'Sample Nails'),
    'handle' => 'manikuravzorec',
    'reward' => t('Poslikava nohtov', 'Free nail art'),
    'paper' => t('Osmi obisk: poslikava', '8th visit: nail art'),
    'path' => t('Primer izmišljenega salona, kjer osmi obisk prinese poslikavo nohtov.', 'An example from a made-up salon, where the eighth visit earns free nail art.'),
    'example' => t('Izberete jo vi, na primer poslikavo nohtov ob osmem obisku.', 'You choose it, for example nail art on the eighth visit.'),
    'kinds' => ['nails', 'salon'],
    'trades' => [$n, $c, $h, $b],
    'rules' => [$hair['rules'][2], $hair['rules'][3], $hair['rules'][1], $hair['rules'][0]],
    'work_alt' => t('Roki lakirata nohte na drugi roki', 'Two hands painting the nails of another hand'),
    'reward_alt' => t('Roka s sveže urejenimi nohti počiva na brisači', 'A hand with freshly done nails resting on a towel'),
    'items' => [t('Manikura', 'Manicure'), t('Geliranje', 'Gel nails'), t('Pedikura', 'Pedicure'), t('Popravilo', 'Repair'), t('Poslikava', 'Nail art')],
]);
