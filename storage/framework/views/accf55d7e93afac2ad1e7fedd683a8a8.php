<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => __('site.account.register_title'),'description' => __('site.account.register_desc')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.account.register_title')),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.account.register_desc'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-16 md:py-24">
    <div class="max-w-[480px] mx-auto px-6">
        <h1 class="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-4 text-center"><?php echo e(__('site.account.register_title')); ?></h1>
        <p class="text-[#6B5F56] leading-relaxed mb-8 text-center"><?php echo e(__('site.account.register_desc')); ?></p>

        <form method="POST" action="<?php echo e(route('student.register.store')); ?>" class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6" style="display: flex; flex-direction: column; gap: 14px;">
            <?php echo csrf_field(); ?>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(request('course')): ?>
                <input type="hidden" name="course" value="<?php echo e(request('course')); ?>">
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            <?php echo $__env->make('student.partials.field', ['name' => 'name', 'label' => __('site.account.name'), 'value' => old('name'), 'autocomplete' => 'name'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('student.partials.field', ['name' => 'email', 'type' => 'email', 'label' => __('site.account.email'), 'value' => old('email'), 'autocomplete' => 'email'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('student.partials.field', ['name' => 'password', 'type' => 'password', 'label' => __('site.account.password'), 'autocomplete' => 'new-password', 'help' => __('site.account.password_help')], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <?php echo $__env->make('student.partials.field', ['name' => 'password_confirmation', 'type' => 'password', 'label' => __('site.account.password_confirm'), 'autocomplete' => 'new-password'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
            <button type="submit" style="width: 100%; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 24px; border-radius: 12px; border: 0; cursor: pointer;"><?php echo e(__('site.account.register_button')); ?></button>
            <p class="text-sm text-center text-[#6B5F56]" style="margin: 0;">
                <?php echo e(__('site.account.have_account')); ?>

                <a href="<?php echo e(route('student.sign-in', array_filter(['course' => request('course')]))); ?>" style="color: #C36720; font-weight: 600; text-decoration: underline;"><?php echo e(__('site.account.sign_in_title')); ?></a>
            </p>
        </form>
    </div>
</div>
 <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__attributesOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $attributes = $__attributesOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__attributesOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php if (isset($__componentOriginal5863877a5171c196453bfa0bd807e410)): ?>
<?php $component = $__componentOriginal5863877a5171c196453bfa0bd807e410; ?>
<?php unset($__componentOriginal5863877a5171c196453bfa0bd807e410); ?>
<?php endif; ?>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/student/register.blade.php ENDPATH**/ ?>