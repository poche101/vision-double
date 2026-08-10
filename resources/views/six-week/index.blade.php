@extends('layouts.app')
@section('title', '6-Week Tracking')
@section('content')
 
@if(auth()->user()->isSuperAdmin())
<div class="alert alert-info mb-4">ℹ️ Monitoring 6-Week Tracking across all churches (read-only). Tracking is entered by each church's Follow-Up Officer.</div>
<form method="GET" action="{{ route('six-week.index') }}" class="flex gap-3 mb-5">
    <select class="form-control form-select" style="max-width:220px" name="church_id" onchange="this.form.submit()">
        <option value="">All Churches</option>
        @foreach($churches as $c)
            <option value="{{ $c->id }}" {{ (string)request('church_id') === (string)$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
        @endforeach
    </select>
</form>
@elseif(auth()->user()->isChurch())
<div class="alert alert-info mb-4">ℹ️ Read-only view — tracking for your church is submitted by your Follow-Up Officer.</div>
@else
<div class="alert alert-info mb-4">ℹ️ You can submit tracking for your assigned first-timers below. Only the current week is editable.</div>
@endif
 
<div class="card mb-5">
    <div class="card-header"><span class="card-title">📋 Select First Timer</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Church</th><th>Current Week</th><th>Score</th><th>Action</th></tr></thead>
            <tbody>
                @forelse($firstTimers as $f)
                <tr>
                    <td><strong>{{ $f->name }}</strong></td>
                    <td>{{ optional($f->church)->name }}</td>
                    <td>
                        <div class="week-progress">
                            @for($w=1;$w<=6;$w++)
                                <div class="week-dot {{ $w < $f->week ? 'done' : ($w == $f->week ? 'current' : 'pending') }}">{{ $w }}</div>
                            @endfor
                        </div>
                    </td>
                    <td><div class="retention-score {{ $f->score >= 70 ? 'high' : ($f->score >= 50 ? 'mid' : 'low') }}" style="width:34px;height:34px;font-size:.75rem">{{ $f->score }}</div></td>
                    <td><button type="button" class="btn btn-sm btn-primary" onclick="openJourney({{ $f->id }}, {{ $f->week }})">{{ auth()->user()->isOfficer() ? 'Open Journey' : 'View Journey' }}</button></td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted">No first timers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
 
<div id="week-tracker-panel" class="card hidden">
    <div class="card-header">
        <span class="card-title" id="tracker-name">6-Week Journey</span>
        <button type="button" class="btn btn-sm btn-outline" onclick="document.getElementById('week-tracker-panel').classList.add('hidden')">Close</button>
    </div>
    <div class="card-body">
        <div class="week-steps" id="tracker-steps"></div>
        <div id="week-form-area">Loading…</div>
    </div>
</div>
 
@endsection
 
@push('scripts')
<script>
const firstTimersData = {!! $firstTimers->map(fn($f) => ['id'=>$f->id,'name'=>$f->name,'week'=>$f->week])->values()->toJson() !!};
let currentFtId = null;
 
function buildSteps(ftId, currentWeek) {
    const steps = document.getElementById('tracker-steps');
    let html = '';
    for (let w = 1; w <= 6; w++) {
        const cls = w < currentWeek ? 'done' : (w === currentWeek ? 'active' : 'pending');
        html += `<div class="week-step">
            <div class="step-circle ${cls}" style="cursor:pointer" onclick="loadWeekForm(${ftId}, ${w})">${w < currentWeek ? '✓' : w}</div>
            <div class="step-label ${cls}">Week ${w}</div>
        </div>`;
    }
    steps.innerHTML = html;
}
 
function openJourney(ftId, currentWeek) {
    currentFtId = ftId;
    const ft = firstTimersData.find(f => f.id === ftId);
    document.getElementById('tracker-name').innerText = '6-Week Journey: ' + (ft ? ft.name : '');
    document.getElementById('week-tracker-panel').classList.remove('hidden');
    buildSteps(ftId, Math.min(currentWeek, 6));
    loadWeekForm(ftId, Math.min(currentWeek, 6));
    document.getElementById('week-tracker-panel').scrollIntoView({behavior:'smooth', block:'start'});
}
 
function loadWeekForm(ftId, week) {
    document.getElementById('week-form-area').innerHTML = 'Loading…';
    fetch(`/six-week/${ftId}/${week}`, {headers: {'X-Requested-With': 'XMLHttpRequest'}})
        .then(r => r.text())
        .then(html => { document.getElementById('week-form-area').innerHTML = html; });
}
 
// IMPORTANT: this must live here (in the page's own <script> block), not inside the
// week-form partial. Partials get inserted via innerHTML above, and browsers never
// execute <script> tags that arrive via innerHTML — a function defined that way is
// never actually registered, so the Save button silently does nothing when clicked.
function submitWeekForm(e, ftId, week) {
    e.preventDefault();
    const form = e.target;
    const formData = new FormData(form);
    fetch(`/six-week/${ftId}/${week}`, {
        method: 'POST',
        headers: {'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content, 'X-Requested-With': 'XMLHttpRequest', 'Accept': 'application/json'},
        body: formData,
    }).then(async r => {
        if (r.ok) {
            const data = await r.json();
            showToast(data.message, 'success');
            // Re-render steps and jump straight to the newly-unlocked week.
            buildSteps(ftId, data.week);
            loadWeekForm(ftId, data.week);
        } else {
            const err = await r.json().catch(() => ({message: 'Could not save week data.'}));
            showToast(err.message || 'Could not save week data.', 'danger');
        }
    }).catch(() => {
        showToast('Network error — could not reach the server.', 'danger');
    });
    return false;
}
 
@if($selected)
document.addEventListener('DOMContentLoaded', () => openJourney({{ $selected->id }}, {{ $selected->week }}));
@endif
</script>
@endpush