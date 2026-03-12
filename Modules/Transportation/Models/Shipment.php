<?php

declare(strict_types=1);

namespace Modules\Transportation\Models;


use Database\Factories\ShipmentFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Shipment extends Model
{
    use HasFactory;

    protected $table = 'shipments';

    protected $fillable = [
        'reference_number',
        'origin',
        'destination',
        'status',
        'scheduled_pickup_at',
        'scheduled_delivery_at',
        'vehicle_registration',
        'driver_name',
        'customer_name',
    ];

    protected $casts = [
        'scheduled_pickup_at' => 'datetime',
        'scheduled_delivery_at' => 'datetime',
    ];

    protected static function newFactory(): ShipmentFactory
    {
        return ShipmentFactory::new();
    }
}
