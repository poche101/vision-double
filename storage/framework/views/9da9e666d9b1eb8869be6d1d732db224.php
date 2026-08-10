<?php $__env->startSection('title', 'First Timers'); ?>
<?php $__env->startSection('content'); ?>

<form method="GET" action="<?php echo e(route('first-timers.index')); ?>" class="flex-between mb-5" style="flex-wrap:wrap;gap:12px">
    <div class="flex gap-2" style="flex-wrap:wrap">
        <input type="text" name="q" class="form-control" style="width:220px" placeholder="Search first timers..." value="<?php echo e(request('q')); ?>">
        <?php if($user->isSuperAdmin()): ?>
            <select name="church_id" class="form-control form-select" style="width:180px" onchange="this.form.submit()">
                <option value="">All Churches</option>
                <?php $__currentLoopData = $churches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($c->id); ?>" <?php echo e((string)request('church_id') === (string)$c->id ? 'selected' : ''); ?>><?php echo e($c->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        <?php endif; ?>
        <select name="week" class="form-control form-select" style="width:150px" onchange="this.form.submit()">
            <option value="">All Weeks</option>
            <?php for($w=1;$w<=6;$w++): ?>
                <option value="<?php echo e($w); ?>" <?php echo e((string)request('week') === (string)$w ? 'selected' : ''); ?>>Week <?php echo e($w); ?></option>
            <?php endfor; ?>
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Filter</button>
    </div>
    <?php if($user->isChurch()): ?>
        <a class="btn btn-primary" href="<?php echo e(route('first-timers.create')); ?>"><?php echo App\Support\Icons::render('plus'); ?> Register</a>
    <?php endif; ?>
</form>

<div class="card">
    <div class="card-header">
        <span class="card-title">👥 First Timers (<?php echo e($firstTimers->count()); ?>)</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr>
                <th>Name</th><th>Phone</th>
                <?php if($user->isSuperAdmin()): ?><th>Church</th><?php endif; ?>
                <th>Born Again</th><th>Foundation</th><th>Cell</th><th>Officer</th>
                <th>Week Progress</th><th>Score</th><th>Actions</th>
            </tr></thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $firstTimers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td><strong><?php echo e($f->name); ?></strong></td>
                    <td><?php echo e($f->phone); ?></td>
                    <?php if($user->isSuperAdmin()): ?><td><?php echo e(optional($f->church)->name); ?></td><?php endif; ?>
                    <td><?php echo $f->born_again ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-gray">No</span>'; ?></td>
                    <td><?php echo $f->foundation_enrolled ? '<span class="badge badge-blue">Enrolled</span>' : '<span class="badge badge-gray">Not Yet</span>'; ?></td>
                    <td><?php echo e($f->cell ?: '—'); ?></td>
                    <td><?php echo e(optional($f->officer)->name ?: '—'); ?></td>
                    <td>
                        <div class="week-progress">
                            <?php for($w=1;$w<=6;$w++): ?>
                                <a href="<?php echo e(route('six-week.index', ['ft' => $f->id])); ?>" class="week-dot <?php echo e($w < $f->week ? 'done' : ($w == $f->week ? 'current' : 'pending')); ?>" title="Week <?php echo e($w); ?>"><?php echo e($w); ?></a>
                            <?php endfor; ?>
                        </div>
                    </td>
                    <td><div class="retention-score <?php echo e($f->score >= 70 ? 'high' : ($f->score >= 50 ? 'mid' : 'low')); ?>" style="width:34px;height:34px;font-size:.75rem"><?php echo e($f->score); ?></div></td>
                    <td><a class="btn btn-sm btn-outline" href="<?php echo e(route('six-week.index', ['ft' => $f->id])); ?>">Track</a></td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr><td colspan="10" class="text-center text-muted">No first timers found.</td></tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/first-timers/index.blade.php ENDPATH**/ ?>