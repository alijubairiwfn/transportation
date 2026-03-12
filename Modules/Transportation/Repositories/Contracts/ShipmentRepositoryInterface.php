<?php

declare(strict_types=1);

namespace Modules\Transportation\Repositories\Contracts;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Transportation\DTOs\ShipmentData;
use Modules\Transportation\Models\Shipment;

interface ShipmentRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator;

    public function create(ShipmentData $data): Shipment;

    public function findById(int $id): ?Shipment;

    public function update(Shipment $shipment, ShipmentData $data): Shipment;

    public function delete(Shipment $shipment): void;
}
