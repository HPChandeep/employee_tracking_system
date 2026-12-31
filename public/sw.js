// Service worker: keeps design files and an offline page for the PWA
const CACHE = 'ets-v7';
const FILES = ['offline.html', 'assets/css/style.css', 'assets/js/app.js', 'assets/images/logo.jpg', 'assets/images/icon-192.png'];
self.addEventListener('install', e => e.waitUntil(caches.open(CACHE).then(c => c.addAll(FILES))));
// Network first, so data is never stale. Private PHP pages are not cached.
self.addEventListener('fetch', e => {
  if (e.request.method !== 'GET') return;
  e.respondWith(fetch(e.request).catch(async () =>
    (await caches.match(e.request)) || (e.request.mode === 'navigate' ? caches.match('offline.html') : Response.error())));
});
