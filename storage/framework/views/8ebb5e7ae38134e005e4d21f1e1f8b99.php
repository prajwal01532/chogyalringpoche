
<?php
    $chatConfig = [
        'urls' => [
            'list' => route('student.chat'),
            'send' => route('student.chat.store'),
            'read' => route('student.chat.read'),
            'typing' => route('student.chat.typing'),
            'react' => route('student.chat.react', ['message' => '__ID__']),
            'remove' => route('student.chat.remove', ['message' => '__ID__']),
            'unsend' => route('student.chat.unsend', ['message' => '__ID__']),
        ],
        'reactions' => \App\Models\ChatMessage::REACTIONS,
        'maxFileKb' => \App\Models\ChatMessage::ATTACHMENT_MAX_KB,
        'fileTypes' => \App\Models\ChatMessage::ATTACHMENT_TYPES,
        'voiceMax' => \App\Models\ChatMessage::VOICE_MAX_SECONDS,
        'csrf' => csrf_token(),
        'unread' => $unreadCount ?? (auth('student')->user()?->chatMessages()->unreadByStudent()->count() ?? 0),
        'notifyTitle' => __('site.chat.notify_title'),
        'notifyUrl' => route('student.courses') . '#messages',
        'maxLength' => \App\Models\ChatMessage::MAX_LENGTH,
        'locale' => app()->getLocale() === 'zh' ? 'zh-CN' : 'en-US',
        't' => [
            'today' => __('site.chat.today'),
            'yesterday' => __('site.chat.yesterday'),
            'sent' => __('site.chat.sent'),
            'seen' => __('site.chat.seen'),
            'sending' => __('site.chat.sending'),
            'failed' => __('site.chat.failed'),
            'lets_talk' => __('site.chat.lets_talk'),
            'you_unsent' => __('site.chat.you_unsent'),
            'they_unsent' => __('site.chat.they_unsent'),
            'original_unsent' => __('site.chat.original_unsent'),
            'you_replied' => __('site.chat.you_replied'),
            'you_replied_self' => __('site.chat.you_replied_self'),
            'they_replied' => __('site.chat.they_replied'),
            'they_replied_self' => __('site.chat.they_replied_self'),
            'replying_to_them' => __('site.chat.replying_to_them'),
            'replying_to_self' => __('site.chat.replying_to_self'),
            'photo' => __('site.chat.photo'),
            'video' => __('site.chat.video'),
            'file_too_big' => __('site.chat.file_too_big'),
            'file_type' => __('site.chat.file_type'),
            'voice_message' => __('site.chat.voice_message'),
            'audio' => __('site.chat.audio'),
            'mic_denied' => __('site.chat.mic_denied'),
            'mic_unsupported' => __('site.chat.mic_unsupported'),
            'mic_insecure' => __('site.chat.mic_insecure'),
            'mic_missing' => __('site.chat.mic_missing'),
            'mic_busy' => __('site.chat.mic_busy'),
        ],
    ];
?>
<?php echo $__env->make('partials.chat-voice', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php echo $__env->make('partials.site-push', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<script>
window.studentChat = function (cfg) {
    const DAY = 86400000, GROUP_GAP = 10 * 60 * 1000;
    const dayStart = (d) => new Date(d.getFullYear(), d.getMonth(), d.getDate()).getTime();

    return {
        open: false, loading: true, loaded: false, sending: false,
        messages: [], draft: '', unread: cfg.unread, t: cfg.t, maxLength: cfg.maxLength,
        lastId: 0, timer: null, tempId: 0,
        theyTyping: false, lastPing: 0,
        preview: null, previewTimer: null, bump: false, baseTitle: document.title,
        hello: '', helloDone: false,
        cursor: null, replyTo: null, active: null, pop: null, dialog: null, reactions: cfg.reactions,
        files: [], fileError: '', accept: cfg.fileTypes.map(e => '.' + e).join(','),
        recording: false, recSecs: 0, recorder: null,
        pushState: window.sitePush ? window.sitePush.state() : 'unsupported',
        pushLater: localStorage.getItem('chatNotifyLater') === '1',
        soundOn: localStorage.getItem('chatSound') !== 'off',
        cleared: null,

        init() {
            this.typeHello();
            this.load(true).then(() => this.schedule());
            this.$watch('unread', (n, old) => {
                document.title = (n > 0 ? '(' + n + ') ' : '') + this.baseTitle;
                if (n > old) { this.bump = false; this.$nextTick(() => { this.bump = true; setTimeout(() => this.bump = false, 700); }); }
            });
            document.title = (this.unread > 0 ? '(' + this.unread + ') ' : '') + this.baseTitle;
            window.addEventListener('open-chat', () => this.show());
            document.addEventListener('visibilitychange', () => { if (!document.hidden) { this.poll(); this.schedule(); } });
            if (location.hash === '#messages') this.show();
            this.$watch('theyTyping', (v) => { if (v) this.scrollDown(); });
            window.addEventListener('pagehide', () => this.stopTyping(true));
            window.addEventListener('site-push-changed', () => this.pushState = window.sitePush.state());
        },

        // ---- "turn on notifications" (phone/computer notifications, even when the site is closed) --------
        get askPush() { return this.pushState === 'default' && !this.pushLater; },
        async enablePush() { this.pushState = await window.sitePush.enable(); },
        pushNotNow() { this.pushLater = true; localStorage.setItem('chatNotifyLater', '1'); },
        toggleSound() {
            this.soundOn = !this.soundOn;
            localStorage.setItem('chatSound', this.soundOn ? 'on' : 'off');
            if (this.soundOn) window.siteSound.play(false); // a sample, so they know what it sounds like
        },

        // ---- loading -------------------------------------------------------------
        async request(url, options = {}) {
            const res = await fetch(url, {
                credentials: 'same-origin',
                ...options,
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': cfg.csrf, ...(options.headers || {}) },
            });
            if (!res.ok) {
                let msg = '';
                if (res.status === 413) msg = this.t.file_too_big;
                else { try { const d = await res.json(); msg = (d.errors && Object.values(d.errors)[0][0]) || d.message || ''; } catch (e) {} }
                const err = new Error(msg || String(res.status)); err.status = res.status; err.userMessage = msg; throw err;
            }
            return res.json();
        },
        async load(quiet = false) {
            if (!quiet) this.loading = true;
            try {
                const data = await this.request(cfg.urls.list);
                this.messages = data.messages;
                this.cursor = data.cursor;
                this.cleared = data.cleared || null;
                this.unread = data.unread;
                this.lastId = this.messages.length ? this.messages[this.messages.length - 1].id : 0;
                this.loaded = true;
            } catch (e) {} finally { this.loading = false; }
            this.scrollDown();
        },
        async poll() {
            if (!this.loaded) { await this.load(!this.open); return; }
            try {
                const data = await this.request(cfg.urls.list + '?after=' + this.lastId + (this.cursor ? '&since=' + encodeURIComponent(this.cursor) : ''));
                // Rinpoche's team cleared this chat: start fresh, like a new conversation
                if ((data.cleared || null) !== this.cleared) {
                    this.replyTo = null; this.pop = null; this.dialog = null; this.active = null;
                    this.closePreview();
                    await this.load(true);
                    return;
                }
                this.cursor = data.cursor;
                this.applyChanges(data.changed || []);
                const known = new Set(this.messages.map(m => m.id));
                const fresh = data.messages.filter(m => !known.has(m.id));
                if (fresh.length) {
                    this.messages.push(...fresh);
                    this.lastId = fresh[fresh.length - 1].id;
                    this.scrollDown();
                    const incoming = fresh.filter(m => !m.mine);
                    if (incoming.length) this.notify(incoming[incoming.length - 1]); // sound every time; pop-up when closed
                }
                this.unread = data.unread;
                this.theyTyping = !!data.typing;
                if (this.open && this.unread) this.markRead();
            } catch (e) {}
        },
        // Older messages that changed elsewhere: a reaction, an unsend, a removal, "Seen"
        applyChanges(changed) {
            changed.forEach((c) => {
                const i = this.messages.findIndex(m => m.id === c.id);
                if (i === -1) return;
                if (c.removed) this.messages.splice(i, 1);
                else this.messages.splice(i, 1, c);
            });
        },
        schedule() {
            clearTimeout(this.timer);
            this.timer = setTimeout(async () => { await this.poll(); this.schedule(); }, document.hidden ? 15000 : (this.open ? 1500 : 4000));
        },

        // ---- open / close ----------------------------------------------------------
        async show() {
            this.open = true;
            this.closePreview();
            if (!this.loaded) await this.load(); else this.scrollDown();
            this.markRead();
            this.schedule();
            this.$nextTick(() => this.$refs.input && this.$refs.input.focus());
        },
        hide() { this.open = false; this.stopTyping(); this.cancelVoice(); this.schedule(); },

        // ---- new message from Rinpoche: Messenger-style pop-up + sound ----------------------
        notify(m) {
            if (!this.open) {
                this.preview = { body: m.unsent ? this.t.they_unsent : this.snippet(m) };
                clearTimeout(this.previewTimer);
                this.previewTimer = setTimeout(() => this.closePreview(), 9000);
            }
            if (this.soundOn) window.siteSound.play(!this.open || document.hidden);
            // Tab in the background and no push set up: a system notification from here
            if (document.hidden) window.sitePush.show(cfg.notifyTitle, m.unsent ? this.t.they_unsent : this.snippet(m), cfg.notifyUrl, 'chat-user');
        },
        // "Let's talk" above the button: types itself out, waits, erases, again — forever
        typeHello() {
            const text = this.t.lets_talk;
            if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) { this.hello = text; this.helloDone = true; return; }
            let i = 0, dir = 1;
            const step = () => {
                i += dir;
                this.hello = text.slice(0, i);
                this.helloDone = i === text.length;
                let wait = dir > 0 ? 90 + Math.random() * 70 : 45;
                if (i === text.length) { dir = -1; wait = 2600; }
                else if (i === 0) { dir = 1; wait = 900; }
                setTimeout(step, wait);
            };
            setTimeout(step, 1200);
        },
        closePreview() { this.preview = null; clearTimeout(this.previewTimer); },
        // ---- typing indicator (Rinpoche's team sees "Typing…") -------------------------------
        typingPing() {
            if (!this.draft.trim()) return this.stopTyping();
            if (Date.now() - this.lastPing < 2500) return;
            this.lastPing = Date.now();
            this.request(cfg.urls.typing, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ typing: true }) }).catch(() => {});
        },
        stopTyping(leaving = false) {
            if (!this.lastPing) return;
            this.lastPing = 0;
            const body = JSON.stringify({ typing: false, _token: cfg.csrf });
            if (leaving && navigator.sendBeacon) navigator.sendBeacon(cfg.urls.typing, new Blob([body], { type: 'application/json' }));
            else this.request(cfg.urls.typing, { method: 'POST', headers: { 'Content-Type': 'application/json' }, body }).catch(() => {});
        },
        async markRead() {
            if (!this.unread) return;
            this.unread = 0;
            try { await this.request(cfg.urls.read, { method: 'POST' }); } catch (e) {}
        },

        // ---- sending --------------------------------------------------------------
        // Text, files, or both: each file goes as its own message (the text rides along with the first one)
        async send(retry = null) {
            if (retry) return this.deliver(retry);
            const text = this.draft.trim();
            if ((!text && !this.files.length) || text.length > this.maxLength) return;
            const files = this.files.splice(0);
            const r = this.replyTo;
            this.replyTo = null; this.fileError = '';
            this.draft = '';
            this.lastPing = 0; // sending clears "Typing…" on the server
            this.$nextTick(() => this.resize());
            const items = files.length
                ? files.map((f, i) => ({ body: i === 0 ? text : '', upload: f.file, file: { kind: f.kind, name: f.name, size: f.size, url: f.url } }))
                : [{ body: text }];
            const temps = items.map((it, i) => {
                this.messages.push({
                    id: 'tmp' + (++this.tempId), mine: true, body: it.body, file: it.file || null, upload: it.upload || null,
                    at: new Date().toISOString(), read: false, pending: true,
                    replyToId: i === 0 && r ? r.id : null, reply: i === 0 && r ? { id: r.id, mine: r.mine, unsent: false, text: this.snippet(r) } : null,
                });
                return this.messages[this.messages.length - 1]; // Alpine's reactive copy, so status changes show
            });
            this.scrollDown();
            for (const temp of temps) await this.deliver(temp); // one after another, so they keep their order
        },
        async deliver(temp) {
            temp.pending = true; temp.failed = false; temp.error = '';
            try {
                let options;
                if (temp.upload) {
                    const fd = new FormData();
                    fd.append('body', temp.body || '');
                    fd.append('file', temp.upload);
                    if (temp.voice) { fd.append('voice', '1'); fd.append('duration', String(temp.duration || 0)); }
                    if (temp.replyToId) fd.append('reply_to', temp.replyToId);
                    options = { method: 'POST', body: fd };
                } else {
                    options = { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ body: temp.body, reply_to: temp.replyToId || null }) };
                }
                const data = await this.request(cfg.urls.send, options);
                const i = this.messages.indexOf(temp);
                if (i !== -1) this.messages.splice(i, 1, data.message);
                this.lastId = Math.max(this.lastId, data.message.id);
            } catch (e) {
                temp.pending = false; temp.failed = true; temp.error = e.userMessage || '';
            }
        },

        // ---- files: paperclip, paste --------------------------------------------------
        addFiles(list) {
            this.fileError = '';
            [...(list || [])].forEach((file) => {
                const ext = (file.name.split('.').pop() || '').toLowerCase();
                if (!cfg.fileTypes.includes(ext)) { this.fileError = this.t.file_type + ' (' + file.name + ')'; return; }
                if (file.size > cfg.maxFileKb * 1024) { this.fileError = this.t.file_too_big; return; }
                if (this.files.length >= 10) return;
                const kind = /^image\/(jpeg|png|gif|webp)$/.test(file.type) ? 'image'
                    : (/^audio\//.test(file.type) ? 'audio' : (/^video\/(mp4|webm|quicktime)$/.test(file.type) ? 'video' : 'file'));
                this.files.push({ file, name: file.name, size: this.humanSize(file.size), kind, url: URL.createObjectURL(file) });
            });
            this.$nextTick(() => this.$refs.input && this.$refs.input.focus());
        },
        removeFile(i) { const f = this.files.splice(i, 1)[0]; if (f) URL.revokeObjectURL(f.url); },
        paste(e) {
            const files = [...(e.clipboardData ? e.clipboardData.files : [])];
            if (files.length) { e.preventDefault(); this.addFiles(files); }
        },
        humanSize(b) { return b >= 1048576 ? (b / 1048576).toFixed(1) + ' MB' : (b >= 1024 ? Math.round(b / 1024) + ' KB' : b + ' B'); },
        // Web links in a message become clickable; everything else stays plain text
        linkify(text) {
            const esc = (s) => s.replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
            const re = /\b(?:https?:\/\/|www\.)[^\s<>"']+/gi;
            let out = '', pos = 0, m;
            text = text || '';
            while ((m = re.exec(text))) {
                let url = m[0].replace(/[.,;:!?)\]}'"]+$/, '');
                out += esc(text.slice(pos, m.index));
                const href = /^https?:\/\//i.test(url) ? url : 'https://' + url;
                out += '<a href="' + esc(href) + '" target="_blank" rel="noopener noreferrer nofollow" class="chat-link">' + esc(url) + '</a>';
                pos = m.index + url.length; re.lastIndex = pos;
            }
            return out + esc(text.slice(pos));
        },
        settle() { const b = this.$refs.body; if (b && b.scrollHeight - b.scrollTop - b.clientHeight < 400) b.scrollTop = b.scrollHeight; },
        fileLabel(f) {
            return ({ image: '📷 ' + this.t.photo, video: '🎬 ' + this.t.video, voice: '🎤 ' + this.t.voice_message, audio: '🎵 ' + f.name })[f.kind] || '📎 ' + f.name;
        },

        // ---- voice messages: tap the mic, talk, send (or ✕ to throw it away) -----------
        async startVoice() {
            this.fileError = '';
            const rec = window.chatVoiceRecorder();
            const why = (p) => this.t['mic_' + p] || this.t.mic_denied;
            const before = window.chatMicProblem(null);
            if (before) { this.fileError = why(before); return; }
            try {
                await rec.start((s) => { this.recSecs = s; if (s >= cfg.voiceMax) this.sendVoice(); });
            } catch (e) { rec.cancel(); this.fileError = why(window.chatMicProblem(e)); return; }
            this.recorder = rec;
            this.recording = true;
            this.recSecs = 0;
        },
        cancelVoice() {
            if (this.recorder) this.recorder.cancel();
            this.recorder = null; this.recording = false; this.recSecs = 0;
        },
        async sendVoice() {
            if (!this.recording || !this.recorder) return;
            this.recording = false;
            const rec = this.recorder; this.recorder = null;
            const r = await rec.stop();
            this.recSecs = 0;
            if (!r || !r.file.size) return;
            const r2 = this.replyTo; this.replyTo = null;
            this.messages.push({
                id: 'tmp' + (++this.tempId), mine: true, body: '', at: new Date().toISOString(), read: false, pending: true,
                file: { kind: 'voice', name: r.file.name, size: this.humanSize(r.file.size), url: URL.createObjectURL(r.file), duration: r.duration },
                upload: r.file, voice: true, duration: r.duration,
                replyToId: r2 ? r2.id : null, reply: r2 ? { id: r2.id, mine: r2.mine, unsent: false, text: this.snippet(r2) } : null,
            });
            const temp = this.messages[this.messages.length - 1];
            this.scrollDown();
            await this.deliver(temp);
        },
        fmtSecs(s) { return window.chatVoiceFmt(s); },

        // ---- reply, react, remove for you, unsend for everyone ----------------------------
        url(name, id) { return cfg.urls[name].replace('__ID__', id); },
        real(m) { return typeof m.id === 'number' && !m.pending && !m.failed; },
        hasText(m) { return m.unsent || !m.file || !!(m.body && m.body.trim()) || !!m.parts; },
        snippet(m) {
            const text = (m.parts ? m.parts.subject : m.body) || '';
            if (!text.trim() && m.file) return this.fileLabel(m.file);
            const flat = text.replace(/\s+/g, ' ').trim();
            return flat.length > 110 ? flat.slice(0, 109) + '…' : flat;
        },
        toggleActive(m) {
            if (!this.real(m)) return;
            const same = this.active === m.id;
            this.closeTools();
            if (!same) this.active = m.id;
        },
        closeTools() { this.active = null; this.pop = null; },
        // Messenger-style pop-ups (emoji bar, "More" menu): they float above the chat (position: fixed),
        // above the message or below it when there is no room, and always stay inside the chat window.
        openPop(type, m, anchor) {
            if (!this.real(m)) return;
            if (this.pop && this.pop.type === type && this.pop.id === m.id) return this.closeTools();
            this.active = m.id;
            this.pop = { type, id: m.id, x: -9999, y: -9999, ready: false };
            this.$nextTick(() => requestAnimationFrame(() => this.placePop(anchor)));
        },
        placePop(anchor) {
            const p = this.$refs.pop, win = this.$refs.win;
            if (!this.pop || !p || !win || !anchor || !anchor.isConnected) return this.closeTools();
            const r = anchor.getBoundingClientRect(), box = win.getBoundingClientRect(), body = this.$refs.body.getBoundingClientRect();
            const w = p.offsetWidth, h = p.offsetHeight, gap = 6;
            const minTop = body.top + 4, maxBottom = box.bottom - 8;
            let top = r.top - h - gap;                                   // above the message, like Messenger
            if (top < minTop) top = r.bottom + gap;                       // no room above: below it
            if (top + h > maxBottom) top = Math.max(minTop, maxBottom - h); // still keep it inside the window
            let left = r.left + r.width / 2 - w / 2;
            left = Math.max(box.left + 8, Math.min(left, box.right - w - 8));
            this.pop = { ...this.pop, x: Math.round(left), y: Math.round(top), ready: true };
        },
        popMsg() { return this.pop ? this.messages.find(m => m.id === this.pop.id) : null; },
        myReaction(e) { const m = this.popMsg(); return !!(m && m.reactions && m.reactions.mine === e); },
        copyText(m) {
            if (!m || m.unsent) return '';
            return m.parts ? [m.parts.greeting, m.parts.subject, m.parts.text].filter(Boolean).join('\n\n') : (m.body || '');
        },
        async copy(m) {
            this.closeTools();
            try { await navigator.clipboard.writeText(this.copyText(m)); } catch (e) {}
        },
        // "Remove" asks first, like Messenger: unsend for everyone (own messages) or remove for you
        askRemove(m) {
            this.closeTools();
            if (!m) return;
            this.dialog = { msg: m, choice: m.mine && !m.unsent ? 'unsend' : 'remove' };
        },
        confirmRemove() {
            const d = this.dialog; this.dialog = null;
            if (!d) return;
            d.choice === 'unsend' ? this.unsend(d.msg) : this.removeForMe(d.msg);
        },
        escape() {
            if (this.dialog) this.dialog = null;
            else if (this.recording) this.cancelVoice();
            else if (this.pop) this.closeTools();
            else if (this.open) this.hide();
        },
        startReply(m) {
            this.closeTools();
            this.replyTo = m;
            this.$nextTick(() => this.$refs.input && this.$refs.input.focus());
        },
        replace(updated) {
            const i = this.messages.findIndex(m => m.id === updated.id);
            if (i !== -1) this.messages.splice(i, 1, updated);
        },
        async react(m, emoji) {
            this.closeTools();
            const before = m.reactions;
            const mine = m.reactions && m.reactions.mine === emoji ? null : emoji;
            const next = { ...(m.reactions || {}) };
            if (mine) next.mine = mine; else delete next.mine;
            this.replace({ ...m, reactions: Object.keys(next).length ? next : null });
            try {
                const data = await this.request(this.url('react', m.id), { method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify({ emoji }) });
                this.replace(data.message);
            } catch (e) { this.replace({ ...m, reactions: before }); }
        },
        async removeForMe(m) {
            this.closeTools();
            if (this.replyTo && this.replyTo.id === m.id) this.replyTo = null;
            const i = this.messages.indexOf(this.messages.find(x => x.id === m.id));
            if (i !== -1) this.messages.splice(i, 1);
            try { await this.request(this.url('remove', m.id), { method: 'POST' }); }
            catch (e) { this.load(true); }
        },
        async unsend(m) {
            this.closeTools();
            if (this.replyTo && this.replyTo.id === m.id) this.replyTo = null;
            this.replace({ ...m, unsent: true, body: '', parts: null, file: null, reply: null, reactions: null });
            try { const data = await this.request(this.url('unsend', m.id), { method: 'POST' }); this.replace(data.message); }
            catch (e) { this.replace(m); }
        },
        quoteLabel(m) {
            if (m.mine) return m.reply.mine ? this.t.you_replied_self : this.t.you_replied;
            return m.reply.mine ? this.t.they_replied : this.t.they_replied_self;
        },
        jumpTo(id) {
            const el = document.getElementById('rcm-' + id); if (!el) return;
            el.scrollIntoView({ behavior: 'smooth', block: 'center' });
            el.classList.remove('is-flash'); void el.offsetWidth; el.classList.add('is-flash');
        },
        keydown(e) {
            if (e.key === 'Escape' && this.replyTo) { e.stopPropagation(); this.replyTo = null; return; }
            if (e.key === 'Enter' && !e.shiftKey && !e.isComposing) { e.preventDefault(); this.send(); }
        },
        resize() {
            const el = this.$refs.input; if (!el) return;
            el.style.height = 'auto';
            el.style.height = Math.min(el.scrollHeight, 120) + 'px';
        },
        scrollDown() {
            this.$nextTick(() => { const b = this.$refs.body; if (b) b.scrollTop = b.scrollHeight; });
        },

        // ---- display ------------------------------------------------------------------
        // Rows for the list: a day separator before the first message of each day, then the messages,
        // grouped like Messenger (same sender, less than 10 minutes apart).
        get rows() {
            const rows = []; let prev = null;
            const lastMine = [...this.messages].reverse().find(m => m.mine);
            this.messages.forEach((m, i) => {
                const d = new Date(m.at), next = this.messages[i + 1];
                const newDay = !prev || dayStart(new Date(prev.at)) !== dayStart(d);
                if (newDay) rows.push({ key: 'd' + m.id, sep: true, label: this.dayLabel(d) });
                const startsGroup = newDay || prev.mine !== m.mine || d - new Date(prev.at) > GROUP_GAP;
                const endsGroup = !next || next.mine !== m.mine || new Date(next.at) - d > GROUP_GAP
                    || dayStart(new Date(next.at)) !== dayStart(d);
                rows.push({ key: 'm' + m.id, msg: m, startsGroup, endsGroup, isLastMine: m === lastMine, time: this.time(d), full: this.full(d) });
                prev = m;
            });
            return rows;
        },
        dayLabel(d) {
            const diff = Math.round((dayStart(new Date()) - dayStart(d)) / DAY);
            if (diff === 0) return this.t.today;
            if (diff === 1) return this.t.yesterday;
            if (diff > 1 && diff < 7) return d.toLocaleDateString(cfg.locale, { weekday: 'long' });
            return d.toLocaleDateString(cfg.locale, { weekday: 'short', month: 'short', day: 'numeric', year: d.getFullYear() === new Date().getFullYear() ? undefined : 'numeric' });
        },
        time(d) { return d.toLocaleTimeString(cfg.locale, { hour: 'numeric', minute: '2-digit' }); },
        full(d) { return d.toLocaleString(cfg.locale, { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric', hour: 'numeric', minute: '2-digit' }); },
        status(m) {
            if (m.failed) return this.t.failed;
            if (m.pending) return this.t.sending;
            return m.read ? this.t.seen : this.t.sent;
        },
    };
};
</script>

<div x-data="studentChat(<?php echo \Illuminate\Support\Js::from($chatConfig)->toHtml() ?>)" class="rc-chat" @keydown.escape.window="escape()" @resize.window="pop && closeTools()">
    <!-- Launcher: Rinpoche's photo with the unread count -->
    <!-- "Let's talk" bubble pointing at the chat button -->
    <button type="button" class="rc-chat-hello" x-show="!open && !preview" x-cloak @click="show()"
            x-transition:enter="rc-pop-enter" x-transition:enter-start="rc-hello-from" x-transition:leave="rc-pop-leave" x-transition:leave-end="rc-hello-from">
        <span class="rc-chat-hello-dot" aria-hidden="true"></span>
        <span class="rc-chat-hello-text">
            <span class="rc-chat-hello-sizer" aria-hidden="true"><?php echo e(__('site.chat.lets_talk')); ?></span>
            <span class="rc-chat-hello-typed" aria-hidden="true"><span x-text="hello"></span><i class="rc-chat-caret"></i></span>
            <span class="rc-sr-only"><?php echo e(__('site.chat.lets_talk')); ?></span>
        </span>
    </button>
    <!-- New message preview, like a Messenger chat head -->
    <div class="rc-chat-preview" x-show="preview && !open" x-cloak
         x-transition:enter="rc-pop-enter" x-transition:enter-start="rc-pop-from" x-transition:leave="rc-pop-leave" x-transition:leave-end="rc-pop-from"
         role="status" aria-live="polite">
        <button type="button" class="rc-chat-preview-close" @click.stop="closePreview()" aria-label="<?php echo e(__('site.chat.close')); ?>">
            <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
        </button>
        <button type="button" class="rc-chat-preview-body" @click="show()">
            <strong><?php echo e(\App\Models\ChatMessage::RINPOCHE_NAME); ?></strong>
            <span x-text="preview && preview.body"></span>
        </button>
    </div>

    <button type="button" class="rc-chat-launcher" :class="{ 'is-bump': bump }" x-show="!open" @click="show()" aria-label="<?php echo e(__('site.chat.open', ['name' => \App\Models\ChatMessage::RINPOCHE_NAME])); ?>">
        <img src="<?php echo e(\App\Models\ChatMessage::rinpocheAvatarUrl()); ?>" alt="">
        <span class="rc-chat-badge" x-show="unread > 0" x-text="unread > 9 ? '9+' : unread" x-cloak></span>
    </button>

    <!-- Chat window -->
    <section class="rc-chat-window" x-ref="win" x-show="open" x-cloak x-transition.opacity.duration.150ms role="dialog" aria-label="<?php echo e(\App\Models\ChatMessage::RINPOCHE_NAME); ?>">
        <header class="rc-chat-head">
            <img src="<?php echo e(\App\Models\ChatMessage::rinpocheAvatarUrl()); ?>" alt="" class="rc-chat-avatar">
            <div class="rc-chat-who">
                <strong><?php echo e(\App\Models\ChatMessage::RINPOCHE_NAME); ?></strong>
                <span x-show="!theyTyping"><?php echo e(__('site.chat.subtitle')); ?></span>
                <span x-show="theyTyping" x-cloak class="rc-chat-typing-text"><?php echo e(__('site.chat.typing')); ?></span>
            </div>
            <button type="button" class="rc-chat-icon" @click="toggleSound()" :aria-pressed="soundOn.toString()"
                    :title="soundOn ? <?php echo \Illuminate\Support\Js::from(__('site.chat.sound_off'))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(__('site.chat.sound_on'))->toHtml() ?>"
                    :aria-label="soundOn ? <?php echo \Illuminate\Support\Js::from(__('site.chat.sound_off'))->toHtml() ?> : <?php echo \Illuminate\Support\Js::from(__('site.chat.sound_on'))->toHtml() ?>">
                <svg x-show="soundOn" viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H3v6h3l5 4V5z" /><path d="M15.5 8.5a5 5 0 010 7" /><path d="M18.5 5.5a9 9 0 010 13" /></svg>
                <svg x-show="!soundOn" x-cloak viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 5L6 9H3v6h3l5 4V5z" /><path d="M22 9l-6 6M16 9l6 6" /></svg>
            </button>
            <button type="button" class="rc-chat-icon" @click="hide()" aria-label="<?php echo e(__('site.chat.close')); ?>">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
        </header>

        <div class="rc-chat-notify" x-show="askPush" x-cloak>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" /><path d="M13.73 21a2 2 0 0 1-3.46 0" /></svg>
            <span><?php echo e(__('site.chat.notify_ask')); ?></span>
            <button type="button" class="rc-chat-notify-on" @click="enablePush()"><?php echo e(__('site.chat.notify_on')); ?></button>
            <button type="button" class="rc-chat-notify-later" @click="pushNotNow()"><?php echo e(__('site.chat.notify_later')); ?></button>
        </div>

        <div class="rc-chat-body" x-ref="body" @scroll.passive="pop && closeTools()" @click="if (!$event.target.closest('.rc-chat-line')) closeTools()">
            <!-- Profile intro, like the top of a Messenger conversation -->
            <div class="rc-chat-intro">
                <img src="<?php echo e(\App\Models\ChatMessage::rinpocheAvatarUrl()); ?>" alt="">
                <strong><?php echo e(\App\Models\ChatMessage::RINPOCHE_NAME); ?></strong>
                <span><?php echo e(__('site.chat.intro')); ?></span>
            </div>

            <p class="rc-chat-empty" x-show="loading && !loaded"><?php echo e(__('site.chat.loading')); ?></p>

            <template x-for="row in rows" :key="row.key">
                <div>
                    <template x-if="row.sep">
                        <div class="rc-chat-sep" x-text="row.label"></div>
                    </template>
                    <template x-if="!row.sep">
                        <div class="rc-chat-row" :id="'rcm-' + row.msg.id" :class="{ 'is-mine': row.msg.mine, 'starts': row.startsGroup, 'ends': row.endsGroup, 'is-active': active === row.msg.id, 'has-reaction': row.msg.reactions }">
                            <img x-show="!row.msg.mine" :style="row.endsGroup ? '' : 'visibility:hidden'" src="<?php echo e(\App\Models\ChatMessage::rinpocheAvatarUrl()); ?>" alt="" class="rc-chat-mini">
                            <div class="rc-chat-col">
                                <!-- the message this one replies to -->
                                <template x-if="row.msg.reply">
                                    <button type="button" class="rc-chat-quote" @click="jumpTo(row.msg.reply.id)">
                                        <span class="rc-chat-quote-label"><svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14L4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 010 11H11"/></svg><span x-text="quoteLabel(row.msg)"></span></span>
                                        <span class="rc-chat-quote-text" :class="{ 'is-unsent': row.msg.reply.unsent }" x-text="row.msg.reply.unsent ? t.original_unsent : row.msg.reply.text"></span>
                                    </button>
                                </template>
                                <div class="rc-chat-line">
                                    <div class="rc-chat-bubble-wrap">
                                        <!-- photo / video / document -->
                                        <template x-if="row.msg.file && !row.msg.unsent">
                                            <div class="rc-chat-att" :class="{ 'is-pending': row.msg.pending, 'is-failed': row.msg.failed }" @contextmenu.prevent="toggleActive(row.msg)" :title="row.full">
                                                <template x-if="row.msg.file.kind === 'image'">
                                                    <a :href="row.msg.pending ? null : row.msg.file.url" target="_blank" rel="noopener"><img :src="row.msg.file.url" :alt="row.msg.file.name" loading="lazy" @load="settle()"></a>
                                                </template>
                                                <template x-if="row.msg.file.kind === 'voice' || row.msg.file.kind === 'audio'">
                                                    <div>
                                                        <div class="vp" x-data="chatVoicePlayer(row.msg.file.url, row.msg.file.duration)" :class="{ 'is-failed': failed }">
                                                            <button type="button" class="vp-btn" @click.stop="toggle()" :aria-label="playing ? 'Pause' : 'Play'">
                                                                <svg x-show="!playing" viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M8 5.5v13a1 1 0 001.5.86l10.4-6.5a1 1 0 000-1.72L9.5 4.64A1 1 0 008 5.5z"/></svg>
                                                                <svg x-show="playing" x-cloak viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
                                                            </button>
                                                            <div class="vp-wave" @click.stop="seek($event)"><template x-for="(h, i) in bars" :key="i"><i :style="'height:' + h + 'px'" :class="{ on: (i + 0.5) / bars.length * 100 <= pct }"></i></template></div>
                                                            <span class="vp-time" x-text="label"></span>
                                                        </div>
                                                        <span class="vp-name" x-show="row.msg.file.kind === 'audio'" x-text="'🎵 ' + row.msg.file.name" :title="row.msg.file.name"></span>
                                                    </div>
                                                </template>
                                                <template x-if="row.msg.file.kind === 'video'">
                                                    <video :src="row.msg.file.url" controls preload="metadata" playsinline @loadedmetadata="settle()"></video>
                                                </template>
                                                <template x-if="row.msg.file.kind === 'file'">
                                                    <a class="rc-chat-filecard" :href="row.msg.pending ? null : row.msg.file.url" target="_blank" rel="noopener">
                                                        <span class="rc-chat-fileicon"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8z"/><path d="M14 3v5h5"/></svg></span>
                                                        <span class="rc-chat-filemeta"><strong x-text="row.msg.file.name"></strong><small x-text="row.msg.file.size"></small></span>
                                                    </a>
                                                </template>
                                            </div>
                                        </template>
                                        <div class="rc-chat-bubble" x-show="hasText(row.msg)" :class="{ 'is-failed': row.msg.failed, 'is-pending': row.msg.pending, 'is-unsent': row.msg.unsent, 'has-file': row.msg.file && !row.msg.unsent }" :title="row.full" @click="if (!$event.target.closest('a')) toggleActive(row.msg)"><template x-if="row.msg.unsent"><span x-text="row.msg.mine ? t.you_unsent : t.they_unsent"></span></template><template x-if="!row.msg.unsent && !row.msg.parts"><span x-html="linkify(row.msg.body)"></span></template><template x-if="!row.msg.unsent && row.msg.parts"><span><span x-show="row.msg.parts.greeting" x-text="row.msg.parts.greeting + '\n\n'"></span><strong class="rc-chat-subject" x-html="linkify(row.msg.parts.subject)"></strong><span x-show="row.msg.parts.text" x-html="'\n\n' + linkify(row.msg.parts.text)"></span></span></template></div>
                                        <!-- reactions: yours and Rinpoche's -->
                                        <button type="button" class="rc-chat-reacts" x-show="row.msg.reactions" x-cloak @click.stop="real(row.msg) && openPop('react', row.msg, $event.currentTarget)" aria-label="<?php echo e(__('site.chat.react')); ?>">
                                            <span x-show="row.msg.reactions && row.msg.reactions.theirs" x-text="row.msg.reactions && row.msg.reactions.theirs"></span><span x-show="row.msg.reactions && row.msg.reactions.mine" x-text="row.msg.reactions && row.msg.reactions.mine"></span>
                                        </button>
                                    </div>
                                    <!-- hover (or tap) tools -->
                                    <div class="rc-chat-tools" x-show="real(row.msg)">
                                        <button type="button" x-show="!row.msg.unsent" @click.stop="openPop('react', row.msg, $event.currentTarget)" :class="{ 'is-on': pop && pop.type === 'react' && pop.id === row.msg.id }" title="<?php echo e(__('site.chat.react')); ?>" aria-label="<?php echo e(__('site.chat.react')); ?>">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8.5 14.5s1.3 2 3.5 2 3.5-2 3.5-2"/><path d="M9 9.5h.01M15 9.5h.01" stroke-width="3"/></svg>
                                        </button>
                                        <button type="button" x-show="!row.msg.unsent" @click.stop="startReply(row.msg)" title="<?php echo e(__('site.chat.reply')); ?>" aria-label="<?php echo e(__('site.chat.reply')); ?>">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14L4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 010 11H11"/></svg>
                                        </button>
                                        <button type="button" @click.stop="openPop('menu', row.msg, $event.currentTarget)" :class="{ 'is-on': pop && pop.type === 'menu' && pop.id === row.msg.id }" title="<?php echo e(__('site.chat.more')); ?>" aria-label="<?php echo e(__('site.chat.more')); ?>">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><circle cx="5" cy="12" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="19" cy="12" r="1.8"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <div class="rc-chat-meta" x-show="row.endsGroup">
                                    <span x-text="row.time" :title="row.full"></span>
                                    <template x-if="row.msg.mine && (row.isLastMine || row.msg.failed || row.msg.pending)">
                                        <span>
                                            · <span x-text="status(row.msg)"></span>
                                            <button type="button" x-show="row.msg.failed && !row.msg.error" @click="send(row.msg)" class="rc-chat-retry"><?php echo e(__('site.chat.retry')); ?></button>
                                            <span x-show="row.msg.error" class="rc-chat-error" x-text="row.msg.error"></span>
                                        </span>
                                    </template>
                                </div>
                            </div>
                        </div>
                    </template>
                </div>
            </template>

            <!-- Rinpoche's team is typing -->
            <div class="rc-chat-row starts ends" x-show="theyTyping" x-cloak>
                <img src="<?php echo e(\App\Models\ChatMessage::rinpocheAvatarUrl()); ?>" alt="" class="rc-chat-mini" style="margin-bottom: 0;">
                <div class="rc-chat-col">
                    <div class="rc-chat-bubble rc-chat-dots" aria-label="<?php echo e(__('site.chat.typing')); ?>"><i></i><i></i><i></i></div>
                </div>
            </div>
        </div>

        <!-- "Remove" asks first, like Messenger -->
        <div class="rc-dialog-backdrop" x-show="dialog" x-cloak x-transition.opacity.duration.120ms @click.self="dialog = null">
            <template x-if="dialog">
            <div class="rc-dialog" role="alertdialog" aria-modal="true" aria-labelledby="rc-dialog-title">
                <h3 id="rc-dialog-title"><?php echo e(__('site.chat.remove_title')); ?></h3>
                <template x-if="dialog.msg.mine && !dialog.msg.unsent">
                    <label class="rc-dialog-opt">
                        <input type="radio" value="unsend" x-model="dialog.choice">
                        <span><strong><?php echo e(__('site.chat.unsend')); ?></strong><small><?php echo e(__('site.chat.unsend_desc')); ?></small></span>
                    </label>
                </template>
                <label class="rc-dialog-opt">
                    <input type="radio" value="remove" x-model="dialog.choice">
                    <span><strong><?php echo e(__('site.chat.remove_for_you')); ?></strong><small><?php echo e(__('site.chat.remove_desc')); ?></small></span>
                </label>
                <div class="rc-dialog-actions">
                    <button type="button" @click="dialog = null"><?php echo e(__('site.chat.cancel')); ?></button>
                    <button type="button" class="is-primary" @click="confirmRemove()"><?php echo e(__('site.chat.remove')); ?></button>
                </div>
            </div>
            </template>
        </div>

        <div class="rc-chat-foot">
        <!-- Replying to … -->
        <div class="rc-chat-replybar" x-show="replyTo" x-cloak>
            <div>
                <strong x-text="replyTo && (replyTo.mine ? t.replying_to_self : t.replying_to_them)"></strong>
                <span x-text="replyTo && snippet(replyTo)"></span>
            </div>
            <button type="button" @click="replyTo = null; $refs.input.focus()" aria-label="<?php echo e(__('site.chat.cancel_reply')); ?>">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
        </div>
        <!-- files picked, waiting to be sent -->
        <div class="rc-chat-tray" x-show="files.length || fileError" x-cloak>
            <template x-for="(f, i) in files" :key="f.url">
                <div class="rc-chat-chip">
                    <template x-if="f.kind === 'image'"><img :src="f.url" alt=""></template>
                    <template x-if="f.kind !== 'image'"><span class="rc-chat-chip-icon" x-text="f.kind === 'video' ? '🎬' : '📎'"></span></template>
                    <span class="rc-chat-chip-name" x-text="f.name" :title="f.name"></span>
                    <button type="button" @click="removeFile(i)" aria-label="<?php echo e(__('site.chat.remove_file')); ?>">
                        <svg viewBox="0 0 24 24" width="12" height="12" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
                    </button>
                </div>
            </template>
            <p class="rc-chat-error" x-show="fileError" x-text="fileError"></p>
        </div>
        <form class="rc-chat-compose" @submit.prevent="send()">
            <input type="file" x-ref="file" multiple :accept="accept" class="rc-sr-only" tabindex="-1" @change="addFiles($event.target.files); $event.target.value = ''">
            <template x-if="recording">
                <div class="vrec" role="status">
                    <button type="button" class="vrec-cancel" @click="cancelVoice()" aria-label="<?php echo e(__('site.chat.cancel_recording')); ?>" title="<?php echo e(__('site.chat.cancel_recording')); ?>">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
                    </button>
                    <span class="vrec-dot" aria-hidden="true"></span>
                    <span class="vrec-time" x-text="fmtSecs(recSecs)"></span>
                    <span class="vrec-label"><?php echo e(__('site.chat.recording')); ?></span>
                </div>
            </template>
            <button type="button" class="rc-chat-attach" x-show="!recording" @click="$refs.file.click()" title="<?php echo e(__('site.chat.attach')); ?>" aria-label="<?php echo e(__('site.chat.attach')); ?>">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.4 11.1l-8.6 8.6a5.5 5.5 0 01-7.8-7.8l8.6-8.6a3.7 3.7 0 015.2 5.2l-8.6 8.6a1.8 1.8 0 01-2.6-2.6l7.9-7.9"/></svg>
            </button>
            <button type="button" class="vrec-mic" x-show="!recording" @click="startVoice()" title="<?php echo e(__('site.chat.record')); ?>" aria-label="<?php echo e(__('site.chat.record')); ?>">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0014 0M12 18v3"/></svg>
            </button>
            <textarea x-ref="input" x-show="!recording" x-model="draft" rows="1" :maxlength="maxLength" @paste="paste($event)"
                      @keydown="keydown($event)" @input="resize(); typingPing()" @blur="stopTyping()"
                      placeholder="<?php echo e(__('site.chat.placeholder')); ?>" aria-label="<?php echo e(__('site.chat.placeholder')); ?>"></textarea>
            <button type="button" class="rc-chat-send" x-show="recording" x-cloak @click="sendVoice()" aria-label="<?php echo e(__('site.chat.send_voice')); ?>" title="<?php echo e(__('site.chat.send_voice')); ?>">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M3.4 20.4l17.45-7.48a1 1 0 000-1.84L3.4 3.6a.99.99 0 00-1.39.91L2 9.12c0 .5.37.93.87.99L17 12 2.87 13.88c-.5.07-.87.5-.87 1l.01 4.61c0 .71.73 1.2 1.39.91z"/></svg>
            </button>
            <button type="submit" class="rc-chat-send" x-show="!recording" :disabled="!draft.trim() && !files.length" aria-label="<?php echo e(__('site.chat.send')); ?>">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M3.4 20.4l17.45-7.48a1 1 0 000-1.84L3.4 3.6a.99.99 0 00-1.39.91L2 9.12c0 .5.37.93.87.99L17 12 2.87 13.88c-.5.07-.87.5-.87 1l.01 4.61c0 .71.73 1.2 1.39.91z"/></svg>
            </button>
        </form>
        </div>
    </section>

    <!-- Floating emoji bar / "More" menu (fixed, so the chat's scrolling never cuts it off) -->
    <div class="rc-pop" x-ref="pop" x-show="pop" x-cloak
         :style="pop ? 'left:' + pop.x + 'px;top:' + pop.y + 'px;opacity:' + (pop.ready ? 1 : 0) : ''"
         @click.outside="if (!$event.target.closest('.rc-chat-tools, .rc-chat-reacts')) closeTools()">
        <template x-if="pop && pop.type === 'react'">
            <div class="rc-pop-react" role="menu" aria-label="<?php echo e(__('site.chat.react')); ?>">
                <template x-for="e in reactions" :key="e">
                    <button type="button" role="menuitem" @click="react(popMsg(), e)" :class="{ 'is-on': myReaction(e) }" x-text="e"></button>
                </template>
            </div>
        </template>
        <template x-if="pop && pop.type === 'menu'">
            <div class="rc-pop-menu" role="menu">
                <button type="button" role="menuitem" x-show="popMsg() && !popMsg().unsent" @click="startReply(popMsg())">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14L4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 010 11H11"/></svg><?php echo e(__('site.chat.reply')); ?>

                </button>
                <button type="button" role="menuitem" x-show="copyText(popMsg())" @click="copy(popMsg())">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 012-2h10"/></svg><?php echo e(__('site.chat.copy')); ?>

                </button>
                <button type="button" role="menuitem" class="is-danger" @click="askRemove(popMsg())">
                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/></svg><?php echo e(__('site.chat.remove')); ?>

                </button>
            </div>
        </template>
    </div>
</div>

<style>
    [x-cloak] { display: none !important; }
    .rc-chat-typing-text { color: #D87C2E !important; font-style: italic; }
    .rc-chat-dots { display: inline-flex; align-items: center; gap: 4px; padding: 12px 14px !important; }
    .rc-chat-dots i { width: 7px; height: 7px; border-radius: 9999px; background: #A09080; animation: rc-chat-bounce 1.2s infinite ease-in-out; }
    .rc-chat-dots i:nth-child(2) { animation-delay: 0.15s; }
    .rc-chat-dots i:nth-child(3) { animation-delay: 0.3s; }
    @keyframes rc-chat-bounce { 0%, 60%, 100% { transform: translateY(0); opacity: 0.45; } 30% { transform: translateY(-4px); opacity: 1; } }
    .rc-chat { font-family: 'Inter', sans-serif; }
    .rc-chat-hello { position: fixed; right: 24px; bottom: 98px; z-index: 70; display: inline-flex; align-items: center; gap: 8px; padding: 9px 14px 9px 12px; border: 0; border-radius: 14px; background: #fff; color: #2C2520; font: 600 14px/1.2 'Inter', sans-serif; letter-spacing: 0.01em; cursor: pointer; white-space: nowrap; box-shadow: 0 10px 30px rgba(44,37,32,0.16), 0 0 0 1px rgba(44,37,32,0.06); animation: rc-hello-float 3.2s ease-in-out infinite; }
    .rc-chat-hello:hover { color: #C36720; }
    /* the arrow, pointing down at the button */
    .rc-chat-hello::after { content: ''; position: absolute; right: 23px; bottom: -6px; width: 14px; height: 14px; background: #fff; transform: rotate(45deg); border-radius: 0 0 3px 0; box-shadow: 3px 3px 4px rgba(44,37,32,0.06); }
    .rc-chat-hello-dot { position: relative; flex: none; width: 8px; height: 8px; border-radius: 9999px; background: #2F9E5B; }
    .rc-chat-hello-dot::before { content: ''; position: absolute; inset: -4px; border-radius: 9999px; background: rgba(47,158,91,0.35); animation: rc-hello-ping 2s ease-out infinite; }
    .rc-chat-hello-text { display: inline-grid; }
    .rc-chat-hello-sizer, .rc-chat-hello-typed { grid-area: 1 / 1; }
    .rc-chat-hello-sizer { visibility: hidden; padding-right: 3px; }
    .rc-chat-hello-typed { display: inline-flex; align-items: center; }
    .rc-chat-caret { display: inline-block; width: 2px; height: 1.05em; margin-left: 2px; background: #D87C2E; border-radius: 1px; animation: rc-caret 0.9s steps(1) infinite; }
    .rc-sr-only { position: absolute; width: 1px; height: 1px; overflow: hidden; clip: rect(0 0 0 0); white-space: nowrap; }
    .rc-hello-from { opacity: 0; transform: translateY(8px) scale(0.92); }
    @keyframes rc-hello-float { 0%, 100% { transform: translateY(0); } 50% { transform: translateY(-4px); } }
    @keyframes rc-hello-ping { 0% { transform: scale(0.6); opacity: 1; } 80%, 100% { transform: scale(1.8); opacity: 0; } }
    @keyframes rc-caret { 0%, 100% { opacity: 1; } 50% { opacity: 0; } }
    @media (prefers-reduced-motion: reduce) { .rc-chat-hello, .rc-chat-hello-dot::before, .rc-chat-caret { animation: none; } }
    .rc-chat-launcher { position: fixed; right: 24px; bottom: 24px; z-index: 70; width: 60px; height: 60px; padding: 0; border: 3px solid #fff; border-radius: 9999px; background: #F8F2EA; box-shadow: 0 8px 24px rgba(44,37,32,0.22); cursor: pointer; transition: transform 0.2s ease; }
    .rc-chat-launcher:hover { transform: scale(1.06); }
    .rc-chat-launcher.is-bump { animation: rc-bump 0.6s ease; }
    @keyframes rc-bump { 0% { transform: scale(1); } 30% { transform: scale(1.18); } 55% { transform: scale(0.94); } 80% { transform: scale(1.05); } 100% { transform: scale(1); } }
    .rc-chat-badge { animation: rc-badge-in 0.3s ease; }
    @keyframes rc-badge-in { from { transform: scale(0); } }
    .rc-chat-preview { position: fixed; right: 96px; bottom: 30px; z-index: 70; width: min(280px, calc(100vw - 120px)); }
    .rc-chat-preview-body { display: block; width: 100%; text-align: left; border: 0; cursor: pointer; font-family: inherit; background: #fff; color: #2C2520; padding: 10px 14px; border-radius: 18px 18px 4px 18px; box-shadow: 0 8px 28px rgba(44,37,32,0.20), 0 0 0 1px rgba(44,37,32,0.06); }
    .rc-chat-preview-body strong { display: block; font-size: 13px; font-weight: 700; margin-bottom: 2px; }
    .rc-chat-preview-body span { display: -webkit-box; -webkit-line-clamp: 3; -webkit-box-orient: vertical; overflow: hidden; font-size: 14px; line-height: 1.35; white-space: pre-wrap; overflow-wrap: anywhere; }
    .rc-chat-preview-close { position: absolute; top: -8px; left: -8px; width: 22px; height: 22px; padding: 0; border: 0; border-radius: 9999px; background: #fff; color: #6B5F56; display: inline-flex; align-items: center; justify-content: center; cursor: pointer; box-shadow: 0 2px 8px rgba(44,37,32,0.25); }
    .rc-pop-enter, .rc-pop-leave { transition: opacity 0.2s ease, transform 0.25s cubic-bezier(0.2, 0.9, 0.3, 1.3); }
    .rc-pop-from { opacity: 0; transform: translateX(16px) scale(0.9); }
    .rc-chat-launcher img { width: 100%; height: 100%; border-radius: 9999px; object-fit: cover; display: block; }
    .rc-chat-badge { position: absolute; top: -4px; right: -4px; min-width: 22px; height: 22px; padding: 0 6px; border-radius: 9999px; background: #D33A2C; color: #fff; font-size: 12px; font-weight: 700; line-height: 22px; text-align: center; border: 2px solid #fff; }

    .rc-chat-window { position: fixed; right: 24px; bottom: 24px; z-index: 70; width: 360px; height: min(540px, calc(100vh - 120px)); display: flex; flex-direction: column; background: #fff; border-radius: 16px; overflow: hidden; box-shadow: 0 16px 48px rgba(44,37,32,0.22), 0 0 0 1px rgba(44,37,32,0.06); }
    @media (max-width: 480px) { .rc-chat-window { right: 0; bottom: 0; width: 100%; height: 100%; border-radius: 0; } .rc-chat-launcher { right: 16px; bottom: 16px; } .rc-chat-preview { right: 86px; bottom: 22px; } .rc-chat-hello { right: 16px; bottom: 88px; font-size: 13px; } }

    .rc-chat-head { display: flex; align-items: center; gap: 10px; padding: 10px 10px 10px 14px; border-bottom: 1px solid rgba(44,37,32,0.08); box-shadow: 0 1px 2px rgba(44,37,32,0.04); }
    .rc-chat-avatar { width: 38px; height: 38px; border-radius: 9999px; object-fit: cover; flex: none; }
    .rc-chat-who { min-width: 0; flex: 1; line-height: 1.2; }
    .rc-chat-who strong { display: block; font-size: 15px; font-weight: 600; color: #2C2520; }
    .rc-chat-who span { display: block; font-size: 12px; color: #8A7860; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rc-chat-icon { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 34px; height: 34px; border: 0; border-radius: 9999px; background: transparent; color: #D87C2E; cursor: pointer; }
    .rc-chat-icon:hover { background: #FAF3EA; }

    .rc-chat-notify { flex: none; display: flex; align-items: center; flex-wrap: wrap; gap: 6px 10px; padding: 9px 12px; background: #FBF6EE; border-bottom: 1px solid rgba(44,37,32,0.08); font-size: 12.5px; line-height: 1.35; color: #5A4E44; }
    .rc-chat-notify svg { flex: none; color: #C36720; }
    .rc-chat-notify span { flex: 1 1 150px; }
    .rc-chat-notify button { font: inherit; font-weight: 600; border-radius: 9999px; padding: 4px 11px; cursor: pointer; }
    .rc-chat-notify-on { background: #C36720; color: #fff; border: 0; }
    .rc-chat-notify-on:hover { background: #A9561A; }
    .rc-chat-notify-later { background: transparent; color: #7A6D62; border: 1px solid rgba(44,37,32,0.15); }
    .rc-chat-body { flex: 1; overflow-y: auto; overflow-x: hidden; padding: 8px 12px 12px; overscroll-behavior: contain; }
    .rc-chat-intro { display: flex; flex-direction: column; align-items: center; text-align: center; padding: 20px 12px 16px; }
    .rc-chat-intro img { width: 72px; height: 72px; border-radius: 9999px; object-fit: cover; margin-bottom: 8px; }
    .rc-chat-intro strong { font-size: 16px; font-weight: 600; color: #2C2520; }
    .rc-chat-intro span { font-size: 12px; color: #8A7860; margin-top: 2px; max-width: 240px; }
    .rc-chat-empty { text-align: center; font-size: 12px; color: #8A7860; }

    .rc-chat-sep { text-align: center; font-size: 11px; font-weight: 600; color: #8A7860; margin: 16px 0 8px; letter-spacing: 0.02em; }

    .rc-chat-row { display: flex; align-items: flex-end; gap: 8px; margin-top: 2px; }
    .rc-chat-row.starts { margin-top: 10px; }
    .rc-chat-row.is-mine { justify-content: flex-end; }
    .rc-chat-mini { width: 28px; height: 28px; border-radius: 9999px; object-fit: cover; flex: none; margin-bottom: 18px; }
    .rc-chat-row.ends .rc-chat-mini { margin-bottom: 18px; }
    .rc-chat-col { display: flex; flex-direction: column; max-width: 86%; }
    .rc-chat-row.is-mine .rc-chat-col { align-items: flex-end; }
    .rc-chat-subject { font-weight: 700; }
    .rc-chat-bubble { padding: 8px 12px; border-radius: 18px; font-size: 14px; line-height: 1.4; white-space: pre-wrap; word-wrap: break-word; overflow-wrap: anywhere; background: #F1ECE5; color: #2C2520; }
    .rc-chat-row:not(.is-mine):not(.starts) .rc-chat-bubble { border-top-left-radius: 6px; }
    .rc-chat-row:not(.is-mine):not(.ends) .rc-chat-bubble { border-bottom-left-radius: 6px; }
    .rc-chat-row.is-mine .rc-chat-bubble { background: #D87C2E; color: #fff; }
    .rc-chat-row.is-mine:not(.starts) .rc-chat-bubble { border-top-right-radius: 6px; }
    .rc-chat-row.is-mine:not(.ends) .rc-chat-bubble { border-bottom-right-radius: 6px; }
    .rc-chat-bubble.is-pending { opacity: 0.7; }
    /* links, photos, videos, documents */
    .rc-chat-bubble .chat-link { color: #B45F1C; text-decoration: underline; text-underline-offset: 2px; overflow-wrap: anywhere; }
    .rc-chat-row.is-mine .rc-chat-bubble .chat-link { color: #fff; }
    .rc-chat-att { display: block; max-width: 230px; }
    .rc-chat-att + .rc-chat-bubble { margin-top: 3px; }
    .rc-chat-row.is-mine .rc-chat-att { margin-left: auto; }
    .rc-chat-att.is-pending { opacity: 0.6; }
    .rc-chat-att.is-failed { outline: 2px solid #F6D7D3; border-radius: 16px; }
    .rc-chat-att img { display: block; max-width: 100%; max-height: 280px; width: auto; height: auto; border-radius: 16px; object-fit: cover; background: #F1ECE5; }
    .rc-chat-att video { display: block; width: 230px; max-width: 100%; max-height: 300px; border-radius: 16px; background: #000; }
    .rc-chat-filecard { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 16px; background: #F1ECE5; color: #2C2520; text-decoration: none; min-width: 0; max-width: 230px; }
    .rc-chat-row.is-mine .rc-chat-filecard { background: #FBE9D8; }
    .rc-chat-filecard:hover { filter: brightness(0.97); }
    .rc-chat-fileicon { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 10px; background: #fff; color: #D87C2E; }
    .rc-chat-filemeta { min-width: 0; line-height: 1.25; }
    .rc-chat-filemeta strong { display: block; font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rc-chat-filemeta small { font-size: 11px; color: #8A7860; }
    .rc-chat-error { color: #B42318; font-size: 11px; }
    .rc-chat-attach { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #D87C2E; cursor: pointer; }
    .rc-chat-attach:hover { background: #FAF3EA; }
    .rc-chat-tray { display: flex; flex-wrap: wrap; gap: 6px; padding: 8px 12px 0; max-height: 120px; overflow-y: auto; }
    .rc-chat-tray .rc-chat-error { flex-basis: 100%; margin: 0; }
    .rc-chat-chip { display: inline-flex; align-items: center; gap: 6px; max-width: 100%; padding: 4px 4px 4px 4px; border-radius: 10px; background: #F4F0EA; font-size: 12px; color: #2C2520; }
    .rc-chat-chip img { width: 32px; height: 32px; border-radius: 7px; object-fit: cover; }
    .rc-chat-chip-icon { width: 32px; text-align: center; font-size: 16px; }
    .rc-chat-chip-name { max-width: 150px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rc-chat-chip button { display: inline-flex; align-items: center; justify-content: center; width: 22px; height: 22px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #8A7860; cursor: pointer; }
    .rc-chat-chip button:hover { background: #E9E2D8; }
    /* reply, react, remove/unsend */
    .rc-chat-line { display: flex; align-items: center; gap: 4px; max-width: 100%; }
    .rc-chat-row.is-mine .rc-chat-line { flex-direction: row-reverse; }
    .rc-chat-bubble-wrap { position: relative; min-width: 0; }
    .rc-chat-row.has-reaction .rc-chat-bubble-wrap { margin-bottom: 14px; }
    .rc-chat-bubble { cursor: default; }
    .rc-chat-bubble.is-unsent { background: transparent !important; color: #8A7860 !important; font-style: italic; box-shadow: inset 0 0 0 1px rgba(44,37,32,0.14); }
    .rc-chat-tools { display: inline-flex; flex: none; gap: 0; opacity: 0; pointer-events: none; transition: opacity 0.12s ease; }
    .rc-chat-row:hover .rc-chat-tools, .rc-chat-row.is-active .rc-chat-tools { opacity: 1; pointer-events: auto; }
    @media (hover: none) { .rc-chat-row:hover:not(.is-active) .rc-chat-tools { opacity: 0; pointer-events: none; } }
    .rc-chat-tools button { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #A09080; cursor: pointer; }
    .rc-chat-tools button:hover, .rc-chat-tools button.is-on { background: #F1ECE5; color: #4A4038; }
    .rc-chat-reacts { position: absolute; bottom: -14px; display: inline-flex; gap: 1px; padding: 1px 5px; border: 0; border-radius: 9999px; background: #fff; font-size: 13px; line-height: 20px; cursor: pointer; box-shadow: 0 1px 4px rgba(44,37,32,0.18); }
    .rc-chat-row:not(.is-mine) .rc-chat-reacts { right: 6px; }
    .rc-chat-row.is-mine .rc-chat-reacts { left: 6px; }
    .rc-pop { position: fixed; z-index: 90; transition: opacity 0.1s ease; }
    .rc-pop-react { display: flex; gap: 2px; padding: 5px 6px; border-radius: 9999px; background: #fff; box-shadow: 0 6px 24px rgba(44,37,32,0.18), 0 0 0 1px rgba(44,37,32,0.06); }
    .rc-pop-react button { width: 36px; height: 36px; padding: 0; border: 0; border-radius: 9999px; background: transparent; font-size: 22px; line-height: 1; cursor: pointer; transition: transform 0.12s ease, background 0.12s ease; }
    .rc-pop-react button:hover { transform: scale(1.22); }
    .rc-pop-react button.is-on { background: #FAEBDD; }
    .rc-pop-menu { display: flex; flex-direction: column; min-width: 170px; padding: 6px; border-radius: 12px; background: #fff; box-shadow: 0 6px 24px rgba(44,37,32,0.18), 0 0 0 1px rgba(44,37,32,0.06); }
    .rc-pop-menu button { display: flex; align-items: center; gap: 10px; width: 100%; text-align: left; padding: 8px 10px; border: 0; border-radius: 8px; background: transparent; font: 500 14px/1.2 'Inter', sans-serif; color: #2C2520; cursor: pointer; }
    .rc-pop-menu button svg { flex: none; color: #6B5F56; }
    .rc-pop-menu button:hover { background: #F6F1EA; }
    .rc-pop-menu button.is-danger, .rc-pop-menu button.is-danger svg { color: #B42318; }
    .rc-dialog-backdrop { position: absolute; inset: 0; z-index: 5; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(44,37,32,0.35); }
    .rc-dialog { width: 100%; max-width: 320px; padding: 18px 16px 14px; border-radius: 14px; background: #fff; box-shadow: 0 16px 40px rgba(44,37,32,0.28); }
    .rc-dialog h3 { margin: 0 0 12px; font-family: 'Inter', sans-serif; font-size: 15px; font-weight: 700; color: #2C2520; text-align: center; }
    .rc-dialog-opt { display: flex; gap: 10px; align-items: flex-start; padding: 10px; border-radius: 10px; cursor: pointer; }
    .rc-dialog-opt:hover { background: #F8F4EE; }
    .rc-dialog-opt input { margin-top: 3px; accent-color: #D87C2E; flex: none; }
    .rc-dialog-opt strong { display: block; font-size: 14px; font-weight: 600; color: #2C2520; }
    .rc-dialog-opt small { display: block; margin-top: 2px; font-size: 12px; line-height: 1.4; color: #8A7860; }
    .rc-dialog-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 12px; }
    .rc-dialog-actions button { padding: 8px 16px; border: 0; border-radius: 8px; background: transparent; font: 600 14px/1.2 'Inter', sans-serif; color: #C36720; cursor: pointer; }
    .rc-dialog-actions button:hover { background: #FAF3EA; }
    .rc-dialog-actions button.is-primary { background: #D87C2E; color: #fff; }
    .rc-dialog-actions button.is-primary:hover { background: #C36720; }
    .rc-chat-quote { display: flex; flex-direction: column; gap: 2px; max-width: 100%; margin: 0 0 -10px; padding: 0 0 12px; border: 0; background: none; text-align: left; cursor: pointer; font-family: inherit; }
    .rc-chat-row.is-mine .rc-chat-quote { align-items: flex-end; text-align: right; }
    .rc-chat-quote-label { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; color: #8A7860; padding: 0 4px; }
    .rc-chat-quote-text { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; max-width: 100%; padding: 7px 12px 16px; border-radius: 16px; background: #F8F5F1; color: #9A8B7C; font-size: 13px; box-shadow: inset 0 0 0 1px rgba(44,37,32,0.06); line-height: 1.35; }
    .rc-chat-quote-text.is-unsent { font-style: italic; }
    .rc-chat-row.is-flash .rc-chat-bubble { animation: rc-flash 1.2s ease; }
    @keyframes rc-flash { 0%, 40% { box-shadow: 0 0 0 3px rgba(216,124,46,0.45); } 100% { box-shadow: 0 0 0 3px rgba(216,124,46,0); } }
    .rc-chat-replybar { display: flex; align-items: center; gap: 8px; padding: 8px 12px 0 16px; }
    .rc-chat-replybar div { flex: 1; min-width: 0; line-height: 1.3; }
    .rc-chat-replybar strong { display: block; font-size: 12px; font-weight: 600; color: #2C2520; }
    .rc-chat-replybar span { display: block; font-size: 12px; color: #8A7860; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .rc-chat-replybar button { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 26px; height: 26px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #8A7860; cursor: pointer; }
    .rc-chat-replybar button:hover { background: #F1ECE5; }
    .rc-chat-bubble.is-failed { background: #F6D7D3 !important; color: #8B2A1F !important; }
    .rc-chat-meta { font-size: 11px; color: #A09080; margin-top: 3px; padding: 0 4px; }
    .rc-chat-retry { border: 0; background: none; padding: 0; margin-left: 4px; color: #C36720; font-size: 11px; font-weight: 600; text-decoration: underline; cursor: pointer; }

    .rc-chat-foot { border-top: 1px solid rgba(44,37,32,0.08); }
    .rc-chat-compose { display: flex; align-items: flex-end; gap: 4px; padding: 10px 12px 10px 6px; }
    .rc-chat-compose textarea { flex: 1; resize: none; border: 0; outline: none; background: #F4F0EA; border-radius: 20px; padding: 9px 14px; font: inherit; font-size: 14px; line-height: 1.4; color: #2C2520; max-height: 120px; }
    .rc-chat-compose textarea:focus { box-shadow: 0 0 0 2px rgba(216,124,46,0.25); }
    .rc-chat-send { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; border: 0; border-radius: 9999px; background: transparent; color: #D87C2E; cursor: pointer; }
    .rc-chat-send:hover:not(:disabled) { background: #FAF3EA; }
    .rc-chat-send:disabled { color: #D8CFC4; cursor: default; }
</style>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/student/partials/chat.blade.php ENDPATH**/ ?>