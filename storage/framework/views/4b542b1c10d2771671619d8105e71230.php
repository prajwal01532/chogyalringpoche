
<?php $c = $purchase->course; $complete = $p['total'] > 0 && $p['done'] === $p['total']; ?>
<article class="db-course">
    <a href="<?php echo e(route('courses.detail', $c->slug)); ?>" class="db-course-img">
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c->image_url): ?>
            <img src="<?php echo e($c->image_url); ?>" alt="" loading="lazy">
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        <span class="db-chip"><?php echo e($c->category); ?></span>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($complete): ?>
            <span class="db-done-badge" title="<?php echo e(__('site.account.course_complete')); ?>">
                <svg viewBox="0 0 24 24" width="14" height="14" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12" /></svg>
            </span>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </a>
    <div class="db-course-body">
        <h3><a href="<?php echo e(route('courses.detail', $c->slug)); ?>"><?php echo e($c->title); ?></a></h3>
        <p class="db-course-meta">
            <?php echo e(trans_choice('site.courses_page.lessons_count', $p['total'], ['count' => $p['total']])); ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c->level): ?> · <?php echo e($c->level_label); ?><?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </p>

        <div class="db-bar" role="progressbar" aria-valuenow="<?php echo e($p['percent']); ?>" aria-valuemin="0" aria-valuemax="100">
            <span style="width: <?php echo e($p['percent']); ?>%;"></span>
        </div>
        <div class="db-course-progress">
            <span><?php echo e(__('site.account.lessons_done', ['done' => $p['done'], 'total' => $p['total']])); ?></span>
            <strong><?php echo e($p['percent']); ?>%</strong>
        </div>
        <p class="db-course-sub">
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($complete): ?>
                <?php echo e(__('site.account.course_complete')); ?>

            <?php elseif($p['time_left']): ?>
                <?php echo e(__('site.account.time_left', ['time' => $p['time_left']])); ?>

            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </p>
        <p class="db-course-access <?php echo e($purchase->days_left !== null && $purchase->days_left <= 7 ? 'is-warn' : ''); ?>">
            <svg viewBox="0 0 24 24" width="13" height="13" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10" /><polyline points="12 6 12 12 16 14" /></svg>
            <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($purchase->expires_at === null): ?>
                <?php echo e(__('site.account.access_lifetime')); ?>

            <?php else: ?>
                <?php echo e(trans_choice('site.account.access_days_left', $purchase->days_left, ['days' => $purchase->days_left])); ?>

                (<?php echo e(__('site.account.access_until', ['date' => $date($purchase->expires_at)])); ?>)
            <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
        </p>
    </div>
    <div class="db-course-actions">
        <a href="<?php echo e(route('courses.detail', $c->slug)); ?>#lessons" class="db-btn db-btn-primary">
            <svg viewBox="0 0 24 24" width="14" height="14" fill="currentColor"><polygon points="6 4 20 12 6 20 6 4" /></svg>
            <?php echo e($p['done'] > 0 ? __('site.account.continue') : __('site.courses_page.start_watching')); ?>

        </a>
        <?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if BLOCK]><![endif]--><?php endif; ?><?php if($c->hasWorkbook()): ?>
            <a href="<?php echo e(route('courses.workbook', $c->slug)); ?>" class="db-btn db-btn-ghost" title="<?php echo e(__('site.account.workbook_short')); ?>">
                <svg viewBox="0 0 24 24" width="15" height="15" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round"><path d="M12 3v12" /><polyline points="7 10 12 15 17 10" /><path d="M5 21h14" /></svg>
                <span>PDF</span>
            </a>
        <?php endif; ?><?php if(\Livewire\Mechanisms\ExtendBlade\ExtendBlade::isRenderingLivewireComponent()): ?><!--[if ENDBLOCK]><![endif]--><?php endif; ?>
    </div>
</article>
<?php /**PATH /Users/chogyalrinpocheai3/Desktop/Chogyal ringpoche/well-known/resources/views/student/partials/course-card.blade.php ENDPATH**/ ?>