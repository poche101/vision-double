<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ReportExport implements FromCollection, WithHeadings
{
    public function __construct(protected Collection $records) {}

    public function headings(): array
    {
        return ['Name', 'Service Date', 'Follow-Up Officer', 'Prayer Request', 'Church'];
    }

    public function collection()
    {
        return $this->records->map(fn ($r) => [
            $r->name ?? $r->full_name ?? '—',
            optional($r->service_date)->format('Y-m-d'),
            optional($r->followUpOfficer)->name ?? '—',
            $r->prayer_request ?? '—',
            optional($r->church)->name ?? '—',
        ]);
    }
}