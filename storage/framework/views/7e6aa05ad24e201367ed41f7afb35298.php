<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => $event->title,'description' => $event->description ?? '']] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event->title),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($event->description ?? '')]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<style>
.detail-hero { background: linear-gradient(135deg, #F8F2EA 0%, #EDE3D5 50%, #F0E8D8 100%); }
.section-label { font-family: 'Inter', sans-serif; font-size: 11px; font-weight: 600; letter-spacing: 0.2em; color: #D87C2E; text-transform: uppercase; }
.section-heading { font-family: 'Cormorant Garamond', serif; font-weight: 300; color: rgb(44, 37, 32); line-height: 1.15; }
.body-text { font-family: 'Inter', sans-serif; font-weight: 400; color: #5B524A; line-height: 1.8; }
.orange-divider { width: 50px; height: 2px; background: linear-gradient(to right, #D87C2E, rgba(216,124,46,0.2)); }
.metadata-card {
    background: #fff;
    border-radius: 16px;
    border: 1px solid rgba(216,124,46,0.15);
    box-shadow: 0 10px 30px rgba(0,0,0,0.02);
}
.back-btn {
    display: inline-flex;
    align-items: center;
    gap: 8px;
    font-family: 'Inter', sans-serif;
    font-size: 12px;
    font-weight: 600;
    letter-spacing: 0.1em;
    color: #5B524A;
    text-transform: uppercase;
    text-decoration: none;
    transition: all 0.3s ease;
}
.back-btn:hover {
    color: #D87C2E;
    gap: 12px;
}
</style>

<!-- ─── DETAIL HERO ─── -->
<section class="detail-hero pt-8 sm:pt-12 pb-4 sm:pb-6 px-4 relative overflow-hidden">
    <div class="absolute inset-0 pointer-events-none"></div>
    <div class="relative z-10 max-w-5xl mx-auto">
        <div class="mb-3">
            <a href="<?php echo e(route('events.index')); ?>" class="back-btn">
                <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/></svg>
                Back to Events
            </a>
        </div>
        <p class="section-label mb-1.5"><?php echo e(ucfirst($event->category ?? 'Event')); ?></p>
        <h1 class="section-heading text-3xl sm:text-4xl lg:text-5xl mb-3"><?php echo e($event->title); ?></h1>
        <div class="flex flex-wrap items-center gap-6 font-sans text-sm text-[#5B524A]">
            <span class="inline-flex items-center gap-2">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D87C2E" stroke-width="2"><rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                <?php echo e(is_string($event->event_date) ? $event->event_date : $event->event_date->translatedFormat('l, d F Y')); ?>

            </span>
            <span class="inline-flex items-center gap-2">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#D87C2E" stroke-width="2"><path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"/><circle cx="12" cy="10" r="3"/></svg>
                <?php echo e($event->location); ?>

            </span>
        </div>
    </div>
</section>

<!-- ─── MAIN CONTENT ─── -->
<section class="bg-[#FDFBF7] pt-8 sm:pt-10 pb-16 sm:pb-20 px-4 sm:px-6 lg:px-8">
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-12">
            
            <!-- LEFT COLUMN: CONTENT -->
            <div class="lg:col-span-2 space-y-8">
                <!-- Large Image -->
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($event->image_url)): ?>
                <div class="rounded-2xl overflow-hidden border border-[#D87C2E]/15 shadow-md" style="height: 380px;">
                    <img src="<?php echo e($event->image_url); ?>" alt="<?php echo e($event->title); ?>" class="w-full h-full object-cover" />
                </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                
                <!-- Description Paragraphs -->
                <div class="space-y-6">
                    <h2 class="font-serif text-3xl font-bold text-[#2C2520] mb-2">Event Information</h2>
                    <div class="orange-divider mb-6"></div>
                    <p class="body-text text-base whitespace-pre-line"><?php echo e($event->description); ?></p>
                </div>
            </div>

            <!-- RIGHT COLUMN: SIDEBAR -->
            <div class="space-y-8 lg:sticky lg:top-[100px] h-fit">
                <!-- Event Details Card -->
                <div class="metadata-card p-6">
                    <h3 class="font-serif text-2xl font-bold text-[#2C2520] mb-4">Event Details</h3>
                    <hr class="border-[#EDE3D5] mb-4"/>
                    <dl class="space-y-4">
                        <div>
                            <dt class="font-sans text-xs font-bold text-[#D87C2E] uppercase tracking-wider">Date & Time</dt>
                            <dd class="body-text text-sm mt-0.5"><?php echo e(is_string($event->event_date) ? $event->event_date : $event->event_date->translatedFormat('d M Y')); ?></dd>
                        </div>
                        <div>
                            <dt class="font-sans text-xs font-bold text-[#D87C2E] uppercase tracking-wider">Location</dt>
                            <dd class="body-text text-sm mt-0.5"><?php echo e($event->location); ?></dd>
                        </div>
                        <div>
                            <dt class="font-sans text-xs font-bold text-[#D87C2E] uppercase tracking-wider">Category</dt>
                            <dd class="body-text text-sm mt-0.5"><?php echo e(ucfirst($event->category)); ?></dd>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!empty($event->details) && is_array($event->details)): ?>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $event->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <div>
                                    <dt class="font-sans text-xs font-bold text-[#D87C2E] uppercase tracking-wider"><?php echo e($label); ?></dt>
                                    <dd class="body-text text-sm mt-0.5"><?php echo e($value); ?></dd>
                                </div>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </dl>

                    <div class="mt-8 pt-6 border-t border-[#EDE3D5]">
                        <a href="<?php echo e(route('contact')); ?>" class="w-full inline-flex items-center justify-center gap-2 bg-[#D87C2E] text-white font-sans text-xs font-bold uppercase tracking-wider px-6 py-3.5 rounded-full hover:bg-[#C36720] transition-colors shadow-md shadow-[#D87C2E]/20">
                            Register / Inquire
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                        </a>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<!-- ─── CTA BANNER ─── -->
<section class="relative bg-black py-16 sm:py-20 px-4 text-center overflow-hidden">
    <img src="<?php echo e(asset('images/banner.png')); ?>" alt="Prayer Flags" class="absolute inset-0 w-full h-full object-cover" />
    <div class="absolute inset-0 bg-black/70"></div>
    <div class="relative z-10 max-w-2xl mx-auto space-y-4">
        <h2 class="font-['Cormorant_Garamond',serif] text-3xl sm:text-4xl font-bold text-white leading-tight">Join Us in Practice and Service</h2>
        <p class="font-['Inter',sans-serif] text-sm text-white/80 leading-relaxed max-w-xl mx-auto">
            Participate in upcoming retreats, teachings, and events to deepen your practice and cultivate wisdom.
        </p>
        <div class="flex flex-row items-center justify-center gap-4 pt-2">
            <a href="<?php echo e(route('contact')); ?>" class="inline-flex items-center px-6 py-2.5 bg-[#D87C2E] text-white rounded-md font-['Inter',sans-serif] text-xs font-semibold tracking-wider uppercase transition-colors hover:bg-[#b86c28]">Register / Inquire</a>
            <a href="<?php echo e(route('events.index')); ?>" class="inline-flex items-center px-6 py-2.5 border border-white/40 text-white rounded-md font-['Inter',sans-serif] text-xs font-semibold tracking-wider uppercase transition-colors hover:border-white">All Events</a>
        </div>
    </div>
</section>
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
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/event-detail.blade.php ENDPATH**/ ?>