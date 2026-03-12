<?php

declare(strict_types=1);

namespace Modules\Transportation\Repositories\Eloquent;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Modules\Transportation\DTOs\ShipmentData;
use Modules\Transportation\Models\Shipment;
use Modules\Transportation\Repositories\Contracts\ShipmentRepositoryInterface;

class ShipmentRepository implements ShipmentRepositoryInterface
{
    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return Shipment::query()->latest()->paginate($perPage);
    }

    public function create(ShipmentData $data): Shipment
    {
        return Shipment::query()->create($data->toArray());
    }

    public function findById(int $id): ?Shipment
    {
        return Shipment::query()->find($id);
    }

    public function update(Shipment $shipment, ShipmentData $data): Shipment
    {
        $shipment->fill($data->toArray());
        $shipment->save();

        return $shipment->refresh();
    }

    public function delete(Shipment $shipment): void
    {
        $shipment->delete();
    }
}
