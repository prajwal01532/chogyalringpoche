
<?php $id = 'f-' . $name . '-' . ($formId ?? 'x'); ?>
<div style="display: flex; flex-direction: column; gap: 6px;">
    <label for="<?php echo e($id); ?>" style="font-size: 11px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #8A7860;"><?php echo e($label); ?></label>
    <input id="<?php echo e($id); ?>" name="<?php echo e($name); ?>" type="<?php echo e($type ?? 'text'); ?>" value="<?php echo e($value ?? ''); ?>"
           <?php if($required ?? true): ?> required <?php endif; ?>
           <?php if(!empty($autocomplete)): ?> autocomplete="<?php echo e($autocomplete); ?>" <?php endif; ?>
           style="width: 100%; padding: 12px 14px; border: 1px solid <?php echo e($errors->has($name) ? '#B42318' : 'rgba(44,37,32,0.15)'); ?>; border-radius: 10px; background: #fff; font-size: 14px; color: #2C2520;">
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($help)): ?>
        <p style="font-size: 12px; color: #8A7860; margin: 0;"><?php echo e($help); ?></p>
    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = [$name];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
        <p style="font-size: 12px; color: #B42318; margin: 0;"><?php echo e($message); ?></p>
    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
</div>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/student/partials/field.blade.php ENDPATH**/ ?>