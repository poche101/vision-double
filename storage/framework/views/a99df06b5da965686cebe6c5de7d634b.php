<?php
    $extraLabels = \App\Models\WeeklyTracking::WEEK_EXTRA_LABELS;
    $extraLabel = $extraLabels[$week] ?? null;
    $statusClass = $week < $firstTimer->week ? 'badge-success' : ($week == $firstTimer->week ? 'badge-blue' : 'badge-gray');
    $statusText = $week < $firstTimer->week ? 'Completed' : ($week == $firstTimer->week ? 'Current Week' : 'Upcoming');
?>

<div style="border:2px solid var(--border);border-radius:12px;padding:20px;margin-top:16px" id="week-block-<?php echo e($week); ?>">
    <div class="flex-between mb-4">
        <h3 style="font-size:1rem;font-weight:800;color:var(--primary)">Week <?php echo e($week); ?> Tracking</h3>
        <span class="badge <?php echo e($statusClass); ?>"><?php echo e($statusText); ?></span>
    </div>

    <form id="week-form" onsubmit="return submitWeekForm(event, <?php echo e($firstTimer->id); ?>, <?php echo e($week); ?>)">
        <div class="grid-2" style="margin-bottom:16px">
            
            <div>
                <p style="font-size:.78rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Service Attendance</p>
                <?php $__currentLoopData = [
                    'sunday' => 'Sunday Service Attendance', 
                    'wednesday' => 'Wednesday Service Attendance', 
                    'cell_meeting' => 'Cell Meeting Attendance', 
                    'foundation' => 'Foundation School Attendance'
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php if($isEditable): ?>
                        <div class="form-check">
                            <input type="checkbox" id="chk-<?php echo e($key); ?>" name="<?php echo e($key); ?>" value="1" <?php echo e($tracking->$key ? 'checked' : ''); ?>>
                            <label for="chk-<?php echo e($key); ?>"><?php echo e($label); ?></label>
                        </div>
                    <?php else: ?>
                        <div style="padding:6px 0;font-size:.84rem;display:flex;gap:8px;align-items:center">
                            <?php echo e($tracking->$key === true ? '✅' : ($tracking->$key === false ? '❌' : '⬜')); ?> <?php echo e($label); ?>

                        </div>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div>
                <p style="font-size:.78rem;font-weight:700;color:var(--muted);text-transform:uppercase;letter-spacing:.5px;margin-bottom:10px">Special Activities</p>
                
                
                <?php if($isEditable): ?>
                    <div class="form-check">
                        <input type="checkbox" id="chk-communion" name="global_communion" value="1" <?php echo e($tracking->global_communion ? 'checked' : ''); ?>>
                        <label for="chk-communion">Global Communion Service</label>
                    </div>
                <?php else: ?>
                    <div style="padding:6px 0;font-size:.84rem;display:flex;gap:8px;align-items:center">
                        <?php echo e($tracking->global_communion === true ? '✅' : ($tracking->global_communion === false ? '❌' : '⬜')); ?> Global Communion Service
                    </div>
                <?php endif; ?>

                
                <?php if($extraLabel): ?>
                    <?php if($isEditable): ?>
                        <div class="form-check">
                            <input type="checkbox" id="chk-extra" name="extra_value" value="1" <?php echo e($tracking->extra_value ? 'checked' : ''); ?>>
                            <label for="chk-extra"><?php echo e($extraLabel); ?></label>
                        </div>
                    <?php else: ?>
                        <div style="padding:6px 0;font-size:.84rem;display:flex;gap:8px;align-items:center">
                            <?php echo e($tracking->extra_value === true ? '✅' : ($tracking->extra_value === false ? '❌' : '⬜')); ?> <?php echo e($extraLabel); ?>

                        </div>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="grid-2">
            <div class="form-group">
                <label class="form-label">Testimony / Praise Report</label>
                <?php if($isEditable): ?>
                    <textarea class="form-control" name="testimony" rows="3" placeholder="Enter testimony..."><?php echo e($tracking->testimony); ?></textarea>
                <?php else: ?>
                    <div style="padding:10px;background:#f8fafc;border-radius:8px;font-size:.84rem"><?php echo e($tracking->testimony ?: 'No testimony recorded'); ?></div>
                <?php endif; ?>
            </div>
            <div class="form-group">
                <label class="form-label">Concerns / Prayer Points</label>
                <?php if($isEditable): ?>
                    <textarea class="form-control" name="concern" rows="3" placeholder="Enter concern..."><?php echo e($tracking->concern); ?></textarea>
                <?php else: ?>
                    <div style="padding:10px;background:#f8fafc;border-radius:8px;font-size:.84rem"><?php echo e($tracking->concern ?: 'No concerns recorded'); ?></div>
                <?php endif; ?>
            </div>
        </div>

        <?php if($isEditable): ?>
            <div class="flex gap-2 mt-2">
                <button type="submit" class="btn btn-primary"><?php echo App\Support\Icons::render('save'); ?> <?php echo e($week < 6 ? "Save & Unlock Week ".($week + 1) : 'Save Week 6 (Final)'); ?></button>
            </div>
        <?php elseif($week < $firstTimer->week): ?>
            <div class="alert alert-success">✅ Week <?php echo e($week); ?> tracking was completed.</div>
            <?php if($tracking->submitted_by): ?>
                <p class="text-sm text-muted" style="margin-top:6px">Submitted by <?php echo e(optional($tracking->submitter)->name ?? 'Follow-Up Officer'); ?><?php echo e($tracking->submitted_at ? ' on '.$tracking->submitted_at->format('M j, Y') : ''); ?></p>
            <?php endif; ?>
        <?php elseif($week == $firstTimer->week): ?>
            <div class="alert alert-info">
                <?php if(auth()->user()->isOfficer()): ?>
                    ⏳ This is not your assigned first-timer — you cannot edit this record.
                <?php else: ?>
                    ⏳ Awaiting submission from the Follow-Up Officer for this week.
                <?php endif; ?>
            </div>
        <?php else: ?>
            <div class="alert alert-info">⏳ This week is not yet active. Week <?php echo e($firstTimer->week); ?> must be completed first.</div>
        <?php endif; ?>
    </form>
</div><?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/six-week/partials/week-form.blade.php ENDPATH**/ ?>