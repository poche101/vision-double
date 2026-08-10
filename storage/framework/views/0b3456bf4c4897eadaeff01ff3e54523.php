<?php $__env->startSection('title', 'Register First Timer'); ?>
<?php $__env->startSection('content'); ?>

<div style="max-width:750px">
    <div class="card">
        <div class="card-header"><span class="card-title">📝 Register New First Timer</span></div>
        <div class="card-body">
            <form method="POST" action="<?php echo e(route('first-timers.store')); ?>">
                <?php echo csrf_field(); ?>
                <div class="tabs">
                    <button type="button" class="tab-btn active" onclick="switchTab('tab-personal', this)">Personal Info</button>
                    <button type="button" class="tab-btn" onclick="switchTab('tab-spiritual', this)">Spiritual Status</button>
                    <button type="button" class="tab-btn" onclick="switchTab('tab-assignment', this)">Assignment</button>
                    <button type="button" class="tab-btn" onclick="switchTab('tab-visit', this)">Visitation</button>
                </div>

                <div class="tab-panel active" id="tab-personal">
                    <div class="grid-2">
                        <div class="form-group"><label class="form-label">Full Name *</label><input class="form-control" name="name" placeholder="Full name" required></div>
                        <div class="form-group"><label class="form-label">Phone Number *</label><input class="form-control" name="phone" placeholder="08XXXXXXXXX" required></div>
                        <div class="form-group"><label class="form-label">Address</label><input class="form-control" name="address" placeholder="Home address"></div>
                        <div class="form-group"><label class="form-label">Service Day</label>
                            <select class="form-control form-select" name="service_day">
                                <option value="Sunday">Sunday</option>
                                <option value="Wednesday">Wednesday</option>
                            </select>
                        </div>
                        <div class="form-group"><label class="form-label">Service Date</label><input class="form-control" type="date" name="service_date"></div>
                    </div>
                </div>

                <div class="tab-panel" id="tab-spiritual">
                    <div class="form-group">
                        <label class="form-label">Spiritual Milestones</label>
                        <div style="background:#f8fafc;padding:16px;border-radius:10px">
                            <div class="form-check"><input type="checkbox" id="bornAgain" name="born_again" value="1"><label for="bornAgain">Born Again</label></div>
                            <div class="form-check"><input type="checkbox" id="holyGhost" name="holy_ghost" value="1"><label for="holyGhost">Filled with Holy Ghost</label></div>
                            <div class="form-check"><input type="checkbox" id="baptized" name="baptized" value="1"><label for="baptized">Baptized by Immersion</label></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Foundation School</label>
                        <div style="background:#f8fafc;padding:16px;border-radius:10px">
                            <div class="form-check"><input type="checkbox" id="fsEnrolled" name="foundation_enrolled" value="1"><label for="fsEnrolled">Enrolled Today</label></div>
                        </div>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Prayer Request</label>
                        <div class="form-check"><input type="checkbox" id="prayerPrayed" name="prayer_prayed" value="1"><label for="prayerPrayed">Prayed For</label></div>
                        <textarea class="form-control" name="prayer_request" rows="3" placeholder="Prayer request notes..."></textarea>
                    </div>
                </div>

                <div class="tab-panel" id="tab-assignment">
                    <div class="form-group">
                        <label class="form-label">Assigned Cell</label>
                        <input class="form-control" name="cell" placeholder="Enter assigned cell name or number">
                    </div>
                    <div class="form-group"><label class="form-label">Follow-Up Officer</label>
                        <select class="form-control form-select" name="follow_up_officer_id">
                            <option value="">-- Assign Officer --</option>
                            <?php $__currentLoopData = $officers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $o): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($o->id); ?>"><?php echo e($o->name); ?></option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                        <?php if($officers->isEmpty()): ?>
                            <p class="text-sm text-muted mt-4">No officers yet — add one from the <a href="<?php echo e(route('officers.index')); ?>">Follow-Up Officers</a> page.</p>
                        <?php endif; ?>
                    </div>
                </div>

                <div class="tab-panel" id="tab-visit">
                    <div class="form-group">
                        <label class="form-label">24-Hour Contact</label>
                        <div class="form-check"><input type="checkbox" id="visit24" name="visit_done" value="1"><label for="visit24">24-Hour Contact Completed</label></div>
                    </div>
                    <div class="form-group"><label class="form-label">Date of Contact</label><input class="form-control" type="date" name="visit_date"></div>
                    <div class="form-group"><label class="form-label">Visitation Notes</label><textarea class="form-control" name="visit_notes" rows="4" placeholder="Notes from visitation..."></textarea></div>
                </div>

                <div class="flex gap-2 mt-4">
                    <button type="submit" class="btn btn-primary"><?php echo App\Support\Icons::render('save'); ?> Register & Start Journey</button>
                    <a class="btn btn-outline" href="<?php echo e(route('first-timers.index')); ?>">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/first-timers/register.blade.php ENDPATH**/ ?>