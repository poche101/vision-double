<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationFeed extends Model
{
    protected $table = 'notifications_feed';

    protected $fillable = ['church_id', 'follow_up_officer_id', 'text', 'read'];

    protected function casts(): array
    {
        return ['read' => 'boolean'];
    }
}
