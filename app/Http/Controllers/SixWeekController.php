<?php

namespace App\Http\Controllers;

use App\Models\FirstTimer;
use App\Models\WeeklyTracking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SixWeekController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = FirstTimer::with('church');

        if ($user->isChurch()) {
            $query->where('church_id', $user->church_id);
        } elseif ($user->isOfficer()) {
            $officer = $user->officer;
            abort_if(! $officer, 404, 'No officer profile linked to this account.');
            $query->where('follow_up_officer_id', $officer->id);
        }

        if ($request->filled('church_id') && $user->isSuperAdmin()) {
            $query->where('church_id', $request->church_id);
        }

        $firstTimers = $query->orderBy('name')->get();
        $churches = $user->isSuperAdmin() ? \App\Models\Church::orderBy('name')->get() : collect();

        $selected = null;
        if ($request->filled('ft')) {
            $selected = FirstTimer::find($request->ft);
        }

        return view('six-week.index', compact('firstTimers', 'churches', 'selected'));
    }

    public function show(Request $request, FirstTimer $firstTimer, int $week)
    {
        $this->authorizeView($firstTimer);

        $tracking = WeeklyTracking::firstOrCreate(
            ['first_timer_id' => $firstTimer->id, 'week' => $week],
        );

        $isEditable = $week === $firstTimer->week && $this->canEdit($firstTimer);

        return view('six-week.partials.week-form', compact('firstTimer', 'tracking', 'week', 'isEditable'));
    }

    public function save(Request $request, FirstTimer $firstTimer, int $week)
    {
        // Only the Follow-Up Officer assigned to this first-timer may submit tracking,
        // and only for the currently active week — never trust the UI alone for this.
        if (! $this->canEdit($firstTimer)) {
            abort(403, 'Only this first-timer\'s assigned Follow-Up Officer can submit tracking.');
        }
        if ($week !== $firstTimer->week) {
            abort(422, "Week {$week} is not the active week for {$firstTimer->name}.");
        }

        $data = $request->validate([
            'sunday' => ['nullable', 'boolean'],
            'wednesday' => ['nullable', 'boolean'],
            'foundation' => ['nullable', 'boolean'],
            'extra_value' => ['nullable', 'boolean'],
            'testimony' => ['nullable', 'string'],
            'concern' => ['nullable', 'string'],
        ]);

        $extraKeys = [
            1 => 'globalPrayer', 2 => 'cell', 3 => 'communion',
            4 => 'hslhsPublicity', 5 => 'hslhs', 6 => 'soulWinning',
        ];

        WeeklyTracking::updateOrCreate(
            ['first_timer_id' => $firstTimer->id, 'week' => $week],
            array_merge($data, [
                'extra_key' => $extraKeys[$week] ?? null,
                'submitted_by' => Auth::id(),
                'submitted_at' => now(),
            ])
        );

        // Simple score bump for engagement
        $firstTimer->increment('score', 3);
        if ($firstTimer->score > 100) {
            $firstTimer->update(['score' => 100]);
        }

        // Auto-unlock the next week on a valid save — this is the fix for the bug where
        // Week 2 stayed locked forever unless a separate "Advance" action was also clicked.
        $message = "Week {$week} data saved for {$firstTimer->name}!";
        if ($week < 6) {
            $firstTimer->increment('week');
            WeeklyTracking::firstOrCreate([
                'first_timer_id' => $firstTimer->id,
                'week' => $firstTimer->week,
            ]);
            $message .= " Week {$firstTimer->week} is now unlocked.";
        } else {
            if ($firstTimer->church) {
                $firstTimer->church->increment('retained_count');
            }
            $message .= ' 6-week journey complete!';
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'message' => $message,
                'week' => $firstTimer->fresh()->week,
            ]);
        }

        return back()->with('success', $message);
    }

    /**
     * Anyone with route access (superadmin, church, assigned officer) can VIEW tracking.
     * Church is scoped to its own first-timers; officer to their own assigned first-timers.
     */
    protected function authorizeView(FirstTimer $firstTimer): void
    {
        $user = Auth::user();

        if ($user->isChurch() && $firstTimer->church_id !== $user->church_id) {
            abort(403);
        }

        if ($user->isOfficer()) {
            $officer = $user->officer;
            if (! $officer || $firstTimer->follow_up_officer_id !== $officer->id) {
                abort(403);
            }
        }
    }

    /**
     * Only the Follow-Up Officer assigned to this specific first-timer can edit tracking.
     * Church and Super Admin are always read-only here, regardless of route access.
     */
    protected function canEdit(FirstTimer $firstTimer): bool
    {
        $user = Auth::user();

        if (! $user->isOfficer()) {
            return false;
        }

        $officer = $user->officer;

        return $officer && $firstTimer->follow_up_officer_id === $officer->id;
    }
}
