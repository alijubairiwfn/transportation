<?php

declare(strict_types=1);

namespace Modules\Transportation\Listeners;

use Illuminate\Support\Facades\Log;
use Modules\Transportation\Events\ShipmentCreated;

class NotifyShipmentCreated
{
    public function handle(ShipmentCreated $event): void
    {
        Log::info('Shipment created', [
            'shipment_id' => $event->shipment->id,
            'reference_number' => $event->shipment->reference_number,
        ]);
    }
}
