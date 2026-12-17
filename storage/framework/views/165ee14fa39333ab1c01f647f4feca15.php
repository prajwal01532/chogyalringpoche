
<?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($student->avatar_url): ?>
    <img src="<?php echo e($student->avatar_url); ?>" alt="" width="<?php echo e($size); ?>" height="<?php echo e($size); ?>"
         style="width: <?php echo e($size); ?>px; height: <?php echo e($size); ?>px; border-radius: 9999px; object-fit: cover; flex: none; display: block; <?php echo e($extra ?? ''); ?>">
<?php else: ?>
    <span aria-hidden="true"
          style="width: <?php echo e($size); ?>px; height: <?php echo e($size); ?>px; border-radius: 9999px; flex: none; display: inline-flex; align-items: center; justify-content: center; background: #EFE4D6; color: #C36720; font-family: 'Inter', sans-serif; font-weight: 700; font-size: <?php echo e(round($size * 0.42)); ?>px; <?php echo e($extra ?? ''); ?>"><?php echo e($student->initial); ?></span>
<?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/student/partials/avatar.blade.php ENDPATH**/ ?>