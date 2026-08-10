<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'name', 'email', 'password', 'role', 'church_id', 'follow_up_officer_id', 'phone',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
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

    public function isSuperAdmin(): bool
    {
        return $this->role === 'superadmin';
    }

    public function isChurch(): bool
    {
        return $this->role === 'church';
    }

    public function isOfficer(): bool
    {
        return $this->role === 'officer';
    }
}
