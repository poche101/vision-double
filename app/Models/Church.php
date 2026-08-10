<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Church extends Model
{
    protected $fillable = [
        'group_id', 
        'name', 
        'first_timers_count', 
        'retained_count', 
        'current_week', 
        'completion_rate',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'embedding' => 'array',
    ];

    /**
     * Flatten this church's stats into natural-language text for embedding.
     */
    public function toEmbeddingText(): string
    {
        $parts = [
            $this->name,
            'part of '.optional($this->group)->name.' group',
            "{$this->first_timers_count} first timers registered",
            "{$this->retained_count} retained",
            "{$this->completion_rate}% completion / retention rate",
            $this->completion_rate >= 70 ? 'meeting the church growth success definition' : 'below the church growth success threshold',
            "currently on week {$this->current_week} of the assimilation journey",
        ];

        return implode('. ', array_filter($parts));
    }

    // =========================================================
    // Relationships
    // =========================================================

    public function group()
    {
        return $this->belongsTo(Group::class);
    }

    public function firstTimers()
    {
        return $this->hasMany(FirstTimer::class);
    }

    public function followUpOfficers()
    {
        return $this->hasMany(FollowUpOfficer::class);
    }

    public function messageThread()
    {
        return $this->hasOne(MessageThread::class);
    }

    public function kpiDay1()
    {
        return $this->hasOne(KpiDay1::class);
    }

    public function kpiWeeklies()
    {
        return $this->hasMany(KpiWeekly::class)->orderBy('week');
    }

    public function fsClasses()
    {
        return $this->hasMany(FsClass::class)->orderBy('class_number');
    }

    public function admins()
    {
        return $this->hasMany(User::class);
    }

    // =========================================================
    // Computed KPIs — derived live from FirstTimer / WeeklyTracking
    // records instead of being manually typed in by the church.
    // =========================================================

    /**
     * Day-1 Milestones: every one of these already exists as a real flag
     * on FirstTimer, so there's no reason to make a church re-type a count
     * that's just a tally of records already in the system.
     */
    public function computedDay1(): array
    {
        $fts = $this->firstTimers;
        $total = $fts->count();

        return [
            'total' => $total,
            'holy_ghost' => $fts->where('holy_ghost', true)->count(),
            'baptized' => $fts->where('baptized', true)->count(),
            'fs_enrolled' => $fts->where('foundation_enrolled', true)->count(),
            'fs_day1' => $fts->where('foundation_enrolled', true)->count(),
            'contact_24h' => $fts->where('visit_done', true)->count(),
            'cell_day1' => $fts->whereNotNull('cell')->count(),
            'followup_day1' => $fts->whereNotNull('follow_up_officer_id')->count(),
        ];
    }

    /**
     * Foundation School Journey, Class 1-6: "Class N" is read as "attended
     * the Foundation School portion of Week N's tracking".
     */
    public function computedFsClasses(): array
    {
        $ftIds = $this->firstTimers()->pluck('id');
        $enrolled = $this->firstTimers()->where('foundation_enrolled', true)->count();

        $result = [];
        for ($n = 1; $n <= 6; $n++) {
            $count = WeeklyTracking::whereIn('first_timer_id', $ftIds)
                ->where('week', $n)->where('foundation', true)->count();
            $result[$n] = [
                'count' => $count,
                'enrolled' => $enrolled,
                'pct' => $enrolled ? round($count / $enrolled * 100) : 0,
            ];
        }

        return $result;
    }

    /**
     * Church Service Attendance journey (Weeks 1-6):
     * Considers a first-timer present if they attended either Sunday OR Wednesday service.
     */
    public function computedServiceJourney(): array
    {
        $ftIds = $this->firstTimers()->pluck('id');
        $total = max($ftIds->count(), 1);

        $result = [];
        for ($n = 1; $n <= 6; $n++) {
            $count = WeeklyTracking::whereIn('first_timer_id', $ftIds)
                ->where('week', $n)
                ->where(function ($query) {
                    $query->where('sunday', true)
                          ->orWhere('wednesday', true);
                })
                ->count();
            $result[$n] = round($count / $total * 100);
        }

        return $result;
    }

    /**
     * Cell Attendance journey (Weeks 1-6):
     * Computed directly from WeeklyTracking.cell_meeting.
     */
    public function computedCellJourney(): array
    {
        $ftIds = $this->firstTimers()->pluck('id');
        $total = max($ftIds->count(), 1);

        $result = [];
        for ($n = 1; $n <= 6; $n++) {
            $count = WeeklyTracking::whereIn('first_timer_id', $ftIds)
                ->where('week', $n)
                ->where('cell_meeting', true)
                ->count();
            $result[$n] = round($count / $total * 100);
        }

        return $result;
    }

    /**
     * Global Communion journey (Weeks 1-6):
     * Computed directly from WeeklyTracking.global_communion.
     */
    public function computedCommunionJourney(): array
    {
        $ftIds = $this->firstTimers()->pluck('id');
        $total = max($ftIds->count(), 1);

        $result = [];
        for ($n = 1; $n <= 6; $n++) {
            $count = WeeklyTracking::whereIn('first_timer_id', $ftIds)
                ->where('week', $n)
                ->where('global_communion', true)
                ->count();
            $result[$n] = round($count / $total * 100);
        }

        return $result;
    }
}