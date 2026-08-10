@extends('layouts.app')
@section('title', 'Groups')
@section('content')

<div class="flex-between mb-5" style="flex-wrap:wrap;gap:12px">
    <p class="text-muted text-sm">{{ $groups->count() }} groups · {{ $groups->sum(fn($g) => $g->churches->count()) }} churches total</p>
    <button class="btn btn-primary" onclick="openModal('modal-add-group')">@svgicon('plus') Add Group</button>
</div>

<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(280px,1fr));gap:20px;margin-bottom:28px">
    @foreach($groups as $g)
        @php
            $totalFt = $g->churches->sum('first_timers_count');
            $avgRate = $g->churches->count() ? round($g->churches->avg('completion_rate')) : 0;
        @endphp
        <div class="card">
            <div class="card-header" style="border-left:4px solid var(--primary);padding-left:16px">
                <span class="card-title">📁 {{ $g->name }}</span>
                <span class="badge badge-blue">{{ $g->churches->count() }} churches</span>
            </div>
            <div class="card-body" style="padding:16px">
                <div style="display:grid;grid-template-columns:1fr 1fr;gap:12px;margin-bottom:16px">
                    <div style="background:#f8fafc;border-radius:8px;padding:10px;text-align:center">
                        <div style="font-size:1.3rem;font-weight:800;color:var(--primary)">{{ $totalFt }}</div>
                        <div style="font-size:.68rem;color:var(--muted)">First Timers</div>
                    </div>
                    <div style="background:#f8fafc;border-radius:8px;padding:10px;text-align:center">
                        <div style="font-size:1.3rem;font-weight:800;color:{{ $avgRate >= 70 ? 'var(--success)' : ($avgRate >= 60 ? 'var(--warning)' : 'var(--danger)') }}">{{ $avgRate }}%</div>
                        <div style="font-size:.68rem;color:var(--muted)">Avg Retention</div>
                    </div>
                </div>
                <div style="margin-bottom:12px">
                    @foreach($g->churches as $c)
                        <div style="display:flex;align-items:center;justify-content:space-between;padding:8px 10px;border:1px solid var(--border);border-radius:8px;margin-bottom:6px;background:white">
                            <span style="font-size:.82rem;font-weight:600">{{ $c->name }}</span>
                            <div style="display:flex;align-items:center;gap:8px">
                                <span style="font-size:.75rem;color:var(--muted)">{{ $c->first_timers_count }} FT</span>
                                <span class="badge {{ $c->completion_rate >= 70 ? 'badge-success' : ($c->completion_rate >= 60 ? 'badge-warning' : 'badge-danger') }}" style="font-size:.65rem">{{ $c->completion_rate }}%</span>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div style="display:flex;gap:8px">
                    <a class="btn btn-sm btn-outline" style="flex:1;justify-content:center" href="{{ route('churches.index') }}">View Churches</a>
                    <a class="btn btn-sm btn-primary" style="flex:1;justify-content:center" href="{{ route('kpi.index') }}">KPI Summary</a>
                </div>
            </div>
        </div>
    @endforeach
</div>

<div class="modal-overlay" id="modal-add-group">
    <div class="modal" style="max-width:480px">
        <form method="POST" action="{{ route('groups.store') }}">
            @csrf
            <div class="modal-header">
                <span class="modal-title">➕ Add New Group</span>
                <button type="button" class="modal-close" onclick="closeModal('modal-add-group')">✕</button>
            </div>
            <div class="modal-body">
                <div class="form-group"><label class="form-label">Group Name</label><input class="form-control" name="name" placeholder="e.g. Marina Group" required></div>
                <div class="form-group"><label class="form-label">Group Admin Email</label><input class="form-control" type="email" name="admin_email" placeholder="group@visiondouble.app"></div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-add-group')">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Group</button>
            </div>
        </form>
    </div>
</div>

@endsection
