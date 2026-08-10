<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WeeklyTracking extends Model
{
    protected $fillable = [
        'first_timer_id', 
        'week', 
        'sunday', 
        'wednesday', 
        'cell_meeting', 
        'foundation',
        'global_communion', 
        'extra_key', 
        'extra_value', 
        'testimony', 
        'concern', 
        'submitted_by', 
        'submitted_at',
    ];

    protected function casts(): array
    {
        return [
            'sunday' => 'boolean',
            'wednesday' => 'boolean',
            'cell_meeting' => 'boolean',
            'foundation' => 'boolean',
            'global_communion' => 'boolean',
            'extra_value' => 'boolean',
            'submitted_at' => 'datetime',
        ];
    }

    public const WEEK_EXTRA_LABELS = [
        1 => 'Monthly Prayer and Fasting',
        2 => 'Cell Meeting Attendance',
        3 => 'Global Communion Participation',
        4 => 'HSLHS Publicity Participation',
        5 => 'HSLHS Participation',
        6 => 'Soul Winning Participation',
    ];

    public function firstTimer()
    {
        return $this->belongsTo(FirstTimer::class);
    }

    public function submitter()
    {
        return $this->belongsTo(User::class, 'submitted_by');
    }
}