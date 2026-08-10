<?php

namespace App\Http\Controllers;

use App\Models\FirstTimer;
use App\Models\FollowUpVisit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FollowUpController extends Controller
{
    public function index()
    {
        $officer = Auth::user()->officer;
        abort_if(! $officer, 404, 'No officer profile linked to this account.');

        $firstTimers = FirstTimer::with('church')
            ->where('follow_up_officer_id', $officer->id)
            ->orderByRaw('visit_done asc')
            ->orderBy('name')
            ->get();

        $stats = [
            'total' => $firstTimers->count(),
            'pending' => $firstTimers->where('visit_done', false)->count(),
            'atRisk' => $firstTimers->where('score', '<', 50)->count(),
            'completed' => $firstTimers->where('week', '>=', 6)->count(),
        ];

        $recentVisits = FollowUpVisit::with('firstTimer')
            ->where('follow_up_officer_id', $officer->id)
            ->latest('visited_at')
            ->limit(6)
            ->get();

        return view('follow-up.index', compact('officer', 'firstTimers', 'stats', 'recentVisits'));
    }

    public function show(FirstTimer $firstTimer)
    {
        $officer = Auth::user()->officer;
        $this->authorizeAccess($firstTimer, $officer);

        $visits = $firstTimer->visits()->get();

        return view('follow-up.show', compact('firstTimer', 'visits', 'officer'));
    }

    public function storeVisit(Request $request, FirstTimer $firstTimer)
    {
        $officer = Auth::user()->officer;
        $this->authorizeAccess($firstTimer, $officer);

        $data = $request->validate([
            'method' => ['required', 'in:call,whatsapp,home_visit,sms,other'],
            'reached' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string'],
            'visited_at' => ['required', 'date'],
        ]);

        FollowUpVisit::create(array_merge($data, [
            'first_timer_id' => $firstTimer->id,
            'follow_up_officer_id' => $officer->id,
            'week' => $firstTimer->week,
            'reached' => $request->boolean('reached'),
        ]));

        if (! $firstTimer->visit_done) {
            $firstTimer->update([
                'visit_done' => true,
                'visit_date' => $data['visited_at'],
                'visit_notes' => $data['notes'] ?? $firstTimer->visit_notes,
            ]);
        }

        return back()->with('success', 'Visit logged for '.$firstTimer->name.'.');
    }

    protected function authorizeAccess(FirstTimer $firstTimer, $officer): void
    {
        abort_if(! $officer || $firstTimer->follow_up_officer_id !== $officer->id, 403);
    }
}
