
<?php
    $btn = 'display: inline-flex; align-items: center; justify-content: center; gap: 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 11px 18px; border-radius: 10px; white-space: nowrap;';
?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($state === 'owned'): ?>
    <a href="<?php echo e(route('courses.detail', $course->slug)); ?>" style="<?php echo e($btn); ?> background: #2C2520; color: #fff;">
        <?php echo e(__('site.courses_page.continue_course')); ?>

    </a>
<?php else: ?>
    <a href="<?php echo e(route('courses.detail', $course->slug)); ?>" style="<?php echo e($btn); ?> background: #D87C2E; color: #fff;">
        <?php echo e(__('site.courses_page.view_course')); ?>

        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14" /><polyline points="13 6 19 12 13 18" /></svg>
    </a>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/courses/partials/card-action.blade.php ENDPATH**/ ?>