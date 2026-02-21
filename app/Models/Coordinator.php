<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Coordinator extends Model
{
    protected $fillable = ['name', 'phone', 'email'];

    public function events()
    {
        return $this->hasMany(Event::class);
    }
}

