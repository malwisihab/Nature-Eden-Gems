const CACHE_NAME = 'nature-eden-static-v1';
const PRECACHE_URLS = [
    '/offline.html',
    '/css/sultan.css',
    '/js/tailwind-config.js',
    '/js/alerts.js',
    '/js/animations.js',
    '/images/logo-sultan.jpeg',
    '/images/pwa-192.png',
    '/images/pwa-512.png',
];

self.addEventListener('install', (event) => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then((cache) => cache.addAll(PRECACHE_URLS))
            .then(() => self.skipWaiting())
    );
});

self.addEventListener('activate', (event) => {
    event.waitUntil(
        caches.keys().then((keys) =>
            Promise.all(
                keys.filter((key) => key !== CACHE_NAME).map((key) => caches.delete(key))
            )
        ).then(() => self.clients.claim())
    );
});

self.addEventListener('fetch', (event) => {
    const req = event.request;
    if (req.method !== 'GET') return;

    const url = new URL(req.url);
    if (url.origin !== self.location.origin) return;

    // Navigasi halaman HTML selalu ambil dari server (cegah harga bid lama / error 419 CSRF)
    if (req.mode === 'navigate') {
        event.respondWith(
            fetch(req).catch(() => caches.match('/offline.html'))
        );
        return;
    }

    // Asset statis di cache-kan
    if (PRECACHE_URLS.includes(url.pathname)) {
        event.respondWith(
            caches.match(req).then((cached) => {
                const fetched = fetch(req).then((res) => {
                    if (res && res.ok) {
                        const copy = res.clone();
                        caches.open(CACHE_NAME).then((c) => c.put(req, copy));
                    }
                    return res;
                }).catch(() => cached);
                return cached || fetched;
            })
        );
    }
});