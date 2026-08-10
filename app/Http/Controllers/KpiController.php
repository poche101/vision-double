<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\FsClass;
use App\Models\Group;
use App\Models\KpiDay1;
use App\Models\KpiWeekly;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class KpiController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        // The aggregate, cross-church dashboard is Super Admin only (route middleware
        // already enforces this, but we guard here too in case of future route changes).
        abort_unless($user->isSuperAdmin(), 403);

        $scope = $request->input('scope', 'zone');
        $groups = Group::with('churches')->get();
        $allChurches = Church::with(['kpiWeeklies', 'group', 'firstTimers'])->get();

        $viewChurches = $allChurches;
        $scopeLabel = 'All Churches';

        if (str_starts_with($scope, 'group-')) {
            $groupId = (int) str_replace('group-', '', $scope);
            $group = $groups->firstWhere('id', $groupId);
            if ($group) {
                $viewChurches = $allChurches->where('group_id', $group->id)->values();
                $scopeLabel = $group->name;
            }
        } elseif (str_starts_with($scope, 'church-')) {
            $churchId = (int) str_replace('church-', '', $scope);
            $viewChurches = $allChurches->where('id', $churchId)->values();
            $scopeLabel = optional($viewChurches->first())->name ?? '';
        }

        return view('kpi.superadmin', compact('groups', 'allChurches', 'viewChurches', 'scope', 'scopeLabel'));
    }

    /**
     * Church's own data-entry screen. Day-1 Milestones, Foundation School
     * classes, Church Service Attendance, and Cell Meetings are now computed 
     * automatically from real FirstTimer/WeeklyTracking records (see Church model).
     */
    public function report()
    {
        $user = Auth::user();
        $church = Church::with(['kpiWeeklies'])->findOrFail($user->church_id);

        $day1 = $church->computedDay1();
        $fsByClass = $church->computedFsClasses();
        $serviceByWeek = $church->computedServiceJourney();
        $cellByWeek = $church->computedCellJourney(); // Computed automatically from WeeklyTracking

        return view('kpi.church', compact('church', 'day1', 'fsByClass', 'serviceByWeek', 'cellByWeek'));
    }

    public function saveWeekly(Request $request, Church $church)
    {
        $this->authorizeChurch($church);

        $weeks = $request->input('weeks', []);

        foreach ($weeks as $week => $vals) {
            KpiWeekly::updateOrCreate(
                ['church_id' => $church->id, 'week' => (int) $week],
                [
                    'followup'    => $vals['followup'] ?? 0,
                    'cell'        => $vals['cell'] ?? 0,
                    'communion'   => $vals['communion'] ?? 0, // Added Global Communion support
                    'evangelism'  => $vals['evangelism'] ?? 0,
                    'partnership' => $vals['partnership'] ?? 0,
                ]
            );
        }

        return back()->with('success', 'Weekly journey data saved and dashboard updated!');
    }

    protected function authorizeChurch(Church $church): void
    {
        $user = Auth::user();
        if ($user->isChurch() && $church->id !== $user->church_id) {
            abort(403);
        }
    }
}