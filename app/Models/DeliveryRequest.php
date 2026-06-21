<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DeliveryRequest extends Model
{
    public const FLAT_RATE_NAIRA = 2500;

    protected $fillable = [
        'customer_name',
        'customer_phone',
        'package_description',
        'pickup_location',
        'delivery_location',
        'flat_rate_amount',
        'rider_name',
        'rider_phone',
        'assigned_at',
        'tracking_token',
        'tracking_enabled',
        'tracking_started_at',
        'last_latitude',
        'last_longitude',
        'last_location_at',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'flat_rate_amount' => 'integer',
            'assigned_at' => 'datetime',
            'tracking_enabled' => 'boolean',
            'tracking_started_at' => 'datetime',
            'last_latitude' => 'float',
            'last_longitude' => 'float',
            'last_location_at' => 'datetime',
        ];
    }
}
