document.documentElement.classList.add('js');
(() => {
  const btn = document.querySelector('.menu-btn'), menu = document.getElementById('menu');
  const set = open => { menu.classList.toggle('open', open); btn.setAttribute('aria-expanded', open); };
  btn.addEventListener('click', () => set(!menu.classList.contains('open')));
  document.addEventListener('keydown', e => {
    if (e.key === 'Escape' && menu.classList.contains('open')) { set(false); btn.focus(); }
  });
  document.addEventListener('click', e => { if (menu.classList.contains('open') && !e.target.closest('.head')) set(false); });
  // The action bar on phones appears once the first screen is gone
  const bar = document.querySelector('[data-mobile-bar]'), first = document.querySelector('main > :first-child');
  if (bar && first && 'IntersectionObserver' in window) {
    new IntersectionObserver(([x]) => { bar.hidden = x.isIntersecting; }).observe(first);
  }
})();
