<?php

declare(strict_types=1);

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use Modules\Transportation\Models\Shipment;

class ShipmentFactory extends Factory
{
    protected $model = Shipment::class;

    /** @return array<string, mixed> */
    public function definition(): array
    {
        return [
            'reference_number' => strtoupper(fake()->bothify('SHP-#####')),
            'origin' => fake()->city(),
            'destination' => fake()->city(),
            'status' => fake()->randomElement(['planned', 'in_transit', 'delivered']),
            'scheduled_pickup_at' => now()->addDay(),
            'scheduled_delivery_at' => now()->addDays(2),
            'vehicle_registration' => strtoupper(fake()->bothify('??-####')),
            'driver_name' => fake()->name(),
            'customer_name' => fake()->company(),
        ];
    }
}
