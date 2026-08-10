@extends('layouts.app')
@section('title', 'My First Timers')
@section('content')

<div class="mb-6">
    <div class="flex-between mb-4">
        <div>
            <h2 style="font-size:1.3rem;font-weight:800;color:var(--primary)">Welcome back, {{ $officer->name }}</h2>
            <p class="text-muted text-sm">{{ optional($officer->church)->name }} · Follow-Up Officer</p>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card blue"><div class="stat-label">Assigned First Timers</div><div class="stat-value">{{ $stats['total'] }}</div></div>
        <div class="stat-card red"><div class="stat-label">Pending Contact</div><div class="stat-value">{{ $stats['pending'] }}</div><div class="stat-sub">Needs a visit or call</div></div>
        <div class="stat-card gold"><div class="stat-label">At Risk (Score &lt; 50)</div><div class="stat-value">{{ $stats['atRisk'] }}</div></div>
        <div class="stat-card green"><div class="stat-label">Completed Journey</div><div class="stat-value">{{ $stats['completed'] }}</div><div class="stat-sub">Reached Week 6</div></div>
    </div>
</div>

<div class="card mb-5">
    <div class="card-header"><span class="card-title">👥 My Assigned First Timers</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Phone</th><th>Week</th><th>Score</th><th>24h Contact</th><th>Cell</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($firstTimers as $f)
                <tr>
                    <td><strong>{{ $f->name }}</strong></td>
                    <td>{{ $f->phone }}</td>
                    <td>
                        <div class="week-progress">
                            @for($w=1;$w<=6;$w++)
                                <div class="week-dot {{ $w < $f->week ? 'done' : ($w == $f->week ? 'current' : 'pending') }}">{{ $w }}</div>
                            @endfor
                        </div>
                    </td>
                    <td><div class="retention-score {{ $f->score >= 70 ? 'high' : ($f->score >= 50 ? 'mid' : 'low') }}" style="width:34px;height:34px;font-size:.75rem">{{ $f->score }}</div></td>
                    <td>{!! $f->visit_done ? '<span class="badge badge-success">Done</span>' : '<span class="badge badge-danger">Pending</span>' !!}</td>
                    <td>{{ $f->cell ?: '—' }}</td>
                    <td><a class="btn btn-sm btn-primary" href="{{ route('follow-up.show', $f) }}">@svgicon('phone') Log Visit</a></td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted">No first timers assigned to you yet. Your church admin can assign first timers to you from the Register or Follow-Up Officers page.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">🕓 Recent Visit Logs</span></div>
    <div class="card-body" style="padding:0">
        @forelse($recentVisits as $v)
            <div style="padding:12px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
                <div>
                    <div style="font-size:.84rem;font-weight:700">{{ optional($v->firstTimer)->name }}</div>
                    <div style="font-size:.72rem;color:var(--muted)">{{ \App\Models\FollowUpVisit::METHODS[$v->method] ?? $v->method }} · {{ $v->visited_at->format('M j, Y') }} · {{ $v->reached ? 'Reached' : 'Not reached' }}</div>
                </div>
                <a class="btn btn-sm btn-outline" href="{{ route('follow-up.show', $v->firstTimer) }}">View</a>
            </div>
        @empty
            <div style="padding:16px;color:var(--muted);font-size:.84rem">No visits logged yet.</div>
        @endforelse
    </div>
</div>

@endsection
