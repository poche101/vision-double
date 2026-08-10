@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')

<div class="mb-6">
    <div class="flex-between mb-4">
        <div>
            <h2 style="font-size:1.3rem;font-weight:800;color:var(--primary)">{{ $church->name }}</h2>
            <p class="text-muted text-sm">{{ optional($church->group)->name }}</p>
        </div>
        <a class="btn btn-primary btn-sm" href="{{ route('first-timers.create') }}">@svgicon('plus') Register First Timer</a>
    </div>

    <div class="stats-grid">
        <div class="stat-card blue"><div class="stat-label">Total First Timers</div><div class="stat-value">{{ $church->first_timers_count }}</div></div>
        <div class="stat-card green"><div class="stat-label">Retained</div><div class="stat-value">{{ $church->retained_count }}</div></div>
        <div class="stat-card gold">
            <div class="stat-label">Retention Rate</div>
            <div class="stat-value">{{ $church->completion_rate }}%</div>
            <div class="stat-sub {{ $church->completion_rate >= 70 ? 'stat-trend up' : 'stat-trend down' }}">{{ $church->completion_rate >= 70 ? '✓ On Target' : '⚠ Below Target' }}</div>
        </div>
        <div class="stat-card purple"><div class="stat-label">Current Week</div><div class="stat-value">Week {{ $church->current_week }}</div></div>
        <div class="stat-card teal"><div class="stat-label">Foundation Enrolled</div><div class="stat-value">{{ round($church->first_timers_count * .78) }}</div></div>
        <div class="stat-card red"><div class="stat-label">Need Follow-Up</div><div class="stat-value">{{ $needFollowUp }}</div><div class="stat-sub">Missed last service</div></div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header">
        <span class="card-title">📅 6-Week Journey Overview</span>
        <a class="btn btn-sm btn-outline" href="{{ route('six-week.index') }}">Monitor Tracking</a>
    </div>
    <div class="card-body">
        <div class="week-steps">
            @for($w = 1; $w <= 6; $w++)
                <div class="week-step">
                    <div class="step-circle {{ $w < $church->current_week ? 'done' : ($w == $church->current_week ? 'active' : 'pending') }}">{{ $w < $church->current_week ? '✓' : $w }}</div>
                    <div class="step-label {{ $w < $church->current_week ? 'done' : ($w == $church->current_week ? 'active' : '') }}">Week {{ $w }}</div>
                </div>
            @endfor
        </div>
        <p class="text-sm text-muted">Currently on Week {{ $church->current_week }}. {{ 6 - $church->current_week }} weeks remaining.</p>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <span class="card-title">👥 My First Timers</span>
        <a class="btn btn-sm btn-outline" href="{{ route('first-timers.index') }}">View All</a>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Phone</th><th>Week</th><th>Score</th><th>Cell</th><th>Status</th></tr></thead>
            <tbody>
                @forelse($myFirstTimers as $f)
                <tr>
                    <td><strong>{{ $f->name }}</strong></td>
                    <td>{{ $f->phone }}</td>
                    <td>Week {{ $f->week }}</td>
                    <td><div class="retention-score {{ $f->score >= 70 ? 'high' : ($f->score >= 50 ? 'mid' : 'low') }}" style="width:36px;height:36px;font-size:.8rem">{{ $f->score }}</div></td>
                    <td>{{ $f->cell ?: '' }}@unless($f->cell)<span class="badge badge-warning">Unassigned</span>@endunless</td>
                    <td><span class="badge {{ $f->week >= 6 ? 'badge-success' : ($f->score < 50 ? 'badge-danger' : 'badge-warning') }}">{{ $f->statusBadge() }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-muted text-center">No first timers registered yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
