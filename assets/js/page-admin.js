// Confirmation window. Without this script the same window opens after a page load.
(() => {
  const pick = document.querySelector('[data-pick]'), box = document.querySelector('.ad-sure');
  if (!pick || !box) return;
  const ask = pick.querySelector('[data-ask]'), chosen = () => pick.querySelector('[name=site]:checked');
  const fresh = () => { ask.disabled = chosen().value === pick.dataset.live; };
  const show = () => { box.showModal(); box.querySelector('[name=phrase]').focus(); };
  pick.addEventListener('change', fresh);
  ask.addEventListener('click', e => {
    e.preventDefault();
    box.querySelector('[name=site]').value = chosen().value;
    box.querySelector('[data-new]').textContent = chosen().closest('label').querySelector('.ad-name').textContent;
    const field = box.querySelector('[name=phrase]');
    field.value = '';
    field.removeAttribute('aria-invalid');
    box.querySelector('.ad-wrong')?.remove();
    show();
  });
  box.querySelector('[data-close]').addEventListener('click', e => { e.preventDefault(); box.close(); });
  fresh();
  if (box.open) { box.close(); show(); }
})();
