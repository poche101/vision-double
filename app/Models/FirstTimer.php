<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FirstTimer extends Model
{
    protected $fillable = [
        'church_id', 'follow_up_officer_id', 'name', 'phone', 'address',
        'born_again', 'holy_ghost', 'baptized', 'foundation_enrolled',
        'week', 'score', 'cell', 'visit_done', 'visit_date', 'visit_notes',
        'prayer_request', 'prayer_prayed', 'service_date', 'service_day',
    ];

    protected function casts(): array
    {
        return [
            'born_again' => 'boolean',
            'holy_ghost' => 'boolean',
            'baptized' => 'boolean',
            'foundation_enrolled' => 'boolean',
            'visit_done' => 'boolean',
            'prayer_prayed' => 'boolean',
            'visit_date' => 'date',
            'service_date' => 'date',
            'embedding' => 'array',
        ];
    }

    public function church()
    {
        return $this->belongsTo(Church::class);
    }

    public function officer()
    {
        return $this->belongsTo(FollowUpOfficer::class, 'follow_up_officer_id');
    }

    public function weeklyTrackings()
    {
        return $this->hasMany(WeeklyTracking::class)->orderBy('week');
    }

    public function visits()
    {
        return $this->hasMany(FollowUpVisit::class)->orderByDesc('visited_at');
    }

    public function statusBadge(): string
    {
        if ($this->week >= 6) {
            return 'Completed';
        }

        return $this->score < 50 ? 'At Risk' : 'Active';
    }

    /**
     * Flatten this first-timer's record into natural-language text for embedding.
     */
    public function toEmbeddingText(): string
    {
        $parts = [
            $this->name,
            'attends '.optional($this->church)->name,
            'currently on week '.$this->week,
            'status: '.$this->statusBadge(),
            $this->born_again ? 'born again, has given their life to Christ' : 'not yet born again, has not made a decision for Christ',
            $this->baptized ? 'has been baptized by immersion' : 'has not been baptized',
            $this->holy_ghost ? 'filled with the Holy Ghost' : 'not yet filled with the Holy Ghost',
            $this->foundation_enrolled ? 'enrolled in Foundation School' : 'not enrolled in Foundation School',
            $this->cell ? "assigned to cell {$this->cell}" : 'no cell group assignment yet',
            $this->visit_done ? '24-hour follow-up visit completed' : '24-hour follow-up visit not yet completed',
            "retention risk score of {$this->score}",
        ];

        if ($this->follow_up_officer_id) {
            $parts[] = 'followed up by '.optional($this->officer)->name;
        } else {
            $parts[] = 'no follow-up officer assigned';
        }

        if ($this->prayer_request) {
            $parts[] = $this->prayer_prayed
                ? "Prayer request (prayed for): {$this->prayer_request}"
                : "Prayer request (pending): {$this->prayer_request}";
        }

        if ($this->visit_notes) {
            $parts[] = "Visit notes: {$this->visit_notes}";
        }

        // Pull testimony/concern text from weekly tracking entries, if that table has those columns
        $testimonies = $this->weeklyTrackings
            ->pluck('testimony')
            ->filter()
            ->implode('. ');
        if ($testimonies) {
            $parts[] = "Testimony shared: {$testimonies}";
        }

        $concerns = $this->weeklyTrackings
            ->pluck('concern')
            ->filter()
            ->implode('. ');
        if ($concerns) {
            $parts[] = "Concern raised: {$concerns}";
        }

        return implode('. ', array_filter($parts));
    }
}