<!DOCTYPE html>
<html>
<head><meta charset="utf-8"><style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 12px; }
    table { width: 100%; border-collapse: collapse; }
    th, td { border: 1px solid #ccc; padding: 6px 8px; text-align: left; }
    th { background: #f0f0f0; }
</style></head>
<body>
    <h2>{{ ucfirst(str_replace('_', ' ', $type)) }}</h2>
    <p>{{ $start }} – {{ $end }}</p>
    <table>
        <thead><tr><th>Name</th><th>Service Date</th><th>Officer</th><th>Church</th></tr></thead>
        <tbody>
        @foreach($records as $r)
            <tr>
                <td>{{ $r->name ?? $r->full_name ?? '—' }}</td>
                <td>{{ optional($r->service_date)->format('Y-m-d') }}</td>
                <td>{{ optional($r->followUpOfficer)->name ?? '—' }}</td>
                <td>{{ optional($r->church)->name ?? '—' }}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</body>
</html>