<?php

declare(strict_types=1);

namespace Modules\Transportation\DTOs;

class ShipmentData
{
    public function __construct(
        public readonly string $referenceNumber,
        public readonly string $origin,
        public readonly string $destination,
        public readonly string $status,
        public readonly ?string $scheduledPickupAt,
        public readonly ?string $scheduledDeliveryAt,
        public readonly ?string $vehicleRegistration,
        public readonly ?string $driverName,
        public readonly string $customerName,
    ) {
    }

    /** @return array<string, mixed> */
    public function toArray(): array
    {
        return [
            'reference_number' => $this->referenceNumber,
            'origin' => $this->origin,
            'destination' => $this->destination,
            'status' => $this->status,
            'scheduled_pickup_at' => $this->scheduledPickupAt,
            'scheduled_delivery_at' => $this->scheduledDeliveryAt,
            'vehicle_registration' => $this->vehicleRegistration,
            'driver_name' => $this->driverName,
            'customer_name' => $this->customerName,
        ];
    }
}
