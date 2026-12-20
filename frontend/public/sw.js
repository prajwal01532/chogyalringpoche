/*
 * Chat notifications (Web Push). The push itself carries nothing: on each one this asks the site what is new,
 * as whoever is signed in on this browser, and shows it as a system notification with the device's own sound.
 * If a tab of the site is open and in front, that tab already plays its own sound and shows the message.
 *
 * React frontend: the API needs the signed-in user's token ("Authorization: Bearer …"). The app posts
 * { type: 'token', token, api, locale } here (on sign-in / sign-out and when the chat starts); it is kept in
 * Cache Storage so it survives the service worker being stopped and restarted.
 */
const AUTH_CACHE = 'site-sw-auth-v1';
const AUTH_KEY = '/__sw-auth';

async function readAuth() {
    try {
        const res = await (await caches.open(AUTH_CACHE)).match(AUTH_KEY);
        return res ? await res.json() : {};
    } catch (e) { return {}; }
}

async function saveAuth(data) {
    const prev = await readAuth();
    const next = {
        token: data.token || null,
        api: typeof data.api === 'string' ? data.api : (prev.api || ''),
        locale: data.locale || prev.locale || 'en',
    };
    const cache = await caches.open(AUTH_CACHE);
    await cache.put(AUTH_KEY, new Response(JSON.stringify(next), { headers: { 'Content-Type': 'application/json' } }));
}

self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => event.waitUntil(self.clients.claim()));

self.addEventListener('message', (event) => {
    if (event.data && event.data.type === 'token') event.waitUntil(saveAuth(event.data));
});

self.addEventListener('push', (event) => {
    event.waitUntil((async () => {
        const tabs = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        const inFront = tabs.some((c) => c.visibilityState === 'visible' && c.focused);

        let items = [];
        try {
            const auth = await readAuth();
            if (auth.token) {
                const res = await fetch((auth.api || '').replace(/\/$/, '') + '/api/v1/push/inbox', {
                    cache: 'no-store',
                    headers: { Accept: 'application/json', Authorization: 'Bearer ' + auth.token, 'X-Locale': auth.locale || 'en' },
                });
                if (res.ok) items = (await res.json()).items || [];
            }
        } catch (e) {}

        if (inFront) return;
        if (!items.length) {
            // Browsers insist that every push shows something
            if (!(await self.registration.getNotifications()).length) {
                await self.registration.showNotification('Chogyal Rinpoche', { body: 'You have a new message.', icon: '/images/notification-icon.png', tag: 'chat', data: { url: '/' } });
            }
            return;
        }
        for (const it of items) {
            await self.registration.showNotification(it.title, {
                body: it.body,
                icon: it.icon,
                badge: it.icon,
                tag: it.tag,
                renotify: true,
                timestamp: Date.now(),
                data: { url: it.url },
            });
        }
    })());
});

self.addEventListener('notificationclick', (event) => {
    event.notification.close();
    const url = new URL((event.notification.data && event.notification.data.url) || '/', self.location.origin).href;
    event.waitUntil((async () => {
        const tabs = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        const same = tabs.find((c) => c.url.split('#')[0] === url.split('#')[0]);
        if (same) {
            await same.focus();
            same.postMessage({ type: 'open-chat', url });
            return;
        }
        await self.clients.openWindow(url);
    })());
});
