
<div class="vp" x-data="chatVoicePlayer(<?php echo \Illuminate\Support\Js::from($url)->toHtml() ?>, <?php echo \Illuminate\Support\Js::from($duration ?? 0)->toHtml() ?>)" :class="{ 'is-failed': failed }">
    <button type="button" class="vp-btn" x-on:click.stop="toggle()" :aria-label="playing ? 'Pause' : 'Play'">
        <svg x-show="!playing" viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><path d="M8 5.5v13a1 1 0 001.5.86l10.4-6.5a1 1 0 000-1.72L9.5 4.64A1 1 0 008 5.5z"/></svg>
        <svg x-show="playing" x-cloak viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><rect x="6" y="5" width="4" height="14" rx="1"/><rect x="14" y="5" width="4" height="14" rx="1"/></svg>
    </button>
    <div class="vp-wave" x-on:click.stop="seek($event)"><template x-for="(h, i) in bars" :key="i"><i :style="'height:' + h + 'px'" :class="{ on: (i + 0.5) / bars.length * 100 <= pct }"></i></template></div>
    <span class="vp-time" x-text="label"></span>
</div>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($name)): ?>
    <span class="vp-name" title="<?php echo e($name); ?>">🎵 <?php echo e($name); ?></span>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/partials/chat-voice-player.blade.php ENDPATH**/ ?>