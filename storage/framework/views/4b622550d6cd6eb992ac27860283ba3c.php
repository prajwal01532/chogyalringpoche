
<?php
    $btn = 'display: inline-flex; align-items: center; justify-content: center; gap: 6px; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 11px 18px; border-radius: 10px; white-space: nowrap;';
?>
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php switch($state):
    case ('owned'): ?>
        <a href="<?php echo e(route('courses.detail', $course->slug)); ?>" style="<?php echo e($btn); ?> background: #2C2520; color: #fff;">
            <?php echo e(__('site.courses_page.continue_course')); ?>

        </a>
        <?php break; ?>
    <?php case ('buy'): ?>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(\Illuminate\Support\Facades\Auth::guard('student')->check()): ?>
            <form method="POST" action="<?php echo e(route('courses.buy', $course->slug)); ?>" style="margin: 0;">
                <?php echo csrf_field(); ?>
                <button type="submit" style="<?php echo e($btn); ?> background: #D87C2E; color: #fff; border: 0; cursor: pointer;">
                    <?php echo e(__('site.courses_page.enroll_now')); ?>

                </button>
            </form>
        <?php else: ?>
            
            <a href="<?php echo e(route('student.sign-in', ['course' => $course->slug])); ?>" style="<?php echo e($btn); ?> background: #D87C2E; color: #fff;">
                <?php echo e(__('site.courses_page.enroll_now')); ?>

            </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <?php break; ?>
    <?php case ('soon'): ?>
        <span style="<?php echo e($btn); ?> background: #EFEAE3; color: #8A7860;">
            <?php echo e(__('site.courses_page.opens_on', ['date' => $course->release_label])); ?>

        </span>
        <?php break; ?>
    <?php default: ?>
        <a href="<?php echo e(route('courses.detail', $course->slug)); ?>" style="<?php echo e($btn); ?> border: 1px solid #D87C2E; color: #C36720;">
            <?php echo e(__('site.courses_page.view_course')); ?>

        </a>
<?php endswitch; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/courses/partials/card-action.blade.php ENDPATH**/ ?>