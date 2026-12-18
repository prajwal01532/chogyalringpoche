{{-- New-message sound + phone/computer notifications, shared by the user chat box and the admin panel.
     window.siteSound.play(loud)   a short two-note "pop"
     window.sitePush.state()       'unsupported' | 'insecure' | 'denied' | 'default' | 'granted'
     window.sitePush.enable()      asks permission, then registers this browser for Web Push (public/sw.js)
     window.sitePush.show(...)     a system notification from an open (hidden) tab, when push is not set up --}}
@once
@php
    $sitePushConfig = [
        'key' => \App\Support\WebPush::publicKey(),
        'subscribe' => route('push.subscribe'),
        'csrf' => csrf_token(),
        'who' => 's' . auth('student')->id() . 'a' . auth('web')->id(),
    ];
@endphp
<script>
(() => {
    if (window.siteSound) return;
    const cfg0 = {{ \Illuminate\Support\Js::from(['soundUrl' => file_exists(public_path('sounds/new-message.mp3')) ? asset('sounds/new-message.mp3') . '?v=' . filemtime(public_path('sounds/new-message.mp3')) : null]) }};

    // ---- sound ------------------------------------------------------------------------------------------
    // Built once as a small WAV and played with a plain <audio>: that is what browsers allow most readily.
    // They still keep a page silent until the person has clicked, tapped or typed on the site once.
    // A gentle two-note chime (soft attack, slow fade). A sound file saved as public/sounds/new-message.mp3
    // is used instead when it exists.
    const wav = (() => {
        const rate = 44100, len = Math.floor(rate * 1.1), data = new Float32Array(len);
        [[880, 0, 0.9], [1318.5, 0.14, 0.95]].forEach(([f, at, dur]) => {
            const s0 = Math.floor(at * rate), n = Math.floor(dur * rate);
            for (let i = 0; i < n && s0 + i < len; i++) {
                const t = i / rate;
                const env = Math.min(1, t / 0.012) * Math.exp(-t * 5.5);          // soft start, long gentle fade
                const tone = Math.sin(2 * Math.PI * f * t)
                    + 0.18 * Math.sin(2 * Math.PI * f * 2 * t) * Math.exp(-t * 14) // a touch of "glass" that fades fast
                    + 0.06 * Math.sin(2 * Math.PI * f * 3 * t) * Math.exp(-t * 20);
                data[s0 + i] += tone * env * 0.32;
            }
        });
        const pcm = Int16Array.from(data, v => Math.max(-32767, Math.min(32767, v * 32767)));
        const buf = new ArrayBuffer(44 + len * 2), dv = new DataView(buf);
        const str = (o, s) => [...s].forEach((c, i) => dv.setUint8(o + i, c.charCodeAt(0)));
        str(0, 'RIFF'); dv.setUint32(4, 36 + len * 2, true); str(8, 'WAVEfmt ');
        dv.setUint32(16, 16, true); dv.setUint16(20, 1, true); dv.setUint16(22, 1, true);
        dv.setUint32(24, rate, true); dv.setUint32(28, rate * 2, true); dv.setUint16(32, 2, true); dv.setUint16(34, 16, true);
        str(36, 'data'); dv.setUint32(40, len * 2, true);
        new Int16Array(buf, 44).set(pcm);
        return URL.createObjectURL(new Blob([buf], { type: 'audio/wav' }));
    })();
    const player = new Audio(cfg0.soundUrl || wav);
    player.addEventListener('error', () => { if (player.src !== wav) player.src = wav; }); // file missing or unplayable
    player.preload = 'auto';
    let unlocked = false;
    const unlock = () => {
        if (unlocked) return;
        // iOS/Safari: an element that has played once (even muted) may play later without a tap
        player.muted = true;
        const p = player.play();
        const done = () => { player.pause(); player.currentTime = 0; player.muted = false; };
        if (p && p.then) p.then(() => { unlocked = true; done(); }).catch(done); else { unlocked = true; done(); }
    };
    ['pointerdown', 'keydown', 'touchend'].forEach(ev => window.addEventListener(ev, unlock, { capture: true, passive: true }));

    window.siteSound = {
        play(loud = true) {
            try {
                player.pause();
                player.currentTime = 0;
                player.muted = false;
                player.volume = loud ? 0.8 : 0.45;
                const p = player.play();
                if (p && p.catch) p.catch(() => {});
            } catch (e) {}
        },
        get ready() { return unlocked; },
    };
    window.chatSound = window.siteSound; // older name

    // ---- notifications ----------------------------------------------------------------------------------
    const cfg = {{ \Illuminate\Support\Js::from($sitePushConfig) }};
    const supported = 'serviceWorker' in navigator && 'PushManager' in window && 'Notification' in window;
    const b64 = (s) => { const p = '='.repeat((4 - s.length % 4) % 4), raw = atob((s + p).replace(/-/g, '+').replace(/_/g, '/')); return Uint8Array.from(raw, c => c.charCodeAt(0)); };
    let reg = null;
    const registration = async () => reg || (reg = await navigator.serviceWorker.register('/sw.js'));

    const subscribe = async () => {
        const r = await registration();
        let sub = await r.pushManager.getSubscription();
        if (!sub) sub = await r.pushManager.subscribe({ userVisibleOnly: true, applicationServerKey: b64(cfg.key) });
        const res = await fetch(cfg.subscribe, {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': cfg.csrf, 'X-Requested-With': 'XMLHttpRequest' },
            body: JSON.stringify(sub.toJSON()),
        });
        if (!res.ok) throw new Error('subscribe ' + res.status);
        localStorage.setItem('sitePushOn', '1');
        return true;
    };

    window.sitePush = {
        state() {
            if (!window.isSecureContext) return 'insecure';
            if (!supported) return 'unsupported';
            return Notification.permission; // default | granted | denied
        },
        get on() { return this.state() === 'granted' && localStorage.getItem('sitePushOn') === '1'; },
        async enable() {
            if (this.state() === 'insecure' || this.state() === 'unsupported') return this.state();
            const answer = await Notification.requestPermission();
            if (answer !== 'granted') return answer;
            // The browser's push service sometimes fails the very first time: try again once
            try { await subscribe(); } catch (e) {
                await new Promise(r => setTimeout(r, 1500));
                try { await subscribe(); } catch (e2) { console.warn('Notifications: could not subscribe: ' + (e2 && e2.message || e2)); localStorage.removeItem('sitePushOn'); }
            }
            window.dispatchEvent(new CustomEvent('site-push-changed'));
            return 'granted';
        },
        // A notification from this (hidden) tab — for browsers where push could not be set up
        async show(title, body, url, tag) {
            if (this.state() !== 'granted' || this.on) return;
            try {
                const r = await registration();
                await r.showNotification(title, { body, icon: '/images/notification-icon.png', tag, renotify: true, data: { url } });
            } catch (e) {
                try { const n = new Notification(title, { body, icon: '/images/notification-icon.png', tag }); n.onclick = () => { window.focus(); location.href = url; }; } catch (e2) {}
            }
        },
    };

    if (supported && window.isSecureContext) {
        // Already allowed: keep this browser registered for whoever is signed in now (once per visit)
        if (Notification.permission === 'granted' && sessionStorage.getItem('sitePushSynced') !== cfg.who) {
            subscribe().then(() => sessionStorage.setItem('sitePushSynced', cfg.who)).catch(() => localStorage.removeItem('sitePushOn'));
        } else if (Notification.permission !== 'granted') {
            localStorage.removeItem('sitePushOn');
        }
        // A click on a notification while this tab is open: open the chat here
        navigator.serviceWorker.addEventListener('message', (e) => {
            if (e.data && e.data.type === 'open-chat') {
                if (e.data.url && e.data.url.split('#')[0] !== location.href.split('#')[0]) { location.href = e.data.url; return; }
                window.dispatchEvent(new CustomEvent('open-chat'));
            }
        });
    }
})();
</script>
@endonce
