<?php

declare(strict_types=1);

namespace Modules\Transportation\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $shipment = $this->route('shipment');

        return $shipment ? ($this->user()?->can('update', $shipment) ?? false) : false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        $shipmentId = (int) $this->route('shipment')->id;

        return [
            'reference_number' => ['required', 'string', 'max:50', 'unique:shipments,reference_number,' . $shipmentId],
            'origin' => ['required', 'string', 'max:255'],
            'destination' => ['required', 'string', 'max:255'],
            'status' => ['required', 'string', 'in:planned,in_transit,delivered,cancelled'],
            'scheduled_pickup_at' => ['nullable', 'date'],
            'scheduled_delivery_at' => ['nullable', 'date', 'after_or_equal:scheduled_pickup_at'],
            'vehicle_registration' => ['nullable', 'string', 'max:20'],
            'driver_name' => ['nullable', 'string', 'max:255'],
            'customer_name' => ['required', 'string', 'max:255'],
        ];
    }
}
