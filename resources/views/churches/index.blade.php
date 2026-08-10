@extends('layouts.app')
@section('title', 'Churches')
@section('content')

<div class="flex-between mb-5" style="flex-wrap:wrap;gap:12px">
    <p class="text-muted text-sm">{{ $churches->count() }} churches across {{ $groups->count() }} groups</p>
    <button class="btn btn-primary" onclick="openModal('modal-add-church')">@svgicon('plus') Add Church</button>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">🏛️ Churches ({{ $churches->count() }})</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Church</th><th>Group</th><th>First Timers</th><th>Retained</th><th>Week Progress</th><th>Completion Rate</th><th>Status</th><th>Actions</th></tr></thead>
            <tbody>
                @foreach($churches as $c)
                <tr>
                    <td><strong>{{ $c->name }}</strong></td>
                    <td>{{ optional($c->group)->name }}</td>
                    <td>{{ $c->first_timers_count }}</td>
                    <td>{{ $c->retained_count }}</td>
                    <td>
                        <div class="week-progress">
                            @for($w = 1; $w <= 6; $w++)
                                <div class="week-dot {{ $w < $c->current_week ? 'done' : ($w == $c->current_week ? 'current' : 'pending') }}">{{ $w }}</div>
                            @endfor
                        </div>
                    </td>
                    <td>
                        <div style="display:flex;align-items:center;gap:8px">
                            <div class="progress-bar-wrap" style="width:70px"><div class="progress-bar {{ $c->completion_rate >= 70 ? 'green' : '' }}" style="width:{{ $c->completion_rate }}%"></div></div>
                            <strong>{{ $c->completion_rate }}%</strong>
                        </div>
                    </td>
                    <td><span class="badge {{ $c->completion_rate >= 70 ? 'badge-success' : ($c->completion_rate >= 60 ? 'badge-warning' : 'badge-danger') }}">{{ $c->completion_rate >= 70 ? '✓ Success' : ($c->completion_rate >= 60 ? 'Watch' : 'At Risk') }}</span></td>
                    <td>
                        <div class="flex gap-1">
                            <a class="btn btn-sm btn-outline" href="{{ route('inbox.show', $c) }}">Message</a>
                            <a class="btn btn-sm btn-primary" href="{{ route('analytics.index') }}">View</a>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="modal-add-church">
    <div class="modal">
        <form method="POST" action="{{ route('churches.store') }}">
            @csrf
            <div class="modal-header">
                <span class="modal-title">Add New Church</span>
                <button type="button" class="modal-close" onclick="closeModal('modal-add-church')">✕</button>
            </div>
            <div class="modal-body">
                <div class="form-group"><label class="form-label">Church Name</label><input class="form-control" name="name" placeholder="e.g. Ajah Church" required></div>
                <div class="form-group">
                    <label class="form-label">Group</label>
                    <select class="form-control form-select" name="group_id" required>
                        @foreach($groups as $g)
                            <option value="{{ $g->id }}">{{ $g->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group"><label class="form-label">Admin Email</label><input class="form-control" type="email" name="admin_email" placeholder="admin@church.org" required></div>
                <x-password-input name="admin_password" id="new-church-password" label="Admin Password" required />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-add-church')">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Church</button>
            </div>
        </form>
    </div>
</div>

@endsection
