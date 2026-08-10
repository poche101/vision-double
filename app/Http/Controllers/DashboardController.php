<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\FirstTimer;
use App\Models\FollowUpVisit;
use App\Models\Message;
use App\Models\MessageThread;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->isSuperAdmin()) {
            return $this->superAdmin();
        }

        if ($user->isOfficer()) {
            return redirect()->route('follow-up.index');
        }

        return $this->church($user->church_id);
    }

    protected function superAdmin()
    {
        $churches = Church::with('group')->orderByDesc('completion_rate')->get();

        $totalFt = $churches->sum('first_timers_count');
        $totalRetained = $churches->sum('retained_count');
        $avgRetention = $totalFt > 0 ? round($totalRetained / $totalFt * 100) : 0;
        $above70 = $churches->where('completion_rate', '>=', 70)->count();

        $threads = MessageThread::with(['church', 'messages' => fn ($q) => $q->latest()->limit(1)])
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $alerts = [
            ['text' => 'Ogombo Church — 2 first-timers missed Week 3', 'type' => 'warning'],
            ['text' => 'A first timer has had no contact in 2 weeks', 'type' => 'danger'],
            ['text' => 'Lekki Church completed Week 5 tracking', 'type' => 'success'],
            ['text' => 'Ikoyi Church — Week 6 data pending', 'type' => 'info'],
        ];

        return view('dashboard.superadmin', compact('churches', 'totalFt', 'totalRetained', 'avgRetention', 'above70', 'threads', 'alerts'));
    }

    protected function church(?int $churchId)
    {
        $church = Church::with('group')->findOrFail($churchId);
        $myFirstTimers = FirstTimer::where('church_id', $church->id)->latest()->limit(4)->get();
        $needFollowUp = FirstTimer::where('church_id', $church->id)->where('visit_done', false)->count();

        return view('dashboard.church', compact('church', 'myFirstTimers', 'needFollowUp'));
    }
}
