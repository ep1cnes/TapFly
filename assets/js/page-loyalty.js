// Reward chooser: two sliders redraw the sample card and the year below it
(() => {
  const box = document.querySelector('[data-tool]');
  if (!box) return;
  const w = JSON.parse(box.dataset.words), $ = s => box.querySelector(s), put = (s, v) => { $(s).textContent = v; };
  const of = $('#lo-of'), gap = $('#lo-gap'), places = box.querySelectorAll('.lp-place'), year = $('.lo-year g');
  // Slovenian plural; English repeats the same word
  const weeks = n => { const r = n % 100; return `${n} ${w.gap[r === 1 ? 0 : r === 2 ? 1 : r === 3 || r === 4 ? 2 : 3]}`; };
  const node = (tag, attrs) => {
    const el = document.createElementNS('http://www.w3.org/2000/svg', tag);
    Object.entries(attrs).forEach(([k, v]) => el.setAttribute(k, v));
    return el;
  };
  const show = () => {
    const n = +of.value, g = +gap.value, wait = (n - 1) * g, cols = n < 5 ? n : Math.ceil(n / 2), row = n < 5 ? 184 : 138;
    places.forEach((p, i) => {
      p.toggleAttribute('display', false);
      if (i >= n) p.setAttribute('display', 'none');
      p.setAttribute('transform', `translate(${76 + i % cols * 102} ${row + Math.floor(i / cols) * 92})`);
      p.classList.toggle('win', i === n - 1);
    });
    year.replaceChildren(...Array.from({ length: n }, (_, i) => [i, 18 + i * g * 11.6]).filter(([, x]) => x < 622).map(([i, x]) =>
      i === n - 1 ? node('use', { href: '#stamp', x: x - 24, y: 4, width: 48, height: 48 }) : node('circle', { cx: x, cy: 28, r: 9 })));
    put('[data-of-out]', w.visit.replace('#', n));
    put('[data-gap-out]', weeks(g));
    of.setAttribute('aria-valuetext', w.visit.replace('#', n));
    gap.setAttribute('aria-valuetext', weeks(g));
    put('[data-row]', w.row.replace('#', n));
    put('[data-wait]', w.wait.replace('#', weeks(wait)));
    put('[data-cost]', w.cost.replace('#', n));
    put('[data-tip]', wait > 52 ? w.long : wait > 38 ? w.slow : wait < 12 ? w.fast : w.good);
  };
  box.querySelectorAll('[name=trade]').forEach(r => r.addEventListener('change', () => {
    of.value = r.dataset.of; gap.value = r.dataset.gap;
    put('[data-reward]', r.dataset.what);
    show();
  }));
  [of, gap].forEach(i => i.addEventListener('input', show));
  $('[data-controls]').addEventListener('submit', e => e.preventDefault());
  $('[data-controls]').hidden = false;
  show();
})();
