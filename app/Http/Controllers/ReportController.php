<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Church;
use App\Models\FirstTimer;
use App\Models\WeeklyTracking;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $churches = $user->isSuperAdmin() ? Church::orderBy('name')->get() : collect();

        $recent = [
            ['name' => 'Weekly Report – Current Week', 'date' => now()->subDays(2)->format('M j, Y'), 'size' => '1.2 MB'],
            ['name' => 'Monthly Report – Last Month', 'date' => now()->subDays(20)->format('M j, Y'), 'size' => '3.4 MB'],
            ['name' => 'First Timer Register', 'date' => now()->subDays(5)->format('M j, Y'), 'size' => '0.8 MB'],
            ['name' => 'Retention Analysis', 'date' => now()->subDays(10)->format('M j, Y'), 'size' => '2.1 MB'],
        ];

        return view('reports.index', compact('churches', 'recent'));
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'type'      => 'required|string',
            'church_id' => 'nullable',
            'start'     => 'required|date',
            'end'       => 'required|date|after_or_equal:start',
            'format'    => 'required|in:pdf,excel,csv',
        ]);

        $user  = Auth::user();
        $start = Carbon::parse($validated['start'])->startOfDay();
        $end   = Carbon::parse($validated['end'])->endOfDay();

        $query = FirstTimer::whereBetween('service_date', [$start, $end]);

        if ($user->isSuperAdmin()) {
            if (!empty($validated['church_id']) && $validated['church_id'] !== 'all') {
                $query->where('church_id', $validated['church_id']);
            }
        } else {
            $query->where('church_id', $user->church_id);
        }

        if ($validated['type'] === 'retention_report') {
    $query->where('week', '>=', 6);
}

        // 'visits' + 'weeklyTrackings' are needed so the exports below
        // can include each person's full follow-up trail, not just
        // their FirstTimer row.
        $records  = $query->with(['officer', 'church', 'visits', 'weeklyTrackings'])->orderBy('service_date')->get();
        $filename = 'report-' . $validated['type'] . '-' . now()->format('Ymd_His');

        return match ($validated['format']) {
            'csv'   => $this->downloadCsv($records, $filename),
            'excel' => $this->downloadExcel($records, $filename),
            'pdf'   => $this->downloadPdf($records, $filename, $validated),
        };
    }

    private function downloadCsv($records, string $filename)
    {
        $headers = [
            'Content-Type'        => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"{$filename}.csv\"",
        ];

        $weekCols = $this->weeklyTrackingColumns();

        return response()->streamDownload(function () use ($records, $weekCols) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Name', 'Service Date', 'Week', 'Church', 'Follow-Up Officer',
                'Visit Done', 'Visit Date', 'Visit Notes', 'Score',
                'Visit Count', 'Visit History',
                ...array_column($weekCols, 'label'),
                'Global Communion Service', 'Monthly Prayer and Fasting',
                'Testimonies', 'Concerns', 'Prayer Request',
            ]);

            foreach ($records as $r) {
                $visits = $r->visits instanceof \Illuminate\Support\Collection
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

                fputcsv($handle, [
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
                    $this->attendedGlobalCommunion($trackings),
                    $this->attendedMonthlyPrayerAndFasting($trackings),
                    $testimonies ?: '—',
                    $concerns ?: '—',
                    $r->prayer_request ?? '—',
                ]);
            }

            fclose($handle);
        }, "{$filename}.csv", $headers);
    }

    // Shared by CSV/Excel: one column per attendance checkbox, per
    // week, EXCEPT Global Communion Service and Monthly Prayer and
    // Fasting — those are monthly, not weekly, so they're each a
    // single standalone column instead (see attendedGlobalCommunion()
    // and attendedMonthlyPrayerAndFasting() below).
    //
    // Sunday, Wednesday, Cell Meeting, and Foundation School repeat
    // every week since they're genuinely weekly. The "special
    // activity" column for weeks 2–6 is labeled per
    // WeeklyTracking::WEEK_EXTRA_LABELS since that activity differs
    // by week (week 1's, "Monthly Prayer and Fasting", is pulled out
    // as its own standalone column above instead).
    public static function weeklyTrackingColumns(): array
    {
        $fixed = [
            'sunday'       => 'Sunday Service',
            'wednesday'    => 'Wednesday Service',
            'cell_meeting' => 'Cell Meeting',
            'foundation'   => 'Foundation School',
        ];

        $cols = [];
        foreach (range(1, 6) as $week) {
            foreach ($fixed as $field => $label) {
                $cols[] = ['week' => $week, 'field' => $field, 'label' => "Week {$week} - {$label}"];
            }

            if ($week === 1) {
                continue; // "Monthly Prayer and Fasting" — standalone column instead.
            }

            $extraLabel = WeeklyTracking::WEEK_EXTRA_LABELS[$week] ?? 'Special Activity';
            $cols[] = ['week' => $week, 'field' => 'extra_value', 'label' => "Week {$week} - {$extraLabel}"];
        }

        return $cols;
    }

    // Global Communion happens monthly, not weekly — "Yes" if the
    // person was marked present for it in any of their tracked weeks.
    public static function attendedGlobalCommunion($trackings): string
    {
        return $trackings->contains(fn ($wt) => (bool) $wt->global_communion) ? 'Yes' : 'No';
    }

    // Also monthly — this is specifically week 1's "extra" activity
    // (see WeeklyTracking::WEEK_EXTRA_LABELS[1]).
    public static function attendedMonthlyPrayerAndFasting($trackings): string
    {
        $wt = $trackings->firstWhere('week', 1);

        return ($wt && $wt->extra_value) ? 'Yes' : 'No';
    }

    private function downloadExcel($records, string $filename)
    {
        if (!class_exists(\Maatwebsite\Excel\Facades\Excel::class)) {
            abort(501, 'Excel export requires: composer require maatwebsite/excel');
        }

        return \Maatwebsite\Excel\Facades\Excel::download(
            new ReportExport($records),
            "{$filename}.xlsx"
        );
    }

    private function downloadPdf($records, string $filename, array $meta)
    {
        if (!class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            abort(501, 'PDF export requires: composer require barryvdh/laravel-dompdf');
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('reports.pdf', [
            'records' => $records,
            'type'    => $meta['type'],
            'start'   => $meta['start'],
            'end'     => $meta['end'],
        ]);

        return $pdf->download("{$filename}.pdf");
    }
}