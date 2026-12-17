<?php if (isset($component)) { $__componentOriginal166a02a7c5ef5a9331faf66fa665c256 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'filament-panels::components.page.index','data' => []] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('filament-panels::page'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes([]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

    
    <div class="rcx" wire:poll.30s
         x-data="{
            typingIds: <?php echo \Illuminate\Support\Js::from($typingNow)->toHtml() ?>,
            sig: <?php echo \Illuminate\Support\Js::from($sig)->toHtml() ?>,
            busy: false,
            async tick() {
                if (document.hidden || this.busy) return;
                this.busy = true;
                try {
                    const r = await $wire.pulse();
                    this.typingIds = r.typing;
                    if (r.sig !== this.sig) { this.sig = r.sig; await $wire.$refresh(); }
                } catch (e) {} finally { this.busy = false; }
            },
            isTyping(id) { return this.typingIds.includes(id); },
         }"
         x-init="$wire.setTimezone(Intl.DateTimeFormat().resolvedOptions().timeZone); setInterval(() => tick(), 1500)">

        <!-- Conversations -->
        <aside class="rcx-list">
            <div class="rcx-search">
                <input type="search" wire:model.live.debounce.400ms="search" placeholder="Search name or email">
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php $at = $this->localTime($c->last_at); ?>
                <button type="button" wire:click="select(<?php echo e($c->id); ?>)" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'c-'.e($c->id).''; ?>wire:key="c-<?php echo e($c->id); ?>"
                        class="rcx-conv <?php echo e($selected === $c->id ? 'is-active' : ''); ?> <?php echo e($c->unread_count ? 'is-unread' : ''); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c->avatar_url): ?><img class="rcx-initial" src="<?php echo e($c->avatar_url); ?>" alt=""><?php else: ?><span class="rcx-initial"><?php echo e($c->initial); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <span class="rcx-conv-text">
                        <span class="rcx-conv-top">
                            <strong><?php echo e($c->display_name); ?></strong>
                            <small><?php echo e($at ? $this->shortWhen($at) : ''); ?></small>
                        </span>
                        <span class="rcx-conv-last rcx-typing-text" x-show="isTyping(<?php echo e($c->id); ?>)" x-cloak>Typing…</span>
                        <span class="rcx-conv-last" x-show="!isTyping(<?php echo e($c->id); ?>)"><?php echo e($c->last_from_admin ? 'You: ' : ''); ?><?php echo e(\Illuminate\Support\Str::limit(str_replace("\n", ' ', $c->last_body), 60)); ?></span>
                    </span>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c->unread_count): ?>
                        <span class="rcx-dot"><?php echo e($c->unread_count); ?></span>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                <p class="rcx-muted" style="padding: 24px 16px;">No chats yet. When a user writes from their dashboard, the conversation appears here.</p>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </aside>

        <!-- Thread -->
        <section class="rcx-thread">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($current): ?>
                <header class="rcx-head">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($current->avatar_url): ?><img class="rcx-initial" src="<?php echo e($current->avatar_url); ?>" alt=""><?php else: ?><span class="rcx-initial"><?php echo e($current->initial); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div>
                        <strong><?php echo e($current->display_name); ?></strong>
                        <span class="rcx-typing-text" x-show="isTyping(<?php echo e($current->id); ?>)" x-cloak>Typing…</span>
                        <span x-show="!isTyping(<?php echo e($current->id); ?>)"><?php echo e($current->email); ?></span>
                    </div>
                    <span class="rcx-as">
                        Replying as <img src="<?php echo e($avatar); ?>" alt=""> <?php echo e(\App\Models\ChatMessage::RINPOCHE_NAME); ?>

                    </span>
                </header>

                <div class="rcx-body" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'body-'.e($current->id).''; ?>wire:key="body-<?php echo e($current->id); ?>"
                     x-data
                     x-init="$el.scrollTop = $el.scrollHeight;
                             new MutationObserver(() => { if ($el.scrollHeight - $el.scrollTop - $el.clientHeight < 240) $el.scrollTop = $el.scrollHeight })
                                 .observe($el, { childList: true, subtree: true })"
                     x-on:chat-sent.window="$nextTick(() => $el.scrollTop = $el.scrollHeight)">
                    <?php $prevDay = null; $prev = null; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $thread; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $m): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <?php
                            $at = $this->localTime($m->created_at);
                            $day = $at->toDateString();
                            $next = $thread[$i + 1] ?? null;
                            $nextAt = $next ? $this->localTime($next->created_at) : null;
                            $starts = $day !== $prevDay || $prev?->from_admin !== $m->from_admin || abs($at->diffInMinutes($this->localTime($prev->created_at))) > 10;
                            $ends = !$next || $next->from_admin !== $m->from_admin || $nextAt->toDateString() !== $day || abs($nextAt->diffInMinutes($at)) > 10;
                        ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($day !== $prevDay): ?>
                            <div class="rcx-sep" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'd-'.e($m->id).''; ?>wire:key="d-<?php echo e($m->id); ?>"><?php echo e($this->dayLabel($at)); ?></div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'm-'.e($m->id).''; ?>wire:key="m-<?php echo e($m->id); ?>" class="rcx-row <?php echo e($m->from_admin ? 'is-mine' : ''); ?> <?php echo e($starts ? 'starts' : ''); ?>">
                            <div class="rcx-col">
                                <div class="rcx-bubble" title="<?php echo e($at->format('l, F j, Y g:i A')); ?>"><?php echo e($m->body); ?></div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ends): ?>
                                    <div class="rcx-meta">
                                        <?php echo e($at->format('g:i A')); ?>

                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($m->from_admin): ?>
                                            · <?php echo e($m->student_message_id ? 'Broadcast' : ($m->sender?->name ?? 'Admin')); ?>

                                            · <?php echo e($m->read_at ? 'Seen' : 'Sent'); ?>

                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </div>
                        </div>
                        <?php $prevDay = $day; $prev = $m; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>

                    <!-- The user is typing -->
                    <div class="rcx-row starts" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'typing-'.e($current->id).''; ?>wire:key="typing-<?php echo e($current->id); ?>" x-show="isTyping(<?php echo e($current->id); ?>)" x-cloak
                         x-effect="if (isTyping(<?php echo e($current->id); ?>)) $nextTick(() => { const b = $el.parentElement; if (b.scrollHeight - b.scrollTop - b.clientHeight < 240) b.scrollTop = b.scrollHeight })">
                        <div class="rcx-col">
                            <div class="rcx-bubble rcx-dots" aria-label="<?php echo e($current->display_name); ?> is typing"><i></i><i></i><i></i></div>
                        </div>
                    </div>
                </div>

                <form class="rcx-compose" wire:submit="sendReply"
                      x-data
                      x-on:chat-sent.window="$refs.box.style.height = 'auto'">
                    <textarea x-ref="box" wire:model="reply" rows="1" maxlength="<?php echo e(\App\Models\ChatMessage::MAX_LENGTH); ?>"
                              placeholder="Write a reply as <?php echo e(\App\Models\ChatMessage::RINPOCHE_NAME); ?>…"
                              x-on:input="$el.style.height = 'auto'; $el.style.height = Math.min($el.scrollHeight, 160) + 'px';
                                          if (!$el.value.trim()) { if ($el._ping) { $el._ping = 0; $wire.typing(false) } }
                                          else if (Date.now() - ($el._ping || 0) > 2500) { $el._ping = Date.now(); $wire.typing(true) }"
                              x-on:chat-sent.window="$el._ping = 0"
                              x-on:keydown.enter="if (!$event.shiftKey && !$event.isComposing) { $event.preventDefault(); $wire.sendReply() }"></textarea>
                    <button type="submit" wire:loading.attr="disabled" wire:target="sendReply">Send</button>
                </form>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['reply'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="rcx-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php else: ?>
                <div class="rcx-empty">
                    <img src="<?php echo e($avatar); ?>" alt="">
                    <p>Pick a conversation on the left. Replies are shown to the user as written by <?php echo e(\App\Models\ChatMessage::RINPOCHE_NAME); ?>.</p>
                </div>
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </section>
    </div>

    <style>
        .rcx { display: grid; grid-template-columns: 320px 1fr; height: calc(100vh - 220px); min-height: 480px; border-radius: 14px; overflow: hidden; background: #fff; box-shadow: 0 0 0 1px rgba(0,0,0,0.07); font-size: 14px; color: #2C2520; }
        @media (max-width: 900px) { .rcx { grid-template-columns: 1fr; height: auto; } .rcx-list { max-height: 280px; } .rcx-thread { height: 70vh; } }
        .rcx-muted { color: #8A7860; font-size: 13px; }
        .rcx-list { border-right: 1px solid rgba(0,0,0,0.07); overflow-y: auto; }
        .rcx-search { padding: 12px; position: sticky; top: 0; background: #fff; z-index: 1; }
        .rcx-search input { width: 100%; border: 0; border-radius: 9999px; background: #F4F0EA; padding: 8px 14px; font-size: 13px; outline: none; }
        .rcx-conv { display: flex; align-items: center; gap: 10px; width: 100%; padding: 10px 12px; margin: 0; border: 0; background: transparent; text-align: left; cursor: pointer; border-radius: 10px; }
        .rcx-conv:hover { background: #FAF6F0; }
        .rcx-conv.is-active { background: #FAF0E4; }
        .rcx-initial { flex: none; width: 40px; height: 40px; border-radius: 9999px; background: #EFE4D6; color: #C36720; font-weight: 700; display: inline-flex; align-items: center; justify-content: center; font-size: 15px; object-fit: cover; }
        .rcx-conv-text { min-width: 0; flex: 1; }
        .rcx-conv-top { display: flex; justify-content: space-between; gap: 8px; }
        .rcx-conv-top strong { font-weight: 500; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .rcx-conv-top small { flex: none; color: #8A7860; font-size: 11px; }
        .rcx-conv-last { display: block; color: #8A7860; font-size: 12px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .rcx-conv.is-unread strong, .rcx-conv.is-unread .rcx-conv-last { font-weight: 700; color: #2C2520; }
        .rcx-dot { flex: none; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 9999px; background: #D87C2E; color: #fff; font-size: 11px; font-weight: 700; line-height: 20px; text-align: center; }

        .rcx-thread { display: flex; flex-direction: column; min-height: 0; }
        .rcx-head { display: flex; align-items: center; gap: 10px; padding: 10px 16px; border-bottom: 1px solid rgba(0,0,0,0.07); }
        .rcx-head div { min-width: 0; flex: 1; line-height: 1.25; }
        .rcx-head strong { display: block; font-weight: 600; }
        .rcx-head div span { display: block; font-size: 12px; color: #8A7860; }
        .rcx-as { display: inline-flex; align-items: center; gap: 6px; font-size: 12px; color: #8A7860; }
        .rcx-as img { width: 22px; height: 22px; border-radius: 9999px; object-fit: cover; }
        .rcx-body { flex: 1; overflow-y: auto; padding: 8px 16px 16px; }
        .rcx-sep { text-align: center; font-size: 11px; font-weight: 600; color: #8A7860; margin: 16px 0 8px; }
        .rcx-row { display: flex; margin-top: 2px; }
        .rcx-row.starts { margin-top: 10px; }
        .rcx-row.is-mine { justify-content: flex-end; }
        .rcx-col { display: flex; flex-direction: column; max-width: 70%; }
        .rcx-row.is-mine .rcx-col { align-items: flex-end; }
        .rcx-bubble { padding: 8px 12px; border-radius: 18px; background: #F1ECE5; line-height: 1.4; white-space: pre-wrap; overflow-wrap: anywhere; }
        .rcx-row.is-mine .rcx-bubble { background: #D87C2E; color: #fff; }
        .rcx-meta { font-size: 11px; color: #A09080; margin-top: 3px; padding: 0 4px; }
        .rcx-compose { display: flex; align-items: flex-end; gap: 8px; padding: 10px 16px; border-top: 1px solid rgba(0,0,0,0.07); }
        .rcx-compose textarea { flex: 1; resize: none; border: 0; outline: none; border-radius: 20px; background: #F4F0EA; padding: 9px 14px; font: inherit; line-height: 1.4; max-height: 160px; color: #2C2520; }
        .rcx-compose button { flex: none; border: 0; border-radius: 9999px; background: #D87C2E; color: #fff; font-weight: 600; padding: 9px 18px; cursor: pointer; }
        .rcx-compose button:disabled { opacity: 0.6; }
        .rcx-error { color: #B42318; font-size: 12px; padding: 0 16px 10px; }
        [x-cloak] { display: none !important; }
        .rcx-typing-text { color: #D87C2E !important; font-style: italic; }
        .rcx-dots { display: inline-flex; align-items: center; gap: 4px; padding: 12px 14px; }
        .rcx-dots i { width: 7px; height: 7px; border-radius: 9999px; background: #A09080; animation: rcx-bounce 1.2s infinite ease-in-out; }
        .rcx-dots i:nth-child(2) { animation-delay: 0.15s; }
        .rcx-dots i:nth-child(3) { animation-delay: 0.3s; }
        @keyframes rcx-bounce { 0%, 60%, 100% { transform: translateY(0); opacity: 0.45; } 30% { transform: translateY(-4px); opacity: 1; } }
        .rcx-empty { flex: 1; display: flex; flex-direction: column; align-items: center; justify-content: center; text-align: center; gap: 12px; padding: 24px; color: #8A7860; }
        .rcx-empty img { width: 72px; height: 72px; border-radius: 9999px; object-fit: cover; }
    </style>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $attributes = $__attributesOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__attributesOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256)): ?>
<?php $component = $__componentOriginal166a02a7c5ef5a9331faf66fa665c256; ?>
<?php unset($__componentOriginal166a02a7c5ef5a9331faf66fa665c256); ?>
<?php endif; ?>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/filament/pages/chats.blade.php ENDPATH**/ ?>