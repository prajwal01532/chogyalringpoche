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

        <!-- Course Cards -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($courses->count() > 0): ?>
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 md:gap-8">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $courses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $course): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <?php
                        $state = $cardState($course);
                        $lessonCount = (int) ($course->lesson_rows ?: $course->lessons_count);
                    ?>
                    <article <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'course-'.e($course->id).''; ?>wire:key="course-<?php echo e($course->id); ?>" class="group bg-white rounded-2xl border border-[rgba(44,37,32,0.08)] overflow-hidden flex flex-col hover:shadow-lg hover:-translate-y-0.5 transition-all duration-300">
                        <!-- Image -->
                        <a href="<?php echo e(route('courses.detail', $course->slug)); ?>" class="relative block overflow-hidden aspect-[16/10] bg-[#2C2520]">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course->image_url): ?>
                                <img src="<?php echo e($course->image_url); ?>" alt="<?php echo e($course->title); ?>" loading="lazy" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90" />
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-white/90 text-[10px] font-bold tracking-wider uppercase text-[#C36720]"><?php echo e($course->category); ?></span>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(!$course->isReleased()): ?>
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-[#2C2520]/85 text-[10px] font-bold tracking-wider uppercase text-white"><?php echo e(__('site.courses_page.opens_on', ['date' => $course->release_label])); ?></span>
                            <?php elseif($state === 'owned'): ?>
                                <span class="absolute top-3 right-3 px-2.5 py-1 rounded-full bg-[#2E7D32] text-[10px] font-bold tracking-wider uppercase text-white"><?php echo e(__('site.courses_page.enrolled_badge')); ?></span>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </a>

                        <!-- Details -->
                        <div class="p-4 md:p-6 flex-1 flex flex-col">
                            <h3 class="font-['Cormorant_Garamond'] text-xl sm:text-2xl leading-snug text-[#2C2520] group-hover:text-[#D87C2E] transition-colors mb-2">
                                <a href="<?php echo e(route('courses.detail', $course->slug)); ?>"><?php echo e($course->title); ?></a>
                            </h3>
                            <p class="text-xs sm:text-[13px] text-[#6B5F56] leading-relaxed line-clamp-3 mb-4"><?php echo e($course->excerpt); ?></p>

                            <ul class="flex flex-wrap gap-1.5 mb-4 mt-auto text-[11px] text-[#5B524A]">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lessonCount > 0): ?>
                                    <li class="px-2.5 py-1 rounded-full bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)]"><?php echo e(trans_choice('site.courses_page.lessons_count', $lessonCount, ['count' => $lessonCount])); ?></li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course->duration): ?>
                                    <li class="px-2.5 py-1 rounded-full bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)]"><?php echo e($course->duration); ?></li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course->level): ?>
                                    <li class="px-2.5 py-1 rounded-full bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)]"><?php echo e($course->level_label); ?></li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course->language): ?>
                                    <li class="px-2.5 py-1 rounded-full bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)]"><?php echo e($course->language_label); ?></li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <li class="px-2.5 py-1 rounded-full bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)]"><?php echo e($course->access_label); ?></li>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($course->workbook_label): ?>
                                    <li class="px-2.5 py-1 rounded-full bg-[rgba(216,124,46,0.08)] border border-[rgba(216,124,46,0.2)] text-[#C36720]">+ <?php echo e($course->workbook_label); ?></li>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </ul>
                        </div>

                        <!-- Price + button -->
                        <div class="px-4 pb-4 pt-3 md:px-6 md:pb-6 md:pt-4 border-t border-[rgba(44,37,32,0.06)] flex items-center justify-between" style="gap: 12px;">
                            <span class="font-['Cormorant_Garamond'] text-2xl md:text-3xl font-medium text-[#2C2520]"><?php echo e($course->price_label); ?></span>
                            <?php echo $__env->make('courses.partials.card-action', ['course' => $course, 'state' => $state], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        </div>
                    </article>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
            </div>
        <?php else: ?>
            <div class="text-center py-12 sm:py-20 bg-[#FAF8F5] rounded-2xl border border-dashed border-[rgba(44,37,32,0.12)]">
                <h3 class="font-['Cormorant_Garamond'] text-2xl text-[#2C2520] mb-2"><?php echo e(__('site.courses_page.empty_title')); ?></h3>
                <p class="text-sm text-[#6B5F56]"><?php echo e(__('site.courses_page.empty_desc')); ?></p>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
</div>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/courses.blade.php ENDPATH**/ ?>