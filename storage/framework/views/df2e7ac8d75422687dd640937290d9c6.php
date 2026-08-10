<?php $__env->startSection('title', 'KPI Dashboard'); ?>
<?php $__env->startSection('content'); ?>

<?php
    $day1Fields = \App\Models\KpiDay1::FIELDS;
    $journeys = \App\Models\KpiWeekly::JOURNEYS;
    $zFt = $viewChurches->sum('first_timers_count');
?>

<div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:20px">
    <form method="GET" action="<?php echo e(route('kpi.index')); ?>">
        <label style="font-size:.72rem;font-weight:700;color:var(--muted);display:block;margin-bottom:4px">VIEW SCOPE</label>
        <select class="form-control form-select" style="min-width:220px" name="scope" onchange="this.form.submit()">
            <option value="zone" <?php echo e($scope === 'zone' ? 'selected' : ''); ?>>🌐 All Churches</option>
            <optgroup label="── By Group ──">
                <?php $__currentLoopData = $groups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $g): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="group-<?php echo e($g->id); ?>" <?php echo e($scope === 'group-'.$g->id ? 'selected' : ''); ?>><?php echo e($g->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
            <optgroup label="── By Church ──">
                <?php $__currentLoopData = $allChurches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="church-<?php echo e($c->id); ?>" <?php echo e($scope === 'church-'.$c->id ? 'selected' : ''); ?>><?php echo e($c->name); ?></option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </optgroup>
        </select>
    </form>
</div>

<div style="margin-bottom:16px">
    <h3 style="font-size:1rem;font-weight:800;color:var(--primary)"><?php echo e($scopeLabel); ?> — KPI Summary</h3>
    <p style="font-size:.78rem;color:var(--muted)"><?php echo e($viewChurches->count()); ?> church(es) · <?php echo e($zFt); ?> first timers total</p>
</div>

<div class="card mb-5" style="background:linear-gradient(135deg,#0f2347,#1e4480);color:white;border:none">
    <div class="card-body" style="padding:16px 20px">
        <div style="font-size:.7rem;font-weight:700;opacity:.55;text-transform:uppercase;letter-spacing:.8px;margin-bottom:14px">📍 Day 1 Milestones — <?php echo e($scopeLabel); ?></div>
        <div style="overflow-x:auto">
            <div style="display:flex;gap:20px;min-width:600px">
                <?php $__currentLoopData = $day1Fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $v = $viewChurches->sum(fn($c) => $c->kpiDay1?->$key ?? 0);
                        $r = $zFt ? round($v / $zFt * 100) : 0;
                    ?>
                    <div style="flex:1;min-width:90px;text-align:center">
                        <div style="font-size:1.3rem"><?php echo e($f['icon']); ?></div>
                        <div style="font-size:1.35rem;font-weight:900;margin:4px 0"><?php echo e($r); ?>%</div>
                        <div style="font-size:.6rem;opacity:.7;line-height:1.3;margin-bottom:4px"><?php echo e($f['label']); ?></div>
                        <div style="font-size:.62rem;opacity:.5"><?php echo e($v); ?> / <?php echo e($zFt); ?></div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </div>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:16px;margin-bottom:20px">
    <?php $__currentLoopData = $journeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php
            $wkAvg = [];
            for ($w = 1; $w <= 6; $w++) {
                $vals = $viewChurches->map(fn($c) => $c->kpiWeeklies->firstWhere('week', $w)?->$key ?? 0);
                $wkAvg[$w] = $vals->count() ? round($vals->avg()) : 0;
            }
            $last = $wkAvg[6];
        ?>
        <div class="card">
            <div class="card-header" style="padding:12px 16px">
                <span style="font-size:.88rem;font-weight:700"><?php echo e($j['icon']); ?> <?php echo e($j['label']); ?></span>
                <span class="badge <?php echo e($last>=70?'badge-success':($last>=50?'badge-warning':'badge-danger')); ?>"><?php echo e($last); ?>%</span>
            </div>
            <div class="card-body" style="padding:12px 16px">
                <div style="display:flex;align-items:flex-end;gap:4px;height:90px">
                    <?php for($w=1;$w<=6;$w++): ?>
                        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:2px">
                            <span style="font-size:.58rem;font-weight:700;color:var(--primary)"><?php echo e($wkAvg[$w] ?: '—'); ?><?php echo e($wkAvg[$w] ? '%' : ''); ?></span>
                            <div style="width:100%;border-radius:3px 3px 0 0;min-height:3px;height:<?php echo e(round($wkAvg[$w]/100*70)+3); ?>px;background:var(--primary)"></div>
                            <span style="font-size:.55rem;color:var(--muted)">Wk<?php echo e($w); ?></span>
                        </div>
                    <?php endfor; ?>
                </div>
            </div>
        </div>
    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
</div>

<div class="card mb-5">
    <div class="card-header"><span class="card-title">📋 Church-by-Church KPI Breakdown</span></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Church</th><th>FT</th>
                    <?php $__currentLoopData = $day1Fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th title="<?php echo e($f['label']); ?>"><?php echo e($f['icon']); ?></th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php $__currentLoopData = $journeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><th title="<?php echo e($j['label']); ?>"><?php echo e($j['icon']); ?> Wk6</th><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $viewChurches; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $c): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <tr>
                    <td><strong style="font-size:.82rem"><?php echo e($c->name); ?></strong><br><span style="font-size:.7rem;color:var(--muted)"><?php echo e(optional($c->group)->name); ?></span></td>
                    <td style="font-weight:800"><?php echo e($c->first_timers_count); ?></td>
                    <?php $__currentLoopData = $day1Fields; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $f): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $v = $c->first_timers_count ? round(($c->kpiDay1?->$key ?? 0) / $c->first_timers_count * 100) : 0; ?>
                        <td style="text-align:center"><span style="font-size:.8rem;font-weight:700;color:<?php echo e($v>=70?'var(--success)':($v>=50?'var(--warning)':'var(--danger)')); ?>"><?php echo e($v); ?>%</span></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php $__currentLoopData = $journeys; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $key => $j): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <?php $v = $c->kpiWeeklies->firstWhere('week', 6)?->$key ?? 0; ?>
                        <td style="text-align:center"><span style="font-size:.8rem;font-weight:700;color:<?php echo e($v>=70?'var(--success)':($v>=50?'var(--warning)':($v===0?'var(--muted)':'var(--danger)'))); ?>"><?php echo e($v ?: '—'); ?><?php echo e($v ? '%' : ''); ?></span></td>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>
    </div>
</div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/kpi/superadmin.blade.php ENDPATH**/ ?>