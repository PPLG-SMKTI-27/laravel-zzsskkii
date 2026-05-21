<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GpsLocation extends Model
{
    protected $fillable = [
        'device_name',
        'latitude',
        'longitude',
        'accuracy',
        'speed',
        'battery_level',
        'source',
        'notes',
        'tracked_at',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'float',
            'longitude' => 'float',
            'accuracy' => 'float',
            'speed' => 'float',
            'battery_level' => 'float',
            'tracked_at' => 'datetime',
        ];
    }
}
