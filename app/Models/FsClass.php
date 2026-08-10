<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FsClass extends Model
{
    protected $table = 'fs_classes';

    protected $fillable = ['church_id', 'class_number', 'count'];

    public function church()
    {
        return $this->belongsTo(Church::class);
    }
}
