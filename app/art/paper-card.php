<?php
/** Paper stamp card of the sample salon. $on = stamped places, $decor = true hides it from screen readers. */
$on ??= 5; $decor ??= false; $of = 8;
$tilt = [-12, 7, -4, 15, -8, 11, -16, 5]; $dx = [2, -4, 3, 1, -3, 4, -2, 2]; $dy = [-3, 2, 4, -2, 3, -4, 1, 3];
?>
<svg class="paper-card" viewBox="0 0 640 400" <?= $decor ? 'aria-hidden="true"' : 'role="img" aria-label="' . t("Papirnata kartica zvestobe izmišljenega Salona Vzorec, $on od $of žigov", "Paper loyalty card of the made-up Sample Salon, $on of $of stamps") . '"' ?>>
  <rect class="pc-paper" width="640" height="400" rx="8"/>
  <text class="pc-name" x="36" y="66"><?= t('Salon Vzorec', 'Sample Salon') ?></text>
  <text class="pc-small" x="36" y="94"><?= t('Kartica zvestobe', 'Loyalty card') ?></text>
  <text class="pc-small" x="604" y="66" text-anchor="end"><?= t('Osmi obisk: nega las', '8th visit: hair treatment') ?></text>
  <?php for ($i = 0; $i < $of; $i++): $x = 100 + ($i % 4) * 147; $y = 178 + intdiv($i, 4) * 134; ?>
  <circle class="pc-place" cx="<?= $x ?>" cy="<?= $y ?>" r="54"/>
  <text class="pc-num" x="<?= $x ?>" y="<?= $y + 9 ?>" text-anchor="middle"><?= $i + 1 ?></text>
  <g class="pc-stamp<?= $i < $on ? ' on' : '' ?>" transform="translate(<?= $x + $dx[$i] ?> <?= $y + $dy[$i] ?>) rotate(<?= $tilt[$i] ?>)"><use href="#stamp" x="-56" y="-56" width="112" height="112" filter="url(#ink)"/></g>
  <?php endfor ?>
</svg>
