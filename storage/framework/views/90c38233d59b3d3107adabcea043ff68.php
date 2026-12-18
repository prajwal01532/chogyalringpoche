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

    <?php echo $__env->make('partials.chat-voice', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    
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
                    if (r.sig !== this.sig) { this.sig = r.sig; window.dispatchEvent(new CustomEvent('chat-alerts-check')); await $wire.$refresh(); }
                } catch (e) {} finally { this.busy = false; }
            },
            isTyping(id) { return this.typingIds.includes(id); },

         }"
         x-init="$wire.setTimezone(Intl.DateTimeFormat().resolvedOptions().timeZone); setInterval(() => tick(), 1500);
                 document.addEventListener('visibilitychange', () => { if (!document.hidden) tick() })">

        <!-- Conversations -->
        <aside class="rcx-list">
            <div class="rcx-search">
                <input type="search" wire:model.live.debounce.400ms="search" placeholder="Search name or email">
            </div>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__empty_1 = true; $__currentLoopData = $conversations; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <?php $at = $this->localTime($c->last_at); ?>
                <button type="button" wire:click="select(<?php echo e($c->id); ?>)" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'c-'.e($c->id).''; ?>wire:key="c-<?php echo e($c->id); ?>"
                        x-on:contextmenu.prevent="$dispatch('rcx-ctx', { id: <?php echo e($c->id); ?>, name: <?php echo \Illuminate\Support\Js::from($c->display_name)->toHtml() ?>, x: $event.clientX, y: $event.clientY })"
                        class="rcx-conv <?php echo e($selected === $c->id ? 'is-active' : ''); ?> <?php echo e($c->unread_count ? 'is-unread' : ''); ?>">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c->avatar_url): ?><img class="rcx-initial" src="<?php echo e($c->avatar_url); ?>" alt=""><?php else: ?><span class="rcx-initial"><?php echo e($c->initial); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <span class="rcx-conv-text">
                        <span class="rcx-conv-top">
                            <strong><?php echo e($c->display_name); ?></strong>
                            <small><?php echo e($at ? $this->shortWhen($at) : ''); ?></small>
                        </span>
                        <span class="rcx-conv-last rcx-typing-text" x-show="isTyping(<?php echo e($c->id); ?>)" x-cloak>Typing…</span>
                        <span class="rcx-conv-last" x-show="!isTyping(<?php echo e($c->id); ?>)"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c->last_unsent_at && $c->last_from_admin): ?>You unsent a message <?php else: ?><?php echo e($c->last_from_admin ? 'You: ' : ''); ?><?php echo e($c->last_unsent_at ? '(unsent) ' : ''); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(trim((string) $c->last_body) === '' && $c->last_attachment_kind): ?><?php echo e(match ($c->last_attachment_kind) { 'image' => '📷 Photo', 'video' => '🎬 Video', 'voice' => '🎤 Voice message', 'audio' => '🎵 ' . $c->last_attachment_name, default => '📎 ' . $c->last_attachment_name }); ?><?php else: ?><?php echo e(\Illuminate\Support\Str::limit(str_replace("\n", ' ', $c->last_body), 60)); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></span>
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
        <section class="rcx-thread" x-ref="thread">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($current): ?>
                <header class="rcx-head" x-on:contextmenu.prevent="$dispatch('rcx-ctx', { id: <?php echo e($current->id); ?>, name: <?php echo \Illuminate\Support\Js::from($current->display_name)->toHtml() ?>, x: $event.clientX, y: $event.clientY })">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($current->avatar_url): ?><img class="rcx-initial" src="<?php echo e($current->avatar_url); ?>" alt=""><?php else: ?><span class="rcx-initial"><?php echo e($current->initial); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <div>
                        <strong><?php echo e($current->display_name); ?></strong>
                        <span class="rcx-typing-text" x-show="isTyping(<?php echo e($current->id); ?>)" x-cloak>Typing…</span>
                        <span x-show="!isTyping(<?php echo e($current->id); ?>)"><?php echo e($current->email); ?></span>
                    </div>
                    <span class="rcx-as">
                        Replying as <img src="<?php echo e($avatar); ?>" alt=""> <?php echo e(\App\Models\ChatMessage::RINPOCHE_NAME); ?>

                    </span>
                    <button type="button" class="rcx-head-more" title="Chat options"
                            x-on:click.stop="const r = $event.currentTarget.getBoundingClientRect(); $dispatch('rcx-ctx', { id: <?php echo e($current->id); ?>, name: <?php echo \Illuminate\Support\Js::from($current->display_name)->toHtml() ?>, x: r.right, y: r.bottom + 4, alignRight: true })">
                        <svg viewBox="0 0 24 24" width="18" height="18" fill="currentColor"><circle cx="5" cy="12" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="19" cy="12" r="1.8"/></svg>
                    </button>
                </header>

                <div class="rcx-body" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'body-'.e($current->id).''; ?>wire:key="body-<?php echo e($current->id); ?>"
                     x-data x-on:scroll.passive="$dispatch('rcx-close')"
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
                        <?php
                            $parts = $m->unsent_at ? null : $m->broadcastParts();
                            $q = $m->replyTo;
                            $who = $current->display_name;
                            $quoteLabel = $m->from_admin
                                ? ($q && $q->from_admin ? 'You replied to yourself' : 'You replied to ' . $who)
                                : ($q && !$q->from_admin ? $who . ' replied' : $who . ' replied to you');
                        ?>
                        <div <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'm-'.e($m->id).'-'.e($m->updated_at?->timestamp).''; ?>wire:key="m-<?php echo e($m->id); ?>-<?php echo e($m->updated_at?->timestamp); ?>" id="rcx-m-<?php echo e($m->id); ?>"
                             class="rcx-row <?php echo e($m->from_admin ? 'is-mine' : ''); ?> <?php echo e($starts ? 'starts' : ''); ?> <?php echo e(($m->student_reaction || $m->admin_reaction) && !$m->unsent_at ? 'has-reaction' : ''); ?>"
>
                            <?php
                                $meta = [
                                    'id' => $m->id,
                                    'mine' => (bool) $m->from_admin,
                                    'unsent' => (bool) $m->unsent_at,
                                    'reaction' => $m->admin_reaction,
                                    'text' => $parts ? trim(implode("\n\n", array_filter($parts))) : (string) $m->body,
                                    'who' => $who,
                                ];
                            ?>
                            <div class="rcx-col">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($q): ?>
                                    <button type="button" class="rcx-quote" x-on:click="const el = document.getElementById('rcx-m-<?php echo e($q->id); ?>'); if (el) { el.scrollIntoView({ behavior: 'smooth', block: 'center' }); el.classList.remove('is-flash'); void el.offsetWidth; el.classList.add('is-flash') }">
                                        <span class="rcx-quote-label"><svg viewBox="0 0 24 24" width="11" height="11" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14L4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 010 11H11"/></svg><?php echo e($quoteLabel); ?></span>
                                        <span class="rcx-quote-text"><?php echo e($q->snippet()); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($q->unsent_at): ?> <em>(unsent)</em><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></span>
                                    </button>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="rcx-line">
                                    <div class="rcx-bubble-wrap">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($m->hasAttachment()): ?>
                                            <?php $fileUrl = route('admin.chat.file', $m->id); ?>
                                            <div class="rcx-att <?php echo e($m->unsent_at ? 'is-unsent' : ''); ?> <?php echo e($m->removed_by_student_at ? 'is-removed' : ''); ?>" title="<?php echo e($at->format('l, F j, Y g:i A')); ?>">
                                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($m->attachment_kind === 'image'): ?>
                                                    <a href="<?php echo e($fileUrl); ?>" target="_blank" rel="noopener"><img src="<?php echo e($fileUrl); ?>" alt="<?php echo e($m->attachment_name); ?>" loading="lazy" x-on:load="const b = $el.closest('.rcx-body'); if (b && b.scrollHeight - b.scrollTop - b.clientHeight < 400) b.scrollTop = b.scrollHeight"></a>
                                                <?php elseif(in_array($m->attachment_kind, ['voice', 'audio'], true)): ?>
                                                    <?php echo $__env->make('partials.chat-voice-player', ['url' => $fileUrl, 'duration' => $m->attachment_duration, 'name' => $m->attachment_kind === 'audio' ? $m->attachment_name : null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                                <?php elseif($m->attachment_kind === 'video'): ?>
                                                    <video src="<?php echo e($fileUrl); ?>" controls preload="metadata" playsinline></video>
                                                <?php else: ?>
                                                    <a class="rcx-filecard" href="<?php echo e($fileUrl); ?>" target="_blank" rel="noopener">
                                                        <span class="rcx-fileicon"><svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"><path d="M14 3H7a2 2 0 00-2 2v14a2 2 0 002 2h10a2 2 0 002-2V8z"/><path d="M14 3v5h5"/></svg></span>
                                                        <span class="rcx-filemeta"><strong><?php echo e($m->attachment_name); ?></strong><small><?php echo e(\App\Models\ChatMessage::humanSize((int) $m->attachment_size)); ?></small></span>
                                                    </a>
                                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                            </div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$m->hasAttachment() || trim((string) $m->body) !== ''): ?>
                                            <div class="rcx-bubble <?php echo e($m->unsent_at ? 'is-unsent' : ''); ?> <?php echo e($m->removed_by_student_at ? 'is-removed' : ''); ?>" title="<?php echo e($at->format('l, F j, Y g:i A')); ?>"><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($parts): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($parts['greeting']): ?><?php echo e($parts['greeting']); ?><?php echo e("\n\n"); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?><strong style="font-weight:700"><?php echo \App\Models\ChatMessage::linkify($parts['subject']); ?></strong><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($parts['text']): ?><?php echo e("\n\n"); ?><?php echo \App\Models\ChatMessage::linkify($parts['text']); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?> <?php else: ?><?php echo \App\Models\ChatMessage::linkify($m->body); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></div>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(($m->student_reaction || $m->admin_reaction) && !$m->unsent_at): ?>
                                            <button type="button" class="rcx-reacts" x-on:click.stop="$dispatch('rcx-pop', { type: 'react', m: <?php echo \Illuminate\Support\Js::from($meta)->toHtml() ?>, anchor: $event.currentTarget })" title="<?php echo e(trim(($m->student_reaction ? $who . ': ' . $m->student_reaction : '') . ($m->admin_reaction ? '  You: ' . $m->admin_reaction : ''))); ?>"><?php echo e($m->student_reaction); ?><?php echo e($m->admin_reaction); ?></button>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <div class="rcx-tools">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if (! ($m->unsent_at)): ?>
                                            <button type="button" x-on:click.stop="$dispatch('rcx-pop', { type: 'react', m: <?php echo \Illuminate\Support\Js::from($meta)->toHtml() ?>, anchor: $event.currentTarget })" title="React">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="9"/><path d="M8.5 14.5s1.3 2 3.5 2 3.5-2 3.5-2"/><path d="M9 9.5h.01M15 9.5h.01" stroke-width="3"/></svg>
                                            </button>
                                            <button type="button" wire:click="startReply(<?php echo e($m->id); ?>)" title="Reply">
                                                <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14L4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 010 11H11"/></svg>
                                            </button>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <button type="button" x-on:click.stop="$dispatch('rcx-pop', { type: 'menu', m: <?php echo \Illuminate\Support\Js::from($meta)->toHtml() ?>, anchor: $event.currentTarget })" title="More">
                                            <svg viewBox="0 0 24 24" width="16" height="16" fill="currentColor"><circle cx="5" cy="12" r="1.8"/><circle cx="12" cy="12" r="1.8"/><circle cx="19" cy="12" r="1.8"/></svg>
                                        </button>
                                    </div>
                                </div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($m->unsent_at || $m->removed_by_student_at): ?>
                                    <div class="rcx-flag">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($m->unsent_at): ?>
                                            <?php echo e($m->from_admin ? 'You unsent this for everyone' : $who . ' unsent this'); ?> · <?php echo e($this->localTime($m->unsent_at)->format('M j, g:i A')); ?>

                                        <?php else: ?>
                                            <?php echo e($who); ?> removed this from their chat · <?php echo e($this->localTime($m->removed_by_student_at)->format('M j, g:i A')); ?>

                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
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

                <div class="rcx-foot">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($replyingTo): ?>
                    <div class="rcx-replybar">
                        <div>
                            <strong>Replying to <?php echo e($replyingTo->from_admin ? 'yourself' : $current->display_name); ?></strong>
                            <span><?php echo e($replyingTo->snippet()); ?></span>
                        </div>
                        <button type="button" wire:click="cancelReply" title="Cancel reply">✕</button>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($uploads): ?>
                    <div class="rcx-tray">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $uploads; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $u): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php
                                $isImg = str_starts_with((string) $u->getMimeType(), 'image/') && in_array(strtolower($u->getClientOriginalExtension()), ['jpg', 'jpeg', 'png', 'gif', 'webp'], true);
                                try { $preview = $isImg ? $u->temporaryUrl() : null; } catch (\Throwable $e) { $preview = null; }
                            ?>
                            <div class="rcx-chip" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'up-'.e($i).'-'.e($u->getFilename()).''; ?>wire:key="up-<?php echo e($i); ?>-<?php echo e($u->getFilename()); ?>">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($preview): ?><img src="<?php echo e($preview); ?>" alt=""><?php else: ?><span class="rcx-chip-icon"><?php echo e(str_starts_with((string) $u->getMimeType(), 'video/') ? '🎬' : '📎'); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <span class="rcx-chip-name" title="<?php echo e($u->getClientOriginalName()); ?>"><?php echo e($u->getClientOriginalName()); ?></span>
                                <button type="button" wire:click="removeUpload(<?php echo e($i); ?>)" title="Remove file">✕</button>
                            </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['uploads.*'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="rcx-error" style="padding-top: 8px;"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <p class="rcx-uploading" wire:loading wire:target="uploads">Uploading…</p>
                <form class="rcx-compose" wire:submit="sendReply"
                      x-data
                      x-on:chat-sent.window="$refs.box.style.height = 'auto'"
                      x-on:chat-reply.window="$nextTick(() => $refs.box.focus())">
                    <label class="rcx-attach" title="Attach a photo, video or document">
                        <input type="file" wire:model="uploads" multiple accept="<?php echo e(collect(\App\Models\ChatMessage::ATTACHMENT_TYPES)->map(fn ($e) => '.' . $e)->implode(',')); ?>" style="display:none">
                        <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M21.4 11.1l-8.6 8.6a5.5 5.5 0 01-7.8-7.8l8.6-8.6a3.7 3.7 0 015.2 5.2l-8.6 8.6a1.8 1.8 0 01-2.6-2.6l7.9-7.9"/></svg>
                    </label>
                    <!-- Voice message: tap the mic, talk, send. wire:ignore keeps the recorder alive through refreshes. -->
                    <div wire:ignore class="rcx-voice"
                         x-data="{
                            recording: false, secs: 0, rec: null, busy: false, error: '',
                            async start() {
                                this.error = '';
                                const r = window.chatVoiceRecorder();
                                const texts = {
                                    insecure: 'Voice messages need a secure page: open the admin with https:// (on other devices use the https address from npm run dev:https).',
                                    denied: 'The microphone is blocked. Click the lock icon next to the address, allow Microphone, then try again.',
                                    missing: 'No microphone was found on this device.',
                                    busy: 'The microphone is being used by another app. Close it and try again.',
                                    unsupported: 'This browser can’t record voice messages.',
                                };
                                const before = window.chatMicProblem(null);
                                if (before) { this.error = texts[before]; return; }
                                try { await r.start((s) => { this.secs = s; if (s >= <?php echo e(\App\Models\ChatMessage::VOICE_MAX_SECONDS); ?>) this.send(); }); }
                                catch (e) { r.cancel(); this.error = texts[window.chatMicProblem(e)] || texts.denied; return; }
                                this.rec = r; this.recording = true; this.secs = 0;
                            },
                            cancel() { if (this.rec) this.rec.cancel(); this.rec = null; this.recording = false; this.secs = 0; },
                            async send() {
                                if (!this.recording || !this.rec) return;
                                this.recording = false;
                                const r = this.rec; this.rec = null;
                                const out = await r.stop();
                                this.secs = 0;
                                if (!out || !out.file.size) return;
                                this.busy = true;
                                $wire.upload('voiceNote', out.file,
                                    () => { $wire.sendVoice(out.duration).finally(() => { this.busy = false; }); },
                                    () => { this.busy = false; this.error = 'The voice message could not be sent. Please try again.'; });
                            },
                         }"
                         x-on:keydown.escape.window="if (recording) cancel()"
                         x-on:chat-switch.window="cancel()">
                        <button type="button" class="vrec-mic" x-show="!recording && !busy" x-on:click="start()" title="Record a voice message" aria-label="Record a voice message">
                            <svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="3" width="6" height="11" rx="3"/><path d="M5 11a7 7 0 0014 0M12 18v3"/></svg>
                        </button>
                        <div class="rcx-voice-bar" x-show="recording || busy" x-cloak>
                            <div class="vrec" role="status">
                                <button type="button" class="vrec-cancel" x-show="recording" x-on:click="cancel()" title="Cancel recording" aria-label="Cancel recording">
                                    <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18" /></svg>
                                </button>
                                <span class="vrec-dot" x-show="recording" aria-hidden="true"></span>
                                <span class="vrec-time" x-show="recording" x-text="window.chatVoiceFmt(secs)"></span>
                                <span class="vrec-label" x-text="recording ? 'Recording…' : 'Sending voice message…'"></span>
                            </div>
                            <button type="button" class="rcx-voice-send" x-show="recording" x-on:click="send()">Send</button>
                        </div>
                        <p class="rcx-voice-error" x-show="error" x-cloak x-text="error" x-on:click="error = ''"></p>
                    </div>
                    <textarea x-ref="box" wire:model="reply" rows="1" maxlength="<?php echo e(\App\Models\ChatMessage::MAX_LENGTH); ?>"
                              placeholder="Write a reply as <?php echo e(\App\Models\ChatMessage::RINPOCHE_NAME); ?>…"
                              x-on:input="$el.style.height = 'auto'; $el.style.height = Math.min($el.scrollHeight, 160) + 'px';
                                          if (!$el.value.trim()) { if ($el._ping) { $el._ping = 0; $wire.typing(false) } }
                                          else if (Date.now() - ($el._ping || 0) > 2500) { $el._ping = Date.now(); $wire.typing(true) }"
                              x-on:chat-sent.window="$el._ping = 0"
                              x-on:keydown.enter="if (!$event.shiftKey && !$event.isComposing) { $event.preventDefault(); $wire.sendReply() }"></textarea>
                    <button type="submit" wire:loading.attr="disabled" wire:target="sendReply, uploads">Send</button>
                </form>
                </div>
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

        <!-- Messenger-style emoji bar, More menu and "Remove" box. wire:ignore keeps them out of Livewire's
             page refreshes; each message's buttons just send an "rcx-pop" event with that message's details. -->
        <div wire:ignore class="rcx-layer"
             x-data="{
                pop: null,
                dialog: null,
                row: null,
                open(d) {
                    if (this.pop && this.pop.type === d.type && this.pop.id === d.m.id) return this.close();
                    this.close();
                    this.row = d.anchor.closest('.rcx-row');
                    if (this.row) this.row.classList.add('is-active');
                    this.pop = { ...d.m, type: d.type, x: -9999, y: -9999, ready: false };
                    this.$nextTick(() => requestAnimationFrame(() => this.place(d.anchor)));
                },
                place(anchor) {
                    const p = this.$refs.pop, thread = document.querySelector('.rcx-thread'), bodyEl = document.querySelector('.rcx-body');
                    if (!this.pop || !p || !thread || !bodyEl || !anchor.isConnected) return this.close();
                    const box = thread.getBoundingClientRect(), body = bodyEl.getBoundingClientRect();
                    const r = anchor.getBoundingClientRect(), w = p.offsetWidth, h = p.offsetHeight;
                    let top = r.top - h - 6;                                          // above the message
                    if (top < body.top + 4) top = r.bottom + 6;                       // no room: below it
                    if (top + h > box.bottom - 8) top = Math.max(body.top + 4, box.bottom - h - 8);
                    let left = r.left + r.width / 2 - w / 2;
                    left = Math.max(box.left + 8, Math.min(left, box.right - w - 8));
                    this.pop = { ...this.pop, x: Math.round(left), y: Math.round(top), ready: true };
                },
                close() {
                    if (this.row) this.row.classList.remove('is-active');
                    this.row = null;
                    this.pop = null;
                },
                react(e) { if (!this.pop) return; const id = this.pop.id; this.close(); $wire.react(id, e); },
                reply() { if (!this.pop) return; const id = this.pop.id; this.close(); $wire.startReply(id); },
                copy() { if (!this.pop) return; const t = this.pop.text; this.close(); if (navigator.clipboard) navigator.clipboard.writeText(t); },
                askRemove() {
                    const m = this.pop; this.close();
                    if (!m) return;
                    this.dialog = { id: m.id, who: m.who, canUnsend: m.mine && !m.unsent, choice: m.mine && !m.unsent ? 'unsend' : 'remove' };
                },
                confirmRemove() {
                    const d = this.dialog; this.dialog = null;
                    if (d) d.choice === 'unsend' ? $wire.unsend(d.id) : $wire.removeForMe(d.id);
                },
                // Right-click on a conversation (or the ⋯ in the chat header): Clear chat
                ctx: null,
                clearing: null,
                openCtx(d) {
                    this.close();
                    this.ctx = { ...d, left: -9999, top: -9999, ready: false };
                    this.$nextTick(() => {
                        const el = this.$refs.ctx; if (!el || !this.ctx) return;
                        const w = el.offsetWidth, h = el.offsetHeight;
                        let left = d.alignRight ? d.x - w : d.x, top = d.y;
                        left = Math.max(8, Math.min(left, window.innerWidth - w - 8));
                        if (top + h > window.innerHeight - 8) top = Math.max(8, top - h);
                        this.ctx = { ...this.ctx, left: Math.round(left), top: Math.round(top), ready: true };
                    });
                },
                askClear() { const c = this.ctx; this.ctx = null; if (c) this.clearing = { id: c.id, name: c.name }; },
                confirmClear() { const c = this.clearing; this.clearing = null; if (c) $wire.clearChat(c.id); },
             }"
             x-on:rcx-ctx.window="openCtx($event.detail)"
             x-on:rcx-pop.window="open($event.detail)"
             x-on:rcx-close.window="close()"
             x-on:resize.window="close(); ctx = null"
             x-on:scroll.window.capture="ctx = null"
             x-on:keydown.escape.window="if (clearing) clearing = null; else if (dialog) dialog = null; else if (ctx) ctx = null; else close()">

            <div class="rcx-pop rcx-ctx" x-ref="ctx" x-show="ctx" x-cloak
                 :style="ctx ? 'left:' + ctx.left + 'px;top:' + ctx.top + 'px;opacity:' + (ctx.ready ? 1 : 0) : ''"
                 x-on:click.outside="ctx = null" x-on:contextmenu.outside="if (!$event.target.closest('.rcx-conv, .rcx-head')) ctx = null">
                <div class="rcx-pop-menu" role="menu">
                    <button type="button" role="menuitem" class="is-danger" x-on:click="askClear()">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/></svg>Clear chat
                    </button>
                </div>
            </div>

            <!-- "Clear chat" asks first -->
            <div class="rcx-dialog-backdrop" x-show="clearing" x-cloak x-transition.opacity.duration.120ms x-on:click.self="clearing = null">
                <div class="rcx-dialog rcx-clear" role="alertdialog" aria-modal="true">
                    <h3>Clear chat with <span x-text="clearing ? clearing.name : ''"></span>?</h3>
                    <p>All messages, photos, voice messages and files in this chat will be deleted — for you <strong>and</strong> for <span x-text="clearing ? clearing.name : ''"></span>. The chat starts fresh on both sides. This can’t be undone.</p>
                    <div class="rcx-dialog-actions">
                        <button type="button" x-on:click="clearing = null">Cancel</button>
                        <button type="button" class="is-primary is-danger" x-on:click="confirmClear()">Clear chat</button>
                    </div>
                </div>
            </div>

            <div class="rcx-pop" x-ref="pop" x-show="pop" x-cloak
                 :style="pop ? 'left:' + pop.x + 'px;top:' + pop.y + 'px;opacity:' + (pop.ready ? 1 : 0) : ''"
                 x-on:click.outside="if (!$event.target.closest('.rcx-tools, .rcx-reacts')) close()">
                <div class="rcx-pop-react" role="menu" x-show="pop && pop.type === 'react'">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $reactions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <button type="button" role="menuitem" x-on:click="react(<?php echo \Illuminate\Support\Js::from($e)->toHtml() ?>)" :class="{ 'is-on': !!pop && pop.reaction === <?php echo \Illuminate\Support\Js::from($e)->toHtml() ?> }"><?php echo e($e); ?></button>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
                <div class="rcx-pop-menu" role="menu" x-show="pop && pop.type === 'menu'">
                    <button type="button" role="menuitem" x-show="!!pop && !pop.unsent" x-on:click="reply()">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M9 14L4 9l5-5"/><path d="M4 9h10.5a5.5 5.5 0 010 11H11"/></svg>Reply
                    </button>
                    <button type="button" role="menuitem" x-show="!!pop && !!pop.text" x-on:click="copy()">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="9" y="9" width="12" height="12" rx="2"/><path d="M5 15V5a2 2 0 012-2h10"/></svg>Copy
                    </button>
                    <button type="button" role="menuitem" class="is-danger" x-on:click="askRemove()">
                        <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 7h16M10 11v6M14 11v6M6 7l1 12a2 2 0 002 2h6a2 2 0 002-2l1-12M9 7V4h6v3"/></svg>Remove
                    </button>
                </div>
            </div>

            <!-- "Remove" asks first, like Messenger -->
            <div class="rcx-dialog-backdrop" x-show="dialog" x-cloak x-transition.opacity.duration.120ms x-on:click.self="dialog = null">
                <div class="rcx-dialog" role="alertdialog" aria-modal="true">
                    <h3>Who do you want to remove this message for?</h3>
                    <label class="rcx-dialog-opt" x-show="dialog && dialog.canUnsend">
                        <input type="radio" name="rcx-remove-choice" value="unsend" :checked="!!dialog && dialog.choice === 'unsend'" x-on:change="dialog.choice = 'unsend'">
                        <span><strong>Unsend for everyone</strong><small><span x-text="dialog ? dialog.who : ''"></span> will see “Message unsent”. You keep a copy, marked as unsent.</small></span>
                    </label>
                    <label class="rcx-dialog-opt">
                        <input type="radio" name="rcx-remove-choice" value="remove" :checked="!!dialog && dialog.choice === 'remove'" x-on:change="dialog.choice = 'remove'">
                        <span><strong>Remove for you</strong><small>It disappears from this admin chat only. <span x-text="dialog ? dialog.who : ''"></span> will still see it.</small></span>
                    </label>
                    <div class="rcx-dialog-actions">
                        <button type="button" x-on:click="dialog = null">Cancel</button>
                        <button type="button" class="is-primary" x-on:click="confirmRemove()">Remove</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .rcx { position: relative; display: grid; grid-template-columns: 320px 1fr; grid-template-rows: minmax(0, 1fr); height: calc(100vh - 220px); min-height: 480px; border-radius: 14px; overflow: hidden; background: #fff; box-shadow: 0 0 0 1px rgba(0,0,0,0.07); font-size: 14px; color: #2C2520; }
        /* The pop-ups layer must not take a grid cell, or the chat column only gets half the height */
        .rcx-layer { position: absolute; top: 0; left: 0; width: 0; height: 0; }
        @media (max-width: 900px) { .rcx { grid-template-columns: 1fr; grid-template-rows: auto; height: auto; } .rcx-list { max-height: 280px; } .rcx-thread { height: 70vh; } }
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
        .rcx-body { flex: 1; overflow-y: auto; overflow-x: hidden; padding: 8px 16px 16px; }
        .rcx-sep { text-align: center; font-size: 11px; font-weight: 600; color: #8A7860; margin: 16px 0 8px; }
        .rcx-row { display: flex; margin-top: 2px; }
        .rcx-row.starts { margin-top: 10px; }
        .rcx-row.is-mine { justify-content: flex-end; }
        .rcx-col { display: flex; flex-direction: column; max-width: 78%; }
        .rcx-row.is-mine .rcx-col { align-items: flex-end; }
        .rcx-bubble { padding: 8px 12px; border-radius: 18px; background: #F1ECE5; line-height: 1.4; white-space: pre-wrap; overflow-wrap: anywhere; }
        .rcx-row.is-mine .rcx-bubble { background: #D87C2E; color: #fff; }
        .rcx-line { display: flex; align-items: center; gap: 4px; max-width: 100%; }
        .rcx-row.is-mine .rcx-line { flex-direction: row-reverse; }
        .rcx-bubble-wrap { position: relative; min-width: 0; }
        .rcx-row.has-reaction .rcx-bubble-wrap { margin-bottom: 14px; }
        .rcx-bubble.is-unsent { box-shadow: inset 0 0 0 1.5px rgba(180,35,24,0.35); }
        .rcx-row.is-mine .rcx-bubble.is-unsent { background: #F1ECE5; color: #2C2520; }
        .rcx-bubble.is-removed { box-shadow: inset 0 0 0 1.5px rgba(138,120,96,0.5); }
        .rcx-bubble .chat-link { color: #B45F1C; text-decoration: underline; text-underline-offset: 2px; overflow-wrap: anywhere; }
        .rcx-row.is-mine .rcx-bubble .chat-link { color: #fff; }
        .rcx-row.is-mine .rcx-bubble.is-unsent .chat-link { color: #B45F1C; }
        .rcx-att { display: block; max-width: 280px; }
        .rcx-att + .rcx-bubble { margin-top: 3px; }
        .rcx-row.is-mine .rcx-att { margin-left: auto; }
        .rcx-att img { display: block; max-width: 100%; max-height: 320px; border-radius: 16px; object-fit: cover; background: #F1ECE5; }
        .rcx-att video { display: block; width: 280px; max-width: 100%; max-height: 340px; border-radius: 16px; background: #000; }
        .rcx-att.is-unsent img, .rcx-att.is-unsent video, .rcx-att.is-unsent .rcx-filecard { box-shadow: 0 0 0 1.5px rgba(180,35,24,0.35); }
        .rcx-att.is-removed img, .rcx-att.is-removed video, .rcx-att.is-removed .rcx-filecard { box-shadow: 0 0 0 1.5px rgba(138,120,96,0.5); }
        .rcx-filecard { display: flex; align-items: center; gap: 10px; padding: 10px 12px; border-radius: 16px; background: #F1ECE5; color: #2C2520; text-decoration: none; min-width: 0; max-width: 280px; }
        .rcx-row.is-mine .rcx-filecard { background: #FBE9D8; }
        .rcx-fileicon { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; border-radius: 10px; background: #fff; color: #D87C2E; }
        .rcx-filemeta { min-width: 0; line-height: 1.25; }
        .rcx-filemeta strong { display: block; font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .rcx-filemeta small { font-size: 11px; color: #8A7860; }
        .rcx-attach { flex: none; display: inline-flex; align-items: center; justify-content: center; width: 38px; height: 38px; border-radius: 9999px; color: #D87C2E; cursor: pointer; }
        .rcx-attach:hover { background: #FAF3EA; }
        .rcx-tray { display: flex; flex-wrap: wrap; gap: 6px; padding: 8px 16px 0; }
        .rcx-chip { display: inline-flex; align-items: center; gap: 6px; padding: 4px; border-radius: 10px; background: #F4F0EA; font-size: 12px; }
        .rcx-chip img { width: 32px; height: 32px; border-radius: 7px; object-fit: cover; }
        .rcx-chip-icon { width: 32px; text-align: center; font-size: 16px; }
        .rcx-chip-name { max-width: 180px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .rcx-chip button { width: 22px; height: 22px; border: 0; border-radius: 9999px; background: transparent; color: #8A7860; cursor: pointer; }
        .rcx-chip button:hover { background: #E9E2D8; }
        .rcx-uploading { font-size: 12px; color: #D87C2E; padding: 6px 16px 0; }
        .rcx-flag { font-size: 11px; color: #B42318; margin-top: 3px; padding: 0 4px; }
        .rcx-tools { display: inline-flex; flex: none; opacity: 0; pointer-events: none; transition: opacity 0.12s ease; }
        .rcx-row:hover .rcx-tools, .rcx-row.is-active .rcx-tools { opacity: 1; pointer-events: auto; }
        .rcx-tools button { display: inline-flex; align-items: center; justify-content: center; width: 28px; height: 28px; padding: 0; border: 0; border-radius: 9999px; background: transparent; color: #A09080; cursor: pointer; }
        .rcx-tools button:hover, .rcx-tools button.is-on { background: #F1ECE5; color: #4A4038; }
        .rcx-reacts { position: absolute; bottom: -14px; padding: 1px 6px; border: 0; border-radius: 9999px; background: #fff; font-size: 13px; line-height: 20px; cursor: pointer; box-shadow: 0 1px 4px rgba(44,37,32,0.18); }
        .rcx-row:not(.is-mine) .rcx-reacts { right: 6px; }
        .rcx-row.is-mine .rcx-reacts { left: 6px; }
        .rcx-thread { position: relative; }
        .rcx-pop { position: fixed; z-index: 60; transition: opacity 0.1s ease; }
        .rcx-pop-react { display: flex; gap: 2px; padding: 5px 6px; border-radius: 9999px; background: #fff; box-shadow: 0 6px 24px rgba(44,37,32,0.18), 0 0 0 1px rgba(44,37,32,0.06); }
        .rcx-pop-react button { width: 36px; height: 36px; padding: 0; border: 0; border-radius: 9999px; background: transparent; font-size: 22px; line-height: 1; cursor: pointer; transition: transform 0.12s ease; }
        .rcx-pop-react button:hover { transform: scale(1.22); }
        .rcx-pop-react button.is-on { background: #FAEBDD; }
        .rcx-pop-menu { display: flex; flex-direction: column; min-width: 170px; padding: 6px; border-radius: 12px; background: #fff; box-shadow: 0 6px 24px rgba(44,37,32,0.18), 0 0 0 1px rgba(44,37,32,0.06); }
        .rcx-pop-menu button { display: flex; align-items: center; gap: 10px; width: 100%; text-align: left; padding: 8px 10px; border: 0; border-radius: 8px; background: transparent; font-size: 14px; font-weight: 500; color: #2C2520; cursor: pointer; }
        .rcx-pop-menu button svg { flex: none; color: #6B5F56; }
        .rcx-pop-menu button:hover { background: #F6F1EA; }
        .rcx-pop-menu button.is-danger, .rcx-pop-menu button.is-danger svg { color: #B42318; }
        .rcx-dialog-backdrop { position: fixed; inset: 0; z-index: 60; display: flex; align-items: center; justify-content: center; padding: 16px; background: rgba(44,37,32,0.35); }
        .rcx-dialog { width: 100%; max-width: 380px; padding: 20px 18px 14px; border-radius: 14px; background: #fff; box-shadow: 0 16px 40px rgba(44,37,32,0.28); }
        .rcx-dialog h3 { margin: 0 0 12px; font-size: 15px; font-weight: 700; text-align: center; }
        .rcx-clear p { margin: 0 4px 4px; font-size: 13.5px; line-height: 1.5; color: #6B5F56; text-align: center; }
        .rcx-dialog-actions button.is-danger { background: #B42318; }
        .rcx-dialog-actions button.is-danger:hover { background: #912018; }
        .rcx-head-more { flex: none; display: grid; place-items: center; width: 34px; height: 34px; margin-left: 4px; border: 0; border-radius: 9999px; background: transparent; color: #8A7860; cursor: pointer; }
        .rcx-head-more:hover { background: #F6F1EA; color: #2C2520; }
        .rcx-dialog-opt { display: flex; gap: 10px; align-items: flex-start; padding: 10px; border-radius: 10px; cursor: pointer; }
        .rcx-dialog-opt:hover { background: #F8F4EE; }
        .rcx-dialog-opt input { margin-top: 3px; accent-color: #D87C2E; flex: none; }
        .rcx-dialog-opt strong { display: block; font-size: 14px; font-weight: 600; }
        .rcx-dialog-opt small { display: block; margin-top: 2px; font-size: 12px; line-height: 1.4; color: #8A7860; }
        .rcx-dialog-actions { display: flex; justify-content: flex-end; gap: 8px; margin-top: 12px; }
        .rcx-dialog-actions button { padding: 8px 16px; border: 0; border-radius: 8px; background: transparent; font-size: 14px; font-weight: 600; color: #C36720; cursor: pointer; }
        .rcx-dialog-actions button:hover { background: #FAF3EA; }
        .rcx-dialog-actions button.is-primary { background: #D87C2E; color: #fff; }
        .rcx-dialog-actions button.is-primary:hover { background: #C36720; }
        .rcx-quote { display: flex; flex-direction: column; gap: 2px; max-width: 100%; margin: 0 0 -10px; padding: 0 0 12px; border: 0; background: none; text-align: left; cursor: pointer; }
        .rcx-row.is-mine .rcx-quote { align-items: flex-end; text-align: right; }
        .rcx-quote-label { display: inline-flex; align-items: center; gap: 4px; font-size: 11px; color: #8A7860; padding: 0 4px; }
        .rcx-quote-text { display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden; padding: 7px 12px 16px; border-radius: 16px; background: #F8F5F1; color: #9A8B7C; font-size: 13px; box-shadow: inset 0 0 0 1px rgba(44,37,32,0.06); line-height: 1.35; }
        .rcx-row.is-flash .rcx-bubble { animation: rcx-flash 1.2s ease; }
        @keyframes rcx-flash { 0%, 40% { box-shadow: 0 0 0 3px rgba(216,124,46,0.45); } 100% { box-shadow: 0 0 0 3px rgba(216,124,46,0); } }
        .rcx-replybar { display: flex; align-items: center; gap: 8px; padding: 8px 16px 0; }
        .rcx-replybar div { flex: 1; min-width: 0; line-height: 1.3; }
        .rcx-replybar strong { display: block; font-size: 12px; font-weight: 600; }
        .rcx-replybar span { display: block; font-size: 12px; color: #8A7860; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .rcx-replybar button { flex: none; width: 26px; height: 26px; border: 0; border-radius: 9999px; background: transparent; color: #8A7860; cursor: pointer; }
        .rcx-replybar button:hover { background: #F1ECE5; }
        .rcx-meta { font-size: 11px; color: #A09080; margin-top: 3px; padding: 0 4px; }
        .rcx-foot { border-top: 1px solid rgba(0,0,0,0.07); }
        .rcx-compose { position: relative; }
        .rcx-voice { display: contents; }
        .rcx-voice-bar { position: absolute; inset: 0; z-index: 2; display: flex; align-items: center; gap: 8px; padding: 10px 16px 10px 10px; background: #fff; }
        .rcx-voice-send { flex: none; border: 0; border-radius: 9999px; background: #D87C2E; color: #fff; font-weight: 600; padding: 9px 18px; cursor: pointer; }
        .rcx-voice-error { position: absolute; left: 16px; bottom: 100%; margin: 0 0 4px; padding: 4px 10px; border-radius: 8px; background: #FDECEA; color: #B42318; font-size: 12px; cursor: pointer; }
        .rcx-compose { display: flex; align-items: flex-end; gap: 6px; padding: 10px 16px 10px 10px; }
        .rcx-compose textarea { flex: 1; resize: none; border: 0; outline: none; border-radius: 20px; background: #F4F0EA; padding: 9px 14px; font: inherit; line-height: 1.4; max-height: 160px; color: #2C2520; }
        .rcx-compose > button[type=submit] { flex: none; border: 0; border-radius: 9999px; background: #D87C2E; color: #fff; font-weight: 600; padding: 9px 18px; cursor: pointer; }
        .rcx-compose > button[type=submit]:disabled { opacity: 0.6; }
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