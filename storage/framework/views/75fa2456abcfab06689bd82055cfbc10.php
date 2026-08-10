<?php $__env->startSection('title', 'Submit KPI Data'); ?>
<?php $__env->startSection('content'); ?>
 
<?php
    $day1Fields = \App\Models\KpiDay1::FIELDS;
    // 'service' is now computed automatically (see below) — only these four
    // have no per-person data source yet, so they're still manually reported.
    $journeys = collect(\App\Models\KpiWeekly::JOURNEYS)->except('service');
    $weeklyByWeek = $church->kpiWeeklies->keyBy('week');
?>
 
<div class="flex-between mb-5" style="flex-wrap:wrap;gap:12px">
    <div>
        <h2 style="font-size:1.15rem;font-weight:800;color:var(--primary);margin-bottom:2px"><?php echo e($church->name); ?> — Submit KPI Data</h2>
        <p style="font-size:.78rem;color:var(--muted)"><?php echo e($church->first_timers_count); ?> first timers registered · <?php echo e(optional($church->group)->name); ?></p>
    </div>
    <div style="display:flex;gap:8px;flex-wrap:wrap">
        <button type="button" class="btn btn-primary btn-sm" onclick="openModal('modal-weekly')">✏️ Update Follow-Up / Cell / Evangelism / Partnership</button>
    </div>
</div>
 
<div class="card mb-5">
    <div class="card-header"><span class="card-title">📍 Day 1 Milestones</span><span class="badge badge-success">🔄 Auto-updated from First Timer records</span></div>
    <div style="overflow-x:auto">
        <div style="display:flex;min-width:700px">
            <?php $__currentLoopData = $day1Fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $v = $day1[$key] ?? 0; $t = max($day1['total'] ?? 0, 1); $r = round($v/$t*100); ?>
                <div style="padding:14px 10px;border-right:1px solid var(--border);text-align:center;min-width:110px">
                    <div style="font-size:1.4rem"><?php echo e($f['icon']); ?></div>
                    <div style="font-size:1.3rem;font-weight:900;color:var(--primary);line-height:1.1;margin:4px 0"><?php echo e($r); ?>%</div>
                    <div style="font-size:.62rem;font-weight:700;color:var(--muted);line-height:1.3;margin-bottom:4px"><?php echo e($f['label']); ?></div>
                    <div style="font-size:.65rem;color:var(--muted)"><?php echo e($v); ?> / <?php echo e($day1['total'] ?? 0); ?></div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php if(($day1['fs_enrolled'] ?? 0) === ($day1['fs_day1'] ?? 0)): ?>
        <p class="text-sm text-muted" style="padding:0 16px 12px">Note: "Started Foundation School Day 1" currently mirrors "Enrolled" — there's no separate per-person flag yet distinguishing the two.</p>
    <?php endif; ?>
</div>
 
<div class="card mb-5">
    <div class="card-header"><span class="card-title">📖 Foundation School Journey — Class 1 to 6</span><span class="badge badge-success">🔄 Auto-updated</span></div>
    <div class="card-body">
        <div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(140px,1fr));gap:8px">
            <?php for($i = 1; $i <= 6; $i++): ?>
                <?php $cls = $fsByClass[$i]; ?>
                <div style="padding:10px 12px;background:#f5f3ff;border-radius:8px;border-left:3px solid #7c3aed">
                    <div style="font-size:.7rem;font-weight:700;color:#7c3aed;margin-bottom:2px">Class <?php echo e($i); ?></div>
                    <div style="font-size:1.1rem;font-weight:800;color:#4c1d95"><?php echo e($cls['count']); ?> <span style="font-size:.7rem;font-weight:600;color:#7c3aed">(<?php echo e($cls['pct']); ?>%)</span></div>
                    <div style="font-size:.65rem;color:var(--muted)">of <?php echo e($cls['enrolled']); ?> enrolled</div>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</div>
 
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:16px;margin-bottom:20px">
    
    <div class="card">
        <div class="card-header" style="padding:12px 16px">
            <span style="font-size:.88rem;font-weight:700">⛪ Church Service Attendance</span>
            <span class="badge badge-success" style="font-size:.65rem">🔄 Auto</span>
        </div>
        <div class="card-body" style="padding:12px 16px">
            <div style="display:flex;align-items:flex-end;gap:4px;height:90px;margin-bottom:8px">
                <?php for($w=1;$w<=6;$w++): ?>
                    <?php $v = $serviceByWeek[$w] ?? 0; ?>
                    <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:2px">
                        <span style="font-size:.58rem;font-weight:700;color:var(--primary)"><?php echo e($v ?: '—'); ?><?php echo e($v ? '%' : ''); ?></span>
                        <div style="width:100%;border-radius:3px 3px 0 0;min-height:3px;height:<?php echo e(round($v/100*70)+3); ?>px;background:var(--primary)"></div>
                        <span style="font-size:.55rem;color:var(--muted)">Wk<?php echo e($w); ?></span>
                    </div>
                <?php endfor; ?>
            </div>
        </div>
    </div>
 
    <?php $__currentLoopData = $journeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php $last = $weeklyByWeek[6]->$key ?? 0; ?>
        <div class="card">
            <div class="card-header" style="padding:12px 16px">
                <span style="font-size:.88rem;font-weight:700"><?php echo e($j['icon']); ?> <?php echo e($j['label']); ?></span>
                <span class="badge <?php echo e($last>=70?'badge-success':($last>=50?'badge-warning':'badge-danger')); ?>"><?php echo e($last); ?>%</span>
            </div>
            <div class="card-body" style="padding:12px 16px">
                <div style="display:flex;align-items:flex-end;gap:4px;height:90px;margin-bottom:8px">
                    <?php for($w=1;$w<=6;$w++): ?>
                        <?php $v = $weeklyByWeek[$w]->$key ?? 0; ?>
                        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:2px">
                            <span style="font-size:.58rem;font-weight:700;color:var(--primary)"><?php echo e($v ?: '—'); ?><?php echo e($v ? '%' : ''); ?></span>
                            <div style="width:100%;border-radius:3px 3px 0 0;min-height:3px;height:<?php echo e(round($v/100*70)+3); ?>px;background:var(--primary)"></div>
                            <span style="font-size:.55rem;color:var(--muted)">Wk<?php echo e($w); ?></span>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>
 
<!-- Weekly journeys modal — only the 4 fields with no automatic data source -->
<div class="modal-overlay" id="modal-weekly">
    <div class="modal" style="max-width:680px">
        <form method="POST" action="<?php echo e(route('kpi.weekly', $church)); ?>">
            <?php echo csrf_field(); ?>
            <div class="modal-header"><span class="modal-title">✏️ Update Weekly Journey KPIs</span><button type="button" class="modal-close" onclick="closeModal('modal-weekly')">✕</button></div>
            <div class="modal-body">
                <p class="text-sm text-muted mb-4">Enter the percentage (%) of first timers participating in each journey per week. Church Service Attendance is calculated automatically and isn't editable here.</p>
                <div class="table-wrap">
                    <table>
                        <thead><tr><th>Journey</th><?php for($w=1;$w<=6;$w++): ?><th style="text-align:center">Wk <?php echo e($w); ?></th><?php endfor; ?></tr></thead>
                        <tbody>
                            <?php $__currentLoopData = $journeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <tr>
                                    <td style="font-size:.8rem;font-weight:700;white-space:nowrap"><?php echo e($j['icon']); ?> <?php echo e($j['label']); ?></td>
                                    <?php for($w=1;$w<=6;$w++): ?>
                                        <td style="text-align:center;padding:6px">
                                            <input type="number" name="weeks[<?php echo e($w); ?>][<?php echo e($key); ?>]" value="<?php echo e($weeklyByWeek[$w]->$key ?? 0); ?>" min="0" max="100" style="width:54px;text-align:center;padding:5px 4px;border:1.5px solid var(--border);border-radius:6px;font-size:.78rem;font-weight:700">
                                        </td>
                                    <?php endfor; ?>
                                </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-weekly')">Cancel</button>
                <button type="submit" class="btn btn-primary">💾 Save Journey Data</button>
            </div>
        </form>
    </div>
</div>
 
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/kpi/church.blade.php ENDPATH**/ ?>