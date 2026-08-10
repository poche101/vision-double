<?php
// app/Http/Controllers/AnalyticsController.php

namespace App\Http\Controllers;

use App\Models\Church;
use App\Models\FirstTimer;
use App\Services\EmbeddingService;
use Illuminate\Http\Request;

class AnalyticsController extends Controller
{
    public function index()
    {
        $churches = Church::with('group')->orderByDesc('completion_rate')->get();

        $totalFt = $churches->sum('first_timers_count');
        $bornAgainCount = FirstTimer::where('born_again', true)->count();
        $totalFtEntries = FirstTimer::count();
        $baptizedCount = FirstTimer::where('baptized', true)->count();
        $foundationEnrolledCount = FirstTimer::where('foundation_enrolled', true)->count();
        $cellCount = FirstTimer::whereNotNull('cell')->count();

        $stats = [
            ['label' => 'National Retention Rate', 'val' => $totalFt ? round($churches->sum('retained_count') / $totalFt * 100).'%' : '0%', 'sub' => 'Across all churches', 'color' => 'blue'],
            ['label' => 'Conversion Rate', 'val' => $totalFtEntries ? round($bornAgainCount / $totalFtEntries * 100).'%' : '0%', 'sub' => 'Born Again / Total FT', 'color' => 'green'],
            ['label' => 'Baptism Rate', 'val' => $totalFtEntries ? round($baptizedCount / $totalFtEntries * 100).'%' : '0%', 'sub' => 'Of registered first timers', 'color' => 'purple'],
            ['label' => 'Foundation Enrollment', 'val' => $totalFtEntries ? round($foundationEnrolledCount / $totalFtEntries * 100).'%' : '0%', 'sub' => 'Of registered first timers', 'color' => 'gold'],
            ['label' => 'Cell Integration Rate', 'val' => $totalFtEntries ? round($cellCount / $totalFtEntries * 100).'%' : '0%', 'sub' => 'Active cell members', 'color' => 'teal'],
            ['label' => 'Churches Above 70%', 'val' => $churches->where('completion_rate', '>=', 70)->count().' / '.$churches->count(), 'sub' => 'Meeting success definition', 'color' => 'red'],
        ];

        return view('analytics.index', compact('churches', 'stats'));
    }

    public function search()
    {
        return view('analytics.search');
    }

    public function runSearch(Request $request)
    {
        $raw = trim($request->input('q', ''));

        if ($raw === '') {
            return response()->json(['results' => []]);
        }

        $structured = $this->structuredSearch($raw);

        if ($structured->isNotEmpty()) {
            return response()->json([
                'results' => $structured->values(),
                'mode' => 'structured',
            ]);
        }

        $semantic = $this->semanticSearch($raw);

        return response()->json([
            'results' => $semantic->values(),
            'mode' => 'semantic',
        ]);
    }

    /**
     * Fast, precise path for numeric thresholds and exact status filters.
     * Returns an empty collection (not a "no matches" placeholder) when nothing
     * matches, so runSearch() knows to fall through to semantic search.
     */
    protected function structuredSearch(string $raw)
    {
        $q = strtolower($raw);
        $results = collect();

        preg_match('/(\d+)/', $q, $numMatch);
        $num = isset($numMatch[1]) ? (int) $numMatch[1] : null;
        $isBelow = (bool) preg_match('/\b(below|under|less than|<|worse than|lower than)\b/', $q);
        $isAbove = (bool) preg_match('/\b(above|over|more than|greater than|>|higher than|at least)\b/', $q);

        if (str_contains($q, 'retention') || str_contains($q, 'completion rate')) {
            $threshold = $num ?? 60;
            $query = Church::query();
            $isAbove ? $query->where('completion_rate', '>=', $threshold) : $query->where('completion_rate', '<', $threshold);
            $results = $query->get()->map(fn ($c) => [
                'title' => "{$c->name} — {$c->completion_rate}% Retention",
                'type' => 'Church',
                'detail' => "{$c->name} has {$c->first_timers_count} first timers, {$c->retained_count} retained, currently on Week {$c->current_week}.",
            ]);
        } elseif (str_contains($q, 'score') || str_contains($q, 'at risk') || str_contains($q, 'risk')) {
            $threshold = $num ?? 50;
            $query = FirstTimer::with('church');
            $isAbove ? $query->where('score', '>=', $threshold) : $query->where('score', '<', $threshold);
            $results = $query->get()->map(fn ($f) => [
                'title' => "{$f->name} — Score {$f->score}",
                'type' => 'First Timer',
                'detail' => "{$f->name} ({$f->church->name}) is on Week {$f->week} with a retention score of {$f->score}.",
            ]);
        } elseif (preg_match('/\bweek\s*(\d)\b/', $q, $wm)) {
            $week = (int) $wm[1];
            $results = FirstTimer::with('church')->where('week', $week)->get()->map(fn ($f) => [
                'title' => $f->name,
                'type' => 'First Timer',
                'detail' => "{$f->name} ({$f->church->name}) is currently on Week {$week}. Phone: {$f->phone}. Score: {$f->score}.",
            ]);
        } elseif (str_contains($q, 'missed') || str_contains($q, 'stalled') || str_contains($q, 'stuck')) {
            $results = FirstTimer::with('church')->where('week', '<', 3)->get()->map(fn ($f) => [
                'title' => $f->name,
                'type' => 'First Timer',
                'detail' => "{$f->name} from {$f->church->name} appears stalled on Week {$f->week}. Phone: {$f->phone}. Score: {$f->score}.",
            ]);
        } elseif (str_contains($q, '24-hour') || str_contains($q, '24 hour') || str_contains($q, 'no contact') || str_contains($q, 'not contacted') || str_contains($q, 'not visited') || str_contains($q, 'contact')) {
            $results = FirstTimer::with('church')->where('visit_done', false)->get()->map(fn ($f) => [
                'title' => $f->name,
                'type' => 'First Timer',
                'detail' => "{$f->name} ({$f->church->name}) — 24-hour contact not completed. Phone: {$f->phone}.",
            ]);
        } elseif (str_contains($q, 'foundation') && str_contains($q, 'cell')) {
            $results = FirstTimer::with('church')->where('foundation_enrolled', true)->whereNull('cell')->get()->map(fn ($f) => [
                'title' => $f->name,
                'type' => 'First Timer',
                'detail' => "{$f->name} ({$f->church->name}) enrolled in Foundation School but has no cell assignment.",
            ]);
        } elseif (str_contains($q, 'foundation school') || str_contains($q, 'foundation class')) {
            $enrolled = ! str_contains($q, 'not') && ! str_contains($q, "haven't") && ! str_contains($q, 'not yet');
            $results = FirstTimer::with('church')->where('foundation_enrolled', $enrolled)->get()->map(fn ($f) => [
                'title' => $f->name,
                'type' => 'First Timer',
                'detail' => "{$f->name} ({$f->church->name}) is ".($enrolled ? '' : 'not ')."enrolled in Foundation School.",
            ]);
        } elseif (str_contains($q, 'no cell') || str_contains($q, 'unassigned cell') || str_contains($q, 'without a cell')) {
            $results = FirstTimer::with('church')->whereNull('cell')->get()->map(fn ($f) => [
                'title' => $f->name,
                'type' => 'First Timer',
                'detail' => "{$f->name} ({$f->church->name}) has not been assigned to a cell yet.",
            ]);
        } elseif (str_contains($q, 'holy ghost') || str_contains($q, 'holy spirit')) {
            $results = FirstTimer::with('church')->where('born_again', true)->where('holy_ghost', false)->get()->map(fn ($f) => [
                'title' => $f->name,
                'type' => 'First Timer',
                'detail' => "{$f->name} ({$f->church->name}) is Born Again but not yet filled with the Holy Ghost. Week: {$f->week}.",
            ]);
        } elseif (str_contains($q, 'born again') || str_contains($q, 'salvation')) {
            $bornAgain = ! (str_contains($q, 'not') || str_contains($q, "haven't") || str_contains($q, 'never'));
            $results = FirstTimer::with('church')->where('born_again', $bornAgain)->get()->map(fn ($f) => [
                'title' => $f->name,
                'type' => 'First Timer',
                'detail' => "{$f->name} ({$f->church->name}) has ".($bornAgain ? 'given their life to Christ.' : 'not yet made a decision for Christ.'),
            ]);
        } elseif (str_contains($q, 'baptiz')) {
            $baptized = ! (str_contains($q, 'not') || str_contains($q, "haven't") || str_contains($q, 'never'));
            $results = FirstTimer::with('church')->where('baptized', $baptized)->get()->map(fn ($f) => [
                'title' => $f->name,
                'type' => 'First Timer',
                'detail' => "{$f->name} ({$f->church->name}) has ".($baptized ? 'been baptized by immersion.' : 'not yet been baptized.'),
            ]);
        } elseif (str_contains($q, 'officer')) {
            $unassigned = str_contains($q, 'no officer') || str_contains($q, 'unassigned') || str_contains($q, 'without');
            $query = FirstTimer::with(['church', 'officer']);
            $query = $unassigned ? $query->whereNull('follow_up_officer_id') : $query->whereNotNull('follow_up_officer_id');
            $results = $query->get()->map(fn ($f) => [
                'title' => $f->name,
                'type' => 'First Timer',
                'detail' => $unassigned
                    ? "{$f->name} ({$f->church->name}) has no follow-up officer assigned."
                    : "{$f->name} ({$f->church->name}) is being followed up by ".optional($f->officer)->name.'.',
            ]);
        } elseif (str_contains($q, 'testimon') || str_contains($q, 'praise report')) {
            $results = \App\Models\WeeklyTracking::with('firstTimer.church')
                ->whereNotNull('testimony')->where('testimony', '!=', '')->get()
                ->filter(fn ($t) => $t->firstTimer)
                ->map(fn ($t) => [
                    'title' => $t->firstTimer->name.' — Week '.$t->week,
                    'type' => 'Testimony',
                    'detail' => "\"{$t->testimony}\" — shared by {$t->firstTimer->name} ({$t->firstTimer->church->name}) in Week {$t->week}.",
                ]);
        } elseif (str_contains($q, 'concern') || str_contains($q, 'prayer point') || str_contains($q, 'prayer request')) {
            $results = \App\Models\WeeklyTracking::with('firstTimer.church')
                ->whereNotNull('concern')->where('concern', '!=', '')->get()
                ->filter(fn ($t) => $t->firstTimer)
                ->map(fn ($t) => [
                    'title' => $t->firstTimer->name.' — Week '.$t->week,
                    'type' => 'Concern',
                    'detail' => "\"{$t->concern}\" — raised by {$t->firstTimer->name} ({$t->firstTimer->church->name}) in Week {$t->week}.",
                ]);
        } elseif (str_contains($q, 'group')) {
            $group = \App\Models\Group::all()->first(fn ($g) => str_contains($q, strtolower(str_replace(' group', '', $g->name))));
            if ($group) {
                $results = Church::where('group_id', $group->id)->get()->map(fn ($c) => [
                    'title' => "{$c->name} — {$group->name}",
                    'type' => 'Church',
                    'detail' => "{$c->name} has {$c->first_timers_count} first timers, {$c->retained_count} retained ({$c->completion_rate}% completion).",
                ]);
            }
        } elseif (str_contains($q, 'first timer') && ($isAbove || $isBelow) && $num !== null) {
            $query = Church::query();
            $isAbove ? $query->where('first_timers_count', '>=', $num) : $query->where('first_timers_count', '<', $num);
            $results = $query->get()->map(fn ($c) => [
                'title' => "{$c->name} — {$c->first_timers_count} First Timers",
                'type' => 'Church',
                'detail' => "{$c->name} has {$c->first_timers_count} registered first timers across {$c->current_week} weeks of tracking.",
            ]);
        }

        // Exact name / phone / cell keyword lookup — still part of the "fast path"
        if ($results->isEmpty()) {
            $keyword = trim($raw);

            $matchedFt = FirstTimer::with('church')
                ->where('name', 'like', "%{$keyword}%")
                ->orWhere('phone', 'like', "%{$keyword}%")
                ->orWhere('cell', 'like', "%{$keyword}%")
                ->get()
                ->map(fn ($f) => [
                    'title' => $f->name,
                    'type' => 'First Timer',
                    'detail' => "{$f->name} ({$f->church->name}) — Week {$f->week}, Score {$f->score}, Phone {$f->phone}.",
                ]);

            $matchedChurch = Church::with('group')
                ->where('name', 'like', "%{$keyword}%")
                ->get()
                ->map(fn ($c) => [
                    'title' => $c->name,
                    'type' => 'Church',
                    'detail' => "{$c->name} ({$c->group?->name}) — {$c->first_timers_count} first timers, {$c->completion_rate}% retention, Week {$c->current_week}.",
                ]);

            $results = $matchedFt->concat($matchedChurch);
        }

        return $results;
    }

    /**
     * Semantic fallback: embeds the query, compares against every stored
     * embedding via cosine similarity, and returns the closest matches.
     */
    protected function semanticSearch(string $query, int $limit = 15, float $threshold = 0.3)
    {
        $embedder = app(EmbeddingService::class);
        $queryEmbedding = $embedder->embedQuery($query);

        if (empty($queryEmbedding)) {
            return collect([[
                'title' => 'Search unavailable',
                'type' => 'General',
                'detail' => 'Semantic search is temporarily unavailable. Try a more specific keyword like a church name, a percentage, "baptized", "cell", "officer", or "testimony".',
            ]]);
        }

        $ftResults = FirstTimer::with('church')
            ->whereNotNull('embedding')
            ->get()
            ->map(function ($f) use ($embedder, $queryEmbedding) {
                $f->similarity = $embedder->cosineSimilarity($queryEmbedding, $f->embedding);
                return $f;
            })
            ->filter(fn ($f) => $f->similarity >= $threshold)
            ->sortByDesc('similarity')
            ->take($limit)
            ->map(fn ($f) => [
                'title' => $f->name,
                'type' => 'First Timer',
                'detail' => "{$f->name} ({$f->church->name}) — Week {$f->week}, Score {$f->score}, Phone {$f->phone}.",
                'relevance' => round($f->similarity, 3),
            ]);

        $churchResults = Church::with('group')
            ->whereNotNull('embedding')
            ->get()
            ->map(function ($c) use ($embedder, $queryEmbedding) {
                $c->similarity = $embedder->cosineSimilarity($queryEmbedding, $c->embedding);
                return $c;
            })
            ->filter(fn ($c) => $c->similarity >= $threshold)
            ->sortByDesc('similarity')
            ->take(5)
            ->map(fn ($c) => [
                'title' => $c->name,
                'type' => 'Church',
                'detail' => "{$c->name} ({$c->group?->name}) — {$c->first_timers_count} first timers, {$c->completion_rate}% retention, Week {$c->current_week}.",
                'relevance' => round($c->similarity, 3),
            ]);

        $combined = $ftResults->concat($churchResults)->sortByDesc('relevance')->values()->take($limit);

        if ($combined->isEmpty()) {
            return collect([[
                'title' => 'No matches',
                'type' => 'General',
                'detail' => 'No records seemed relevant to that query. Try mentioning a church name, a number/percentage, a week, or a keyword like "baptized", "cell", "officer", or "testimony".',
            ]]);
        }

        return $combined;
    }
}