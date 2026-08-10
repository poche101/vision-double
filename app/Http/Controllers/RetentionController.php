<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\FirstTimer;
use App\Models\WeeklyTracking;

class RetentionController extends Controller
{
    public function index()
    {
        $churches = Church::all();
        $totalFt = max($churches->sum('first_timers_count'), 1);
        $totalRetained = $churches->sum('retained_count');

        // Real week-by-week funnel: how many first-timers currently sit at or beyond each week
        $sample = FirstTimer::all();
        $sampleTotal = max($sample->count(), 1);
        $stageLabels = [1 => 'Started', 6 => 'Completed'];
        $funnel = [];
        for ($w = 1; $w <= 6; $w++) {
            $count = $sample->where('week', '>=', $w)->count();
            $funnel[] = [
                'label' => "Week {$w} — ".($stageLabels[$w] ?? 'Active'),
                'pct' => round($count / $sampleTotal * 100),
                'count' => $count,
            ];
        }

        $bornAgainCount = FirstTimer::where('born_again', true)->count();
        $baptizedCount = FirstTimer::where('baptized', true)->count();
        $foundationEnrolledCount = FirstTimer::where('foundation_enrolled', true)->count();
        $cellCount = FirstTimer::whereNotNull('cell')->count();

        // Foundation completion & attendance consistency are only knowable from actual
        // submitted weekly tracking entries — not from static FirstTimer flags.
        $foundationEntries = WeeklyTracking::whereNotNull('foundation')->get();
        $foundationCompletion = $foundationEntries->count()
            ? round($foundationEntries->where('foundation', true)->count() / $foundationEntries->count() * 100)
            : null;

        $retentionRate = round($totalRetained / $totalFt * 100);

        $kpis = [
            ['kpi' => 'Retention Rate (Primary)', 'val' => $retentionRate.'%', 'target' => '70%', 'met' => $retentionRate >= 70],
            ['kpi' => 'Conversion Rate', 'val' => round($bornAgainCount / $sampleTotal * 100).'%', 'target' => '80%', 'met' => $bornAgainCount / $sampleTotal >= 0.8],
            ['kpi' => 'Baptism Rate', 'val' => round($baptizedCount / $sampleTotal * 100).'%', 'target' => '40%', 'met' => $baptizedCount / $sampleTotal >= 0.4],
            ['kpi' => 'Foundation Enrollment', 'val' => round($foundationEnrolledCount / $sampleTotal * 100).'%', 'target' => '75%', 'met' => $foundationEnrolledCount / $sampleTotal >= 0.75],
            ['kpi' => 'Foundation Completion', 'val' => $foundationCompletion !== null ? $foundationCompletion.'%' : 'No data yet', 'target' => '70%', 'met' => $foundationCompletion !== null && $foundationCompletion >= 70],
            ['kpi' => 'Cell Integration', 'val' => round($cellCount / $sampleTotal * 100).'%', 'target' => '60%', 'met' => $cellCount / $sampleTotal >= 0.6],
        ];

        return view('retention.index', compact('funnel', 'kpis'));
    }
}
