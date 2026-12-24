// Calculator: how many extra visits cover the subscription. Works in cents; the page already shows the default example.
(() => {
  const box = document.querySelector('[data-calc]');
  if (!box) return;
  const T = JSON.parse(box.dataset.calc), form = box.querySelector('form'), input = form.querySelector('#obisk');
  const $ = s => box.querySelector(s), error = $('.pr-error'), result = $('.pr-result');

  const num = (v, d) => { const s = v.toFixed(d); return T.sl ? s.replace('.', ',') : s; };
  const eur = cents => { const s = num(cents / 100, cents % 100 ? 2 : 0); return T.sl ? s + '\u00a0€' : '€' + s; };
  const plural = (n, words) => { const r = T.sl ? n % 100 : n; return words[r === 1 ? 0 : r === 2 ? 1 : r === 3 || r === 4 ? 2 : 3]; };
  // Enough decimals that a rounded quotient never looks like a whole number
  const quotient = q => { if (Number.isInteger(q)) return num(q, 0); let d = 2; while (d < 6 && Number.isInteger(+q.toFixed(d))) d++; return num(q, d); };
  const divide = (a, b, q, up, unit) => `${eur(a)} ${T.sl ? ':' : '÷'} ${eur(b)} = ${quotient(q)}` + (Number.isInteger(q) ? '' : `, ${T.up} ${up}`) + unit;

  // Returns cents, or the key of an error message
  const read = () => {
    const v = input.value.replace(/[\s\u00a0€]/g, '').replace(',', '.').replace('\u2212', '-');
    if (!v) return 'empty';
    if (!/^-?(\d+\.?\d*|\.\d+)$/.test(v)) return 'bad';
    if (+v <= 0) return 'zero';
    if (+v > 1000) return 'big';
    if (/\.\d{3,}$/.test(v)) return 'bad';
    return Math.round(+v * 100);
  };

  const update = () => {
    const c = read(), ok = typeof c === 'number', message = ok ? '' : T[c];
    if (error.textContent !== message) error.textContent = message;
    input.setAttribute('aria-invalid', String(!ok));
    result.classList.toggle('off', !ok);
    if (!ok) { $('[data-n]').textContent = '?'; $('[data-word]').textContent = T.extra[3]; return; }
    const yearly = form.elements.placilo.value === 'y';
    // Exact integers: the yearly price is compared with twelve months of visits
    const due = yearly ? T.year * 100 : T.month * 100, per = yearly ? 12 * c : c;
    const q = T.setup * 100 / c, n = Math.ceil(due / per), s = Math.ceil(q);
    $('[data-n]').textContent = n;
    $('[data-word]').textContent = plural(n, T.extra);
    $('[data-yearly]').hidden = !yearly;
    $('[data-div]').textContent = divide(yearly ? Math.round(due / 12) : due, c, due / per, n, '');
    $('[data-eq]').textContent = `${n} × ${eur(c)} = ${eur(n * c)}`;
    $('[data-setup]').textContent = divide(T.setup * 100, c, q, s, ` ${plural(s, T.visits)}`);
  };

  form.hidden = false;
  $('[data-example]').hidden = true;
  form.addEventListener('submit', e => e.preventDefault());
  form.addEventListener('input', update);
  update();
})();
