<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — Vision Double</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
<?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<div class="sidebar-backdrop" id="sidebar-backdrop" onclick="closeSidebar()"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div style="display:flex;align-items:center;gap:10px">
            <span style="font-size:1.5rem; display:inline-flex; align-items:center; justify-content:center; background:#ffffff; padding:6px; border-radius:50%; box-shadow: 0 2px 4px rgba(0,0,0,0.1);">
    <img src="/images/lz5.png" alt="logo" style="width: 40px; height: 40px; object-fit: contain;">
</span>
            <div><h1>Vision Double</h1><span>Church Growth Platform</span></div>
        </div>
    </div>
    <nav class="sidebar-nav">
        <?php $user = auth()->user(); $active = request()->route()->getName(); ?>

        <div class="nav-section">Overview</div>
        <a class="nav-item <?php echo e(str_starts_with($active, 'dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
            <?php echo App\Support\Icons::render('grid'); ?> Dashboard
        </a>

        <?php if($user->isSuperAdmin()): ?>
            <div class="nav-section">Ministry</div>
            <a class="nav-item <?php echo e(str_starts_with($active,'groups') ? 'active' : ''); ?>" href="<?php echo e(route('groups.index')); ?>"><?php echo App\Support\Icons::render('folder'); ?> Groups</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'churches') ? 'active' : ''); ?>" href="<?php echo e(route('churches.index')); ?>"><?php echo App\Support\Icons::render('home'); ?> Churches</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'first-timers') ? 'active' : ''); ?>" href="<?php echo e(route('first-timers.index')); ?>"><?php echo App\Support\Icons::render('users'); ?> First Timers</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'six-week') ? 'active' : ''); ?>" href="<?php echo e(route('six-week.index')); ?>"><?php echo App\Support\Icons::render('calendar'); ?> Tracking Monitor</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'officers') ? 'active' : ''); ?>" href="<?php echo e(route('officers.index')); ?>"><?php echo App\Support\Icons::render('target'); ?> Follow-Up Officers</a>

            <div class="nav-section">Analytics</div>
            <a class="nav-item <?php echo e(str_starts_with($active,'analytics') ? 'active' : ''); ?>" href="<?php echo e(route('analytics.index')); ?>"><?php echo App\Support\Icons::render('bar-chart'); ?> Growth Analytics</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'retention') ? 'active' : ''); ?>" href="<?php echo e(route('retention.index')); ?>"><?php echo App\Support\Icons::render('trending-up'); ?> Retention Reports</a>

            <div class="nav-section">Tools</div>
            <a class="nav-item <?php echo e(str_starts_with($active,'search') ? 'active' : ''); ?>" href="<?php echo e(route('search.index')); ?>"><?php echo App\Support\Icons::render('insight'); ?> More Insights</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'inbox') ? 'active' : ''); ?>" href="<?php echo e(route('inbox.index')); ?>"><?php echo App\Support\Icons::render('message'); ?> Inbox</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'reports') ? 'active' : ''); ?>" href="<?php echo e(route('reports.index')); ?>"><?php echo App\Support\Icons::render('file'); ?> Reports</a>

            <div class="nav-section">Admin</div>
            <a class="nav-item <?php echo e(str_starts_with($active,'kpi') ? 'active' : ''); ?>" href="<?php echo e(route('kpi.index')); ?>"><?php echo App\Support\Icons::render('target'); ?> KPI Dashboard</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'zones') ? 'active' : ''); ?>" href="<?php echo e(route('zones.index')); ?>"><?php echo App\Support\Icons::render('map'); ?> Groups & Setup</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'settings') ? 'active' : ''); ?>" href="<?php echo e(route('settings.index')); ?>"><?php echo App\Support\Icons::render('settings'); ?> Settings</a>
        <?php elseif($user->isChurch()): ?>
            <div class="nav-section">Ministry</div>
            <a class="nav-item <?php echo e(str_starts_with($active,'first-timers.index') ? 'active' : ''); ?>" href="<?php echo e(route('first-timers.index')); ?>"><?php echo App\Support\Icons::render('users'); ?> First Timers</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'first-timers.create') ? 'active' : ''); ?>" href="<?php echo e(route('first-timers.create')); ?>"><?php echo App\Support\Icons::render('plus'); ?> Register First Timer</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'six-week') ? 'active' : ''); ?>" href="<?php echo e(route('six-week.index')); ?>"><?php echo App\Support\Icons::render('calendar'); ?> Monitor Tracking</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'officers') ? 'active' : ''); ?>" href="<?php echo e(route('officers.index')); ?>"><?php echo App\Support\Icons::render('target'); ?> Follow-Up Officers</a>

            <div class="nav-section">Communication</div>
            <a class="nav-item <?php echo e(str_starts_with($active,'inbox') ? 'active' : ''); ?>" href="<?php echo e(route('inbox.index')); ?>"><?php echo App\Support\Icons::render('message'); ?> Messages</a>

            <div class="nav-section">Admin</div>
            <a class="nav-item <?php echo e(str_starts_with($active,'kpi') ? 'active' : ''); ?>" href="<?php echo e(route('kpi.report')); ?>"><?php echo App\Support\Icons::render('target'); ?> Submit KPI Data</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'reports') ? 'active' : ''); ?>" href="<?php echo e(route('reports.index')); ?>"><?php echo App\Support\Icons::render('file'); ?> My Reports</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'settings') ? 'active' : ''); ?>" href="<?php echo e(route('settings.index')); ?>"><?php echo App\Support\Icons::render('settings'); ?> Settings</a>
        <?php else: ?>
            
            <div class="nav-section">My Assignments</div>
            <a class="nav-item <?php echo e(str_starts_with($active,'follow-up') ? 'active' : ''); ?>" href="<?php echo e(route('follow-up.index')); ?>"><?php echo App\Support\Icons::render('users'); ?> My First Timers</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'six-week') ? 'active' : ''); ?>" href="<?php echo e(route('six-week.index')); ?>"><?php echo App\Support\Icons::render('calendar'); ?> 6-Week Tracking</a>

            <div class="nav-section">Admin</div>
            <a class="nav-item <?php echo e(str_starts_with($active,'reports') ? 'active' : ''); ?>" href="<?php echo e(route('reports.index')); ?>"><?php echo App\Support\Icons::render('file'); ?> My Reports</a>
            <a class="nav-item <?php echo e(str_starts_with($active,'settings') ? 'active' : ''); ?>" href="<?php echo e(route('settings.index')); ?>"><?php echo App\Support\Icons::render('settings'); ?> Settings</a>
        <?php endif; ?>
    </nav>
    <div class="sidebar-footer">
        <div class="avatar"><?php echo e(strtoupper(substr($user->name,0,1))); ?></div>
        <div class="sidebar-footer-info">
            <div class="sidebar-footer-name"><?php echo e($user->name); ?></div>
            <div class="sidebar-footer-role">
                <?php echo e($user->isSuperAdmin() ? 'Super Administrator' : ($user->isOfficer() ? 'Follow-Up Officer' : optional($user->church)->name)); ?>

            </div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" style="background:none;border:none;color:rgba(255,255,255,.4);cursor:pointer" title="Logout">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M9 21H5a2 2 0 01-2-2V5a2 2 0 012-2h4M16 17l5-5-5-5M21 12H9"/></svg>
            </button>
        </form>
    </div>
</aside>

<header class="topbar">
    <div style="display:flex;align-items:center;gap:10px">
        <button id="menu-btn" onclick="toggleSidebar()" aria-label="Toggle menu">
            <svg width="22" height="22" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24"><line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/></svg>
        </button>
        <span class="topbar-title"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></span>
    </div>
    <div class="topbar-right">
        <a class="notif-btn" href="<?php echo e($user->isOfficer() ? route('follow-up.index') : route('inbox.index')); ?>">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
            <span class="notif-dot"></span>
        </a>
        <div style="text-align:right">
            <div style="font-size:.82rem;font-weight:700"><?php echo e($user->name); ?></div>
            <div style="font-size:.7rem;color:var(--muted)"><?php echo e($user->isSuperAdmin() ? 'Super Admin' : ($user->isOfficer() ? 'Follow-Up Officer' : optional($user->church)->name)); ?></div>
        </div>
        <div class="avatar"><?php echo e(strtoupper(substr($user->name,0,1))); ?></div>
    </div>
</header>

<main class="main">
    <div class="page">
        <?php echo $__env->yieldContent('content'); ?>
    </div>
</main>

<div class="toast-wrap" id="toast-wrap"></div>

<script>
function toggleSidebar() {
    document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebar-backdrop').classList.toggle('visible');
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebar-backdrop').classList.remove('visible');
}

function togglePasswordVisibility(fieldId, btn) {
    const input = document.getElementById(fieldId);
    if (!input) return;
    const revealed = input.type === 'text';
    input.type = revealed ? 'password' : 'text';
    btn.classList.toggle('revealed', !revealed);
    btn.setAttribute('aria-label', revealed ? 'Show password' : 'Hide password');
}

function showToast(msg, type) {
    type = type || 'info';
    const wrap = document.getElementById('toast-wrap');
    const toast = document.createElement('div');
    toast.className = 'toast';
    toast.style.borderLeftColor = type === 'success' ? '#16a34a' : type === 'danger' ? '#dc2626' : '#1a3a6b';
    toast.innerHTML = '<span>' + (type === 'success' ? '✅' : type === 'danger' ? '❌' : 'ℹ️') + '</span>' +
        '<span>' + msg + '</span>' +
        '<button class="toast-close" onclick="this.parentElement.remove()">✕</button>';
    wrap.appendChild(toast);
    setTimeout(() => toast.remove(), 4500);
}

<?php if(session('success')): ?>
    document.addEventListener('DOMContentLoaded', () => showToast(<?php echo json_encode(session('success'), 15, 512) ?>, 'success'));
<?php endif; ?>
<?php if(session('error')): ?>
    document.addEventListener('DOMContentLoaded', () => showToast(<?php echo json_encode(session('error'), 15, 512) ?>, 'danger'));
<?php endif; ?>
<?php if($errors->any()): ?>
    document.addEventListener('DOMContentLoaded', () => showToast(<?php echo json_encode($errors->first(), 15, 512) ?>, 'danger'));
<?php endif; ?>

function switchTab(panelId, btn) {
    const container = btn.closest('.card-body, .modal-body') || btn.parentElement.parentElement;
    container.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
    container.querySelectorAll('.tab-panel').forEach(p => p.classList.remove('active'));
    btn.classList.add('active');
    const panel = document.getElementById(panelId);
    if (panel) panel.classList.add('active');
}

function openModal(id) { document.getElementById(id)?.classList.add('open'); }
function closeModal(id) { document.getElementById(id)?.classList.remove('open'); }
</script>
<?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\kings\vision-double\vision-double\resources\views/layouts/app.blade.php ENDPATH**/ ?>