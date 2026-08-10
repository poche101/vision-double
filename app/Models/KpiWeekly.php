<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiWeekly extends Model
{
    protected $table = 'kpi_weeklies';

    protected $fillable = [
        'church_id', 
        'week', 
        'followup', 
        'cell', 
        'service', 
        'communion', // Added Global Communion KPI column
        'evangelism', 
        'partnership',
    ];

    protected function casts(): array
    {
        return [
            'week' => 'integer',
            'followup' => 'array',
            'cell' => 'array',
            'service' => 'array',
            'communion' => 'array',
            'evangelism' => 'array',
            'partnership' => 'array',
        ];
    }

    public const JOURNEYS = [
        'followup'    => ['label' => 'Follow-Up Journey', 'icon' => '🤝'],
        'cell'        => ['label' => 'Cell Meeting Journey', 'icon' => '🏠'],
        'service'     => ['label' => 'Church Service Attendance', 'icon' => '⛪'],
        'communion'   => ['label' => 'Global Communion Participation', 'icon' => '🍷'],
        'evangelism'  => ['label' => 'Evangelical & Soul Winning', 'icon' => '🌍'],
        'partnership' => ['label' => 'Partnership Journey', 'icon' => '🤲'],
    ];

    public function church()
    {
        return $this->belongsTo(Church::class);
    }
}