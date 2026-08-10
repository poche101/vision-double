@extends('layouts.app')
@section('title', 'Follow-Up Officers')
@section('content')

<div class="flex-between mb-5" style="flex-wrap:wrap;gap:12px">
    <p class="text-muted text-sm">{{ $officers->count() }} follow-up officer(s). Each officer gets their own login to track visitations for assigned first timers.</p>
    <button class="btn btn-primary" onclick="openModal('modal-add-officer')">@svgicon('plus') Add Officer</button>
</div>

<div class="card">
    <div class="card-header"><span class="card-title">🤝 Follow-Up Officers</span></div>
    <div class="table-wrap">
        <table>
            <thead><tr><th>Name</th><th>Phone</th>@if(auth()->user()->isSuperAdmin())<th>Church</th>@endif<th>Login Email</th><th>Assigned First Timers</th><th>Pending Contact</th></tr></thead>
            <tbody>
                @forelse($officers as $o)
                <tr>
                    <td><strong>{{ $o->name }}</strong></td>
                    <td>{{ $o->phone ?: '—' }}</td>
                    @if(auth()->user()->isSuperAdmin())<td>{{ optional($o->church)->name }}</td>@endif
                    <td>{{ optional($o->user)->email ?: '—' }}</td>
                    <td><span class="badge badge-blue">{{ $o->firstTimers->count() }}</span></td>
                    <td><span class="badge {{ $o->firstTimers->where('visit_done', false)->count() > 0 ? 'badge-warning' : 'badge-success' }}">{{ $o->firstTimers->where('visit_done', false)->count() }}</span></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted">No follow-up officers added yet.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="modal-overlay" id="modal-add-officer">
    <div class="modal">
        <form method="POST" action="{{ route('officers.store') }}">
            @csrf
            <div class="modal-header">
                <span class="modal-title">🤝 Add Follow-Up Officer</span>
                <button type="button" class="modal-close" onclick="closeModal('modal-add-officer')">✕</button>
            </div>
            <div class="modal-body">
                <p class="text-sm text-muted mb-4">This creates a login account so the officer can sign in and track their own assigned first timers.</p>

                @if(auth()->user()->isSuperAdmin())
                    <div class="form-group"><label class="form-label">Church</label>
                        <select class="form-control form-select" name="church_id" required>
                            @foreach($churches as $c)
                                <option value="{{ $c->id }}">{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                @else
                    <input type="hidden" name="church_id" value="{{ auth()->user()->church_id }}">
                @endif

                <div class="form-group"><label class="form-label">Full Name</label><input class="form-control" name="name" placeholder="e.g. Bro. Chidi Okonkwo" required></div>
                <div class="form-group"><label class="form-label">Phone</label><input class="form-control" name="phone" placeholder="08XXXXXXXXX"></div>
                <div class="form-group"><label class="form-label">Login Email</label><input class="form-control" type="email" name="email" placeholder="officer@visiondouble.app" required></div>
                <x-password-input name="password" id="new-officer-password" label="Login Password" required />
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline" onclick="closeModal('modal-add-officer')">Cancel</button>
                <button type="submit" class="btn btn-primary">Create Officer Login</button>
            </div>
        </form>
    </div>
</div>

@endsection
