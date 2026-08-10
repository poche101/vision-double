<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'Dashboard') — Vision Double</title>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
@stack('styles')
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
        @php $user = auth()->user(); $active = request()->route()->getName(); @endphp

        <div class="nav-section">Overview</div>
        <a class="nav-item {{ str_starts_with($active, 'dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
            @svgicon('grid') Dashboard
        </a>

        @if($user->isSuperAdmin())
            <div class="nav-section">Ministry</div>
            <a class="nav-item {{ str_starts_with($active,'groups') ? 'active' : '' }}" href="{{ route('groups.index') }}">@svgicon('folder') Groups</a>
            <a class="nav-item {{ str_starts_with($active,'churches') ? 'active' : '' }}" href="{{ route('churches.index') }}">@svgicon('home') Churches</a>
            <a class="nav-item {{ str_starts_with($active,'first-timers') ? 'active' : '' }}" href="{{ route('first-timers.index') }}">@svgicon('users') First Timers</a>
            <a class="nav-item {{ str_starts_with($active,'six-week') ? 'active' : '' }}" href="{{ route('six-week.index') }}">@svgicon('calendar') Tracking Monitor</a>
            <a class="nav-item {{ str_starts_with($active,'officers') ? 'active' : '' }}" href="{{ route('officers.index') }}">@svgicon('target') Follow-Up Officers</a>

            <div class="nav-section">Analytics</div>
            <a class="nav-item {{ str_starts_with($active,'analytics') ? 'active' : '' }}" href="{{ route('analytics.index') }}">@svgicon('bar-chart') Growth Analytics</a>
            <a class="nav-item {{ str_starts_with($active,'retention') ? 'active' : '' }}" href="{{ route('retention.index') }}">@svgicon('trending-up') Retention Reports</a>

            <div class="nav-section">Tools</div>
            <a class="nav-item {{ str_starts_with($active,'search') ? 'active' : '' }}" href="{{ route('search.index') }}">@svgicon('insight') More Insights</a>
            <a class="nav-item {{ str_starts_with($active,'inbox') ? 'active' : '' }}" href="{{ route('inbox.index') }}">@svgicon('message') Inbox</a>
            <a class="nav-item {{ str_starts_with($active,'reports') ? 'active' : '' }}" href="{{ route('reports.index') }}">@svgicon('file') Reports</a>

            <div class="nav-section">Admin</div>
            <a class="nav-item {{ str_starts_with($active,'kpi') ? 'active' : '' }}" href="{{ route('kpi.index') }}">@svgicon('target') KPI Dashboard</a>
            <a class="nav-item {{ str_starts_with($active,'zones') ? 'active' : '' }}" href="{{ route('zones.index') }}">@svgicon('map') Groups & Setup</a>
            <a class="nav-item {{ str_starts_with($active,'settings') ? 'active' : '' }}" href="{{ route('settings.index') }}">@svgicon('settings') Settings</a>
        @elseif($user->isChurch())
            <div class="nav-section">Ministry</div>
            <a class="nav-item {{ str_starts_with($active,'first-timers.index') ? 'active' : '' }}" href="{{ route('first-timers.index') }}">@svgicon('users') First Timers</a>
            <a class="nav-item {{ str_starts_with($active,'first-timers.create') ? 'active' : '' }}" href="{{ route('first-timers.create') }}">@svgicon('plus') Register First Timer</a>
            <a class="nav-item {{ str_starts_with($active,'six-week') ? 'active' : '' }}" href="{{ route('six-week.index') }}">@svgicon('calendar') Monitor Tracking</a>
            <a class="nav-item {{ str_starts_with($active,'officers') ? 'active' : '' }}" href="{{ route('officers.index') }}">@svgicon('target') Follow-Up Officers</a>

            <div class="nav-section">Communication</div>
            <a class="nav-item {{ str_starts_with($active,'inbox') ? 'active' : '' }}" href="{{ route('inbox.index') }}">@svgicon('message') Messages</a>

            <div class="nav-section">Admin</div>
            <a class="nav-item {{ str_starts_with($active,'kpi') ? 'active' : '' }}" href="{{ route('kpi.report') }}">@svgicon('target') Submit KPI Data</a>
            <a class="nav-item {{ str_starts_with($active,'reports') ? 'active' : '' }}" href="{{ route('reports.index') }}">@svgicon('file') My Reports</a>
            <a class="nav-item {{ str_starts_with($active,'settings') ? 'active' : '' }}" href="{{ route('settings.index') }}">@svgicon('settings') Settings</a>
        @else
            {{-- Follow-Up Officer --}}
            <div class="nav-section">My Assignments</div>
            <a class="nav-item {{ str_starts_with($active,'follow-up') ? 'active' : '' }}" href="{{ route('follow-up.index') }}">@svgicon('users') My First Timers</a>
            <a class="nav-item {{ str_starts_with($active,'six-week') ? 'active' : '' }}" href="{{ route('six-week.index') }}">@svgicon('calendar') 6-Week Tracking</a>

            <div class="nav-section">Admin</div>
            <a class="nav-item {{ str_starts_with($active,'reports') ? 'active' : '' }}" href="{{ route('reports.index') }}">@svgicon('file') My Reports</a>
            <a class="nav-item {{ str_starts_with($active,'settings') ? 'active' : '' }}" href="{{ route('settings.index') }}">@svgicon('settings') Settings</a>
        @endif
    </nav>
    <div class="sidebar-footer">
        <div class="avatar">{{ strtoupper(substr($user->name,0,1)) }}</div>
        <div class="sidebar-footer-info">
            <div class="sidebar-footer-name">{{ $user->name }}</div>
            <div class="sidebar-footer-role">
                {{ $user->isSuperAdmin() ? 'Super Administrator' : ($user->isOfficer() ? 'Follow-Up Officer' : optional($user->church)->name) }}
            </div>
        </div>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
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
        <span class="topbar-title">@yield('title', 'Dashboard')</span>
    </div>
    <div class="topbar-right">
        <a class="notif-btn" href="{{ $user->isOfficer() ? route('follow-up.index') : route('inbox.index') }}">
            <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path d="M18 8A6 6 0 006 8c0 7-3 9-3 9h18s-3-2-3-9"/><path d="M13.73 21a2 2 0 01-3.46 0"/></svg>
            <span class="notif-dot"></span>
        </a>
        <div style="text-align:right">
            <div style="font-size:.82rem;font-weight:700">{{ $user->name }}</div>
            <div style="font-size:.7rem;color:var(--muted)">{{ $user->isSuperAdmin() ? 'Super Admin' : ($user->isOfficer() ? 'Follow-Up Officer' : optional($user->church)->name) }}</div>
        </div>
        <div class="avatar">{{ strtoupper(substr($user->name,0,1)) }}</div>
    </div>
</header>

<main class="main">
    <div class="page">
        @yield('content')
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

@if(session('success'))
    document.addEventListener('DOMContentLoaded', () => showToast(@json(session('success')), 'success'));
@endif
@if(session('error'))
    document.addEventListener('DOMContentLoaded', () => showToast(@json(session('error')), 'danger'));
@endif
@if($errors->any())
    document.addEventListener('DOMContentLoaded', () => showToast(@json($errors->first()), 'danger'));
@endif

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
@stack('scripts')
</body>
</html>
