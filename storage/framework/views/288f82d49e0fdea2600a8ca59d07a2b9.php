<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('account_notice')): ?>
    <div class="p-4 rounded-xl bg-[#FAF3EA] border border-[rgba(216,124,46,0.25)] text-sm text-[#4A4038] mb-6"><?php echo e(session('account_notice')); ?></div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('sign_in_sent')): ?>
    <div class="p-4 rounded-xl bg-[#FAF3EA] border border-[rgba(216,124,46,0.25)] text-sm text-[#4A4038] mb-6">
        <?php echo e(__('site.courses_page.sign_in_sent', ['email' => session('sign_in_sent')])); ?>

    </div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/student/partials/notice.blade.php ENDPATH**/ ?>