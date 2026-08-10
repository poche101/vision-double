<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    protected $fillable = ['name', 'admin_email'];

    public function churches()
    {
        return $this->hasMany(Church::class);
    }
}
