<?php

declare(strict_types=1);

namespace Modules\Transportation\Services;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Modules\Transportation\DTOs\ShipmentData;
use Modules\Transportation\Events\ShipmentCreated;
use Modules\Transportation\Jobs\RecalculateRouteMetricsJob;
use Modules\Transportation\Models\Shipment;
use Modules\Transportation\Repositories\Contracts\ShipmentRepositoryInterface;

class ShipmentService
{
    public function __construct(private readonly ShipmentRepositoryInterface $shipmentRepository)
    {
    }

    public function paginate(int $perPage = 15): LengthAwarePaginator
    {
        return $this->shipmentRepository->paginate($perPage);
    }

    public function create(ShipmentData $data): Shipment
    {
        return DB::transaction(function () use ($data): Shipment {
            $shipment = $this->shipmentRepository->create($data);

            event(new ShipmentCreated($shipment));
            RecalculateRouteMetricsJob::dispatch($shipment->id);

            return $shipment;
        });
    }

    public function update(Shipment $shipment, ShipmentData $data): Shipment
    {
        return $this->shipmentRepository->update($shipment, $data);
    }

    public function delete(Shipment $shipment): void
    {
        $this->shipmentRepository->delete($shipment);
    }
}
