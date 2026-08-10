@extends('layouts.app')
@section('title', 'Retention Reports')
@section('content')

<div class="grid-2 mb-6">
    <div class="card">
        <div class="card-header"><span class="card-title">📉 Retention Funnel</span></div>
        <div class="card-body">
            @foreach($funnel as $r)
                <div style="margin-bottom:12px">
                    <div class="flex-between mb-1">
                        <span style="font-size:.8rem;font-weight:600">{{ $r['label'] }}</span>
                        <span style="font-size:.8rem;font-weight:700">{{ $r['count'] }} ({{ $r['pct'] }}%)</span>
                    </div>
                    <div style="background:#e2e8f0;border-radius:99px;height:12px;overflow:hidden">
                        <div style="height:100%;border-radius:99px;width:{{ $r['pct'] }}%;background:var(--primary);transition:width .5s"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">🎯 KPI Summary</span></div>
        <div class="card-body">
            @foreach($kpis as $k)
                <div style="display:flex;align-items:center;justify-content:space-between;padding:9px 0;border-bottom:1px solid var(--border)">
                    <span style="font-size:.82rem">{{ $k['kpi'] }}</span>
                    <div style="display:flex;align-items:center;gap:10px">
                        <span style="font-size:.82rem;font-weight:700">{{ $k['val'] }}</span>
                        <span style="font-size:.72rem;color:var(--muted)">/ {{ $k['target'] }}</span>
                        <span class="badge {{ $k['met'] ? 'badge-success' : 'badge-danger' }}">{{ $k['met'] ? '✓' : '✗' }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

@endsection
