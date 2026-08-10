<?php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\FirstTimer;
use App\Models\FollowUpOfficer;
use App\Models\WeeklyTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FirstTimerController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = FirstTimer::with(['church', 'officer']);

        if ($user->isChurch()) {
            $query->where('church_id', $user->church_id);
        }

        if ($request->filled('church_id') && $user->isSuperAdmin()) {
            $query->where('church_id', $request->church_id);
        }

        if ($request->filled('week')) {
            $query->where('week', $request->week);
        }

        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(fn ($w) => $w->where('name', 'like', "%$search%")->orWhere('phone', 'like', "%$search%"));
        }

        $firstTimers = $query->orderByDesc('created_at')->get();
        $churches = $user->isSuperAdmin() ? Church::orderBy('name')->get() : collect();

        return view('first-timers.index', compact('firstTimers', 'churches', 'user'));
    }

    public function create()
    {
        $user = Auth::user();
        $officers = FollowUpOfficer::where('church_id', $user->church_id)->orderBy('name')->get();

        return view('first-timers.register', compact('officers'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:30'],
            'address' => ['nullable', 'string', 'max:255'],
            'service_day' => ['nullable', 'in:Sunday,Wednesday'],
            'service_date' => ['nullable', 'date'],
            'born_again' => ['nullable', 'boolean'],
            'holy_ghost' => ['nullable', 'boolean'],
            'baptized' => ['nullable', 'boolean'],
            'foundation_enrolled' => ['nullable', 'boolean'],
            'prayer_request' => ['nullable', 'string'],
            'prayer_prayed' => ['nullable', 'boolean'],
            'cell' => ['nullable', 'string', 'max:100'],
            'follow_up_officer_id' => ['nullable', 'exists:follow_up_officers,id'],
            'visit_done' => ['nullable', 'boolean'],
            'visit_date' => ['nullable', 'date'],
            'visit_notes' => ['nullable', 'string'],
        ]);

        $churchId = $user->isChurch() ? $user->church_id : $request->input('church_id');

        $firstTimer = FirstTimer::create(array_merge($data, [
            'church_id' => $churchId,
            'week' => 1,
            'score' => 20,
        ]));

        WeeklyTracking::create(['first_timer_id' => $firstTimer->id, 'week' => 1]);

        // Bump the church's aggregate first-timer count
        if ($church = $firstTimer->church) {
            $church->increment('first_timers_count');
        }

        return redirect()->route('first-timers.index')
            ->with('success', 'First timer registered! 6-week journey started automatically.');
    }
}
