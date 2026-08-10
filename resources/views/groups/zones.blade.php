@extends('layouts.app')
@section('title', 'Groups & Setup')
@section('content')

<div class="alert alert-info mb-5">⚙️ Manage groups, churches, and follow-up officers. Create a group and church from the Groups and Churches pages — this page is a quick overview.</div>

<div class="grid-2 mb-5">
    <div class="card">
        <div class="card-header">
            <span class="card-title">📁 Groups Overview</span>
            <a class="btn btn-sm btn-primary" href="{{ route('groups.index') }}">View All Groups</a>
        </div>
        <div class="card-body">
            @foreach($groups as $g)
                <div style="margin-bottom:12px;padding:12px;border:1px solid var(--border);border-radius:10px">
                    <div style="font-weight:700;font-size:.88rem;margin-bottom:8px">📁 {{ $g->name }}</div>
                    <div style="display:flex;flex-wrap:wrap;gap:6px">
                        @foreach($g->churches as $c)
                            <span class="badge badge-blue">{{ $c->name }}</span>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">🔑 Sample Login Credentials</span></div>
        <div class="card-body">
            <div class="alert alert-warning">Credentials below are seed data for demo/testing. Change passwords after first login.</div>
            <div style="background:#f8fafc;padding:14px;border-radius:10px;font-family:monospace;font-size:.8rem;line-height:1.9;border:1px solid var(--border)">
                <strong>Super Admin:</strong><br>
                📧 admin@visiondouble.org &nbsp; 🔑 VD@SuperAdmin2025!<br><br>
                <strong>Ikoyi Church:</strong><br>
                📧 ikoyi@visiondouble.app &nbsp; 🔑 IK@Church2025<br><br>
                <strong>Sample Follow-Up Officer:</strong><br>
                📧 chidi.officer@visiondouble.app &nbsp; 🔑 OFC@Follow2025
            </div>
        </div>
    </div>
</div>

@endsection
