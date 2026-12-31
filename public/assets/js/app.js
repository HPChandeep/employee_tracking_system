// Paths are worked out from this script, so they work from any folder.
const ROOT = new URL('../../', document.currentScript.src);

// PWA: register the service worker
if ('serviceWorker' in navigator) navigator.serviceWorker.register(new URL('sw.js', ROOT));

// Show/hide buttons (+ and progress)
document.querySelectorAll('[data-toggle]').forEach(b => b.addEventListener('click', () => {
  const el = document.getElementById(b.dataset.toggle);
  el.hidden = !el.hidden;
}));
// Ask before deleting
document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', ev => {
  if (!confirm(f.dataset.confirm)) ev.preventDefault();
}));

// Employee page only: report that the mouse or keyboard was used (at most every 30s).
const area = document.querySelector('[data-signal]');
if (area) {
  let sent = 0;
  const signal = () => {
    if (Date.now() - sent < 30000) return;
    sent = Date.now();
    fetch(new URL('api/signal.php', ROOT), { method: 'POST', body: new URLSearchParams({ csrf: area.dataset.signal }), keepalive: true })
      .catch(() => { sent = 0; });
  };
  ['mousemove', 'mousedown', 'keydown', 'wheel', 'touchstart'].forEach(t => addEventListener(t, signal, { passive: true }));
  signal();
}

// Employee list search
document.querySelector('[data-search]')?.addEventListener('input', ev => {
  const text = ev.target.value.toLowerCase();
  document.querySelectorAll('[data-list] tr:not(:first-child)').forEach(row => {
    row.hidden = !row.textContent.toLowerCase().includes(text);
  });
});

// Show password checkbox
document.querySelectorAll('[data-show]').forEach(box => box.addEventListener('change', () => {
  document.getElementById(box.dataset.show).type = box.checked ? 'text' : 'password';
}));
