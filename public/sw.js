const CACHE_NAME = 'griya-v1';

self.addEventListener('install', event => {
    self.skipWaiting();
});

self.addEventListener('activate', event => {
    event.waitUntil(clients.claim());
});

self.addEventListener('fetch', event => {
    // Hanya cache GET requests, skip POST/PATCH/DELETE
    if (event.request.method !== 'GET') return;
    event.respondWith(fetch(event.request));
});
