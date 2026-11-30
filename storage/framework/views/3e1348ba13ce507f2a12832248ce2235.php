
<?php $title = 'Dashboard'; ?>
<?php $__env->startSection('content'); ?>
<div class="page-head"><h1>Today</h1></div>
<div class="stats">
    <a class="stat" href="<?php echo e(route('demands.index', ['status' => 'open'])); ?>"><b><?php echo e($openDemands); ?></b><span>Open demands</span></a>
    <a class="stat" href="<?php echo e(route('placements.index')); ?>"><b><?php echo e($activePlacements); ?></b><span>Active placements</span></a>
    <a class="stat" href="<?php echo e(route('placements.index', ['stage' => 'deployed'])); ?>"><b><?php echo e($deployedMonth); ?></b><span>Deployed this month</span></a>
    <a class="stat" href="<?php echo e(route('followups.index')); ?>"><b><?php echo e($dueToday); ?></b><span>Follow-ups due today</span></a>
</div>
<div class="stage-strip">
    <?php $__currentLoopData = array_merge(Office::pipeline(), ['returned', 'rejected', 'cancelled']); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stage): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <a href="<?php echo e(route('placements.index', ['stage' => $stage])); ?>">
            <strong><?php echo e((int) ($stageCounts[$stage] ?? 0)); ?></strong>
            <span><?php echo e(Office::stageLabel($stage)); ?></span>
        </a>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
<div class="block">
    <h2>Passport, medical, and visa dates</h2>
    <?php if($expiring === []): ?>
        <p class="empty">Nothing is expired or due within 90 days.</p>
    <?php else: ?>
        <div class="table-card">
            <table class="table table-sm crm-table">
                <thead><tr><th>Candidate</th><th>Document</th><th>Date</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $expiring; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td><a href="<?php echo e(route('candidates.show', $item['candidate_id'])); ?>"><?php echo e($item['full_name']); ?></a></td>
                        <td><?php echo e($item['kind']); ?></td>
                        <td class="nowrap <?php echo e(Office::dateClass($item['expiry'])); ?>"><?php echo e(Office::date($item['expiry'])); ?><?php echo e($item['expiry'] < today()->toDateString() ? ' expired' : ''); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<div class="block">
    <h2>Due today and overdue</h2>
    <?php if($followups->isEmpty()): ?>
        <p class="empty">No follow-ups are due.</p>
    <?php else: ?>
        <div class="table-card">
            <table class="table table-sm crm-table">
                <thead><tr><th>Due</th><th>Follow-up</th><th></th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $followups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="nowrap <?php echo e(Office::dateClass($item->due_at?->toDateString())); ?>"><?php echo e(Office::date($item->due_at?->toDateString())); ?></td>
                        <td>
                            <?php if($item->candidate): ?>
                                <a href="<?php echo e(route('candidates.show', $item->candidate)); ?>"><?php echo e($item->candidate->full_name); ?></a> ·
                            <?php endif; ?>
                            <?php echo e($item->title); ?>

                        </td>
                        <td>
                            <form method="post" action="<?php echo e(route('followups.done', $item)); ?>">
                                <?php echo csrf_field(); ?>
                                <button class="btn btn-outline-secondary btn-sm" type="submit">Done</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
    <p><a href="<?php echo e(route('followups.index')); ?>">All follow-ups</a></p>
</div>
<div class="block">
    <h2>Latest updates</h2>
    <?php if($recent->isEmpty()): ?>
        <p class="empty">No placement updates yet.</p>
    <?php else: ?>
        <div class="table-card">
            <table class="table table-sm crm-table">
                <thead><tr><th>When</th><th>Candidate</th><th>Stage</th><th>Note</th></tr></thead>
                <tbody>
                <?php $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $event): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td class="nowrap"><?php echo e(Office::when($event->created_at?->format('Y-m-d H:i:s'))); ?></td>
                        <td><a href="<?php echo e(route('candidates.show', $event->placement->candidate)); ?>"><?php echo e($event->placement->candidate->full_name); ?></a></td>
                        <td><?php echo e(Office::stageLabel($event->stage)); ?></td>
                        <td><?php echo e($event->note); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.office', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\xampp\htdocs\ajitgarh-laravel\resources\views/dashboard.blade.php ENDPATH**/ ?>