<?php if (isset($component)) { $__componentOriginal5863877a5171c196453bfa0bd807e410 = $component; } ?>
<?php if (isset($attributes)) { $__attributesOriginal5863877a5171c196453bfa0bd807e410 = $attributes; } ?>
<?php $component = Illuminate\View\AnonymousComponent::resolve(['view' => 'components.layouts.app','data' => ['title' => __('site.account.dashboard_title'),'description' => __('site.account.dashboard_title')]] + (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag ? $attributes->all() : [])); ?>
<?php $component->withName('layouts.app'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php if (isset($attributes) && $attributes instanceof Illuminate\View\ComponentAttributeBag): ?>
<?php $attributes = $attributes->except(\Illuminate\View\AnonymousComponent::ignoredParameterNames()); ?>
<?php endif; ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.account.dashboard_title')),'description' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute(__('site.account.dashboard_title'))]); ?>
<?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::processComponentKey($component); ?>

<?php
    $date = fn ($d) => app()->getLocale() === 'zh' ? $d->format('Y年m月d日') : $d->format('M d, Y');
    $lessonsDone = $progress->sum('done');
    $lessonsTotal = $progress->sum('total');
    $overall = $lessonsTotal ? (int) round($lessonsDone / $lessonsTotal * 100) : 0;
    $timeLeft = \App\Models\Course::formatSeconds($progress->sum('seconds_left'));
    $icon = [
        'grid' => '<rect x="3" y="3" width="7" height="7" rx="1.5"/><rect x="14" y="3" width="7" height="7" rx="1.5"/><rect x="3" y="14" width="7" height="7" rx="1.5"/><rect x="14" y="14" width="7" height="7" rx="1.5"/>',
        'book' => '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2z"/>',
        'chat' => '<path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/>',
        'user' => '<circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 3.6-7 8-7s8 3 8 7"/>',
        'logout' => '<path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/><polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>',
        'check' => '<path d="M22 11.08V12a10 10 0 1 1-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>',
        'clock' => '<circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>',
        'chart' => '<path d="M3 3v18h18"/><path d="M7 15l4-4 3 3 5-6"/>',
        'target' => '<circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>',
        'calendar' => '<rect x="3" y="4" width="18" height="18" rx="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/>',
        'compass' => '<circle cx="12" cy="12" r="10"/><polygon points="16.24 7.76 14.12 14.12 7.76 16.24 9.88 9.88 16.24 7.76"/>',
        'arrow' => '<line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/>',
    ];
    $svg = fn ($name, $size = 18) => '<svg viewBox="0 0 24 24" width="' . $size . '" height="' . $size . '" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icon[$name] . '</svg>';
?>

<div class="db" x-data="{
        tab: 'overview',
        init() {
            const h = location.hash.replace('#', '');
            if (['courses', 'account'].includes(h)) this.tab = h;
        },
        go(t) { this.tab = t; history.replaceState(null, '', '#' + t); window.scrollTo({ top: 0, behavior: 'smooth' }); }
     }">
    <div class="db-shell">

        <!-- ───────────── Sidebar (tabs on phones) ───────────── -->
        <aside class="db-side">
            <div class="db-me">
                <?php echo $__env->make('student.partials.avatar', ['size' => 44], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                <div>
                    <strong><?php echo e($student->display_name); ?></strong>
                    <span><?php echo e($student->email); ?></span>
                </div>
            </div>

            <nav class="db-nav" aria-label="<?php echo e(__('site.account.dashboard_title')); ?>">
                <button type="button" @click="go('overview')" :class="tab === 'overview' && 'is-active'" class="is-active"><?php echo $svg('grid'); ?><span><?php echo e(__('site.dashboard.nav_overview')); ?></span></button>
                <button type="button" @click="go('courses')" :class="tab === 'courses' && 'is-active'"><?php echo $svg('book'); ?><span><?php echo e(__('site.dashboard.nav_courses')); ?></span></button>
                <button type="button" @click="go('account')" :class="tab === 'account' && 'is-active'"><?php echo $svg('user'); ?><span><?php echo e(__('site.dashboard.nav_account')); ?></span></button>
                <form method="POST" action="<?php echo e(route('student.sign-out')); ?>" class="db-nav-form">
                    <?php echo csrf_field(); ?>
                    <button type="submit"><?php echo $svg('logout'); ?><span><?php echo e(__('site.courses_page.sign_out')); ?></span></button>
                </form>
            </nav>

            <!-- Stats: one card with a title band -->
            <section class="db-statcard">
                <div class="db-head db-head-band"><h2><?php echo $svg('target', 18); ?><span><?php echo e(__('site.dashboard.at_a_glance')); ?></span></h2></div>
                <div class="db-stats">
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = [
                    ['book', __('site.account.stat_courses'), $activePurchases->count(), null],
                    ['check', __('site.account.stat_lessons_done'), $lessonsDone . ' / ' . $lessonsTotal, null],
                    ['clock', __('site.account.stat_time_left'), $timeLeft ?: '—', null],
                    ['chat', __('site.account.stat_unread'), $unreadCount, 'chat'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$statIcon, $statLabel, $statValue, $action]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                    <div class="db-stat" <?php if($action): ?> role="button" tabindex="0" onclick="window.dispatchEvent(new CustomEvent('open-chat'))" onkeydown="if(event.key==='Enter')this.click()" <?php endif; ?>>
                        <span class="db-stat-icon"><?php echo $svg($statIcon, 20); ?></span>
                        <div>
                            <strong><?php echo e($statValue); ?></strong>
                            <span><?php echo e($statLabel); ?></span>
                        </div>
                    </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                </div>
            </section>
        </aside>

        <!-- ───────────── Main ───────────── -->
        <main class="db-main">
            <?php echo $__env->make('student.partials.notice', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

            <!-- ═════ Overview ═════ -->
            <div x-show="tab === 'overview'" class="db-overview">
                <div class="db-col">
                    <!-- Welcome -->
                    <section class="db-hero">
                        <div class="db-hero-text">
                            <h1><?php echo e(__('site.account.hello', ['name' => $student->display_name])); ?></h1>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($continue): ?>
                                <p><?php echo e(__('site.dashboard.hero_continue', ['course' => $continue->course->title])); ?></p>
                                <a href="<?php echo e(route('courses.detail', $continue->course->slug)); ?>#lessons" class="db-hero-btn"><?php echo e(__('site.dashboard.continue_learning')); ?> <?php echo $svg('arrow', 14); ?></a>
                            <?php elseif($activePurchases->isNotEmpty()): ?>
                                <p><?php echo e(__('site.dashboard.hero_all_done')); ?></p>
                                <a href="<?php echo e(route('courses.index')); ?>" class="db-hero-btn"><?php echo e(__('site.courses_page.explore_all')); ?> <?php echo $svg('arrow', 14); ?></a>
                            <?php else: ?>
                                <p><?php echo e(__('site.dashboard.hero_start')); ?></p>
                                <a href="<?php echo e(route('courses.index')); ?>" class="db-hero-btn"><?php echo e(__('site.courses_page.explore_all')); ?> <?php echo $svg('arrow', 14); ?></a>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <svg class="db-hero-art" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="2.5" aria-hidden="true">
                            <circle cx="60" cy="60" r="46" /><circle cx="60" cy="60" r="12" />
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php for($i = 0; $i < 8; $i++): ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <line x1="60" y1="60" x2="<?php echo e(60 + 46 * cos(deg2rad($i * 45))); ?>" y2="<?php echo e(60 + 46 * sin(deg2rad($i * 45))); ?>" />
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endfor; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </svg>
                    </section>

                    <!-- Continue learning -->
                    <section>
                        <div class="db-head">
                            <h2><?php echo e(__('site.dashboard.continue_learning')); ?></h2>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activePurchases->count() > 2): ?>
                                <button type="button" class="db-link" @click="go('courses')"><?php echo e(__('site.dashboard.view_all')); ?></button>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activePurchases->isEmpty()): ?>
                            <div class="db-empty">
                                <span class="db-stat-icon"><?php echo $svg('book', 22); ?></span>
                                <p><?php echo e(__('site.courses_page.my_courses_empty')); ?></p>
                                <a href="<?php echo e(route('courses.index')); ?>" class="db-btn db-btn-primary"><?php echo e(__('site.courses_page.explore_all')); ?></a>
                            </div>
                        <?php else: ?>
                            <div class="db-courses">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $activePurchases->take(2); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php echo $__env->make('student.partials.course-card', ['purchase' => $purchase, 'p' => $progress[$purchase->course_id]], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </section>

                    <!-- Discover -->
                    <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($recommended->isNotEmpty()): ?>
                        <section>
                            <div class="db-head">
                                <h2><?php echo e(__('site.dashboard.recommended')); ?></h2>
                                <a href="<?php echo e(route('courses.index')); ?>" class="db-link"><?php echo e(__('site.dashboard.view_all')); ?></a>
                            </div>
                            <div class="db-reco">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $recommended; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <a href="<?php echo e(route('courses.detail', $r->slug)); ?>" class="db-reco-item">
                                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($r->image_url): ?>
                                            <img src="<?php echo e($r->image_url); ?>" alt="" loading="lazy">
                                        <?php else: ?>
                                            <span class="db-stat-icon"><?php echo $svg('book', 20); ?></span>
                                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                        <div>
                                            <strong><?php echo e($r->title); ?></strong>
                                            <span><?php echo e($r->category); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($r->price_label): ?> · <?php echo e($r->price_label); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?></span>
                                        </div>
                                    </a>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </div>
                        </section>
                    <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                </div>

                <!-- Right column -->
                <div class="db-rail">
                    <!-- Learning progress -->
                    <section class="db-card">
                        <div class="db-head db-head-band"><h2><?php echo $svg('chart', 18); ?><span><?php echo e(__('site.dashboard.learning_progress')); ?></span></h2></div>
                        <div class="db-ring">
                            <?php $circ = 2 * M_PI * 72; ?>
                            <svg viewBox="0 0 180 180" role="img" aria-label="<?php echo e(__('site.dashboard.overall', ['percent' => $overall])); ?>">
                                <circle cx="90" cy="90" r="72" fill="none" stroke="#F1EAE0" stroke-width="14" />
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($overall > 0): ?>
                                    <circle class="db-ring-fill" cx="90" cy="90" r="72" fill="none" stroke="#D87C2E" stroke-width="14" stroke-linecap="<?php echo e($overall >= 100 ? 'butt' : 'round'); ?>"
                                            stroke-dasharray="<?php echo e(round($circ, 2)); ?>" stroke-dashoffset="<?php echo e(round($circ * (1 - $overall / 100), 2)); ?>"
                                            style="--db-circ: <?php echo e(round($circ, 2)); ?>;" transform="rotate(-90 90 90)" />
                                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                                <text x="90" y="92" text-anchor="middle" class="db-ring-num"><?php echo e($overall); ?>%</text>
                                <text x="90" y="112" text-anchor="middle" class="db-ring-sub"><?php echo e(__('site.dashboard.lessons_word')); ?></text>
                            </svg>
                        </div>
                        <ul class="db-legend">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = ['completed', 'in_progress', 'not_started']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li>
                                    <strong><?php echo e($courseStatus[$key]); ?></strong>
                                    <span><?php echo e(__('site.dashboard.status_' . $key)); ?></span>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($timeLeft): ?>
                            <p class="db-rail-note"><?php echo e(__('site.dashboard.total_left', ['time' => $timeLeft])); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </section>

                    <!-- Coming soon -->
                    <section class="db-card">
                        <div class="db-head db-head-band"><h2><?php echo $svg('calendar', 18); ?><span><?php echo e(__('site.courses_page.coming_soon')); ?></span></h2></div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($comingSoon->isEmpty()): ?>
                            <p class="db-muted"><?php echo e(__('site.account.nothing_coming')); ?></p>
                        <?php else: ?>
                            <ul class="db-soon">
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $comingSoon; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $soon): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                    <?php $days = (int) now()->startOfDay()->diffInDays($soon->release_date->copy()->startOfDay()); ?>
                                    <li>
                                        <a href="<?php echo e(route('courses.detail', $soon->slug)); ?>">
                                            <span class="db-stat-icon"><?php echo $svg('calendar', 18); ?></span>
                                            <div>
                                                <strong><?php echo e($soon->title); ?></strong>
                                                <span><?php echo e(trans_choice('site.dashboard.opens_in', $days, ['days' => $days])); ?> · <?php echo e($soon->release_label); ?></span>
                                            </div>
                                        </a>
                                    </li>
                                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                            </ul>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </section>
                </div>
            </div>

            <!-- ═════ My courses ═════ -->
            <div x-show="tab === 'courses'" x-cloak>
                <div class="db-head db-head-page">
                    <h1><?php echo e(__('site.dashboard.nav_courses')); ?></h1>
                    <a href="<?php echo e(route('courses.index')); ?>" class="db-link"><?php echo e(__('site.courses_page.explore_all')); ?> →</a>
                </div>
                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($activePurchases->isEmpty()): ?>
                    <div class="db-empty">
                        <span class="db-stat-icon"><?php echo $svg('book', 22); ?></span>
                        <p><?php echo e(__('site.courses_page.my_courses_empty')); ?></p>
                        <a href="<?php echo e(route('courses.index')); ?>" class="db-btn db-btn-primary"><?php echo e(__('site.courses_page.explore_all')); ?></a>
                    </div>
                <?php else: ?>
                    <div class="db-courses db-courses-wide">
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $activePurchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                            <?php echo $__env->make('student.partials.course-card', ['purchase' => $purchase, 'p' => $progress[$purchase->course_id]], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                    </div>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>

                <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($endedPurchases->isNotEmpty()): ?>
                    <section style="margin-top: 32px;">
                        <div class="db-head"><h2><?php echo e(__('site.account.ended_heading')); ?></h2></div>
                        <ul class="db-card db-ended">
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::openLoop(); ?><?php endif; ?><?php $__currentLoopData = $endedPurchases; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $purchase): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::startLoopIteration(); ?><?php endif; ?>
                                <li>
                                    <strong><?php echo e($purchase->course->title); ?></strong>
                                    <span><?php echo e($purchase->isExpired() ? __('site.account.expired_on', ['date' => $date($purchase->expires_at)]) : __('site.account.not_active')); ?></span>
                                    <a href="<?php echo e(route('courses.detail', $purchase->course->slug)); ?>" class="db-btn db-btn-ghost"><?php echo e(__('site.account.renew')); ?></a>
                                </li>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::endLoop(); ?><?php endif; ?><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::closeLoop(); ?><?php endif; ?>
                        </ul>
                    </section>
                <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
            </div>

            <!-- ═════ Account ═════ -->
            <div x-show="tab === 'account'" x-cloak id="account">
                <div class="db-head db-head-page"><h1><?php echo e(__('site.dashboard.nav_account')); ?></h1></div>
                <div class="db-account">
                    <!-- Profile picture -->
                    <section class="db-card db-profile">
                        <?php echo $__env->make('student.partials.avatar', ['size' => 112], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <strong><?php echo e($student->display_name); ?></strong>
                        <span class="db-muted"><?php echo e($student->email); ?></span>
                        <span class="db-muted" style="font-size: 12px;"><?php echo e(__('site.dashboard.member_since', ['date' => $date($student->created_at)])); ?></span>

                        <div class="db-profile-actions">
                            <form method="POST" action="<?php echo e(route('student.avatar.update')); ?>" enctype="multipart/form-data">
                                <?php echo csrf_field(); ?>
                                <label class="db-btn db-btn-primary" style="cursor: pointer; position: relative;">
                                    <?php echo e($student->avatar_path ? __('site.account.avatar_change') : __('site.account.avatar_upload')); ?>

                                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/gif,image/webp" required
                                           style="position: absolute; inset: 0; opacity: 0; width: 100%; cursor: pointer;"
                                           onchange="if (this.files.length) { this.closest('label').style.opacity = 0.6; this.form.submit(); }">
                                </label>
                            </form>
                            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($student->avatar_path): ?>
                                <form method="POST" action="<?php echo e(route('student.avatar.remove')); ?>">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="db-btn db-btn-ghost"><?php echo e(__('site.account.avatar_remove')); ?></button>
                                </form>
                            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        </div>
                        <p class="db-muted" style="font-size: 12px; margin: 0;"><?php echo e(__('site.account.avatar_help')); ?></p>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php $__errorArgs = ['avatar'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <p class="db-error"><?php echo e($message); ?></p> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                    </section>

                    <!-- Name & password -->
                    <form method="POST" action="<?php echo e(route('student.account.update')); ?>" class="db-card db-form">
                        <?php echo csrf_field(); ?>
                        <h2><?php echo e(__('site.account.account_heading')); ?></h2>
                        <?php echo $__env->make('student.partials.field', ['name' => 'name', 'label' => __('site.account.name'), 'value' => old('name', $student->name), 'autocomplete' => 'name', 'formId' => 'acct'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <div style="display: flex; flex-direction: column; gap: 6px;">
                            <span style="font-size: 11px; font-weight: 600; letter-spacing: 0.08em; text-transform: uppercase; color: #8A7860;"><?php echo e(__('site.account.email')); ?></span>
                            <span style="padding: 12px 14px; border-radius: 10px; background: #FAF6F0; font-size: 14px; color: #6B5F56; overflow-wrap: anywhere;"><?php echo e($student->email); ?></span>
                        </div>
                        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($student->password): ?>
                            <?php echo $__env->make('student.partials.field', ['name' => 'current_password', 'type' => 'password', 'label' => __('site.account.current_password'), 'autocomplete' => 'current-password', 'required' => false, 'formId' => 'acct'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php else: ?>
                            <p class="db-muted db-form-full" style="font-size: 12px; margin: 0;"><?php echo e(__('site.account.no_password_yet')); ?></p>
                        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
                        <?php echo $__env->make('student.partials.field', ['name' => 'password', 'type' => 'password', 'label' => __('site.account.new_password'), 'autocomplete' => 'new-password', 'required' => false, 'help' => __('site.account.new_password_help'), 'formId' => 'acct'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <?php echo $__env->make('student.partials.field', ['name' => 'password_confirmation', 'type' => 'password', 'label' => __('site.account.password_confirm'), 'autocomplete' => 'new-password', 'required' => false, 'formId' => 'acct'], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
                        <div class="db-form-full">
                            <button type="submit" class="db-btn db-btn-primary"><?php echo e(__('site.account.save')); ?></button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</div>

<style>
    .db { background: #F7F3EE; color: #2C2520; font-family: 'Inter', sans-serif; min-height: 70vh; }
    .db *, .db *::before, .db *::after { box-sizing: border-box; }
    .db h1, .db h2, .db h3, .db p { margin: 0; }
    .db-shell { max-width: 1440px; margin: 0 auto; padding: 16px; display: grid; gap: 16px; grid-template-columns: minmax(0, 1fr); }
    .db-muted { color: #8A7860; font-size: 13px; }
    .db-error { color: #B42318; font-size: 12px; margin: 0; }

    /* Cards & buttons */
    .db-card { background: #fff; border-radius: 18px; padding: 20px; box-shadow: 0 1px 2px rgba(44,37,32,0.04), 0 0 0 1px rgba(44,37,32,0.05); }
    .db-btn { display: inline-flex; align-items: center; justify-content: center; gap: 6px; padding: 10px 16px; border-radius: 12px; font-size: 13px; font-weight: 600; text-decoration: none; border: 0; cursor: pointer; white-space: nowrap; transition: background 0.2s, color 0.2s, border-color 0.2s; font-family: inherit; }
    .db-btn-primary { background: #D87C2E; color: #fff; }
    .db-btn-primary:hover { background: #C36720; }
    .db-btn-ghost { background: #fff; color: #6B5F56; box-shadow: inset 0 0 0 1px rgba(44,37,32,0.14); }
    .db-btn-ghost:hover { color: #C36720; box-shadow: inset 0 0 0 1px #D87C2E; }
    .db-link { background: none; border: 0; padding: 0; color: #D87C2E; font-size: 13px; font-weight: 600; text-decoration: none; cursor: pointer; font-family: inherit; }
    .db-head { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 14px; }
    .db-head h2 { font-size: 17px; font-weight: 600; }
    .db-head-page { flex-wrap: wrap; }
    .db-head-page h1 { font-family: 'Cormorant Garamond', serif; font-size: 34px; font-weight: 500; }

    /* Sidebar → tab bar on small screens */
    .db-side { display: flex; flex-direction: column; gap: 12px; }
    .db-me { display: none; }
    .db-nav { display: grid; grid-template-columns: repeat(4, minmax(0, 1fr)); gap: 4px; padding: 6px; background: #fff; border-radius: 16px; box-shadow: 0 0 0 1px rgba(44,37,32,0.05); scrollbar-width: none; }
    .db-nav::-webkit-scrollbar { display: none; }
    .db-nav-form { margin: 0; display: contents; }
    .db-nav button { position: relative; min-width: 0; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 4px; padding: 8px 4px; border: 0; border-radius: 12px; background: transparent; color: #6B5F56; font-size: 12px; font-weight: 500; cursor: pointer; font-family: inherit; white-space: nowrap; }
    .db-nav button span { max-width: 100%; overflow: hidden; text-overflow: ellipsis; }
    .db-nav button:hover { color: #D87C2E; background: #FAF3EA; }
    .db-nav button.is-active { background: #D87C2E; color: #fff; }
    .db-count { font-style: normal; min-width: 20px; height: 20px; padding: 0 6px; border-radius: 9999px; background: #D33A2C; color: #fff; font-size: 11px; font-weight: 700; line-height: 20px; text-align: center; }

    /* Main */
    .db-main { min-width: 0; }
    .db-overview { display: grid; gap: 16px; grid-template-columns: minmax(0, 1fr); }
    .db-col, .db-rail { display: flex; flex-direction: column; gap: 16px; min-width: 0; }

    .db-hero { position: relative; overflow: hidden; border-radius: 20px; padding: 24px; color: #fff; background: linear-gradient(120deg, #D87C2E 0%, #B9601C 100%); }
    .db-hero-text { position: relative; z-index: 1; max-width: 560px; }
    .db-hero h1 { font-family: 'Cormorant Garamond', serif; font-size: 30px; font-weight: 500; line-height: 1.1; margin-bottom: 8px; overflow-wrap: anywhere; }
    .db-hero p { font-size: 15px; line-height: 1.5; margin-bottom: 16px; }
    .db-hero h1, .db-hero p { color: #fff !important; text-shadow: 0 1px 2px rgba(0,0,0,0.12); }
    .db-hero-btn { display: inline-flex; align-items: center; gap: 8px; background: #fff; color: #B9601C; padding: 10px 18px; border-radius: 9999px; font-size: 13px; font-weight: 700; text-decoration: none; }
    .db-hero-btn:hover { background: #FFF6EC; }
    .db-hero-art { position: absolute; right: -36px; bottom: -40px; width: 140px; height: 140px; color: rgba(255,255,255,0.16); }

    .db-stats { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 10px; }
    .db-stat { display: flex; align-items: center; gap: 10px; background: #fff; border-radius: 16px; padding: 12px; box-shadow: 0 0 0 1px rgba(44,37,32,0.05); min-width: 0; }
    .db-stat[role="button"] { cursor: pointer; }
    .db-stat[role="button"]:hover { box-shadow: 0 0 0 1px #D87C2E; }
    .db-stat strong { display: block; font-size: 18px; font-weight: 700; line-height: 1.2; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .db-stat > div { min-width: 0; }
    .db-stat > div span { display: block; font-size: 12px; color: #8A7860; line-height: 1.3; }
    /* All four stats in one card */
    .db-statcard { background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 1px 2px rgba(44,37,32,0.04), 0 0 0 1px rgba(44,37,32,0.05); }
    .db-statcard .db-head-band { margin: 0; }
    .db-side .db-stats { gap: 0; }
    .db-side .db-stat { background: transparent; border-radius: 0; box-shadow: none; padding: 14px 16px; }
    .db-side .db-stat[role="button"]:hover { box-shadow: none; background: #FAF6F0; }
    .db-side .db-stats .db-stat:nth-child(even) { border-left: 1px solid rgba(44,37,32,0.07); }
    .db-side .db-stats .db-stat:nth-child(n+3) { border-top: 1px solid rgba(44,37,32,0.07); }
    .db-stat-icon { flex: none; line-height: 0; width: 38px; height: 38px; border-radius: 12px; display: inline-flex; align-items: center; justify-content: center; background: #FAF0E4; color: #D87C2E; }

    /* Course cards */
    .db-courses { display: grid; gap: 16px; grid-template-columns: minmax(0, 1fr); }
    .db-course { display: flex; flex-direction: column; background: #fff; border-radius: 18px; overflow: hidden; box-shadow: 0 0 0 1px rgba(44,37,32,0.05); transition: box-shadow 0.2s, transform 0.2s; }
    .db-course:hover { box-shadow: 0 10px 28px rgba(44,37,32,0.10), 0 0 0 1px rgba(44,37,32,0.05); transform: translateY(-2px); }
    .db-course-img { position: relative; display: block; aspect-ratio: 16 / 9; background: linear-gradient(135deg, #EFE4D6, #E2D2BE); margin: 10px 10px 0; border-radius: 12px; overflow: hidden; }
    .db-course-img img { width: 100%; height: 100%; object-fit: cover; display: block; }
    .db-chip { position: absolute; left: 10px; top: 10px; background: rgba(255,255,255,0.94); color: #C36720; font-size: 10px; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase; padding: 4px 8px; border-radius: 6px; }
    .db-done-badge { position: absolute; right: 10px; top: 10px; width: 26px; height: 26px; border-radius: 9999px; background: #2F8F5B; color: #fff; display: inline-flex; align-items: center; justify-content: center; }
    .db-course-body { padding: 14px 16px 4px; flex: 1; }
    .db-course-body h3 { font-size: 16px; font-weight: 600; line-height: 1.35; margin-bottom: 4px; }
    .db-course-body h3 a { color: inherit; text-decoration: none; }
    .db-course-body h3 a:hover { color: #C36720; }
    .db-course-meta { font-size: 12px; color: #8A7860; margin-bottom: 12px !important; }
    .db-bar { height: 6px; border-radius: 9999px; background: #F1EAE0; overflow: hidden; }
    .db-bar span { display: block; height: 100%; border-radius: 9999px; background: #D87C2E; }
    .db-course-progress { display: flex; justify-content: space-between; gap: 8px; font-size: 12px; color: #6B5F56; margin-top: 6px; }
    .db-course-progress strong { color: #2C2520; }
    .db-course-sub { font-size: 12px; color: #8A7860; min-height: 18px; margin-top: 2px !important; }
    .db-course-access { display: flex; align-items: center; gap: 6px; font-size: 12px; color: #8A7860; margin-top: 8px !important; }
    .db-course-access.is-warn { color: #B42318; }
    .db-course-actions { display: flex; gap: 8px; padding: 12px 16px 16px; }
    .db-course-actions .db-btn-primary { flex: 1; }

    .db-empty { display: flex; flex-direction: column; align-items: center; gap: 12px; text-align: center; background: #fff; border-radius: 18px; padding: 32px 20px; box-shadow: 0 0 0 1px rgba(44,37,32,0.05); color: #6B5F56; font-size: 14px; }

    .db-reco { display: grid; gap: 12px; grid-template-columns: minmax(0, 1fr); }
    .db-reco-item { display: flex; align-items: center; gap: 12px; background: #fff; border-radius: 16px; padding: 10px; text-decoration: none; color: inherit; box-shadow: 0 0 0 1px rgba(44,37,32,0.05); min-width: 0; }
    .db-reco-item:hover { box-shadow: 0 0 0 1px #D87C2E; }
    .db-reco-item img { flex: none; width: 56px; height: 56px; border-radius: 12px; object-fit: cover; }
    .db-reco-item div { min-width: 0; }
    .db-reco-item strong { display: block; font-size: 14px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .db-reco-item div span { display: block; font-size: 12px; color: #8A7860; }

    /* Right column */
    .db-ring { display: flex; justify-content: center; padding: 4px 0 8px; }
    .db-ring svg { width: 180px; height: 180px; }
    .db-ring-fill { animation: db-ring-in 0.9s ease-out; }
    @keyframes db-ring-in { from { stroke-dashoffset: var(--db-circ); } }
    .db-ring-num { font-size: 30px; font-weight: 700; fill: #2C2520; font-family: 'Inter', sans-serif; }
    .db-ring-sub { font-size: 10px; fill: #8A7860; text-transform: uppercase; letter-spacing: 0.08em; font-family: 'Inter', sans-serif; }
    .db-legend { list-style: none; padding: 12px 0 0; margin: 0; display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); border-top: 1px solid rgba(44,37,32,0.06); }
    .db-legend li { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 2px; }
    .db-legend li + li { border-left: 1px solid rgba(44,37,32,0.06); }
    .db-legend strong { font-size: 18px; font-weight: 700; }
    .db-legend span { font-size: 11px; color: #8A7860; }
    /* Learning progress + Coming soon: always the same size */
    .db-rail { display: grid; grid-template-columns: minmax(0, 1fr); grid-auto-rows: 1fr; }
    .db-rail > .db-card { display: flex; flex-direction: column; overflow: hidden; }
    /* Orange title band on the Learning progress / Coming soon cards */
    .db-head-band { margin: -20px -20px 18px; padding: 14px 20px; background: linear-gradient(120deg, #D87C2E 0%, #B9601C 100%); }
    .db-head-band h2 { display: flex; align-items: center; gap: 10px; color: #fff !important; font-size: 17px; font-weight: 700; letter-spacing: 0.01em; }
    .db-head-band h2 svg { flex: none; width: 30px; height: 30px; padding: 6px; border-radius: 9px; background: rgba(255,255,255,0.18); }
    .db-rail .db-ring { flex: 1; align-items: center; }
    .db-rail .db-soon { flex: 1; }
    .db-rail .db-card > .db-muted { flex: 1; display: flex; align-items: center; justify-content: center; text-align: center; min-height: 120px; }
    .db-rail-note { text-align: center; font-size: 12px; color: #6B5F56; margin-top: 14px !important; }


    .db-soon { list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 10px; }
    .db-soon a { display: flex; align-items: center; gap: 12px; padding: 10px; border-radius: 14px; background: #FAF6F0; text-decoration: none; color: inherit; }
    .db-soon a:hover { background: #F6ECDF; }
    .db-soon .db-stat-icon { background: #fff; width: 40px; height: 40px; }
    .db-soon div { min-width: 0; }
    .db-soon strong { display: block; font-size: 14px; font-weight: 600; overflow-wrap: anywhere; }
    .db-soon div span { display: block; font-size: 12px; color: #8A7860; }

    .db-ended { list-style: none; margin: 0; padding: 8px 20px; }
    .db-ended li { display: flex; align-items: center; gap: 12px; flex-wrap: wrap; padding: 12px 0; border-bottom: 1px solid rgba(44,37,32,0.06); }
    .db-ended li:last-child { border-bottom: 0; }
    .db-ended strong { flex: 1 1 100%; min-width: 0; font-size: 14px; font-weight: 600; }
    .db-ended span { font-size: 12px; color: #8A7860; }

    /* Account */
    .db-account { display: grid; gap: 16px; grid-template-columns: minmax(0, 1fr); align-items: start; }
    .db-profile { display: flex; flex-direction: column; align-items: center; text-align: center; gap: 6px; padding: 28px 20px; }
    .db-profile > strong { font-size: 18px; font-weight: 600; margin-top: 8px; }
    .db-profile-actions { display: flex; gap: 8px; flex-wrap: wrap; justify-content: center; margin: 12px 0 6px; }
    .db-profile-actions form { margin: 0; }
    .db-form { display: grid; gap: 18px; grid-template-columns: repeat(auto-fit, minmax(min(100%, 220px), 1fr)); }
    .db-form h2, .db-form-full { grid-column: 1 / -1; }
    .db-form h2 { font-size: 17px; font-weight: 600; }

    /* ≥ 640px: phones in landscape, small tablets */
    @media (min-width: 640px) {
        .db-shell { padding: 24px; gap: 20px; }
        .db-stats { grid-template-columns: repeat(auto-fit, minmax(160px, 1fr)); gap: 12px; }
        .db-side .db-stats { grid-template-columns: repeat(4, minmax(0, 1fr)); }
        .db-side .db-stats .db-stat:nth-child(n+3) { border-top: 0; }
        .db-side .db-stats .db-stat + .db-stat { border-left: 1px solid rgba(44,37,32,0.07); }
        .db-stat { padding: 14px; }
        .db-stat strong { font-size: 20px; }
        .db-courses { grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); }
        .db-reco { grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); }
        .db-nav button { flex-direction: row; gap: 8px; padding: 10px 12px; font-size: 14px; }
        .db-ended strong { flex: 1; min-width: 160px; }
        .db-hero h1 { font-size: 36px; }
        .db-hero-art { right: -24px; bottom: -30px; width: 170px; height: 170px; }
        .db-hero { padding: 32px; }
    }
    /* ≥ 768px: tablets — the right column sits beside the progress ring cards */
    @media (min-width: 768px) {
        .db-rail { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); grid-auto-rows: 1fr; align-items: stretch; }
    }
    /* ≥ 900px: account page — photo beside the form */
    @media (min-width: 900px) {
        .db-account { grid-template-columns: 280px minmax(0, 1fr); }
    }
    /* ≥ 1024px: laptops — real sidebar */
    @media (min-width: 1024px) {
        .db-shell { grid-template-columns: 240px minmax(0, 1fr); padding: 28px; gap: 24px; }
        .db-side { align-self: start; }
        .db-me { display: flex; align-items: center; gap: 12px; padding: 6px 4px 10px; }
        .db-me div { min-width: 0; }
        .db-me strong { display: block; font-size: 15px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .db-me span { display: block; font-size: 12px; color: #8A7860; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .db-nav { display: flex; flex-direction: column; padding: 8px; }
        .db-nav button { width: 100%; justify-content: flex-start; padding: 11px 14px; }
        .db-hero h1 { font-size: 40px; }
        .db-side .db-stats { grid-template-columns: minmax(0, 1fr); }
        .db-side .db-stats .db-stat + .db-stat { border-left: 0; }
        .db-side .db-stats .db-stat:not(:first-child) { border-top: 1px solid rgba(44,37,32,0.07); }
        .db-courses-wide { grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); }
    }
    /* ≥ 1280px: large laptops, desktops — three columns like an app dashboard */
    @media (min-width: 1280px) {
        .db-overview { grid-template-columns: minmax(0, 1fr) 330px; align-items: start; }
        .db-rail { grid-template-columns: minmax(0, 1fr); }
    }
</style>

<?php echo $__env->make('student.partials.chat', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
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
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/student/courses.blade.php ENDPATH**/ ?>