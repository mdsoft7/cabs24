// =============================================
// Cabs24 Service Worker - PWA Support
// =============================================

const CACHE_NAME = 'cabs24-v1';
const OFFLINE_URL = '/offline.html';

// Assets to pre-cache on install
const PRECACHE_ASSETS = [
  '/',
  '/offline.html',
  '/cabx/style.css',
  '/cabx/script.js',
  '/manifest.json',
  '/pwa/icon-192x192.png',
  '/pwa/icon-512x512.png'
];

// Install event - cache core assets
self.addEventListener('install', event => {
  event.waitUntil(
    caches.open(CACHE_NAME)
      .then(cache => cache.addAll(PRECACHE_ASSETS))
      .then(() => self.skipWaiting())
  );
});

// Activate event - clean up old caches
self.addEventListener('activate', event => {
  event.waitUntil(
    caches.keys().then(cacheNames => {
      return Promise.all(
        cacheNames
          .filter(name => name !== CACHE_NAME)
          .map(name => caches.delete(name))
      );
    }).then(() => self.clients.claim())
  );
});

// Fetch event - network-first with cache fallback
self.addEventListener('fetch', event => {
  const { request } = event;

  // Skip non-GET requests
  if (request.method !== 'GET') return;

  // Skip Chrome extensions, dev tools, etc.
  if (!request.url.startsWith('http')) return;

  // Skip API/AJAX requests (let them fail naturally)
  if (request.url.includes('/api/') || request.headers.get('X-Requested-With') === 'XMLHttpRequest') {
    return;
  }

  // For navigation requests - network first, offline fallback
  if (request.mode === 'navigate') {
    event.respondWith(
      fetch(request)
        .then(response => {
          // Clone and cache successful responses
          const cloned = response.clone();
          caches.open(CACHE_NAME).then(cache => cache.put(request, cloned));
          return response;
        })
        .catch(() => {
          return caches.match(request)
            .then(cached => cached || caches.match(OFFLINE_URL));
        })
    );
    return;
  }

  // For static assets - cache first, network fallback
  if (request.url.match(/\.(css|js|png|jpg|jpeg|gif|svg|ico|woff2?|ttf|eot)$/)) {
    event.respondWith(
      caches.match(request)
        .then(cached => {
          if (cached) {
            // Return cache but also update in background
            fetch(request).then(response => {
              caches.open(CACHE_NAME).then(cache => cache.put(request, response));
            }).catch(() => {});
            return cached;
          }
          return fetch(request).then(response => {
            const cloned = response.clone();
            caches.open(CACHE_NAME).then(cache => cache.put(request, cloned));
            return response;
          });
        })
    );
    return;
  }

  // For everything else - network first
  event.respondWith(
    fetch(request)
      .then(response => {
        const cloned = response.clone();
        caches.open(CACHE_NAME).then(cache => cache.put(request, cloned));
        return response;
      })
      .catch(() => caches.match(request))
  );
});

// Push notification support (for future use)
self.addEventListener('push', event => {
  const data = event.data ? event.data.json() : {};
  const title = data.title || 'Cabs24';
  const options = {
    body: data.body || 'You have a new notification',
    icon: '/pwa/icon-192x192.png',
    badge: '/pwa/icon-72x72.png',
    vibrate: [100, 50, 100],
    data: { url: data.url || '/' }
  };
  event.waitUntil(self.registration.showNotification(title, options));
});

// Notification click
self.addEventListener('notificationclick', event => {
  event.notification.close();
  event.waitUntil(
    clients.openWindow(event.notification.data.url || '/')
  );
});
