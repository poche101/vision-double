<?php

namespace App\Exports;

use App\Http\Controllers\ReportController;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithTitle;

class OfficerSheetExport implements FromCollection, WithHeadings, WithTitle
{
    public function __construct(
        protected Collection $records,
        protected string $title
    ) {}

    public function title(): string
    {
        return $this->title;
    }

    public function headings(): array
    {
        return [
            'Name', 'Service Date', 'Week', 'Church', 'Follow-Up Officer',
            'Visit Done', 'Visit Date', 'Visit Notes', 'Score',
            'Visit Count', 'Visit History',
            ...array_column(ReportController::weeklyTrackingColumns(), 'label'),
            'Global Communion Service', 'Monthly Prayer and Fasting',
            'Testimonies', 'Concerns', 'Prayer Request',
        ];
    }

    public function collection()
    {
        $weekCols = ReportController::weeklyTrackingColumns();

        return $this->records->map(function ($r) use ($weekCols) {
            $visits = $r->visits instanceof Collection
                ? $r->visits->sortBy('visited_at')
                : collect();

            $visitHistory = $visits->map(function ($v) {
                $date    = optional($v->visited_at)->format('Y-m-d');
                $reached = $v->reached ? 'Reached' : 'Not reached';
                $notes   = $v->notes ? " — {$v->notes}" : '';
                return "[{$date}] {$v->method} ({$reached}){$notes}";
            })->implode(' | ');

            $trackings      = $r->weeklyTrackings ?? collect();
            $trackingByWeek = $trackings->keyBy('week');

            $weekValues = array_map(function ($col) use ($trackingByWeek) {
                $wt = $trackingByWeek->get($col['week']);
                if (!$wt) {
                    return '—';
                }
                return $wt->{$col['field']} ? 'Yes' : 'No';
            }, $weekCols);

            $testimonies = $trackings->filter(fn ($wt) => $wt->testimony)
                ->map(fn ($wt) => "W{$wt->week}: {$wt->testimony}")
                ->implode(' | ');

            $concerns = $trackings->filter(fn ($wt) => $wt->concern)
                ->map(fn ($wt) => "W{$wt->week}: {$wt->concern}")
                ->implode(' | ');

            return [
                $r->name ?? '—',
                optional($r->service_date)->format('Y-m-d'),
                $r->week ?? '—',
                optional($r->church)->name ?? '—',
                optional($r->officer)->name ?? '—',
                $r->visit_done ? 'Yes' : 'No',
                $r->visit_date ? optional($r->visit_date)->format('Y-m-d') : '—',
                $r->visit_notes ?? '—',
                $r->score ?? '—',
                $visits->count(),
                $visitHistory ?: '—',
                ...$weekValues,
                ReportController::attendedGlobalCommunion($trackings),
                ReportController::attendedMonthlyPrayerAndFasting($trackings),
                $testimonies ?: '—',
                $concerns ?: '—',
                $r->prayer_request ?? '—',
            ];
        });
    }
}