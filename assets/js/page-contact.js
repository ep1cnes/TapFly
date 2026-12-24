(() => {
  // After sending, move to the result: the list of errors or the confirmation
  const note = document.getElementById('sporocilo');
  if (note) { note.focus(); }

  const form = document.querySelector('.ask');
  if (!form) { return; }
  const btn = form.querySelector('button[type=submit]'), label = btn.textContent;
  let sending = false;
  form.addEventListener('submit', e => {
    if (sending) { e.preventDefault(); return; }
    sending = true;
    btn.textContent = btn.dataset.sending;
    btn.setAttribute('aria-disabled', 'true');
  });
  // Coming back with the browser's Back button
  window.addEventListener('pageshow', () => { sending = false; btn.textContent = label; btn.removeAttribute('aria-disabled'); });
})();
