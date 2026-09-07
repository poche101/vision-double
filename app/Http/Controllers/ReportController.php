<?php

namespace App\Http\Controllers;

use App\Exports\ReportExport;
use App\Models\Church;
use App\Models\FirstTimer;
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
            $query->where('assimilation_status', 'retained'); // adjust to your actual column
        }

        $records  = $query->with(['followUpOfficer', 'church'])->orderBy('service_date')->get();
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

        return response()->streamDownload(function () use ($records) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['Name', 'Service Date', 'Follow-Up Officer', 'Prayer Request', 'Church']);

            foreach ($records as $r) {
                fputcsv($handle, [
                    $r->name ?? $r->full_name ?? '—',
                    optional($r->service_date)->format('Y-m-d'),
                    optional($r->followUpOfficer)->name ?? '—',
                    $r->prayer_request ?? '—',
                    optional($r->church)->name ?? '—',
                ]);
            }

            fclose($handle);
        }, "{$filename}.csv", $headers);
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