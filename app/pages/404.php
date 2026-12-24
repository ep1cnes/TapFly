<section class="lost dark">
  <?= photo('wallet', null, true) ?>
  <div class="wrap lost-in">
    <div class="flow">
      <h1 class="h1"><?= t('Te strani ni tukaj.', 'This page is not here.') ?></h1>
      <p class="lede"><?= t('Mogoče je ostala doma, v drugi denarnici. Bolj verjetno je v naslovu napaka ali pa se je stran preselila.', 'It may be at home in the other wallet. More likely the address has a typo, or the page has moved.') ?></p>
      <p><a class="btn" href="<?= e(url('home')) ?>"><?= t('Na začetno stran', 'Go to the home page') ?></a></p>
      <nav aria-label="<?= t('Pogosto iskane strani', 'Useful pages') ?>"><ul>
        <li><a href="<?= e(url('loyalty')) ?>"><?= t('Kako deluje kartica zvestobe', 'How the loyalty card works') ?></a></li>
        <li><a href="<?= e(url('stands')) ?>"><?= t('Stojalo za pult', 'Counter stand') ?></a></li>
        <li><a href="<?= e(url('pricing')) ?>"><?= t('Cenik', 'Pricing') ?></a></li>
        <li><a href="<?= e(url('contact')) ?>"><?= t('Kontakt', 'Contact') ?></a></li>
      </ul></nav>
    </div>
  </div>
</section>
