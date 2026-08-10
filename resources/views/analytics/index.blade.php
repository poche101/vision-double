@extends('layouts.app')
@section('title', 'Growth Analytics')
@section('content')

<div class="alert alert-info mb-5">📊 Analytics showing weekly progress across all churches toward the 70% retention success definition.</div>

<div class="stats-grid mb-6">
    @foreach($stats as $s)
        <div class="stat-card {{ $s['color'] }}">
            <div class="stat-label">{{ $s['label'] }}</div>
            <div class="stat-value">{{ $s['val'] }}</div>
            <div class="stat-sub">{{ $s['sub'] }}</div>
        </div>
    @endforeach
</div>

<div class="grid-2 mb-6">
    <div class="card">
        <div class="card-header"><span class="card-title">🏆 Church Retention Rankings</span></div>
        <div class="card-body">
            @foreach($churches as $i => $c)
                <div style="display:flex;align-items:center;gap:12px;margin-bottom:12px">
                    <span style="font-size:.8rem;font-weight:800;color:var(--muted);width:20px">#{{ $i + 1 }}</span>
                    <div style="flex:1">
                        <div class="flex-between mb-1">
                            <span style="font-size:.84rem;font-weight:700">{{ $c->name }}</span>
                            <span style="font-size:.84rem;font-weight:800;color:{{ $c->completion_rate >= 70 ? 'var(--success)' : ($c->completion_rate >= 60 ? 'var(--warning)' : 'var(--danger)') }}">{{ $c->completion_rate }}%</span>
                        </div>
                        <div class="progress-bar-wrap">
                            <div class="progress-bar" style="width:{{ $c->completion_rate }}%;background:{{ $c->completion_rate >= 70 ? 'linear-gradient(90deg,#16a34a,#22c55e)' : ($c->completion_rate >= 60 ? 'linear-gradient(90deg,#e8a020,#f5c060)' : 'linear-gradient(90deg,#dc2626,#ef4444)') }}"></div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">📅 Weekly Journey Progress</span></div>
        <div class="card-body">
            @php $pcts = [100, 95, 88, 79, 71, round($churches->avg('completion_rate'))]; @endphp
            @foreach(['Week 1','Week 2','Week 3','Week 4','Week 5','Week 6'] as $i => $w)
                <div style="margin-bottom:10px">
                    <div class="flex-between mb-1">
                        <span style="font-size:.78rem;font-weight:600">{{ $w }}</span>
                        <span style="font-size:.78rem;font-weight:700;color:var(--primary)">{{ $pcts[$i] }}%</span>
                    </div>
                    <div class="progress-bar-wrap">
                        <div class="progress-bar {{ $i < 2 ? '' : ($i < 4 ? 'gold' : 'green') }}" style="width:{{ $pcts[$i] }}%"></div>
                    </div>
                </div>
            @endforeach
            <p class="text-sm text-muted mt-4">Target to maintain ≥70% retention by Week 6.</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">🏛️ Church-by-Church Breakdown</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Church</th><th>Group</th><th>First Timers</th><th>Retained</th><th>Completion</th></tr></thead>
            <tbody>
                @foreach($churches as $c)
                <tr>
                    <td><strong>{{ $c->name }}</strong></td>
                    <td>{{ optional($c->group)->name }}</td>
                    <td>{{ $c->first_timers_count }}</td>
                    <td>{{ $c->retained_count }}</td>
                    <td><span class="badge {{ $c->completion_rate>=70?'badge-success':($c->completion_rate>=60?'badge-warning':'badge-danger') }}">{{ $c->completion_rate }}%</span></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

@endsection
