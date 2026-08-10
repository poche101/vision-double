<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    protected $fillable = ['message_thread_id', 'sender', 'body'];

    public function thread()
    {
        return $this->belongsTo(MessageThread::class, 'message_thread_id');
    }
}
