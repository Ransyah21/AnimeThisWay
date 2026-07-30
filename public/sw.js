const CACHE_NAME = 'anime-thisway-v1';
const ASSETS = [
    '/',
    '/css/app.css', // Sesuaikan nama file css lu
    '/js/app.js',
    'https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css'
];

// Install: Cache file inti
self.addEventListener('install', (event) => {
    event.waitUntil(caches.open(CACHE_NAME).then(cache => cache.addAll(ASSETS)));
});

// Fetch: Kalau offline, ambil dari cache
self.addEventListener('fetch', (event) => {
    event.respondWith(
        caches.match(event.request).then(response => {
            return response || fetch(event.request).catch(() => {
                // Kalo gagal konek, balikin error halaman offline (opsional)
                return caches.match('/');
            });
        })
    );
});