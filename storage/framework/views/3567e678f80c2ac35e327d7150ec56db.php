<?php
    $enrolUrl = $course->enrollment_url ?: route('contact');
    $enrolExternal = (bool) $course->enrollment_url;
    $details = array_filter([
        __('site.courses_page.instructor_label') => $course->instructor,
        __('site.courses_page.starts_label') => $course->start_label,
        __('site.courses_page.ends_label') => $course->end_date ? (app()->getLocale() === 'zh' ? $course->end_date->format('Y年m月d日') : $course->end_date->format('M d, Y')) : null,
        __('site.courses_page.duration_label') => $course->duration,
        __('site.courses_page.lessons_label') => $lessons->count() ?: $course->lessons_count,
        __('site.courses_page.schedule_label') => $course->schedule,
        __('site.courses_page.format_label') => $course->format_label,
        __('site.courses_page.location_label') => in_array($course->format, ['in_person', 'hybrid']) ? $course->location : null,
        __('site.courses_page.level_label') => $course->level_label,
        __('site.courses_page.language_label') => $course->language_label,
    ], fn ($v) => $v !== null && $v !== '');
?>

<div class="bg-[#FDFBF7] text-[#2C2520] font-['Inter'] min-h-screen py-12 md:py-20">
    <div class="max-w-[1200px] mx-auto px-6">

        <!-- Back Link -->
        <div class="mb-8">
            <a href="<?php echo e(route('courses.index')); ?>" class="inline-flex items-center gap-2 text-xs font-semibold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="19" y1="12" x2="5" y2="12" /><polyline points="12 19 5 12 12 5" /></svg>
                <?php echo e(__('site.courses_page.back_to_all')); ?>

            </a>
        </div>

        <!-- Title -->
        <header class="mb-12 max-w-4xl">
            <div class="flex items-center gap-3 text-xs font-semibold tracking-wider text-[#D87C2E] uppercase mb-4">
                <span><?php echo e($course->category); ?></span>
                <span class="w-1.5 h-1.5 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                <span class="text-[#8A7860]"><?php echo e($course->format_label); ?></span>
                <span class="w-1.5 h-1.5 rounded-full bg-[rgba(216,124,46,0.3)]"></span>
                <span class="text-[#8A7860]"><?php echo e($course->level_label); ?></span>
            </div>
            <h1 class="font-['Cormorant_Garamond'] text-4xl sm:text-5xl md:text-6xl font-medium leading-[1.1] text-[#2C2520] mb-6">
                <?php echo e($course->title); ?>

            </h1>
            <p class="text-lg text-[#6B5F56] leading-relaxed font-light italic">
                <?php echo e($course->excerpt); ?>

            </p>
        </header>

        <!-- Player: the selected lesson, else the intro video, else the cover image -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeLesson && $activeLesson->embed_url): ?>
            <div class="mb-4 rounded-2xl overflow-hidden aspect-video bg-[#2C2520] shadow-sm" <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'player-'.e($activeLesson->id).''; ?>wire:key="player-<?php echo e($activeLesson->id); ?>">
                <iframe
                    src="<?php echo e($activeLesson->embed_url); ?>"
                    title="<?php echo e($activeLesson->title); ?>"
                    class="w-full h-full"
                    style="border: 0;"
                    allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture; fullscreen"
                    allowfullscreen
                ></iframe>
            </div>
            <div class="mb-12">
                <p class="text-[11px] font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-1">
                    <?php echo e(__('site.courses_page.now_playing')); ?> · <?php echo e(__('site.courses_page.lesson_n', ['n' => $lessons->search(fn ($l) => $l->id === $activeLesson->id) + 1])); ?>

                </p>
                <h2 class="font-['Cormorant_Garamond'] text-2xl md:text-3xl text-[#2C2520]"><?php echo e($activeLesson->title); ?></h2>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activeLesson->description): ?>
                    <p class="mt-2 text-[#6B5F56] leading-relaxed"><?php echo e($activeLesson->description); ?></p>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($progress): ?>
                    <?php $isDone = $progress['completed_ids']->contains($activeLesson->id); ?>
                    <button type="button" wire:click="toggleComplete(<?php echo e($activeLesson->id); ?>)"
                            style="margin-top: 16px; display: inline-flex; align-items: center; gap: 8px; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; padding: 10px 18px; border-radius: 10px; cursor: pointer; <?php echo e($isDone ? 'background: #EAF5EC; color: #2E7D32; border: 1px solid #A5D6A7;' : 'background: #D87C2E; color: #fff; border: 0;'); ?>">
                        <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12" /></svg>
                        <?php echo e($isDone ? __('site.account.completed') : __('site.account.mark_complete')); ?>

                    </button>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>
        <?php elseif($course->youtube_id): ?>
            <div class="mb-12 rounded-2xl overflow-hidden aspect-[16/10] bg-[#2C2520] shadow-sm">
                <iframe
                    src="https://www.youtube-nocookie.com/embed/<?php echo e($course->youtube_id); ?>"
                    title="<?php echo e($course->title); ?>"
                    class="w-full h-full"
                    style="border: 0;"
                    allow="accelerometer; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                    allowfullscreen
                    loading="lazy"
                ></iframe>
            </div>
        <?php elseif($course->image_path): ?>
            <div class="mb-12 rounded-2xl overflow-hidden aspect-[21/9] bg-[#2C2520] shadow-sm">
                <img src="<?php echo e($course->image_url); ?>" alt="<?php echo e($course->title); ?>" class="w-full h-full object-cover opacity-90" />
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 lg:gap-16">

            <!-- Description -->
            <article class="lg:col-span-8">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lessons->isNotEmpty()): ?>
                    <section id="lessons" class="mb-12">
                        <div class="flex items-baseline justify-between mb-4" style="gap: 16px;">
                            <h3 class="font-['Cormorant_Garamond'] text-3xl text-[#2C2520]"><?php echo e(__('site.courses_page.lessons_heading')); ?></h3>
                            <span class="text-xs text-[#8A7860]">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($progress): ?>
                                    <?php echo e(__('site.account.lessons_done', ['done' => $progress['done'], 'total' => $progress['total']])); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($progress['time_left']): ?> · <?php echo e(__('site.account.time_left', ['time' => $progress['time_left']])); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <?php else: ?>
                                    <?php echo e(trans_choice('site.courses_page.lessons_summary', $lessons->count(), ['count' => $lessons->count(), 'free' => $lessons->where('is_free', true)->count()])); ?>

                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                            </span>
                        </div>

                        <ol class="border border-[rgba(44,37,32,0.08)] rounded-2xl overflow-hidden bg-white">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $lessons; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $lesson): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <?php
                                    $unlocked = $lesson->isUnlockedFor($viewer, $student);
                                    $isActive = $activeLesson && $activeLesson->id === $lesson->id;
                                ?>
                                <li <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'lesson-'.e($lesson->id).''; ?>wire:key="lesson-<?php echo e($lesson->id); ?>" class="<?php echo e(!$loop->last ? 'border-b border-[rgba(44,37,32,0.06)]' : ''); ?>">
                                    <button type="button" wire:click="playLesson(<?php echo e($lesson->id); ?>)"
                                        class="w-full flex items-center text-left px-5 py-4 transition-colors <?php echo e($isActive ? 'bg-[#FAF3EA]' : 'hover:bg-[#FAF8F5]'); ?>"
                                        style="gap: 16px;">
                                        <?php $lessonDone = $progress && $progress['completed_ids']->contains($lesson->id); ?>
                                        <span class="flex-none w-9 h-9 rounded-full flex items-center justify-center text-xs font-bold <?php echo e($unlocked ? 'bg-[#D87C2E] text-white' : 'bg-[#EFEAE3] text-[#8A7860]'); ?>" <?php if($lessonDone): ?> style="background: #2E7D32;" <?php endif; ?>>
                                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lessonDone): ?>
                                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12" /></svg>
                                            <?php elseif($unlocked): ?>
                                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="currentColor"><polygon points="7 4 20 12 7 20 7 4" /></svg>
                                            <?php else: ?>
                                                <svg viewBox="0 0 24 24" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="5" y="11" width="14" height="10" rx="2" /><path d="M8 11V7a4 4 0 0 1 8 0v4" /></svg>
                                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        </span>
                                        <span class="flex-1 min-w-0">
                                            <span class="block text-[10px] font-semibold tracking-wider uppercase text-[#8A7860]"><?php echo e(__('site.courses_page.lesson_n', ['n' => $i + 1])); ?></span>
                                            <span class="block text-[15px] font-medium text-[#2C2520] truncate"><?php echo e($lesson->title); ?></span>
                                        </span>
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lesson->duration): ?>
                                            <span class="flex-none text-xs text-[#8A7860]"><?php echo e($lesson->duration); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <span class="flex-none text-[10px] font-bold tracking-wider uppercase px-2.5 py-1 rounded-full <?php echo e($lesson->is_free ? 'bg-[rgba(216,124,46,0.12)] text-[#C36720]' : 'bg-[#EFEAE3] text-[#8A7860]'); ?>">
                                            <?php echo e($lesson->is_free ? __('site.courses_page.free_preview') : __('site.courses_page.subscribers')); ?>

                                        </span>
                                    </button>

                                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($lockedLesson && $lockedLesson->id === $lesson->id && $canBuy): ?>
                                        <div class="mx-5 mb-4 p-4 rounded-xl bg-[#FAF8F5] border border-[rgba(216,124,46,0.25)]">
                                            <p class="text-sm text-[#4A4038] mb-3"><?php echo e(__('site.courses_page.locked_message')); ?></p>
                                            <div style="max-width: 360px;">
                                                <?php echo $__env->make('courses.partials.buy-form', ['formId' => 'buy-lesson'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                            </div>
                                        </div>
                                    <?php elseif($lockedLesson && $lockedLesson->id === $lesson->id): ?>
                                        <div class="mx-5 mb-4 p-4 rounded-xl bg-[#FAF8F5] border border-[rgba(216,124,46,0.25)] flex flex-col sm:flex-row sm:items-center sm:justify-between" style="gap: 12px;">
                                            <p class="text-sm text-[#4A4038]"><?php echo e(__('site.courses_page.locked_message')); ?></p>
                                            <a href="<?php echo e($enrolUrl); ?>" <?php if($enrolExternal): ?> target="_blank" rel="noopener" <?php endif; ?>
                                               style="flex: none; text-align: center; background: #D87C2E; color: #fff; font-size: 11px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 10px 18px; border-radius: 10px;">
                                                <?php echo e(__('site.courses_page.subscribe_unlock')); ?>

                                            </a>
                                        </div>
                                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ol>
                    </section>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <div class="prose prose-stone max-w-none text-[#4A4038] text-base sm:text-lg leading-relaxed space-y-6">
                    <?php echo $course->content; ?>

                </div>
            </article>

            <!-- Sidebar -->
            <aside class="lg:col-span-4 space-y-10">

                <!-- Enrol Card -->
                <div class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6">
                    <h4 class="text-xs font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-4"><?php echo e(__('site.courses_page.price_label')); ?></h4>
                    <p class="font-['Cormorant_Garamond'] text-4xl font-medium text-[#2C2520] mb-6"><?php echo e($course->price_label); ?></p>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($endedPurchase && $endedPurchase->isExpired()): ?>
                        <p class="text-sm mb-4 p-3 rounded-xl" style="background: #FDECEA; color: #8C1D18;">
                            <?php echo e(__('site.account.access_ended_notice', ['date' => app()->getLocale() === 'zh' ? $endedPurchase->expires_at->format('Y年m月d日') : $endedPurchase->expires_at->format('M d, Y')])); ?>

                        </p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if(session('purchase_error')): ?>
                        <p class="text-sm mb-4" style="color: #B42318;"><?php echo e(session('purchase_error')); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($ownsCourse): ?>
                        <p class="text-sm text-[#4A4038] mb-4"><?php echo e(session('purchase_success') ? __('site.courses_page.purchase_thanks') : __('site.courses_page.you_own_course')); ?></p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($progress): ?>
                            <div class="h-2 rounded-full bg-[#EFEAE3] overflow-hidden mb-2"><div class="h-full rounded-full bg-[#D87C2E]" style="width: <?php echo e($progress['percent']); ?>%;"></div></div>
                            <p class="text-xs text-[#8A7860] mb-4"><?php echo e($progress['percent']); ?>% · <?php echo e(__('site.account.lessons_done', ['done' => $progress['done'], 'total' => $progress['total']])); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <a href="#lessons"
                           style="display: block; text-align: center; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 14px 24px; border-radius: 12px;">
                            <?php echo e(__('site.courses_page.start_watching')); ?>

                        </a>
                        <a href="<?php echo e(route('student.courses')); ?>" class="block text-center text-xs mt-3" style="color: #C36720; text-decoration: underline;"><?php echo e(__('site.courses_page.my_courses')); ?></a>
                    <?php elseif(!$isReleased): ?>
                        <div style="text-align: center; background: #EFEAE3; color: #6B5F56; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; padding: 14px 24px; border-radius: 12px;">
                            <?php echo e(__('site.courses_page.opens_on', ['date' => $course->release_label])); ?>

                        </div>
                        <p class="text-xs text-[#8A7860] mt-3" style="text-align: center;"><?php echo e(__('site.courses_page.coming_soon_note')); ?></p>
                    <?php elseif($canBuy): ?>
                        <?php echo $__env->make('courses.partials.buy-form', ['formId' => 'buy-sidebar'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                    <?php else: ?>
                    <a href="<?php echo e($enrolUrl); ?>" <?php if($enrolExternal): ?> target="_blank" rel="noopener" <?php endif; ?>
                       style="display: block; text-align: center; background: #D87C2E; color: #fff; font-size: 12px; font-weight: 600; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 14px 24px; border-radius: 12px;">
                        <?php echo e($enrolExternal ? __('site.courses_page.enrol_now') : __('site.courses_page.enquire')); ?>

                    </a>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($canDownloadWorkbook): ?>
                        <a href="<?php echo e(route('courses.workbook', $course->slug)); ?>"
                           style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 14px; border: 1px solid #D87C2E; color: #C36720; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 12px 18px; border-radius: 12px;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M12 3v12" /><polyline points="7 10 12 15 17 10" /><path d="M5 21h14" /></svg>
                            <?php echo e(__('site.courses_page.download_workbook')); ?>

                        </a>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($viewer && !$ownsCourse): ?>
                            <p class="text-xs text-[#8A7860] mt-2" style="text-align: center;"><?php echo e(__('site.courses_page.workbook_admin_note')); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    <?php elseif($workbookLocked): ?>
                        <a href="<?php echo e($student ? '#lessons' : route('student.sign-in', ['course' => $course->slug])); ?>"
                           title="<?php echo e(__('site.courses_page.workbook_locked_note')); ?>"
                           style="display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 14px; border: 1px dashed rgba(44,37,32,0.2); background: #FAF8F5; color: #8A7860; font-size: 11px; font-weight: 700; letter-spacing: 0.12em; text-transform: uppercase; text-decoration: none; padding: 12px 18px; border-radius: 12px;">
                            <svg viewBox="0 0 24 24" width="16" height="16" fill="none" stroke="currentColor" stroke-width="2.2"><rect x="5" y="11" width="14" height="10" rx="2" /><path d="M8 11V7a4 4 0 0 1 8 0v4" /></svg>
                            <?php echo e(__('site.courses_page.workbook_locked')); ?>

                        </a>
                        <p class="text-xs text-[#8A7860] mt-2" style="text-align: center;"><?php echo e(__('site.courses_page.workbook_locked_note')); ?></p>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- What's included -->
                <?php
                    $lessonTotal = $lessons->count() ?: (int) $course->lessons_count;
                    $included = array_filter([
                        $lessonTotal ? trans_choice('site.courses_page.included_lessons', $lessonTotal, ['count' => $lessonTotal]) . ($course->duration ? ' · ' . $course->duration : '') : null,
                        $course->workbook_label ? __('site.courses_page.included_workbook', ['label' => $course->workbook_label]) . ($workbookLocked ? ' 🔒' : '') : null,
                        __('site.courses_page.included_access') . ' · ' . $course->access_label,
                    ]);
                ?>
                <div class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6">
                    <h4 class="text-xs font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-4"><?php echo e(__('site.courses_page.included_heading')); ?></h4>
                    <ul class="space-y-3">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $included; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li class="flex text-sm text-[#4A4038]" style="gap: 10px;">
                                <svg viewBox="0 0 24 24" class="w-4 h-4 flex-none mt-0.5" fill="none" stroke="#D87C2E" stroke-width="2.5"><polyline points="20 6 9 17 4 12" /></svg>
                                <span><?php echo e($item); ?></span>
                            </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                </div>

                <!-- Details Card -->
                <div class="bg-[#FAF8F5] border border-[rgba(44,37,32,0.06)] rounded-2xl p-6">
                    <h4 class="text-xs font-bold tracking-[0.15em] text-[#D87C2E] uppercase mb-4"><?php echo e(__('site.courses_page.details_label')); ?></h4>
                    <ul class="space-y-4">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $label => $value): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <li class="flex justify-between items-center text-xs pb-3 border-b border-[rgba(44,37,32,0.06)]" style="gap: 16px;">
                                <span class="text-[#8A7860] font-medium"><?php echo e($label); ?></span>
                                <span class="text-[#2C2520] font-semibold" style="text-align: right;"><?php echo e($value); ?></span>
                            </li>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </ul>
                </div>

                <div class="pt-2">
                    <a href="<?php echo e(route('courses.index')); ?>" class="w-full justify-center inline-flex items-center gap-2 px-6 py-3 border border-[rgba(44,37,32,0.12)] text-xs font-semibold text-[#2C2520] hover:border-[#D87C2E] hover:text-[#D87C2E] rounded-xl transition-all uppercase tracking-wider">
                        <?php echo e(__('site.courses_page.explore_all')); ?>

                    </a>
                </div>
            </aside>
        </div>

        <!-- Related Courses -->
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($relatedCourses->count() > 0): ?>
            <div class="mt-20 pt-16 border-t border-[rgba(44,37,32,0.08)]">
                <span class="block text-[11px] font-bold tracking-[0.2em] text-[#D87C2E] uppercase mb-8"><?php echo e(__('site.courses_page.related_courses')); ?></span>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $relatedCourses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $rel): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                        <article class="bg-white rounded-xl border border-[rgba(44,37,32,0.06)] overflow-hidden flex flex-col justify-between hover:shadow-md transition-shadow">
                            <div>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($rel->image_path): ?>
                                    <a href="<?php echo e(route('courses.detail', $rel->slug)); ?>" class="block overflow-hidden aspect-[16/10] bg-[#2C2520] group">
                                        <img src="<?php echo e($rel->image_url); ?>" alt="<?php echo e($rel->title); ?>" class="w-full h-full object-cover group-hover:scale-105 transition-transform duration-700 opacity-90" />
                                    </a>
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <div class="p-5">
                                    <div class="flex items-center gap-2 text-[10px] font-semibold tracking-wider text-[#D87C2E] uppercase mb-2">
                                        <span><?php echo e($rel->category); ?></span>
                                    </div>
                                    <h4 class="font-['Cormorant_Garamond'] text-xl leading-snug text-[#2C2520] hover:text-[#D87C2E] transition-colors mb-2">
                                        <a href="<?php echo e(route('courses.detail', $rel->slug)); ?>"><?php echo e($rel->title); ?></a>
                                    </h4>
                                </div>
                            </div>
                            <div class="px-5 pb-5 pt-3 border-t border-[rgba(44,37,32,0.06)] flex items-center justify-between">
                                <span class="text-[9px] text-[#8A7860]"><?php echo e($rel->start_label); ?></span>
                                <a href="<?php echo e(route('courses.detail', $rel->slug)); ?>" class="inline-flex items-center gap-1 text-[10px] font-bold text-[#D87C2E] uppercase tracking-wider hover:text-[#C36720] transition-colors">
                                    <?php echo e(__('site.courses_page.view')); ?>

                                    <svg viewBox="0 0 24 24" class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12" /><polyline points="12 5 19 12 12 19" /></svg>
                                </a>
                            </div>
                        </article>
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </div>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

    </div>
</div>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/livewire/course-detail.blade.php ENDPATH**/ ?>