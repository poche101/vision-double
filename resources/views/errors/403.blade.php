<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<title>Access Denied — Vision Double</title>
<link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body style="display:flex;align-items:center;justify-content:center;min-height:100vh;background:var(--surface)">
<div class="card" style="max-width:420px;padding:32px;text-align:center">
    <div style="font-size:2.5rem;margin-bottom:12px">🚫</div>
    <h2 style="font-weight:800;color:var(--primary);margin-bottom:8px">Access Denied</h2>
    <p class="text-muted mb-4">{{ $exception->getMessage() ?: 'You do not have permission to view this section.' }}</p>
    <a href="{{ route('dashboard') }}" class="btn btn-primary">Back to Dashboard</a>
</div>
</body>
</html>
