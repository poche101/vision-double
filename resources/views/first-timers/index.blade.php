@extends('layouts.app')
@section('title', 'First Timers')
@section('content')

<form method="GET" action="{{ route('first-timers.index') }}" class="flex-between mb-5" style="flex-wrap:wrap;gap:12px">
    <div class="flex gap-2" style="flex-wrap:wrap">
        <input type="text" name="q" class="form-control" style="width:220px" placeholder="Search first timers..." value="{{ request('q') }}">
        @if($user->isSuperAdmin())
            <select name="church_id" class="form-control form-select" style="width:180px" onchange="this.form.submit()">
                <option value="">All Churches</option>
                @foreach($churches as $c)
                    <option value="{{ $c->id }}" {{ (string)request('church_id') === (string)$c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
        @endif
        <select name="week" class="form-control form-select" style="width:150px" onchange="this.form.submit()">
            <option value="">All Weeks</option>
            @for($w=1;$w<=6;$w++)
                <option value="{{ $w }}" {{ (string)request('week') === (string)$w ? 'selected' : '' }}>Week {{ $w }}</option>
            @endfor
        </select>
        <button type="submit" class="btn btn-outline btn-sm">Filter</button>
    </div>
    @if($user->isChurch())
        <a class="btn btn-primary" href="{{ route('first-timers.create') }}">@svgicon('plus') Register</a>
    @endif
</form>

<div class="card">
    <div class="card-header">
        <span class="card-title">👥 First Timers ({{ $firstTimers->count() }})</span>
    </div>
    <div class="table-wrap">
        <table>
            <thead><tr>
                <th>Name</th><th>Phone</th>
                @if($user->isSuperAdmin())<th>Church</th>@endif
                <th>Born Again</th><th>Foundation</th><th>Cell</th><th>Officer</th>
                <th>Week Progress</th><th>Score</th><th>Actions</th>
            </tr></thead>
            <tbody>
                @forelse($firstTimers as $f)
                <tr>
                    <td><strong>{{ $f->name }}</strong></td>
                    <td>{{ $f->phone }}</td>
                    @if($user->isSuperAdmin())<td>{{ optional($f->church)->name }}</td>@endif
                    <td>{!! $f->born_again ? '<span class="badge badge-success">Yes</span>' : '<span class="badge badge-gray">No</span>' !!}</td>
                    <td>{!! $f->foundation_enrolled ? '<span class="badge badge-blue">Enrolled</span>' : '<span class="badge badge-gray">Not Yet</span>' !!}</td>
                    <td>{{ $f->cell ?: '—' }}</td>
                    <td>{{ optional($f->officer)->name ?: '—' }}</td>
                    <td>
                        <div class="week-progress">
                            @for($w=1;$w<=6;$w++)
                                <a href="{{ route('six-week.index', ['ft' => $f->id]) }}" class="week-dot {{ $w < $f->week ? 'done' : ($w == $f->week ? 'current' : 'pending') }}" title="Week {{ $w }}">{{ $w }}</a>
                            @endfor
                        </div>
                    </td>
                    <td><div class="retention-score {{ $f->score >= 70 ? 'high' : ($f->score >= 50 ? 'mid' : 'low') }}" style="width:34px;height:34px;font-size:.75rem">{{ $f->score }}</div></td>
                    <td><a class="btn btn-sm btn-outline" href="{{ route('six-week.index', ['ft' => $f->id]) }}">Track</a></td>
                </tr>
                @empty
                <tr><td colspan="10" class="text-center text-muted">No first timers found.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection
