<?php

declare(strict_types=1);

namespace Modules\Transportation\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreShipmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->can('create', \Modules\Transportation\Models\Shipment::class) ?? false;
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            'reference_number' => ['required', 'string', 'max:50', 'unique:shipments,reference_number'],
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
