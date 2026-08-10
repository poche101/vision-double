<?php $__env->startSection('title', 'Reports'); ?>
<?php $__env->startSection('content'); ?>

<div class="grid-2 mb-5">
    <div class="card">
        <div class="card-header"><span class="card-title">📄 Generate Report</span></div>
        <div class="card-body">
            <div class="form-group"><label class="form-label">Report Type</label>
                <select class="form-control form-select">
                    <option>Weekly Summary</option><option>Monthly Report</option><option>Quarterly Report</option><option>Annual Report</option><option>First Timer Report</option><option>Retention Report</option>
                </select>
            </div>
            <?php if(auth()->user()->isSuperAdmin()): ?>
                <div class="form-group"><label class="form-label">Church / Scope</label>
                    <select class="form-control form-select">
                        <option>All Churches</option>
                        <?php $__currentLoopData = $churches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><option><?php echo e($c->name); ?></option><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                </div>
            <?php endif; ?>
            <div class="form-group"><label class="form-label">Date Range</label>
                <div class="grid-2" style="gap:8px">
                    <input class="form-control" type="date">
                    <input class="form-control" type="date">
                </div>
            </div>
            <div class="form-group"><label class="form-label">Export Format</label>
                <div class="flex gap-2">
                    <div class="form-check"><input type="radio" name="fmt" id="pdf" checked><label for="pdf">PDF</label></div>
                    <div class="form-check"><input type="radio" name="fmt" id="excel"><label for="excel">Excel</label></div>
                    <div class="form-check"><input type="radio" name="fmt" id="csv"><label for="csv">CSV</label></div>
                </div>
            </div>
            <button type="button" class="btn btn-primary w-full" style="justify-content:center" onclick="showToast('Report generated!','success')"><?php echo App\Support\Icons::render('download'); ?> Generate & Download</button>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">📋 Recent Reports</span></div>
        <div class="card-body" style="padding:0">
            <?php $__currentLoopData = $recent; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div style="padding:14px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
                    <div>
                        <div style="font-size:.84rem;font-weight:700"><?php echo e($r['name']); ?></div>
                        <div style="font-size:.72rem;color:var(--muted)"><?php echo e($r['date']); ?> · <?php echo e($r['size']); ?></div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline" onclick="showToast('Downloading...','success')"><?php echo App\Support\Icons::render('download'); ?></button>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/reports/index.blade.php ENDPATH**/ ?>