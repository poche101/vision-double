@extends('layouts.app')
@section('title', 'Settings')
@section('content')

<div style="max-width:700px">
    <div class="card mb-5">
        <div class="card-header"><span class="card-title">👤 Profile Settings</span></div>
        <div class="card-body">
            <form method="POST" action="{{ route('settings.profile') }}">
                @csrf
                <div class="grid-2">
                    <div class="form-group"><label class="form-label">Full Name</label><input class="form-control" name="name" value="{{ $user->name }}" required></div>
                    <div class="form-group"><label class="form-label">Email</label><input class="form-control" type="email" name="email" value="{{ $user->email }}" required></div>
                </div>
                <div class="form-group"><label class="form-label">Phone</label><input class="form-control" name="phone" value="{{ $user->phone }}"></div>
                <button type="submit" class="btn btn-primary">Save Changes</button>
            </form>
        </div>
    </div>

    <div class="card mb-5">
        <div class="card-header"><span class="card-title">🔒 Change Password</span></div>
        <div class="card-body">
            <form method="POST" action="{{ route('settings.password') }}">
                @csrf
                <x-password-input name="current_password" id="current-password" label="Current Password" required />
                <x-password-input name="password" id="new-password" label="New Password" required />
                <x-password-input name="password_confirmation" id="confirm-password" label="Confirm New Password" required />
                <button type="submit" class="btn btn-primary">Update Password</button>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header"><span class="card-title">🔔 Notification Settings</span></div>
        <div class="card-body">
            <form method="POST" action="{{ route('settings.notifications') }}">
                @csrf
                @foreach([
                    'New first-timer registered', '24-hour follow-up due', 'Week data pending',
                    'Retention alert (below 60%)', 'New inbox message', 'Week 6 completion alerts'
                ] as $n)
                    <div class="flex-between" style="padding:10px 0;border-bottom:1px solid var(--border)">
                        <span style="font-size:.84rem">{{ $n }}</span>
                        <div class="form-check" style="margin:0"><input type="checkbox" checked></div>
                    </div>
                @endforeach
                <button type="submit" class="btn btn-primary mt-4">Save</button>
            </form>
        </div>
    </div>
</div>

@endsection
