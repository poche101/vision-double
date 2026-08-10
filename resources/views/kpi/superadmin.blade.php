@extends('layouts.app')
@section('title', 'KPI Dashboard')
@section('content')
 
@php
    $day1Fields = \App\Models\KpiDay1::FIELDS;
    $journeys = \App\Models\KpiWeekly::JOURNEYS;
    $zFt = $viewChurches->sum('first_timers_count');
    // Day-1 Milestones and the "Church Service Attendance" journey are computed live
    // from FirstTimer/WeeklyTracking records (see Church::computedDay1() /
    // computedServiceJourney()) — precomputed once per church here to avoid re-querying
    // inside the loops below. The other four journeys (Follow-Up, Cell, Evangelism,
    // Partnership) still come from each church's manually-reported KpiWeekly numbers.
    $day1Map = $viewChurches->mapWithKeys(fn($c) => [$c->id => $c->computedDay1()]);
    $serviceMap = $viewChurches->mapWithKeys(fn($c) => [$c->id => $c->computedServiceJourney()]);
@endphp
 
<div style="display:flex;flex-wrap:wrap;align-items:center;gap:10px;margin-bottom:20px">
    <form method="GET" action="{{ route('kpi.index') }}">
        <label style="font-size:.72rem;font-weight:700;color:var(--muted);display:block;margin-bottom:4px">VIEW SCOPE</label>
        <select class="form-control form-select" style="min-width:220px" name="scope" onchange="this.form.submit()">
            <option value="zone" {{ $scope === 'zone' ? 'selected' : '' }}>🌐 All Churches</option>
            <optgroup label="── By Group ──">
                @foreach($groups as $g)
                    <option value="group-{{ $g->id }}" {{ $scope === 'group-'.$g->id ? 'selected' : '' }}>{{ $g->name }}</option>
                @endforeach
            </optgroup>
            <optgroup label="── By Church ──">
                @foreach($allChurches as $c)
                    <option value="church-{{ $c->id }}" {{ $scope === 'church-'.$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </optgroup>
        </select>
    </form>
</div>
 
<div style="margin-bottom:16px">
    <h3 style="font-size:1rem;font-weight:800;color:var(--primary)">{{ $scopeLabel }} — KPI Summary</h3>
    <p style="font-size:.78rem;color:var(--muted)">{{ $viewChurches->count() }} church(es) · {{ $zFt }} first timers total</p>
</div>
 
<div class="card mb-5" style="background:linear-gradient(135deg,#0f2347,#1e4480);color:white;border:none">
    <div class="card-body" style="padding:16px 20px">
        <div style="font-size:.7rem;font-weight:700;opacity:.55;text-transform:uppercase;letter-spacing:.8px;margin-bottom:14px">📍 Day 1 Milestones — {{ $scopeLabel }}</div>
        <div style="overflow-x:auto">
            <div style="display:flex;gap:20px;min-width:600px">
                @foreach($day1Fields as $key => $f)
                    @php
                        $v = $viewChurches->sum(fn($c) => $day1Map[$c->id][$key] ?? 0);
                        $r = $zFt ? round($v / $zFt * 100) : 0;
                    @endphp
                    <div style="flex:1;min-width:90px;text-align:center">
                        <div style="font-size:1.3rem">{{ $f['icon'] }}</div>
                        <div style="font-size:1.35rem;font-weight:900;margin:4px 0">{{ $r }}%</div>
                        <div style="font-size:.6rem;opacity:.7;line-height:1.3;margin-bottom:4px">{{ $f['label'] }}</div>
                        <div style="font-size:.62rem;opacity:.5">{{ $v }} / {{ $zFt }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
 
<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(290px,1fr));gap:16px;margin-bottom:20px">
    @foreach($journeys as $key => $j)
        @php
            $wkAvg = [];
            for ($w = 1; $w <= 6; $w++) {
                if ($key === 'service') {
                    $vals = $viewChurches->map(fn($c) => $serviceMap[$c->id][$w] ?? 0);
                } else {
                    $vals = $viewChurches->map(fn($c) => $c->kpiWeeklies->firstWhere('week', $w)?->$key ?? 0);
                }
                $wkAvg[$w] = $vals->count() ? round($vals->avg()) : 0;
            }
            $last = $wkAvg[6];
        @endphp
        <div class="card">
            <div class="card-header" style="padding:12px 16px">
                <span style="font-size:.88rem;font-weight:700">{{ $j['icon'] }} {{ $j['label'] }}</span>
                <span class="badge {{ $last>=70?'badge-success':($last>=50?'badge-warning':'badge-danger') }}">{{ $last }}%</span>
            </div>
            <div class="card-body" style="padding:12px 16px">
                <div style="display:flex;align-items:flex-end;gap:4px;height:90px">
                    @for($w=1;$w<=6;$w++)
                        <div style="flex:1;display:flex;flex-direction:column;align-items:center;gap:2px">
                            <span style="font-size:.58rem;font-weight:700;color:var(--primary)">{{ $wkAvg[$w] ?: '—' }}{{ $wkAvg[$w] ? '%' : '' }}</span>
                            <div style="width:100%;border-radius:3px 3px 0 0;min-height:3px;height:{{ round($wkAvg[$w]/100*70)+3 }}px;background:var(--primary)"></div>
                            <span style="font-size:.55rem;color:var(--muted)">Wk{{ $w }}</span>
                        </div>
                    @endfor
                </div>
            </div>
        </div>
    @endforeach
</div>
 
<div class="card mb-5">
    <div class="card-header"><span class="card-title">📋 Church-by-Church KPI Breakdown</span></div>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Church</th><th>FT</th>
                    @foreach($day1Fields as $f)<th title="{{ $f['label'] }}">{{ $f['icon'] }}</th>@endforeach
                    @foreach($journeys as $j)<th title="{{ $j['label'] }}">{{ $j['icon'] }} Wk6</th>@endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($viewChurches as $c)
                <tr>
                    <td><strong style="font-size:.82rem">{{ $c->name }}</strong><br><span style="font-size:.7rem;color:var(--muted)">{{ optional($c->group)->name }}</span></td>
                    <td style="font-weight:800">{{ $c->first_timers_count }}</td>
                    @foreach($day1Fields as $key => $f)
                        @php $v = $c->first_timers_count ? round(($day1Map[$c->id][$key] ?? 0) / $c->first_timers_count * 100) : 0; @endphp
                        <td style="text-align:center"><span style="font-size:.8rem;font-weight:700;color:{{ $v>=70?'var(--success)':($v>=50?'var(--warning)':'var(--danger)') }}">{{ $v }}%</span></td>
                    @endforeach
                    @foreach($journeys as $key => $j)
                        @php $v = $key === 'service' ? ($serviceMap[$c->id][6] ?? 0) : ($c->kpiWeeklies->firstWhere('week', 6)?->$key ?? 0); @endphp
                        <td style="text-align:center"><span style="font-size:.8rem;font-weight:700;color:{{ $v>=70?'var(--success)':($v>=50?'var(--warning)':($v===0?'var(--muted)':'var(--danger)')) }}">{{ $v ?: '—' }}{{ $v ? '%' : '' }}</span></td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
 
@endsection