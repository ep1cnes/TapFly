// Sample card: pick what is counted, the reward and the business name, then fill the card. Nothing leaves the page.
(() => {
  const box = document.querySelector('[data-sample]');
  if (!box) return;
  const d = box.dataset, kinds = JSON.parse(d.kinds), $ = s => box.querySelector(s);
  const btn = $('[data-visit]'), svg = $('.phone'), name = $('[data-name]'), gift = $('[data-gift]'), many = $('[data-max]');
  const title = $('.ps-name'), prize = $('[data-reward]'), [unit, rule] = svg.querySelectorAll('.ps-label');
  // The drawing has eight places; the card can have up to ten.
  const places = [...svg.querySelectorAll('.ps-place')], stamps = [...svg.querySelectorAll('.ps-stamp')];
  while (places.length < 10) {
    const p = places[0].cloneNode(true), s = stamps[0].cloneNode(true);
    stamps.at(-1).after(p, s); places.push(p); stamps.push(s);
  }
  let kind = Object.values(kinds)[0], max = kind.max, n = max - 3;
  const fit = (el, size, room) => {
    el.style.fontSize = '';
    const w = el.getComputedTextLength();
    if (w > room) el.style.fontSize = `${Math.floor(size * room / w * 10) / 10}px`;
  };
  const show = () => {
    const full = n === max, reward = gift.value.trim() || kind.reward, cols = max > 5 ? Math.ceil(max / 2) : max, r = cols > 4 ? 23 : 27;
    places.forEach((p, i) => {
      const x = 154 + (i % cols - (cols - 1) / 2) * (cols > 4 ? 56 : 68), y = max > cols ? 112 + Math.floor(i / cols) * 70 : 147;
      p.setAttribute('cx', x); p.setAttribute('cy', y); p.setAttribute('r', r);
      stamps[i].setAttribute('transform', `translate(${x} ${y}) scale(${r / 27})`);
      p.style.display = stamps[i].style.display = i < max ? '' : 'none';
      stamps[i].classList.toggle('on', i < n);
    });
    box.classList.toggle('full', full);
    title.textContent = name.value.trim() || kind.name;
    fit(title, 27, 192); // shares its line with the count
    $('[data-count]').textContent = `${n} ${d.of} ${max}`;
    unit.textContent = kind.head;
    rule.textContent = `${d.after} ${max} ${kind.after.toUpperCase()}`;
    prize.textContent = full ? `${d.earned} ${reward}` : reward;
    fit(prize, 22, 264);
    svg.setAttribute('aria-label', `${d.label} ${title.textContent}, ${n} ${d.of} ${max} ${kind.of}, ${prize.textContent}`);
    $('[data-now]').textContent = n;
    $('[data-total]').textContent = `${d.of} ${max} ${kind.of}`;
    $('[data-line]').textContent = full ? `${d.done} ${reward}` : kind.left[max - n - 1];
    btn.textContent = full ? d.reset : kind.add;
  };
  btn.hidden = false;
  $('[data-fields]').hidden = false;
  $('.kinds').addEventListener('change', e => {
    kind = kinds[e.target.value];
    max = kind.max; n = max - 3;
    many.value = max;
    name.placeholder = kind.name; gift.placeholder = kind.reward;
    gift.value = '';
    $(`[name=barva][value=${kind.colour}]`).checked = true;
    stamps.forEach(s => s.classList.remove('hit'));
    show();
  });
  name.addEventListener('input', show);
  gift.addEventListener('input', show);
  many.addEventListener('change', () => { max = +many.value; n = Math.min(n, max); show(); });
  btn.addEventListener('click', () => {
    const reset = n === max;
    n = reset ? 0 : n + 1;
    stamps.forEach(s => s.classList.remove('hit'));
    if (!reset) stamps[n - 1].classList.add('hit');
    show();
    $('[data-live]').textContent = (reset ? d.cleared + ' ' : '') + `${n} ${d.of} ${max}. ${$('[data-line]').textContent}`;
  });
  show();
  document.fonts.ready.then(show);
})();
// Trades on phones: opening one closes another above it, so bring the chosen one back into view.
document.querySelector('.trades')?.addEventListener('change', e => {
  const panel = e.target.closest('.trade');
  if (panel.getBoundingClientRect().top < 72) panel.scrollIntoView({ block: 'start' });
});
// First screen: the first bit of scrolling lifts the stamps off the paper card and sets them down on the phone.
// The page itself scrolls normally; the stamps follow with a short glide.
(() => {
  const hero = document.querySelector('[data-film]');
  if (!hero || matchMedia('(prefers-reduced-motion:reduce)').matches) return;
  const art = hero.querySelector('.hero-art');
  const from = [...art.querySelectorAll('.pc-stamp.on')], marks = [...art.querySelectorAll('.ps-stamp')];
  const places = [...art.querySelectorAll('.ps-place')], count = art.querySelector('[data-count]');
  const NS = 'http://www.w3.org/2000/svg';
  const fly = from.map(() => {
    const s = document.createElementNS(NS, 'svg'), u = document.createElementNS(NS, 'use');
    s.setAttribute('class', 'fly'); s.setAttribute('viewBox', '0 0 100 100'); s.setAttribute('aria-hidden', 'true');
    u.setAttribute('href', '#stamp'); u.setAttribute('width', 100); u.setAttribute('height', 100);
    s.append(u); art.append(s); return s;
  });
  let now = 0, last = 0, frame = 0;
  // Wide screens: done after a quarter of a screen. Phones: the drawing starts lower, so it begins once it is in view.
  const goal = () => {
    const low = Math.max(0, art.offsetTop + hero.offsetTop + art.offsetHeight * .6 - innerHeight);
    return Math.min(1, Math.max(0, (scrollY - low) / (innerHeight * .24)));
  };
  const draw = () => {
    hero.style.setProperty('--p', now);
    const o = art.getBoundingClientRect();
    let n = 0;
    from.forEach((s, i) => {
      const k = Math.min(1, Math.max(0, (now - .02 - i * .13) / .42)), a = s.getBoundingClientRect(), b = places[i].getBoundingClientRect();
      const m = k * k * (3 - 2 * k), mix = (x, y) => x + (y - x) * m, arc = Math.sin(Math.PI * k);
      const x = mix(a.left + a.width / 2, b.left + b.width / 2) - o.left, y = mix(a.top + a.height / 2, b.top + b.height / 2) - o.top - 60 * arc;
      const done = k > .995;
      s.classList.toggle('on', k === 0);
      marks[i].classList.toggle('on', done);
      if (done) n++;
      fly[i].style.display = k > 0 && !done ? '' : 'none';
      fly[i].style.transform = `translate(${x}px,${y}px) scale(${mix(a.width * .82, b.width) * (1 + .5 * arc) / 100}) rotate(${-14 + 14 * m}deg) translate(-50px,-50px)`;
      fly[i].style.color = `color-mix(in srgb,#fff ${Math.round(m * 100)}%,#1D3A9E)`;
    });
    count.textContent = `${n} ${art.dataset.of} 8`;
  };
  const step = t => {
    const to = goal(), d = Math.min(60, t - last || 16);
    last = t;
    now += (to - now) * (1 - Math.exp(-d / 110));
    if (Math.abs(to - now) < .002) now = to;
    draw();
    frame = now === to ? 0 : requestAnimationFrame(step);
  };
  const wake = () => { if (!frame) { last = performance.now(); frame = requestAnimationFrame(step); } };
  addEventListener('scroll', wake, { passive: true });
  addEventListener('resize', () => { draw(); wake(); });
  now = goal();
  draw();
})();
