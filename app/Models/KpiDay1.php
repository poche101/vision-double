<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KpiDay1 extends Model
{
    protected $table = 'kpi_day1s';

    protected $fillable = [
        'church_id', 'holy_ghost', 'baptized', 'fs_enrolled', 'fs_day1',
        'contact_24h', 'cell_day1', 'followup_day1',
    ];

    public const FIELDS = [
        'holy_ghost' => ['label' => 'Filled with the Holy Spirit', 'icon' => '🔥'],
        'baptized' => ['label' => 'Baptized', 'icon' => '💧'],
        'fs_enrolled' => ['label' => 'Enrolled into Foundation School', 'icon' => '📖'],
        'fs_day1' => ['label' => 'Started Foundation School Day 1', 'icon' => '🎓'],
        'contact_24h' => ['label' => '1st Contact Visitation Day 1', 'icon' => '📞'],
        'cell_day1' => ['label' => 'Assigned to a Cell Day 1', 'icon' => '🏠'],
        'followup_day1' => ['label' => 'Follow-Up Officer Assigned Day 1', 'icon' => '🤝'],
    ];

    public function church()
    {
        return $this->belongsTo(Church::class);
    }
}
