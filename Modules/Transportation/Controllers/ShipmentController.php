<?php

declare(strict_types=1);

namespace Modules\Transportation\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use Modules\Transportation\DTOs\ShipmentData;
use Modules\Transportation\Models\Shipment;
use Modules\Transportation\Requests\StoreShipmentRequest;
use Modules\Transportation\Requests\UpdateShipmentRequest;
use Modules\Transportation\Resources\ShipmentResource;
use Modules\Transportation\Services\ShipmentService;

class ShipmentController extends Controller
{
    public function __construct(private readonly ShipmentService $shipmentService)
    {
        $this->authorizeResource(Shipment::class, 'shipment');
    }

    public function index(): JsonResponse
    {
        $shipments = $this->shipmentService->paginate();

        return response()->json(ShipmentResource::collection($shipments));
    }

    public function store(StoreShipmentRequest $request): JsonResponse
    {
        $shipment = $this->shipmentService->create($this->mapShipmentData($request->validated()));

        return response()->json(new ShipmentResource($shipment), 201);
    }

    public function show(Shipment $shipment): JsonResponse
    {
        return response()->json(new ShipmentResource($shipment));
    }

    public function update(UpdateShipmentRequest $request, Shipment $shipment): JsonResponse
    {
        $shipment = $this->shipmentService->update($shipment, $this->mapShipmentData($request->validated()));

        return response()->json(new ShipmentResource($shipment));
    }

    public function destroy(Shipment $shipment): JsonResponse
    {
        $this->shipmentService->delete($shipment);

        return response()->json([], 204);
    }

    /** @param array<string, mixed> $payload */
    private function mapShipmentData(array $payload): ShipmentData
    {
        return new ShipmentData(
            referenceNumber: (string) $payload['reference_number'],
            origin: (string) $payload['origin'],
            destination: (string) $payload['destination'],
            status: (string) $payload['status'],
            scheduledPickupAt: $payload['scheduled_pickup_at'] ?? null,
            scheduledDeliveryAt: $payload['scheduled_delivery_at'] ?? null,
            vehicleRegistration: $payload['vehicle_registration'] ?? null,
            driverName: $payload['driver_name'] ?? null,
            customerName: (string) $payload['customer_name'],
        );
    }
}
