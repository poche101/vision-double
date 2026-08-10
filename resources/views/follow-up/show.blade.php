@extends('layouts.app')
@section('title', 'Log Visit')
@section('content')

<a href="{{ route('follow-up.index') }}" class="text-sm text-muted" style="display:inline-block;margin-bottom:16px">← Back to my first timers</a>

<div class="grid-2" style="gap:20px;align-items:start">
    <div class="card">
        <div class="card-header"><span class="card-title">👤 {{ $firstTimer->name }}</span></div>
        <div class="card-body">
            <div class="mb-4">
                <div class="text-sm text-muted mb-1">Phone</div>
                <div style="font-weight:700">{{ $firstTimer->phone }}</div>
            </div>
            <div class="mb-4">
                <div class="text-sm text-muted mb-1">Church</div>
                <div style="font-weight:700">{{ optional($firstTimer->church)->name }}</div>
            </div>
            <div class="mb-4">
                <div class="text-sm text-muted mb-1">6-Week Progress</div>
                <div class="week-progress">
                    @for($w=1;$w<=6;$w++)
                        <div class="week-dot {{ $w < $firstTimer->week ? 'done' : ($w == $firstTimer->week ? 'current' : 'pending') }}">{{ $w }}</div>
                    @endfor
                </div>
            </div>
            <div class="mb-4">
                <div class="text-sm text-muted mb-1">Retention Score</div>
                <div class="retention-score {{ $firstTimer->score >= 70 ? 'high' : ($firstTimer->score >= 50 ? 'mid' : 'low') }}" style="width:52px;height:52px">{{ $firstTimer->score }}</div>
            </div>
            <div class="mb-4">
                <div class="text-sm text-muted mb-1">24-Hour Contact</div>
                {!! $firstTimer->visit_done ? '<span class="badge badge-success">Completed</span>' : '<span class="badge badge-danger">Pending</span>' !!}
            </div>
            @if($firstTimer->prayer_request)
                <div class="mb-4">
                    <div class="text-sm text-muted mb-1">Prayer Request</div>
                    <div style="font-size:.84rem;background:#f8fafc;padding:10px;border-radius:8px">{{ $firstTimer->prayer_request }}</div>
                </div>
            @endif
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">📞 Log a Follow-Up Visit</span></div>
        <div class="card-body">
            <form method="POST" action="{{ route('follow-up.visit', $firstTimer) }}">
                @csrf
                <div class="form-group">
                    <label class="form-label">Contact Method</label>
                    <select class="form-control form-select" name="method" required>
                        @foreach(\App\Models\FollowUpVisit::METHODS as $val => $label)
                            <option value="{{ $val }}">{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group"><label class="form-label">Date</label><input class="form-control" type="date" name="visited_at" value="{{ now()->toDateString() }}" required></div>
                <div class="form-check"><input type="checkbox" id="reached" name="reached" value="1" checked><label for="reached">Successfully reached them</label></div>
                <div class="form-group mt-4"><label class="form-label">Notes</label><textarea class="form-control" name="notes" rows="4" placeholder="How did the conversation go? Any prayer points or concerns?"></textarea></div>
                <button type="submit" class="btn btn-primary">@svgicon('save') Save Visit Log</button>
            </form>
        </div>
    </div>
</div>

<div class="card mt-4">
    <div class="card-header"><span class="card-title">🕓 Visit History</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Date</th><th>Method</th><th>Reached</th><th>Notes</th></tr></thead>
            <tbody>
                @forelse($visits as $v)
                <tr>
                    <td>{{ $v->visited_at->format('M j, Y') }}</td>
                    <td>{{ \App\Models\FollowUpVisit::METHODS[$v->method] ?? $v->method }}</td>
                    <td>{!! $v->reached ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-danger">No</span>' !!}</td>
                    <td class="text-sm">{{ $v->notes ?: '—' }}</td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-muted">No visits logged yet for this first timer.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
