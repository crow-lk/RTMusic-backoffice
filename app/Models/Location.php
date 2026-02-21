<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Location extends Model
{
    protected $fillable = [
        'name',
        'address',
        'latitude',
        'longitude',
        'is_home',
    ];

    protected $casts = [
        'is_home' => 'boolean',
    ];

    protected static function booted()
    {
        static::saving(function ($location) {
            // If this location is being set as home, unset all other home locations
            if ($location->is_home) {
                static::where('id', '!=', $location->id)->update(['is_home' => false]);
            }
        });
    }

    public function events()
    {
        return $this->hasMany(Event::class);
    }

    public static function getHome()
    {
        return static::where('is_home', true)->first();
    }

    public function distanceFrom($latitude, $longitude)
    {
        // Haversine formula to calculate distance between two points
        $earthRadius = 6371; // km

        $latFrom = deg2rad($this->latitude);
        $lonFrom = deg2rad($this->longitude);
        $latTo = deg2rad($latitude);
        $lonTo = deg2rad($longitude);

        $latDelta = $latTo - $latFrom;
        $lonDelta = $lonTo - $lonFrom;

        $angle = 2 * asin(sqrt(pow(sin($latDelta / 2), 2) +
            cos($latFrom) * cos($latTo) * pow(sin($lonDelta / 2), 2)));

        return round($angle * $earthRadius, 2);
    }
}

