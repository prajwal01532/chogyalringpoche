{{-- Voice messages and audio for both chat screens (the user's chat box and the admin Chats page):
     a Messenger-style player (play / pause / replay, tap the wave to jump) and a microphone recorder.
     Include once per page, before the chat markup. --}}
<script>
(() => {
    if (window.chatVoicePlayer) return;

    const fmt = (s) => { s = Math.max(0, Math.round(s || 0)); return Math.floor(s / 60) + ':' + String(s % 60).padStart(2, '0'); };
    window.chatVoiceFmt = fmt;

    // A fixed "waveform" per file (the same bars every time for the same URL)
    const bars = (seed, n) => {
        let h = 0; for (const c of String(seed)) h = (h * 31 + c.charCodeAt(0)) >>> 0;
        return Array.from({ length: n }, (_, i) => { h = (h * 1103515245 + 12345) >>> 0; return 6 + ((h >>> 16) % 15) + (i % 7 === 3 ? 3 : 0); });
    };

    // x-data="chatVoicePlayer(url, knownSeconds)"
    window.chatVoicePlayer = function (url, known) {
        const a = new Audio(); // kept out of Alpine's reactive data on purpose
        let onOther = null, fixing = false;
        return {
            playing: false, cur: 0, dur: Number(known) || 0, bars: bars(url, 26), failed: false,
            init() {
                a.preload = 'metadata';
                a.src = url;
                const setDur = () => { if (isFinite(a.duration) && a.duration > 0) this.dur = a.duration; };
                a.addEventListener('loadedmetadata', () => {
                    setDur();
                    // Recorded WebM has no length in it: ask the browser to work it out (then back to the start)
                    if (!isFinite(a.duration)) { fixing = true; a.currentTime = 1e101; }
                });
                a.addEventListener('durationchange', setDur);
                a.addEventListener('timeupdate', () => {
                    if (fixing) { fixing = false; a.currentTime = 0; setDur(); return; }
                    this.cur = a.currentTime;
                });
                a.addEventListener('play', () => { this.playing = true; });
                a.addEventListener('pause', () => { this.playing = false; });
                a.addEventListener('ended', () => { this.playing = false; this.cur = 0; a.currentTime = 0; }); // ready to replay
                a.addEventListener('error', () => { this.failed = true; this.playing = false; });
                onOther = (e) => { if (e.detail !== a && !a.paused) a.pause(); };
                window.addEventListener('chat-audio-play', onOther); // only one plays at a time
            },
            destroy() { a.pause(); if (onOther) window.removeEventListener('chat-audio-play', onOther); },
            toggle() {
                if (a.paused) {
                    window.dispatchEvent(new CustomEvent('chat-audio-play', { detail: a }));
                    a.play().catch(() => { this.failed = true; });
                } else a.pause();
            },
            seek(e) {
                const r = e.currentTarget.getBoundingClientRect();
                const f = Math.min(1, Math.max(0, (e.clientX - r.left) / r.width));
                if (!this.dur) return;
                try { a.currentTime = f * this.dur; this.cur = a.currentTime; } catch (x) {}
                if (a.paused) this.toggle();
            },
            get pct() { return this.dur ? Math.min(100, (this.cur / this.dur) * 100) : 0; },
            get label() { return (this.playing || this.cur > 0) ? fmt(this.cur) : (this.dur ? fmt(this.dur) : '0:00'); },
        };
    };

    // Why the microphone can't be used: 'insecure' (http page), 'denied', 'missing', 'busy' or 'unsupported'
    window.chatMicProblem = function (err) {
        if (!window.isSecureContext) return 'insecure';
        if (!err) return (navigator.mediaDevices && navigator.mediaDevices.getUserMedia && window.MediaRecorder) ? null : 'unsupported';
        const name = err.name || '';
        if (name === 'NotAllowedError' || name === 'SecurityError' || name === 'PermissionDeniedError') return 'denied';
        if (name === 'NotFoundError' || name === 'OverconstrainedError' || name === 'DevicesNotFoundError') return 'missing';
        if (name === 'NotReadableError' || name === 'AbortError' || name === 'TrackStartError') return 'busy';
        return 'denied';
    };

    // The microphone: start() asks for permission, stop() gives back { file, duration }
    window.chatVoiceRecorder = function () {
        let rec = null, stream = null, chunks = [], started = 0, timer = null, mime = '';
        const cleanup = () => {
            clearInterval(timer); timer = null;
            if (stream) stream.getTracks().forEach(t => t.stop());
            rec = null; stream = null;
        };
        return {
            supported: !!(navigator.mediaDevices && navigator.mediaDevices.getUserMedia && window.MediaRecorder),
            async start(onTick) {
                stream = await navigator.mediaDevices.getUserMedia({ audio: true });
                mime = ['audio/webm;codecs=opus', 'audio/webm', 'audio/mp4', 'audio/ogg;codecs=opus'].find(t => MediaRecorder.isTypeSupported(t)) || '';
                rec = new MediaRecorder(stream, mime ? { mimeType: mime } : {});
                chunks = [];
                rec.ondataavailable = (e) => { if (e.data && e.data.size) chunks.push(e.data); };
                rec.start(250);
                started = Date.now();
                timer = setInterval(() => onTick && onTick((Date.now() - started) / 1000), 200);
            },
            stop() {
                return new Promise((resolve) => {
                    if (!rec) return resolve(null);
                    const secs = (Date.now() - started) / 1000;
                    rec.onstop = () => {
                        const type = (rec && rec.mimeType) || mime || 'audio/webm';
                        const ext = type.includes('mp4') ? 'm4a' : (type.includes('ogg') ? 'ogg' : 'webm');
                        const blob = new Blob(chunks, { type: type.split(';')[0] });
                        cleanup();
                        resolve({ file: new File([blob], 'voice-message.' + ext, { type: type.split(';')[0] }), duration: Math.max(1, Math.round(secs)) });
                    };
                    rec.stop();
                });
            },
            cancel() {
                if (rec && rec.state !== 'inactive') { rec.onstop = null; try { rec.stop(); } catch (e) {} }
                cleanup();
            },
        };
    };
})();
</script>

<style>
    /* Voice / audio player (pill), like Messenger */
    .vp { display: inline-flex; align-items: center; gap: 10px; width: 230px; max-width: 100%; padding: 8px 12px 8px 8px; border-radius: 18px; background: #F1ECE5; color: #2C2520; }
    .is-mine .vp { background: #D87C2E; color: #fff; }
    .vp-btn { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; padding: 0; border: 0; border-radius: 9999px; background: #fff; color: #D87C2E; cursor: pointer; box-shadow: 0 1px 3px rgba(44,37,32,0.15); }
    .vp-btn:hover { transform: scale(1.06); }
    .vp-wave { flex: 1; min-width: 0; height: 28px; display: flex; align-items: center; gap: 2px; cursor: pointer; }
    .vp-wave i { flex: 1; min-width: 2px; max-width: 4px; border-radius: 2px; background: currentColor; opacity: 0.35; transition: opacity 0.15s ease; }
    .vp-wave i.on { opacity: 1; }
    .vp-time { flex: none; min-width: 32px; text-align: right; font-size: 12px; font-variant-numeric: tabular-nums; opacity: 0.9; }
    .vp-name { display: block; max-width: 230px; margin-top: 3px; padding: 0 6px; font-size: 11px; color: #8A7860; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .is-mine .vp-name { margin-left: auto; text-align: right; }
    .vp.is-failed { opacity: 0.7; }
    /* Recording bar */
    .vrec { display: flex; align-items: center; gap: 8px; flex: 1; min-width: 0; height: 38px; padding: 0 6px 0 4px; border-radius: 20px; background: #FDECEA; color: #2C2520; }
    .vrec-cancel { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 30px; height: 30px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #8A7860; cursor: pointer; }
    .vrec-cancel:hover { background: rgba(0,0,0,0.06); }
    .vrec-dot { flex: none; width: 10px; height: 10px; border-radius: 9999px; background: #D33A2C; animation: vrec-pulse 1.2s ease-in-out infinite; }
    @keyframes vrec-pulse { 0%, 100% { opacity: 1; transform: scale(1); } 50% { opacity: 0.35; transform: scale(0.8); } }
    .vrec-time { font-size: 13px; font-weight: 600; font-variant-numeric: tabular-nums; }
    .vrec-label { flex: 1; min-width: 0; font-size: 12px; color: #8A7860; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .vrec-mic { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #D87C2E; cursor: pointer; }
    .vrec-mic:hover { background: #FAF3EA; }
</style>
