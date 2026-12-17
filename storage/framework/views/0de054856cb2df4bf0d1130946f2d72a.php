
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($student): ?>
<form method="POST" action="<?php echo e(route('courses.buy', $course->slug)); ?>" style="display: flex; flex-direction: column; gap: 10px;">
    <?php echo csrf_field(); ?>
    <button type="submit"
            style="display: block; width: 100%; text-align: center; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 24px; border-radius: 12px; border: 0; cursor: pointer;">
        <?php echo e(__('site.courses_page.buy_button', ['price' => $course->price_label])); ?>

    </button>
    <p style="font-size: 11px; color: #8A7860; margin: 0; text-align: center;"><?php echo e(__('site.courses_page.buy_note', ['access' => $course->access_label])); ?></p>
</form>
<?php else: ?>
<div style="display: flex; flex-direction: column; gap: 10px;">
    <a href="<?php echo e(route('student.sign-in', ['course' => $course->slug])); ?>"
       style="display: block; width: 100%; text-align: center; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 14px 24px; border-radius: 12px;">
        <?php echo e(__('site.account.sign_in_to_enroll_button')); ?>

    </a>
    <p style="font-size: 11px; color: #8A7860; margin: 0; text-align: center;"><?php echo e(__('site.account.sign_in_to_enroll')); ?></p>
    <a href="<?php echo e(route('student.register', ['course' => $course->slug])); ?>" style="font-size: 12px; color: #C36720; text-align: center; text-decoration: underline;">
        <?php echo e(__('site.account.create_account')); ?>

    </a>
</div>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/courses/partials/buy-form.blade.php ENDPATH**/ ?>