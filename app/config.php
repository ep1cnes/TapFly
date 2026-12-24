<?php
// Facts only the owner can supply. null shows a yellow marker on the page.
return [
    'published' => false,          // true removes "noindex" and the preview notice
    'founder'   => null,           // "Ime Priimek"
    'founder_town' => null,
    'founder_note' => ['sl' => null, 'en' => null], // one true sentence: why this business
    'phone'     => null,           // "+386 40 123 456"
    'email'     => null,
    'company'   => null,           // registered name
    'address'   => null,
    'tax'       => null,           // davčna številka
    'area'      => ['sl' => null, 'en' => null],    // towns you really visit
    'reply_time' => ['sl' => null, 'en' => null],        // e.g. 'v dveh delovnih dneh' / 'within two working days'
    'inquiry_retention' => ['sl' => null, 'en' => null], // e.g. '12 mesecev' / '12 months'
    'prices_from' => '24. 12. 2026',
];
