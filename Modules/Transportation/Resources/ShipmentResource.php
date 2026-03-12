<?php

declare(strict_types=1);

namespace Modules\Transportation\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ShipmentResource extends JsonResource
{
    /** @return array<string, mixed> */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'reference_number' => $this->reference_number,
            'origin' => $this->origin,
            'destination' => $this->destination,
            'status' => $this->status,
            'scheduled_pickup_at' => $this->scheduled_pickup_at,
            'scheduled_delivery_at' => $this->scheduled_delivery_at,
            'vehicle_registration' => $this->vehicle_registration,
            'driver_name' => $this->driver_name,
            'customer_name' => $this->customer_name,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
