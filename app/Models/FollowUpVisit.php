<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowUpVisit extends Model
{
    protected $fillable = [
        'first_timer_id', 'follow_up_officer_id', 'week', 'method', 'reached', 'notes', 'visited_at',
    ];

    protected function casts(): array
    {
        return [
            'reached' => 'boolean',
            'visited_at' => 'date',
        ];
    }

    public const METHODS = [
        'call' => 'Phone Call',
        'whatsapp' => 'WhatsApp',
        'home_visit' => 'Home Visit',
        'sms' => 'SMS',
        'other' => 'Other',
    ];

    public function firstTimer()
    {
        return $this->belongsTo(FirstTimer::class);
    }

    public function officer()
    {
        return $this->belongsTo(FollowUpOfficer::class, 'follow_up_officer_id');
    }
}
