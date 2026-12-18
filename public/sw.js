/*
 * Chat notifications (Web Push). The push itself carries nothing: on each one this asks the site what is new,
 * as whoever is signed in on this browser, and shows it as a system notification with the device's own sound.
 * If a tab of the site is open and in front, that tab already plays its own sound and shows the message.
 */
self.addEventListener('install', () => self.skipWaiting());
self.addEventListener('activate', (event) => event.waitUntil(self.clients.claim()));

self.addEventListener('push', (event) => {
    event.waitUntil((async () => {
        const tabs = await self.clients.matchAll({ type: 'window', includeUncontrolled: true });
        const inFront = tabs.some((c) => c.visibilityState === 'visible' && c.focused);

        let items = [];
        try {
            const res = await fetch('/push/inbox', { credentials: 'include', cache: 'no-store', headers: { Accept: 'application/json' } });
            if (res.ok) items = (await res.json()).items || [];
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
