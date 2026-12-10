const CACHE = 'feedsense-shell-v4';
const SHELL = ['/mobile/app.css?v=11', '/mobile/app.js?v=11', '/mobile/manifest.webmanifest'];

self.addEventListener('install', event => {
    event.waitUntil(caches.open(CACHE).then(cache => cache.addAll(SHELL)).then(() => self.skipWaiting()));
});

self.addEventListener('activate', event => {
    event.waitUntil(caches.keys().then(keys => Promise.all(
        keys.filter(key => key.startsWith('feedsense-shell-') && key !== CACHE).map(key => caches.delete(key))
    )).then(() => self.clients.claim()));
});

self.addEventListener('fetch', event => {
    const request = event.request;
    const url = new URL(request.url);
    if (url.origin !== self.location.origin) return;

    if (request.method === 'POST' && url.pathname === '/logout') {
        event.respondWith(fetch(request).then(async response => {
            if (response.ok) {
                const cache = await caches.open(CACHE);
                await cache.delete('/dashboard');
            }
            return response;
        }));
        return;
    }
    if (request.method !== 'GET') return;

    if (request.mode === 'navigate' && url.pathname === '/dashboard') {
        event.respondWith(fetch(request).then(response => {
            if (response.ok) {
                const copy = response.clone();
                caches.open(CACHE).then(cache => cache.put('/dashboard', copy));
            }
            return response;
        }).catch(async () => (await caches.match('/dashboard')) || Response.error()));
        return;
    }

    if (url.pathname.startsWith('/mobile/')) {
        event.respondWith(fetch(request).then(response => {
            if (response.ok) caches.open(CACHE).then(cache => cache.put(request, response.clone()));
            return response;
        }).catch(async () => (await caches.match(request)) || Response.error()));
    }
});
