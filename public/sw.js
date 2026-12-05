
const CACHE_NAME = 'salesly-static-v1';

const STATIC_ASSETS = [
    '/offline.html',
    '/manifest.webmanifest'
];

// Saat service worker dipasang
self.addEventListener('install', event => {
    event.waitUntil(
        caches.open(CACHE_NAME)
            .then(cache => cache.addAll(STATIC_ASSETS))
    );

    self.skipWaiting();
});

// Saat service worker aktif
self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys => {
            return Promise.all(
                keys
                    .filter(key => key !== CACHE_NAME)
                    .map(key => caches.delete(key))
            );
        })
    );

    self.clients.claim();
});

// Mengelola permintaan halaman dan file
self.addEventListener('fetch', event => {
    const request = event.request;
    const url = new URL(request.url);

    // Hanya menangani GET dari domain sendiri
    if (
        request.method !== 'GET' ||
        url.origin !== self.location.origin
    ) {
        return;
    }
    // Navigasi halaman: gunakan server, lalu fallback offline
if (request.mode === 'navigate') {
    event.respondWith(
        fetch(request).catch(() => {
            return caches.match('/offline.html');
        })
    );

    return;
}
    // Jangan menyimpan halaman dinamis atau data pengguna
    if (
        url.pathname.startsWith('/login') ||
        url.pathname.startsWith('/logout') ||
        url.pathname.startsWith('/dashboard') ||
        url.pathname.startsWith('/pos') ||
        url.pathname.startsWith('/transactions') ||
        url.pathname.startsWith('/products') ||
        url.pathname.startsWith('/reports') ||
        url.pathname.startsWith('/settings')
    ) {
        return;
    }

    // Cache hanya file statis
    const isStaticAsset =
        /\.(css|js|png|jpg|jpeg|svg|webp|woff2?)$/i
            .test(url.pathname);

    if (!isStaticAsset) {
        return;
    }

    event.respondWith(
        caches.match(request).then(cached => {
            if (cached) return cached;

            return fetch(request).then(response => {
                if (response.ok) {
                    const copy = response.clone();

                    caches.open(CACHE_NAME).then(cache => {
                        cache.put(request, copy);
                    });
                }

                return response;
            });
        })
    );
});
