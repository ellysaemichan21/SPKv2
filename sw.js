// sw.js — VOTE.HUB Service Worker
const CACHE_NAME = 'votehub-v1';
const STATIC_ASSETS = [
    '/spk/index.php',
    '/spk/login.php',
    '/spk/panduan.php',
];

self.addEventListener('install', event => {
    self.skipWaiting();
});

self.addEventListener('activate', event => {
    event.waitUntil(
        caches.keys().then(keys =>
            Promise.all(keys.filter(k => k !== CACHE_NAME).map(k => caches.delete(k)))
        )
    );
    self.clients.claim();
});

// Network-first strategy for PHP pages
self.addEventListener('fetch', event => {
    if (event.request.method !== 'GET') return;
    
    const url = new URL(event.request.url);
    // Only cache same-origin requests
    if (url.origin !== self.location.origin) return;
    
    event.respondWith(
        fetch(event.request)
            .catch(() => caches.match(event.request))
    );
});
