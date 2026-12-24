<?php
/** Phone with the sample pass. $on = visits, $decor as in paper-card. Colours come from --pass and --pass-ink. */
$on ??= 5; $decor ??= false; $of = 8;
?>
<svg class="phone" viewBox="0 0 360 740" <?= $decor ? 'aria-hidden="true"' : 'role="img" aria-label="' . t("Vzorec kartice v telefonu: Salon Vzorec, $on od $of obiskov", "Sample card in a phone: Sample Salon, $on of $of visits") . '"' ?>>
  <rect class="ph-body" width="360" height="740" rx="52"/>
  <rect class="ph-screen" x="12" y="12" width="336" height="716" rx="42"/>
  <rect class="ph-body" x="130" y="26" width="100" height="26" rx="13"/>
  <text class="ph-time" x="52" y="46">9:41</text>
  <g transform="translate(26 84)">
    <rect class="ps-bg" width="308" height="520" rx="16"/>
    <text class="ps-name" x="22" y="42"><?= t('Salon Vzorec', 'Sample Salon') ?></text>
    <text class="ps-label" x="286" y="28" text-anchor="end"><?= t('OBISKI', 'VISITS') ?></text>
    <text class="ps-count" x="286" y="50" text-anchor="end" data-count><?= $on ?> <?= t('od', 'of') ?> <?= $of ?></text>
    <?php for ($i = 0; $i < $of; $i++): $x = 52 + ($i % 4) * 68; $y = 112 + intdiv($i, 4) * 70; ?>
    <circle class="ps-place" cx="<?= $x ?>" cy="<?= $y ?>" r="27"/>
    <g class="ps-stamp<?= $i < $on ? ' on' : '' ?>" transform="translate(<?= $x ?> <?= $y ?>)"><circle r="27"/><path d="M-10 1l7 7 13-15"/></g>
    <?php endfor ?>
    <text class="ps-label" x="22" y="250"><?= t('NAGRADA OB OSMEM OBISKU', 'REWARD ON THE 8TH VISIT') ?></text>
    <text class="ps-value" x="22" y="276" data-reward><?= t('Nega las', 'Hair treatment') ?></text>
    <rect x="70" y="306" width="168" height="168" rx="8" fill="#fff"/>
    <use href="#qr" x="84" y="320" width="140" height="140" color="#14171C"/>
    <text class="ps-foot" x="154" y="500" text-anchor="middle"><?= t('Vzorec', 'Sample') ?></text>
  </g>
</svg>
