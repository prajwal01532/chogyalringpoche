<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $msg->subject,'description' => $msg->subject]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($msg->subject),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($msg->subject)]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-[60vh] py-12 md:py-20">
    <div class="max-w-[720px] mx-auto px-6">
        <a href="<?php echo e(route('student.courses')); ?>#messages" class="inline-flex items-center gap-2 text-xs font-semibold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] mb-8">
            ← <?php echo e(__('site.account.back_dashboard')); ?>

        </a>
        <article class="bg-white rounded-2xl border border-[rgba(44,37,32,0.06)] p-6 md:p-10">
            <p class="text-xs text-[#8A7860] mb-2">
                <?php $sentAt = $msg->created_at->copy()->timezone(\App\Support\BrowserTimezone::get()); ?>
                <time datetime="<?php echo e($msg->created_at->toIso8601String()); ?>"><?php echo e(app()->getLocale() === 'zh' ? $sentAt->format('Y年m月d日 H:i') : $sentAt->format('M d, Y · g:i A')); ?></time> · Chogyal Rinpoche
            </p>
            <p class="text-[#4A4038] mb-3"><?php echo e(\App\Models\StudentMessage::greeting($student)); ?></p>
            <h1 class="font-['Cormorant_Garamond'] text-3xl md:text-4xl font-bold leading-tight mb-6"><?php echo e($msg->subject); ?></h1>
            <div class="text-[#4A4038] leading-relaxed"><?php echo nl2br(e($msg->body)); ?></div>
        </article>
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
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/student/message.blade.php ENDPATH**/ ?>