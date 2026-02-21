<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'event_name',
        'event_date',
        'location_id',
        'start_time',
        'appear_time',
        'coordinator_id',
        'organizer_id',
        'distance_from_home',
        'flyer_path',
    ];

    protected static function booted()
    {
        static::saving(function ($event) {
            $event->calculateDistanceFromHome();
        });
    }

    public function location()
    {
        return $this->belongsTo(Location::class);
    }

    public function coordinator()
    {
        return $this->belongsTo(Coordinator::class);
    }

    public function organizer()
    {
        return $this->belongsTo(Organizer::class);
    }

    public function notifications()
    {
        return $this->hasMany(EventNotification::class);
    }

    public function calculateDistanceFromHome()
    {
        $home = Location::getHome();
        $location = $this->location;

        if ($home && $location) {
            $this->distance_from_home = $home->distanceFrom(
                $location->latitude,
                $location->longitude
            );
        }
    }

    public function getCalculatedDistanceAttribute()
    {
        if ($this->distance_from_home !== null) {
            return round($this->distance_from_home, 2) . ' km';
        }

        $this->calculateDistanceFromHome();
        return $this->distance_from_home ? round($this->distance_from_home, 2) . ' km' : 'N/A';
    }
}

