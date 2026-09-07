@extends('layouts.app')
@section('title', 'Reports')
@section('content')

<div class="grid-2 mb-5">
    <div class="card">
        <div class="card-header"><span class="card-title">📄 Generate Report</span></div>
        <div class="card-body">
            <div class="form-group"><label class="form-label">Report Type</label>
                <select class="form-control form-select" id="report-type">
                    <option>Weekly Summary</option><option>Monthly Report</option><option>Quarterly Report</option><option>Annual Report</option><option>First Timer Report</option><option>Retention Report</option>
                </select>
            </div>
            @if(auth()->user()->isSuperAdmin())
                <div class="form-group"><label class="form-label">Church / Scope</label>
                    <select class="form-control form-select" id="church-scope">
                        <option value="all">All Churches</option>
                        @foreach($churches as $c)<option value="{{ $c->id }}">{{ $c->name }}</option>@endforeach
                    </select>
                </div>
            @endif
            <div class="form-group"><label class="form-label">Date Range</label>
                <div class="grid-2" style="gap:8px">
                    <input class="form-control" type="date" id="report-start">
                    <input class="form-control" type="date" id="report-end">
                </div>
            </div>
            <div class="form-group"><label class="form-label">Export Format</label>
                <div class="flex gap-2">
                    <div class="form-check"><input type="radio" name="fmt" id="pdf" checked><label for="pdf">PDF</label></div>
                    <div class="form-check"><input type="radio" name="fmt" id="excel"><label for="excel">Excel</label></div>
                    <div class="form-check"><input type="radio" name="fmt" id="csv"><label for="csv">CSV</label></div>
                </div>
            </div>
            <button type="button" class="btn btn-primary w-full" style="justify-content:center" onclick="generateReport()">@svgicon('download') Generate & Download</button>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><span class="card-title">📋 Recent Reports</span></div>
        <div class="card-body" style="padding:0">
            @foreach($recent as $r)
                <div style="padding:14px 16px;border-bottom:1px solid var(--border);display:flex;align-items:center;justify-content:space-between">
                    <div>
                        <div style="font-size:.84rem;font-weight:700">{{ $r['name'] }}</div>
                        <div style="font-size:.72rem;color:var(--muted)">{{ $r['date'] }} · {{ $r['size'] }}</div>
                    </div>
                    <button type="button" class="btn btn-sm btn-outline" onclick="showToast('Downloading...','success')">@svgicon('download')</button>
                </div>
            @endforeach
        </div>
    </div>
</div>

<script>
function generateReport() {
    const type = document.getElementById('report-type').value
        .toLowerCase().replace(/\s+/g, '_');
    const start = document.getElementById('report-start').value;
    const end = document.getElementById('report-end').value;
    const format = document.querySelector('input[name="fmt"]:checked').id;
    const churchSelect = document.getElementById('church-scope');

    if (!start || !end) {
        showToast('Please select a date range', 'error');
        return;
    }

    const params = new URLSearchParams({ type, start, end, format });
    if (churchSelect) params.append('church_id', churchSelect.value);

    window.location.href = `{{ route('reports.generate') }}?${params.toString()}`;
}
</script>

@endsection