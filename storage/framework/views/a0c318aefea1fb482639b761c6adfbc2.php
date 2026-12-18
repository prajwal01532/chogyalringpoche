
<?php echo $__env->make('partials.site-push', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

<script>
window.adminChatAlerts = function (cfg) {
    return {
        toast: null, timer: null, hideTimer: null, busy: false, baseTitle: document.title,
        pushState: window.sitePush.state(), later: localStorage.getItem('adminNotifyLater') === '1',

        init() {
            this.check(true);
            window.addEventListener('chat-alerts-check', () => this.check()); // Chats page: a message just arrived
            document.addEventListener('visibilitychange', () => { if (!document.hidden) this.check(); this.schedule(); });
            this.schedule();
        },
        schedule() {
            clearTimeout(this.timer);
            this.timer = setTimeout(() => { this.check(); this.schedule(); }, document.hidden ? 15000 : 4000);
        },
        async enable() { this.pushState = await window.sitePush.enable(); },

        async check(first = false) {
            if (this.busy) return;
            this.busy = true;
            try { await this.run(first); } finally { this.busy = false; }
        },
        async run(first) {
            let data;
            try {
                const res = await fetch(cfg.url, { credentials: 'same-origin', cache: 'no-store', headers: { Accept: 'application/json', 'X-Requested-With': 'XMLHttpRequest' } });
                if (!res.ok) return;
                data = await res.json();
            } catch (e) { return; }

            document.title = (data.unread > 0 ? '(' + data.unread + ') ' : '') + this.baseTitle;

            // The newest message already announced, remembered across admin pages of this tab
            const seen = Number(sessionStorage.getItem('adminChatLast') || 0);
            const last = data.last;
            if (!last) return;
            if (!seen && first) { sessionStorage.setItem('adminChatLast', last.id); return; }
            if (last.id <= seen) return;
            sessionStorage.setItem('adminChatLast', last.id);

            // No sound on the admin side (turned off on request); the pop-up and tab count still show
            if (!cfg.onChats) {
                this.toast = last;
                clearTimeout(this.hideTimer);
                this.hideTimer = setTimeout(() => this.toast = null, 9000);
            }
            if (document.hidden) window.sitePush.show(last.name, last.body, last.url, 'chat-admin');
        },
    };
};
</script>
<?php $onChats = request()->is('admin/chats*'); ?>
<div id="chat-alerts" x-data="adminChatAlerts(<?php echo \Illuminate\Support\Js::from(['url' => route('admin.chat.alerts'), 'onChats' => $onChats])->toHtml() ?>)" x-cloak>
    <a class="cha-toast" x-show="toast" x-transition.opacity.duration.200ms :href="toast && toast.url" @click="toast = null">
        <span class="cha-avatar" x-text="toast && toast.name.charAt(0).toUpperCase()"></span>
        <span class="cha-text">
            <strong x-text="toast && toast.name"></strong>
            <span x-text="toast && toast.body"></span>
        </span>
        <button type="button" class="cha-close" @click.prevent.stop="toast = null" aria-label="Close">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
        </button>
    </a>

    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($onChats): ?>
        <div class="cha-ask" x-show="pushState === 'default' && !later" x-transition.opacity>
            <svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 8a6 6 0 0 0-12 0c0 7-3 9-3 9h18s-3-2-3-9" /><path d="M13.73 21a2 2 0 0 1-3.46 0" /></svg>
            <span>Get a notification on this device when a user writes — even when the admin panel is closed.</span>
            <button type="button" class="cha-on" @click="enable()">Turn on</button>
            <button type="button" class="cha-later" @click="later = true; localStorage.setItem('adminNotifyLater', '1')">Not now</button>
        </div>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>


<style>
    #chat-alerts [x-cloak] { display: none !important; }
    .cha-toast { position: fixed; right: 20px; bottom: 20px; z-index: 60; display: flex; align-items: center; gap: 12px; width: min(340px, calc(100vw - 40px)); padding: 12px 12px 12px 14px; border-radius: 14px; background: #fff; color: #1f2937; text-decoration: none; box-shadow: 0 10px 30px rgba(0,0,0,0.14), 0 0 0 1px rgba(0,0,0,0.05); }
    .cha-avatar { flex: none; display: grid; place-items: center; width: 40px; height: 40px; border-radius: 9999px; background: #C36720; color: #fff; font-weight: 700; font-size: 16px; }
    .cha-text { flex: 1; min-width: 0; display: flex; flex-direction: column; font-size: 13px; line-height: 1.35; }
    .cha-text strong { font-size: 14px; font-weight: 600; }
    .cha-text span { color: #6b7280; overflow: hidden; text-overflow: ellipsis; display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; }
    .cha-close { flex: none; align-self: flex-start; display: grid; place-items: center; width: 24px; height: 24px; border: 0; border-radius: 9999px; background: transparent; color: #9ca3af; cursor: pointer; }
    .cha-close:hover { background: rgba(0,0,0,0.06); color: #374151; }
    .cha-ask { position: fixed; left: 50%; bottom: 20px; transform: translateX(-50%); z-index: 60; display: flex; align-items: center; flex-wrap: wrap; gap: 8px 12px; width: min(560px, calc(100vw - 32px)); padding: 10px 14px; border-radius: 14px; background: #fff; color: #374151; font-size: 13px; line-height: 1.4; box-shadow: 0 10px 30px rgba(0,0,0,0.12), 0 0 0 1px rgba(0,0,0,0.05); }
    .cha-ask svg { flex: none; color: #C36720; }
    .cha-ask span { flex: 1 1 220px; }
    .cha-ask button { font: inherit; font-weight: 600; border-radius: 9999px; padding: 5px 13px; cursor: pointer; }
    .cha-on { background: #C36720; color: #fff; border: 0; }
    .cha-on:hover { background: #A9561A; }
    .cha-later { background: transparent; color: #6b7280; border: 1px solid rgba(0,0,0,0.15); }
    .dark .cha-toast, .dark .cha-ask { background: #18181b; color: #e5e7eb; box-shadow: 0 10px 30px rgba(0,0,0,0.5), 0 0 0 1px rgba(255,255,255,0.08); }
    .dark .cha-text span { color: #a1a1aa; }
    .dark .cha-later { color: #a1a1aa; border-color: rgba(255,255,255,0.15); }
</style>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/filament/chat-alerts.blade.php ENDPATH**/ ?>