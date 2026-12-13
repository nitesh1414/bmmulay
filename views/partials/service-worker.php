/* B M Mulay & Co. — service worker (generated) */
const VERSION = 'bmm-<?= e($version) ?>';
const BASE = <?= json_encode(site_base_path(), JSON_UNESCAPED_SLASHES) ?>;
const PRECACHE = <?= json_encode($precache, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) ?>;
const OFFLINE = <?= json_encode($offline, JSON_UNESCAPED_SLASHES) ?>;
const STATIC_CACHE = VERSION + '-static';
const PAGE_CACHE = VERSION + '-pages';
const IMAGE_CACHE = VERSION + '-images';
const MAX_PAGES = 40;

self.addEventListener('install', (event) => {
  event.waitUntil((async () => {
    const cache = await caches.open(STATIC_CACHE);
    await Promise.allSettled(PRECACHE.map((url) => cache.add(new Request(url, { cache: 'reload' }))));
    await self.skipWaiting();
  })());
});

self.addEventListener('activate', (event) => {
  event.waitUntil((async () => {
    const keys = await caches.keys();
    await Promise.all(keys.filter((key) => !key.startsWith(VERSION)).map((key) => caches.delete(key)));
    await self.clients.claim();
  })());
});

self.addEventListener('message', (event) => {
  if (event.data === 'skipWaiting') self.skipWaiting();
});

const isNavigation = (request) => request.mode === 'navigate' ||
  (request.method === 'GET' && request.headers.get('accept')?.includes('text/html'));

async function trimCache(name, max) {
  const cache = await caches.open(name);
  const keys = await cache.keys();
  if (keys.length <= max) return;
  await Promise.all(keys.slice(0, keys.length - max).map((key) => cache.delete(key)));
}

// Network-first for pages, falling back to cache, then the offline page.
async function handleNavigation(request) {
  try {
    const response = await fetch(request);
    if (response && response.ok) {
      const cache = await caches.open(PAGE_CACHE);
      cache.put(request, response.clone());
      trimCache(PAGE_CACHE, MAX_PAGES);
    }
    return response;
  } catch (error) {
    const cached = await caches.match(request, { ignoreSearch: true });
    if (cached) return cached;
    const offline = await caches.match(OFFLINE.offline);
    if (offline) return offline;
    return new Response(
      '<!doctype html><meta name="viewport" content="width=device-width"><body style="font-family:system-ui;padding:12vh 24px;text-align:center;color:#0A2540">'
      + '<h1 style="font-size:20px">You are offline</h1><p>Reconnect and reload this page.</p></body>',
      { status: 200, headers: { 'Content-Type': 'text/html; charset=utf-8' } }
    );
  }
}

// Stale-while-revalidate for styles, scripts and fonts.
async function handleStatic(request) {
  const cache = await caches.open(STATIC_CACHE);
  const cached = await cache.match(request, { ignoreSearch: true });
  const network = fetch(request).then((response) => {
    if (response && response.ok) cache.put(request, response.clone());
    return response;
  }).catch(() => null);
  return cached || (await network) || Response.error();
}

// Cache-first with a size cap for images.
async function handleImage(request) {
  const cache = await caches.open(IMAGE_CACHE);
  const cached = await cache.match(request);
  if (cached) return cached;
  try {
    const response = await fetch(request);
    if (response && (response.ok || response.type === 'opaque')) {
      cache.put(request, response.clone());
      trimCache(IMAGE_CACHE, 80);
    }
    return response;
  } catch (error) {
    return caches.match(OFFLINE.offline);
  }
}

self.addEventListener('fetch', (event) => {
  const { request } = event;
  if (request.method !== 'GET') return;

  const url = new URL(request.url);
  if (url.origin !== self.location.origin) return;               // let cross-origin pass through
  if (url.pathname.startsWith(BASE + '/admin') || url.pathname === BASE + '/sw.js') return;
  if (url.searchParams.has('no-sw')) return;

  event.respondWith((async () => {
    if (isNavigation(request)) return handleNavigation(request);
    if (/\.(css|js|woff2?|ttf)$/i.test(url.pathname)) return handleStatic(request);
    if (/\.(png|jpe?g|webp|avif|svg|gif|ico)$/i.test(url.pathname)) return handleImage(request);
    try {
      return await fetch(request);
    } catch (error) {
      return (await caches.match(request)) || Response.error();
    }
  })());
});
