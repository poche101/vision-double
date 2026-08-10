<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FollowUpOfficer extends Model
{
    protected $fillable = ['church_id', 'name', 'phone'];

    public function church()
    {
        return $this->belongsTo(Church::class);
    }

    public function firstTimers()
    {
        return $this->hasMany(FirstTimer::class);
    }

    public function visits()
    {
        return $this->hasMany(FollowUpVisit::class);
    }

    public function user()
    {
        return $this->hasOne(User::class);
    }
}
