<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class ReportExport implements WithMultipleSheets
{
    public function __construct(protected Collection $records) {}

    public function sheets(): array
{
    $grouped = $this->records->groupBy(fn ($r) => optional($r->officer)->id ?? 'unassigned');

    $sheets     = [];
    $usedTitles = [];

    foreach ($grouped as $officerId => $records) {
        $officerName = $officerId === 'unassigned'
            ? 'Unassigned'
            : ($records->first()->officer->name ?? 'Unknown Officer');

        $title    = $this->uniqueSheetTitle($officerName, $usedTitles);
        $sheets[] = new OfficerSheetExport($records, $title);
    }

    return $sheets;
}

    // Excel sheet names: max 31 chars, can't contain : \ / ? * [ ],
    // and must be unique in the workbook — two officers named "John"
    // would otherwise collide.
    private function uniqueSheetTitle(string $name, array &$used): string
    {
        $clean = preg_replace('/[:\\\\\/\?\*\[\]]/', '', $name);
        $clean = trim($clean) ?: 'Officer';
        $base  = mb_substr($clean, 0, 31);

        $title = $base;
        $i = 2;
        while (in_array($title, $used, true)) {
            $suffix = " ({$i})";
            $title  = mb_substr($base, 0, 31 - mb_strlen($suffix)) . $suffix;
            $i++;
        }

        $used[] = $title;
        return $title;
    }
}