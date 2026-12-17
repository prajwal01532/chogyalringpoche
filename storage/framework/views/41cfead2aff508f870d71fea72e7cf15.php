<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-screen py-4 md:py-20">
    <div class="max-w-[1200px] mx-auto px-4 sm:px-6">
        <?php echo $__env->make('student.partials.notice', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

        <!-- Header & Search -->
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-3 md:gap-8 pb-4 md:pb-12 border-b border-[rgba(44,37,32,0.08)]">
            <div>
                <span class="block text-[10px] sm:text-[11px] font-bold tracking-[0.25em] text-[#D87C2E] uppercase mb-1.5 md:mb-3"><?php echo e(__('site.courses_page.hero_label')); ?></span>
                <h1 class="font-['Cormorant_Garamond'] text-3xl md:text-6xl leading-[1.05] text-[#2C2520] font-medium">
                    <?php echo e(__('site.courses_page.hero_title')); ?> <span class="italic"><?php echo e(__('site.courses_page.hero_title_italic')); ?></span>
                </h1>
                <p class="text-xs sm:text-sm text-[#6B5F56] mt-2 md:mt-4 max-w-lg leading-relaxed">
                    <?php echo e(__('site.courses_page.hero_desc')); ?>

                </p>
            </div>

            <div class="w-full md:w-80 relative">
                <input
                    type="text"
                    wire:model.live.debounce.300ms="search"
                    placeholder="<?php echo e(__('site.courses_page.search_placeholder')); ?>"
                    class="w-full px-4 py-2 sm:py-3 pl-10 sm:pl-12 rounded-xl bg-white border border-[rgba(44,37,32,0.12)] text-xs sm:text-sm text-[#2C2520] placeholder-[#8A7860] focus:outline-none focus:border-[#D87C2E] focus:ring-1 focus:ring-[#D87C2E] transition-all"
                />
                <span class="absolute left-3.5 sm:left-4 top-1/2 -translate-y-1/2 text-[#8A7860]">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
                    </svg>
                </span>
            </div>
        </div>

        <!-- Categories -->
        <div class="flex flex-wrap gap-1.5 sm:gap-3 py-3 md:py-8 overflow-x-auto scrollbar-none">
            <button
                wire:click="setCategory('all')"
                class="px-3.5 sm:px-5 py-1.5 sm:py-2.5 rounded-full text-[11px] sm:text-xs font-semibold uppercase tracking-wider transition-all duration-300 cursor-pointer <?php echo e($activeCategory === 'all' ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-[#FAF8F5] border border-[rgba(44,37,32,0.08)] text-[#5B524A] hover:border-[#D87C2E] hover:text-[#D87C2E]'); ?>"
            >
                <?php echo e(__('site.courses_page.all_courses')); ?>

            </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                <button
                    wire:click="setCategory(<?php echo \Illuminate\Support\Js::from($cat->category)->toHtml() ?>)"
                    class="px-3.5 sm:px-5 py-1.5 sm:py-2.5 rounded-full text-[11px] sm:text-xs font-semibold uppercase tracking-wider transition-all duration-300 cursor-pointer <?php echo e($activeCategory === $cat->category ? 'bg-[#D87C2E] text-white shadow-sm' : 'bg-[#FAF8F5] border border-[rgba(44,37,32,0.08)] text-[#5B524A] hover:border-[#D87C2E] hover:text-[#D87C2E]'); ?>"
                >
                    <?php echo e($cat->category); ?> <span class="text-[10px] opacity-70 ml-1">(<?php echo e($cat->count); ?>)</span>
                </button>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
        </div>

        <!-- Featured Course -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featured): ?>
            <div class="mb-6 md:mb-16">
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-3 lg:gap-12 items-center bg-[#FAF8F5] rounded-2xl border border-[rgba(44,37,32,0.06)] p-3.5 md:p-8">
                    <div class="lg:col-span-7">
                        <a href="<?php echo e(route('courses.detail', $featured->slug)); ?>" class="block overflow-hidden rounded-xl aspect-[16/10] bg-[#2C2520] group shadow-sm">
                            <img src="<?php echo e($featured->image_url); ?>" alt="<?php echo e($featured->title); ?>" class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-700 opacity-90" />
                        </a>
                    </div>
                    <div class="lg:col-span-5 flex flex-col justify-between h-full py-1">
                        <div>
                            <div class="flex items-center gap-2.5 text-[11px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-2 md:mb-4">
                                <span><?php echo e($featured->category); ?></span>
                                <span class="w-1.5 h-1.5 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                                <span class="text-[#8A7860]"><?php echo e($featured->isReleased() ? __('site.courses_page.self_paced') : __('site.courses_page.coming_soon')); ?></span>
                            </div>
                            <h2 class="font-['Cormorant_Garamond'] text-xl md:text-4xl leading-tight text-[#2C2520] font-medium hover:text-[#D87C2E] transition-colors mb-2 md:mb-4">
                                <a href="<?php echo e(route('courses.detail', $featured->slug)); ?>"><?php echo e($featured->title); ?></a>
                            </h2>
                            <p class="text-xs sm:text-sm text-[#6B5F56] leading-relaxed mb-3 md:mb-6">
                                <?php echo e($featured->excerpt); ?>

                            </p>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featured->catalogue_meta || $featured->workbook_label): ?>
                            <p class="text-xs text-[#6B5F56] mb-3 md:mb-5">
                                <?php echo e($featured->catalogue_meta ?: __('site.courses_page.self_paced')); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($featured->workbook_label): ?> <span class="text-[#8A7860]">+ <?php echo e($featured->workbook_label); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <div class="flex items-center justify-between border-t border-[rgba(44,37,32,0.08)] pt-2.5 md:pt-5" style="gap: 12px;">
                            <p class="font-['Cormorant_Garamond'] text-2xl md:text-3xl font-medium text-[#2C2520]"><?php echo e($featured->price_label); ?></p>
                            <?php echo $__env->make('courses.partials.card-action', ['course' => $featured, 'state' => $cardState($featured)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <!-- Course Grid -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($gridCourses->count() > 0): ?>
            <div>
                <span class="block text-[10px] sm:text-[11px] font-bold tracking-[0.2em] text-[#D87C2E] uppercase mb-3 md:mb-8"><?php echo e(__('site.courses_page.more_courses')); ?></span>
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $gridCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <article class="bg-white rounded-2xl border border-[rgba(44,37,32,0.06)] overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
                            <div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course->image_path): ?>
                                    <a href="<?php echo e(route('courses.detail', $course->slug)); ?>" class="block overflow-hidden aspect-[16/10] bg-[#2C2520] group">
                                        <img src="<?php echo e($course->image_url); ?>" alt="<?php echo e($course->title); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90" />
                                    </a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="p-3.5 md:p-6">
                                    <div class="flex items-center gap-2 text-[10px] sm:text-[11px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-1.5 md:mb-3">
                                        <span><?php echo e($course->category); ?></span>
                                        <span class="w-1 h-1 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course->isReleased()): ?>
                                            <span class="text-[#8A7860]"><?php echo e(__('site.courses_page.self_paced')); ?></span>
                                        <?php else: ?>
                                            <span class="text-[#C36720]"><?php echo e(__('site.courses_page.coming_soon')); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                    </div>
                                    <h3 class="font-['Cormorant_Garamond'] text-lg sm:text-2xl leading-snug text-[#2C2520] hover:text-[#D87C2E] transition-colors mb-1.5 md:mb-3">
                                        <a href="<?php echo e(route('courses.detail', $course->slug)); ?>"><?php echo e($course->title); ?></a>
                                    </h3>
                                    <p class="text-xs text-[#6B5F56] leading-relaxed line-clamp-3">
                                        <?php echo e($course->excerpt); ?>

                                    </p>
                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course->catalogue_meta || $course->workbook_label): ?>
                                        <p class="text-[11px] text-[#6B5F56] mt-2 md:mt-3">
                                            <?php echo e($course->catalogue_meta ?: __('site.courses_page.self_paced')); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course->workbook_label): ?> <span class="text-[#8A7860]">+ <?php echo e($course->workbook_label); ?></span><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </p>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </div>
                            </div>
                            <div class="px-3.5 pb-3.5 pt-2.5 md:px-6 md:pb-6 md:pt-4 border-t border-[rgba(44,37,32,0.06)] flex items-center justify-between" style="gap: 12px;">
                                <span class="font-['Cormorant_Garamond'] text-2xl font-medium text-[#2C2520]"><?php echo e($course->price_label); ?></span>
                                <?php echo $__env->make('courses.partials.card-action', ['course' => $course, 'state' => $cardState($course)], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                            </div>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        <?php elseif(!$featured): ?>
            <div class="text-center py-12 sm:py-20 bg-[#FAF8F5] rounded-2xl border border-dashed border-[rgba(44,37,32,0.12)]">
                <h3 class="font-['Cormorant_Garamond'] text-2xl text-[#2C2520] mb-2"><?php echo e(__('site.courses_page.empty_title')); ?></h3>
                <p class="text-sm text-[#6B5F56]"><?php echo e(__('site.courses_page.empty_desc')); ?></p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
</div>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/courses.blade.php ENDPATH**/ ?>