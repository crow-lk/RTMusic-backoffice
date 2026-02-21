<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class EventNotification extends Model
{
    protected $fillable = [
        'event_id',
        'notification_time',
        'message',
        'is_sent',
    ];

    public function event()
    {
        return $this->belongsTo(Event::class);
    }
}

