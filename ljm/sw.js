const CACHE_NAME = 'ljm-pwa-v1';
const BASE = '/ljm';
const CORE_ASSETS = [
  `${BASE}/`,
  `${BASE}/offline.php`,
  `${BASE}/login.php`,
  `${BASE}/assets/css/app.css`,
  `${BASE}/assets/js/app.js`,
  `${BASE}/assets/js/pwa.js`,
  `${BASE}/assets/img/logo.svg`,
  `${BASE}/manifest.php`
];

self.addEventListener('install', (event) => {
  event.waitUntil(
    caches.open(CACHE_NAME).then((cache) => cache.addAll(CORE_ASSETS)).then(() => self.skipWaiting())
  );
});

self.addEventListener('activate', (event) => {
  event.waitUntil(
    caches.keys().then((keys) => Promise.all(keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key)))).then(() => self.clients.claim())
  );
});

self.addEventListener('fetch', (event) => {
  const request = event.request;
  if (request.method !== 'GET') {
    return;
  }

  event.respondWith(
    fetch(request)
      .then((response) => {
        const copy = response.clone();
        caches.open(CACHE_NAME).then((cache) => cache.put(request, copy));
        return response;
      })
      .catch(() => caches.match(request).then((cached) => cached || caches.match(`${BASE}/offline.php`)))
  );
});
