<?php /** Counter stand with the business name large. $decor as in paper-card, $lines = the two printed lines. */ $decor ??= false; $lines ??= [t('Kartica zvestobe', 'Loyalty card'), t('v vašem telefonu', 'in your phone')]; ?>
<svg class="stand" viewBox="0 0 420 520" <?= $decor ? 'aria-hidden="true"' : 'role="img" aria-label="' . t('Risba stojala za pult z imenom lokala in QR kodo', 'Drawing of a counter stand with the business name and a QR code') . '"' ?>>
  <ellipse class="st-shadow" cx="216" cy="492" rx="196" ry="16"/>
  <path class="st-edge" d="M60 12h304a10 10 0 0 1 10 10v428H60z"/>
  <rect class="st-plate" x="46" y="12" width="318" height="438" rx="10"/>
  <text class="st-name" x="205" y="74" text-anchor="middle"<?= fit(s('name'), 46, 14) ?>><?= s('name') ?></text>
  <text class="st-line" x="205" y="116" text-anchor="middle"><?= $lines[0] ?></text>
  <text class="st-line" x="205" y="140" text-anchor="middle"><?= $lines[1] ?></text>
  <use href="#qr" x="115" y="168" width="180" height="180" color="#14171C"/>
  <text class="st-help" x="205" y="386" text-anchor="middle"><?= t('Približajte telefon', 'Hold your phone here') ?></text>
  <text class="st-help" x="205" y="408" text-anchor="middle"><?= t('ali skenirajte kodo', 'or scan the code') ?></text>
  <path class="st-base-top" d="M22 442h376l14 16H8z"/>
  <rect class="st-base" x="8" y="458" width="404" height="32" rx="3"/>
</svg>
