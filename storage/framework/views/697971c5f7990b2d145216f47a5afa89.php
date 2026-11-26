<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
<meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
<title><?php echo $__env->yieldContent('title', 'Dashboard'); ?> — Vision Double</title>
<script>
    // Runs before paint so a collapsed sidebar doesn't flash open on page load
    try {
        if (localStorage.getItem('sidebar-collapsed') === '1') {
            document.documentElement.classList.add('sidebar-collapsed');
        }
    } catch (e) {}
</script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?php echo e(asset('css/app.css')); ?>">
<style>
    :root { --sb-width: 264px; --sb-width-collapsed: 76px; --tb-height: 64px; --sb-current: var(--sb-width); }
    html.sidebar-collapsed { --sb-current: var(--sb-width-collapsed); }

    /* Layout */
    body .sidebar {
        position: fixed; top: 0; bottom: 0; left: 0; z-index: 60;
        width: var(--sb-current);
        display: flex; flex-direction: column; overflow: hidden;
        transition: width .22s ease, transform .22s ease;
    }
    body .topbar {
        position: fixed; top: 0; right: 0; left: var(--sb-current); z-index: 40;
        height: var(--tb-height); width: auto; margin: 0; box-sizing: border-box;
        display: flex; align-items: center; justify-content: space-between;
        transition: left .22s ease;
    }
    body .main {
        margin: 0 0 0 var(--sb-current); padding: var(--tb-height) 0 0; width: auto;
        transition: margin-left .22s ease;
    }

    /* Sidebar header */
    body .sidebar-logo { display: flex; align-items: center; justify-content: space-between; gap: 8px; flex-shrink: 0; }
    .brand { display: flex; align-items: center; gap: 10px; min-width: 0; }
    .brand-mark {
        display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        width: 44px; height: 44px; background: #fff; border-radius: 50%;
        box-shadow: 0 2px 4px rgba(0,0,0,.1);
    }
    .brand-mark img { width: 34px; height: 34px; object-fit: contain; }
    .brand-text { min-width: 0; }
    .collapse-btn {
        display: inline-flex; align-items: center; justify-content: center; flex-shrink: 0;
        width: 30px; height: 30px; padding: 0; cursor: pointer;
        background: rgba(255,255,255,.08); color: rgba(255,255,255,.75);
        border: 1px solid rgba(255,255,255,.12); border-radius: 8px;
    }
    .collapse-btn:hover { background: rgba(255,255,255,.16); color: #fff; }
    .collapse-btn svg { width: 16px; height: 16px; }
    .collapse-btn .icon-expand { display: none; }

    /* Navigation */
    body .sidebar-nav { flex: 1; min-height: 0; overflow-y: auto; overflow-x: hidden; scrollbar-width: thin; scrollbar-color: rgba(255,255,255,.15) transparent; }
    body .sidebar-nav .nav-item { display: flex; align-items: center; gap: 12px; white-space: nowrap; }
    body .sidebar-nav .nav-item svg { width: 18px; height: 18px; flex-shrink: 0; stroke-width: 1.75; }
    .nav-item i[data-lucide] { width: 18px; height: 18px; flex-shrink: 0; }
    .nav-label { overflow: hidden; text-overflow: ellipsis; }
    body .nav-section { white-space: nowrap; }

    body .sidebar-footer { flex-shrink: 0; display: flex; align-items: center; gap: 10px; }
    body .sidebar-footer-info { flex: 1; min-width: 0; }
    .logout-btn { display: inline-flex; padding: 6px; background: none; border: 0; color: rgba(255,255,255,.5); cursor: pointer; }
    .logout-btn:hover { color: #fff; }
    .logout-btn svg { width: 17px; height: 17px; }

    .notif-btn svg { width: 20px; height: 20px; }
    #menu-btn { display: none; background: none; border: 0; padding: 4px; cursor: pointer; color: inherit; }
    #menu-btn svg { width: 22px; height: 22px; }

    /* Tooltip shown in collapsed mode */
    .nav-tooltip {
        position: fixed; z-index: 70; transform: translateY(-50%);
        background: #111827; color: #fff; font-size: .75rem; font-weight: 600;
        padding: 6px 10px; border-radius: 6px; white-space: nowrap; pointer-events: none;
        box-shadow: 0 6px 16px rgba(0,0,0,.2); opacity: 0; visibility: hidden;
    }
    .nav-tooltip.visible { opacity: 1; visibility: visible; }

    /* Desktop collapsed state */
    @media (min-width: 1025px) {
        body .sidebar-backdrop { display: none; }
        body .sidebar { transform: none; }

        html.sidebar-collapsed body .sidebar-logo { flex-direction: column; justify-content: center; padding-left: 8px; padding-right: 8px; }
        html.sidebar-collapsed .brand-text,
        html.sidebar-collapsed .nav-label,
        html.sidebar-collapsed .sidebar-footer-info { display: none; }

        html.sidebar-collapsed body .nav-section {
            height: 1px; padding: 0; margin: 10px 18px; font-size: 0;
            background: rgba(255,255,255,.12); overflow: hidden;
        }
        html.sidebar-collapsed body .sidebar-nav .nav-item { justify-content: center; gap: 0; margin-left: 10px; margin-right: 10px; padding-left: 0; padding-right: 0; }
        html.sidebar-collapsed body .sidebar-footer { flex-direction: column; padding-left: 8px; padding-right: 8px; }

        html.sidebar-collapsed .collapse-btn .icon-collapse { display: none; }
        html.sidebar-collapsed .collapse-btn .icon-expand { display: inline-flex; }
    }

    /* Tablet and mobile: off-canvas drawer, always full width */
    @media (max-width: 1024px) {
        /* !important so older mobile rules in app.css can't shorten or shift the drawer */
        html body #sidebar {
            position: fixed !important;
            top: 0 !important; left: 0 !important; right: auto !important; bottom: auto !important;
            width: var(--sb-width) !important; max-width: 85vw !important;
            height: 100vh !important; height: 100dvh !important; /* dvh allows for mobile browser bars */
            min-height: 0 !important; max-height: none !important;
            margin: 0 !important; box-sizing: border-box;
            display: flex !important; flex-direction: column !important; flex-wrap: nowrap !important;
            overflow: hidden !important;
            transform: translateX(-100%) !important;
        }
        html body #sidebar.open { transform: translateX(0) !important; }
        html body #sidebar > .sidebar-logo,
        html body #sidebar > .sidebar-footer { flex: 0 0 auto !important; }
        html body #sidebar > .sidebar-nav {
            flex: 1 1 0 !important;
            height: auto !important; min-height: 0 !important; max-height: none !important;
            overflow-y: auto !important;
            overscroll-behavior: contain; -webkit-overflow-scrolling: touch;
        }
        html body #sidebar > .sidebar-footer { padding-bottom: calc(14px + env(safe-area-inset-bottom)); }
        body.drawer-open { overflow: hidden; }
        body .topbar { left: 0; }
        body .main { margin-left: 0; }
        body .sidebar-backdrop { display: none; position: fixed; inset: 0; z-index: 55; background: rgba(15,23,42,.5); }
        body .sidebar-backdrop.visible { display: block; }
        .collapse-btn { display: none; }
        #menu-btn { display: inline-flex; }
    }

    @media (prefers-reduced-motion: reduce) {
        body .sidebar, body .topbar, body .main { transition: none; }
    }
</style>
<?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body>

<?php
    $user = auth()->user();
    $active = request()->route()?->getName() ?? '';
    $is = fn (string $prefix) => str_starts_with($active, $prefix);

    $roleLabel = $user->isSuperAdmin()
        ? 'Super Administrator'
        : ($user->isOfficer() ? 'Follow-Up Officer' : optional($user->church)->name);

    // Each item: [label, route name, Lucide icon, is active]
    if ($user->isSuperAdmin()) {
        $menu = [
            'Overview' => [
                ['Dashboard', 'dashboard', 'layout-dashboard', $is('dashboard')],
            ],
            'Ministry' => [
                ['Groups', 'groups.index', 'network', $is('groups')],
                ['Churches', 'churches.index', 'church', $is('churches')],
                ['First Timers', 'first-timers.index', 'user-plus', $is('first-timers')],
                ['Tracking Monitor', 'six-week.index', 'calendar-check', $is('six-week')],
                ['Follow-Up Officers', 'officers.index', 'user-check', $is('officers')],
            ],
            'Analytics' => [
                ['Growth Analytics', 'analytics.index', 'chart-column', $is('analytics')],
                ['Retention Reports', 'retention.index', 'trending-up', $is('retention')],
            ],
            'Tools' => [
                ['More Insights', 'search.index', 'lightbulb', $is('search')],
                ['Inbox', 'inbox.index', 'inbox', $is('inbox')],
                ['Reports', 'reports.index', 'file-text', $is('reports')],
            ],
            'Admin' => [
                ['KPI Dashboard', 'kpi.index', 'gauge', $is('kpi')],
                ['Groups & Setup', 'zones.index', 'map-pinned', $is('zones')],
                ['Settings', 'settings.index', 'settings', $is('settings')],
            ],
        ];
    } elseif ($user->isChurch()) {
        $menu = [
            'Overview' => [
                ['Dashboard', 'dashboard', 'layout-dashboard', $is('dashboard')],
            ],
            'Ministry' => [
                ['First Timers', 'first-timers.index', 'users', $is('first-timers') && $active !== 'first-timers.create'],
                ['Register First Timer', 'first-timers.create', 'user-plus', $active === 'first-timers.create'],
                ['Monitor Tracking', 'six-week.index', 'calendar-check', $is('six-week')],
                ['Follow-Up Officers', 'officers.index', 'user-check', $is('officers')],
            ],
            'Communication' => [
                ['Messages', 'inbox.index', 'messages-square', $is('inbox')],
            ],
            'Admin' => [
                ['Submit KPI Data', 'kpi.report', 'clipboard-pen', $is('kpi')],
                ['My Reports', 'reports.index', 'file-text', $is('reports')],
                ['Settings', 'settings.index', 'settings', $is('settings')],
            ],
        ];
    } else {
        // Follow-Up Officer
        $menu = [
            'Overview' => [
                ['Dashboard', 'dashboard', 'layout-dashboard', $is('dashboard')],
            ],
            'My Assignments' => [
                ['My First Timers', 'follow-up.index', 'users', $is('follow-up')],
                ['6-Week Tracking', 'six-week.index', 'calendar-range', $is('six-week')],
            ],
            'Admin' => [
                ['My Reports', 'reports.index', 'file-text', $is('reports')],
                ['Settings', 'settings.index', 'settings', $is('settings')],
            ],
        ];
    }
?>

<div class="sidebar-backdrop" id="sidebar-backdrop" onclick="closeSidebar()"></div>

<aside class="sidebar" id="sidebar">
    <div class="sidebar-logo">
        <div class="brand">
            <span class="brand-mark">
                <img src="<?php echo e(asset('images/lz5.png')); ?>" alt="logo">
            </span>
            <div class="brand-text"><h1>Discipleship Management System</h1><span>Church Growth Platform</span></div>
        </div>
        <button type="button" class="collapse-btn" id="collapse-btn" onclick="toggleCollapse()"
                aria-controls="sidebar" aria-expanded="true" aria-label="Collapse sidebar" title="Collapse sidebar (Ctrl+B)">
            <span class="icon-collapse"><i data-lucide="panel-left-close"></i></span>
            <span class="icon-expand"><i data-lucide="panel-left-open"></i></span>
        </button>
    </div>

    <nav class="sidebar-nav">
        <?php $__currentLoopData = $menu; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $section => $items): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="nav-section"><?php echo e($section); ?></div>
            <?php $__currentLoopData = $items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as [$label, $routeName, $icon, $isActive]): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a class="nav-item <?php echo e($isActive ? 'active' : ''); ?>" href="<?php echo e(route($routeName)); ?>"
                   data-tooltip="<?php echo e($label); ?>" aria-label="<?php echo e($label); ?>"
                   <?php if($isActive): ?> aria-current="page" <?php endif; ?>>
                    <i data-lucide="<?php echo e($icon); ?>"></i>
                    <span class="nav-label"><?php echo e($label); ?></span>
                </a>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </nav>

    <div class="sidebar-footer">
        <div class="avatar"><?php echo e(strtoupper(substr($user->name,0,1))); ?></div>
        <div class="sidebar-footer-info">
            <div class="sidebar-footer-name"><?php echo e($user->name); ?></div>
            <div class="sidebar-footer-role"><?php echo e($roleLabel); ?></div>
        </div>
        <form method="POST" action="<?php echo e(route('logout')); ?>">
            <?php echo csrf_field(); ?>
            <button type="submit" class="logout-btn" title="Logout" aria-label="Logout">
                <i data-lucide="log-out"></i>
            </button>
        </form>
    </div>
</aside>

<div class="nav-tooltip" id="nav-tooltip" aria-hidden="true"></div>

<header class="topbar">
    <div style="display:flex;align-items:center;gap:10px">
        <button type="button" id="menu-btn" onclick="toggleSidebar()" aria-label="Toggle menu">
            <i data-lucide="menu"></i>
        </button>
        <span class="topbar-title"><?php echo $__env->yieldContent('title', 'Dashboard'); ?></span>
    </div>
    <div class="topbar-right">
        <a class="notif-btn" href="<?php echo e($user->isOfficer() ? route('follow-up.index') : route('inbox.index')); ?>" aria-label="Notifications">
            <i data-lucide="bell"></i>
            <span class="notif-dot"></span>
        </a>
        <div style="text-align:right">
            <div style="font-size:.82rem;font-weight:700"><?php echo e($user->name); ?></div>
            <div style="font-size:.7rem;color:var(--muted)"><?php echo e($user->isSuperAdmin() ? 'Super Admin' : $roleLabel); ?></div>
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

<script src="https://unpkg.com/lucide@0.462.0/dist/umd/lucide.min.js"></script>
<script>
if (window.lucide) lucide.createIcons();

function toggleSidebar() {
    const open = document.getElementById('sidebar').classList.toggle('open');
    document.getElementById('sidebar-backdrop').classList.toggle('visible', open);
    document.body.classList.toggle('drawer-open', open); // stop the page scrolling behind the menu
}
function closeSidebar() {
    document.getElementById('sidebar').classList.remove('open');
    document.getElementById('sidebar-backdrop').classList.remove('visible');
    document.body.classList.remove('drawer-open');
}
// Reset the drawer if the window grows to desktop size while it's open
window.matchMedia('(min-width: 1025px)').addEventListener('change', e => { if (e.matches) closeSidebar(); });

function syncCollapseButton() {
    const collapsed = document.documentElement.classList.contains('sidebar-collapsed');
    const btn = document.getElementById('collapse-btn');
    const label = collapsed ? 'Expand sidebar' : 'Collapse sidebar';
    btn.setAttribute('aria-expanded', String(!collapsed));
    btn.setAttribute('aria-label', label);
    btn.title = label + ' (Ctrl+B)';
}

function toggleCollapse() {
    const collapsed = document.documentElement.classList.toggle('sidebar-collapsed');
    try { localStorage.setItem('sidebar-collapsed', collapsed ? '1' : '0'); } catch (e) {}
    syncCollapseButton();
    hideNavTooltip();
    // Let charts and tables resize after the animation
    setTimeout(() => window.dispatchEvent(new Event('resize')), 250);
}

function showNavTooltip(item) {
    const isDesktop = window.matchMedia('(min-width: 1025px)').matches;
    if (!isDesktop || !document.documentElement.classList.contains('sidebar-collapsed')) return;
    const tip = document.getElementById('nav-tooltip');
    const rect = item.getBoundingClientRect();
    tip.textContent = item.dataset.tooltip;
    tip.style.top = (rect.top + rect.height / 2) + 'px';
    tip.style.left = (document.getElementById('sidebar').getBoundingClientRect().right + 8) + 'px';
    tip.classList.add('visible');
}
function hideNavTooltip() {
    document.getElementById('nav-tooltip').classList.remove('visible');
}

document.querySelectorAll('.nav-item[data-tooltip]').forEach(item => {
    item.addEventListener('mouseenter', () => showNavTooltip(item));
    item.addEventListener('focus', () => showNavTooltip(item));
    item.addEventListener('mouseleave', hideNavTooltip);
    item.addEventListener('blur', hideNavTooltip);
});
document.querySelector('.sidebar-nav').addEventListener('scroll', hideNavTooltip);

document.addEventListener('keydown', e => {
    if (e.key === 'Escape') closeSidebar();
    const typing = e.target.closest && e.target.closest('input, textarea, select, [contenteditable="true"]');
    if (!typing && (e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'b') {
        e.preventDefault();
        if (window.matchMedia('(min-width: 1025px)').matches) toggleCollapse();
        else toggleSidebar();
    }
});

syncCollapseButton();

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
        '<span class="toast-msg"></span>' +
        '<button class="toast-close" onclick="this.parentElement.remove()">✕</button>';
    toast.querySelector('.toast-msg').textContent = msg; // plain text, so messages can't inject HTML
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
</html><?php /**PATH C:\Users\kings\vision-double\resources\views/layouts/app.blade.php ENDPATH**/ ?>