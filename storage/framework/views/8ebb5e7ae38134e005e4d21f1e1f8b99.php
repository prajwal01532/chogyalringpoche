
<?php
    $chatConfig = [
        'urls' => [
            'list' => route('student.chat'),
            'send' => route('student.chat.store'),
            'read' => route('student.chat.read'),
            'typing' => route('student.chat.typing'),
        ],
        'csrf' => csrf_token(),
        'unread' => $unreadCount ?? 0,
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
        ],
    ];
?>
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
        },

        // ---- loading -------------------------------------------------------------
        async request(url, options = {}) {
            const res = await fetch(url, {
                credentials: 'same-origin',
                ...options,
                headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': cfg.csrf, ...(options.headers || {}) },
            });
            if (!res.ok) throw new Error(res.status);
            return res.json();
        },
        async load(quiet = false) {
            if (!quiet) this.loading = true;
            try {
                const data = await this.request(cfg.urls.list);
                this.messages = data.messages;
                this.unread = data.unread;
                this.lastId = this.messages.length ? this.messages[this.messages.length - 1].id : 0;
                this.loaded = true;
            } catch (e) {} finally { this.loading = false; }
            this.scrollDown();
        },
        async poll() {
            if (!this.loaded) { await this.load(!this.open); return; }
            try {
                const data = await this.request(cfg.urls.list + '?after=' + this.lastId);
                const known = new Set(this.messages.map(m => m.id));
                const fresh = data.messages.filter(m => !known.has(m.id));
                if (fresh.length) {
                    this.messages.push(...fresh);
                    this.lastId = fresh[fresh.length - 1].id;
                    this.scrollDown();
                    const incoming = fresh.filter(m => !m.mine);
                    if (incoming.length && (!this.open || document.hidden)) this.notify(incoming[incoming.length - 1]);
                }
                this.unread = data.unread;
                this.theyTyping = !!data.typing;
                if (this.open && this.unread) this.markRead();
            } catch (e) {}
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
        hide() { this.open = false; this.stopTyping(); this.schedule(); },

        // ---- new message from Rinpoche: Messenger-style pop-up + sound ----------------------
        notify(m) {
            if (!this.open) {
                this.preview = { body: m.body };
                clearTimeout(this.previewTimer);
                this.previewTimer = setTimeout(() => this.closePreview(), 9000);
            }
            this.ding();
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
        ding() {
            try {
                const C = window.AudioContext || window.webkitAudioContext; if (!C) return;
                const ctx = this._ctx || (this._ctx = new C());
                [[880, 0], [1320, 0.12]].forEach(([freq, at]) => {
                    const o = ctx.createOscillator(), g = ctx.createGain(), t = ctx.currentTime + at;
                    o.type = 'sine'; o.frequency.value = freq;
                    g.gain.setValueAtTime(0.0001, t); g.gain.exponentialRampToValueAtTime(0.12, t + 0.02); g.gain.exponentialRampToValueAtTime(0.0001, t + 0.25);
                    o.connect(g).connect(ctx.destination); o.start(t); o.stop(t + 0.3);
                });
            } catch (e) {}
        },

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
        async send(retry = null) {
            const body = retry ? retry.body : this.draft.trim();
            if (!body || body.length > this.maxLength) return;
            let temp = retry;
            if (!temp) {
                temp = { id: 'tmp' + (++this.tempId), mine: true, body, at: new Date().toISOString(), read: false, pending: true };
                this.messages.push(temp);
                temp = this.messages[this.messages.length - 1]; // Alpine's reactive copy, so status changes show
                this.draft = '';
                this.lastPing = 0; // sending clears "Typing…" on the server
                this.$nextTick(() => this.resize());
                this.scrollDown();
            }
            temp.pending = true; temp.failed = false;
            try {
                const data = await this.request(cfg.urls.send, {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify({ body }),
                });
                const i = this.messages.indexOf(temp);
                if (i !== -1) this.messages.splice(i, 1, data.message);
                this.lastId = Math.max(this.lastId, data.message.id);
            } catch (e) {
                temp.pending = false; temp.failed = true;
            }
        },
        keydown(e) {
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

<div x-data="studentChat(<?php echo \Illuminate\Support\Js::from($chatConfig)->toHtml() ?>)" class="rc-chat" @keydown.escape.window="open && hide()">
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
    <section class="rc-chat-window" x-show="open" x-cloak x-transition.opacity.duration.150ms role="dialog" aria-label="<?php echo e(\App\Models\ChatMessage::RINPOCHE_NAME); ?>">
        <header class="rc-chat-head">
            <img src="<?php echo e(\App\Models\ChatMessage::rinpocheAvatarUrl()); ?>" alt="" class="rc-chat-avatar">
            <div class="rc-chat-who">
                <strong><?php echo e(\App\Models\ChatMessage::RINPOCHE_NAME); ?></strong>
                <span x-show="!theyTyping"><?php echo e(__('site.chat.subtitle')); ?></span>
                <span x-show="theyTyping" x-cloak class="rc-chat-typing-text"><?php echo e(__('site.chat.typing')); ?></span>
            </div>
            <button type="button" class="rc-chat-icon" @click="hide()" aria-label="<?php echo e(__('site.chat.close')); ?>">
                <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
            </button>
        </header>

        <div class="rc-chat-body" x-ref="body">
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
                        <div class="rc-chat-row" :class="{ 'is-mine': row.msg.mine, 'starts': row.startsGroup, 'ends': row.endsGroup }">
                            <img x-show="!row.msg.mine" :style="row.endsGroup ? '' : 'visibility:hidden'" src="<?php echo e(\App\Models\ChatMessage::rinpocheAvatarUrl()); ?>" alt="" class="rc-chat-mini">
                            <div class="rc-chat-col">
                                <div class="rc-chat-bubble" :class="{ 'is-failed': row.msg.failed, 'is-pending': row.msg.pending }" :title="row.full" x-text="row.msg.body"></div>
                                <div class="rc-chat-meta" x-show="row.endsGroup">
                                    <span x-text="row.time" :title="row.full"></span>
                                    <template x-if="row.msg.mine && (row.isLastMine || row.msg.failed || row.msg.pending)">
                                        <span>
                                            · <span x-text="status(row.msg)"></span>
                                            <button type="button" x-show="row.msg.failed" @click="send(row.msg)" class="rc-chat-retry"><?php echo e(__('site.chat.retry')); ?></button>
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

        <form class="rc-chat-compose" @submit.prevent="send()">
            <textarea x-ref="input" x-model="draft" rows="1" :maxlength="maxLength"
                      @keydown="keydown($event)" @input="resize(); typingPing()" @blur="stopTyping()"
                      placeholder="<?php echo e(__('site.chat.placeholder')); ?>" aria-label="<?php echo e(__('site.chat.placeholder')); ?>"></textarea>
            <button type="submit" class="rc-chat-send" :disabled="!draft.trim()" aria-label="<?php echo e(__('site.chat.send')); ?>">
                <svg viewBox="0 0 24 24" width="20" height="20" fill="currentColor"><path d="M3.4 20.4l17.45-7.48a1 1 0 000-1.84L3.4 3.6a.99.99 0 00-1.39.91L2 9.12c0 .5.37.93.87.99L17 12 2.87 13.88c-.5.07-.87.5-.87 1l.01 4.61c0 .71.73 1.2 1.39.91z"/></svg>
            </button>
        </form>
    </section>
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

    .rc-chat-body { flex: 1; overflow-y: auto; padding: 8px 12px 12px; overscroll-behavior: contain; }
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
    .rc-chat-col { display: flex; flex-direction: column; max-width: 75%; }
    .rc-chat-row.is-mine .rc-chat-col { align-items: flex-end; }
    .rc-chat-bubble { padding: 8px 12px; border-radius: 18px; font-size: 14px; line-height: 1.4; white-space: pre-wrap; word-wrap: break-word; overflow-wrap: anywhere; background: #F1ECE5; color: #2C2520; }
    .rc-chat-row:not(.is-mine):not(.starts) .rc-chat-bubble { border-top-left-radius: 6px; }
    .rc-chat-row:not(.is-mine):not(.ends) .rc-chat-bubble { border-bottom-left-radius: 6px; }
    .rc-chat-row.is-mine .rc-chat-bubble { background: #D87C2E; color: #fff; }
    .rc-chat-row.is-mine:not(.starts) .rc-chat-bubble { border-top-right-radius: 6px; }
    .rc-chat-row.is-mine:not(.ends) .rc-chat-bubble { border-bottom-right-radius: 6px; }
    .rc-chat-bubble.is-pending { opacity: 0.7; }
    .rc-chat-bubble.is-failed { background: #F6D7D3 !important; color: #8B2A1F !important; }
    .rc-chat-meta { font-size: 11px; color: #A09080; margin-top: 3px; padding: 0 4px; }
    .rc-chat-retry { border: 0; background: none; padding: 0; margin-left: 4px; color: #C36720; font-size: 11px; font-weight: 600; text-decoration: underline; cursor: pointer; }

    .rc-chat-compose { display: flex; align-items: flex-end; gap: 8px; padding: 10px 12px; border-top: 1px solid rgba(44,37,32,0.08); }
    .rc-chat-compose textarea { flex: 1; resize: none; border: 0; outline: none; background: #F4F0EA; border-radius: 20px; padding: 9px 14px; font: inherit; font-size: 14px; line-height: 1.4; color: #2C2520; max-height: 120px; }
    .rc-chat-compose textarea:focus { box-shadow: 0 0 0 2px rgba(216,124,46,0.25); }
    .rc-chat-send { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; border: 0; border-radius: 9999px; background: transparent; color: #D87C2E; cursor: pointer; }
    .rc-chat-send:hover:not(:disabled) { background: #FAF3EA; }
    .rc-chat-send:disabled { color: #D8CFC4; cursor: default; }
</style>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/student/partials/chat.blade.php ENDPATH**/ ?>