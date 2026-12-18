<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => __('site.courses_page.purchased_title_' . $state),'description' => $course->title]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.courses_page.purchased_title_' . $state)),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($course->title)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-16 md:py-24">
    <div class="max-w-[640px] mx-auto px-6 text-center">
        <span class="block text-[11px] font-bold tracking-[0.2em] text-[#D87C2E] uppercase mb-4"><?php echo e($course->title); ?></span>
        <h1 class="font-['Cormorant_Garamond'] text-4xl md:text-5xl font-medium leading-[1.1] mb-6">
            <?php echo e(__('site.courses_page.purchased_title_' . $state)); ?>

        </h1>

        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($state === 'confirmed'): ?>
            <p class="text-lg text-[#4A4038] leading-relaxed mb-10"><?php echo e(__('site.courses_page.purchased_confirmed', ['course' => $course->title])); ?></p>
        <?php elseif($state === 'failed'): ?>
            <p class="text-lg text-[#4A4038] leading-relaxed mb-10"><?php echo e(__('site.courses_page.purchased_failed')); ?></p>
        <?php else: ?>
            <p class="text-lg text-[#4A4038] leading-relaxed mb-10"><?php echo e(__('site.courses_page.purchased_waiting')); ?></p>
            <script>
                // Wait for Dodo's webhook: check again every 4 seconds, for about two minutes.
                (function () {
                    var key = 'purchase-wait-' + location.search;
                    var tries = parseInt(sessionStorage.getItem(key) || '0', 10);
                    if (tries < 30) {
                        sessionStorage.setItem(key, String(tries + 1));
                        setTimeout(function () { location.reload(); }, 4000);
                    }
                })();
            </script>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <a href="<?php echo e(route('courses.detail', $course->slug)); ?>"
           style="display: inline-block; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 14px 28px; border-radius: 12px;">
            <?php echo e(__('site.courses_page.back_to_course')); ?>

        </a>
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
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/courses/purchased.blade.php ENDPATH**/ ?>